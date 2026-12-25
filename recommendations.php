<?php
/**
 * SmartBite - Dynamic AI-style Recommendations
 * Core PHP + PDO. Uses the existing includes/config.php and recipes/preferences tables.
 * This page ranks recipes locally; Python ML can be integrated later without changing the UI.
 */
require_once __DIR__ . '/includes/config.php';

function e($value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8'); }
function hasTable(PDO $pdo, string $table): bool {
    $q = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $q->execute([$table]);
    return (int)$q->fetchColumn() > 0;
}
function normalizeDishName(string $value): string {
    $value = strtolower(pathinfo($value, PATHINFO_FILENAME));
    return preg_replace('/[^a-z0-9]+/', '', $value) ?? '';
}

/** Build an exact, case-insensitive index of the images shipped with SmartBite. */
function foodImageIndex(): array {
    static $index = null;
    if ($index !== null) return $index;

    $index = [];
    $directory = __DIR__ . '/assets/images/food';
    if (!is_dir($directory)) return $index;

    foreach (glob($directory . '/*') ?: [] as $file) {
        if (!is_file($file)) continue;
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) continue;
        $key = normalizeDishName(basename($file));
        if ($key !== '') $index[$key] = 'assets/images/food/' . rawurlencode(basename($file));
    }
    return $index;
}

/** Return only this recipe's own image. Never substitute an unrelated dish photo. */
function photoFor(array $recipe): string {
    // Prefer a local image whose filename matches this exact dish name.
    // This prevents an old/wrong image_url value from showing another dish's photo.
    $key = normalizeDishName((string)($recipe['name'] ?? ''));
    $images = foodImageIndex();
    if ($key !== '' && isset($images[$key])) return $images[$key];

    $src = trim((string)($recipe['image_url'] ?? ''));

    // Use a remote URL only when there is no exact local dish image.
    if (preg_match('#^https?://#i', $src)) return $src;

    // Validate and use an existing local path from the database.
    if ($src !== '' && !str_contains($src, '..') && !str_contains($src, "\\")) {
        $localPath = __DIR__ . '/' . ltrim($src, '/');
        if (is_file($localPath)) {
            $segments = explode('/', str_replace('\\', '/', ltrim($src, '/')));
            return implode('/', array_map('rawurlencode', $segments));
        }
        // Some older rows store only the image filename.
        $candidate = __DIR__ . '/assets/images/food/' . basename($src);
        if (is_file($candidate)) return 'assets/images/food/' . rawurlencode(basename($candidate));
    }

    // No false/category image: show a neutral placeholder instead.
    return 'assets/images/logo.png';
}

function ingredientList($value): array {
    $decoded = json_decode((string)$value, true);
    if (is_array($decoded)) {
        $values = [];
        foreach ($decoded as $item) $values[] = is_array($item) ? (string)($item['name'] ?? $item['ingredient'] ?? '') : (string)$item;
        return array_values(array_filter(array_map('trim', $values)));
    }
    return array_values(array_filter(array_map('trim', preg_split('/[,\n\r]+/', (string)$value))));
}

function dietCategory($value): string {
    $diet = strtolower(trim((string)$value));
    $compact = preg_replace('/[^a-z]/', '', $diet) ?? '';
    if (str_contains($compact, 'nonvegetarian') || str_contains($compact, 'nonveg') || str_contains($compact, 'eggetarian')) return 'nonveg';
    if ($compact === 'veg' || str_contains($compact, 'vegetarian') || str_contains($compact, 'vegan')) return 'veg';
    return 'other';
}

$pdo = db();
$user = function_exists('current_user') ? current_user() : ($_SESSION['user'] ?? null);
$userId = (int)($user['id'] ?? $_SESSION['user_id'] ?? $_SESSION['id'] ?? 0);
$csrf = $_SESSION['recommendations_csrf'] ?? bin2hex(random_bytes(32));
$_SESSION['recommendations_csrf'] = $csrf;
$message = '';

// Load preference values without requiring the user to have completed the preference form.
$prefs = ['diet'=>'Any Diet','cuisine'=>'Any Cuisine','meal'=>'Any Meal','budget'=>100,'calories'=>'Any Calories','spice'=>'Any Spice','ingredients'=>''];
if ($userId && hasTable($pdo, 'user_preferences')) {
    $st = $pdo->prepare('SELECT * FROM user_preferences WHERE user_id = ? LIMIT 1');
    $st->execute([$userId]);
    $saved = $st->fetch();
    if ($saved) $prefs = array_merge($prefs, $saved);
}

// Favorite toggle is handled on this page so cards work without a separate JavaScript API.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_favorite'])) {
    if (!hash_equals($csrf, (string)($_POST['csrf_token'] ?? ''))) {
        $message = 'Your session token expired. Refresh the page and try again.';
    } elseif (!$userId) {
        $message = 'Please log in to save recipes to Favorites.';
    } else {
        $recipeId = filter_var($_POST['recipe_id'] ?? null, FILTER_VALIDATE_INT);
        if ($recipeId) {
            try {
                $st = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND recipe_id = ?');
                $st->execute([$userId, $recipeId]);
                if ($st->fetchColumn()) {
                    $st = $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND recipe_id = ?');
                    $st->execute([$userId, $recipeId]);
                    $message = 'Recipe removed from Favorites.';
                } else {
                    $st = $pdo->prepare('INSERT INTO favorites (user_id, recipe_id) VALUES (?, ?)');
                    $st->execute([$userId, $recipeId]);
                    $message = 'Recipe saved to Favorites.';
                }
            } catch (Throwable $ex) { $message = 'Favorites could not be updated. Check that the favorites table exists.'; }
        }
    }
}

$recipes = [];
try {
    $recipes = $pdo->query('SELECT id, name, cuisine, meal_type, diet, ingredients, calories, price, cooking_time, spice_level, instructions, image_url FROM recipes ORDER BY name')->fetchAll();
} catch (Throwable $ex) {
    http_response_code(500);
    exit('Recipes could not be loaded. Check that the recipes table exists and includes name, cuisine, diet, ingredients, calories, price, cooking_time and image_url columns.');
}

$favorites = [];
if ($userId && hasTable($pdo, 'favorites')) {
    $st = $pdo->prepare('SELECT recipe_id FROM favorites WHERE user_id = ?');
    $st->execute([$userId]);
    $favorites = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
}

// Transparent preference-based ranking (0-100), used until the optional Python ML model is connected.
$ranked = [];
$userIngredients = strtolower((string)($prefs['ingredients'] ?? ''));
$budget = is_numeric($prefs['budget'] ?? null) ? (float)$prefs['budget'] : 0;
foreach ($recipes as $recipe) {
    $score = 45;
    $reasons = [];
    $diet = strtolower(trim((string)($prefs['diet'] ?? 'Any Diet')));
    $recipeDiet = strtolower((string)($recipe['diet'] ?? ''));
    if ($diet === 'vegetarian' || $diet === 'vegan') {
        if (str_contains($recipeDiet, 'vegetarian') || str_contains($recipeDiet, 'vegan') || $recipeDiet === 'veg') { $score += 18; $reasons[] = 'matches your diet'; }
        elseif (str_contains($recipeDiet, 'non-vegetarian') || str_contains($recipeDiet, 'non vegetarian')) $score -= 25;
    } elseif ($diet === 'non-vegetarian' || $diet === 'non vegetarian') {
        if (str_contains($recipeDiet, 'non-vegetarian') || str_contains($recipeDiet, 'non vegetarian') || str_contains($recipeDiet, 'nonveg')) { $score += 18; $reasons[] = 'matches your diet'; }
    }
    $cuisine = strtolower(trim((string)($prefs['cuisine'] ?? 'Any Cuisine')));
    if ($cuisine !== '' && !str_contains($cuisine, 'any') && str_contains(strtolower((string)$recipe['cuisine']), $cuisine)) { $score += 14; $reasons[] = 'your preferred cuisine'; }
    $meal = strtolower(trim((string)($prefs['meal'] ?? 'Any Meal')));
    if ($meal !== '' && !str_contains($meal, 'any') && str_contains(strtolower((string)$recipe['meal_type']), $meal)) { $score += 8; $reasons[] = 'your preferred meal'; }
    if ($budget > 0 && (float)$recipe['price'] <= $budget) { $score += 8; $reasons[] = 'within your budget'; }
    $calPref = strtolower((string)($prefs['calories'] ?? ''));
    $calories = (int)$recipe['calories'];
    if ((str_contains($calPref, '400') && $calories > 0 && $calories <= 400) || (str_contains($calPref, '500') && $calories > 0 && $calories <= 500)) { $score += 7; $reasons[] = 'fits your calorie preference'; }
    $spice = strtolower((string)($prefs['spice'] ?? ''));
    if ($spice !== '' && !str_contains($spice, 'any') && strtolower((string)$recipe['spice_level']) === $spice) { $score += 5; $reasons[] = 'your preferred spice level'; }
    $recipeIngredients = strtolower((string)$recipe['ingredients']);
    if ($userIngredients !== '') {
        $matched = 0;
        foreach (ingredientList($userIngredients) as $ingredient) if ($ingredient !== '' && str_contains($recipeIngredients, strtolower($ingredient))) $matched++;
        if ($matched > 0) { $score += min(15, $matched * 5); $reasons[] = 'uses ingredients you have'; }
    }
    $score = max(5, min(99, $score));
    $recipe['_score'] = $score;
    $recipe['_reason'] = $reasons ? 'Recommended because it ' . implode(', ', array_slice(array_unique($reasons), 0, 3)) . '.' : 'A recipe worth exploring based on your saved preferences.';
    $ranked[] = $recipe;
}
usort($ranked, fn($a, $b) => $b['_score'] <=> $a['_score']);
// Show every recipe in the database; do not silently limit the catalogue.
// $ranked remains complete after sorting.

// Store the current top recommendations in history when the history table exists.
if ($userId && $ranked && hasTable($pdo, 'recommendation_history')) {
    try {
        $st = $pdo->prepare('INSERT INTO recommendation_history (user_id, recipe_id, score, reason) VALUES (?, ?, ?, ?)');
        foreach (array_slice($ranked, 0, 6) as $r) $st->execute([$userId, (int)$r['id'], $r['_score'] / 100, $r['_reason']]);
    } catch (Throwable $ex) { /* recommendations still render if history logging is unavailable */ }
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>AI Recommendations | SmartBite</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root{--lav:#b9a3d9;--lavdark:#80699f;--lavlight:#eee8f7;--mint:#a9d8cb;--mintdark:#32856f;--mintlight:#e8f6f2;--ink:#302b35;--muted:#82798a;--line:#e7e1eb;--bg:#f7f9f8;--white:#fff;--shadow:0 10px 30px rgba(92,72,111,.08)}*{box-sizing:border-box}body{margin:0;background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--ink)}a{color:inherit;text-decoration:none}button{font:inherit}.sidebar{position:fixed;inset:0 auto 0 0;width:196px;padding:24px 14px;background:linear-gradient(160deg,#f0eaf8,#e8f6f2);border-right:1px solid #e5dfeb;z-index:10;display:flex;flex-direction:column}.brand{display:flex;align-items:center;gap:10px;padding:4px 8px 28px;font-weight:800;font-size:18px;color:#695680}.brand-mark{width:38px;height:38px;border-radius:12px;background:white;display:grid;place-items:center;color:var(--lavdark)}.userbox{background:#ffffffb8;border:1px solid #fff;border-radius:16px;padding:12px;display:flex;align-items:center;gap:10px;margin-bottom:24px}.avatar{width:34px;height:34px;border-radius:11px;background:var(--lav);display:grid;place-items:center;color:white;font-weight:800}.userbox strong{font-size:11px;display:block}.userbox small{font-size:10px;color:var(--muted)}.nav-label{font-size:9px;letter-spacing:1.3px;font-weight:800;color:#a39aaa;margin:0 10px 10px}.nav{display:grid;gap:5px}.nav a{display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:12px;color:#786f80;font-size:11px;font-weight:700}.nav a.active,.nav a:hover{background:#fff;color:var(--lavdark);box-shadow:0 5px 15px #5b476b0d}.nav i{width:15px;text-align:center}.logout{margin-top:auto;color:#ad7180!important}.main{margin-left:196px;padding:28px 30px 45px;max-width:1600px}.hero{padding:25px 28px;border-radius:22px;background:linear-gradient(110deg,#eee8f7,#e8f6f2);display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:22px}.eyebrow{text-transform:uppercase;letter-spacing:1.5px;font-size:10px;font-weight:800;color:var(--lavdark)}h1{font:700 clamp(24px,3vw,34px) 'Playfair Display',serif;margin:7px 0;color:#51435f}.hero p{margin:0;color:#82798a;font-size:12px;line-height:1.7}.hero-icon{width:62px;height:62px;flex:none;border-radius:50%;background:#ffffffc9;display:grid;place-items:center;font-size:27px;color:var(--lavdark)}.preferences{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 24px}.chip{background:#fff;border:1px solid var(--line);border-radius:999px;padding:8px 11px;font-size:10px;color:#756b80}.chip i{color:var(--mintdark);margin-right:5px}.section-head{display:flex;align-items:center;justify-content:space-between;gap:15px;margin:8px 0 15px}.section-head h2{font:700 20px 'Playfair Display',serif;color:#51435f;margin:0 0 4px}.section-head p{font-size:11px;color:var(--muted);margin:0}.refresh{border:0;border-radius:10px;padding:10px 13px;background:var(--lavlight);color:var(--lavdark);font-size:11px;font-weight:800;cursor:pointer}.filter-panel{display:grid;grid-template-columns: minmax(180px, .8fr) minmax(240px, 1.5fr) auto;gap:12px;align-items:end;background:#fff;border:1px solid var(--line);border-radius:16px;padding:14px;margin:0 0 18px;box-shadow:var(--shadow)}.filter-field label{display:block;font-size:10px;font-weight:800;color:#6e617d;margin:0 0 7px}.filter-field select,.filter-field input{width:100%;height:40px;border:1px solid var(--line);border-radius:10px;padding:0 11px;background:#fcfbfd;color:var(--ink);font:inherit;font-size:12px;outline:none}.filter-field select:focus,.filter-field input:focus{border-color:var(--lav)}.clear-filters{height:40px;border:1px solid #dcece5;border-radius:10px;background:#f5fbf8;color:var(--mintdark);padding:0 13px;font-size:11px;font-weight:800;cursor:pointer}.results-count{font-size:11px;color:var(--muted);margin:0 0 12px}.card.is-hidden{display:none}.filter-empty{display:none}.filter-empty.show{display:block}@media(max-width:760px){.filter-panel{grid-template-columns:1fr}.clear-filters{width:100%}}.notice{padding:12px 15px;border:1px solid #d9eee6;background:#f0faf6;border-radius:12px;margin:0 0 16px;font-size:12px;color:#357663}.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}.card{min-width:0;background:white;border:1px solid var(--line);border-radius:18px;overflow:hidden;box-shadow:var(--shadow);transition:transform .2s,box-shadow .2s}.card:hover{transform:translateY(-4px);box-shadow:0 16px 35px #5c486f1f}.photo{height:190px;position:relative;overflow:hidden;background:linear-gradient(135deg,#e8f6f2,#eee8f7)}.photo img{width:100%;height:100%;display:block;object-fit:cover;transition:transform .35s}.card:hover .photo img{transform:scale(1.04)}.score{position:absolute;top:12px;left:12px;background:#fff;border-radius:9px;padding:7px 9px;color:#32856f;font-size:10px;font-weight:800;box-shadow:0 4px 12px #00000010}.heart{position:absolute;top:10px;right:10px;width:35px;height:35px;border:0;border-radius:50%;background:#ffffffed;color:#a16f8c;cursor:pointer}.heart.saved{color:#cf4b72}.content{padding:16px}.category{font-size:10px;color:var(--lavdark);font-weight:700;margin-bottom:7px}.content h3{font-size:17px;margin:0 0 8px;line-height:1.3}.desc{font-size:11px;line-height:1.6;color:var(--muted);margin:0 0 13px;min-height:35px}.meta{display:flex;gap:11px;flex-wrap:wrap;padding:10px 0;border-top:1px solid #f0edf2;border-bottom:1px solid #f0edf2;font-size:10px;color:#746b7c}.meta i{color:var(--mintdark);margin-right:4px}.why{font-size:10px;line-height:1.6;color:#777080;margin:11px 0 14px}.why strong{display:block;color:#66577b;margin-bottom:3px}.actions{display:flex;gap:8px}.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:10px;padding:10px 13px;font-size:11px;font-weight:800;cursor:pointer;border:1px solid #dcece5;background:#fff;color:#32856f}.btn.primary{background:#32856f;color:white;border-color:#32856f}.btn:hover{filter:brightness(.97)}.empty{padding:45px 20px;text-align:center;background:#fff;border:1px dashed var(--line);border-radius:18px;color:var(--muted)}.empty i{font-size:32px;color:var(--lav);margin-bottom:12px}.empty h3{color:#51435f;margin:0 0 7px}.empty p{font-size:12px}.footnote{font-size:10px;color:#93899a;margin-top:22px;line-height:1.7}.mobile-toggle{display:none}
@media(max-width:1100px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.main{padding:24px 20px}}@media(max-width:760px){.sidebar{width:245px;transform:translateX(-100%);transition:transform .2s;box-shadow:10px 0 30px #00000010}.sidebar.open{transform:translateX(0)}.main{margin-left:0;padding:16px}.mobile-toggle{display:inline-grid;place-items:center;width:40px;height:40px;border:1px solid var(--line);border-radius:12px;background:white;color:var(--lavdark);margin-bottom:12px}.hero{padding:20px}.hero-icon{display:none}.grid{grid-template-columns:1fr}.photo{height:220px}.section-head{align-items:flex-start}.userbox{margin-top:5px}}@media(min-width:761px) and (max-width:900px){.sidebar{width:175px}.main{margin-left:175px}.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
</head>
<body>
<aside class="sidebar" id="sidebar">
 <a class="brand" href="dashboard.php"><span class="brand-mark"><i class="fa-solid fa-bowl-food"></i></span>SmartBite</a>
 <div class="userbox"><span class="avatar"><?= e(strtoupper(substr((string)($user['first_name'] ?? $user['name'] ?? 'M'),0,1))) ?></span><span><strong><?= e($user['first_name'] ?? $user['name'] ?? 'Food Explorer') ?></strong><small>Food Explorer</small></span></div>
 <div class="nav-label">MENU</div><nav class="nav">
 <a href="dashboard.php"><i class="fa-solid fa-house"></i>Dashboard</a><a href="preferences.php"><i class="fa-solid fa-sliders"></i>My Preferences</a><a class="active" href="recommendations.php"><i class="fa-solid fa-wand-magic-sparkles"></i>AI Recommendations</a><a href="ingredients.php"><i class="fa-solid fa-kitchen-set"></i>Cook With What I Have</a><a href="favorites.php"><i class="fa-solid fa-heart"></i>My Favorites</a><a href="history.php"><i class="fa-solid fa-clock-rotate-left"></i>Recommendation History</a><a href="profile.php"><i class="fa-solid fa-user"></i>My Profile</a><a class="logout" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
 </nav>
</aside>
<main class="main">
 <button class="mobile-toggle" id="mobileToggle" aria-label="Open navigation"><i class="fa-solid fa-bars"></i></button>
 <header class="hero"><div><div class="eyebrow"><i class="fa-solid fa-sparkles"></i> Personalised for you</div><h1>Recipes picked just for you 🍽️</h1><p>SmartBite ranks recipes using your saved food preferences, budget, ingredients and cooking style.</p></div><div class="hero-icon"><i class="fa-solid fa-brain"></i></div></header>
 <div class="preferences"><span class="chip"><i class="fa-solid fa-leaf"></i><?= e($prefs['diet'] ?? 'Any Diet') ?></span><span class="chip"><i class="fa-solid fa-location-dot"></i><?= e($prefs['cuisine'] ?? 'Any Cuisine') ?></span><span class="chip"><i class="fa-solid fa-utensils"></i><?= e($prefs['meal'] ?? 'Any Meal') ?></span><span class="chip"><i class="fa-solid fa-indian-rupee-sign"></i>Under ₹<?= e($prefs['budget'] ?? 100) ?></span><span class="chip"><i class="fa-solid fa-pepper-hot"></i><?= e($prefs['spice'] ?? 'Any Spice') ?></span><span class="chip"><i class="fa-solid fa-fire"></i><?= e($prefs['calories'] ?? 'Any Calories') ?></span></div>
 <?php if ($message !== ''): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
 <section class="filter-panel" aria-label="Filter recipes">
  <div class="filter-field"><label for="dietFilter">DIET TYPE</label><select id="dietFilter"><option value="all">All dishes</option><option value="veg">Vegetarian only</option><option value="nonveg">Non-Vegetarian</option></select></div>
  <div class="filter-field"><label for="ingredientFilter">FILTER BY INGREDIENTS</label><input id="ingredientFilter" type="search" placeholder="Try: tomato, onion, potato" autocomplete="off"></div>
  <button type="button" class="clear-filters" id="clearFilters"><i class="fa-solid fa-rotate-left"></i> Clear filters</button>
 </section>
 <div class="section-head"><div><h2>Top Recommendations</h2><p><?= count($ranked) ?> dishes available · 30 shown at a time</p></div><button class="refresh" id="nextDishes" type="button"><i class="fa-solid fa-rotate"></i> Refresh · Next 30</button></div>
 <p class="results-count" id="resultsCount" aria-live="polite"></p>
 <?php if (!$ranked): ?><div class="empty"><i class="fa-solid fa-bowl-food"></i><h3>No recipes found yet</h3><p>Add recipes to your database or import your recipe dataset, then refresh this page.</p><a class="btn primary" href="preferences.php">Review Preferences</a></div>
 <?php else: ?><section class="grid">
 <?php foreach ($ranked as $r): $img = photoFor($r); $isSaved = in_array((int)$r['id'], $favorites, true); $ingredients = ingredientList($r['ingredients'] ?? ''); $description = implode(', ', array_slice($ingredients,0,5)); if ($description === '') $description = 'A delicious '.($r['cuisine'] ?: 'homemade').' recipe selected for you.'; $dietCategory = dietCategory($r['diet'] ?? ''); $ingredientSearch = strtolower(implode(' ', $ingredients)); ?>
 <article class="card" data-diet="<?= e($dietCategory) ?>" data-ingredients="<?= e($ingredientSearch) ?>"><div class="photo"><img src="<?= e($img) ?>" alt="<?= e($r['name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/images/logo.png';this.classList.add('image-fallback');"><span class="score"><?= (int)$r['_score'] ?>% Match</span><form method="post" style="display:inline"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="recipe_id" value="<?= (int)$r['id'] ?>"><button class="heart <?= $isSaved?'saved':'' ?>" type="submit" name="toggle_favorite" value="1" aria-label="<?= $isSaved?'Remove from':'Add to' ?> favorites" title="<?= $isSaved?'Remove from':'Add to' ?> favorites"><i class="fa-<?= $isSaved?'solid':'regular' ?> fa-heart"></i></button></form></div>
 <div class="content"><div class="category"><?= e($r['cuisine'] ?: 'Homemade') ?> · <?= e($r['diet'] ?: 'Recipe') ?> · <?= e($r['meal_type'] ?: 'Any Meal') ?></div><h3><?= e($r['name']) ?></h3><p class="desc"><?= e(ucfirst($description)) ?></p><div class="meta"><span><i class="fa-solid fa-indian-rupee-sign"></i><?= e(number_format((float)$r['price'],0)) ?></span><span><i class="fa-solid fa-fire"></i><?= (int)$r['calories'] ?> kcal</span><span><i class="fa-regular fa-clock"></i><?= (int)$r['cooking_time'] ?> min</span></div><div class="why"><strong><i class="fa-solid fa-wand-magic-sparkles"></i> Why recommended?</strong><?= e($r['_reason']) ?></div><div class="actions"><a class="btn primary" href="recipe-details.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-book-open"></i> View Recipe</a><a class="btn" href="recipe-details.php?id=<?= (int)$r['id'] ?>#reviews"><i class="fa-regular fa-star"></i> Details</a></div></div></article>
 <?php endforeach; ?></section><div class="empty filter-empty" id="filterEmpty"><i class="fa-solid fa-filter-circle-xmark"></i><h3>No matching dishes</h3><p>Try another diet type or ingredient.</p></div><?php endif; ?>
 <p class="footnote">SmartBite currently uses a transparent, preference-based local ranking score. The score is a relevance estimate, not a measured probability. The optional TF-IDF and cosine-similarity Python model can replace this ranking in the ML integration phase.</p>
</main>
<script>
const toggle=document.getElementById('mobileToggle'),sidebar=document.getElementById('sidebar');
if(toggle&&sidebar)toggle.addEventListener('click',()=>sidebar.classList.toggle('open'));
document.addEventListener('click',e=>{if(window.innerWidth<=760&&sidebar&&!sidebar.contains(e.target)&&toggle&&!toggle.contains(e.target))sidebar.classList.remove('open')});

// Show 30 matching recipes per batch. Refresh advances to the next batch;
// when the last batch is reached, it cycles back to the beginning.
const PAGE_SIZE=30;
const cards=Array.from(document.querySelectorAll('.grid .card'));
const dietFilter=document.getElementById('dietFilter');
const ingredientFilter=document.getElementById('ingredientFilter');
const clearFilters=document.getElementById('clearFilters');
const nextButton=document.getElementById('nextDishes');
const resultsCount=document.getElementById('resultsCount');
const filterEmpty=document.getElementById('filterEmpty');
let pageIndex=0;

function matchingCards(){
  const diet=dietFilter?.value||'all';
  const terms=(ingredientFilter?.value||'').toLowerCase().split(/[,]+/).map(x=>x.trim()).filter(Boolean);
  return cards.filter(card=>{
    const dietMatch=diet==='all'||card.dataset.diet===diet;
    const ingredients=card.dataset.ingredients||'';
    const ingredientMatch=terms.length===0||terms.every(term=>ingredients.includes(term));
    return dietMatch&&ingredientMatch;
  });
}
function renderRecipes(resetPage=false){
  if(resetPage)pageIndex=0;
  const matches=matchingCards();
  const pageCount=Math.max(1,Math.ceil(matches.length/PAGE_SIZE));
  if(pageIndex>=pageCount)pageIndex=0;
  const start=pageIndex*PAGE_SIZE;
  const visible=new Set(matches.slice(start,start+PAGE_SIZE));
  cards.forEach(card=>card.classList.toggle('is-hidden',!visible.has(card)));
  if(resultsCount){
    const first=matches.length?start+1:0;
    const last=Math.min(start+PAGE_SIZE,matches.length);
    resultsCount.textContent=matches.length?`Showing ${first}–${last} of ${matches.length} matching dishes`:'0 matching dishes';
  }
  if(filterEmpty)filterEmpty.classList.toggle('show',matches.length===0);
  if(nextButton){
    nextButton.disabled=matches.length<=PAGE_SIZE;
    nextButton.style.opacity=nextButton.disabled?'.55':'1';
    nextButton.innerHTML=pageIndex===pageCount-1?'<i class="fa-solid fa-rotate"></i> Refresh · Start again':'<i class="fa-solid fa-rotate"></i> Refresh · Next 30';
  }
}
if(dietFilter)dietFilter.addEventListener('change',()=>renderRecipes(true));
if(ingredientFilter)ingredientFilter.addEventListener('input',()=>renderRecipes(true));
if(clearFilters)clearFilters.addEventListener('click',()=>{if(dietFilter)dietFilter.value='all';if(ingredientFilter)ingredientFilter.value='';renderRecipes(true)});
if(nextButton)nextButton.addEventListener('click',()=>{const matches=matchingCards();const pageCount=Math.max(1,Math.ceil(matches.length/PAGE_SIZE));pageIndex=(pageIndex+1)%pageCount;renderRecipes()});
renderRecipes(true);
// Images are resolved from this project's local assets folder; no external image
// search runs here, so one dish cannot be replaced by another dish's photo.
</script>
</body></html>
