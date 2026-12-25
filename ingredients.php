<?php
require_once __DIR__ . '/includes/config.php';

function ingredient_escape($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function ingredient_values($value): array {
    if (is_array($value)) return array_values(array_filter(array_map('strval', $value)));
    $decoded = json_decode((string)$value, true);
    if (is_array($decoded)) {
        $items = [];
        foreach ($decoded as $item) $items[] = is_array($item) ? (string)($item['name'] ?? $item['ingredient'] ?? '') : (string)$item;
        return array_values(array_filter(array_map('trim', $items)));
    }
    return array_values(array_filter(array_map('trim', preg_split('/[,\n\r]+/', (string)$value))));
}
function ingredient_image(array $recipe, array $imageIndex): string {
    $name = trim((string)($recipe['name'] ?? ''));
    $key = strtolower(preg_replace('/[^a-z0-9]+/i', '', $name));
    // Prefer a local image whose filename matches the recipe name exactly.
    if ($key !== '' && isset($imageIndex[$key])) return $imageIndex[$key];
    $stored = trim((string)($recipe['image_url'] ?? ''));
    if ($stored !== '' && !str_contains($stored, '..')) {
        if (preg_match('#^https?://#i', $stored)) return $stored;
        $relative = ltrim(str_replace('\\', '/', $stored), '/');
        if (is_file(__DIR__ . '/' . $relative)) return $relative;
    }
    return '';
}

$recipes = [];
try {
    $rows = db()->query('SELECT id, name, cuisine, meal_type, diet, ingredients, calories, price, cooking_time, spice_level, instructions, image_url FROM recipes ORDER BY name ASC')->fetchAll();
    $imageIndex = [];
    $foodDir = __DIR__ . '/assets/images/food';
    if (is_dir($foodDir)) {
        foreach (scandir($foodDir) as $file) {
            if ($file === '.' || $file === '..' || !preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) continue;
            $key = strtolower(preg_replace('/[^a-z0-9]+/i', '', pathinfo($file, PATHINFO_FILENAME)));
            if ($key !== '') $imageIndex[$key] = 'assets/images/food/' . $file;
        }
    }
    foreach ($rows as $r) {
        $r['ingredients_list'] = ingredient_values($r['ingredients'] ?? '');
        $r['image_resolved'] = ingredient_image($r, $imageIndex);
        $recipes[] = $r;
    }
} catch (Throwable $e) {
    http_response_code(500);
    exit('Could not load recipes. Check the database connection and recipes table.');
}
$recipesJson = json_encode($recipes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
if ($recipesJson === false) $recipesJson = '[]';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cook With What I Have | SmartBite</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <style>

        /* =====================================================
           SMARTBITE - INGREDIENT SEARCH
           Theme: Mint Green + Soft Lavender
           ===================================================== */

        :root {
            --lavender: #b9a3d9;
            --lavender-dark: #80699f;
            --lavender-light: #eee8f7;

            --mint: #a9d8cb;
            --mint-dark: #619f91;
            --mint-light: #e8f6f2;

            --purple-text: #51435f;
            --dark-text: #302b35;

            --white: #ffffff;
            --background: #f7f9f8;

            --border: #e7e1eb;

            --shadow: 0 12px 35px rgba(92, 72, 111, 0.09);
        }


        /* =====================================================
           RESET
           ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DM Sans", sans-serif;
            background: var(--background);
            color: var(--dark-text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select {
            font-family: inherit;
        }


        /* =====================================================
           SIDEBAR
           ===================================================== */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;

            width: 245px;
            height: 100vh;

            padding: 25px 18px;

            background:
                linear-gradient(
                    160deg,
                    #f0eaf8,
                    #e8f6f2
                );

            border-right: 1px solid rgba(185, 163, 217, 0.20);

            z-index: 100;

            display: flex;
            flex-direction: column;
        }


        /* Brand */

        .brand {
            display: flex;
            align-items: center;

            gap: 10px;

            padding: 5px 10px 28px;
        }

        .brand img {
            width: 48px;
            height: 48px;

            object-fit: contain;
        }

        .brand-name {
            font-size: 23px;

            font-weight: 700;

            color: var(--purple-text);
        }

        .brand-name span {
            color: var(--lavender-dark);
        }


        /* =====================================================
           PROFILE
           ===================================================== */

        .profile-card {
            background: rgba(255, 255, 255, 0.68);

            border: 1px solid rgba(255, 255, 255, 0.85);

            border-radius: 18px;

            padding: 14px;

            display: flex;
            align-items: center;

            gap: 11px;

            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 42px;
            height: 42px;

            border-radius: 13px;

            background: var(--lavender);

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: 700;
        }

        .profile-info strong {
            display: block;

            color: var(--purple-text);

            font-size: 13px;
        }

        .profile-info span {
            display: block;

            color: #8a7e91;

            font-size: 10px;

            margin-top: 2px;
        }


        /* =====================================================
           NAVIGATION
           ===================================================== */

        .nav-title {
            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1.2px;

            color: #9a8da0;

            font-weight: 700;

            padding: 0 12px 10px;
        }

        .nav-menu {
            display: flex;

            flex-direction: column;

            gap: 5px;
        }

        .nav-item {
            display: flex;

            align-items: center;

            gap: 13px;

            padding: 12px 13px;

            border-radius: 13px;

            color: #6f6575;

            font-size: 13px;

            font-weight: 600;

            transition: 0.25s ease;
        }

        .nav-item i {
            width: 18px;

            text-align: center;

            font-size: 14px;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.68);

            color: var(--lavender-dark);

            transform: translateX(2px);
        }

        .nav-item.active {
            background: white;

            color: var(--lavender-dark);

            box-shadow:
                0 6px 18px rgba(90, 70, 110, 0.07);
        }


        /* Logout */

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout {
            color: #a26f7c;
        }

        .logout:hover {
            color: #985465;

            background: rgba(255, 241, 244, 0.75);
        }


        /* =====================================================
           MAIN
           ===================================================== */

        .main {
            margin-left: 245px;

            min-height: 100vh;

            padding: 30px 38px;
        }


        /* =====================================================
           TOP BAR
           ===================================================== */

        .topbar {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;
        }

        .page-title h1 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 31px;

            margin-bottom: 5px;
        }

        .page-title h1 span {
            color: var(--lavender-dark);
        }

        .page-title p {
            color: #877d8c;

            font-size: 13px;
        }

        .notification {
            width: 43px;
            height: 43px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: white;

            border: 1px solid var(--border);

            border-radius: 13px;

            color: var(--purple-text);

            cursor: pointer;

            position: relative;
        }

        .notification::after {
            content: "";

            position: absolute;

            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: var(--mint-dark);

            top: 10px;
            right: 10px;
        }


        /* =====================================================
           HERO SEARCH SECTION
           ===================================================== */

        .search-hero {
            position: relative;

            overflow: hidden;

            background:
                linear-gradient(
                    120deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            border-radius: 24px;

            padding: 32px;

            margin-bottom: 23px;

            border: 1px solid rgba(255, 255, 255, 0.8);

            min-height: 235px;

            display: flex;

            align-items: center;
        }

        .hero-content {
            max-width: 650px;

            position: relative;

            z-index: 2;
        }

        .hero-tag {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            background: rgba(255, 255, 255, 0.75);

            padding: 7px 11px;

            border-radius: 20px;

            color: var(--mint-dark);

            font-size: 10px;

            font-weight: 700;

            margin-bottom: 12px;
        }

        .hero-content h2 {
            font-family: "Playfair Display", serif;

            font-size: 27px;

            color: var(--purple-text);

            margin-bottom: 7px;
        }

        .hero-content h2 span {
            color: var(--lavender-dark);
        }

        .hero-content p {
            color: #776d7c;

            font-size: 12px;

            line-height: 1.7;

            margin-bottom: 20px;

            max-width: 570px;
        }


        /* Food Illustration */

        .food-decoration {
            position: absolute;

            right: 45px;
            top: 50%;

            transform: translateY(-50%);

            display: flex;

            align-items: center;

            gap: 8px;

            z-index: 1;
        }

        .food-circle {
            width: 65px;
            height: 65px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.65);

            font-size: 32px;

            box-shadow:
                0 8px 20px rgba(90, 70, 110, 0.07);
        }

        .food-circle:nth-child(2) {
            width: 82px;
            height: 82px;

            font-size: 40px;
        }


        /* =====================================================
           SEARCH BOX
           ===================================================== */

        .search-box {
            background: white;

            border: 1px solid rgba(255, 255, 255, 0.9);

            border-radius: 17px;

            padding: 7px;

            display: flex;

            align-items: center;

            max-width: 640px;

            box-shadow:
                0 8px 25px rgba(92, 72, 111, 0.08);
        }

        .search-box i {
            width: 42px;

            text-align: center;

            color: var(--mint-dark);

            font-size: 14px;
        }

        .search-box input {
            flex: 1;

            height: 43px;

            border: none;

            outline: none;

            color: var(--dark-text);

            font-size: 12px;

            background: transparent;
        }

        .search-box input::placeholder {
            color: #aaa1ad;
        }

        .search-btn {
            height: 42px;

            padding: 0 19px;

            border: none;

            border-radius: 11px;

            background: var(--lavender-dark);

            color: white;

            font-size: 11px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.25s ease;
        }

        .search-btn:hover {
            transform: translateY(-1px);

            box-shadow:
                0 7px 18px rgba(128, 105, 159, 0.22);
        }


        /* =====================================================
           QUICK INGREDIENTS
           ===================================================== */

        .quick-section {
            background: white;

            border: 1px solid var(--border);

            border-radius: 19px;

            padding: 20px 22px;

            margin-bottom: 23px;

            box-shadow: var(--shadow);
        }

        .quick-header {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 13px;
        }

        .quick-header h3 {
            color: var(--purple-text);

            font-size: 14px;
        }

        .quick-header span {
            color: #9a919e;

            font-size: 10px;
        }

        .ingredient-chips {
            display: flex;

            flex-wrap: wrap;

            gap: 9px;
        }

        .ingredient-chip {
            display: flex;

            align-items: center;

            gap: 6px;

            border: 1px solid var(--border);

            background: #fcfbfd;

            color: #746a79;

            border-radius: 20px;

            padding: 8px 12px;

            font-size: 10px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.2s ease;
        }

        .ingredient-chip:hover {
            background: var(--mint-light);

            color: var(--mint-dark);

            border-color: var(--mint);
        }


        /* =====================================================
           SELECTED INGREDIENTS
           ===================================================== */

        .selected-section {
            background: white;

            border: 1px solid var(--border);

            border-radius: 19px;

            padding: 20px 22px;

            margin-bottom: 23px;

            box-shadow: var(--shadow);
        }

        .selected-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 13px;
        }

        .selected-header h3 {
            font-size: 14px;

            color: var(--purple-text);
        }

        .selected-count {
            background: var(--lavender-light);

            color: var(--lavender-dark);

            padding: 5px 9px;

            border-radius: 8px;

            font-size: 9px;

            font-weight: 700;
        }

        .selected-ingredients {
            display: flex;

            flex-wrap: wrap;

            gap: 8px;

            min-height: 34px;
        }

        .selected-empty {
            color: #aaa2ad;

            font-size: 10px;

            padding: 8px 0;
        }

        .selected-tag {
            display: flex;

            align-items: center;

            gap: 7px;

            padding: 7px 10px;

            border-radius: 10px;

            background: var(--mint-light);

            color: var(--mint-dark);

            font-size: 10px;

            font-weight: 600;
        }

        .remove-tag {
            border: none;

            background: transparent;

            color: var(--mint-dark);

            cursor: pointer;

            font-size: 10px;
        }


        /* =====================================================
           RECOMMENDATION SETTINGS
           ===================================================== */

        .settings {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 14px;

            margin-bottom: 23px;
        }

        .setting-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 17px;

            padding: 17px;

            box-shadow: var(--shadow);
        }

        .setting-card label {
            display: block;

            color: #77707e;

            font-size: 10px;

            font-weight: 700;

            margin-bottom: 8px;
        }

        .setting-card select {
            width: 100%;

            height: 39px;

            border: 1px solid var(--border);

            border-radius: 10px;

            padding: 0 9px;

            outline: none;

            color: #6d6472;

            background: #fcfbfd;

            font-size: 10px;
        }

        .setting-card select:focus {
            border-color: var(--lavender);
        }


        /* =====================================================
           INFO CARDS
           ===================================================== */

        .info-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 14px;
        }

        .info-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 17px;

            padding: 18px;

            display: flex;

            gap: 12px;

            align-items: flex-start;

            box-shadow: var(--shadow);
        }

        .info-icon {
            width: 39px;
            height: 39px;

            flex-shrink: 0;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 14px;
        }

        .info-card:nth-child(2) .info-icon {
            background: var(--mint-light);

            color: var(--mint-dark);
        }

        .info-card:nth-child(3) .info-icon {
            background: #f5eef6;

            color: #a071a0;
        }

        .info-card h4 {
            color: var(--purple-text);

            font-size: 11px;

            margin-bottom: 4px;
        }

        .info-card p {
            color: #938a97;

            font-size: 9px;

            line-height: 1.55;
        }


        /* =====================================================
           SEARCH RESULT MESSAGE
           ===================================================== */

        .result-message {
            display: none;

            margin-top: 20px;

            padding: 15px 18px;

            background: var(--mint-light);

            border: 1px solid #d2ebe4;

            border-radius: 13px;

            color: var(--mint-dark);

            font-size: 11px;

            font-weight: 600;
        }

        .result-message.show {
            display: block;
        }


        /* =====================================================
           MOBILE MENU
           ===================================================== */

        .mobile-menu-btn {
            display: none;

            width: 42px;
            height: 42px;

            border: 1px solid var(--border);

            background: white;

            border-radius: 12px;

            color: var(--purple-text);

            cursor: pointer;
        }


        /* =====================================================
           RESPONSIVE
           ===================================================== */

        @media (max-width: 1000px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;

                padding: 25px;
            }

            .food-decoration {
                right: 20px;

                opacity: 0.55;
            }

            .settings,
            .info-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 800px) {

            .sidebar {
                transform: translateX(-100%);

                transition: 0.3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;

                padding: 20px;
            }

            .mobile-menu-btn {
                display: flex;

                align-items: center;
                justify-content: center;
            }

            .notification {
                display: none;
            }

            .food-decoration {
                display: none;
            }

            .settings,
            .info-grid {
                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 550px) {

            .page-title h1 {
                font-size: 26px;
            }

            .search-hero {
                padding: 22px;

                min-height: auto;
            }

            .hero-content h2 {
                font-size: 23px;
            }

            .search-box {
                flex-wrap: wrap;

                padding: 7px;
            }

            .search-box input {
                min-width: 100%;

                margin-bottom: 5px;
            }

            .search-btn {
                width: 100%;
            }

            .quick-section,
            .selected-section {
                padding: 17px;
            }

        }


        /* Recipe results: same discovery behaviour as AI Recommendations */
        .recipe-results-section { margin: 24px 0 28px; }
        .results-heading { display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:15px; }
        .results-heading h3 { color:var(--purple-text); font-size:19px; }
        .results-heading p { color:#938a97; font-size:11px; margin-top:5px; }
        .results-actions { display:flex; align-items:center; gap:10px; }
        .results-count { color:var(--lavender-dark); background:var(--lavender-light); padding:8px 11px; border-radius:10px; font-size:10px; font-weight:700; }
        .refresh-recipes { border:0; border-radius:11px; padding:11px 16px; background:var(--lavender-dark); color:#fff; font-size:11px; font-weight:700; cursor:pointer; }
        .refresh-recipes:hover { filter:brightness(1.06); transform:translateY(-1px); }
        .recipe-filter-bar { display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; background:#fff; border:1px solid var(--border); border-radius:17px; padding:16px; margin-bottom:16px; box-shadow:var(--shadow); }
        .recipe-filter-bar label { display:block; color:#77707e; font-size:10px; font-weight:700; margin-bottom:7px; }
        .recipe-filter-bar select,.recipe-filter-bar input { width:100%; height:39px; border:1px solid var(--border); border-radius:10px; padding:0 10px; background:#fcfbfd; color:#6d6472; outline:none; font-size:11px; }
        .ingredient-results-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:17px; }
        .ingredient-recipe-card { min-width:0; background:#fff; border:1px solid var(--border); border-radius:17px; overflow:hidden; box-shadow:var(--shadow); display:flex; flex-direction:column; }
        .ingredient-recipe-card img,.recipe-image-placeholder { width:100%; height:175px; object-fit:cover; background:linear-gradient(135deg,#eee8f7,#e8f6f2); }
        .recipe-image-placeholder { display:grid; place-items:center; color:var(--lavender-dark); font-size:40px; }
        .ingredient-recipe-body { padding:14px; display:flex; flex-direction:column; gap:8px; flex:1; }
        .ingredient-recipe-body h4 { color:var(--purple-text); font-size:14px; line-height:1.35; }
        .recipe-meta { color:#8c8292; font-size:10px; line-height:1.5; }
        .recipe-ingredients { color:#6e6574; font-size:10px; line-height:1.55; }
        .recipe-stats { color:#6f6575; font-size:10px; }
        .recipe-card-actions { display:flex; gap:8px; margin-top:auto; padding-top:5px; }
        .recipe-card-actions a,.recipe-card-actions button { border:0; border-radius:9px; padding:9px 11px; font-size:10px; font-weight:700; cursor:pointer; }
        .view-recipe-btn { background:var(--lavender-dark); color:#fff; }
        .favorite-recipe-btn { background:var(--mint-light); color:var(--mint-dark); }
        .no-recipes { grid-column:1/-1; background:#fff; border:1px dashed var(--border); border-radius:16px; padding:35px 18px; text-align:center; color:#877d8c; font-size:12px; }
        .results-note { margin-top:12px; color:#938a97; font-size:10px; }
        @media(max-width:1100px){.ingredient-results-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}
        @media(max-width:700px){.recipe-filter-bar{grid-template-columns:1fr;}.ingredient-results-grid{grid-template-columns:1fr;}.results-heading{align-items:flex-start;}}

    </style>

    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>


<body>


    <!-- =====================================================
         SIDEBAR
         ===================================================== -->

    <aside class="sidebar" id="sidebar">


        <!-- BRAND -->

        <a href="index.php" class="brand">

            <img
                src="assets/images/logo.png"
                alt="SmartBite Logo"
            >

            <span class="brand-name">
                Smart<span>Bite</span>
            </span>

        </a>


        <!-- PROFILE -->

        <div class="profile-card">

            <div class="profile-avatar">
                M
            </div>

            <div class="profile-info">

                <strong>
                    Muskan
                </strong>

                <span>
                    Food Explorer
                </span>

            </div>

        </div>


        <!-- NAVIGATION -->

        <div class="nav-title">
            Menu
        </div>


        <nav class="nav-menu">


            <a href="dashboard.php" class="nav-item">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>


            <a href="preferences.php" class="nav-item">

                <i class="fa-solid fa-sliders"></i>

                My Preferences

            </a>


            <a href="recommendations.php" class="nav-item">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

                AI Recommendations

            </a>


            <a href="ingredients.php" class="nav-item active">

                <i class="fa-solid fa-kitchen-set"></i>

                Cook With What I Have

            </a>


            <a href="favorites.php" class="nav-item">

                <i class="fa-solid fa-heart"></i>

                My Favorites

            </a>


            <a href="history.php" class="nav-item">

                <i class="fa-solid fa-clock-rotate-left"></i>

                Recommendation History

            </a>


            <a href="profile.php" class="nav-item">

                <i class="fa-solid fa-user"></i>

                My Profile

            </a>


        </nav>


        <!-- LOGOUT -->

        <div class="sidebar-bottom">

            <a
                href="index.php"
                class="nav-item logout"
                id="logoutBtn"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>


    </aside>



    <!-- =====================================================
         MAIN
         ===================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">

                <h1>
                    Cook With <span>What I Have</span>
                </h1>

                <p>
                    Enter the ingredients in your kitchen and discover delicious recipes.
                </p>

            </div>


            <button
                class="notification"
                id="notificationBtn"
            >

                <i class="fa-regular fa-bell"></i>

            </button>


            <button
                class="mobile-menu-btn"
                id="mobileMenuBtn"
            >

                <i class="fa-solid fa-bars"></i>

            </button>

        </header>



        <!-- =====================================================
             HERO SEARCH
             ===================================================== -->

        <section class="search-hero">


            <div class="hero-content">


                <div class="hero-tag">

                    <i class="fa-solid fa-wand-magic-sparkles"></i>

                    Smart Ingredient Search

                </div>


                <h2>
                    What's in your <span>kitchen?</span>
                </h2>


                <p>
                    Don't know what to cook? Tell SmartBite what ingredients
                    you already have. We'll find recipes that make the most
                    of what is available in your kitchen.
                </p>


                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>


                    <input
                        type="text"
                        id="ingredientInput"
                        placeholder="Type an ingredient, e.g. rice, tomato, onion..."
                        autocomplete="off"
                    >


                    <button
                        class="search-btn"
                        id="addIngredientBtn"
                    >

                        <i class="fa-solid fa-plus"></i>

                        Add Ingredient

                    </button>

                </div>


            </div>


            <!-- FOOD DECORATION -->

            <div class="food-decoration">

                <div class="food-circle">
                    🍅
                </div>

                <div class="food-circle">
                    🍚
                </div>

                <div class="food-circle">
                    🥕
                </div>

            </div>


        </section>



        <!-- =====================================================
             QUICK INGREDIENTS
             ===================================================== -->

        <section class="quick-section">


            <div class="quick-header">

                <h3>
                    Popular Ingredients
                </h3>

                <span>
                    Tap to add
                </span>

            </div>


            <div class="ingredient-chips">


                <button class="ingredient-chip" data-ingredient="Rice">
                    🍚 Rice
                </button>


                <button class="ingredient-chip" data-ingredient="Tomato">
                    🍅 Tomato
                </button>


                <button class="ingredient-chip" data-ingredient="Onion">
                    🧅 Onion
                </button>


                <button class="ingredient-chip" data-ingredient="Potato">
                    🥔 Potato
                </button>


                <button class="ingredient-chip" data-ingredient="Egg">
                    🥚 Egg
                </button>


                <button class="ingredient-chip" data-ingredient="Paneer">
                    🧀 Paneer
                </button>


                <button class="ingredient-chip" data-ingredient="Carrot">
                    🥕 Carrot
                </button>


                <button class="ingredient-chip" data-ingredient="Capsicum">
                    🫑 Capsicum
                </button>


                <button class="ingredient-chip" data-ingredient="Dal">
                    🫘 Dal
                </button>


                <button class="ingredient-chip" data-ingredient="Spinach">
                    🌿 Spinach
                </button>


            </div>


        </section>



        <!-- =====================================================
             SELECTED INGREDIENTS
             ===================================================== -->

        <section class="selected-section">


            <div class="selected-header">

                <h3>
                    Ingredients You Have
                </h3>

                <span
                    class="selected-count"
                    id="selectedCount"
                >
                    0 ingredients
                </span>

            </div>


            <div
                class="selected-ingredients"
                id="selectedIngredients"
            >

                <div class="selected-empty">
                    Add ingredients above to start finding recipes.
                </div>

            </div>


        </section>



        <!-- =====================================================
             SEARCH SETTINGS
             ===================================================== -->

        <section class="settings">


            <div class="setting-card">

                <label for="matchType">
                    Recipe Matching
                </label>

                <select id="matchType">

                    <option value="maximum">
                        Use maximum ingredients
                    </option>

                    <option value="exact">
                        Match all ingredients
                    </option>

                    <option value="partial">
                        Allow missing ingredients
                    </option>

                </select>

            </div>


            <div class="setting-card">

                <label for="dietType">
                    Food Preference
                </label>

                <select id="dietType">

                    <option value="any">
                        Any
                    </option>

                    <option value="vegetarian">
                        Vegetarian
                    </option>

                    <option value="non-vegetarian">
                        Non-Vegetarian
                    </option>

                    <option value="eggetarian">
                        Eggetarian
                    </option>

                </select>

            </div>


            <div class="setting-card">

                <label for="mealType">
                    Meal Type
                </label>

                <select id="mealType">

                    <option value="any">
                        Any Meal
                    </option>

                    <option value="breakfast">
                        Breakfast
                    </option>

                    <option value="lunch">
                        Lunch
                    </option>

                    <option value="dinner">
                        Dinner
                    </option>

                    <option value="snacks">
                        Snacks
                    </option>

                </select>

            </div>


        </section>



        <!-- =====================================================
             RECIPE RESULTS
             ===================================================== -->
        <section class="recipe-results-section" id="recipeResultsSection">
            <div class="results-heading">
                <div>
                    <h3>Recipes You Can Make</h3>
                    <p>Browse 30 recipes at a time. Refresh to discover the next dishes.</p>
                </div>
                <div class="results-actions">
                    <span class="results-count" id="recipeCount">Loading recipes...</span>
                    <button class="refresh-recipes" type="button" id="refreshRecipes"><i class="fa-solid fa-rotate"></i> Refresh</button>
                </div>
            </div>
            <div class="recipe-filter-bar">
                <div>
                    <label for="resultDietFilter">Food Preference</label>
                    <select id="resultDietFilter">
                        <option value="any">All food</option>
                        <option value="vegetarian">Vegetarian (includes Vegan)</option>
                        <option value="non-vegetarian">Non-Vegetarian</option>
                        <option value="eggetarian">Eggetarian</option>
                    </select>
                </div>
                <div>
                    <label for="resultMealFilter">Meal Type</label>
                    <select id="resultMealFilter">
                        <option value="any">Any meal</option>
                        <option value="breakfast">Breakfast</option>
                        <option value="lunch">Lunch</option>
                        <option value="dinner">Dinner</option>
                        <option value="snacks">Snacks</option>
                        <option value="dessert">Dessert</option>
                    </select>
                </div>
                <div>
                    <label for="resultIngredientFilter">Find by ingredient</label>
                    <input id="resultIngredientFilter" type="text" placeholder="e.g. tomato, onion, rice">
                </div>
            </div>
            <div class="ingredient-results-grid" id="ingredientRecipeGrid" aria-live="polite">
                <div class="no-recipes">Loading recipes...</div>
            </div>
            <p class="results-note" id="resultsNote">Add ingredients above or use the filters to narrow down recipes.</p>
        </section>

        <!-- =====================================================
             HOW IT WORKS
             ===================================================== -->

        <section class="info-grid">


            <div class="info-card">

                <div class="info-icon">

                    <i class="fa-solid fa-basket-shopping"></i>

                </div>

                <div>

                    <h4>
                        1. Add Ingredients
                    </h4>

                    <p>
                        Enter the ingredients you already have in your kitchen.
                    </p>

                </div>

            </div>


            <div class="info-card">

                <div class="info-icon">

                    <i class="fa-solid fa-brain"></i>

                </div>

                <div>

                    <h4>
                        2. Smart Matching
                    </h4>

                    <p>
                        SmartBite compares your ingredients with its recipe dataset.
                    </p>

                </div>

            </div>


            <div class="info-card">

                <div class="info-icon">

                    <i class="fa-solid fa-bowl-food"></i>

                </div>

                <div>

                    <h4>
                        3. Discover Recipes
                    </h4>

                    <p>
                        Get recipes ranked by how well they match what you have.
                    </p>

                </div>

            </div>


        </section>



        <!-- RESULT MESSAGE -->

        <div
            class="result-message"
            id="resultMessage"
        >

            <i class="fa-solid fa-circle-check"></i>

            Ingredients added! Your recipes will be matched based on these ingredients.

        </div>


    </main>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script>
(() => {
    'use strict';
    const allRecipes = <?php echo $recipesJson; ?>;
    const PAGE_SIZE = 30;
    let selectedIngredients = [];
    let batchIndex = 0;
    let filteredRecipes = [];
    const $ = (id) => document.getElementById(id);
    const normalize = (v) => String(v ?? '').toLowerCase().trim();
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const recipeIngredients = (r) => Array.isArray(r.ingredients_list) ? r.ingredients_list : [];

    function dietMatches(recipeDiet, wanted) {
        const d = normalize(recipeDiet).replace(/[ _]/g, '-');
        if (wanted === 'any') return true;
        if (wanted === 'vegetarian') return (d.includes('vegetarian') && !d.includes('non-vegetarian') && !d.includes('nonvegetarian')) || d === 'vegan' || d === 'veg';
        if (wanted === 'non-vegetarian') return d.includes('non-vegetarian') || d.includes('nonvegetarian') || d === 'non-veg' || d === 'nonveg';
        if (wanted === 'eggetarian') return d.includes('eggetarian') || d === 'egg';
        return true;
    }

    function getIngredientTerms() {
        const typed = $('resultIngredientFilter').value.split(',').map(x => x.trim()).filter(Boolean);
        return [...new Set([...selectedIngredients, ...typed].map(normalize).filter(Boolean))];
    }

    function filterRecipes() {
        const diet = $('resultDietFilter').value;
        const meal = $('resultMealFilter').value;
        const terms = getIngredientTerms();
        const matchType = $('matchType').value;
        filteredRecipes = allRecipes.map(r => {
            const ingText = recipeIngredients(r).join(' ').toLowerCase() + ' ' + String(r.ingredients || '').toLowerCase();
            const matched = terms.filter(term => ingText.includes(term));
            return {...r, _matched: matched.length, _terms: terms.length};
        }).filter(r => {
            if (!dietMatches(r.diet, diet)) return false;
            if (meal !== 'any' && !normalize(r.meal_type).includes(meal)) return false;
            if (terms.length) {
                if (matchType === 'exact' && r._matched !== terms.length) return false;
                if (matchType !== 'exact' && r._matched === 0) return false;
            }
            return true;
        });
        if (terms.length) filteredRecipes.sort((a,b) => b._matched - a._matched || String(a.name).localeCompare(String(b.name)));
        else filteredRecipes.sort((a,b) => String(a.name).localeCompare(String(b.name)));
        batchIndex = 0;
        renderBatch();
    }

    function card(r) {
        const image = r.image_resolved
            ? `<img src="${esc(r.image_resolved)}" alt="${esc(r.name)}" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"> <div class="recipe-image-placeholder" style="display:none">🍲</div>`
            : `<div class="recipe-image-placeholder">🍲</div>`;
        const ingredients = recipeIngredients(r).slice(0, 6).join(', ');
        return `<article class="ingredient-recipe-card">
            ${image}
            <div class="ingredient-recipe-body">
                <h4>${esc(r.name)}</h4>
                <p class="recipe-meta">${esc(r.cuisine || 'Indian')} · ${esc(r.meal_type || 'Meal')} · ${esc(r.diet || 'Not specified')}</p>
                <p class="recipe-ingredients"><strong>Ingredients:</strong> ${esc(ingredients || r.ingredients || 'See recipe details')}</p>
                <p class="recipe-stats">⏱ ${Number(r.cooking_time || 0)} min &nbsp; · &nbsp; ${Number(r.calories || 0)} kcal &nbsp; · &nbsp; ₹${Number(r.price || 0)}</p>
                <div class="recipe-card-actions">
                    <a class="view-recipe-btn" href="recipe-details.php?id=${encodeURIComponent(r.id)}">View Recipe</a>
                    <button class="favorite-recipe-btn" type="button" data-favorite="${Number(r.id)}">♡ Favorite</button>
                </div>
            </div>
        </article>`;
    }

    function renderBatch() {
        const grid = $('ingredientRecipeGrid');
        const total = filteredRecipes.length;
        if (!total) {
            grid.innerHTML = '<div class="no-recipes"><i class="fa-solid fa-bowl-food"></i><br><br>No matching recipes found. Try different ingredients or filters.</div>';
            $('recipeCount').textContent = '0 recipes';
            $('resultsNote').textContent = 'Change your filters or remove an ingredient to see more recipes.';
            return;
        }
        const start = batchIndex * PAGE_SIZE;
        const end = Math.min(start + PAGE_SIZE, total);
        const visible = filteredRecipes.slice(start, end);
        grid.innerHTML = visible.map(card).join('');
        $('recipeCount').textContent = `${start + 1}–${end} of ${total} recipes`;
        $('resultsNote').textContent = total > PAGE_SIZE ? `Showing ${visible.length} recipes. Click Refresh to see the next batch.` : `Showing all ${total} matching recipes.`;
    }

    function updateSelected() {
        const box = $('selectedIngredients');
        $('selectedCount').textContent = `${selectedIngredients.length} ingredient${selectedIngredients.length === 1 ? '' : 's'}`;
        if (!selectedIngredients.length) {
            box.innerHTML = '<div class="selected-empty">Add ingredients above to start finding recipes.</div>';
        } else {
            box.innerHTML = selectedIngredients.map((name, i) => `<span class="selected-tag">${esc(name)} <button class="remove-tag" type="button" data-remove-ingredient="${i}" aria-label="Remove ${esc(name)}"><i class="fa-solid fa-xmark"></i></button></span>`).join('');
        }
    }

    function addIngredient(value) {
        const name = String(value || '').trim().replace(/\s+/g, ' ');
        if (!name) return;
        if (!selectedIngredients.some(x => normalize(x) === normalize(name))) selectedIngredients.push(name);
        $('ingredientInput').value = '';
        updateSelected();
        filterRecipes();
        $('resultMessage').classList.add('show');
        $('resultMessage').innerHTML = '<i class="fa-solid fa-circle-check"></i> Recipes updated using your selected ingredients.';
    }

    $('addIngredientBtn').addEventListener('click', () => addIngredient($('ingredientInput').value));
    $('ingredientInput').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); addIngredient(e.target.value); } });
    document.querySelectorAll('.ingredient-chip').forEach(btn => btn.addEventListener('click', () => addIngredient(btn.dataset.ingredient)));
    $('selectedIngredients').addEventListener('click', e => {
        const btn = e.target.closest('[data-remove-ingredient]');
        if (!btn) return;
        selectedIngredients.splice(Number(btn.dataset.removeIngredient), 1);
        updateSelected();
        filterRecipes();
    });
    $('refreshRecipes').addEventListener('click', () => {
        const pages = Math.ceil(filteredRecipes.length / PAGE_SIZE);
        if (pages <= 1) { batchIndex = 0; }
        else batchIndex = (batchIndex + 1) % pages;
        renderBatch();
        $('recipeResultsSection').scrollIntoView({behavior:'smooth', block:'start'});
    });
    ['resultDietFilter','resultMealFilter','resultIngredientFilter','matchType','dietType','mealType'].forEach(id => {
        $(id).addEventListener(id === 'resultIngredientFilter' ? 'input' : 'change', () => {
            // Keep the original preference controls in sync with the visible result filters.
            if (id === 'dietType') $('resultDietFilter').value = $('dietType').value;
            if (id === 'mealType') $('resultMealFilter').value = $('mealType').value;
            if (id === 'resultDietFilter') $('dietType').value = $('resultDietFilter').value;
            if (id === 'resultMealFilter') $('mealType').value = $('resultMealFilter').value;
            filterRecipes();
        });
    });
    document.addEventListener('click', async e => {
        const fav = e.target.closest('[data-favorite]');
        if (!fav) return;
        fav.disabled = true;
        try {
            const response = await fetch('api/index.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'favorite_toggle', recipe_id:Number(fav.dataset.favorite)})});
            const data = await response.json();
            if (!response.ok || !data.ok) throw new Error(data.message || 'Could not update favorite.');
            fav.textContent = data.saved ? '♥ Saved' : '♡ Favorite';
        } catch (err) { alert(err.message || 'Please sign in to save favorites.'); }
        finally { fav.disabled = false; }
    });
    $('mobileMenuBtn').addEventListener('click', () => $('sidebar').classList.toggle('open'));
    $('logoutBtn').addEventListener('click', async e => {
        e.preventDefault();
        try { await fetch('api/index.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'logout'})}); } catch (_) {}
        window.location.href = 'index.php';
    });
    $('notificationBtn').addEventListener('click', () => alert('You are all caught up!'));
    // Sync the existing settings selectors to the new filters on first load.
    $('dietType').value = 'any';
    $('mealType').value = 'any';
    filterRecipes();
})();
</script>
</body>

</html>