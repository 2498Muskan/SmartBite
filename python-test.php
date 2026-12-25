
<?php
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/includes/config.php';

$pdo = db();
$recipes = array_map(
    'recipe_public',
    $pdo->query('SELECT * FROM recipes')->fetchAll()
);

$input = [
    'query' => 'tomato rice',
    'diet' => 'Vegetarian',
    'cuisine' => 'South Indian',
    'recipes' => $recipes
];

$py = __DIR__ . '/python/recommend.py';
$python = getenv('SMARTBITE_PYTHON')
    ?: (PHP_OS_FAMILY === 'Windows' ? 'C:\\Windows\\py.exe' : 'python3');

$cmd = escapeshellarg($python) . ' '
    . escapeshellarg($py) . ' '
    . escapeshellarg(base64_encode(
        json_encode($input, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    ));

echo "Python setting: $python\n";
echo "Recipes loaded: " . count($recipes) . "\n\n";
echo "Command output:\n";

$result = shell_exec($cmd . ' 2>&1');
echo $result ?? 'No output returned.';
