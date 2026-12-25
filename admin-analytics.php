<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Analytics | SmartBite</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        :root {
            --lavender: #b9a3d9;
            --lavender-dark: #80699f;
            --lavender-light: #eee8f7;

            --mint: #a9d8cb;
            --mint-dark: #619f91;
            --mint-light: #e9f6f2;

            --sidebar: #493b50;
            --sidebar-dark: #403447;

            --dark: #342c38;
            --text: #655c69;
            --muted: #9b929f;

            --white: #ffffff;
            --background: #f7f9f8;
            --border: #e8e3eb;

            --shadow: 0 8px 25px rgba(70,55,75,0.07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DM Sans", sans-serif;
            background: var(--background);
            color: var(--dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 270px;
            height: 100vh;
            padding: 28px 19px;
            background: linear-gradient(180deg, var(--sidebar), var(--sidebar-dark));
            color: white;
            z-index: 100;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 10px;
            margin-bottom: 34px;
        }

        .sidebar-logo img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .logo-name {
            font-size: 23px;
            font-weight: 700;
        }

        .logo-name span {
            color: var(--lavender);
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border-radius: 17px;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.12);
            margin-bottom: 30px;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--mint), var(--lavender));
            color: #55465d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
        }

        .admin-info h4 {
            font-size: 11px;
            margin-bottom: 4px;
        }

        .admin-info p {
            font-size: 8px;
            color: rgba(255,255,255,0.65);
        }

        .menu-title {
            font-size: 8px;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.45);
            margin: 0 13px 12px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 43px;
            padding: 0 14px;
            border-radius: 13px;
            color: rgba(255,255,255,0.78);
            font-size: 10px;
            font-weight: 500;
            transition: 0.25s;
        }

        .menu-link i {
            width: 16px;
            text-align: center;
            font-size: 11px;
        }

        .menu-link:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }

        .menu-link.active {
            background: linear-gradient(
                90deg,
                rgba(185,163,217,0.34),
                rgba(169,216,203,0.18)
            );
            color: white;
            box-shadow: inset 3px 0 0 var(--mint);
        }

        .menu-link.logout {
            margin-top: 12px;
            color: rgba(255,255,255,0.65);
        }

        /* MAIN */

        .main {
            margin-left: 270px;
            min-height: 100vh;
        }

        /* TOPBAR */

        .topbar {
            height: 82px;
            background: rgba(255,255,255,0.97);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-heading h1 {
            font-family: "Playfair Display", serif;
            font-size: 27px;
            margin-bottom: 4px;
        }

        .page-heading p {
            font-size: 9px;
            color: var(--muted);
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notification {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #faf7fc;
            border: 1px solid var(--border);
            color: var(--lavender-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
        }

        .notification-dot {
            position: absolute;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--mint-dark);
            top: 9px;
            right: 9px;
        }

        .top-admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-avatar {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: var(--mint-light);
            color: var(--mint-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
        }

        .top-admin-info strong {
            display: block;
            font-size: 9px;
            margin-bottom: 2px;
        }

        .top-admin-info span {
            font-size: 7px;
            color: var(--muted);
        }

        /* CONTENT */

        .content {
            padding: 30px 38px 45px;
        }

        .top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .intro h2 {
            font-family: "Playfair Display", serif;
            font-size: 21px;
            margin-bottom: 5px;
        }

        .intro p {
            color: var(--muted);
            font-size: 9px;
        }

        .period-select {
            height: 38px;
            padding: 0 13px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 10px;
            color: var(--text);
            font-size: 9px;
            outline: none;
        }

        /* STAT CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .icon-lavender {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .icon-mint {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .stat-change {
            font-size: 7px;
            padding: 5px 7px;
            border-radius: 8px;
            background: var(--mint-light);
            color: var(--mint-dark);
            font-weight: 600;
        }

        .stat-card h3 {
            font-size: 22px;
            margin-bottom: 4px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 8px;
        }

        /* CHART GRID */

        .chart-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .chart-header p {
            color: var(--muted);
            font-size: 7px;
        }

        .chart-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--lavender-light);
            color: var(--lavender-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        .chart-container {
            height: 260px;
        }

        /* BOTTOM GRID */

        .bottom-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 20px;
        }

        /* POPULAR RECIPES */

        .recipe-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .recipe-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px;
            border-radius: 13px;
            background: #fcfbfd;
            border: 1px solid var(--border);
        }

        .recipe-number {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: var(--lavender-light);
            color: var(--lavender-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 700;
        }

        .recipe-details {
            flex: 1;
        }

        .recipe-details strong {
            display: block;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .recipe-details span {
            font-size: 7px;
            color: var(--muted);
        }

        .recipe-score {
            font-size: 8px;
            font-weight: 700;
            color: var(--mint-dark);
        }

        /* INSIGHTS */

        .insights {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .insight {
            padding: 14px;
            border-radius: 13px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .insight-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 10px;
            background: var(--mint-light);
            color: var(--mint-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        .insight:nth-child(2) .insight-icon {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .insight-text {
            flex: 1;
        }

        .insight-text strong {
            display: block;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .insight-text span {
            color: var(--muted);
            font-size: 7px;
        }

        /* RESPONSIVE */

        @media(max-width: 1050px) {

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-grid,
            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 800px) {

            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .main {
                margin-left: 70px;
            }

            .sidebar-logo {
                justify-content: center;
                padding: 0;
            }

            .sidebar-logo img {
                width: 42px;
                height: 42px;
            }

            .logo-name,
            .admin-info,
            .menu-title,
            .menu-link span {
                display: none;
            }

            .admin-card {
                justify-content: center;
                padding: 8px;
            }

            .menu-link {
                justify-content: center;
                padding: 0;
            }

            .content {
                padding: 25px;
            }

            .topbar {
                padding: 0 20px;
            }

            .top-admin-info {
                display: none;
            }
        }

        @media(max-width: 550px) {

            .content {
                padding: 20px 15px;
            }

            .top-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .period-select {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .chart-card {
                padding: 16px;
            }

            .chart-container {
                height: 220px;
            }
        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>

<body>


<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-logo">

        <img
            src="assets/images/logo.png"
            alt="SmartBite Logo"
        >

        <div class="logo-name">
            Smart<span>Bite</span>
        </div>

    </div>


    <div class="admin-card">

        <div class="admin-avatar">
            AD
        </div>

        <div class="admin-info">

            <h4>Administrator</h4>

            <p>Super Admin</p>

        </div>

    </div>


    <div class="menu-title">
        MAIN MENU
    </div>


    <nav class="menu">

        <a href="admin-dashboard.php" class="menu-link">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>


        <a href="admin-recipes.php" class="menu-link">
            <i class="fa-solid fa-utensils"></i>
            <span>Recipes</span>
        </a>


        <a href="add-recipe.php" class="menu-link">
            <i class="fa-solid fa-plus"></i>
            <span>Add Recipe</span>
        </a>


        <a href="edit-recipe.php" class="menu-link">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Recipe</span>
        </a>


        <a href="admin-analytics.php" class="menu-link active">
            <i class="fa-solid fa-chart-line"></i>
            <span>Analytics</span>
        </a>


        <a href="admin-login.php" class="menu-link logout" id="logoutBtn">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

    </nav>

</aside>



<!-- MAIN -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">

        <div class="page-heading">

            <h1>
                Analytics
            </h1>

            <p>
                Understand how SmartBite recipes and recommendations are performing.
            </p>

        </div>


        <div class="top-actions">

            <div class="notification" id="notificationBtn">

                <i class="fa-regular fa-bell"></i>

                <span class="notification-dot"></span>

            </div>


            <div class="top-admin">

                <div class="top-avatar">
                    AD
                </div>

                <div class="top-admin-info">

                    <strong>
                        Admin
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </div>

    </header>



    <!-- CONTENT -->

    <section class="content">


        <div class="top-row">

            <div class="intro">

                <h2>
                    SmartBite Insights
                </h2>

                <p>
                    Track recipes, users, ratings and recommendation activity.
                </p>

            </div>


            <select
                class="period-select"
                id="periodSelect"
            >

                <option value="7">
                    Last 7 Days
                </option>

                <option value="30" selected>
                    Last 30 Days
                </option>

                <option value="90">
                    Last 3 Months
                </option>

                <option value="365">
                    This Year
                </option>

            </select>

        </div>



        <!-- STAT CARDS -->

        <div class="stats-grid">


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-lavender">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <span class="stat-change">
                        +12.5%
                    </span>

                </div>

                <h3>
                    1,248
                </h3>

                <p>
                    Registered Users
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-mint">
                        <i class="fa-solid fa-utensils"></i>
                    </div>

                    <span class="stat-change">
                        +8.4%
                    </span>

                </div>

                <h3>
                    486
                </h3>

                <p>
                    Total Recipes
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-lavender">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>

                    <span class="stat-change">
                        +18.7%
                    </span>

                </div>

                <h3>
                    8,642
                </h3>

                <p>
                    Recommendations
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-mint">
                        <i class="fa-solid fa-star"></i>
                    </div>

                    <span class="stat-change">
                        +5.2%
                    </span>

                </div>

                <h3>
                    4.6
                </h3>

                <p>
                    Average Rating
                </p>

            </div>

        </div>



        <!-- CHARTS -->

        <div class="chart-grid">


            <!-- RECOMMENDATIONS CHART -->

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <h3>
                            Recommendation Activity
                        </h3>

                        <p>
                            Number of AI recommendations generated
                        </p>

                    </div>

                    <div class="chart-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                </div>


                <div class="chart-container">

                    <canvas id="recommendationChart"></canvas>

                </div>

            </div>



            <!-- CUISINE CHART -->

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <h3>
                            Popular Cuisines
                        </h3>

                        <p>
                            User preference distribution
                        </p>

                    </div>

                    <div class="chart-icon">
                        <i class="fa-solid fa-bowl-food"></i>
                    </div>

                </div>


                <div class="chart-container">

                    <canvas id="cuisineChart"></canvas>

                </div>

            </div>

        </div>



        <!-- BOTTOM -->

        <div class="bottom-grid">


            <!-- POPULAR RECIPES -->

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <h3>
                            Most Recommended Recipes
                        </h3>

                        <p>
                            Recipes receiving the highest recommendation activity
                        </p>

                    </div>

                    <div class="chart-icon">
                        <i class="fa-solid fa-fire"></i>
                    </div>

                </div>


                <div class="recipe-list">


                    <div class="recipe-item">

                        <div class="recipe-number">
                            01
                        </div>

                        <div class="recipe-details">

                            <strong>
                                Vegetable Dosa
                            </strong>

                            <span>
                                South Indian · Vegetarian
                            </span>

                        </div>

                        <div class="recipe-score">
                            1,284
                        </div>

                    </div>


                    <div class="recipe-item">

                        <div class="recipe-number">
                            02
                        </div>

                        <div class="recipe-details">

                            <strong>
                                Paneer Tikka
                            </strong>

                            <span>
                                North Indian · Vegetarian
                            </span>

                        </div>

                        <div class="recipe-score">
                            1,092
                        </div>

                    </div>


                    <div class="recipe-item">

                        <div class="recipe-number">
                            03
                        </div>

                        <div class="recipe-details">

                            <strong>
                                Tomato Rice
                            </strong>

                            <span>
                                South Indian · Vegetarian
                            </span>

                        </div>

                        <div class="recipe-score">
                            987
                        </div>

                    </div>


                    <div class="recipe-item">

                        <div class="recipe-number">
                            04
                        </div>

                        <div class="recipe-details">

                            <strong>
                                Chicken Biryani
                            </strong>

                            <span>
                                Hyderabadi · Non-Vegetarian
                            </span>

                        </div>

                        <div class="recipe-score">
                            864
                        </div>

                    </div>


                </div>

            </div>



            <!-- INSIGHTS -->

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <h3>
                            Quick Insights
                        </h3>

                        <p>
                            Highlights from SmartBite activity
                        </p>

                    </div>

                    <div class="chart-icon">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>

                </div>


                <div class="insights">


                    <div class="insight">

                        <div class="insight-icon">
                            <i class="fa-solid fa-leaf"></i>
                        </div>

                        <div class="insight-text">

                            <strong>
                                Vegetarian recipes are trending
                            </strong>

                            <span>
                                64% of recommendations were vegetarian recipes.
                            </span>

                        </div>

                    </div>


                    <div class="insight">

                        <div class="insight-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div class="insight-text">

                            <strong>
                                South Indian cuisine leads
                            </strong>

                            <span>
                                South Indian recipes received the most interest.
                            </span>

                        </div>

                    </div>


                    <div class="insight">

                        <div class="insight-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </div>

                        <div class="insight-text">

                            <strong>
                                Budget-friendly meals perform well
                            </strong>

                            <span>
                                Recipes under ₹100 receive more recommendation clicks.
                            </span>

                        </div>

                    </div>


                    <div class="insight">

                        <div class="insight-icon">
                            <i class="fa-solid fa-star"></i>
                        </div>

                        <div class="insight-text">

                            <strong>
                                User satisfaction is strong
                            </strong>

                            <span>
                                SmartBite currently has an average rating of 4.6/5.
                            </span>

                        </div>

                    </div>


                </div>

            </div>

        </div>


    </section>

</main>





<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>
</html>