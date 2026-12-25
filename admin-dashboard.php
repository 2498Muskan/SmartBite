<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | SmartBite</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        :root {
            --lavender: #b9a3d9;
            --lavender-dark: #80699f;
            --lavender-light: #eee8f7;

            --mint: #a9d8cb;
            --mint-dark: #619f91;
            --mint-light: #e9f6f2;

            --sidebar: #493b50;
            --sidebar-light: #5d4e65;

            --dark: #342c38;
            --text: #655c69;
            --muted: #9b929f;

            --white: #ffffff;
            --background: #f7f9f8;
            --border: #e8e3eb;

            --shadow: 0 8px 25px rgba(70, 55, 75, 0.07);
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
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;

            width: 270px;
            height: 100vh;

            background:
                linear-gradient(
                    180deg,
                    #493b50 0%,
                    #403447 100%
                );

            color: white;

            padding: 28px 19px;

            z-index: 100;

            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }

        /* Logo */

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
            letter-spacing: -0.5px;
        }

        .logo-name span {
            color: #b9a3d9;
        }

        /* Admin Card */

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

            background:
                linear-gradient(
                    135deg,
                    var(--mint),
                    var(--lavender)
                );

            color: #55465d;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: 700;
            font-size: 13px;
        }

        .admin-info h4 {
            font-size: 11px;
            margin-bottom: 4px;
        }

        .admin-info p {
            font-size: 8px;
            color: rgba(255,255,255,0.65);
        }

        /* Menu */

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
            background:
                linear-gradient(
                    90deg,
                    rgba(185,163,217,0.34),
                    rgba(169,216,203,0.18)
                );

            color: white;

            box-shadow:
                inset 3px 0 0 var(--mint);
        }

        .menu-link.logout {
            margin-top: 12px;
            color: rgba(255,255,255,0.65);
        }

        .menu-link.logout:hover {
            color: white;
            background: rgba(255,255,255,0.08);
        }

        /* =====================================
           MAIN
        ===================================== */

        .main {
            margin-left: 270px;
            min-height: 100vh;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .topbar {
            height: 82px;

            background: rgba(255,255,255,0.96);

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

        /* =====================================
           CONTENT
        ===================================== */

        .content {
            padding: 30px 38px 40px;
        }

        /* =====================================
           WELCOME
        ===================================== */

        .welcome-card {
            min-height: 145px;

            border-radius: 22px;

            padding: 28px 30px;

            background:
                linear-gradient(
                    110deg,
                    #eee8f7 0%,
                    #e9f6f2 100%
                );

            border: 1px solid rgba(185,163,217,0.22);

            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 25px;

            overflow: hidden;

            position: relative;
        }

        .welcome-card::after {
            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            border-radius: 50%;

            background: rgba(255,255,255,0.30);

            right: 100px;
            top: -130px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-content h2 {
            font-family: "Playfair Display", serif;

            font-size: 25px;

            margin-bottom: 8px;
        }

        .welcome-content p {
            font-size: 10px;

            color: var(--text);

            max-width: 520px;

            line-height: 1.7;
        }

        .welcome-icon {
            width: 90px;
            height: 90px;

            border-radius: 25px;

            background: rgba(255,255,255,0.55);

            display: flex;
            align-items: center;
            justify-content: center;

            color: var(--lavender-dark);

            font-size: 35px;

            position: relative;
            z-index: 2;
        }

        /* =====================================
           STAT CARDS
        ===================================== */

        .stats-grid {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }

        .stat-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 18px;

            padding: 20px;

            box-shadow: var(--shadow);

            position: relative;

            overflow: hidden;

            transition: 0.25s;
        }

        .stat-card:hover {
            transform: translateY(-3px);

            box-shadow:
                0 13px 30px rgba(70,55,75,0.10);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 18px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
        }

        .stat-icon.lavender {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .stat-icon.mint {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .stat-change {
            font-size: 8px;

            padding: 5px 8px;

            border-radius: 20px;

            background: var(--mint-light);

            color: var(--mint-dark);

            font-weight: 600;
        }

        .stat-card h3 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .stat-card p {
            font-size: 9px;
            color: var(--muted);
        }

        /* =====================================
           MAIN GRID
        ===================================== */

        .dashboard-grid {
            display: grid;

            grid-template-columns: 1.55fr 1fr;

            gap: 20px;
        }

        .card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 21px;

            box-shadow: var(--shadow);

            padding: 22px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 22px;
        }

        .card-header h3 {
            font-family: "Playfair Display", serif;

            font-size: 17px;
        }

        .view-link {
            font-size: 8px;

            color: var(--lavender-dark);

            font-weight: 600;
        }

        .view-link:hover {
            text-decoration: underline;
        }

        /* =====================================
           ACTIVITY CHART
        ===================================== */

        .chart-area {
            height: 220px;

            position: relative;

            display: flex;
            align-items: flex-end;

            gap: 12px;

            padding: 20px 5px 25px;

            border-bottom: 1px solid var(--border);
        }

        .chart-line {
            position: absolute;

            left: 0;
            right: 0;

            height: 1px;

            background: #eeeaf1;
        }

        .line-one {
            top: 30px;
        }

        .line-two {
            top: 80px;
        }

        .line-three {
            top: 130px;
        }

        .line-four {
            top: 180px;
        }

        .bars {
            width: 100%;
            height: 100%;

            display: flex;
            align-items: flex-end;

            justify-content: space-around;

            position: relative;

            z-index: 2;
        }

        .bar-wrapper {
            height: 100%;

            display: flex;
            flex-direction: column;

            justify-content: flex-end;

            align-items: center;

            gap: 7px;
        }

        .bar {
            width: 27px;

            border-radius: 7px 7px 3px 3px;

            background:
                linear-gradient(
                    180deg,
                    var(--lavender),
                    var(--mint)
                );

            transition: 0.3s;
        }

        .bar:hover {
            transform: scaleY(1.05);
        }

        .bar-label {
            font-size: 7px;
            color: var(--muted);
        }

        /* =====================================
           QUICK ACTIONS
        ===================================== */

        .quick-actions {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px;
        }

        .quick-action {
            padding: 16px;

            border-radius: 15px;

            background: #fbfafc;

            border: 1px solid var(--border);

            display: flex;
            align-items: center;

            gap: 12px;

            transition: 0.25s;
        }

        .quick-action:hover {
            background: var(--lavender-light);

            border-color: var(--lavender);
        }

        .quick-icon {
            width: 37px;
            height: 37px;

            border-radius: 11px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: var(--mint-light);

            color: var(--mint-dark);

            font-size: 12px;
        }

        .quick-action:nth-child(even) .quick-icon {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .quick-action strong {
            display: block;

            font-size: 9px;

            margin-bottom: 3px;
        }

        .quick-action span {
            font-size: 7px;

            color: var(--muted);
        }

        /* =====================================
           TOP RECIPES
        ===================================== */

        .recipe-list {
            display: flex;
            flex-direction: column;
        }

        .recipe-row {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 13px 0;

            border-bottom: 1px solid #f0edf2;
        }

        .recipe-row:last-child {
            border-bottom: none;
        }

        .recipe-image {
            width: 40px;
            height: 40px;

            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    var(--mint-light),
                    var(--lavender-light)
                );

            display: flex;
            align-items: center;
            justify-content: center;

            color: var(--lavender-dark);

            font-size: 13px;
        }

        .recipe-info {
            flex: 1;
        }

        .recipe-info strong {
            display: block;

            font-size: 9px;

            margin-bottom: 4px;
        }

        .recipe-info span {
            font-size: 7px;

            color: var(--muted);
        }

        .recipe-count {
            font-size: 8px;

            color: var(--lavender-dark);

            font-weight: 600;
        }

        /* =====================================
           RECENT ACTIVITY
        ===================================== */

        .activity-list {
            display: flex;
            flex-direction: column;
        }

        .activity {
            display: flex;

            gap: 12px;

            padding: 12px 0;

            border-bottom: 1px solid #f0edf2;
        }

        .activity:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 34px;
            height: 34px;

            flex-shrink: 0;

            border-radius: 10px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 10px;
        }

        .activity:nth-child(even) .activity-icon {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .activity-text {
            flex: 1;
        }

        .activity-text p {
            font-size: 8px;

            line-height: 1.5;

            color: var(--text);
        }

        .activity-text strong {
            color: var(--dark);
        }

        .activity-time {
            font-size: 7px;

            color: var(--muted);

            margin-top: 4px;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .footer {
            text-align: center;

            padding: 25px 0 5px;

            color: var(--muted);

            font-size: 8px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media(max-width: 1100px) {

            .sidebar {
                width: 230px;
            }

            .main {
                margin-left: 230px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 800px) {

            .sidebar {
                width: 70px;

                padding: 20px 10px;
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
            .menu-title {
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

            .menu-link span {
                display: none;
            }

            .main {
                margin-left: 70px;
            }

            .topbar {
                padding: 0 20px;
            }

            .content {
                padding: 25px 20px;
            }

            .top-admin-info {
                display: none;
            }

            .welcome-card {
                padding: 23px;
            }

            .welcome-icon {
                display: none;
            }
        }

        @media(max-width: 550px) {

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .notification {
                width: 36px;
                height: 36px;
            }

            .top-avatar {
                width: 36px;
                height: 36px;
            }
        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>

<body>

    <!-- ==================================================
         SIDEBAR
    ================================================== -->

    <aside class="sidebar">

        <!-- Logo -->

        <div class="sidebar-logo">

            <img
                src="assets/images/logo.png"
                alt="SmartBite Logo"
            >

            <div class="logo-name">
                Smart<span>Bite</span>
            </div>

        </div>


        <!-- Admin -->

        <div class="admin-card">

            <div class="admin-avatar">
                AD
            </div>

            <div class="admin-info">

                <h4>
                    Administrator
                </h4>

                <p>
                    Super Admin
                </p>

            </div>

        </div>


        <!-- Menu -->

        <div class="menu-title">
            MAIN MENU
        </div>


        <nav class="menu">

            <!-- Dashboard -->

            <a
                href="admin-dashboard.php"
                class="menu-link active"
            >

                <i class="fa-solid fa-chart-pie"></i>

                <span>
                    Dashboard
                </span>

            </a>


            <!-- Recipe Management -->

            <a
                href="admin-recipes.php"
                class="menu-link"
            >

                <i class="fa-solid fa-utensils"></i>

                <span>
                    Recipes
                </span>

            </a>


            <!-- Add Recipe -->

            <a
                href="add-recipe.php"
                class="menu-link"
            >

                <i class="fa-solid fa-plus"></i>

                <span>
                    Add Recipe
                </span>

            </a>


            <!-- Edit Recipe -->

            <a
                href="edit-recipe.php"
                class="menu-link"
            >

                <i class="fa-solid fa-pen-to-square"></i>

                <span>
                    Edit Recipe
                </span>

            </a>


            <!-- Analytics -->

            <a
                href="admin-analytics.php"
                class="menu-link"
            >

                <i class="fa-solid fa-chart-line"></i>

                <span>
                    Analytics
                </span>

            </a>


            <!-- Logout -->

            <a
                href="admin-login.php"
                class="menu-link logout"
                id="logoutBtn"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>
                    Logout
                </span>

            </a>

        </nav>

    </aside>



    <!-- ==================================================
         MAIN
    ================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-heading">

                <h1>
                    Admin Dashboard
                </h1>

                <p>
                    Welcome back! Here's what's happening with SmartBite.
                </p>

            </div>


            <div class="top-actions">

                <div
                    class="notification"
                    id="notificationBtn"
                    title="Notifications"
                >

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


            <!-- WELCOME -->

            <div class="welcome-card">

                <div class="welcome-content">

                    <h2>
                        Good Morning, Admin! 👋
                    </h2>

                    <p>
                        Manage SmartBite recipes and keep your personalized
                        food recommendation platform fresh with delicious
                        Indian recipes.
                    </p>

                </div>


                <div class="welcome-icon">

                    <i class="fa-solid fa-bowl-food"></i>

                </div>

            </div>



            <!-- STATISTICS -->

            <div class="stats-grid">


                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-icon lavender">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <span class="stat-change">
                            +12%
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

                        <div class="stat-icon mint">

                            <i class="fa-solid fa-utensils"></i>

                        </div>

                        <span class="stat-change">
                            +8%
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

                        <div class="stat-icon lavender">

                            <i class="fa-solid fa-wand-magic-sparkles"></i>

                        </div>

                        <span class="stat-change">
                            +18%
                        </span>

                    </div>

                    <h3>
                        3,842
                    </h3>

                    <p>
                        Recommendations
                    </p>

                </div>


                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-icon mint">

                            <i class="fa-solid fa-star"></i>

                        </div>

                        <span class="stat-change">
                            +5%
                        </span>

                    </div>

                    <h3>
                        4.7
                    </h3>

                    <p>
                        Average Rating
                    </p>

                </div>


            </div>



            <!-- DASHBOARD GRID -->

            <div class="dashboard-grid">


                <!-- ACTIVITY -->

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Recommendation Activity
                        </h3>

                        <a
                            href="admin-analytics.php"
                            class="view-link"
                        >
                            View Analytics
                        </a>

                    </div>


                    <div class="chart-area">

                        <div class="chart-line line-one"></div>
                        <div class="chart-line line-two"></div>
                        <div class="chart-line line-three"></div>
                        <div class="chart-line line-four"></div>


                        <div class="bars">

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 38%;"></div>
                                <span class="bar-label">Aug</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 48%;"></div>
                                <span class="bar-label">Sep</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 44%;"></div>
                                <span class="bar-label">Oct</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 59%;"></div>
                                <span class="bar-label">Nov</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 55%;"></div>
                                <span class="bar-label">Dec</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 72%;"></div>
                                <span class="bar-label">Jan</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 68%;"></div>
                                <span class="bar-label">Feb</span>
                            </div>

                            <div class="bar-wrapper">
                                <div class="bar" style="height: 84%;"></div>
                                <span class="bar-label">Mar</span>
                            </div>

                        </div>

                    </div>

                </div>



                <!-- QUICK ACTIONS -->

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Quick Actions
                        </h3>

                    </div>


                    <div class="quick-actions">


                        <a
                            href="add-recipe.php"
                            class="quick-action"
                        >

                            <div class="quick-icon">

                                <i class="fa-solid fa-plus"></i>

                            </div>

                            <div>

                                <strong>
                                    Add Recipe
                                </strong>

                                <span>
                                    Create a new recipe
                                </span>

                            </div>

                        </a>


                        <a
                            href="admin-recipes.php"
                            class="quick-action"
                        >

                            <div class="quick-icon">

                                <i class="fa-solid fa-list"></i>

                            </div>

                            <div>

                                <strong>
                                    Manage Recipes
                                </strong>

                                <span>
                                    View all recipes
                                </span>

                            </div>

                        </a>


                        <a
                            href="edit-recipe.php"
                            class="quick-action"
                        >

                            <div class="quick-icon">

                                <i class="fa-solid fa-pen"></i>

                            </div>

                            <div>

                                <strong>
                                    Edit Recipe
                                </strong>

                                <span>
                                    Update recipe details
                                </span>

                            </div>

                        </a>


                        <a
                            href="admin-analytics.php"
                            class="quick-action"
                        >

                            <div class="quick-icon">

                                <i class="fa-solid fa-chart-simple"></i>

                            </div>

                            <div>

                                <strong>
                                    Analytics
                                </strong>

                                <span>
                                    View platform insights
                                </span>

                            </div>

                        </a>


                    </div>

                </div>



                <!-- MOST POPULAR RECIPES -->

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Most Recommended Recipes
                        </h3>

                        <a
                            href="admin-recipes.php"
                            class="view-link"
                        >
                            View Recipes
                        </a>

                    </div>


                    <div class="recipe-list">


                        <div class="recipe-row">

                            <div class="recipe-image">
                                <i class="fa-solid fa-bowl-food"></i>
                            </div>

                            <div class="recipe-info">

                                <strong>
                                    Vegetable Dosa
                                </strong>

                                <span>
                                    South Indian
                                </span>

                            </div>

                            <div class="recipe-count">
                                1,284
                            </div>

                        </div>


                        <div class="recipe-row">

                            <div class="recipe-image">
                                <i class="fa-solid fa-seedling"></i>
                            </div>

                            <div class="recipe-info">

                                <strong>
                                    Tomato Rice
                                </strong>

                                <span>
                                    South Indian
                                </span>

                            </div>

                            <div class="recipe-count">
                                1,106
                            </div>

                        </div>


                        <div class="recipe-row">

                            <div class="recipe-image">
                                <i class="fa-solid fa-egg"></i>
                            </div>

                            <div class="recipe-info">

                                <strong>
                                    Egg Fried Rice
                                </strong>

                                <span>
                                    Indian Fusion
                                </span>

                            </div>

                            <div class="recipe-count">
                                978
                            </div>

                        </div>


                        <div class="recipe-row">

                            <div class="recipe-image">
                                <i class="fa-solid fa-leaf"></i>
                            </div>

                            <div class="recipe-info">

                                <strong>
                                    Idli Sambar
                                </strong>

                                <span>
                                    South Indian
                                </span>

                            </div>

                            <div class="recipe-count">
                                864
                            </div>

                        </div>


                    </div>

                </div>



                <!-- RECENT ACTIVITY -->

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Recent Activity
                        </h3>

                    </div>


                    <div class="activity-list">


                        <div class="activity">

                            <div class="activity-icon">

                                <i class="fa-solid fa-plus"></i>

                            </div>

                            <div class="activity-text">

                                <p>
                                    New recipe <strong>Paneer Tikka</strong>
                                    was added.
                                </p>

                                <div class="activity-time">
                                    20 minutes ago
                                </div>

                            </div>

                        </div>


                        <div class="activity">

                            <div class="activity-icon">

                                <i class="fa-solid fa-star"></i>

                            </div>

                            <div class="activity-text">

                                <p>
                                    <strong>Tomato Rice</strong> received
                                    a new 5-star rating.
                                </p>

                                <div class="activity-time">
                                    1 hour ago
                                </div>

                            </div>

                        </div>


                        <div class="activity">

                            <div class="activity-icon">

                                <i class="fa-solid fa-pen"></i>

                            </div>

                            <div class="activity-text">

                                <p>
                                    <strong>Vegetable Dosa</strong>
                                    recipe was updated.
                                </p>

                                <div class="activity-time">
                                    2 hours ago
                                </div>

                            </div>

                        </div>


                        <div class="activity">

                            <div class="activity-icon">

                                <i class="fa-solid fa-chart-line"></i>

                            </div>

                            <div class="activity-text">

                                <p>
                                    Recommendation activity increased
                                    by <strong>18%</strong>.
                                </p>

                                <div class="activity-time">
                                    Today
                                </div>

                            </div>

                        </div>


                    </div>

                </div>


            </div>


            <div class="footer">
                © 2026 SmartBite · AI-Powered Personalized Food Recommendations
            </div>


        </section>

    </main>



    

<script src="assets/js/app.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>
</html>