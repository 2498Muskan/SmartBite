<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Food Preferences | SmartBite</title>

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
           SMARTBITE - FOOD PREFERENCES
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


        /* Logo */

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
           INTRO CARD
           ===================================================== */

        .intro-card {
            display: flex;

            align-items: center;

            gap: 18px;

            padding: 20px 23px;

            background:
                linear-gradient(
                    120deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            border-radius: 20px;

            margin-bottom: 22px;

            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .intro-icon {
            width: 52px;
            height: 52px;

            flex-shrink: 0;

            border-radius: 15px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: rgba(255, 255, 255, 0.75);

            color: var(--lavender-dark);

            font-size: 20px;
        }

        .intro-card h2 {
            font-family: "Playfair Display", serif;

            font-size: 18px;

            color: var(--purple-text);

            margin-bottom: 4px;
        }

        .intro-card p {
            color: #766d7c;

            font-size: 11px;

            line-height: 1.6;
        }


        /* =====================================================
           FORM CARD
           ===================================================== */

        .preference-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 22px;

            padding: 27px;

            box-shadow: var(--shadow);
        }


        /* =====================================================
           FORM SECTIONS
           ===================================================== */

        .form-section {
            padding-bottom: 25px;

            margin-bottom: 25px;

            border-bottom: 1px solid #eeeaf0;
        }

        .form-section:last-of-type {
            border-bottom: none;

            margin-bottom: 0;

            padding-bottom: 10px;
        }

        .section-heading {
            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 17px;
        }

        .section-number {
            width: 29px;
            height: 29px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 9px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 11px;

            font-weight: 700;
        }

        .form-section:nth-child(3) .section-number,
        .form-section:nth-child(5) .section-number {
            background: var(--mint-light);

            color: var(--mint-dark);
        }

        .section-heading h3 {
            color: var(--purple-text);

            font-size: 15px;
        }

        .section-heading p {
            color: #9a919e;

            font-size: 10px;

            margin-top: 2px;
        }


        /* =====================================================
           OPTION GRID
           ===================================================== */

        .option-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 11px;
        }

        .option-card {
            position: relative;
        }

        .option-card input {
            position: absolute;

            opacity: 0;

            pointer-events: none;
        }

        .option-card label {
            display: flex;

            align-items: center;

            justify-content: center;

            min-height: 52px;

            padding: 10px;

            border: 1px solid var(--border);

            border-radius: 13px;

            background: #fcfbfd;

            color: #766c7b;

            font-size: 11px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.25s ease;

            text-align: center;
        }

        .option-card label:hover {
            border-color: var(--lavender);

            background: var(--lavender-light);

            color: var(--lavender-dark);
        }

        .option-card input:checked + label {
            background: var(--lavender-light);

            border-color: var(--lavender-dark);

            color: var(--lavender-dark);

            box-shadow:
                0 5px 15px rgba(128, 105, 159, 0.08);
        }

        .option-card.mint-option input:checked + label {
            background: var(--mint-light);

            border-color: var(--mint-dark);

            color: var(--mint-dark);
        }


        /* =====================================================
           CUISINE
           ===================================================== */

        .cuisine-grid {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 10px;
        }

        .cuisine-option {
            position: relative;
        }

        .cuisine-option input {
            position: absolute;

            opacity: 0;
        }

        .cuisine-option label {
            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            gap: 6px;

            min-height: 76px;

            border: 1px solid var(--border);

            border-radius: 14px;

            background: #fcfbfd;

            color: #746b79;

            cursor: pointer;

            transition: 0.25s ease;

            font-size: 10px;

            font-weight: 600;
        }

        .cuisine-option label span {
            font-size: 23px;
        }

        .cuisine-option label:hover {
            border-color: var(--mint);

            background: var(--mint-light);
        }

        .cuisine-option input:checked + label {
            background: var(--mint-light);

            border-color: var(--mint-dark);

            color: var(--mint-dark);
        }


        /* =====================================================
           RANGE
           ===================================================== */

        .range-wrapper {
            padding: 5px 5px 0;
        }

        .range-header {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 12px;
        }

        .range-value {
            padding: 6px 11px;

            border-radius: 9px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 11px;

            font-weight: 700;
        }

        input[type="range"] {
            width: 100%;

            accent-color: var(--lavender-dark);

            cursor: pointer;
        }

        .range-labels {
            display: flex;

            justify-content: space-between;

            color: #9b929f;

            font-size: 9px;

            margin-top: 5px;
        }


        /* =====================================================
           INGREDIENTS
           ===================================================== */

        .ingredient-box {
            display: flex;

            align-items: center;

            gap: 10px;

            background: #fcfbfd;

            border: 1px solid var(--border);

            border-radius: 13px;

            padding: 11px 13px;

            min-height: 48px;
        }

        .ingredient-box i {
            color: var(--mint-dark);

            font-size: 13px;
        }

        .ingredient-box input {
            flex: 1;

            border: none;

            outline: none;

            background: transparent;

            font-size: 11px;

            color: var(--dark-text);
        }

        .ingredient-box input::placeholder {
            color: #aaa1ad;
        }


        /* =====================================================
           SELECT
           ===================================================== */

        .select-grid {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 15px;
        }

        .select-group label {
            display: block;

            color: #776e7d;

            font-size: 10px;

            font-weight: 700;

            margin-bottom: 7px;
        }

        .select-group select {
            width: 100%;

            height: 45px;

            border: 1px solid var(--border);

            border-radius: 12px;

            background: #fcfbfd;

            padding: 0 12px;

            color: #665c6c;

            outline: none;

            font-size: 11px;

            cursor: pointer;
        }

        .select-group select:focus {
            border-color: var(--lavender);

            box-shadow:
                0 0 0 3px rgba(185, 163, 217, 0.12);
        }


        /* =====================================================
           BUTTONS
           ===================================================== */

        .form-actions {
            display: flex;

            justify-content: flex-end;

            gap: 10px;

            padding-top: 10px;
        }

        .reset-btn,
        .save-btn {
            height: 43px;

            padding: 0 20px;

            border-radius: 12px;

            font-size: 11px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.25s ease;
        }

        .reset-btn {
            background: white;

            color: #817784;

            border: 1px solid var(--border);
        }

        .reset-btn:hover {
            background: #f8f5fa;
        }

        .save-btn {
            border: none;

            background: var(--lavender-dark);

            color: white;

            box-shadow:
                0 7px 18px rgba(128, 105, 159, 0.18);
        }

        .save-btn:hover {
            transform: translateY(-2px);

            box-shadow:
                0 10px 22px rgba(128, 105, 159, 0.25);
        }


        /* =====================================================
           SUCCESS MESSAGE
           ===================================================== */

        .success-message {
            position: fixed;

            right: 25px;
            bottom: 25px;

            background: var(--mint-dark);

            color: white;

            padding: 13px 18px;

            border-radius: 13px;

            font-size: 11px;

            font-weight: 600;

            box-shadow: var(--shadow);

            display: flex;

            align-items: center;

            gap: 8px;

            transform: translateY(100px);

            opacity: 0;

            transition: 0.35s ease;

            z-index: 200;
        }

        .success-message.show {
            transform: translateY(0);

            opacity: 1;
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

            .cuisine-grid {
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

            .topbar {
                gap: 15px;
            }

            .notification {
                display: none;
            }

            .option-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 550px) {

            .page-title h1 {
                font-size: 26px;
            }

            .preference-card {
                padding: 18px;
            }

            .option-grid,
            .cuisine-grid,
            .select-grid {
                grid-template-columns: 1fr;
            }

            .intro-card {
                align-items: flex-start;
            }

            .form-actions {
                flex-direction: column;
            }

            .reset-btn,
            .save-btn {
                width: 100%;
            }

        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>


<body>


    <!-- =====================================================
         SIDEBAR
         ===================================================== -->

    <aside class="sidebar" id="sidebar">


        <!-- Brand -->

        <a href="index.php" class="brand">

            <img
                src="assets/images/logo.png"
                alt="SmartBite Logo"
            >

            <span class="brand-name">
                Smart<span>Bite</span>
            </span>

        </a>


        <!-- Profile -->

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


        <!-- Navigation -->

        <div class="nav-title">
            Menu
        </div>

        <nav class="nav-menu">


            <a href="dashboard.php" class="nav-item">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>


            <a href="preferences.php" class="nav-item active">

                <i class="fa-solid fa-sliders"></i>

                My Preferences

            </a>


            <a href="recommendations.php" class="nav-item">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

                AI Recommendations

            </a>


            <a href="ingredients.php" class="nav-item">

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


        <!-- Logout -->

        <div class="sidebar-bottom">

            <a href="index.php" class="nav-item logout" id="logoutBtn">

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>


    </aside>



    <!-- =====================================================
         MAIN CONTENT
         ===================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">

                <h1>
                    Food <span>Preferences</span>
                </h1>

                <p>
                    Tell SmartBite what you love, and we'll personalize your recipes.
                </p>

            </div>


            <button class="notification" id="notificationBtn">

                <i class="fa-regular fa-bell"></i>

            </button>


            <button class="mobile-menu-btn" id="mobileMenuBtn">

                <i class="fa-solid fa-bars"></i>

            </button>

        </header>



        <!-- =====================================================
             INTRO
             ===================================================== -->

        <section class="intro-card">

            <div class="intro-icon">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

            </div>

            <div>

                <h2>
                    Make Your Recommendations Smarter
                </h2>

                <p>
                    Choose your food preferences below. SmartBite will use these
                    preferences along with your ingredients to find recipes that
                    match your taste, budget and lifestyle.
                </p>

            </div>

        </section>



        <!-- =====================================================
             PREFERENCE FORM
             ===================================================== -->

        <form
            class="preference-card"
            id="preferencesForm"
        >


            <!-- =================================================
                 01 FOOD TYPE
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        01
                    </div>

                    <div>

                        <h3>
                            What kind of food do you prefer?
                        </h3>

                        <p>
                            Select your dietary preference.
                        </p>

                    </div>

                </div>


                <div class="option-grid">


                    <div class="option-card">

                        <input
                            type="radio"
                            name="diet"
                            id="vegetarian"
                            value="Vegetarian"
                            checked
                        >

                        <label for="vegetarian">
                            🥬 Vegetarian
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="diet"
                            id="nonveg"
                            value="Non-Vegetarian"
                        >

                        <label for="nonveg">
                            🍗 Non-Vegetarian
                        </label>

                    </div>


                    <div class="option-card">

                        <input
                            type="radio"
                            name="diet"
                            id="egg"
                            value="Eggetarian"
                        >

                        <label for="egg">
                            🥚 Eggetarian
                        </label>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 02 CUISINE
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        02
                    </div>

                    <div>

                        <h3>
                            Choose your favorite cuisine
                        </h3>

                        <p>
                            What kind of Indian food do you enjoy?
                        </p>

                    </div>

                </div>


                <div class="cuisine-grid">


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="southIndian"
                            value="South Indian"
                            checked
                        >

                        <label for="southIndian">

                            <span>🍛</span>

                            South Indian

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="northIndian"
                            value="North Indian"
                        >

                        <label for="northIndian">

                            <span>🥘</span>

                            North Indian

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="andhra"
                            value="Andhra"
                        >

                        <label for="andhra">

                            <span>🌶️</span>

                            Andhra

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="telangana"
                            value="Telangana"
                        >

                        <label for="telangana">

                            <span>🍲</span>

                            Telangana

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="kerala"
                            value="Kerala"
                        >

                        <label for="kerala">

                            <span>🥥</span>

                            Kerala

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="bengali"
                            value="Bengali"
                        >

                        <label for="bengali">

                            <span>🍚</span>

                            Bengali

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="maharashtrian"
                            value="Maharashtrian"
                        >

                        <label for="maharashtrian">

                            <span>🥙</span>

                            Maharashtrian

                        </label>

                    </div>


                    <div class="cuisine-option">

                        <input
                            type="radio"
                            name="cuisine"
                            id="anyIndian"
                            value="Any Indian"
                        >

                        <label for="anyIndian">

                            <span>🇮🇳</span>

                            Any Indian

                        </label>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 03 MEAL TYPE
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        03
                    </div>

                    <div>

                        <h3>
                            Which meal are you planning?
                        </h3>

                        <p>
                            We'll recommend recipes suitable for the time of day.
                        </p>

                    </div>

                </div>


                <div class="option-grid">


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="meal"
                            id="breakfast"
                            value="Breakfast"
                        >

                        <label for="breakfast">
                            🌅 Breakfast
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="meal"
                            id="lunch"
                            value="Lunch"
                        >

                        <label for="lunch">
                            ☀️ Lunch
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="meal"
                            id="dinner"
                            value="Dinner"
                            checked
                        >

                        <label for="dinner">
                            🌙 Dinner
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="meal"
                            id="snacks"
                            value="Snacks"
                        >

                        <label for="snacks">
                            ☕ Snacks
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="meal"
                            id="dessert"
                            value="Dessert"
                        >

                        <label for="dessert">
                            🍮 Dessert
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="meal"
                            id="anyMeal"
                            value="Any Meal"
                        >

                        <label for="anyMeal">
                            🍽️ Any Meal
                        </label>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 04 BUDGET
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        04
                    </div>

                    <div>

                        <h3>
                            What's your budget?
                        </h3>

                        <p>
                            Keep your recommendations within your preferred price.
                        </p>

                    </div>

                </div>


                <div class="range-wrapper">

                    <div class="range-header">

                        <span>
                            Maximum cost per serving
                        </span>

                        <span
                            class="range-value"
                            id="budgetValue"
                        >
                            ₹100
                        </span>

                    </div>


                    <input
                        type="range"
                        id="budget"
                        name="budget"
                        min="30"
                        max="500"
                        value="100"
                        step="10"
                    >


                    <div class="range-labels">

                        <span>₹30</span>

                        <span>₹150</span>

                        <span>₹300</span>

                        <span>₹500</span>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 05 CALORIES
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        05
                    </div>

                    <div>

                        <h3>
                            Calorie preference
                        </h3>

                        <p>
                            Choose the calorie range that suits you.
                        </p>

                    </div>

                </div>


                <div class="option-grid">


                    <div class="option-card">

                        <input
                            type="radio"
                            name="calories"
                            id="under300"
                            value="Below 300"
                        >

                        <label for="under300">
                            🥗 Below 300 kcal
                        </label>

                    </div>


                    <div class="option-card">

                        <input
                            type="radio"
                            name="calories"
                            id="under400"
                            value="Below 400"
                            checked
                        >

                        <label for="under400">
                            🍱 Below 400 kcal
                        </label>

                    </div>


                    <div class="option-card">

                        <input
                            type="radio"
                            name="calories"
                            id="under600"
                            value="Below 600"
                        >

                        <label for="under600">
                            🍛 Below 600 kcal
                        </label>

                    </div>


                    <div class="option-card">

                        <input
                            type="radio"
                            name="calories"
                            id="highCalorie"
                            value="600+ kcal"
                        >

                        <label for="highCalorie">
                            💪 600+ kcal
                        </label>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 06 SPICE LEVEL
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        06
                    </div>

                    <div>

                        <h3>
                            How spicy do you like it?
                        </h3>

                        <p>
                            We'll adjust your recipe recommendations accordingly.
                        </p>

                    </div>

                </div>


                <div class="option-grid">


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="spice"
                            id="mild"
                            value="Mild"
                        >

                        <label for="mild">
                            🌿 Mild
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="spice"
                            id="medium"
                            value="Medium"
                            checked
                        >

                        <label for="medium">
                            🌶️ Medium
                        </label>

                    </div>


                    <div class="option-card mint-option">

                        <input
                            type="radio"
                            name="spice"
                            id="spicy"
                            value="Spicy"
                        >

                        <label for="spicy">
                            🌶️🌶️ Spicy
                        </label>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 07 INGREDIENTS
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        07
                    </div>

                    <div>

                        <h3>
                            Ingredients you usually have
                        </h3>

                        <p>
                            Add ingredients you commonly have at home.
                        </p>

                    </div>

                </div>


                <div class="ingredient-box">

                    <i class="fa-solid fa-carrot"></i>

                    <input
                        type="text"
                        id="ingredients"
                        name="ingredients"
                        placeholder="Example: rice, tomato, onion, potato, egg..."
                    >

                </div>

            </div>



            <!-- =================================================
                 08 COOKING TIME
                 ================================================= -->

            <div class="form-section">


                <div class="section-heading">

                    <div class="section-number">
                        08
                    </div>

                    <div>

                        <h3>
                            Preferred cooking time
                        </h3>

                        <p>
                            How much time do you usually have?
                        </p>

                    </div>

                </div>


                <div class="select-grid">


                    <div class="select-group">

                        <label for="cookingTime">
                            Maximum Cooking Time
                        </label>

                        <select
                            id="cookingTime"
                            name="cookingTime"
                        >

                            <option value="15">
                                Under 15 minutes
                            </option>

                            <option value="30" selected>
                                Under 30 minutes
                            </option>

                            <option value="45">
                                Under 45 minutes
                            </option>

                            <option value="60">
                                Under 1 hour
                            </option>

                            <option value="120">
                                Any cooking time
                            </option>

                        </select>

                    </div>


                    <div class="select-group">

                        <label for="servings">
                            Preferred Servings
                        </label>

                        <select
                            id="servings"
                            name="servings"
                        >

                            <option value="1">
                                1 Person
                            </option>

                            <option value="2" selected>
                                2 People
                            </option>

                            <option value="3">
                                3 People
                            </option>

                            <option value="4">
                                4 People
                            </option>

                            <option value="5+">
                                5+ People
                            </option>

                        </select>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 ACTION BUTTONS
                 ================================================= -->

            <div class="form-actions">

                <button
                    type="button"
                    class="reset-btn"
                    id="resetBtn"
                >

                    <i class="fa-solid fa-rotate-left"></i>

                    &nbsp; Reset

                </button>


                <button
                    type="submit"
                    class="save-btn"
                >

                    <i class="fa-solid fa-check"></i>

                    &nbsp; Save My Preferences

                </button>

            </div>


        </form>


    </main>



    <!-- SUCCESS MESSAGE -->

    <div
        class="success-message"
        id="successMessage"
    >

        <i class="fa-solid fa-circle-check"></i>

        Preferences saved successfully!

    </div>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>