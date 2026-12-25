<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | SmartBite</title>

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
           SMARTBITE USER DASHBOARD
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
           USER PROFILE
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

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;

            color: var(--purple-text);

            font-size: 13px;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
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

            box-shadow: 0 6px 18px rgba(90, 70, 110, 0.07);
        }


        /* Bottom */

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
           MAIN CONTENT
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

            margin-bottom: 30px;
        }

        .welcome h1 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 32px;

            margin-bottom: 5px;
        }

        .welcome h1 span {
            color: var(--lavender-dark);
        }

        .welcome p {
            color: #877d8c;

            font-size: 13px;
        }


        /* Search */

        .top-actions {
            display: flex;

            align-items: center;

            gap: 12px;
        }

        .search-box {
            width: 230px;

            height: 43px;

            display: flex;

            align-items: center;

            gap: 9px;

            padding: 0 14px;

            background: white;

            border: 1px solid var(--border);

            border-radius: 13px;
        }

        .search-box i {
            color: #a195aa;

            font-size: 13px;
        }

        .search-box input {
            width: 100%;

            border: none;

            outline: none;

            background: transparent;

            font-size: 12px;

            color: var(--dark-text);
        }

        .search-box input::placeholder {
            color: #aaa2ae;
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
           HERO CARD
           ===================================================== */

        .hero-card {
            position: relative;

            overflow: hidden;

            min-height: 220px;

            border-radius: 25px;

            padding: 34px 38px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            background:
                linear-gradient(
                    120deg,
                    #eee8f7,
                    #e7f6f1
                );

            margin-bottom: 25px;
        }

        .hero-card::before {
            content: "";

            position: absolute;

            width: 260px;
            height: 260px;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.30);

            right: -90px;
            top: -120px;
        }

        .hero-card::after {
            content: "";

            position: absolute;

            width: 150px;
            height: 150px;

            border-radius: 50%;

            border: 1px solid rgba(128, 105, 159, 0.12);

            right: 180px;
            bottom: -85px;
        }

        .hero-content {
            position: relative;

            z-index: 2;

            max-width: 590px;
        }

        .hero-label {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 7px 12px;

            background: rgba(255, 255, 255, 0.72);

            color: var(--mint-dark);

            border-radius: 20px;

            font-size: 10px;

            font-weight: 700;

            margin-bottom: 13px;
        }

        .hero-content h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 29px;

            line-height: 1.2;

            margin-bottom: 9px;
        }

        .hero-content p {
            color: #716a78;

            font-size: 12px;

            line-height: 1.7;

            max-width: 500px;

            margin-bottom: 20px;
        }

        .discover-btn {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 11px 17px;

            border-radius: 12px;

            background: var(--lavender-dark);

            color: white;

            font-size: 12px;

            font-weight: 700;

            transition: 0.25s ease;
        }

        .discover-btn:hover {
            transform: translateY(-2px);

            box-shadow: 0 8px 20px rgba(128, 105, 159, 0.20);
        }


        /* Hero food visual */

        .hero-food {
            position: relative;

            z-index: 2;

            width: 190px;
            height: 190px;

            margin-right: 35px;

            border-radius: 50%;

            display: flex;

            align-items: center;
            justify-content: center;

            background: rgba(255, 255, 255, 0.50);

            box-shadow:
                0 12px 30px rgba(90, 70, 110, 0.08);

            font-size: 85px;
        }


        /* =====================================================
           QUICK STATS
           ===================================================== */

        .section-title {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 15px;
        }

        .section-title h3 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 21px;
        }

        .section-title a {
            color: var(--lavender-dark);

            font-size: 11px;

            font-weight: 700;
        }

        .stats-grid {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 15px;

            margin-bottom: 30px;
        }

        .stat-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 18px;

            padding: 19px;

            box-shadow: var(--shadow);

            transition: 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-top {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 15px;
        }

        .stat-icon {
            width: 36px;
            height: 36px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 13px;
        }

        .stat-card:nth-child(2) .stat-icon,
        .stat-card:nth-child(4) .stat-icon {
            background: var(--mint-light);

            color: var(--mint-dark);
        }

        .stat-number {
            color: var(--purple-text);

            font-size: 24px;

            font-weight: 700;
        }

        .stat-label {
            color: #8a808e;

            font-size: 11px;
        }


        /* =====================================================
           DASHBOARD GRID
           ===================================================== */

        .dashboard-grid {
            display: grid;

            grid-template-columns: 1.4fr 0.8fr;

            gap: 20px;
        }


        /* =====================================================
           RECOMMENDATION CARD
           ===================================================== */

        .content-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 20px;

            padding: 22px;

            box-shadow: var(--shadow);
        }

        .recipe-list {
            display: flex;

            flex-direction: column;

            gap: 12px;
        }

        .recipe-item {
            display: flex;

            align-items: center;

            gap: 13px;

            padding: 11px;

            border-radius: 14px;

            background: #fbfafc;

            border: 1px solid #f0ebf2;

            transition: 0.25s ease;
        }

        .recipe-item:hover {
            transform: translateX(3px);

            border-color: var(--lavender);
        }

        .recipe-image {
            width: 58px;
            height: 58px;

            flex-shrink: 0;

            border-radius: 13px;

            display: flex;

            align-items: center;
            justify-content: center;

            overflow: hidden;
            background: var(--mint-light);
        }

        .recipe-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
        }

        .recipe-info {
            flex: 1;

            min-width: 0;
        }

        .recipe-info h4 {
            color: var(--purple-text);

            font-size: 13px;

            margin-bottom: 4px;
        }

        .recipe-info p {
            color: #918791;

            font-size: 10px;
        }

        .match {
            padding: 6px 9px;

            border-radius: 10px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 10px;

            font-weight: 700;
        }


        /* =====================================================
           PREFERENCE CARD
           ===================================================== */

        .preference-list {
            display: flex;

            flex-direction: column;

            gap: 14px;
        }

        .preference {
            display: flex;

            justify-content: space-between;

            align-items: center;

            padding-bottom: 12px;

            border-bottom: 1px solid #f0ebf2;
        }

        .preference:last-child {
            border-bottom: none;

            padding-bottom: 0;
        }

        .preference-name {
            color: #847987;

            font-size: 11px;
        }

        .preference-value {
            padding: 6px 10px;

            background: var(--mint-light);

            color: var(--mint-dark);

            border-radius: 9px;

            font-size: 10px;

            font-weight: 700;
        }

        .edit-preferences {
            width: 100%;

            margin-top: 18px;

            height: 40px;

            border-radius: 11px;

            border: 1px solid var(--lavender);

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 11px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.25s ease;
        }

        .edit-preferences:hover {
            background: #e5dcf1;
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

        @media (max-width: 1050px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;

                padding: 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-food {
                margin-right: 10px;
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

            .top-actions {
                display: none;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .hero-food {
                display: none;
            }

        }


        @media (max-width: 550px) {

            .welcome {
                display: flex;

                flex-direction: column;
            }

            .welcome h1 {
                font-size: 27px;
            }

            .topbar {
                align-items: flex-start;
            }

            .hero-card {
                padding: 25px;

                min-height: auto;
            }

            .hero-content h2 {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;

                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 21px;
            }

            .content-card {
                padding: 17px;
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


            <a
                href="dashboard.php"
                class="nav-item active"
            >
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>


            <a
                href="preferences.php"
                class="nav-item"
            >
                <i class="fa-solid fa-sliders"></i>
                My Preferences
            </a>


            <a
                href="recommendations.php"
                class="nav-item"
            >
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                AI Recommendations
            </a>


            <a
                href="ingredients.php"
                class="nav-item"
            >
                <i class="fa-solid fa-kitchen-set"></i>
                Cook With What I Have
            </a>


            <a
                href="favorites.php"
                class="nav-item"
            >
                <i class="fa-solid fa-heart"></i>
                My Favorites
            </a>


            <a
                href="history.php"
                class="nav-item"
            >
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recommendation History
            </a>


            <a
                href="profile.php"
                class="nav-item"
            >
                <i class="fa-solid fa-user"></i>
                My Profile
            </a>

        </nav>


        <!-- Bottom -->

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


        <!-- =================================================
             TOP BAR
             ================================================= -->

        <header class="topbar">


            <div class="welcome">

                <h1>
                    Hello, <span>Foodie!</span> 👋
                </h1>

                <p>
                    Let's find something delicious for you today.
                </p>

            </div>


            <div class="top-actions">


                <!-- Search -->

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="dashboardSearch"
                        placeholder="Search recipes..."
                    >

                </div>


                <!-- Notification -->

                <button
                    class="notification"
                    id="notificationBtn"
                    aria-label="Notifications"
                >

                    <i class="fa-regular fa-bell"></i>

                </button>


            </div>


            <!-- Mobile Menu -->

            <button
                class="mobile-menu-btn"
                id="mobileMenuBtn"
            >

                <i class="fa-solid fa-bars"></i>

            </button>

        </header>



        <!-- =================================================
             HERO
             ================================================= -->

        <section class="hero-card">


            <div class="hero-content">


                <div class="hero-label">

                    <i class="fa-solid fa-wand-magic-sparkles"></i>

                    AI-Powered For You

                </div>


                <h2>
                    What are you craving today?
                </h2>


                <p>

                    Tell SmartBite what you have, what you like,
                    and what fits your lifestyle. We'll find
                    recipes made just for you.

                </p>


                <a
                    href="recommendations.php"
                    class="discover-btn"
                >

                    Get My Recommendations

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


            <div class="hero-food">
                🍛
            </div>


        </section>



        <!-- =================================================
             QUICK STATS
             ================================================= -->

        <div class="section-title">

            <h3>
                Your Food Journey
            </h3>

        </div>


        <section class="stats-grid">


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">

                        <i class="fa-solid fa-wand-magic-sparkles"></i>

                    </div>

                </div>

                <div class="stat-number">
                    24
                </div>

                <div class="stat-label">
                    Recipes Recommended
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">

                        <i class="fa-solid fa-heart"></i>

                    </div>

                </div>

                <div class="stat-number">
                    8
                </div>

                <div class="stat-label">
                    Favorite Recipes
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">

                        <i class="fa-solid fa-star"></i>

                    </div>

                </div>

                <div class="stat-number">
                    12
                </div>

                <div class="stat-label">
                    Recipes Rated
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">

                        <i class="fa-solid fa-bowl-food"></i>

                    </div>

                </div>

                <div class="stat-number">
                    6
                </div>

                <div class="stat-label">
                    Cuisines Explored
                </div>

            </div>


        </section>



        <!-- =================================================
             LOWER DASHBOARD
             ================================================= -->

        <section class="dashboard-grid">


            <!-- =================================================
                 RECOMMENDATIONS
                 ================================================= -->

            <div class="content-card">


                <div class="section-title">

                    <h3>
                        Recommended For You
                    </h3>

                    <a href="recommendations.php">
                        View All
                    </a>

                </div>


                <div class="recipe-list">


                    <!-- Recipe 1 -->

                    <a
                        href="recipe-details.php"
                        class="recipe-item"
                    >

                        <div class="recipe-image">
                            <img src="assets/images/food/Dosa.jpg" alt="Masala Dosa" loading="lazy"
                                 onerror="this.onerror=null;this.src='assets/images/food/idly-sambar.jpg';">
                        </div>

                        <div class="recipe-info">

                            <h4>
                                Masala Dosa
                            </h4>

                            <p>
                                South Indian • ₹45 • 310 kcal
                            </p>

                        </div>

                        <div class="match">
                            94% Match
                        </div>

                    </a>


                    <!-- Recipe 2 -->

                    <a
                        href="recipe-details.php"
                        class="recipe-item"
                    >

                        <div class="recipe-image">
                            <img src="assets/images/food/Peas Pulao.jpg" alt="Vegetable Pulao" loading="lazy"
                                 onerror="this.onerror=null;this.src='assets/images/food/Dosa.jpg';">
                        </div>

                        <div class="recipe-info">

                            <h4>
                                Vegetable Pulao
                            </h4>

                            <p>
                                Indian • ₹70 • 350 kcal
                            </p>

                        </div>

                        <div class="match">
                            89% Match
                        </div>

                    </a>


                    <!-- Recipe 3 -->

                    <a
                        href="recipe-details.php"
                        class="recipe-item"
                    >

                        <div class="recipe-image">
                            <img src="assets/images/food/idly-sambar.jpg" alt="Vegetable Sambar" loading="lazy">
                        </div>

                        <div class="recipe-info">

                            <h4>
                                Vegetable Sambar
                            </h4>

                            <p>
                                South Indian • ₹40 • 220 kcal
                            </p>

                        </div>

                        <div class="match">
                            85% Match
                        </div>

                    </a>


                    <!-- Recipe 4 -->

                    <a
                        href="recipe-details.php"
                        class="recipe-item"
                    >

                        <div class="recipe-image">
                            <img src="assets/images/food/Paneer Tikka.jpg" alt="Paneer Tikka" loading="lazy">
                        </div>

                        <div class="recipe-info">

                            <h4>
                                Paneer Tikka
                            </h4>

                            <p>
                                North Indian • ₹95 • 290 kcal
                            </p>

                        </div>

                        <div class="match">
                            81% Match
                        </div>

                    </a>


                </div>

            </div>



            <!-- =================================================
                 PREFERENCES
                 ================================================= -->

            <div class="content-card">


                <div class="section-title">

                    <h3>
                        My Preferences
                    </h3>

                </div>


                <div class="preference-list">


                    <div class="preference">

                        <span class="preference-name">
                            Food Type
                        </span>

                        <span class="preference-value">
                            Vegetarian
                        </span>

                    </div>


                    <div class="preference">

                        <span class="preference-name">
                            Cuisine
                        </span>

                        <span class="preference-value">
                            South Indian
                        </span>

                    </div>


                    <div class="preference">

                        <span class="preference-name">
                            Meal
                        </span>

                        <span class="preference-value">
                            Dinner
                        </span>

                    </div>


                    <div class="preference">

                        <span class="preference-name">
                            Budget
                        </span>

                        <span class="preference-value">
                            ₹100
                        </span>

                    </div>


                    <div class="preference">

                        <span class="preference-name">
                            Calories
                        </span>

                        <span class="preference-value">
                            Below 400
                        </span>

                    </div>


                    <div class="preference">

                        <span class="preference-name">
                            Spice
                        </span>

                        <span class="preference-value">
                            Medium
                        </span>

                    </div>


                </div>


                <button
                    class="edit-preferences"
                    id="editPreferences"
                >

                    <i class="fa-solid fa-pen"></i>

                    &nbsp; Edit Preferences

                </button>


            </div>


        </section>


    </main>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>