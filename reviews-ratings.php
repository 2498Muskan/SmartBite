<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reviews & Ratings | SmartBite</title>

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
           SMARTBITE - REVIEWS & RATINGS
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

            --star: #e4ad55;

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
        textarea,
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
           OVERVIEW
           ===================================================== */

        .overview {
            display: grid;

            grid-template-columns:
                1.1fr 1fr;

            gap: 18px;

            margin-bottom: 22px;
        }

        .rating-summary {
            background:
                linear-gradient(
                    135deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            border-radius: 21px;

            padding: 25px;

            border: 1px solid
                rgba(255,255,255,0.8);

            box-shadow: var(--shadow);
        }

        .rating-summary h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 21px;

            margin-bottom: 14px;
        }

        .rating-number {
            display: flex;

            align-items: center;

            gap: 15px;
        }

        .big-rating {
            font-family: "Playfair Display", serif;

            font-size: 48px;

            font-weight: 700;

            color: var(--purple-text);
        }

        .rating-stars {
            color: var(--star);

            font-size: 15px;

            letter-spacing: 2px;

            margin-bottom: 4px;
        }

        .rating-text {
            color: #887c8d;

            font-size: 9px;
        }


        /* =====================================================
           RATING BARS
           ===================================================== */

        .rating-breakdown {
            background: white;

            border: 1px solid var(--border);

            border-radius: 21px;

            padding: 22px;

            box-shadow: var(--shadow);
        }

        .rating-breakdown h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 18px;

            margin-bottom: 14px;
        }

        .rating-row {
            display: flex;

            align-items: center;

            gap: 9px;

            margin-bottom: 7px;
        }

        .rating-label {
            width: 24px;

            font-size: 8px;

            color: #756b7b;

            font-weight: 600;
        }

        .bar {
            flex: 1;

            height: 7px;

            background: #f0edf2;

            border-radius: 20px;

            overflow: hidden;
        }

        .bar-fill {
            height: 100%;

            background:
                linear-gradient(
                    90deg,
                    var(--lavender),
                    var(--mint-dark)
                );

            border-radius: 20px;
        }

        .rating-count {
            width: 22px;

            text-align: right;

            font-size: 8px;

            color: #958a99;
        }


        /* =====================================================
           WRITE REVIEW
           ===================================================== */

        .review-form-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 21px;

            padding: 23px;

            box-shadow: var(--shadow);

            margin-bottom: 22px;
        }

        .section-title {
            display: flex;

            align-items: center;

            gap: 9px;

            margin-bottom: 17px;
        }

        .section-title-icon {
            width: 34px;
            height: 34px;

            border-radius: 10px;

            background: var(--mint-light);

            color: var(--mint-dark);

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 12px;
        }

        .section-title h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 19px;
        }


        .form-grid {
            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 15px;
        }

        .form-group {
            margin-bottom: 3px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;

            font-size: 8px;

            color: #756a7a;

            font-weight: 700;

            margin-bottom: 7px;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;

            border: 1px solid var(--border);

            border-radius: 11px;

            background: #fbfafc;

            color: var(--purple-text);

            padding: 11px;

            font-size: 9px;

            outline: none;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--lavender);
        }

        .form-group textarea {
            min-height: 80px;

            resize: vertical;
        }


        /* =====================================================
           STAR INPUT
           ===================================================== */

        .star-input {
            display: flex;

            gap: 5px;
        }

        .star-input i {
            color: #d8d1dc;

            font-size: 21px;

            cursor: pointer;

            transition: 0.15s ease;
        }

        .star-input i:hover,
        .star-input i.active {
            color: var(--star);

            transform: scale(1.08);
        }


        /* =====================================================
           SUBMIT
           ===================================================== */

        .submit-row {
            display: flex;

            justify-content: flex-end;

            margin-top: 15px;
        }

        .submit-review {
            border: none;

            background: var(--lavender-dark);

            color: white;

            padding: 11px 20px;

            border-radius: 10px;

            font-size: 9px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .submit-review:hover {
            background: #6f588a;

            transform: translateY(-1px);
        }


        /* =====================================================
           REVIEWS
           ===================================================== */

        .reviews-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 13px;
        }

        .reviews-header h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 20px;
        }

        .reviews-header span {
            color: #958b99;

            font-size: 8px;
        }


        .reviews-list {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 15px;
        }

        .review-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: 17px;

            padding: 18px;

            box-shadow:
                0 7px 24px
                rgba(92,72,111,0.05);

            transition: 0.25s ease;
        }

        .review-card:hover {
            transform: translateY(-3px);

            box-shadow:
                0 12px 28px
                rgba(92,72,111,0.09);
        }


        .review-user {
            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 11px;
        }

        .review-avatar {
            width: 37px;
            height: 37px;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    var(--lavender),
                    var(--mint)
                );

            color: white;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 11px;

            font-weight: 700;
        }

        .review-user-info strong {
            display: block;

            color: var(--purple-text);

            font-size: 10px;
        }

        .review-user-info span {
            display: block;

            color: #9a909d;

            font-size: 7px;

            margin-top: 2px;
        }

        .review-stars {
            color: var(--star);

            font-size: 9px;

            margin-bottom: 7px;
        }

        .review-recipe {
            color: var(--lavender-dark);

            font-size: 8px;

            font-weight: 700;

            margin-bottom: 6px;
        }

        .review-text {
            color: #756b79;

            font-size: 9px;

            line-height: 1.7;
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

            .overview {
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


        @media (max-width: 650px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .reviews-list {
                grid-template-columns: 1fr;
            }

            .rating-number {
                align-items: flex-start;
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


        <!-- MENU -->

        <div class="nav-title">
            Menu
        </div>


        <nav class="nav-menu">


            <a href="dashboard.php"
               class="nav-item">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>


            <a href="preferences.php"
               class="nav-item">

                <i class="fa-solid fa-sliders"></i>

                My Preferences

            </a>


            <a href="search-recipe.php"
               class="nav-item">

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


            <a href="reviews-ratings.php"
               class="nav-item active">

                <i class="fa-solid fa-star"></i>

                Reviews & Ratings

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
         MAIN
         ===================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">


            <div class="page-heading">

                <div class="page-heading-icon">

                    <i class="fa-solid fa-star"></i>

                </div>


                <div>

                    <h1>
                        Reviews & Ratings
                    </h1>

                    <p>
                        Share your experience and discover what other food lovers think.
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
             RATING OVERVIEW
             ===================================================== -->

        <section class="overview">


            <!-- SUMMARY -->

            <div class="rating-summary">

                <h2>
                    SmartBite Community Rating
                </h2>


                <div class="rating-number">

                    <div class="big-rating">
                        4.7
                    </div>


                    <div>

                        <div class="rating-stars">

                            ★ ★ ★ ★ ★

                        </div>

                        <div class="rating-text">

                            Based on 248 recipe reviews

                        </div>

                    </div>

                </div>

            </div>



            <!-- BREAKDOWN -->

            <div class="rating-breakdown">

                <h2>
                    Rating Breakdown
                </h2>


                <div class="rating-row">

                    <span class="rating-label">
                        5 ★
                    </span>

                    <div class="bar">
                        <div
                            class="bar-fill"
                            style="width:82%;"
                        ></div>
                    </div>

                    <span class="rating-count">
                        203
                    </span>

                </div>


                <div class="rating-row">

                    <span class="rating-label">
                        4 ★
                    </span>

                    <div class="bar">
                        <div
                            class="bar-fill"
                            style="width:55%;"
                        ></div>
                    </div>

                    <span class="rating-count">
                        29
                    </span>

                </div>


                <div class="rating-row">

                    <span class="rating-label">
                        3 ★
                    </span>

                    <div class="bar">
                        <div
                            class="bar-fill"
                            style="width:20%;"
                        ></div>
                    </div>

                    <span class="rating-count">
                        10
                    </span>

                </div>


                <div class="rating-row">

                    <span class="rating-label">
                        2 ★
                    </span>

                    <div class="bar">
                        <div
                            class="bar-fill"
                            style="width:8%;"
                        ></div>
                    </div>

                    <span class="rating-count">
                        4
                    </span>

                </div>


                <div class="rating-row">

                    <span class="rating-label">
                        1 ★
                    </span>

                    <div class="bar">
                        <div
                            class="bar-fill"
                            style="width:4%;"
                        ></div>
                    </div>

                    <span class="rating-count">
                        2
                    </span>

                </div>

            </div>

        </section>



        <!-- =====================================================
             WRITE REVIEW
             ===================================================== -->

        <section class="review-form-card">


            <div class="section-title">

                <div class="section-title-icon">

                    <i class="fa-solid fa-pen"></i>

                </div>

                <h2>
                    Write a Review
                </h2>

            </div>


            <div class="form-grid">


                <!-- RECIPE -->

                <div class="form-group">

                    <label>
                        SELECT RECIPE
                    </label>

                    <select id="recipeSelect">

                        <option value="">
                            Choose a recipe
                        </option>

                        <option>
                            Masala Dosa
                        </option>

                        <option>
                            Paneer Butter Masala
                        </option>

                        <option>
                            Vegetable Biryani
                        </option>

                        <option>
                            Tomato Rice
                        </option>

                        <option>
                            Idli & Sambar
                        </option>

                        <option>
                            Chicken Biryani
                        </option>

                    </select>

                </div>


                <!-- RATING -->

                <div class="form-group">

                    <label>
                        YOUR RATING
                    </label>


                    <div
                        class="star-input"
                        id="starInput"
                    >

                        <i
                            class="fa-solid fa-star"
                            data-rating="1"
                        ></i>

                        <i
                            class="fa-solid fa-star"
                            data-rating="2"
                        ></i>

                        <i
                            class="fa-solid fa-star"
                            data-rating="3"
                        ></i>

                        <i
                            class="fa-solid fa-star"
                            data-rating="4"
                        ></i>

                        <i
                            class="fa-solid fa-star"
                            data-rating="5"
                        ></i>

                    </div>

                </div>


                <!-- REVIEW -->

                <div class="form-group full">

                    <label>
                        YOUR REVIEW
                    </label>

                    <textarea
                        id="reviewText"
                        placeholder="Tell us what you liked about this recipe..."
                    ></textarea>

                </div>

            </div>


            <div class="submit-row">

                <button
                    class="submit-review"
                    id="submitReview"
                >

                    <i class="fa-solid fa-paper-plane"></i>

                    Submit Review

                </button>

            </div>

        </section>



        <!-- =====================================================
             COMMUNITY REVIEWS
             ===================================================== -->

        <div class="reviews-header">

            <h2>
                What Food Lovers Say
            </h2>

            <span>
                Latest community reviews
            </span>

        </div>



        <section class="reviews-list"
                 id="reviewsList">


            <!-- REVIEW 1 -->

            <article class="review-card">

                <div class="review-user">

                    <div class="review-avatar">
                        A
                    </div>

                    <div class="review-user-info">

                        <strong>
                            Ananya
                        </strong>

                        <span>
                            2 days ago
                        </span>

                    </div>

                </div>


                <div class="review-stars">
                    ★ ★ ★ ★ ★
                </div>


                <div class="review-recipe">
                    Masala Dosa
                </div>


                <p class="review-text">

                    The dosa was crispy and the potato masala
                    was really tasty. Perfect breakfast recipe
                    and very easy to prepare at home!

                </p>

            </article>



            <!-- REVIEW 2 -->

            <article class="review-card">

                <div class="review-user">

                    <div class="review-avatar">
                        R
                    </div>

                    <div class="review-user-info">

                        <strong>
                            Rahul
                        </strong>

                        <span>
                            4 days ago
                        </span>

                    </div>

                </div>


                <div class="review-stars">
                    ★ ★ ★ ★ ★
                </div>


                <div class="review-recipe">
                    Chicken Biryani
                </div>


                <p class="review-text">

                    Loved this recipe! The spices were balanced
                    perfectly and the instructions were easy
                    enough to follow.

                </p>

            </article>



            <!-- REVIEW 3 -->

            <article class="review-card">

                <div class="review-user">

                    <div class="review-avatar">
                        S
                    </div>

                    <div class="review-user-info">

                        <strong>
                            Sneha
                        </strong>

                        <span>
                            1 week ago
                        </span>

                    </div>

                </div>


                <div class="review-stars">
                    ★ ★ ★ ★
                </div>


                <div class="review-recipe">
                    Paneer Butter Masala
                </div>


                <p class="review-text">

                    Creamy and delicious! I reduced the chilli
                    slightly and it turned out perfect for my
                    family.

                </p>

            </article>



            <!-- REVIEW 4 -->

            <article class="review-card">

                <div class="review-user">

                    <div class="review-avatar">
                        K
                    </div>

                    <div class="review-user-info">

                        <strong>
                            Karthik
                        </strong>

                        <span>
                            1 week ago
                        </span>

                    </div>

                </div>


                <div class="review-stars">
                    ★ ★ ★ ★ ★
                </div>


                <div class="review-recipe">
                    Tomato Rice
                </div>


                <p class="review-text">

                    Simple, affordable and delicious. This is
                    now one of my favourite quick lunch recipes.

                </p>

            </article>


        </section>


    </main>



    <!-- =====================================================
         TOAST
         ===================================================== -->

    <div
        class="toast"
        id="toast"
    >
        Review submitted successfully!
    </div>



    <!-- =====================================================
         JAVASCRIPT
         ===================================================== -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>