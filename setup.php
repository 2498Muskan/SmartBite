<?php
require_once __DIR__.'/includes/config.php';
try {
 $pdo=db();
 $adminEmail='admin@smartbite.local';
 $check=$pdo->prepare('SELECT id FROM users WHERE email=?');$check->execute([$adminEmail]);
 if(!$check->fetchColumn()){
   $st=$pdo->prepare("INSERT INTO users(first_name,last_name,email,password_hash,role) VALUES(?,?,?,?, 'admin')");
   $st->execute(['SmartBite','Admin',$adminEmail,password_hash('Admin@123',PASSWORD_DEFAULT)]);
 }
 echo '<!doctype html><meta charset="utf-8"><title>SmartBite Setup</title><style>body{font:16px Arial;max-width:760px;margin:60px auto;line-height:1.6;padding:24px;background:#f6f8fa}section{background:white;padding:28px;border-radius:14px}</style><section><h1>SmartBite setup complete</h1><p>Database connection works and the admin account is ready.</p><p><b>Admin email:</b> admin@smartbite.local<br><b>Admin password:</b> Admin@123</p><p>Open <a href="index.php">SmartBite homepage</a> or <a href="admin-login.php">admin login</a>.</p><p><b>Security:</b> delete or rename setup.php after first run and change the demo admin password before deployment.</p></section>';
} catch(Throwable $e) { http_response_code(500); echo 'Setup failed. Import database.sql in phpMyAdmin and verify includes/config.php settings. Error: '.htmlspecialchars($e->getMessage()); }
