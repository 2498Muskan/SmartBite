
<?php
require_once __DIR__ . '/db.php';

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    try {
        if ($email === '' || $password === '') {
            $errorMessage = 'Please enter your admin email and password.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = 'Please enter a valid email address.';
        } else {
            $pdo = db();

            $stmt = $pdo->prepare(
                'SELECT id, first_name, last_name, email, password_hash, role
                 FROM users
                 WHERE email = ?
                 LIMIT 1'
            );

            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if (
                $admin &&
                $admin['role'] === 'admin' &&
                password_verify($password, $admin['password_hash'])
            ) {
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => (int)$admin['id'],
                    'first_name' => $admin['first_name'],
                    'last_name' => $admin['last_name'],
                    'email' => $admin['email'],
                    'role' => 'admin'
                ];

                header('Location: admin-dashboard.php');
                exit;
            }

            $errorMessage = 'Invalid admin email or password.';
        }
    } catch (PDOException $e) {
        error_log('SmartBite login error: ' . $e->getMessage());
        http_response_code(500);
        $errorMessage = 'Database connection failed. Check your database settings.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SmartBite</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --lavender: #b9a3d9;
            --lavender-dark: #80699f;
            --lavender-light: #eee8f7;
            --mint: #a9d8cb;
            --mint-dark: #619f91;
            --mint-light: #e9f6f2;
            --dark: #342c38;
            --text: #655c69;
            --muted: #9b929f;
            --background: #f8faf9;
            --border: #e8e3eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: "DM Sans", sans-serif;
            background:
                radial-gradient(circle at 15% 15%, rgba(169,216,203,.28), transparent 30%),
                radial-gradient(circle at 85% 85%, rgba(185,163,217,.28), transparent 32%),
                var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 900px;
            min-height: 550px;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 25px 70px rgba(70,55,75,.13);
            border: 1px solid rgba(185,163,217,.18);
        }

        .left-section {
            position: relative;
            padding: 48px;
            background: linear-gradient(145deg,#eaf7f3,#f0ebf8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }

        .circle-one {
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(169,216,203,.30);
            top: -100px;
            left: -90px;
        }

        .circle-two {
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(185,163,217,.22);
            bottom: -130px;
            right: -100px;
        }

        .left-content {
            position: relative;
            z-index: 2;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
        }

        .logo img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .logo-name {
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
        }

        .logo-name span {
            color: var(--mint-dark);
        }

        .admin-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            width: fit-content;
            padding: 7px 12px;
            border-radius: 20px;
            background: rgba(255,255,255,.7);
            color: var(--lavender-dark);
            font-size: 9px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .welcome-title {
            font-family: "Playfair Display",serif;
            font-size: 40px;
            line-height: 1.15;
            color: var(--dark);
            margin-bottom: 18px;
        }

        .welcome-title span {
            color: var(--lavender-dark);
        }

        .description {
            max-width: 350px;
            color: var(--text);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 10px;
            color: var(--text);
        }

        .feature-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.75);
            color: var(--lavender-dark);
            font-size: 11px;
        }

        .right-section {
            padding: 50px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            font-family: "Playfair Display",serif;
            font-size: 30px;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .heading p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i:first-child {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 11px;
            pointer-events: none;
        }

        .input-wrapper input {
            width: 100%;
            height: 46px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            background: #fdfdfd;
            padding: 0 42px 0 40px;
            font-family: inherit;
            font-size: 12px;
            color: var(--dark);
            transition: .25s;
        }

        .input-wrapper input:focus {
            border-color: var(--lavender);
            box-shadow: 0 0 0 3px rgba(185,163,217,.14);
            background: white;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 13px;
            cursor: pointer;
            z-index: 2;
        }

        .options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 3px 0 24px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            color: var(--text);
            cursor: pointer;
        }

        .remember input {
            accent-color: var(--lavender-dark);
        }

        .forgot {
            color: var(--lavender-dark);
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot:hover,
        .back-login a:hover {
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            min-height: 47px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg,var(--lavender-dark),#9c87bb);
            color: white;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: .25s;
            box-shadow: 0 9px 22px rgba(128,105,159,.20);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(128,105,159,.28);
        }

        .login-btn:disabled {
            opacity: .7;
            cursor: wait;
            transform: none;
        }

        .back-login {
            text-align: center;
            margin-top: 25px;
        }

        .back-login a {
            color: var(--mint-dark);
            font-size: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .error-message {
            padding: 11px 12px;
            margin-bottom: 16px;
            border-radius: 9px;
            background: #fff1f2;
            color: #a63e50;
            border: 1px solid #f6d5da;
            font-size: 11px;
            line-height: 1.6;
        }

        @media (max-width: 750px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .left-section {
                min-height: 300px;
                padding: 35px;
            }

            .welcome-title {
                font-size: 31px;
            }

            .right-section {
                padding: 40px 35px;
            }

            .logo {
                margin-bottom: 28px;
            }

            .description {
                margin-bottom: 22px;
            }
        }

        @media (max-width: 450px) {
            body {
                padding: 12px;
            }

            .left-section,
            .right-section {
                padding: 30px 25px;
            }

            .welcome-title {
                font-size: 28px;
            }

            .heading h1 {
                font-size: 27px;
            }
        }
    </style>

    <link rel="stylesheet"
          href="assets/css/smartbite-enhancements.css?v=1">
</head>

<body>

<div class="login-container">

    <section class="left-section">
        <div class="circle-one"></div>
        <div class="circle-two"></div>

        <div class="left-content">

            <div class="logo">
                <img src="assets/images/logo.png" alt="SmartBite Logo">

                <div class="logo-name">
                    Smart<span>Bite</span>
                </div>
            </div>

            <div class="admin-label">
                <i class="fa-solid fa-shield-halved"></i>
                ADMINISTRATOR
            </div>

            <h2 class="welcome-title">
                SmartBite<br>
                <span>Administration</span>
            </h2>

            <p class="description">
                Manage recipes, maintain the SmartBite food database,
                monitor recommendations and view important platform
                insights from one place.
            </p>

            <div class="feature-list">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <span>Manage Indian recipes</span>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <span>Maintain the recipe database</span>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <span>Monitor platform analytics</span>
                </div>
            </div>

        </div>
    </section>

    <section class="right-section">

        <div class="heading">
            <h1>Admin Login</h1>
            <p>
                Sign in to access the SmartBite administration panel.
            </p>
        </div>

        <?php if ($errorMessage !== ''): ?>
            <div class="error-message" id="errorMessage" role="alert">
                <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form
            id="adminLoginForm"
            action="admin-login.php"
            method="POST"
            autocomplete="on"
        >

            <div class="form-group">
                <label for="adminEmail">Admin Email</label>

                <div class="input-wrapper">
                    <i class="fa-regular fa-envelope"></i>

                    <input
                        type="email"
                        id="adminEmail"
                        name="email"
                        placeholder="Enter admin email"
                        autocomplete="username"
                        maxlength="190"
                        value="<?= htmlspecialchars(
                            (string)($_POST['email'] ?? ''),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="adminPassword">Password</label>

                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="adminPassword"
                        name="password"
                        placeholder="Enter admin password"
                        autocomplete="current-password"
                        required
                    >

                    <i
                        class="fa-regular fa-eye toggle-password"
                        id="togglePassword"
                        role="button"
                        tabindex="0"
                        aria-label="Show password"
                        title="Show password"
                    ></i>
                </div>
            </div>

            <div class="options">
                <label class="remember">
                    <input
                        type="checkbox"
                        id="rememberAdmin"
                        name="remember"
                        value="1"
                    >
                    Remember me
                </label>

                <a class="forgot" href="forgot-password.php">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="login-btn" id="loginButton">
                <span>Sign In to Admin Panel</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>

        </form>

        <div class="back-login">
            <a href="login.php">
                <i class="fa-solid fa-arrow-left"></i>
                Back to User Login
            </a>
        </div>

    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('adminPassword');
    const toggle = document.getElementById('togglePassword');
    const form = document.getElementById('adminLoginForm');
    const button = document.getElementById('loginButton');

    function toggleVisibility() {
        if (!password || !toggle) return;

        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';

        toggle.classList.toggle('fa-eye', !show);
        toggle.classList.toggle('fa-eye-slash', show);
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.setAttribute('title', show ? 'Hide password' : 'Show password');
    }

    if (toggle) {
        toggle.addEventListener('click', toggleVisibility);

        toggle.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleVisibility();
            }
        });
    }

    // Allow normal browser submission to PHP.
    // No preventDefault() is used.
    if (form && button) {
        form.addEventListener('submit', function () {
            if (form.checkValidity()) {
                button.disabled = true;

                const text = button.querySelector('span');
                if (text) text.textContent = 'Signing in...';
            }
        });
    }
});
</script>

</body>
</html>
