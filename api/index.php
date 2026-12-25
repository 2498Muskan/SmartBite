
<?php

require_once __DIR__ . '/../includes/config.php';

try {
    $d = input_data();
    $action = clean_text($_GET['action'] ?? $d['action'] ?? '', 80);
    $pdo = db();

    switch ($action) {

        case 'register':
            $first = clean_text($d['firstName'] ?? $d['first_name'] ?? '', 80);
            $last = clean_text($d['lastName'] ?? $d['last_name'] ?? '', 80);
            $email = strtolower(clean_text($d['email'] ?? '', 190));
            $pass = (string)($d['password'] ?? '');

            if ($first === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
                json_out([
                    'ok' => false,
                    'message' => 'Enter your first name, a valid email, and a password of at least 8 characters.'
                ], 422);
            }

            if (
                array_key_exists('terms', $d) &&
                !in_array($d['terms'], [true, 'true', 'on', '1', 1], true)
            ) {
                json_out(['ok' => false, 'message' => 'Please accept the terms to continue.'], 422);
            }

            $st = $pdo->prepare(
                'INSERT INTO users(first_name, last_name, email, password_hash) VALUES(?,?,?,?)'
            );

            try {
                $st->execute([$first, $last, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    json_out(['ok' => false, 'message' => 'An account with this email already exists.'], 409);
                }
                throw $e;
            }

            $id = (int)$pdo->lastInsertId();
            $pdo->prepare('INSERT INTO user_preferences(user_id) VALUES(?)')->execute([$id]);

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $id,
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email,
                'role' => 'user'
            ];

            json_out([
                'ok' => true,
                'message' => 'Account created successfully.',
                'redirect' => 'dashboard.php'
            ]);
            break;

        case 'login':
            $email = strtolower(clean_text($d['email'] ?? '', 190));
            $pass = (string)($d['password'] ?? '');

            $st = $pdo->prepare(
                'SELECT id, first_name, last_name, email, password_hash, role
                 FROM users WHERE email = ? LIMIT 1'
            );
            $st->execute([$email]);
            $u = $st->fetch();

            if (!$u || !password_verify($pass, $u['password_hash'])) {
                json_out(['ok' => false, 'message' => 'Invalid email or password.'], 401);
            }

            session_regenerate_id(true);
            unset($u['password_hash']);
            $_SESSION['user'] = $u;

            json_out([
                'ok' => true,
                'message' => 'Welcome back!',
                'redirect' => $u['role'] === 'admin' ? 'admin-dashboard.php' : 'dashboard.php'
            ]);
            break;

        case 'admin_login':
            $email = strtolower(clean_text($d['email'] ?? $d['adminEmail'] ?? '', 190));
            $pass = (string)($d['password'] ?? $d['adminPassword'] ?? '');

            $st = $pdo->prepare(
                "SELECT id, first_name, last_name, email, password_hash, role
                 FROM users WHERE email = ? AND role = 'admin' LIMIT 1"
            );
            $st->execute([$email]);
            $u = $st->fetch();

            if (!$u || !password_verify($pass, $u['password_hash'])) {
                json_out(['ok' => false, 'message' => 'Invalid administrator credentials.'], 401);
            }

            session_regenerate_id(true);
            unset($u['password_hash']);
            $_SESSION['user'] = $u;

            json_out([
                'ok' => true,
                'message' => 'Administrator signed in.',
                'redirect' => 'admin-dashboard.php'
            ]);
            break;

        case 'logout':
            $_SESSION = [];
            session_regenerate_id(true);
            json_out(['ok' => true, 'redirect' => 'index.php']);
            break;

        case 'me':
            $u = current_user();
            if ($u) {
                unset($u['password_hash']);
            }
            json_out(['ok' => true, 'user' => $u]);
            break;

        case 'recipes':
            $q = clean_text($_GET['q'] ?? $d['q'] ?? '', 180);
            $ingredient = clean_text($_GET['ingredient'] ?? $d['ingredient'] ?? '', 300);

            $sql = 'SELECT r.*, COALESCE(AVG(rv.rating), 0) AS rating,
                           COUNT(DISTINCT rv.id) AS review_count
                    FROM recipes r
                    LEFT JOIN reviews rv ON rv.recipe_id = r.id
                    WHERE 1 = 1';
            $args = [];

            if ($q !== '') {
                $sql .= ' AND (r.name LIKE ? OR r.ingredients LIKE ? OR r.cuisine LIKE ?)';
                $like = '%' . $q . '%';
                array_push($args, $like, $like, $like);
            }

            if ($ingredient !== '') {
                foreach (array_filter(array_map('trim', explode(',', $ingredient))) as $ing) {
                    $sql .= ' AND r.ingredients LIKE ?';
                    $args[] = '%' . $ing . '%';
                }
            }

            foreach (['diet' => 'diet', 'cuisine' => 'cuisine', 'meal' => 'meal_type'] as $param => $col) {
                $v = clean_text($_GET[$param] ?? $d[$param] ?? '', 80);
                if ($v !== '' && stripos($v, 'any') === false) {
                    $sql .= " AND r.$col = ?";
                    $args[] = $v;
                }
            }

            $sql .= ' GROUP BY r.id ORDER BY r.created_at DESC LIMIT 100';
            $st = $pdo->prepare($sql);
            $st->execute($args);
            $rows = array_map('recipe_public', $st->fetchAll());

            json_out(['ok' => true, 'recipes' => $rows]);
            break;

        case 'recipe':
            $id = (int)($_GET['id'] ?? $d['id'] ?? 0);

            $st = $pdo->prepare(
                'SELECT r.*, COALESCE(AVG(rv.rating), 0) AS rating,
                        COUNT(rv.id) AS review_count
                 FROM recipes r
                 LEFT JOIN reviews rv ON rv.recipe_id = r.id
                 WHERE r.id = ?
                 GROUP BY r.id'
            );
            $st->execute([$id]);
            $r = $st->fetch();

            if (!$r) {
                json_out(['ok' => false, 'message' => 'Recipe not found.'], 404);
            }

            $r = recipe_public($r);

            $rv = $pdo->prepare(
                'SELECT rv.rating, rv.review_text, rv.created_at, u.first_name, u.last_name
                 FROM reviews rv
                 JOIN users u ON u.id = rv.user_id
                 WHERE rv.recipe_id = ?
                 ORDER BY rv.created_at DESC'
            );
            $rv->execute([$id]);
            $r['reviews'] = $rv->fetchAll();

            json_out(['ok' => true, 'recipe' => $r]);
            break;

        case 'favorite_toggle':
            $u = require_user();
            $id = (int)($d['recipe_id'] ?? $d['id'] ?? 0);

            if ($id < 1) {
                json_out(['ok' => false, 'message' => 'Invalid recipe ID.'], 422);
            }

            $chk = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND recipe_id = ?');
            $chk->execute([$u['id'], $id]);

            if ($chk->fetchColumn()) {
                $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND recipe_id = ?')
                    ->execute([$u['id'], $id]);
                $saved = false;
            } else {
                $pdo->prepare('INSERT IGNORE INTO favorites(user_id, recipe_id) VALUES(?, ?)')
                    ->execute([$u['id'], $id]);
                $saved = true;
            }

            json_out([
                'ok' => true,
                'saved' => $saved,
                'message' => $saved ? 'Added to favorites.' : 'Removed from favorites.'
            ]);
            break;

        case 'favorites':
            $u = require_user();
            $st = $pdo->prepare(
                'SELECT r.*, f.created_at AS favorited_at
                 FROM favorites f
                 JOIN recipes r ON r.id = f.recipe_id
                 WHERE f.user_id = ?
                 ORDER BY f.created_at DESC'
            );
            $st->execute([$u['id']]);

            json_out(['ok' => true, 'recipes' => array_map('recipe_public', $st->fetchAll())]);
            break;

        case 'preferences_get':
            $u = require_user();
            $st = $pdo->prepare('SELECT * FROM user_preferences WHERE user_id = ?');
            $st->execute([$u['id']]);

            json_out(['ok' => true, 'preferences' => $st->fetch() ?: []]);
            break;

        case 'preferences_save':
            $u = require_user();

            $vals = [
                clean_text($d['diet'] ?? 'Vegetarian', 40),
                clean_text($d['cuisine'] ?? 'Any Indian', 80),
                clean_text($d['meal'] ?? 'Any Meal', 40),
                max(0, (float)($d['budget'] ?? 100)),
                clean_text($d['calories'] ?? 'Below 400', 40),
                clean_text($d['spice'] ?? 'Medium', 30),
                clean_text($d['ingredients'] ?? '', 1000),
                clean_text($d['cooking_time'] ?? $d['cookingTime'] ?? 'Any', 40),
                max(1, min(30, (int)($d['servings'] ?? 2))),
                $u['id']
            ];

            $pdo->prepare(
                'INSERT INTO user_preferences
                 (diet, cuisine, meal, budget, calories, spice, ingredients, cooking_time, servings, user_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 diet = VALUES(diet),
                 cuisine = VALUES(cuisine),
                 meal = VALUES(meal),
                 budget = VALUES(budget),
                 calories = VALUES(calories),
                 spice = VALUES(spice),
                 ingredients = VALUES(ingredients),
                 cooking_time = VALUES(cooking_time),
                 servings = VALUES(servings)'
            )->execute($vals);

            json_out(['ok' => true, 'message' => 'Preferences saved.']);
            break;

        case 'profile_save':
            $u = require_user();
            $name = clean_text($d['fullName'] ?? $d['name'] ?? '', 160);
            $parts = preg_split('/\s+/', trim($name), 2);
            $first = $parts[0] ?? '';
            $last = $parts[1] ?? '';
            $email = strtolower(clean_text($d['email'] ?? $u['email'], 190));

            if ($first === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                json_out(['ok' => false, 'message' => 'Please enter a valid name and email.'], 422);
            }

            $pdo->prepare(
                'UPDATE users
                 SET first_name = ?, last_name = ?, email = ?, phone = ?, location = ?, about = ?
                 WHERE id = ?'
            )->execute([
                $first,
                $last,
                $email,
                clean_text($d['phone'] ?? '', 40),
                clean_text($d['location'] ?? '', 120),
                clean_text($d['about'] ?? '', 2000),
                $u['id']
            ]);

            $_SESSION['user'] = array_merge($u, [
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email
            ]);

            json_out(['ok' => true, 'message' => 'Profile updated.']);
            break;

        case 'review':
            $u = require_user();
            $id = (int)($d['recipe_id'] ?? $d['id'] ?? 0);

            if ($id < 1) {
                json_out(['ok' => false, 'message' => 'Invalid recipe ID.'], 422);
            }

            $rating = max(1, min(5, (int)($d['rating'] ?? 5)));
            $review = clean_text($d['review'] ?? $d['review_text'] ?? '', 2000);

            $pdo->prepare(
                'INSERT INTO reviews(user_id, recipe_id, rating, review_text)
                 VALUES(?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 rating = VALUES(rating),
                 review_text = VALUES(review_text),
                 created_at = CURRENT_TIMESTAMP'
            )->execute([$u['id'], $id, $rating, $review]);

            json_out(['ok' => true, 'message' => 'Review submitted.']);
            break;

        case 'recommend':
            $u = require_user();

            $st = $pdo->prepare('SELECT * FROM user_preferences WHERE user_id = ?');
            $st->execute([$u['id']]);
            $p = $st->fetch() ?: [];

            $query = clean_text($d['ingredients'] ?? $p['ingredients'] ?? '', 1000);
            $diet = clean_text($d['diet'] ?? $p['diet'] ?? '', 40);
            $cuisine = clean_text($d['cuisine'] ?? $p['cuisine'] ?? '', 80);

            $st = $pdo->query('SELECT * FROM recipes');
            $recipes = array_map('recipe_public', $st->fetchAll());

            $input = [
                'query' => $query,
                'diet' => $diet,
                'cuisine' => $cuisine,
                'recipes' => $recipes
            ];

            $py = __DIR__ . '/../python/recommend.py';

            $python = getenv('SMARTBITE_PYTHON') ?: (
                PHP_OS_FAMILY === 'Windows' ? 'C:\\Windows\\py.exe' : 'python3'
            );

            $jsonInput = json_encode(
                $input,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
            );

            $payload = base64_encode($jsonInput === false ? '{}' : $jsonInput);

            // UTF-8 mode prevents Windows console encoding from corrupting accented characters.
            $cmd = escapeshellarg($python)
                . ' -X utf8 '
                . escapeshellarg($py)
                . ' '
                . escapeshellarg($payload);

            $engine = 'PHP fallback';
            $results = null;

            if (function_exists('shell_exec')) {
                $nullDevice = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
                $candidate = @shell_exec($cmd . ' 2>' . $nullDevice);

                // Keep diagnostic details in Apache's error log.
                error_log('SmartBite Python command: ' . $cmd);

                if (is_string($candidate) && trim($candidate) !== '') {
                    // Remove a possible UTF-8 BOM and surrounding whitespace before decoding.
                    $candidate = preg_replace('/^\xEF\xBB\xBF/', '', trim($candidate));
                    $parsed = json_decode($candidate, true);

                    if (is_array($parsed) && json_last_error() === JSON_ERROR_NONE) {
                        $results = $parsed;
                        $engine = 'Python TF-IDF + cosine similarity';
                    } else {
                        error_log(
                            'SmartBite Python JSON error: ' . json_last_error_msg()
                        );
                        error_log(
                            'SmartBite Python output (first 1000 chars): '
                            . substr($candidate, 0, 1000)
                        );
                    }
                } else {
                    error_log('SmartBite Python returned empty output.');
                }
            } else {
                error_log('SmartBite: shell_exec is not available.');
            }

            // PHP fallback runs only if Python output could not be decoded.
            if (!is_array($results)) {
                $terms = preg_split('/\W+/u', strtolower($query), -1, PREG_SPLIT_NO_EMPTY);
                if (!is_array($terms)) {
                    $terms = [];
                }

                $results = [];

                foreach ($recipes as $r) {
                    $recipeDiet = (string)($r['diet'] ?? '');
                    $recipeCuisine = (string)($r['cuisine'] ?? '');
                    $recipeName = (string)($r['name'] ?? '');
                    $recipeIngredients = $r['ingredients'] ?? [];

                    if (is_array($recipeIngredients)) {
                        $recipeIngredients = implode(' ', $recipeIngredients);
                    } else {
                        $recipeIngredients = (string)$recipeIngredients;
                    }

                    if (
                        $diet !== '' &&
                        stripos($diet, 'any') === false &&
                        strcasecmp($recipeDiet, $diet) !== 0 &&
                        !(
                            strcasecmp($diet, 'Vegetarian') === 0 &&
                            strcasecmp($recipeDiet, 'Vegan') === 0
                        )
                    ) {
                        continue;
                    }

                    $score = 0.0;
                    $searchText = strtolower($recipeName . ' ' . $recipeIngredients);

                    foreach ($terms as $term) {
                        if (strlen($term) > 2 && strpos($searchText, $term) !== false) {
                            $score += 1.0;
                        }
                    }

                    if (
                        $cuisine !== '' &&
                        stripos($cuisine, 'any') === false &&
                        stripos($recipeCuisine, $cuisine) === false
                    ) {
                        $score *= 0.6;
                    }

                    $r['score'] = $score;
                    $results[] = $r;
                }

                usort($results, function ($a, $b) {
                    return ($b['score'] ?? 0) <=> ($a['score'] ?? 0);
                });

                $results = array_slice($results, 0, 12);
            }

            foreach ($results as $r) {
                if (isset($r['id'])) {
                    $pdo->prepare(
                        'INSERT INTO recommendation_history(user_id, recipe_id, score, reason)
                         VALUES(?, ?, ?, ?)'
                    )->execute([
                        $u['id'],
                        $r['id'],
                        (float)($r['score'] ?? 0),
                        $engine === 'Python TF-IDF + cosine similarity'
                            ? 'TF-IDF / preference match'
                            : 'PHP fallback / preference match'
                    ]);
                }
            }

            json_out([
                'ok' => true,
                'recipes' => $results,
                'engine' => $engine
            ]);
            break;

        case 'history':
            $u = require_user();

            $st = $pdo->prepare(
                'SELECT h.created_at AS recommended_at, h.score, h.reason, r.*
                 FROM recommendation_history h
                 JOIN recipes r ON r.id = h.recipe_id
                 WHERE h.user_id = ?
                 ORDER BY h.created_at DESC
                 LIMIT 100'
            );
            $st->execute([$u['id']]);

            json_out([
                'ok' => true,
                'recipes' => array_map('recipe_public', $st->fetchAll())
            ]);
            break;

        case 'recipe_save':
            $u = require_admin();
            $id = (int)($d['id'] ?? 0);
            $name = clean_text($d['name'] ?? $d['recipeName'] ?? '', 180);

            if ($name === '') {
                json_out(['ok' => false, 'message' => 'Recipe name is required.'], 422);
            }

            $ing = $d['ingredients'] ?? [];
            if (!is_array($ing)) {
                $ing = explode(',', (string)$ing);
            }

            $fields = [
                $name,
                clean_text($d['cuisine'] ?? 'Indian', 80),
                clean_text($d['meal_type'] ?? $d['mealType'] ?? 'Dinner', 40),
                clean_text($d['diet'] ?? 'Vegetarian', 40),
                implode(', ', array_map(fn($v) => clean_text($v, 80), $ing)),
                max(0, (int)($d['calories'] ?? 0)),
                max(0, (float)($d['price'] ?? 0)),
                max(1, (int)($d['cooking_time'] ?? $d['cookingTime'] ?? 30)),
                clean_text($d['spice_level'] ?? $d['spiceLevel'] ?? 'Medium', 30),
                clean_text($d['instructions'] ?? '', 10000),
                clean_text($d['image_url'] ?? '', 500)
            ];

            if ($id) {
                $fields[] = $id;
                $st = $pdo->prepare(
                    'UPDATE recipes
                     SET name = ?, cuisine = ?, meal_type = ?, diet = ?, ingredients = ?,
                         calories = ?, price = ?, cooking_time = ?, spice_level = ?,
                         instructions = ?, image_url = ?
                     WHERE id = ?'
                );
                $st->execute($fields);
            } else {
                $st = $pdo->prepare(
                    'INSERT INTO recipes
                     (name, cuisine, meal_type, diet, ingredients, calories, price,
                      cooking_time, spice_level, instructions, image_url, created_by)
                     VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $fields[] = $u['id'];
                $st->execute($fields);
                $id = (int)$pdo->lastInsertId();
            }

            json_out(['ok' => true, 'message' => 'Recipe saved.', 'id' => $id]);
            break;

        case 'recipe_delete':
            require_admin();
            $id = (int)($d['id'] ?? 0);

            $pdo->prepare('DELETE FROM recipes WHERE id = ?')->execute([$id]);

            json_out(['ok' => true, 'message' => 'Recipe deleted.']);
            break;

        case 'analytics':
            require_admin();

            $users = (int)$pdo->query(
                "SELECT COUNT(*) FROM users WHERE role = 'user'"
            )->fetchColumn();

            $recipesCount = (int)$pdo->query('SELECT COUNT(*) FROM recipes')->fetchColumn();
            $reviews = (int)$pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn();
            $favorites = (int)$pdo->query('SELECT COUNT(*) FROM favorites')->fetchColumn();

            $popular = $pdo->query(
                'SELECT r.name, COUNT(f.recipe_id) AS total
                 FROM recipes r
                 LEFT JOIN favorites f ON f.recipe_id = r.id
                 GROUP BY r.id
                 ORDER BY total DESC
                 LIMIT 8'
            )->fetchAll();

            $monthly = $pdo->query(
                "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS total
                 FROM users
                 GROUP BY month
                 ORDER BY month DESC
                 LIMIT 6"
            )->fetchAll();

            $cuisines = $pdo->query(
                'SELECT cuisine, COUNT(*) AS total
                 FROM recipes
                 GROUP BY cuisine
                 ORDER BY total DESC
                 LIMIT 8'
            )->fetchAll();

            json_out([
                'ok' => true,
                'stats' => [
                    'users' => $users,
                    'recipes' => $recipesCount,
                    'reviews' => $reviews,
                    'favorites' => $favorites
                ],
                'popular' => $popular,
                'monthly' => array_reverse($monthly),
                'cuisines' => $cuisines
            ]);
            break;

        default:
            json_out(['ok' => false, 'message' => 'Unknown action.'], 400);
            break;
    }

} catch (Throwable $e) {
    error_log('SmartBite API error: ' . $e->getMessage());

    json_out([
        'ok' => false,
        'message' => 'Server error. Check Apache/PHP logs and database setup.'
    ], 500);
}
