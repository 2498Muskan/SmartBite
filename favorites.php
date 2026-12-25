<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Favorites | SmartBite</title>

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
           SMARTBITE - FAVORITES PAGE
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

            --shadow: 0 12px 35px rgba(92, 72, 111, 0.08);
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

        button {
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

            border-right: 1px solid
                rgba(185, 163, 217, 0.20);

            z-index: 100;

            display: flex;
            flex-direction: column;

            transition: 0.3s ease;
        }


        /* =====================================================
           BRAND
           ===================================================== */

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
            background: rgba(255,255,255,0.68);

            border: 1px solid
                rgba(255,255,255,0.85);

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
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.68);

            color: var(--lavender-dark);

            transform: translateX(2px);
        }

        .nav-item.active {
            background: white;

            color: var(--lavender-dark);

            box-shadow:
                0 6px 18px
                rgba(90,70,110,0.07);
        }


        .sidebar-bottom {
            margin-top: auto;
        }

        .logout {
            color: #a26f7c;
        }

        .logout:hover {
            color: #985465;

            background:
                rgba(255,241,244,0.75);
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
           TOPBAR
           ===================================================== */

        .topbar {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 27px;
        }

        .page-heading {
            display: flex;

            align-items: center;

            gap: 13px;
        }

        .page-heading-icon {
            width: 45px;
            height: 45px;

            border-radius: 14px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 17px;
        }

        .page-heading h1 {
            font-family: "Playfair Display", serif;

            font-size: 28px;

            color: var(--purple-text);
        }

        .page-heading p {
            color: #918695;

            font-size: 10px;

            margin-top: 3px;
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
           SUMMARY
           ===================================================== */

        .summary-card {
            background:
                linear-gradient(
                    135deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            border-radius: 20px;

            padding: 20px 23px;

            margin-bottom: 23px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            border: 1px solid
                rgba(255,255,255,0.8);
        }

        .summary-card h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 19px;

            margin-bottom: 4px;
        }

        .summary-card p {
            color: #786e80;

            font-size: 9px;
        }

        .favorite-count {
            min-width: 60px;
            height: 60px;

            border-radius: 18px;

            background: white;

            display: flex;

            flex-direction: column;

            align-items: center;
            justify-content: center;

            box-shadow:
                0 7px 20px
                rgba(90,70,110,0.07);
        }

        .favorite-count strong {
            color: var(--lavender-dark);

            font-size: 19px;
        }

        .favorite-count span {
            color: #938895;

            font-size: 8px;
        }


        /* =====================================================
           FILTER BAR
           ===================================================== */

        .filter-bar {
            background: white;

            border: 1px solid var(--border);

            border-radius: 16px;

            padding: 12px 15px;

            margin-bottom: 20px;

            display: flex;

            align-items: center;

            gap: 8px;

            box-shadow:
                0 7px 20px
                rgba(90,70,110,0.04);
        }

        .filter-label {
            color: #817683;

            font-size: 9px;

            font-weight: 700;

            margin-right: 4px;
        }

        .filter-btn {
            border: none;

            background: #faf9fb;

            color: #766b7b;

            border-radius: 9px;

            padding: 8px 12px;

            font-size: 9px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.2s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--lavender-light);

            color: var(--lavender-dark);
        }


        /* =====================================================
           RECIPE GRID
           ===================================================== */

        .recipe-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 18px;
        }


        /* =====================================================
           RECIPE CARD
           ===================================================== */

        .recipe-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 20px;

            overflow: hidden;

            box-shadow: var(--shadow);

            transition: 0.25s ease;

            position: relative;
        }

        .recipe-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 18px 38px
                rgba(92,72,111,0.12);
        }


        /* Food Image Area */

        .food-image {
            height: 180px;

            background:
                linear-gradient(
                    135deg,
                    var(--mint-light),
                    var(--lavender-light)
                );

            display: flex;

            align-items: center;
            justify-content: center;

            position: relative;
        }

        .food-image span {
            font-size: 88px;

            filter:
                drop-shadow(
                    0 10px 10px
                    rgba(80,65,90,0.13)
                );

            transition: 0.25s ease;
        }

        .recipe-card:hover
        .food-image span {
            transform: scale(1.06);
        }


        .favorite-heart {
            position: absolute;

            top: 12px;
            right: 12px;

            width: 34px;
            height: 34px;

            border-radius: 11px;

            border: none;

            background: rgba(255,255,255,0.92);

            color: #bc7189;

            cursor: pointer;

            display: flex;

            align-items: center;
            justify-content: center;

            transition: 0.2s ease;
        }

        .favorite-heart:hover {
            transform: scale(1.08);

            background: #fff2f5;
        }


        .match-badge {
            position: absolute;

            left: 12px;
            top: 12px;

            background: white;

            color: var(--mint-dark);

            padding: 6px 9px;

            border-radius: 9px;

            font-size: 8px;

            font-weight: 800;
        }


        /* Card Content */

        .recipe-content {
            padding: 17px;
        }

        .recipe-category {
            color: var(--mint-dark);

            background: var(--mint-light);

            display: inline-block;

            padding: 5px 8px;

            border-radius: 8px;

            font-size: 7px;

            font-weight: 800;

            text-transform: uppercase;

            margin-bottom: 8px;
        }

        .recipe-content h3 {
            font-family: "Playfair Display", serif;

            font-size: 18px;

            color: var(--purple-text);

            margin-bottom: 5px;
        }

        .description {
            color: #8b818f;

            font-size: 9px;

            line-height: 1.5;

            min-height: 28px;

            margin-bottom: 12px;
        }


        /* Recipe Info */

        .recipe-info {
            display: flex;

            align-items: center;

            gap: 12px;

            padding-bottom: 13px;

            border-bottom: 1px solid #f0edf1;
        }

        .info-item {
            display: flex;

            align-items: center;

            gap: 4px;

            color: #817681;

            font-size: 8px;
        }

        .info-item i {
            color: var(--lavender-dark);

            font-size: 9px;
        }


        /* Bottom */

        .card-bottom {
            display: flex;

            align-items: center;

            justify-content: space-between;

            padding-top: 12px;
        }

        .price {
            color: var(--purple-text);

            font-size: 11px;

            font-weight: 700;
        }

        .price small {
            color: #938895;

            font-size: 8px;

            font-weight: 500;
        }

        .view-btn {
            border: none;

            background: var(--lavender-dark);

            color: white;

            padding: 8px 12px;

            border-radius: 9px;

            font-size: 8px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s ease;
        }

        .view-btn:hover {
            background: #6e5889;

            transform: translateY(-1px);
        }


        /* =====================================================
           EMPTY STATE
           ===================================================== */

        .empty-state {
            display: none;

            background: white;

            border: 1px solid var(--border);

            border-radius: 20px;

            padding: 55px 20px;

            text-align: center;

            box-shadow: var(--shadow);
        }

        .empty-icon {
            width: 65px;
            height: 65px;

            margin: 0 auto 15px;

            border-radius: 20px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 25px;
        }

        .empty-state h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 22px;

            margin-bottom: 6px;
        }

        .empty-state p {
            color: #918695;

            font-size: 10px;

            margin-bottom: 17px;
        }

        .explore-btn {
            border: none;

            background: var(--lavender-dark);

            color: white;

            padding: 10px 16px;

            border-radius: 10px;

            font-size: 9px;

            font-weight: 700;

            cursor: pointer;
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

        @media (max-width: 1100px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;

                padding: 25px;
            }

            .recipe-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 800px) {

            .sidebar {
                transform: translateX(-100%);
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

        }


        @media (max-width: 600px) {

            .recipe-grid {
                grid-template-columns: 1fr;
            }

            .summary-card {
                align-items: flex-start;
            }

            .filter-bar {
                flex-wrap: wrap;
            }

            .page-heading h1 {
                font-size: 24px;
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


            <a href="ingredients.php" class="nav-item">

                <i class="fa-solid fa-kitchen-set"></i>

                Cook With What I Have

            </a>


            <a
                href="favorites.php"
                class="nav-item active"
            >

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


            <div class="page-heading">

                <div class="page-heading-icon">

                    <i class="fa-solid fa-heart"></i>

                </div>


                <div>

                    <h1>
                        My Favorites
                    </h1>

                    <p>
                        Your collection of recipes you love.
                    </p>

                </div>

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
             SUMMARY
             ===================================================== -->

        <section class="summary-card">


            <div>

                <h2>
                    Your Favorite Recipes ❤️
                </h2>

                <p>
                    Keep your favorite Indian recipes in one place
                    and come back to them whenever you want.
                </p>

            </div>


            <div class="favorite-count">

                <strong id="favoriteCount">
                    6
                </strong>

                <span>
                    Saved Recipes
                </span>

            </div>


        </section>



        <!-- =====================================================
             FILTER
             ===================================================== -->

        <div class="filter-bar">

            <span class="filter-label">
                Filter:
            </span>


            <button
                class="filter-btn active"
                data-filter="all"
            >
                All
            </button>


            <button
                class="filter-btn"
                data-filter="south"
            >
                South Indian
            </button>


            <button
                class="filter-btn"
                data-filter="north"
            >
                North Indian
            </button>


            <button
                class="filter-btn"
                data-filter="breakfast"
            >
                Breakfast
            </button>


            <button
                class="filter-btn"
                data-filter="dinner"
            >
                Dinner
            </button>

        </div>



        <!-- =====================================================
             RECIPE GRID
             ===================================================== -->

        <section
            class="recipe-grid"
            id="recipeGrid"
        >


            <!-- CARD 1 -->

            <article
                class="recipe-card"
                data-category="south breakfast"
            >

                <div class="food-image">

                    <span>
                        🥞
                    </span>

                    <span class="match-badge">
                        92% Match
                    </span>

                    <button
                        class="favorite-heart"
                        title="Remove from favorites"
                    >

                        <i class="fa-solid fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <span class="recipe-category">
                        South Indian
                    </span>

                    <h3>
                        Vegetable Dosa
                    </h3>

                    <p class="description">
                        Crispy dosa loaded with fresh vegetables
                        and mild Indian spices.
                    </p>


                    <div class="recipe-info">

                        <span class="info-item">

                            <i class="fa-regular fa-clock"></i>

                            20 min

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-fire"></i>

                            280 kcal

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-pepper-hot"></i>

                            Medium

                        </span>

                    </div>


                    <div class="card-bottom">

                        <span class="price">
                            ₹60
                            <small>estimated</small>
                        </span>


                        <a
                            href="recipe-details.php"
                            class="view-btn"
                        >
                            View Recipe
                        </a>

                    </div>

                </div>

            </article>



            <!-- CARD 2 -->

            <article
                class="recipe-card"
                data-category="south dinner"
            >

                <div class="food-image">

                    <span>
                        🍚
                    </span>

                    <span class="match-badge">
                        89% Match
                    </span>

                    <button
                        class="favorite-heart"
                        title="Remove from favorites"
                    >

                        <i class="fa-solid fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <span class="recipe-category">
                        South Indian
                    </span>

                    <h3>
                        Tomato Rice
                    </h3>

                    <p class="description">
                        Flavorful rice prepared with juicy tomatoes,
                        onions and aromatic spices.
                    </p>


                    <div class="recipe-info">

                        <span class="info-item">

                            <i class="fa-regular fa-clock"></i>

                            25 min

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-fire"></i>

                            310 kcal

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-pepper-hot"></i>

                            Medium

                        </span>

                    </div>


                    <div class="card-bottom">

                        <span class="price">
                            ₹50
                            <small>estimated</small>
                        </span>


                        <a
                            href="recipe-details.php"
                            class="view-btn"
                        >
                            View Recipe
                        </a>

                    </div>

                </div>

            </article>



            <!-- CARD 3 -->

            <article
                class="recipe-card"
                data-category="north dinner"
            >

                <div class="food-image">

                    <span>
                        🥘
                    </span>

                    <span class="match-badge">
                        86% Match
                    </span>

                    <button
                        class="favorite-heart"
                        title="Remove from favorites"
                    >

                        <i class="fa-solid fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <span class="recipe-category">
                        North Indian
                    </span>

                    <h3>
                        Paneer Masala
                    </h3>

                    <p class="description">
                        Soft paneer cooked in a rich tomato and
                        onion masala with Indian spices.
                    </p>


                    <div class="recipe-info">

                        <span class="info-item">

                            <i class="fa-regular fa-clock"></i>

                            30 min

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-fire"></i>

                            360 kcal

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-pepper-hot"></i>

                            Medium

                        </span>

                    </div>


                    <div class="card-bottom">

                        <span class="price">
                            ₹90
                            <small>estimated</small>
                        </span>


                        <a
                            href="recipe-details.php"
                            class="view-btn"
                        >
                            View Recipe
                        </a>

                    </div>

                </div>

            </article>



            <!-- CARD 4 -->

            <article
                class="recipe-card"
                data-category="south breakfast"
            >

                <div class="food-image">

                    <span>
                        🍛
                    </span>

                    <span class="match-badge">
                        84% Match
                    </span>

                    <button
                        class="favorite-heart"
                        title="Remove from favorites"
                    >

                        <i class="fa-solid fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <span class="recipe-category">
                        South Indian
                    </span>

                    <h3>
                        Idli Sambar
                    </h3>

                    <p class="description">
                        Soft steamed idlis served with warm,
                        flavorful vegetable sambar.
                    </p>


                    <div class="recipe-info">

                        <span class="info-item">

                            <i class="fa-regular fa-clock"></i>

                            25 min

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-fire"></i>

                            260 kcal

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-pepper-hot"></i>

                            Mild

                        </span>

                    </div>


                    <div class="card-bottom">

                        <span class="price">
                            ₹45
                            <small>estimated</small>
                        </span>


                        <a
                            href="recipe-details.php"
                            class="view-btn"
                        >
                            View Recipe
                        </a>

                    </div>

                </div>

            </article>



            <!-- CARD 5 -->

            <article
                class="recipe-card"
                data-category="north dinner"
            >

                <div class="food-image">

                    <span>
                        🫓
                    </span>

                    <span class="match-badge">
                        81% Match
                    </span>

                    <button
                        class="favorite-heart"
                        title="Remove from favorites"
                    >

                        <i class="fa-solid fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <span class="recipe-category">
                        North Indian
                    </span>

                    <h3>
                        Aloo Paratha
                    </h3>

                    <p class="description">
                        Golden wheat paratha stuffed with spicy
                        mashed potato filling.
                    </p>


                    <div class="recipe-info">

                        <span class="info-item">

                            <i class="fa-regular fa-clock"></i>

                            30 min

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-fire"></i>

                            320 kcal

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-pepper-hot"></i>

                            Medium

                        </span>

                    </div>


                    <div class="card-bottom">

                        <span class="price">
                            ₹55
                            <small>estimated</small>
                        </span>


                        <a
                            href="recipe-details.php"
                            class="view-btn"
                        >
                            View Recipe
                        </a>

                    </div>

                </div>

            </article>



            <!-- CARD 6 -->

            <article
                class="recipe-card"
                data-category="south dinner"
            >

                <div class="food-image">

                    <span>
                        🍳
                    </span>

                    <span class="match-badge">
                        79% Match
                    </span>

                    <button
                        class="favorite-heart"
                        title="Remove from favorites"
                    >

                        <i class="fa-solid fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <span class="recipe-category">
                        South Indian
                    </span>

                    <h3>
                        Egg Tomato Rice
                    </h3>

                    <p class="description">
                        Comforting rice combined with egg, tomato,
                        onion and aromatic spices.
                    </p>


                    <div class="recipe-info">

                        <span class="info-item">

                            <i class="fa-regular fa-clock"></i>

                            25 min

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-fire"></i>

                            390 kcal

                        </span>

                        <span class="info-item">

                            <i class="fa-solid fa-pepper-hot"></i>

                            Medium

                        </span>

                    </div>


                    <div class="card-bottom">

                        <span class="price">
                            ₹70
                            <small>estimated</small>
                        </span>


                        <a
                            href="recipe-details.php"
                            class="view-btn"
                        >
                            View Recipe
                        </a>

                    </div>

                </div>

            </article>


        </section>



        <!-- =====================================================
             EMPTY STATE
             ===================================================== -->

        <section
            class="empty-state"
            id="emptyState"
        >

            <div class="empty-icon">

                <i class="fa-regular fa-heart"></i>

            </div>

            <h2>
                No favorite recipes
            </h2>

            <p>
                Start exploring SmartBite recommendations
                and save recipes you love.
            </p>

            <a
                href="recommendations.php"
                class="explore-btn"
            >
                Explore Recipes
            </a>

        </section>


    </main>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>