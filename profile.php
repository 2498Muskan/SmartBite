<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | SmartBite</title>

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
           SMARTBITE - PROFILE PAGE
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
           PROFILE SIDEBAR CARD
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
           PROFILE HERO
           ===================================================== */

        .profile-hero {
            background:
                linear-gradient(
                    135deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            border-radius: 22px;

            padding: 25px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 20px;

            border: 1px solid
                rgba(255,255,255,0.8);

            box-shadow:
                0 10px 30px
                rgba(92,72,111,0.06);
        }

        .hero-user {
            display: flex;

            align-items: center;

            gap: 17px;
        }

        .profile-avatar {
            width: 82px;
            height: 82px;

            border-radius: 25px;

            background: var(--lavender-dark);

            color: white;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 29px;

            font-weight: 700;

            box-shadow:
                0 8px 20px
                rgba(128,105,159,0.20);
        }

        .hero-user h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 24px;

            margin-bottom: 5px;
        }

        .hero-user p {
            color: #817582;

            font-size: 9px;
        }

        .member-badge {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            background: white;

            color: var(--lavender-dark);

            padding: 7px 10px;

            border-radius: 9px;

            font-size: 8px;

            font-weight: 700;

            margin-top: 9px;
        }

        .edit-profile-btn {
            border: none;

            background: var(--lavender-dark);

            color: white;

            padding: 11px 16px;

            border-radius: 11px;

            font-size: 9px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s ease;
        }

        .edit-profile-btn:hover {
            background: #6e5889;

            transform: translateY(-1px);
        }


        /* =====================================================
           CONTENT GRID
           ===================================================== */

        .content-grid {
            display: grid;

            grid-template-columns:
                1.1fr 0.9fr;

            gap: 20px;
        }


        /* =====================================================
           GENERAL CARD
           ===================================================== */

        .card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 20px;

            padding: 20px;

            box-shadow: var(--shadow);
        }

        .card-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 17px;
        }

        .card-header h2 {
            font-family: "Playfair Display", serif;

            font-size: 18px;

            color: var(--purple-text);
        }

        .card-header i {
            width: 34px;
            height: 34px;

            border-radius: 10px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: var(--lavender-light);

            color: var(--lavender-dark);

            font-size: 12px;
        }


        /* =====================================================
           FORM
           ===================================================== */

        .form-grid {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 14px;
        }

        .form-group {
            display: flex;

            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #766b7b;

            font-size: 8px;

            font-weight: 700;

            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;

            border: 1px solid var(--border);

            background: #fbfafc;

            border-radius: 10px;

            padding: 10px 11px;

            outline: none;

            color: var(--purple-text);

            font-size: 9px;

            transition: 0.2s ease;
        }

        .form-group input:focus {
            border-color: var(--lavender);

            background: white;

            box-shadow:
                0 0 0 3px
                rgba(185,163,217,0.10);
        }

        .save-btn {
            margin-top: 15px;

            border: none;

            background: var(--mint-dark);

            color: white;

            padding: 10px 16px;

            border-radius: 10px;

            font-size: 9px;

            font-weight: 700;

            cursor: pointer;
        }

        .save-btn:hover {
            background: #528e80;
        }


        /* =====================================================
           PREFERENCE SUMMARY
           ===================================================== */

        .preference-list {
            display: flex;

            flex-direction: column;

            gap: 10px;
        }

        .preference-item {
            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 11px 12px;

            background: #faf9fb;

            border-radius: 11px;

            border: 1px solid #f0edf2;
        }

        .preference-left {
            display: flex;

            align-items: center;

            gap: 9px;
        }

        .preference-icon {
            width: 31px;
            height: 31px;

            border-radius: 9px;

            background: var(--mint-light);

            color: var(--mint-dark);

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 10px;
        }

        .preference-left span {
            color: #817681;

            font-size: 8px;
        }

        .preference-item strong {
            color: var(--purple-text);

            font-size: 9px;
        }


        /* =====================================================
           STATISTICS
           ===================================================== */

        .stats-card {
            margin-top: 20px;
        }

        .stats-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 10px;
        }

        .stat {
            background:
                linear-gradient(
                    135deg,
                    #faf8fc,
                    #f5faf8
                );

            border-radius: 13px;

            padding: 13px;

            text-align: center;

            border: 1px solid #eeeaf1;
        }

        .stat i {
            color: var(--lavender-dark);

            font-size: 12px;

            margin-bottom: 6px;
        }

        .stat strong {
            display: block;

            color: var(--purple-text);

            font-size: 17px;
        }

        .stat span {
            color: #938895;

            font-size: 7px;
        }


        /* =====================================================
           PASSWORD CARD
           ===================================================== */

        .password-card {
            margin-top: 20px;
        }

        .password-info {
            background: var(--mint-light);

            border-radius: 12px;

            padding: 11px;

            display: flex;

            gap: 9px;

            margin-bottom: 14px;
        }

        .password-info i {
            color: var(--mint-dark);

            font-size: 12px;

            margin-top: 2px;
        }

        .password-info p {
            color: #71817c;

            font-size: 8px;

            line-height: 1.5;
        }

        .password-btn {
            border: 1px solid #dceae6;

            background: white;

            color: var(--mint-dark);

            padding: 9px 13px;

            border-radius: 9px;

            font-size: 8px;

            font-weight: 700;

            cursor: pointer;
        }

        .password-btn:hover {
            background: var(--mint-light);
        }


        /* =====================================================
           EDIT MODAL
           ===================================================== */

        .modal {
            position: fixed;

            inset: 0;

            background:
                rgba(53,43,61,0.35);

            display: none;

            align-items: center;
            justify-content: center;

            z-index: 500;

            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            width: 100%;

            max-width: 430px;

            background: white;

            border-radius: 20px;

            padding: 23px;

            box-shadow:
                0 25px 70px
                rgba(50,40,60,0.20);
        }

        .modal-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 18px;
        }

        .modal-header h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 20px;
        }

        .close-modal {
            width: 32px;
            height: 32px;

            border: none;

            border-radius: 9px;

            background: #f7f4f8;

            color: #817681;

            cursor: pointer;
        }

        .modal-actions {
            display: flex;

            justify-content: flex-end;

            gap: 8px;

            margin-top: 18px;
        }

        .cancel-btn {
            border: 1px solid var(--border);

            background: white;

            color: #817681;

            padding: 9px 13px;

            border-radius: 9px;

            font-size: 8px;

            font-weight: 700;

            cursor: pointer;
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

        @media (max-width: 1050px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;

                padding: 25px;
            }

            .content-grid {
                grid-template-columns: 1fr;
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

            .profile-hero {
                align-items: flex-start;

                flex-direction: column;

                gap: 18px;
            }

            .hero-user {
                width: 100%;
            }

            .edit-profile-btn {
                width: 100%;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .stats-grid {
                grid-template-columns: 1fr;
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


            <a href="favorites.php" class="nav-item">

                <i class="fa-solid fa-heart"></i>

                My Favorites

            </a>


            <a href="history.php" class="nav-item">

                <i class="fa-solid fa-clock-rotate-left"></i>

                Recommendation History

            </a>


            <a
                href="profile.php"
                class="nav-item active"
            >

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

                    <i class="fa-solid fa-user"></i>

                </div>


                <div>

                    <h1>
                        My Profile
                    </h1>

                    <p>
                        Manage your account and food preferences.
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
             PROFILE HERO
             ===================================================== -->

        <section class="profile-hero">


            <div class="hero-user">


                <div class="profile-avatar">
                    M
                </div>


                <div>

                    <h2>
                        Muskan
                    </h2>

                    <p>
                        muskan@example.com
                    </p>

                    <span class="member-badge">

                        <i class="fa-solid fa-leaf"></i>

                        SmartBite Member

                    </span>

                </div>


            </div>


            <button
                class="edit-profile-btn"
                id="editProfileBtn"
            >

                <i class="fa-solid fa-pen"></i>

                Edit Profile

            </button>


        </section>



        <!-- =====================================================
             CONTENT
             ===================================================== -->

        <div class="content-grid">


            <!-- =================================================
                 PERSONAL INFORMATION
                 ================================================= -->

            <section class="card">


                <div class="card-header">

                    <h2>
                        Personal Information
                    </h2>

                    <i class="fa-solid fa-user"></i>

                </div>


                <form id="profileForm">


                    <div class="form-grid">


                        <div class="form-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="fullName"
                                value="Muskan"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                value="muskan@example.com"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                value="+91 98765 43210"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Location
                            </label>

                            <input
                                type="text"
                                id="location"
                                value="India"
                                readonly
                            >

                        </div>


                        <div class="form-group full">

                            <label>
                                About You
                            </label>

                            <input
                                type="text"
                                id="about"
                                value="I love discovering simple and delicious Indian recipes."
                                readonly
                            >

                        </div>


                    </div>


                    <button
                        type="submit"
                        class="save-btn"
                        id="saveBtn"
                        style="display:none;"
                    >

                        <i class="fa-solid fa-check"></i>

                        Save Changes

                    </button>


                </form>


            </section>



            <!-- =================================================
                 FOOD PREFERENCES
                 ================================================= -->

            <section class="card">


                <div class="card-header">

                    <h2>
                        Food Preferences
                    </h2>

                    <i class="fa-solid fa-utensils"></i>

                </div>


                <div class="preference-list">


                    <div class="preference-item">

                        <div class="preference-left">

                            <div class="preference-icon">

                                <i class="fa-solid fa-leaf"></i>

                            </div>

                            <span>
                                Food Type
                            </span>

                        </div>

                        <strong>
                            Vegetarian
                        </strong>

                    </div>


                    <div class="preference-item">

                        <div class="preference-left">

                            <div class="preference-icon">

                                <i class="fa-solid fa-earth-asia"></i>

                            </div>

                            <span>
                                Favorite Cuisine
                            </span>

                        </div>

                        <strong>
                            South Indian
                        </strong>

                    </div>


                    <div class="preference-item">

                        <div class="preference-left">

                            <div class="preference-icon">

                                <i class="fa-solid fa-indian-rupee-sign"></i>

                            </div>

                            <span>
                                Meal Budget
                            </span>

                        </div>

                        <strong>
                            Under ₹100
                        </strong>

                    </div>


                    <div class="preference-item">

                        <div class="preference-left">

                            <div class="preference-icon">

                                <i class="fa-solid fa-fire"></i>

                            </div>

                            <span>
                                Calorie Preference
                            </span>

                        </div>

                        <strong>
                            Below 400 kcal
                        </strong>

                    </div>


                    <div class="preference-item">

                        <div class="preference-left">

                            <div class="preference-icon">

                                <i class="fa-solid fa-pepper-hot"></i>

                            </div>

                            <span>
                                Spice Level
                            </span>

                        </div>

                        <strong>
                            Medium
                        </strong>

                    </div>


                </div>


            </section>


        </div>



        <!-- =====================================================
             STATISTICS
             ===================================================== -->

        <section class="card stats-card">


            <div class="card-header">

                <h2>
                    Your SmartBite Activity
                </h2>

                <i class="fa-solid fa-chart-simple"></i>

            </div>


            <div class="stats-grid">


                <div class="stat">

                    <i class="fa-solid fa-wand-magic-sparkles"></i>

                    <strong>
                        24
                    </strong>

                    <span>
                        Recommendations
                    </span>

                </div>


                <div class="stat">

                    <i class="fa-solid fa-heart"></i>

                    <strong>
                        8
                    </strong>

                    <span>
                        Favorite Recipes
                    </span>

                </div>


                <div class="stat">

                    <i class="fa-solid fa-star"></i>

                    <strong>
                        12
                    </strong>

                    <span>
                        Ratings Given
                    </span>

                </div>


            </div>


        </section>



        <!-- =====================================================
             PASSWORD
             ===================================================== -->

        <section class="card password-card">


            <div class="card-header">

                <h2>
                    Account Security
                </h2>

                <i class="fa-solid fa-lock"></i>

            </div>


            <div class="password-info">

                <i class="fa-solid fa-shield-halved"></i>

                <p>
                    Keep your SmartBite account secure by using
                    a strong password and changing it regularly.
                </p>

            </div>


            <button
                class="password-btn"
                id="changePasswordBtn"
            >

                <i class="fa-solid fa-key"></i>

                Change Password

            </button>


        </section>


    </main>



    <!-- =====================================================
         EDIT PROFILE MODAL
         ===================================================== -->

    <div
        class="modal"
        id="profileModal"
    >

        <div class="modal-box">


            <div class="modal-header">

                <h2>
                    Edit Profile
                </h2>

                <button
                    class="close-modal"
                    id="closeModal"
                >

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="editName"
                        value="Muskan"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        id="editEmail"
                        value="muskan@example.com"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Phone
                    </label>

                    <input
                        type="tel"
                        id="editPhone"
                        value="+91 98765 43210"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Location
                    </label>

                    <input
                        type="text"
                        id="editLocation"
                        value="India"
                    >

                </div>


            </div>


            <div class="modal-actions">

                <button
                    class="cancel-btn"
                    id="cancelModal"
                >
                    Cancel
                </button>


                <button
                    class="save-btn"
                    id="modalSaveBtn"
                    style="margin-top:0;"
                >

                    Save Profile

                </button>

            </div>


        </div>

    </div>



    <!-- =====================================================
         TOAST
         ===================================================== -->

    <div
        class="toast"
        id="toast"
    >
        Profile updated successfully!
    </div>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>