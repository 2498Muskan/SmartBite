<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Recipe | SmartBite</title>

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

        button,
        input,
        select,
        textarea {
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

            padding: 28px 19px;

            background: linear-gradient(
                180deg,
                var(--sidebar),
                var(--sidebar-dark)
            );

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
            padding: 30px 38px 45px;
            max-width: 1200px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;

            font-size: 8px;
            color: var(--muted);

            margin-bottom: 24px;
        }

        .breadcrumb a {
            color: var(--lavender-dark);
        }

        .breadcrumb i {
            font-size: 6px;
        }

        /* =========================
           FORM CARD
        ========================= */

        .form-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 22px;

            box-shadow: var(--shadow);

            overflow: hidden;
        }

        .form-header {
            padding: 24px 27px;

            border-bottom: 1px solid var(--border);

            background: linear-gradient(
                135deg,
                #fcfaff,
                #f8fcfa
            );
        }

        .form-header h2 {
            font-family: "Playfair Display", serif;
            font-size: 21px;

            margin-bottom: 5px;
        }

        .form-header p {
            font-size: 9px;
            color: var(--muted);
        }

        .form-body {
            padding: 28px;
        }

        /* =========================
           FORM SECTIONS
        ========================= */

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;

            margin-bottom: 18px;
        }

        .section-number {
            width: 27px;
            height: 27px;

            border-radius: 9px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 9px;
            font-weight: 700;
        }

        .section-title h3 {
            font-size: 12px;
        }

        .section-title p {
            font-size: 7px;
            color: var(--muted);
            margin-top: 2px;
        }

        .form-section {
            padding-bottom: 27px;
            margin-bottom: 27px;

            border-bottom: 1px solid var(--border);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);

            gap: 17px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 8px;
            font-weight: 600;
            color: var(--dark);
        }

        label span {
            color: var(--danger);
        }

        input,
        select,
        textarea {
            width: 100%;

            border: 1px solid var(--border);

            background: #fcfbfd;

            color: var(--dark);

            outline: none;

            border-radius: 11px;

            font-size: 9px;

            transition: 0.2s;
        }

        input,
        select {
            height: 42px;
            padding: 0 13px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;

            padding: 12px 13px;

            line-height: 1.6;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--lavender);

            box-shadow:
                0 0 0 3px rgba(185,163,217,0.10);

            background: white;
        }

        input::placeholder,
        textarea::placeholder {
            color: #b5aeb8;
        }

        /* =========================
           INGREDIENTS
        ========================= */

        .ingredient-input {
            display: flex;
            gap: 9px;
        }

        .ingredient-input input {
            flex: 1;
        }

        .add-ingredient {
            width: 42px;
            height: 42px;

            border: none;

            border-radius: 11px;

            background: var(--mint);

            color: #3e7066;

            cursor: pointer;

            transition: 0.2s;
        }

        .add-ingredient:hover {
            background: var(--mint-dark);
            color: white;
        }

        .ingredient-list {
            display: flex;
            flex-wrap: wrap;

            gap: 7px;

            margin-top: 11px;
        }

        .ingredient-tag {
            display: flex;
            align-items: center;
            gap: 7px;

            padding: 7px 10px;

            border-radius: 20px;

            background: var(--mint-light);

            color: var(--mint-dark);

            font-size: 8px;
            font-weight: 600;
        }

        .ingredient-tag button {
            border: none;
            background: none;

            color: var(--mint-dark);

            cursor: pointer;

            font-size: 8px;
        }

        /* =========================
           IMAGE UPLOAD
        ========================= */

        .upload-box {
            border: 1.5px dashed var(--lavender);

            border-radius: 15px;

            min-height: 145px;

            background: #fcfaff;

            display: flex;
            flex-direction: column;

            align-items: center;
            justify-content: center;

            text-align: center;

            cursor: pointer;

            transition: 0.2s;
        }

        .upload-box:hover {
            background: var(--lavender-light);
        }

        .upload-icon {
            width: 43px;
            height: 43px;

            border-radius: 13px;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 9px;
        }

        .upload-box strong {
            font-size: 9px;
            margin-bottom: 4px;
        }

        .upload-box span {
            font-size: 7px;
            color: var(--muted);
        }

        #recipeImage {
            display: none;
        }

        .image-preview {
            display: none;

            width: 100%;
            height: 145px;

            object-fit: cover;

            border-radius: 15px;
        }

        /* =========================
           BUTTONS
        ========================= */

        .form-actions {
            display: flex;
            justify-content: flex-end;

            gap: 10px;

            padding-top: 23px;

            border-top: 1px solid var(--border);
        }

        .cancel-btn,
        .save-btn {
            height: 41px;

            padding: 0 19px;

            border-radius: 11px;

            font-size: 9px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.2s;
        }

        .cancel-btn {
            border: 1px solid var(--border);

            background: white;

            color: var(--text);
        }

        .cancel-btn:hover {
            background: #f8f5fa;
        }

        .save-btn {
            border: none;

            background: linear-gradient(
                135deg,
                var(--lavender-dark),
                #a38bc3
            );

            color: white;

            box-shadow:
                0 7px 18px rgba(128,105,159,0.18);
        }

        .save-btn:hover {
            transform: translateY(-1px);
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

        @media(max-width: 900px) {

            .sidebar {
                width: 230px;
            }

            .main {
                margin-left: 230px;
            }

            .content {
                padding: 25px;
            }

        }

        @media(max-width: 700px) {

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

            .topbar {
                padding: 0 20px;
            }

            .top-admin-info {
                display: none;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

        }

        @media(max-width: 500px) {

            .content {
                padding: 20px 15px;
            }

            .form-body {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .cancel-btn,
            .save-btn {
                width: 100%;
            }

        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>

<body>


    <!-- =========================
         SIDEBAR
    ========================= -->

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

            <a
                href="admin-dashboard.php"
                class="menu-link"
            >
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>


            <a
                href="admin-recipes.php"
                class="menu-link"
            >
                <i class="fa-solid fa-utensils"></i>
                <span>Recipes</span>
            </a>


            <a
                href="add-recipe.php"
                class="menu-link active"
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



    <!-- =========================
         MAIN
    ========================= -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-heading">

                <h1>
                    Add Recipe
                </h1>

                <p>
                    Add a new recipe to the SmartBite recommendation dataset.
                </p>

            </div>


            <div class="top-actions">

                <div
                    class="notification"
                    id="notificationBtn"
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



        <!-- =========================
             CONTENT
        ========================= -->

        <section class="content">


            <div class="breadcrumb">

                <a href="admin-dashboard.php">
                    Dashboard
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <a href="admin-recipes.php">
                    Recipes
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <span>
                    Add Recipe
                </span>

            </div>



            <div class="form-card">


                <!-- FORM HEADER -->

                <div class="form-header">

                    <h2>
                        Create New Recipe
                    </h2>

                    <p>
                        Enter the recipe information carefully. These details will be used by SmartBite's recommendation engine.
                    </p>

                </div>



                <!-- FORM -->

                <form
                    id="recipeForm"
                    class="form-body"
                >


                    <!-- =========================
                         BASIC INFORMATION
                    ========================= -->

                    <div class="form-section">

                        <div class="section-title">

                            <div class="section-number">
                                01
                            </div>

                            <div>

                                <h3>
                                    Basic Information
                                </h3>

                                <p>
                                    General information about the recipe
                                </p>

                            </div>

                        </div>


                        <div class="form-grid">


                            <div class="form-group">

                                <label>
                                    Recipe Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="recipeName"
                                    placeholder="e.g. Vegetable Dosa"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Cuisine <span>*</span>
                                </label>

                                <select
                                    id="cuisine"
                                    required
                                >

                                    <option value="">
                                        Select cuisine
                                    </option>

                                    <option>
                                        South Indian
                                    </option>

                                    <option>
                                        North Indian
                                    </option>

                                    <option>
                                        Andhra
                                    </option>

                                    <option>
                                        Hyderabadi
                                    </option>

                                    <option>
                                        Kerala
                                    </option>

                                    <option>
                                        Tamil
                                    </option>

                                    <option>
                                        Bengali
                                    </option>

                                    <option>
                                        Maharashtrian
                                    </option>

                                    <option>
                                        Gujarati
                                    </option>

                                    <option>
                                        Punjabi
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label>
                                    Meal Type <span>*</span>
                                </label>

                                <select
                                    id="mealType"
                                    required
                                >

                                    <option value="">
                                        Select meal type
                                    </option>

                                    <option>
                                        Breakfast
                                    </option>

                                    <option>
                                        Lunch
                                    </option>

                                    <option>
                                        Dinner
                                    </option>

                                    <option>
                                        Snack
                                    </option>

                                    <option>
                                        Dessert
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label>
                                    Diet <span>*</span>
                                </label>

                                <select
                                    id="diet"
                                    required
                                >

                                    <option value="">
                                        Select diet
                                    </option>

                                    <option>
                                        Vegetarian
                                    </option>

                                    <option>
                                        Non-Vegetarian
                                    </option>

                                    <option>
                                        Vegan
                                    </option>

                                </select>

                            </div>


                        </div>

                    </div>



                    <!-- =========================
                         INGREDIENTS
                    ========================= -->

                    <div class="form-section">

                        <div class="section-title">

                            <div class="section-number">
                                02
                            </div>

                            <div>

                                <h3>
                                    Ingredients
                                </h3>

                                <p>
                                    Add all ingredients used in this recipe
                                </p>

                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Ingredients <span>*</span>
                            </label>


                            <div class="ingredient-input">

                                <input
                                    type="text"
                                    id="ingredientInput"
                                    placeholder="Enter ingredient and click +"
                                >

                                <button
                                    type="button"
                                    class="add-ingredient"
                                    id="addIngredient"
                                >
                                    <i class="fa-solid fa-plus"></i>
                                </button>

                            </div>


                            <div
                                class="ingredient-list"
                                id="ingredientList"
                            >

                                <span class="ingredient-tag">

                                    Rice

                                    <button
                                        type="button"
                                        onclick="removeIngredient(this)"
                                    >
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>

                                </span>

                                <span class="ingredient-tag">

                                    Urad Dal

                                    <button
                                        type="button"
                                        onclick="removeIngredient(this)"
                                    >
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>

                                </span>

                            </div>

                        </div>

                    </div>



                    <!-- =========================
                         NUTRITION & COST
                    ========================= -->

                    <div class="form-section">

                        <div class="section-title">

                            <div class="section-number">
                                03
                            </div>

                            <div>

                                <h3>
                                    Nutrition & Cost
                                </h3>

                                <p>
                                    Add nutritional and estimated cost information
                                </p>

                            </div>

                        </div>


                        <div class="form-grid">


                            <div class="form-group">

                                <label>
                                    Calories <span>*</span>
                                </label>

                                <input
                                    type="number"
                                    id="calories"
                                    placeholder="e.g. 280"
                                    min="0"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Estimated Cost (₹) <span>*</span>
                                </label>

                                <input
                                    type="number"
                                    id="price"
                                    placeholder="e.g. 50"
                                    min="0"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Cooking Time (minutes) <span>*</span>
                                </label>

                                <input
                                    type="number"
                                    id="cookingTime"
                                    placeholder="e.g. 20"
                                    min="1"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Spice Level <span>*</span>
                                </label>

                                <select
                                    id="spiceLevel"
                                    required
                                >

                                    <option value="">
                                        Select spice level
                                    </option>

                                    <option>
                                        Mild
                                    </option>

                                    <option>
                                        Medium
                                    </option>

                                    <option>
                                        Spicy
                                    </option>

                                    <option>
                                        Very Spicy
                                    </option>

                                </select>

                            </div>


                        </div>

                    </div>



                    <!-- =========================
                         RECIPE IMAGE
                    ========================= -->

                    <div class="form-section">

                        <div class="section-title">

                            <div class="section-number">
                                04
                            </div>

                            <div>

                                <h3>
                                    Recipe Image
                                </h3>

                                <p>
                                    Upload an attractive image of the Indian dish
                                </p>

                            </div>

                        </div>


                        <div
                            class="upload-box"
                            id="uploadBox"
                        >

                            <input
                                type="file"
                                id="recipeImage"
                                accept="image/*"
                            >

                            <div class="upload-icon">

                                <i class="fa-solid fa-cloud-arrow-up"></i>

                            </div>

                            <strong>
                                Click to upload recipe image
                            </strong>

                            <span>
                                PNG, JPG or WEBP · Maximum 5MB
                            </span>

                        </div>


                        <img
                            id="imagePreview"
                            class="image-preview"
                            alt="Recipe Preview"
                        >

                    </div>



                    <!-- =========================
                         INSTRUCTIONS
                    ========================= -->

                    <div class="form-section">

                        <div class="section-title">

                            <div class="section-number">
                                05
                            </div>

                            <div>

                                <h3>
                                    Preparation
                                </h3>

                                <p>
                                    Explain how to prepare the recipe
                                </p>

                            </div>

                        </div>


                        <div class="form-grid">


                            <div class="form-group full">

                                <label>
                                    Preparation Instructions <span>*</span>
                                </label>

                                <textarea
                                    id="instructions"
                                    placeholder="Write the preparation steps clearly...

Example:
1. Prepare the dosa batter.
2. Heat a tawa over medium flame.
3. Pour the batter and spread evenly.
4. Add vegetables and cook until golden.
5. Serve hot with chutney."
                                    required
                                ></textarea>

                            </div>


                        </div>

                    </div>



                    <!-- =========================
                         ACTIONS
                    ========================= -->

                    <div class="form-actions">

                        <a
                            href="admin-recipes.php"
                            class="cancel-btn"
                            style="display:flex;align-items:center;justify-content:center;"
                        >
                            Cancel
                        </a>


                        <button
                            type="submit"
                            class="save-btn"
                        >

                            <i class="fa-solid fa-check"></i>

                            Save Recipe

                        </button>

                    </div>


                </form>

            </div>


        </section>

    </main>



    <!-- TOAST -->

    <div
        class="toast"
        id="toast"
    >
        Recipe saved successfully.
    </div>



    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>
</html>