
<?php
require_once __DIR__ . '/db.php';

$email = 'admin@smartbite.com';
$password = 'Admin@12345';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = db()->prepare(
    "SELECT id FROM users WHERE email = ? LIMIT 1"
);
$stmt->execute([$email]);

if ($stmt->fetch()) {
    $stmt = db()->prepare(
        "UPDATE users SET password_hash = ?, role = 'admin'
         WHERE email = ?"
    );
    $stmt->execute([$hash, $email]);

    echo "Existing account updated to admin.";
} else {
    $stmt = db()->prepare(
        "INSERT INTO users
        (first_name, last_name, email, password_hash, role)
        VALUES (?, ?, ?, ?, 'admin')"
    );
    $stmt->execute([
        'SmartBite',
        'Admin',
        $email,
        $hash
    ]);

    echo "Admin account created successfully.";
}
?>
