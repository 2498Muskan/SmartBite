<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | SmartBite</title>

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
           SMARTBITE REGISTRATION PAGE
           Theme: Soft Lavender + Mint Green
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
            --off-white: #faf9fc;

            --border: #e6dfeb;

            --shadow: 0 20px 55px rgba(92, 72, 111, 0.13);
        }


        /* =====================================================
           RESET
           ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;

            font-family: "DM Sans", sans-serif;

            color: var(--dark-text);

            background:
                radial-gradient(
                    circle at 10% 15%,
                    rgba(185, 163, 217, 0.30),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 85%,
                    rgba(169, 216, 203, 0.35),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #faf8fc,
                    #f7fbfa
                );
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
           NAVBAR
           ===================================================== */

        .navbar {
            width: 100%;

            background: rgba(255, 255, 255, 0.90);

            backdrop-filter: blur(16px);

            border-bottom: 1px solid rgba(185, 163, 217, 0.16);
        }

        .nav-container {
            width: min(1180px, 92%);

            min-height: 80px;

            margin: auto;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }


        /* Logo */

        .brand {
            display: flex;

            align-items: center;

            gap: 10px;
        }

        .brand-logo {
            width: 52px;
            height: 52px;

            object-fit: contain;
        }

        .brand-name {
            color: var(--purple-text);

            font-size: 25px;

            font-weight: 700;

            letter-spacing: -1px;
        }

        .brand-name span {
            color: var(--lavender-dark);
        }


        /* Home link */

        .home-link {
            display: flex;

            align-items: center;

            gap: 8px;

            color: #706577;

            font-size: 14px;

            font-weight: 600;

            padding: 10px 15px;

            border-radius: 13px;

            transition: 0.25s ease;
        }

        .home-link:hover {
            color: var(--lavender-dark);

            background: var(--lavender-light);
        }


        /* =====================================================
           REGISTRATION SECTION
           ===================================================== */

        .register-section {
            min-height: calc(100vh - 80px);

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 45px 20px;
        }

        .register-wrapper {
            width: min(1100px, 100%);

            display: grid;

            grid-template-columns: 0.85fr 1.15fr;

            background: rgba(255, 255, 255, 0.96);

            border: 1px solid rgba(185, 163, 217, 0.20);

            border-radius: 32px;

            overflow: hidden;

            box-shadow: var(--shadow);
        }


        /* =====================================================
           LEFT INFORMATION PANEL
           ===================================================== */

        .register-intro {
            position: relative;

            overflow: hidden;

            padding: 50px 42px;

            display: flex;

            flex-direction: column;

            justify-content: center;

            background:
                linear-gradient(
                    145deg,
                    #eee8f7,
                    #e7f6f1
                );
        }

        .register-intro::before {
            content: "";

            position: absolute;

            width: 230px;
            height: 230px;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.28);

            top: -110px;
            right: -100px;
        }

        .register-intro::after {
            content: "";

            position: absolute;

            width: 190px;
            height: 190px;

            border-radius: 50%;

            border: 1px solid rgba(128, 105, 159, 0.12);

            bottom: -80px;
            left: -75px;
        }

        .intro-content {
            position: relative;

            z-index: 2;
        }

        .intro-icon {
            width: 65px;
            height: 65px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 20px;

            background: rgba(255, 255, 255, 0.78);

            color: var(--lavender-dark);

            font-size: 25px;

            margin-bottom: 23px;

            box-shadow: 0 8px 25px rgba(80, 60, 100, 0.08);
        }

        .register-intro h1 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 39px;

            line-height: 1.15;

            margin-bottom: 17px;
        }

        .register-intro h1 span {
            color: var(--lavender-dark);
        }

        .intro-text {
            color: #6f6876;

            line-height: 1.75;

            font-size: 14px;

            margin-bottom: 28px;
        }


        /* Feature cards */

        .feature-list {
            display: flex;

            flex-direction: column;

            gap: 12px;
        }

        .feature-item {
            display: flex;

            align-items: center;

            gap: 12px;

            color: var(--purple-text);

            font-size: 13px;

            font-weight: 600;
        }

        .feature-icon {
            width: 31px;
            height: 31px;

            flex-shrink: 0;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: rgba(255, 255, 255, 0.76);

            color: var(--mint-dark);

            font-size: 12px;
        }


        /* =====================================================
           FORM AREA
           ===================================================== */

        .register-form-area {
            padding: 45px 55px;

            display: flex;

            align-items: center;
        }

        .register-form {
            width: 100%;

            max-width: 520px;

            margin: auto;
        }


        /* Heading */

        .form-heading {
            margin-bottom: 24px;
        }

        .form-heading h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 33px;

            margin-bottom: 7px;
        }

        .form-heading p {
            color: #817783;

            font-size: 13px;
        }


        /* =====================================================
           MESSAGE
           ===================================================== */

        .error-message,
        .success-message {
            display: none;

            border-radius: 12px;

            padding: 11px 13px;

            font-size: 12px;

            margin-bottom: 17px;
        }

        .error-message {
            background: #fff1f3;

            border: 1px solid #f3cbd2;

            color: #a55b68;
        }

        .success-message {
            background: var(--mint-light);

            border: 1px solid var(--mint);

            color: var(--mint-dark);
        }

        .error-message.show,
        .success-message.show {
            display: block;
        }


        /* =====================================================
           TWO COLUMN FORM
           ===================================================== */

        .form-row {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 16px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-label {
            display: block;

            color: var(--purple-text);

            font-size: 12px;

            font-weight: 600;

            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 15px;

            top: 50%;

            transform: translateY(-50%);

            color: #9b8ca4;

            font-size: 13px;

            pointer-events: none;
        }

        .form-input {
            width: 100%;

            height: 49px;

            border: 1.5px solid var(--border);

            border-radius: 13px;

            background: #fcfbfd;

            color: var(--dark-text);

            padding: 0 42px;

            outline: none;

            font-size: 13px;

            transition: 0.25s ease;
        }

        .form-input:focus {
            border-color: var(--lavender);

            background: white;

            box-shadow:
                0 0 0 4px rgba(185, 163, 217, 0.13);
        }

        .form-input::placeholder {
            color: #aaa1ae;
        }


        /* =====================================================
           PASSWORD TOGGLE
           ===================================================== */

        .password-toggle {
            position: absolute;

            right: 13px;

            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #9b8ca4;

            cursor: pointer;

            padding: 5px;
        }

        .password-toggle:hover {
            color: var(--lavender-dark);
        }


        /* =====================================================
           PASSWORD STRENGTH
           ===================================================== */

        .password-strength {
            margin-top: 7px;

            height: 4px;

            width: 100%;

            border-radius: 10px;

            background: #eee9f0;

            overflow: hidden;
        }

        .strength-bar {
            height: 100%;

            width: 0%;

            border-radius: 10px;

            transition: 0.3s ease;
        }

        .strength-text {
            display: block;

            margin-top: 5px;

            font-size: 10px;

            color: #938896;
        }


        /* =====================================================
           TERMS
           ===================================================== */

        .terms {
            display: flex;

            align-items: flex-start;

            gap: 8px;

            margin: 3px 0 19px;

            color: #7c727f;

            font-size: 11px;

            line-height: 1.5;

            cursor: pointer;
        }

        .terms input {
            margin-top: 2px;

            accent-color: var(--lavender-dark);

            width: 14px;
            height: 14px;

            flex-shrink: 0;
        }

        .terms a {
            color: var(--lavender-dark);

            font-weight: 600;
        }


        /* =====================================================
           REGISTER BUTTON
           ===================================================== */

        .register-submit {
            width: 100%;

            height: 51px;

            border: none;

            border-radius: 14px;

            background:
                linear-gradient(
                    135deg,
                    var(--lavender-dark),
                    #927ab0
                );

            color: white;

            font-size: 13px;

            font-weight: 700;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            box-shadow:
                0 10px 25px rgba(128, 105, 159, 0.20);

            transition: 0.3s ease;
        }

        .register-submit:hover {
            transform: translateY(-2px);

            box-shadow:
                0 14px 30px rgba(128, 105, 159, 0.27);
        }

        .register-submit:active {
            transform: translateY(0);
        }


        /* =====================================================
           LOGIN LINK
           ===================================================== */

        .login-text {
            text-align: center;

            margin-top: 20px;

            color: #817783;

            font-size: 12px;
        }

        .login-text a {
            color: var(--lavender-dark);

            font-weight: 700;

            margin-left: 4px;
        }

        .login-text a:hover {
            color: var(--purple-text);
        }


        /* =====================================================
           RESPONSIVE
           ===================================================== */

        @media (max-width: 850px) {

            .register-wrapper {
                grid-template-columns: 1fr;
            }

            .register-intro {
                padding: 40px;

                text-align: center;
            }

            .intro-icon {
                margin-left: auto;
                margin-right: auto;
            }

            .feature-list {
                align-items: center;
            }

            .register-form-area {
                padding: 40px;
            }

        }


        @media (max-width: 550px) {

            .nav-container {
                min-height: 70px;
            }

            .brand-logo {
                width: 45px;
                height: 45px;
            }

            .brand-name {
                font-size: 21px;
            }

            .home-link span {
                display: none;
            }

            .register-section {
                padding: 25px 15px;
            }

            .register-intro {
                padding: 32px 24px;
            }

            .register-intro h1 {
                font-size: 32px;
            }

            .register-form-area {
                padding: 32px 24px;
            }

            .form-row {
                grid-template-columns: 1fr;

                gap: 0;
            }

            .form-heading h2 {
                font-size: 29px;
            }

        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>


<body>


    <!-- =====================================================
         NAVBAR
         ===================================================== -->

    <header class="navbar">

        <div class="nav-container">


            <!-- SmartBite Logo -->

            <a href="index.php" class="brand">

                <img
                    src="assets/images/logo.png"
                    alt="SmartBite Logo"
                    class="brand-logo"
                >

                <span class="brand-name">
                    Smart<span>Bite</span>
                </span>

            </a>


            <!-- Back Home -->

            <a href="index.php" class="home-link">

                <i class="fa-solid fa-arrow-left"></i>

                <span>
                    Back to Home
                </span>

            </a>

        </div>

    </header>



    <!-- =====================================================
         REGISTRATION SECTION
         ===================================================== -->

    <main class="register-section">

        <div class="register-wrapper">


            <!-- =================================================
                 LEFT PANEL
                 ================================================= -->

            <section class="register-intro">

                <div class="intro-content">


                    <div class="intro-icon">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>


                    <h1>

                        Start your
                        <span>SmartBite</span>
                        journey.

                    </h1>


                    <p class="intro-text">

                        Create your account and let SmartBite
                        understand your food preferences. Discover
                        recipes that fit your taste, ingredients,
                        budget and lifestyle.

                    </p>


                    <div class="feature-list">


                        <div class="feature-item">

                            <div class="feature-icon">

                                <i class="fa-solid fa-wand-magic-sparkles"></i>

                            </div>

                            Personalized recommendations

                        </div>


                        <div class="feature-item">

                            <div class="feature-icon">

                                <i class="fa-solid fa-bowl-food"></i>

                            </div>

                            Discover delicious recipes

                        </div>


                        <div class="feature-item">

                            <div class="feature-icon">

                                <i class="fa-solid fa-cart-shopping"></i>

                            </div>

                            Recipes within your budget

                        </div>


                        <div class="feature-item">

                            <div class="feature-icon">

                                <i class="fa-solid fa-heart"></i>

                            </div>

                            Save recipes you love

                        </div>


                    </div>

                </div>

            </section>



            <!-- =================================================
                 REGISTRATION FORM
                 ================================================= -->

            <section class="register-form-area">

                <form
                    class="register-form"
                    id="registerForm"
                    novalidate
                >


                    <!-- Heading -->

                    <div class="form-heading">

                        <h2>
                            Create Account
                        </h2>

                        <p>
                            Join SmartBite and make every meal smarter.
                        </p>

                    </div>


                    <!-- Messages -->

                    <div
                        class="error-message"
                        id="errorMessage"
                    >
                    </div>

                    <div
                        class="success-message"
                        id="successMessage"
                    >
                    </div>



                    <!-- First + Last Name -->

                    <div class="form-row">


                        <div class="form-group">

                            <label
                                class="form-label"
                                for="firstName"
                            >
                                First Name
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-user input-icon"></i>

                                <input
                                    type="text"
                                    id="firstName"
                                    class="form-input"
                                    placeholder="First name"
                                    autocomplete="given-name"
                                >

                            </div>

                        </div>


                        <div class="form-group">

                            <label
                                class="form-label"
                                for="lastName"
                            >
                                Last Name
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-user input-icon"></i>

                                <input
                                    type="text"
                                    id="lastName"
                                    class="form-input"
                                    placeholder="Last name"
                                    autocomplete="family-name"
                                >

                            </div>

                        </div>


                    </div>



                    <!-- Email -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="email"
                        >
                            Email Address
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-regular fa-envelope input-icon"></i>

                            <input
                                type="email"
                                id="email"
                                class="form-input"
                                placeholder="Enter your email address"
                                autocomplete="email"
                            >

                        </div>

                    </div>



                    <!-- Password -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="password"
                        >
                            Password
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock input-icon"></i>

                            <input
                                type="password"
                                id="password"
                                class="form-input"
                                placeholder="Create a password"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="passwordToggle"
                            >

                                <i class="fa-regular fa-eye"></i>

                            </button>

                        </div>


                        <div class="password-strength">

                            <div
                                class="strength-bar"
                                id="strengthBar"
                            ></div>

                        </div>

                        <span
                            class="strength-text"
                            id="strengthText"
                        >
                            Password strength

                        </span>

                    </div>



                    <!-- Confirm Password -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="confirmPassword"
                        >
                            Confirm Password
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-shield-halved input-icon"></i>

                            <input
                                type="password"
                                id="confirmPassword"
                                class="form-input"
                                placeholder="Confirm your password"
                                autocomplete="new-password"
                            >

                        </div>

                    </div>



                    <!-- Terms -->

                    <label class="terms">

                        <input
                            type="checkbox"
                            id="terms"
                        >

                        <span>

                            I agree to the
                            <a href="#" id="termsLink">
                                Terms & Conditions
                            </a>
                            and
                            <a href="#" id="privacyLink">
                                Privacy Policy
                            </a>
                            of SmartBite.

                        </span>

                    </label>



                    <!-- Register -->

                    <button
                        type="submit"
                        class="register-submit"
                    >

                        Create My Account

                        <i class="fa-solid fa-arrow-right"></i>

                    </button>



                    <!-- Login -->

                    <p class="login-text">

                        Already have an account?

                        <a href="login.php">
                            Sign In
                        </a>

                    </p>


                </form>

            </section>


        </div>

    </main>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>