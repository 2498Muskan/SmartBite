<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | SmartBite</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        /* =========================================================
           SMARTBITE - ABOUT PAGE
           Theme: Soft Lavender + Mint Green
           ========================================================= */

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
            --off-white: #faf9fc;

            --border: #e8e1ee;

            --shadow: 0 15px 45px rgba(92, 72, 111, 0.10);
            --shadow-hover: 0 20px 55px rgba(92, 72, 111, 0.17);

            --radius: 24px;
        }


        /* =========================================================
           RESET
           ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "DM Sans", sans-serif;
            color: var(--dark-text);
            background: var(--white);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }


        /* =========================================================
           NAVBAR
           ========================================================= */

        .navbar {
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 1000;

            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);

            border-bottom: 1px solid rgba(185, 163, 217, 0.15);

            transition: 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 5px 25px rgba(80, 60, 100, 0.08);
        }

        .nav-container {
            width: min(1180px, 92%);
            margin: auto;

            min-height: 82px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 30px;
        }


        /* Logo */

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;

            flex-shrink: 0;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -1px;
            color: var(--purple-text);
        }

        .brand-name span {
            color: var(--lavender-dark);
        }


        /* Navigation */

        .nav-links {
            display: flex;
            align-items: center;
            gap: 5px;

            list-style: none;
        }

        .nav-links a {
            display: block;

            color: #665c6e;

            font-size: 14px;
            font-weight: 500;

            padding: 9px 14px;

            border-radius: 12px;

            transition: 0.25s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--lavender-dark);
            background: var(--lavender-light);
        }


        /* Navigation Buttons */

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .login-btn {
            border: 1.5px solid var(--lavender);

            color: var(--lavender-dark);

            padding: 10px 19px;

            border-radius: 14px;

            font-size: 14px;
            font-weight: 600;

            transition: 0.3s ease;
        }

        .login-btn:hover {
            background: var(--lavender-light);
        }

        .register-btn {
            background: var(--lavender-dark);
            color: white;

            padding: 11px 20px;

            border-radius: 14px;

            font-size: 14px;
            font-weight: 600;

            transition: 0.3s ease;
        }

        .register-btn:hover {
            background: var(--purple-text);
            transform: translateY(-2px);
        }


        /* Mobile Menu */

        .menu-btn {
            display: none;

            border: none;
            background: transparent;

            font-size: 23px;

            color: var(--lavender-dark);

            cursor: pointer;
        }


        /* =========================================================
           HERO
           ========================================================= */

        .about-hero {
            position: relative;
            overflow: hidden;

            padding: 95px 0 90px;

            background:
                radial-gradient(
                    circle at 90% 15%,
                    rgba(169, 216, 203, 0.35),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 5% 80%,
                    rgba(185, 163, 217, 0.25),
                    transparent 32%
                ),
                linear-gradient(
                    135deg,
                    #fcfbfe 0%,
                    #f8f5fb 52%,
                    #f5fbf9 100%
                );
        }

        .hero-container {
            width: min(1180px, 92%);
            margin: auto;

            display: grid;
            grid-template-columns: 1fr 0.9fr;

            align-items: center;

            gap: 65px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .section-tag {
            display: inline-block;

            padding: 7px 15px;

            border-radius: 50px;

            background: var(--mint-light);
            color: var(--mint-dark);

            font-size: 12px;
            font-weight: 700;

            letter-spacing: 0.7px;
            text-transform: uppercase;

            margin-bottom: 17px;
        }

        .hero-content h1 {
            font-family: "Playfair Display", serif;

            font-size: clamp(44px, 5vw, 66px);

            line-height: 1.1;

            color: var(--purple-text);

            margin-bottom: 22px;
        }

        .hero-content h1 span {
            color: var(--lavender-dark);
        }

        .hero-text {
            max-width: 650px;

            color: #706675;

            font-size: 18px;

            line-height: 1.8;

            margin-bottom: 28px;
        }

        .info-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .info-pill {
            padding: 10px 15px;

            border-radius: 50px;

            background: rgba(255, 255, 255, 0.85);

            border: 1px solid rgba(185, 163, 217, 0.30);

            color: var(--purple-text);

            font-size: 13px;
            font-weight: 600;
        }

        .info-pill i {
            color: var(--mint-dark);
            margin-right: 5px;
        }


        /* =========================================================
           HERO IMAGE
           ========================================================= */

        .hero-visual {
            position: relative;

            min-height: 470px;
        }

        .hero-image {
            position: absolute;

            width: 86%;
            height: 430px;

            right: 0;
            top: 10px;

            object-fit: cover;

            border-radius: 30px;

            box-shadow: var(--shadow);
        }

        .floating-card {
            position: absolute;

            z-index: 5;

            padding: 16px;

            background: rgba(255, 255, 255, 0.96);

            backdrop-filter: blur(12px);

            border-radius: 19px;

            box-shadow: var(--shadow);

            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .floating-card.top {
            left: 0;
            top: 50px;
        }

        .floating-card.bottom {
            right: -5px;
            bottom: 20px;
        }

        .floating-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;

            background: var(--mint-light);

            color: var(--mint-dark);

            margin-right: 10px;
        }

        .floating-card small {
            color: #8a7d91;
            font-size: 11px;
        }

        .floating-card strong {
            color: var(--purple-text);
            font-size: 14px;
        }


        /* =========================================================
           COMMON SECTION
           ========================================================= */

        .section {
            padding: 100px 0;
        }

        .section-soft {
            background: var(--off-white);
        }

        .container {
            width: min(1180px, 92%);
            margin: auto;
        }

        .section-heading {
            text-align: center;

            max-width: 720px;

            margin: 0 auto 55px;
        }

        .section-heading h2 {
            font-family: "Playfair Display", serif;

            font-size: 42px;

            color: var(--purple-text);

            margin-bottom: 13px;
        }

        .section-heading p {
            color: #7b717f;

            line-height: 1.7;
        }


        /* =========================================================
           OUR STORY
           ========================================================= */

        .story-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            align-items: center;

            gap: 60px;
        }

        .story-content {
            padding-right: 20px;
        }

        .story-content h2 {
            font-family: "Playfair Display", serif;

            font-size: 42px;

            color: var(--purple-text);

            margin-bottom: 20px;
        }

        .story-content p {
            color: #756b7b;

            line-height: 1.85;

            margin-bottom: 17px;
        }

        .story-highlight {
            display: flex;

            align-items: flex-start;

            gap: 13px;

            background: var(--lavender-light);

            border-radius: 18px;

            padding: 18px;

            margin-top: 25px;
        }

        .story-highlight-icon {
            min-width: 42px;
            height: 42px;

            border-radius: 13px;

            background: white;

            color: var(--lavender-dark);

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .story-highlight p {
            margin: 0;

            color: var(--purple-text);

            font-size: 14px;

            line-height: 1.6;
        }

        .story-image {
            width: 100%;
            height: 450px;

            object-fit: cover;

            border-radius: 28px;

            box-shadow: var(--shadow);
        }


        /* =========================================================
           MISSION & VISION
           ========================================================= */

        .two-cards {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 25px;
        }

        .mission-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: var(--radius);

            padding: 35px;

            transition: 0.3s ease;
        }

        .mission-card:hover {
            transform: translateY(-7px);

            box-shadow: var(--shadow-hover);

            border-color: rgba(185, 163, 217, 0.45);
        }

        .mission-icon {
            width: 62px;
            height: 62px;

            border-radius: 19px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 23px;

            margin-bottom: 22px;
        }

        .mission-icon.lavender {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .mission-icon.mint {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .mission-card h3 {
            color: var(--purple-text);

            margin-bottom: 12px;

            font-size: 21px;
        }

        .mission-card p {
            color: #7b717f;

            line-height: 1.75;

            font-size: 14px;
        }


        /* =========================================================
           WHY SMARTBITE
           ========================================================= */

        .reasons-grid {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 20px;
        }

        .reason-card {
            text-align: center;

            padding: 28px 18px;
        }

        .reason-number {
            width: 60px;
            height: 60px;

            margin: 0 auto 18px;

            border-radius: 19px;

            background:
                linear-gradient(
                    135deg,
                    var(--lavender-light),
                    var(--mint-light)
                );

            color: var(--lavender-dark);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 19px;
            font-weight: 700;
        }

        .reason-card h3 {
            color: var(--purple-text);

            font-size: 18px;

            margin-bottom: 9px;
        }

        .reason-card p {
            color: #7b717f;

            line-height: 1.7;

            font-size: 14px;
        }


        /* =========================================================
           AI SECTION
           ========================================================= */

        .ai-section {
            padding: 20px 0 100px;
        }

        .ai-box {
            position: relative;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #f1ebf8,
                    #eaf7f3
                );

            border-radius: 32px;

            padding: 60px;
        }

        .ai-box::after {
            content: "✦";

            position: absolute;

            right: 30px;
            bottom: -70px;

            font-size: 190px;

            color: rgba(255, 255, 255, 0.55);
        }

        .ai-content {
            position: relative;
            z-index: 2;
        }

        .ai-content h2 {
            font-family: "Playfair Display", serif;

            color: var(--purple-text);

            font-size: 40px;

            margin-bottom: 15px;
        }

        .ai-content p {
            max-width: 800px;

            color: #756b7b;

            line-height: 1.8;

            margin-bottom: 25px;
        }

        .ai-list {
            display: flex;

            flex-wrap: wrap;

            gap: 10px;
        }

        .ai-list span {
            background: rgba(255, 255, 255, 0.75);

            border: 1px solid rgba(185, 163, 217, 0.25);

            color: var(--purple-text);

            padding: 9px 14px;

            border-radius: 50px;

            font-size: 13px;

            font-weight: 600;
        }

        .ai-list i {
            color: var(--mint-dark);

            margin-right: 5px;
        }


        /* =========================================================
           CTA
           ========================================================= */

        .cta-section {
            padding: 0 0 100px;
        }

        .cta-box {
            position: relative;

            overflow: hidden;

            background: var(--purple-text);

            border-radius: 32px;

            padding: 65px 40px;

            text-align: center;
        }

        .cta-box::before,
        .cta-box::after {
            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            border: 1px solid rgba(255, 255, 255, 0.12);

            border-radius: 50%;
        }

        .cta-box::before {
            left: -70px;
            top: -60px;
        }

        .cta-box::after {
            right: -70px;
            bottom: -60px;
        }

        .cta-box h2 {
            position: relative;
            z-index: 2;

            font-family: "Playfair Display", serif;

            color: white;

            font-size: 42px;

            margin-bottom: 13px;
        }

        .cta-box p {
            position: relative;
            z-index: 2;

            color: rgba(255, 255, 255, 0.75);

            max-width: 620px;

            margin: 0 auto 27px;

            line-height: 1.7;
        }

        .cta-btn {
            position: relative;
            z-index: 2;

            display: inline-flex;

            align-items: center;

            gap: 9px;

            background: white;

            color: var(--purple-text);

            padding: 14px 26px;

            border-radius: 15px;

            font-weight: 700;

            transition: 0.3s ease;
        }

        .cta-btn:hover {
            background: var(--mint-light);

            color: var(--purple-text);

            transform: translateY(-3px);
        }


        /* =========================================================
           FOOTER
           ========================================================= */

        footer {
            background: #f8f6fa;

            border-top: 1px solid var(--border);

            padding: 55px 0 25px;
        }

        .footer-grid {
            display: grid;

            grid-template-columns: 2fr 1fr 1fr 1fr;

            gap: 45px;
        }

        .footer-brand p {
            color: #817683;

            line-height: 1.7;

            max-width: 330px;

            font-size: 14px;

            margin-top: 14px;
        }

        .footer-title {
            color: var(--purple-text);

            font-weight: 700;

            margin-bottom: 18px;

            font-size: 15px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 11px;
        }

        .footer-links a {
            color: #817683;

            font-size: 14px;

            transition: 0.2s ease;
        }

        .footer-links a:hover {
            color: var(--lavender-dark);
        }

        .social-links {
            display: flex;

            gap: 9px;

            margin-top: 18px;
        }

        .social-links a {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: white;

            border: 1px solid var(--border);

            color: var(--purple-text);

            transition: 0.25s ease;
        }

        .social-links a:hover {
            background: var(--lavender-light);

            color: var(--lavender-dark);

            transform: translateY(-2px);
        }

        .copyright {
            border-top: 1px solid var(--border);

            margin-top: 40px;

            padding-top: 22px;

            color: #918793;

            font-size: 12px;

            text-align: center;
        }


        /* =========================================================
           SCROLL ANIMATION
           ========================================================= */

        .reveal {
            opacity: 0;

            transform: translateY(25px);

            transition:
                opacity 0.7s ease,
                transform 0.7s ease;
        }

        .reveal.show {
            opacity: 1;

            transform: translateY(0);
        }


        /* =========================================================
           RESPONSIVE
           ========================================================= */

        @media (max-width: 1050px) {

            .nav-links {
                gap: 0;
            }

            .nav-links a {
                padding: 8px 9px;
            }

            .hero-container {
                gap: 40px;
            }

            .reasons-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media (max-width: 850px) {

            .nav-container {
                min-height: 72px;
            }

            .menu-btn {
                display: block;
            }

            .nav-links,
            .nav-actions {
                display: none;
            }

            .nav-container.mobile-open {
                flex-wrap: wrap;
            }

            .nav-container.mobile-open .nav-links {
                display: flex;

                width: 100%;

                flex-direction: column;

                align-items: stretch;

                padding: 15px 0;
            }

            .nav-container.mobile-open .nav-links a {
                text-align: center;
            }

            .nav-container.mobile-open .nav-actions {
                display: flex;

                width: 100%;

                justify-content: center;

                padding-bottom: 18px;
            }

            .hero-container {
                grid-template-columns: 1fr;

                text-align: center;
            }

            .hero-text {
                margin-left: auto;
                margin-right: auto;
            }

            .info-pills {
                justify-content: center;
            }

            .hero-visual {
                max-width: 600px;

                width: 100%;

                margin: auto;
            }

            .story-grid {
                grid-template-columns: 1fr;

                gap: 40px;
            }

            .story-content {
                padding-right: 0;
            }

            .two-cards {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

        }


        @media (max-width: 600px) {

            .section {
                padding: 75px 0;
            }

            .about-hero {
                padding: 70px 0;
            }

            .hero-content h1 {
                font-size: 42px;
            }

            .hero-text {
                font-size: 16px;
            }

            .hero-visual {
                min-height: 370px;
            }

            .hero-image {
                width: 100%;
                height: 340px;
            }

            .floating-card {
                transform: scale(0.82);
            }

            .floating-card.top {
                left: -25px;
            }

            .floating-card.bottom {
                right: -25px;
            }

            .story-content h2,
            .section-heading h2 {
                font-size: 34px;
            }

            .story-image {
                height: 350px;
            }

            .reasons-grid {
                grid-template-columns: 1fr;
            }

            .ai-box {
                padding: 45px 25px;
            }

            .ai-content h2 {
                font-size: 33px;
            }

            .cta-box {
                padding: 50px 25px;
            }

            .cta-box h2 {
                font-size: 34px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 420px) {

            .brand-name {
                font-size: 21px;
            }

            .brand-logo {
                width: 44px;
                height: 44px;
            }

            .hero-content h1 {
                font-size: 37px;
            }

            .hero-visual {
                min-height: 330px;
            }

            .hero-image {
                height: 300px;
            }

        }

    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>


<body>


    <!-- =========================================================
         NAVBAR
         ========================================================= -->

    <header class="navbar" id="navbar">

        <div class="nav-container" id="navContainer">


            <!-- Logo -->

            <a href="index.php" class="brand">

                <img
                    src="assets/images/logo.png"
                    alt="SmartBite Logo"
                    class="brand-logo"
                >

                <span class="brand-name">
                    Smart<span>Bite</span>
                </span>

            </a>


            <!-- Navigation -->

            <ul class="nav-links">

                <li>
                    <a href="index.php">
                        Home
                    </a>
                </li>

                <li>
                    <a href="index.php#how-it-works">
                        How It Works
                    </a>
                </li>

                <li>
                    <a href="index.php#features">
                        Features
                    </a>
                </li>

                <li>
                    <a href="index.php#recipes">
                        Recipes
                    </a>
                </li>

                <li>
                    <a href="about.php" class="active">
                        About
                    </a>
                </li>

            </ul>


            <!-- Buttons -->

            <div class="nav-actions">

                <a href="login.php" class="login-btn">
                    Login
                </a>

                <a href="register.php" class="register-btn">
                    Get Started
                </a>

            </div>


            <!-- Mobile Menu -->

            <button
                class="menu-btn"
                id="menuBtn"
                aria-label="Open navigation menu">

                <i class="fa-solid fa-bars"></i>

            </button>

        </div>

    </header>



    <!-- =========================================================
         ABOUT HERO
         ========================================================= -->

    <section class="about-hero">

        <div class="hero-container">


            <div class="hero-content reveal">

                <span class="section-tag">
                    About SmartBite
                </span>


                <h1>

                    Smarter Choices.
                    <br>

                    <span>Better Bites.</span>

                </h1>


                <p class="hero-text">

                    SmartBite is an AI-powered personalized food and recipe
                    recommendation platform designed to make deciding what
                    to cook easier, smarter and more enjoyable.

                </p>


                <div class="info-pills">

                    <span class="info-pill">
                        <i class="fa-solid fa-brain"></i>
                        AI Powered
                    </span>

                    <span class="info-pill">
                        <i class="fa-solid fa-bowl-food"></i>
                        Indian Recipes
                    </span>

                    <span class="info-pill">
                        <i class="fa-solid fa-leaf"></i>
                        Personalized
                    </span>

                </div>

            </div>



            <div class="hero-visual reveal">


                <img
                    src="https://images.unsplash.com/photo-1601050690117-94f5f6fa8bd7?auto=format&fit=crop&w=900&q=85"
                    alt="Indian food"
                    class="hero-image"
                >


                <div class="floating-card top">

                    <div style="display:flex;align-items:center;">

                        <div class="floating-icon">

                            <i class="fa-solid fa-wand-magic-sparkles"></i>

                        </div>

                        <div>

                            <small>
                                Personalized For You
                            </small>

                            <br>

                            <strong>
                                Smart Recommendations
                            </strong>

                        </div>

                    </div>

                </div>



                <div class="floating-card bottom">

                    <div style="display:flex;align-items:center;">

                        <div class="floating-icon">

                            <i class="fa-solid fa-kitchen-set"></i>

                        </div>

                        <div>

                            <small>
                                Have ingredients?
                            </small>

                            <br>

                            <strong>
                                Let's Cook!
                            </strong>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
         OUR STORY
         ========================================================= -->

    <section class="section">

        <div class="container">

            <div class="story-grid">


                <div class="story-content reveal">

                    <span class="section-tag">
                        Our Story
                    </span>


                    <h2>
                        What is SmartBite?
                    </h2>


                    <p>

                        Every day, deciding what to cook can become a
                        surprisingly difficult task. We may have ingredients
                        at home but not know what to prepare, or find a recipe
                        that looks good but does not fit our budget, diet or
                        calorie preference.

                    </p>


                    <p>

                        SmartBite was created to make this everyday decision
                        easier. Instead of asking users to search through
                        hundreds of recipes, SmartBite understands their
                        preferences and recommends recipes that are more
                        relevant to them.

                    </p>


                    <p>

                        From South Indian breakfast favorites to flavorful
                        Indian curries and rice dishes, SmartBite focuses on
                        helping users discover food that fits their needs.

                    </p>


                    <div class="story-highlight">

                        <div class="story-highlight-icon">

                            <i class="fa-solid fa-lightbulb"></i>

                        </div>

                        <p>

                            Our idea is simple:
                            <strong>
                                Don't just find a recipe. Find the right
                                recipe for you.
                            </strong>

                        </p>

                    </div>

                </div>



                <div class="reveal">

                    <img
                        src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85"
                        alt="Fresh Indian ingredients"
                        class="story-image"
                    >

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
         MISSION & VISION
         ========================================================= -->

    <section class="section section-soft">

        <div class="container">


            <div class="section-heading reveal">

                <span class="section-tag">
                    What Drives Us
                </span>

                <h2>
                    Our Mission & Vision
                </h2>

                <p>

                    We want technology to make everyday food decisions
                    simpler without taking away the joy of cooking.

                </p>

            </div>



            <div class="two-cards">


                <!-- Mission -->

                <div class="mission-card reveal">

                    <div class="mission-icon lavender">

                        <i class="fa-solid fa-bullseye"></i>

                    </div>


                    <h3>
                        Our Mission
                    </h3>


                    <p>

                        Our mission is to help people discover suitable meals
                        quickly by combining their personal preferences,
                        available ingredients, budget and nutritional choices
                        with intelligent recipe recommendations.

                    </p>

                </div>



                <!-- Vision -->

                <div class="mission-card reveal">

                    <div class="mission-icon mint">

                        <i class="fa-solid fa-eye"></i>

                    </div>


                    <h3>
                        Our Vision
                    </h3>


                    <p>

                        Our vision is to create a smarter food discovery
                        experience where everyone can easily find meals that
                        suit their lifestyle while making better use of the
                        ingredients they already have.

                    </p>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
         WHY SMARTBITE
         ========================================================= -->

    <section class="section">

        <div class="container">


            <div class="section-heading reveal">

                <span class="section-tag">
                    Why SmartBite?
                </span>

                <h2>
                    More Than Just a Recipe Website
                </h2>

                <p>

                    SmartBite focuses on personalization instead of simply
                    displaying a collection of recipes.

                </p>

            </div>



            <div class="reasons-grid">


                <div class="reason-card reveal">

                    <div class="reason-number">
                        01
                    </div>

                    <h3>
                        Personalized
                    </h3>

                    <p>

                        Recommendations are based on individual food
                        preferences.

                    </p>

                </div>



                <div class="reason-card reveal">

                    <div class="reason-number">
                        02
                    </div>

                    <h3>
                        Ingredient Based
                    </h3>

                    <p>

                        Find recipes using ingredients already available
                        in your kitchen.

                    </p>

                </div>



                <div class="reason-card reveal">

                    <div class="reason-number">
                        03
                    </div>

                    <h3>
                        Budget Friendly
                    </h3>

                    <p>

                        Choose recipes according to the amount you want
                        to spend.

                    </p>

                </div>



                <div class="reason-card reveal">

                    <div class="reason-number">
                        04
                    </div>

                    <h3>
                        Food-Aware
                    </h3>

                    <p>

                        Consider calorie preferences, diet type and
                        spice level.

                    </p>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
         AI SECTION
         ========================================================= -->

    <section class="ai-section">

        <div class="container">

            <div class="ai-box reveal">

                <div class="ai-content">

                    <span class="section-tag">
                        Behind The Intelligence
                    </span>


                    <h2>
                        How Does SmartBite Use AI?
                    </h2>


                    <p>

                        SmartBite uses a content-based recommendation
                        approach. Recipe information is converted into
                        features and compared with the user's preferences.
                        The recommendation system uses techniques such as
                        TF-IDF and Cosine Similarity to identify recipes that
                        best match the user.

                    </p>


                    <div class="ai-list">

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Cuisine
                        </span>

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Ingredients
                        </span>

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Diet
                        </span>

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Meal Type
                        </span>

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Calories
                        </span>

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Budget
                        </span>

                        <span>
                            <i class="fa-solid fa-check"></i>
                            Spice Level
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- =========================================================
         CALL TO ACTION
         ========================================================= -->

    <section class="cta-section">

        <div class="container">

            <div class="cta-box reveal">

                <h2>
                    Ready to Discover Your SmartBite?
                </h2>


                <p>

                    Tell us your preferences, add your ingredients and let
                    SmartBite help you find something delicious to cook.

                </p>


                <a href="register.php" class="cta-btn">

                    Get Started

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </section>



    <!-- =========================================================
         FOOTER
         ========================================================= -->

    <footer>

        <div class="container">

            <div class="footer-grid">


                <!-- Brand -->

                <div class="footer-brand">

                    <div class="brand">

                        <img
                            src="assets/images/logo.png"
                            alt="SmartBite Logo"
                            class="brand-logo"
                        >

                        <span class="brand-name">
                            Smart<span>Bite</span>
                        </span>

                    </div>


                    <p>

                        AI-powered personalized food recommendations
                        designed to help you discover what to cook,
                        based on what you love and what you already have.

                    </p>


                    <div class="social-links">

                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a href="#" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>

                        <a href="#" aria-label="X">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>

                    </div>

                </div>



                <!-- Product -->

                <div>

                    <h4 class="footer-title">
                        Product
                    </h4>

                    <ul class="footer-links">

                        <li>
                            <a href="index.php#features">
                                Features
                            </a>
                        </li>

                        <li>
                            <a href="index.php#recipes">
                                Recipes
                            </a>
                        </li>

                        <li>
                            <a href="index.php#ingredient-feature">
                                Ingredients
                            </a>
                        </li>

                        <li>
                            <a href="login.php">
                                Login
                            </a>
                        </li>

                    </ul>

                </div>



                <!-- Company -->

                <div>

                    <h4 class="footer-title">
                        Company
                    </h4>

                    <ul class="footer-links">

                        <li>
                            <a href="about.php">
                                About Us
                            </a>
                        </li>

                        <li>
                            <a href="index.php#how-it-works">
                                How It Works
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Contact
                            </a>
                        </li>

                    </ul>

                </div>



                <!-- Support -->

                <div>

                    <h4 class="footer-title">
                        Support
                    </h4>

                    <ul class="footer-links">

                        <li>
                            <a href="#">
                                Help Center
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Privacy Policy
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Terms & Conditions
                            </a>
                        </li>

                    </ul>

                </div>


            </div>



            <div class="copyright">

                © <span id="currentYear"></span>
                SmartBite. All rights reserved.

            </div>

        </div>

    </footer>



    <!-- =========================================================
         JAVASCRIPT
         ========================================================= -->

    

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>

</html>