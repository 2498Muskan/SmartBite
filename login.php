<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SmartBite</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        :root {
            --mint: #a9d8cb;
            --mint-dark: #619f91;
            --mint-light: #e9f6f2;

            --lavender: #b9a3d9;
            --lavender-dark: #80699f;
            --lavender-light: #eee8f7;

            --dark: #332d38;
            --text: #625966;
            --muted: #9a919e;

            --white: #ffffff;
            --background: #f8faf9;

            --border: #e8e3eb;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family: "DM Sans", sans-serif;

            min-height: 100vh;

            background:
                radial-gradient(
                    circle at 10% 20%,
                    rgba(169, 216, 203, 0.25),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 80%,
                    rgba(185, 163, 217, 0.25),
                    transparent 32%
                ),
                var(--background);

            color: var(--dark);

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;
        }


        a {
            text-decoration: none;
        }


        /* ================= MAIN CONTAINER ================= */

        .login-container {

            width: 100%;

            max-width: 900px;

            min-height: 560px;

            background: var(--white);

            border-radius: 28px;

            overflow: hidden;

            display: grid;

            grid-template-columns: 1fr 1fr;

            box-shadow:
                0 25px 70px rgba(64, 50, 70, 0.10);

            border: 1px solid rgba(185, 163, 217, 0.20);
        }


        /* ================= LEFT SIDE ================= */

        .login-left {

            position: relative;

            padding: 45px;

            background:
                linear-gradient(
                    145deg,
                    #e9f7f2,
                    #f1ecf8
                );

            display: flex;

            flex-direction: column;

            justify-content: center;

            overflow: hidden;
        }


        .circle-one {

            position: absolute;

            width: 190px;

            height: 190px;

            border-radius: 50%;

            background: rgba(169, 216, 203, 0.35);

            top: -70px;

            left: -70px;
        }


        .circle-two {

            position: absolute;

            width: 230px;

            height: 230px;

            border-radius: 50%;

            background: rgba(185, 163, 217, 0.25);

            bottom: -100px;

            right: -80px;
        }


        .left-content {

            position: relative;

            z-index: 2;
        }


        .logo {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 40px;
        }


        .logo img {

            width: 58px;

            height: 58px;

            object-fit: contain;
        }


        .logo-text {

            font-size: 26px;

            font-weight: 700;

            color: var(--dark);
        }


        .logo-text span {

            color: var(--mint-dark);
        }


        .welcome-title {

            font-family: "Playfair Display", serif;

            font-size: 42px;

            line-height: 1.15;

            margin-bottom: 18px;

            color: var(--dark);
        }


        .welcome-title span {

            color: var(--lavender-dark);
        }


        .welcome-text {

            color: var(--text);

            font-size: 13px;

            line-height: 1.8;

            max-width: 350px;

            margin-bottom: 30px;
        }


        /* ================= FOOD FEATURES ================= */

        .features {

            display: flex;

            flex-direction: column;

            gap: 14px;
        }


        .feature {

            display: flex;

            align-items: center;

            gap: 12px;

            font-size: 11px;

            color: var(--text);
        }


        .feature-icon {

            width: 34px;

            height: 34px;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: rgba(255,255,255,0.75);

            color: var(--lavender-dark);

            font-size: 11px;
        }


        /* ================= RIGHT SIDE ================= */

        .login-right {

            padding: 50px 55px;

            display: flex;

            flex-direction: column;

            justify-content: center;
        }


        .login-heading {

            margin-bottom: 30px;
        }


        .login-heading h1 {

            font-family: "Playfair Display", serif;

            font-size: 30px;

            margin-bottom: 7px;
        }


        .login-heading p {

            font-size: 11px;

            color: var(--muted);
        }


        /* ================= FORM ================= */

        .form-group {

            margin-bottom: 19px;
        }


        .form-group label {

            display: block;

            font-size: 10px;

            font-weight: 600;

            margin-bottom: 8px;

            color: var(--text);
        }


        .input-box {

            position: relative;
        }


        .input-box i {

            position: absolute;

            left: 14px;

            top: 50%;

            transform: translateY(-50%);

            color: var(--muted);

            font-size: 11px;
        }


        .input-box input {

            width: 100%;

            height: 45px;

            border: 1px solid var(--border);

            border-radius: 11px;

            outline: none;

            padding: 0 14px 0 39px;

            font-family: inherit;

            font-size: 10px;

            color: var(--dark);

            background: #fdfdfd;

            transition: 0.25s;
        }


        .input-box input:focus {

            border-color: var(--lavender);

            box-shadow:
                0 0 0 3px rgba(185,163,217,0.13);

            background: white;
        }


        .password-box {

            position: relative;
        }


        .password-box input {

            padding-right: 42px;
        }


        .toggle-password {

            position: absolute;

            right: 14px;

            top: 50%;

            transform: translateY(-50%);

            color: var(--muted);

            font-size: 11px;

            cursor: pointer;
        }


        /* ================= OPTIONS ================= */

        .form-options {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin: 2px 0 23px;
        }


        .remember {

            display: flex;

            align-items: center;

            gap: 6px;

            font-size: 9px;

            color: var(--text);

            cursor: pointer;
        }


        .remember input {

            accent-color: var(--lavender-dark);

            cursor: pointer;
        }


        .forgot {

            font-size: 9px;

            color: var(--lavender-dark);

            font-weight: 600;
        }


        .forgot:hover {

            text-decoration: underline;
        }


        /* ================= LOGIN BUTTON ================= */

        .login-btn {

            width: 100%;

            height: 46px;

            border: none;

            border-radius: 12px;

            background:
                linear-gradient(
                    90deg,
                    var(--lavender-dark),
                    #9c87bb
                );

            color: white;

            font-family: inherit;

            font-size: 11px;

            font-weight: 700;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            transition: 0.25s;

            box-shadow:
                0 8px 20px rgba(128,105,159,0.18);
        }


        .login-btn:hover {

            transform: translateY(-2px);

            box-shadow:
                0 11px 25px rgba(128,105,159,0.25);
        }


        .login-btn:active {

            transform: translateY(0);
        }


        /* ================= REGISTER ================= */

        .register-text {

            text-align: center;

            margin-top: 25px;

            font-size: 9px;

            color: var(--muted);
        }


        .register-text a {

            color: var(--mint-dark);

            font-weight: 700;

            margin-left: 3px;
        }


        .register-text a:hover {

            text-decoration: underline;
        }


        /* ================= DIVIDER ================= */

        .divider {

            display: flex;

            align-items: center;

            gap: 10px;

            margin: 25px 0 20px;
        }


        .divider span {

            height: 1px;

            background: var(--border);

            flex: 1;
        }


        .divider p {

            color: var(--muted);

            font-size: 8px;
        }


        /* ================= ADMIN LOGIN ================= */

        .admin-login {

            text-align: center;
        }


        .admin-login a {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            font-size: 8px;

            color: var(--text);

            padding: 8px 12px;

            border-radius: 8px;

            transition: 0.2s;
        }


        .admin-login a:hover {

            background: var(--lavender-light);

            color: var(--lavender-dark);
        }


        /* ================= ERROR MESSAGE ================= */

        .error-message {

            display: none;

            margin-bottom: 15px;

            padding: 10px 12px;

            border-radius: 9px;

            background: #fff0f1;

            color: #b36b76;

            font-size: 9px;
        }


        /* ================= RESPONSIVE ================= */

        @media(max-width: 750px) {

            .login-container {

                grid-template-columns: 1fr;

                max-width: 500px;
            }


            .login-left {

                min-height: 300px;

                padding: 35px;
            }


            .welcome-title {

                font-size: 31px;
            }


            .welcome-text {

                margin-bottom: 20px;
            }


            .features {

                display: grid;

                grid-template-columns: 1fr 1fr;
            }


            .login-right {

                padding: 40px 35px;
            }

        }


        @media(max-width: 450px) {

            body {

                padding: 12px;
            }


            .login-left {

                padding: 30px 25px;
            }


            .login-right {

                padding: 35px 25px;
            }


            .features {

                grid-template-columns: 1fr;
            }


            .logo {

                margin-bottom: 25px;
            }


            .welcome-title {

                font-size: 28px;
            }

        }

    </style>

    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>


<body>


    <div class="login-container">


        <!-- ================= LEFT SECTION ================= -->

        <section class="login-left">


            <div class="circle-one"></div>

            <div class="circle-two"></div>


            <div class="left-content">


                <!-- LOGO -->

                <div class="logo">

                    <img
                        src="assets/images/logo.png"
                        alt="SmartBite Logo"
                    >

                    <div class="logo-text">
                        Smart<span>Bite</span>
                    </div>

                </div>


                <!-- WELCOME -->

                <h2 class="welcome-title">

                    Eat Smart.<br>

                    <span>Live Better.</span>

                </h2>


                <p class="welcome-text">

                    Discover personalized Indian recipes made
                    just for you. Tell us what you have, what you
                    like, and we'll help you find the perfect meal.

                </p>


                <!-- FEATURES -->

                <div class="features">


                    <div class="feature">

                        <div class="feature-icon">

                            <i class="fa-solid fa-wand-magic-sparkles"></i>

                        </div>

                        <span>
                            AI-powered personalized recommendations
                        </span>

                    </div>


                    <div class="feature">

                        <div class="feature-icon">

                            <i class="fa-solid fa-bowl-food"></i>

                        </div>

                        <span>
                            Delicious Indian recipes
                        </span>

                    </div>


                    <div class="feature">

                        <div class="feature-icon">

                            <i class="fa-solid fa-leaf"></i>

                        </div>

                        <span>
                            Recipes based on your preferences
                        </span>

                    </div>


                </div>


            </div>


        </section>



        <!-- ================= RIGHT SECTION ================= -->

        <section class="login-right">


            <div class="login-heading">

                <h1>
                    Welcome Back!
                </h1>

                <p>
                    Sign in to continue your SmartBite journey.
                </p>

            </div>



            <!-- ERROR -->

            <div
                class="error-message"
                id="errorMessage"
            >
                Please enter your email and password.
            </div>



            <!-- LOGIN FORM -->

            <form id="loginForm">


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>


                    <div class="input-box">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            placeholder="Enter your email address"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>



                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>


                    <div class="input-box password-box">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >


                        <i
                            class="fa-regular fa-eye toggle-password"
                            id="togglePassword"
                        ></i>

                    </div>

                </div>



                <!-- OPTIONS -->

                <div class="form-options">


                    <label class="remember">

                        <input
                            type="checkbox"
                            id="remember"
                        >

                        Remember me

                    </label>


                    <a
                        href="#"
                        class="forgot"
                        id="forgotPassword"
                    >
                        Forgot Password?
                    </a>


                </div>



                <!-- SIGN IN -->

                <button
                    type="submit"
                    class="login-btn"
                >

                    Sign In

                    <i class="fa-solid fa-arrow-right"></i>

                </button>


            </form>



            <!-- REGISTER -->

            <div class="register-text">

                Don't have an account?

                <a href="register.php">
                    Create Account
                </a>

            </div>



            <!-- DIVIDER -->

            <div class="divider">

                <span></span>

                <p>
                    OR
                </p>

                <span></span>

            </div>



            <!-- ADMIN LOGIN -->

            <div class="admin-login">

                <a href="admin-login.php">

                    <i class="fa-solid fa-shield-halved"></i>

                    Admin Login

                </a>

            </div>


        </section>


    </div>



    


<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>