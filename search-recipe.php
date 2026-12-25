<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Recipes | SmartBite</title>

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
           SMARTBITE - SEARCH RECIPE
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
           PROFILE CARD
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

        .profile-avatar-small {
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
           SEARCH HERO
           ===================================================== */

        .search-hero {
            background:
                linear-gradient(
                    135deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            border-radius: 22px;

            padding: 27px;

            margin-bottom: 20px;

            border: 1px solid
                rgba(255,255,255,0.8);

            box-shadow:
                0 10px 30px
                rgba(92,72,111,0.06);
        }

        .search-hero h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 25px;

            margin-bottom: 6px;
        }

        .search-hero p {
            color: #7e7481;

            font-size: 10px;

            margin-bottom: 17px;
        }


        /* =====================================================
           SEARCH BAR
           ===================================================== */

        .search-box {
            display: flex;

            align-items: center;

            background: white;

            border-radius: 14px;

            padding: 5px;

            border: 1px solid
                rgba(255,255,255,0.9);

            box-shadow:
                0 7px 20px
                rgba(80,65,95,0.07);
        }

        .search-icon {
            width: 43px;

            display: flex;

            align-items: center;
            justify-content: center;

            color: var(--lavender-dark);

            font-size: 13px;
        }

        .search-box input {
            flex: 1;

            border: none;

            outline: none;

            color: var(--purple-text);

            font-size: 10px;

            background: transparent;

            padding: 12px 5px;
        }

        .search-box input::placeholder {
            color: #aaa1ae;
        }

        .search-btn {
            border: none;

            background: var(--lavender-dark);

            color: white;

            border-radius: 10px;

            padding: 11px 20px;

            font-size: 9px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .search-btn:hover {
            background: #6e5889;

            transform: translateY(-1px);
        }


        /* =====================================================
           FILTER SECTION
           ===================================================== */

        .filter-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 20px;

            padding: 20px;

            box-shadow: var(--shadow);

            margin-bottom: 22px;
        }

        .filter-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 15px;
        }

        .filter-header h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 18px;
        }

        .clear-btn {
            border: none;

            background: transparent;

            color: var(--lavender-dark);

            font-size: 8px;

            font-weight: 700;

            cursor: pointer;
        }

        .filter-grid {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 12px;
        }

        .filter-group label {
            display: block;

            color: #766b7b;

            font-size: 8px;

            font-weight: 700;

            margin-bottom: 6px;
        }

        .filter-group select {
            width: 100%;

            padding: 10px 11px;

            border: 1px solid var(--border);

            border-radius: 10px;

            background: #fbfafc;

            color: var(--purple-text);

            outline: none;

            font-size: 9px;

            cursor: pointer;
        }

        .filter-group select:focus {
            border-color: var(--lavender);
        }


        /* =====================================================
           RESULTS HEADER
           ===================================================== */

        .results-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 13px;
        }

        .results-header h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 20px;
        }

        .results-count {
            color: #918695;

            font-size: 8px;
        }


        /* =====================================================
           RECIPE GRID
           ===================================================== */

        .recipe-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 17px;
        }

        .recipe-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 18px;

            overflow: hidden;

            box-shadow:
                0 8px 25px
                rgba(92,72,111,0.06);

            transition: 0.25s ease;
        }

        .recipe-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 14px 32px
                rgba(92,72,111,0.11);
        }


        /* =====================================================
           RECIPE IMAGE
           ===================================================== */

        .recipe-image {
            height: 155px;

            position: relative;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #dff1eb,
                    #eee7f6
                );
        }

        .recipe-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            transition: 0.4s ease;
        }

        .recipe-card:hover
        .recipe-image img {
            transform: scale(1.04);
        }

        .diet-badge {
            position: absolute;

            top: 10px;
            left: 10px;

            background: rgba(255,255,255,0.93);

            padding: 6px 8px;

            border-radius: 8px;

            color: var(--mint-dark);

            font-size: 7px;

            font-weight: 700;
        }

        .favorite-btn {
            position: absolute;

            top: 10px;
            right: 10px;

            width: 31px;
            height: 31px;

            border: none;

            border-radius: 9px;

            background:
                rgba(255,255,255,0.93);

            color: #958a9b;

            cursor: pointer;

            transition: 0.2s;
        }

        .favorite-btn:hover,
        .favorite-btn.active {
            color: #bd7187;
        }


        /* =====================================================
           RECIPE CONTENT
           ===================================================== */

        .recipe-content {
            padding: 15px;
        }

        .recipe-content h3 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 17px;

            margin-bottom: 4px;
        }

        .recipe-cuisine {
            color: #938795;

            font-size: 8px;

            margin-bottom: 10px;
        }

        .recipe-meta {
            display: flex;

            gap: 7px;

            flex-wrap: wrap;

            margin-bottom: 12px;
        }

        .meta-item {
            background: #f7f5f8;

            padding: 6px 7px;

            border-radius: 7px;

            color: #776c7c;

            font-size: 7px;
        }

        .meta-item i {
            color: var(--mint-dark);

            margin-right: 3px;
        }

        .view-btn {
            display: block;

            width: 100%;

            text-align: center;

            padding: 9px;

            border-radius: 9px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 8px;

            font-weight: 700;

            transition: 0.2s;
        }

        .view-btn:hover {
            background: var(--lavender);

            color: white;
        }


        /* =====================================================
           NO RESULTS
           ===================================================== */

        .no-results {
            display: none;

            text-align: center;

            padding: 50px 20px;

            background: white;

            border: 1px solid var(--border);

            border-radius: 18px;
        }

        .no-results i {
            font-size: 30px;

            color: var(--lavender);

            margin-bottom: 12px;
        }

        .no-results h3 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 18px;

            margin-bottom: 5px;
        }

        .no-results p {
            color: #938895;

            font-size: 9px;
        }


        /* =====================================================
           TOAST
           ===================================================== */

        .toast {
            position: fixed;

            right: 25px;
            bottom: 25px;

            background: var(--purple-text);

            color: white;

            padding: 12px 17px;

            border-radius: 11px;

            font-size: 9px;

            box-shadow:
                0 10px 30px
                rgba(50,40,60,0.18);

            opacity: 0;

            transform: translateY(15px);

            pointer-events: none;

            transition: 0.3s ease;

            z-index: 1000;
        }

        .toast.show {
            opacity: 1;

            transform: translateY(0);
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

            .filter-grid {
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

            .search-box {
                flex-wrap: wrap;

                padding: 8px;
            }

            .search-icon {
                width: 35px;
            }

            .search-btn {
                width: 100%;

                margin-top: 5px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .recipe-grid {
                grid-template-columns: 1fr;
            }

            .results-header {
                align-items: flex-start;

                flex-direction: column;

                gap: 4px;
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


        <!-- USER -->

        <div class="profile-card">

            <div class="profile-avatar-small">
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


        <!-- MENU -->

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


            <a href="search-recipe.php"
               class="nav-item active">

                <i class="fa-solid fa-magnifying-glass"></i>

                Search Recipes

            </a>


            <a href="recommendations.php"
               class="nav-item">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

                AI Recommendations

            </a>


            <a href="ingredients.php"
               class="nav-item">

                <i class="fa-solid fa-kitchen-set"></i>

                Cook With What I Have

            </a>


            <a href="favorites.php"
               class="nav-item">

                <i class="fa-solid fa-heart"></i>

                My Favorites

            </a>


            <a href="history.php"
               class="nav-item">

                <i class="fa-solid fa-clock-rotate-left"></i>

                Recommendation History

            </a>


            <a href="profile.php"
               class="nav-item">

                <i class="fa-solid fa-user"></i>

                My Profile

            </a>


        </nav>


        <!-- LOGOUT -->

        <div class="sidebar-bottom">

            <a href="index.php"
               class="nav-item logout"
               id="logoutBtn">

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


            <div class="page-heading">

                <div class="page-heading-icon">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </div>


                <div>

                    <h1>
                        Search Recipes
                    </h1>

                    <p>
                        Find delicious recipes from our SmartBite collection.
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
             SEARCH HERO
             ===================================================== -->

        <section class="search-hero">

            <h2>
                What are you craving today? 🍛
            </h2>

            <p>
                Search from our collection of Indian recipes
                and discover something delicious.
            </p>


            <div class="search-box">

                <div class="search-icon">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </div>


                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search for dosa, biryani, paneer, tomato rice..."
                >


                <button
                    class="search-btn"
                    id="searchBtn"
                >

                    Search Recipes

                </button>

            </div>

        </section>



        <!-- =====================================================
             FILTERS
             ===================================================== -->

        <section class="filter-card">


            <div class="filter-header">

                <h2>
                    Refine Your Search
                </h2>

                <button
                    class="clear-btn"
                    id="clearFilters"
                >

                    <i class="fa-solid fa-rotate-left"></i>

                    Clear Filters

                </button>

            </div>


            <div class="filter-grid">


                <!-- CUISINE -->

                <div class="filter-group">

                    <label>
                        Cuisine
                    </label>

                    <select id="cuisineFilter">

                        <option value="all">
                            All Cuisines
                        </option>

                        <option value="south">
                            South Indian
                        </option>

                        <option value="north">
                            North Indian
                        </option>

                        <option value="andhra">
                            Andhra
                        </option>

                        <option value="telangana">
                            Telangana
                        </option>

                        <option value="punjabi">
                            Punjabi
                        </option>

                    </select>

                </div>


                <!-- MEAL -->

                <div class="filter-group">

                    <label>
                        Meal Type
                    </label>

                    <select id="mealFilter">

                        <option value="all">
                            All Meals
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

                        <option value="snack">
                            Snack
                        </option>

                    </select>

                </div>


                <!-- DIET -->

                <div class="filter-group">

                    <label>
                        Food Type
                    </label>

                    <select id="dietFilter">

                        <option value="all">
                            All
                        </option>

                        <option value="vegetarian">
                            Vegetarian
                        </option>

                        <option value="nonveg">
                            Non-Vegetarian
                        </option>

                    </select>

                </div>


                <!-- CALORIES -->

                <div class="filter-group">

                    <label>
                        Calories
                    </label>

                    <select id="calorieFilter">

                        <option value="all">
                            Any Calories
                        </option>

                        <option value="low">
                            Below 300 kcal
                        </option>

                        <option value="medium">
                            300 - 500 kcal
                        </option>

                        <option value="high">
                            Above 500 kcal
                        </option>

                    </select>

                </div>


            </div>

        </section>



        <!-- =====================================================
             RESULTS
             ===================================================== -->

        <div class="results-header">

            <h2>
                Recipe Collection
            </h2>

            <span
                class="results-count"
                id="resultsCount"
            >
                6 recipes found
            </span>

        </div>



        <!-- =====================================================
             RECIPE GRID
             ===================================================== -->

        <div
            class="recipe-grid"
            id="recipeGrid"
        >


            <!-- RECIPE 1 -->

            <article
                class="recipe-card"
                data-name="masala dosa"
                data-cuisine="south"
                data-meal="breakfast"
                data-diet="vegetarian"
                data-calories="320"
            >

                <div class="recipe-image">

                    <img
                        src="https://images.unsplash.com/photo-1668236543090-82eba5ee5976?auto=format&fit=crop&w=700&q=80"
                        alt="Masala Dosa"
                    >

                    <span class="diet-badge">
                        🌿 Vegetarian
                    </span>

                    <button
                        class="favorite-btn"
                        title="Add to favorites"
                    >

                        <i class="fa-regular fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <h3>
                        Masala Dosa
                    </h3>

                    <p class="recipe-cuisine">
                        South Indian • Breakfast
                    </p>


                    <div class="recipe-meta">

                        <span class="meta-item">

                            <i class="fa-solid fa-fire"></i>

                            320 kcal

                        </span>

                        <span class="meta-item">

                            <i class="fa-regular fa-clock"></i>

                            25 min

                        </span>

                        <span class="meta-item">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            ₹50

                        </span>

                    </div>


                    <a
                        href="recipe-details.php"
                        class="view-btn"
                    >

                        View Recipe

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>



            <!-- RECIPE 2 -->

            <article
                class="recipe-card"
                data-name="vegetable biryani"
                data-cuisine="south"
                data-meal="lunch"
                data-diet="vegetarian"
                data-calories="450"
            >

                <div class="recipe-image">

                    <img
                        src="https://images.unsplash.com/photo-1631515242808-497c3fbd3972?auto=format&fit=crop&w=700&q=80"
                        alt="Vegetable Biryani"
                    >

                    <span class="diet-badge">
                        🌿 Vegetarian
                    </span>

                    <button
                        class="favorite-btn"
                        title="Add to favorites"
                    >

                        <i class="fa-regular fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <h3>
                        Vegetable Biryani
                    </h3>

                    <p class="recipe-cuisine">
                        Indian • Lunch
                    </p>


                    <div class="recipe-meta">

                        <span class="meta-item">

                            <i class="fa-solid fa-fire"></i>

                            450 kcal

                        </span>

                        <span class="meta-item">

                            <i class="fa-regular fa-clock"></i>

                            45 min

                        </span>

                        <span class="meta-item">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            ₹90

                        </span>

                    </div>


                    <a
                        href="recipe-details.php"
                        class="view-btn"
                    >

                        View Recipe

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>



            <!-- RECIPE 3 -->

            <article
                class="recipe-card"
                data-name="paneer butter masala"
                data-cuisine="north"
                data-meal="dinner"
                data-diet="vegetarian"
                data-calories="390"
            >

                <div class="recipe-image">

                    <img
                        src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=700&q=80"
                        alt="Paneer Butter Masala"
                    >

                    <span class="diet-badge">
                        🌿 Vegetarian
                    </span>

                    <button
                        class="favorite-btn"
                        title="Add to favorites"
                    >

                        <i class="fa-regular fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <h3>
                        Paneer Butter Masala
                    </h3>

                    <p class="recipe-cuisine">
                        North Indian • Dinner
                    </p>


                    <div class="recipe-meta">

                        <span class="meta-item">

                            <i class="fa-solid fa-fire"></i>

                            390 kcal

                        </span>

                        <span class="meta-item">

                            <i class="fa-regular fa-clock"></i>

                            30 min

                        </span>

                        <span class="meta-item">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            ₹120

                        </span>

                    </div>


                    <a
                        href="recipe-details.php"
                        class="view-btn"
                    >

                        View Recipe

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>



            <!-- RECIPE 4 -->

            <article
                class="recipe-card"
                data-name="tomato rice"
                data-cuisine="south"
                data-meal="lunch"
                data-diet="vegetarian"
                data-calories="280"
            >

                <div class="recipe-image">

                    <img
                        src="https://images.unsplash.com/photo-1596797038530-2c107229654b?auto=format&fit=crop&w=700&q=80"
                        alt="Tomato Rice"
                    >

                    <span class="diet-badge">
                        🌿 Vegetarian
                    </span>

                    <button
                        class="favorite-btn"
                        title="Add to favorites"
                    >

                        <i class="fa-regular fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <h3>
                        Tomato Rice
                    </h3>

                    <p class="recipe-cuisine">
                        South Indian • Lunch
                    </p>


                    <div class="recipe-meta">

                        <span class="meta-item">

                            <i class="fa-solid fa-fire"></i>

                            280 kcal

                        </span>

                        <span class="meta-item">

                            <i class="fa-regular fa-clock"></i>

                            20 min

                        </span>

                        <span class="meta-item">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            ₹45

                        </span>

                    </div>


                    <a
                        href="recipe-details.php"
                        class="view-btn"
                    >

                        View Recipe

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>



            <!-- RECIPE 5 -->

            <article
                class="recipe-card"
                data-name="idli sambar"
                data-cuisine="south"
                data-meal="breakfast"
                data-diet="vegetarian"
                data-calories="290"
            >

                <div class="recipe-image">

                    <img
                        src="https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=700&q=80"
                        alt="Idli Sambar"
                    >

                    <span class="diet-badge">
                        🌿 Vegetarian
                    </span>

                    <button
                        class="favorite-btn"
                        title="Add to favorites"
                    >

                        <i class="fa-regular fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <h3>
                        Idli & Sambar
                    </h3>

                    <p class="recipe-cuisine">
                        South Indian • Breakfast
                    </p>


                    <div class="recipe-meta">

                        <span class="meta-item">

                            <i class="fa-solid fa-fire"></i>

                            290 kcal

                        </span>

                        <span class="meta-item">

                            <i class="fa-regular fa-clock"></i>

                            25 min

                        </span>

                        <span class="meta-item">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            ₹40

                        </span>

                    </div>


                    <a
                        href="recipe-details.php"
                        class="view-btn"
                    >

                        View Recipe

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>



            <!-- RECIPE 6 -->

            <article
                class="recipe-card"
                data-name="chicken biryani"
                data-cuisine="andhra"
                data-meal="dinner"
                data-diet="nonveg"
                data-calories="580"
            >

                <div class="recipe-image">

                    <img
                        src="https://images.unsplash.com/photo-1563379091339-03246963d51a?auto=format&fit=crop&w=700&q=80"
                        alt="Chicken Biryani"
                    >

                    <span
                        class="diet-badge"
                        style="color:#a46f7d;"
                    >
                        🍗 Non-Veg
                    </span>

                    <button
                        class="favorite-btn"
                        title="Add to favorites"
                    >

                        <i class="fa-regular fa-heart"></i>

                    </button>

                </div>


                <div class="recipe-content">

                    <h3>
                        Chicken Biryani
                    </h3>

                    <p class="recipe-cuisine">
                        Andhra Style • Dinner
                    </p>


                    <div class="recipe-meta">

                        <span class="meta-item">

                            <i class="fa-solid fa-fire"></i>

                            580 kcal

                        </span>

                        <span class="meta-item">

                            <i class="fa-regular fa-clock"></i>

                            55 min

                        </span>

                        <span class="meta-item">

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            ₹150

                        </span>

                    </div>


                    <a
                        href="recipe-details.php"
                        class="view-btn"
                    >

                        View Recipe

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>


        </div>



        <!-- NO RESULTS -->

        <div
            class="no-results"
            id="noResults"
        >

            <i class="fa-solid fa-bowl-food"></i>

            <h3>
                No recipes found
            </h3>

            <p>
                Try a different search term or change your filters.
            </p>

        </div>


    </main>



    <!-- TOAST -->

    <div
        class="toast"
        id="toast"
    >
        Recipe added to favorites!
    </div>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>