<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recipe Management | SmartBite</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            --sidebar-dark: #403447;

            --dark: #342c38;
            --text: #655c69;
            --muted: #9b929f;

            --white: #ffffff;
            --background: #f7f9f8;
            --border: #e8e3eb;

            --danger: #c97986;
            --danger-light: #f9e9ed;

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
            min-height: 100vh;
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

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;

            width: 270px;
            height: 100vh;

            background: linear-gradient(
                180deg,
                var(--sidebar),
                var(--sidebar-dark)
            );

            color: white;

            padding: 28px 19px;

            z-index: 100;

            overflow-y: auto;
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

            background: linear-gradient(
                135deg,
                var(--mint),
                var(--lavender)
            );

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

        /* =========================
           MAIN
        ========================= */

        .main {
            margin-left: 270px;
            min-height: 100vh;
        }

        /* =========================
           TOPBAR
        ========================= */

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

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 30px 38px 40px;
        }

        /* =========================
           PAGE INTRO
        ========================= */

        .page-intro {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 25px;
        }

        .page-intro h2 {
            font-family: "Playfair Display", serif;
            font-size: 21px;
            margin-bottom: 6px;
        }

        .page-intro p {
            font-size: 9px;
            color: var(--muted);
        }

        .add-btn {
            display: flex;
            align-items: center;
            gap: 8px;

            padding: 12px 18px;

            border: none;
            border-radius: 12px;

            background: linear-gradient(
                135deg,
                var(--lavender-dark),
                #a38bc3
            );

            color: white;

            font-size: 9px;
            font-weight: 600;

            cursor: pointer;

            box-shadow: 0 7px 18px rgba(128,105,159,0.18);

            transition: 0.25s;
        }

        .add-btn:hover {
            transform: translateY(-2px);
        }

        /* =========================
           STATISTICS
        ========================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);

            gap: 16px;

            margin-bottom: 22px;
        }

        .stat {
            background: white;

            border: 1px solid var(--border);

            border-radius: 17px;

            padding: 18px;

            box-shadow: var(--shadow);

            display: flex;
            align-items: center;

            gap: 13px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 12px;
        }

        .stat:nth-child(odd) .stat-icon {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .stat:nth-child(even) .stat-icon {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .stat h3 {
            font-size: 20px;
            margin-bottom: 3px;
        }

        .stat p {
            font-size: 8px;
            color: var(--muted);
        }

        /* =========================
           RECIPE MANAGEMENT CARD
        ========================= */

        .management-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 21px;

            box-shadow: var(--shadow);

            overflow: hidden;
        }

        /* =========================
           TOOLBAR
        ========================= */

        .toolbar {
            padding: 20px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;

            border-bottom: 1px solid var(--border);
        }

        .search-box {
            position: relative;

            width: 310px;
        }

        .search-box i {
            position: absolute;

            left: 13px;
            top: 50%;

            transform: translateY(-50%);

            color: var(--muted);

            font-size: 10px;
        }

        .search-box input {
            width: 100%;

            height: 39px;

            padding: 0 13px 0 35px;

            border: 1px solid var(--border);

            border-radius: 11px;

            outline: none;

            font-size: 9px;

            color: var(--dark);

            background: #fcfbfd;

            transition: 0.2s;
        }

        .search-box input:focus {
            border-color: var(--lavender);
            box-shadow: 0 0 0 3px rgba(185,163,217,0.10);
        }

        .filters {
            display: flex;
            gap: 9px;
        }

        .filter-select {
            height: 39px;

            padding: 0 12px;

            border-radius: 11px;

            border: 1px solid var(--border);

            outline: none;

            background: #fcfbfd;

            color: var(--text);

            font-size: 8px;

            cursor: pointer;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;

            min-width: 850px;
        }

        thead {
            background: #fbfafc;
        }

        th {
            padding: 13px 20px;

            text-align: left;

            font-size: 7px;

            color: var(--muted);

            font-weight: 600;

            letter-spacing: 0.5px;

            text-transform: uppercase;
        }

        td {
            padding: 15px 20px;

            border-top: 1px solid #f0edf2;

            font-size: 8px;

            color: var(--text);

            vertical-align: middle;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #fcfbfd;
        }

        .recipe-cell {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .recipe-img {
            width: 43px;
            height: 43px;

            border-radius: 12px;

            object-fit: cover;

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

            flex-shrink: 0;
        }

        .recipe-name strong {
            display: block;

            color: var(--dark);

            font-size: 9px;

            margin-bottom: 4px;
        }

        .recipe-name span {
            font-size: 7px;
            color: var(--muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 7px;

            font-weight: 600;
        }

        .badge.veg {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .badge.nonveg {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .cuisine {
            color: var(--text);
        }

        .rating {
            color: var(--lavender-dark);

            font-weight: 600;
        }

        .rating i {
            font-size: 7px;
            margin-right: 3px;
        }

        .price {
            color: var(--mint-dark);
            font-weight: 600;
        }

        /* =========================
           ACTION BUTTONS
        ========================= */

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            width: 30px;
            height: 30px;

            border: 1px solid var(--border);

            border-radius: 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: white;

            cursor: pointer;

            font-size: 9px;

            transition: 0.2s;
        }

        .action-btn.edit {
            color: var(--lavender-dark);
        }

        .action-btn.edit:hover {
            background: var(--lavender-light);
            border-color: var(--lavender);
        }

        .action-btn.delete {
            color: var(--danger);
        }

        .action-btn.delete:hover {
            background: var(--danger-light);
            border-color: #e3b2bc;
        }

        /* =========================
           PAGINATION
        ========================= */

        .pagination {
            padding: 17px 20px;

            border-top: 1px solid var(--border);

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .pagination-info {
            font-size: 8px;
            color: var(--muted);
        }

        .page-buttons {
            display: flex;
            gap: 5px;
        }

        .page-btn {
            width: 29px;
            height: 29px;

            border: 1px solid var(--border);

            background: white;

            border-radius: 8px;

            font-size: 8px;

            color: var(--text);

            cursor: pointer;
        }

        .page-btn:hover {
            background: var(--lavender-light);
            border-color: var(--lavender);
        }

        .page-btn.active {
            background: var(--lavender-dark);
            border-color: var(--lavender-dark);
            color: white;
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty-state {
            display: none;

            text-align: center;

            padding: 55px 20px;

            color: var(--muted);
        }

        .empty-state i {
            font-size: 30px;

            color: var(--lavender);

            margin-bottom: 12px;
        }

        .empty-state h3 {
            color: var(--dark);

            font-size: 14px;

            margin-bottom: 5px;
        }

        .empty-state p {
            font-size: 8px;
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            text-align: center;

            padding: 25px 0 5px;

            color: var(--muted);

            font-size: 8px;
        }

        /* =========================
           TOAST
        ========================= */

        .toast {
            position: fixed;

            right: 25px;
            bottom: 25px;

            padding: 13px 18px;

            background: var(--sidebar);

            color: white;

            border-radius: 12px;

            font-size: 9px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.15);

            transform: translateY(100px);

            opacity: 0;

            transition: 0.3s;

            z-index: 999;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 1100px) {

            .sidebar {
                width: 230px;
            }

            .main {
                margin-left: 230px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-box {
                width: 100%;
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

            .page-intro {
                align-items: flex-start;
                gap: 15px;
            }
        }

        @media(max-width: 550px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .page-intro {
                flex-direction: column;
            }

            .add-btn {
                width: 100%;
                justify-content: center;
            }

            .filters {
                flex-wrap: wrap;
            }

            .filter-select {
                flex: 1;
            }

            .pagination {
                flex-direction: column;
                gap: 12px;
            }
        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>

<body>

    <!-- ==========================================
         SIDEBAR
    ========================================== -->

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

                <h4>
                    Administrator
                </h4>

                <p>
                    Super Admin
                </p>

            </div>

        </div>


        <div class="menu-title">
            MAIN MENU
        </div>


        <nav class="menu">

            <a
                href="admin-dashboard.php"
                class="menu-link"
            >
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>


            <a
                href="admin-recipes.php"
                class="menu-link active"
            >
                <i class="fa-solid fa-utensils"></i>
                <span>Recipes</span>
            </a>


            <a
                href="add-recipe.php"
                class="menu-link"
            >
                <i class="fa-solid fa-plus"></i>
                <span>Add Recipe</span>
            </a>


            <a
                href="edit-recipe.php"
                class="menu-link"
            >
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Recipe</span>
            </a>


            <a
                href="admin-analytics.php"
                class="menu-link"
            >
                <i class="fa-solid fa-chart-line"></i>
                <span>Analytics</span>
            </a>


            <a
                href="admin-login.php"
                class="menu-link logout"
                id="logoutBtn"
            >
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </nav>

    </aside>



    <!-- ==========================================
         MAIN
    ========================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-heading">

                <h1>
                    Recipe Management
                </h1>

                <p>
                    Add, edit and manage recipes available on SmartBite.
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


            <!-- PAGE INTRO -->

            <div class="page-intro">

                <div>

                    <h2>
                        SmartBite Recipes
                    </h2>

                    <p>
                        Manage the Indian recipes used by the recommendation system.
                    </p>

                </div>


                <a
                    href="add-recipe.php"
                    class="add-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add New Recipe

                </a>

            </div>



            <!-- STATISTICS -->

            <div class="stats">


                <div class="stat">

                    <div class="stat-icon">

                        <i class="fa-solid fa-utensils"></i>

                    </div>

                    <div>

                        <h3>
                            486
                        </h3>

                        <p>
                            Total Recipes
                        </p>

                    </div>

                </div>


                <div class="stat">

                    <div class="stat-icon">

                        <i class="fa-solid fa-leaf"></i>

                    </div>

                    <div>

                        <h3>
                            342
                        </h3>

                        <p>
                            Vegetarian
                        </p>

                    </div>

                </div>


                <div class="stat">

                    <div class="stat-icon">

                        <i class="fa-solid fa-drumstick-bite"></i>

                    </div>

                    <div>

                        <h3>
                            144
                        </h3>

                        <p>
                            Non-Vegetarian
                        </p>

                    </div>

                </div>


                <div class="stat">

                    <div class="stat-icon">

                        <i class="fa-solid fa-star"></i>

                    </div>

                    <div>

                        <h3>
                            4.7
                        </h3>

                        <p>
                            Average Rating
                        </p>

                    </div>

                </div>


            </div>



            <!-- MANAGEMENT CARD -->

            <div class="management-card">


                <!-- TOOLBAR -->

                <div class="toolbar">


                    <div class="search-box">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search recipes by name or cuisine..."
                        >

                    </div>


                    <div class="filters">

                        <select
                            class="filter-select"
                            id="dietFilter"
                        >

                            <option value="all">
                                All Diets
                            </option>

                            <option value="vegetarian">
                                Vegetarian
                            </option>

                            <option value="non-vegetarian">
                                Non-Vegetarian
                            </option>

                        </select>


                        <select
                            class="filter-select"
                            id="cuisineFilter"
                        >

                            <option value="all">
                                All Cuisines
                            </option>

                            <option value="south indian">
                                South Indian
                            </option>

                            <option value="north indian">
                                North Indian
                            </option>

                            <option value="andhra">
                                Andhra
                            </option>

                            <option value="hyderabadi">
                                Hyderabadi
                            </option>

                            <option value="kerala">
                                Kerala
                            </option>

                        </select>


                        <select
                            class="filter-select"
                            id="mealFilter"
                        >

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

                </div>



                <!-- TABLE -->

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Recipe
                                </th>

                                <th>
                                    Cuisine
                                </th>

                                <th>
                                    Meal
                                </th>

                                <th>
                                    Diet
                                </th>

                                <th>
                                    Calories
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Rating
                                </th>

                                <th>
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody id="recipeTable">


                            <!-- Recipe 1 -->

                            <tr
                                data-name="vegetable dosa"
                                data-cuisine="south indian"
                                data-diet="vegetarian"
                                data-meal="breakfast"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-bowl-food"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Vegetable Dosa
                                            </strong>

                                            <span>
                                                Rice, urad dal, vegetables
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    <span class="cuisine">
                                        South Indian
                                    </span>
                                </td>

                                <td>
                                    Breakfast
                                </td>

                                <td>

                                    <span class="badge veg">
                                        Vegetarian
                                    </span>

                                </td>

                                <td>
                                    280 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹50
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.8
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                            title="Edit Recipe"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            title="Delete Recipe"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>



                            <!-- Recipe 2 -->

                            <tr
                                data-name="tomato rice"
                                data-cuisine="south indian"
                                data-diet="vegetarian"
                                data-meal="lunch"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-seedling"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Tomato Rice
                                            </strong>

                                            <span>
                                                Rice, tomato, onion, spices
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    South Indian
                                </td>

                                <td>
                                    Lunch
                                </td>

                                <td>

                                    <span class="badge veg">
                                        Vegetarian
                                    </span>

                                </td>

                                <td>
                                    320 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹45
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.7
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>



                            <!-- Recipe 3 -->

                            <tr
                                data-name="paneer butter masala"
                                data-cuisine="north indian"
                                data-diet="vegetarian"
                                data-meal="dinner"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-bowl-food"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Paneer Butter Masala
                                            </strong>

                                            <span>
                                                Paneer, tomato, cream, spices
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    North Indian
                                </td>

                                <td>
                                    Dinner
                                </td>

                                <td>

                                    <span class="badge veg">
                                        Vegetarian
                                    </span>

                                </td>

                                <td>
                                    390 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹120
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.6
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>



                            <!-- Recipe 4 -->

                            <tr
                                data-name="egg fried rice"
                                data-cuisine="south indian"
                                data-diet="non-vegetarian"
                                data-meal="dinner"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-egg"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Egg Fried Rice
                                            </strong>

                                            <span>
                                                Rice, egg, onion, vegetables
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    South Indian
                                </td>

                                <td>
                                    Dinner
                                </td>

                                <td>

                                    <span class="badge nonveg">
                                        Non-Vegetarian
                                    </span>

                                </td>

                                <td>
                                    410 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹80
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.6
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>



                            <!-- Recipe 5 -->

                            <tr
                                data-name="idli sambar"
                                data-cuisine="south indian"
                                data-diet="vegetarian"
                                data-meal="breakfast"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-leaf"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Idli Sambar
                                            </strong>

                                            <span>
                                                Rice, urad dal, vegetables
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    South Indian
                                </td>

                                <td>
                                    Breakfast
                                </td>

                                <td>

                                    <span class="badge veg">
                                        Vegetarian
                                    </span>

                                </td>

                                <td>
                                    250 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹40
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.7
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>



                            <!-- Recipe 6 -->

                            <tr
                                data-name="chicken biryani"
                                data-cuisine="hyderabadi"
                                data-diet="non-vegetarian"
                                data-meal="lunch"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-drumstick-bite"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Chicken Biryani
                                            </strong>

                                            <span>
                                                Rice, chicken, onion, spices
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Hyderabadi
                                </td>

                                <td>
                                    Lunch
                                </td>

                                <td>

                                    <span class="badge nonveg">
                                        Non-Vegetarian
                                    </span>

                                </td>

                                <td>
                                    520 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹160
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.9
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>



                            <!-- Recipe 7 -->

                            <tr
                                data-name="pesarattu"
                                data-cuisine="south indian"
                                data-diet="vegetarian"
                                data-meal="breakfast"
                            >

                                <td>

                                    <div class="recipe-cell">

                                        <div class="recipe-img">
                                            <i class="fa-solid fa-leaf"></i>
                                        </div>

                                        <div class="recipe-name">

                                            <strong>
                                                Pesarattu
                                            </strong>

                                            <span>
                                                Green gram, ginger, onion
                                            </span>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    South Indian
                                </td>

                                <td>
                                    Breakfast
                                </td>

                                <td>

                                    <span class="badge veg">
                                        Vegetarian
                                    </span>

                                </td>

                                <td>
                                    230 kcal
                                </td>

                                <td>

                                    <span class="price">
                                        ₹45
                                    </span>

                                </td>

                                <td>

                                    <span class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        4.5
                                    </span>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit-recipe.php"
                                            class="action-btn edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <button
                                            class="action-btn delete"
                                            onclick="deleteRecipe(this)"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>


                        </tbody>

                    </table>


                    <!-- EMPTY STATE -->

                    <div
                        class="empty-state"
                        id="emptyState"
                    >

                        <i class="fa-solid fa-bowl-food"></i>

                        <h3>
                            No recipes found
                        </h3>

                        <p>
                            Try changing your search or filter.
                        </p>

                    </div>

                </div>



                <!-- PAGINATION -->

                <div class="pagination">

                    <div class="pagination-info">
                        Showing 1–7 of 486 recipes
                    </div>

                    <div class="page-buttons">

                        <button class="page-btn">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>

                        <button class="page-btn active">
                            1
                        </button>

                        <button class="page-btn">
                            2
                        </button>

                        <button class="page-btn">
                            3
                        </button>

                        <button class="page-btn">
                            ...
                        </button>

                        <button class="page-btn">
                            69
                        </button>

                        <button class="page-btn">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>

                    </div>

                </div>


            </div>



            <div class="footer">
                © 2026 SmartBite · AI-Powered Personalized Food Recommendations
            </div>


        </section>

    </main>



    <!-- TOAST -->

    <div
        class="toast"
        id="toast"
    >
        Recipe deleted successfully.
    </div>



    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>
</html>