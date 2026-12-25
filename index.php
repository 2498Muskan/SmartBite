<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartBite | AI-Powered Personalized Food</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* =========================================================
           SMARTBITE - HOME / LANDING PAGE
           Color Theme:
           Soft Lavender + Mint Green + White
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
        }

        /* =========================
           NAVBAR
           ========================= */

        .navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(185, 163, 217, 0.15);
            padding: 16px 0;
            transition: 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 5px 25px rgba(80, 60, 100, 0.08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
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

        .navbar-nav {
            gap: 8px;
        }

        .nav-link {
            color: #665c6e !important;
            font-weight: 500;
            padding: 9px 15px !important;
            border-radius: 12px;
            transition: 0.25s ease;
        }

        .nav-link:hover {
            color: var(--lavender-dark) !important;
            background: var(--lavender-light);
        }

        .login-btn {
            border: 1.5px solid var(--lavender);
            color: var(--lavender-dark);
            padding: 10px 21px;
            border-radius: 14px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .login-btn:hover {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .nav-register {
            background: var(--lavender-dark);
            color: white;
            padding: 11px 22px;
            border-radius: 14px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .nav-register:hover {
            background: var(--purple-text);
            color: white;
            transform: translateY(-2px);
        }

        /* =========================
           HERO
           ========================= */

        .hero {
            min-height: 720px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 90% 15%, rgba(169, 216, 203, 0.35), transparent 30%),
                radial-gradient(circle at 5% 80%, rgba(185, 163, 217, 0.25), transparent 32%),
                linear-gradient(135deg, #fcfbfe 0%, #f8f5fb 52%, #f5fbf9 100%);
            padding: 95px 0 90px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 1px solid rgba(185, 163, 217, 0.22);
            top: -170px;
            right: -120px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding-top: 45px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.85);
            color: var(--lavender-dark);
            border: 1px solid rgba(185, 163, 217, 0.35);
            border-radius: 50px;
            padding: 9px 17px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 23px;
            box-shadow: 0 7px 25px rgba(100, 80, 120, 0.06);
        }

        .hero-badge i {
            color: var(--mint-dark);
        }

        .hero h1 {
            font-family: "Playfair Display", serif;
            font-size: clamp(44px, 5vw, 70px);
            line-height: 1.08;
            color: var(--purple-text);
            margin-bottom: 24px;
            max-width: 680px;
        }

        .hero h1 span {
            color: var(--lavender-dark);
            position: relative;
        }

        .hero h1 span::after {
            content: "";
            position: absolute;
            height: 9px;
            width: 100%;
            bottom: -4px;
            left: 0;
            background: rgba(169, 216, 203, 0.55);
            border-radius: 50%;
            z-index: -1;
        }

        .hero-text {
            font-size: 18px;
            line-height: 1.8;
            color: #706675;
            max-width: 590px;
            margin-bottom: 34px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--lavender-dark);
            color: white;
            border: none;
            padding: 15px 27px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 15px;
            transition: 0.3s ease;
            box-shadow: 0 10px 25px rgba(128, 105, 159, 0.23);
        }

        .primary-btn:hover {
            color: white;
            background: var(--purple-text);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(80, 67, 95, 0.2);
        }

        .secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: white;
            color: var(--purple-text);
            border: 1px solid var(--border);
            padding: 15px 27px;
            border-radius: 16px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .secondary-btn:hover {
            color: var(--lavender-dark);
            border-color: var(--lavender);
            transform: translateY(-3px);
        }

        /* =========================
           HERO FOOD IMAGE
           ========================= */

        .hero-visual {
            position: relative;
            height: 560px;
        }

        .hero-image-wrapper {
            position: absolute;
            width: 455px;
            height: 455px;
            border-radius: 50%;
            right: 25px;
            top: 40px;
            padding: 12px;
            background: linear-gradient(145deg, rgba(185, 163, 217, 0.75), rgba(169, 216, 203, 0.75));
            box-shadow: 0 30px 70px rgba(100, 80, 120, 0.18);
        }

        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 7px solid white;
        }

        .floating-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 14px 17px;
            z-index: 3;
        }

        .floating-card.match {
            left: 5px;
            top: 90px;
        }

        .floating-card.ingredient {
            right: -10px;
            bottom: 100px;
        }

        .floating-card .small-label {
            font-size: 11px;
            color: #8a7d91;
            margin-bottom: 3px;
        }

        .floating-card strong {
            color: var(--purple-text);
            font-size: 15px;
        }

        .match-number {
            color: var(--mint-dark);
            font-size: 22px;
            font-weight: 700;
        }

        .floating-icon {
            width: 37px;
            height: 37px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--mint-light);
            color: var(--mint-dark);
            margin-right: 10px;
        }

        /* =========================
           TRUST BAR
           ========================= */

        .trust-bar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 23px 0;
        }

        .trust-item {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            color: #756b7b;
            font-size: 14px;
            font-weight: 500;
        }

        .trust-item i {
            color: var(--mint-dark);
        }

        /* =========================
           SECTION COMMON
           ========================= */

        .section {
            padding: 100px 0;
        }

        .section-soft {
            background: var(--off-white);
        }

        .section-heading {
            text-align: center;
            margin-bottom: 55px;
        }

        .section-tag {
            display: inline-block;
            color: var(--mint-dark);
            background: var(--mint-light);
            padding: 7px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .section-heading h2 {
            font-family: "Playfair Display", serif;
            font-size: 42px;
            color: var(--purple-text);
            margin-bottom: 13px;
        }

        .section-heading p {
            color: #7b717f;
            max-width: 620px;
            margin: auto;
            line-height: 1.7;
        }

        /* =========================
           HOW IT WORKS
           ========================= */

        .step-card {
            text-align: center;
            padding: 30px 22px;
            position: relative;
        }

        .step-number {
            width: 64px;
            height: 64px;
            margin: 0 auto 20px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--lavender-light), var(--mint-light));
            color: var(--lavender-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
        }

        .step-card h4 {
            color: var(--purple-text);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .step-card p {
            color: #7b717f;
            line-height: 1.7;
            font-size: 14px;
        }

        .step-line {
            position: absolute;
            top: 61px;
            right: -35px;
            width: 70px;
            height: 1px;
            border-top: 1px dashed var(--lavender);
        }

        /* =========================
           FEATURE SECTION
           ========================= */

        .feature-box {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 35px;
            height: 100%;
            transition: 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(185, 163, 217, 0.45);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 22px;
        }

        .feature-icon.lavender {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        .feature-icon.mint {
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .feature-box h4 {
            color: var(--purple-text);
            margin-bottom: 11px;
        }

        .feature-box p {
            color: #7b717f;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 0;
        }

        /* =========================
           INGREDIENT FEATURE
           ========================= */

        .ingredient-section {
            background:
                radial-gradient(circle at 0% 100%, rgba(185,163,217,0.18), transparent 32%),
                linear-gradient(135deg, #f9f6fc, #f1faf7);
        }

        .ingredient-content {
            padding: 20px 0;
        }

        .ingredient-content h2 {
            font-family: "Playfair Display", serif;
            font-size: 43px;
            color: var(--purple-text);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .ingredient-content > p {
            color: #756b7b;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .ingredient-list {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }

        .ingredient-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 13px;
            color: #655a6b;
            font-size: 15px;
        }

        .ingredient-list i {
            color: var(--mint-dark);
        }

        .ingredient-visual {
            position: relative;
            min-height: 430px;
        }

        .ingredient-main-image {
            width: 82%;
            height: 410px;
            object-fit: cover;
            border-radius: 30px;
            box-shadow: var(--shadow);
        }

        .ingredient-result-card {
            position: absolute;
            background: white;
            width: 235px;
            right: 0;
            bottom: 25px;
            padding: 18px;
            border-radius: 20px;
            box-shadow: var(--shadow-hover);
        }

        .mini-recipe-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 14px;
        }

        .ingredient-result-card h6 {
            color: var(--purple-text);
            margin-bottom: 2px;
        }

        .ingredient-result-card small {
            color: #8b808f;
        }

        .score {
            display: inline-block;
            color: var(--mint-dark);
            background: var(--mint-light);
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 7px;
        }

        /* =========================
           POPULAR RECIPES
           ========================= */

        .recipe-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s ease;
        }

        .recipe-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow-hover);
        }

        .recipe-image-wrapper {
            height: 220px;
            position: relative;
            overflow: hidden;
        }

        .recipe-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s ease;
        }

        .recipe-card:hover .recipe-image {
            transform: scale(1.05);
        }

        .recipe-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(255,255,255,0.93);
            color: var(--mint-dark);
            padding: 6px 11px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
        }

        .favorite-btn {
            position: absolute;
            top: 13px;
            right: 13px;
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 50%;
            background: rgba(255,255,255,0.93);
            color: #927f99;
            transition: 0.25s ease;
        }

        .favorite-btn:hover,
        .favorite-btn.active {
            color: #d07fa3;
        }

        .recipe-content {
            padding: 21px;
        }

        .recipe-content h5 {
            color: var(--purple-text);
            margin-bottom: 8px;
        }

        .recipe-description {
            color: #857a89;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 14px;
        }

        .recipe-meta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #776d7c;
        }

        .recipe-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .recipe-meta i {
            color: var(--mint-dark);
        }

        /* =========================
           AI SECTION
           ========================= */

        .ai-section {
            padding: 95px 0;
        }

        .ai-card {
            background: linear-gradient(135deg, #f1ebf8, #eaf7f3);
            border-radius: 32px;
            padding: 65px;
            position: relative;
            overflow: hidden;
        }

        .ai-card::after {
            content: "✦";
            position: absolute;
            font-size: 190px;
            color: rgba(255,255,255,0.55);
            right: 30px;
            bottom: -65px;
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
            color: #756b7b;
            line-height: 1.8;
            max-width: 650px;
            margin-bottom: 25px;
        }

        .ai-points {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .ai-point {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--purple-text);
            font-size: 14px;
            font-weight: 600;
        }

        .ai-point i {
            color: var(--mint-dark);
        }

        /* =========================
           CTA
           ========================= */

        .cta-section {
            padding: 30px 0 100px;
        }

        .cta-box {
            background: var(--purple-text);
            border-radius: 32px;
            padding: 65px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(255,255,255,0.12);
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
            color: rgba(255,255,255,0.75);
            max-width: 600px;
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
            color: var(--purple-text);
            background: var(--mint-light);
            transform: translateY(-3px);
        }

        /* =========================
           FOOTER
           ========================= */

        footer {
            background: #f8f6fa;
            border-top: 1px solid var(--border);
            padding: 55px 0 25px;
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
            padding: 0;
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
            border-radius: 12px;
            background: white;
            border: 1px solid var(--border);
            color: var(--purple-text);
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* =========================
           SCROLL ANIMATION
           ========================= */

        /* Content is visible by default: animations must never hide the page if JS fails. */
        .reveal {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }

        /* =========================
           RESPONSIVE
           ========================= */

        @media (max-width: 991px) {

            .navbar-nav {
                padding-top: 15px;
            }

            .hero {
                padding-top: 55px;
            }

            .hero-content {
                padding-top: 0;
                text-align: center;
            }

            .hero h1,
            .hero-text {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-visual {
                height: 500px;
                margin-top: 30px;
            }

            .hero-image-wrapper {
                width: 390px;
                height: 390px;
                right: 50%;
                transform: translateX(50%);
            }

            .floating-card.match {
                left: 10%;
            }

            .floating-card.ingredient {
                right: 8%;
            }

            .step-line {
                display: none;
            }

            .ai-card {
                padding: 45px 30px;
            }
        }

        @media (max-width: 767px) {

            .section {
                padding: 75px 0;
            }

            .section-heading h2,
            .ingredient-content h2,
            .ai-content h2 {
                font-size: 34px;
            }

            .hero h1 {
                font-size: 43px;
            }

            .hero-text {
                font-size: 16px;
            }

            .hero-visual {
                height: 420px;
            }

            .hero-image-wrapper {
                width: 310px;
                height: 310px;
                top: 40px;
            }

            .floating-card {
                transform: scale(0.85);
            }

            .floating-card.match {
                left: -5px;
                top: 50px;
            }

            .floating-card.ingredient {
                right: -5px;
                bottom: 35px;
            }

            .ingredient-main-image {
                width: 100%;
                height: 330px;
            }

            .ingredient-result-card {
                right: -5px;
                bottom: 10px;
            }

            .cta-box {
                padding: 50px 25px;
            }

            .cta-box h2 {
                font-size: 34px;
            }
        }

        @media (max-width: 480px) {

            .brand-name {
                font-size: 21px;
            }

            .brand-logo {
                width: 44px;
                height: 44px;
            }

            .hero {
                min-height: auto;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-buttons a {
                width: 100%;
            }

            .hero-visual {
                height: 350px;
            }

            .hero-image-wrapper {
                width: 270px;
                height: 270px;
            }

            .floating-card {
                transform: scale(0.72);
            }

            .floating-card.match {
                left: -30px;
            }

            .floating-card.ingredient {
                right: -35px;
            }

            .ai-points {
                display: block;
            }

            .ai-point {
                margin-bottom: 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="assets/css/smartbite-enhancements.css?v=1">
</head>

<body>

<!-- =========================================================
     NAVBAR
     ========================================================= -->

<nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar">
    <div class="container">

        <a class="navbar-brand brand" href="#home">
            <!-- Put your logo here -->
            <img src="assets/images/logo.png"
                 alt="SmartBite Logo"
                 class="brand-logo"
                 onerror="this.style.display='none'">

            <span class="brand-name">
                Smart<span>Bite</span>
            </span>
        </a>

        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav">
            <i class="fa-solid fa-bars" style="color:#80699f;"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#how-it-works">How It Works</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#recipes">Recipes</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>
            </ul>

            <div class="d-flex gap-2 align-items-center">
                <a href="login.php" class="login-btn">
                    Login
                </a>

                <a href="register.php" class="nav-register">
                    Get Started
                </a>
            </div>

        </div>
    </div>
</nav>


<!-- =========================================================
     HERO SECTION
     ========================================================= -->

<section class="hero" id="home">

    <div class="container">
        <div class="row align-items-center">

            <!-- HERO CONTENT -->
            <div class="col-lg-6">

                <div class="hero-content reveal">

                    <div class="hero-badge">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        AI-Powered Food Recommendations
                    </div>

                    <h1>
                        Your Food.
                        <br>
                        Your <span>SmartBite.</span>
                    </h1>

                    <p class="hero-text">
                        Discover personalized Indian recipes based on what you
                        love, what you have in your kitchen, your budget,
                        calories, cuisine and meal preferences.
                    </p>

                    <div class="hero-buttons">

                        <a href="register.php" class="primary-btn">
                            Find My Recipes
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#how-it-works" class="secondary-btn">
                            <i class="fa-solid fa-play"></i>
                            How It Works
                        </a>

                    </div>

                </div>

            </div>


            <!-- HERO VISUAL -->
            <div class="col-lg-6">

                <div class="hero-visual reveal">

                    <div class="hero-image-wrapper">

                        <!-- Indian food image -->
                        <img
                            src="assets/images/food/Chicken Biryani.jpg"
                            alt="Indian Biryani"
                            class="hero-image"
                        >

                    </div>


                    <!-- AI MATCH CARD -->
                    <div class="floating-card match">

                        <div class="d-flex align-items-center">

                            <div class="floating-icon">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </div>

                            <div>
                                <div class="small-label">
                                    AI Recipe Match
                                </div>

                                <strong>
                                    Vegetable Biryani
                                </strong>

                            </div>

                        </div>

                        <div class="match-number mt-1">
                            94% Match
                        </div>

                    </div>


                    <!-- INGREDIENT CARD -->
                    <div class="floating-card ingredient">

                        <div class="d-flex align-items-center">

                            <div class="floating-icon">
                                <i class="fa-solid fa-leaf"></i>
                            </div>

                            <div>
                                <div class="small-label">
                                    Based on your ingredients
                                </div>

                                <strong>
                                    Rice • Tomato • Onion
                                </strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</section>


<!-- =========================================================
     TRUST / HIGHLIGHTS
     ========================================================= -->

<section class="trust-bar">

    <div class="container">

        <div class="row g-4">

            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <i class="fa-solid fa-brain"></i>
                    AI Personalized
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <i class="fa-solid fa-bowl-food"></i>
                    Indian Recipes
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <i class="fa-solid fa-wallet"></i>
                    Budget Friendly
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <i class="fa-solid fa-seedling"></i>
                    Reduce Food Waste
                </div>
            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     HOW IT WORKS
     ========================================================= -->

<section class="section" id="how-it-works">

    <div class="container">

        <div class="section-heading reveal">

            <span class="section-tag">
                Simple & Smart
            </span>

            <h2>
                How SmartBite Works
            </h2>

            <p>
                Tell us what you like and what you have.
                SmartBite takes care of finding the right recipes for you.
            </p>

        </div>


        <div class="row g-4">

            <!-- STEP 1 -->
            <div class="col-md-3">

                <div class="step-card reveal">

                    <div class="step-number">
                        01
                    </div>

                    <h4>
                        Tell Us Your Preferences
                    </h4>

                    <p>
                        Select your diet, cuisine, meal type, budget,
                        calories and preferred spice level.
                    </p>

                    <div class="step-line"></div>

                </div>

            </div>


            <!-- STEP 2 -->
            <div class="col-md-3">

                <div class="step-card reveal">

                    <div class="step-number">
                        02
                    </div>

                    <h4>
                        Add Your Ingredients
                    </h4>

                    <p>
                        Enter the ingredients available in your kitchen
                        and let SmartBite find recipes you can actually make.
                    </p>

                    <div class="step-line"></div>

                </div>

            </div>


            <!-- STEP 3 -->
            <div class="col-md-3">

                <div class="step-card reveal">

                    <div class="step-number">
                        03
                    </div>

                    <h4>
                        AI Finds Your Match
                    </h4>

                    <p>
                        Our recommendation system compares your preferences
                        with recipes and ranks the best matches.
                    </p>

                    <div class="step-line"></div>

                </div>

            </div>


            <!-- STEP 4 -->
            <div class="col-md-3">

                <div class="step-card reveal">

                    <div class="step-number">
                        04
                    </div>

                    <h4>
                        Cook & Enjoy
                    </h4>

                    <p>
                        Explore your top recommendations, check the recipe
                        details and start cooking.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     FEATURES
     ========================================================= -->

<section class="section section-soft" id="features">

    <div class="container">

        <div class="section-heading reveal">

            <span class="section-tag">
                Why SmartBite
            </span>

            <h2>
                Food Recommendations Made For You
            </h2>

            <p>
                SmartBite combines your preferences, available ingredients
                and recipe information to make food discovery easier.
            </p>

        </div>


        <div class="row g-4">

            <!-- FEATURE 1 -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-box reveal">

                    <div class="feature-icon lavender">
                        <i class="fa-solid fa-brain"></i>
                    </div>

                    <h4>
                        AI-Powered Recommendations
                    </h4>

                    <p>
                        Get recipes ranked according to your personal food
                        preferences instead of simply browsing a huge list.
                    </p>

                </div>

            </div>


            <!-- FEATURE 2 -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-box reveal">

                    <div class="feature-icon mint">
                        <i class="fa-solid fa-kitchen-set"></i>
                    </div>

                    <h4>
                        Cook With What You Have
                    </h4>

                    <p>
                        Enter ingredients already available in your kitchen
                        and discover recipes that use them.
                    </p>

                </div>

            </div>


            <!-- FEATURE 3 -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-box reveal">

                    <div class="feature-icon lavender">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <h4>
                        Budget Friendly
                    </h4>

                    <p>
                        Set your food budget and discover recipes that fit
                        comfortably within what you want to spend.
                    </p>

                </div>

            </div>


            <!-- FEATURE 4 -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-box reveal">

                    <div class="feature-icon mint">
                        <i class="fa-solid fa-fire-flame-curved"></i>
                    </div>

                    <h4>
                        Calorie Preferences
                    </h4>

                    <p>
                        Find recipes according to your preferred calorie
                        range and make more informed food choices.
                    </p>

                </div>

            </div>


            <!-- FEATURE 5 -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-box reveal">

                    <div class="feature-icon lavender">
                        <i class="fa-solid fa-pepper-hot"></i>
                    </div>

                    <h4>
                        Your Spice Level
                    </h4>

                    <p>
                        From mild to spicy, choose the level that suits
                        your taste and receive better recommendations.
                    </p>

                </div>

            </div>


            <!-- FEATURE 6 -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-box reveal">

                    <div class="feature-icon mint">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <h4>
                        Favorites & Ratings
                    </h4>

                    <p>
                        Save recipes you love, rate your cooking experiences
                        and keep track of recipes you've discovered.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     COOK WITH WHAT I HAVE
     ========================================================= -->

<section class="section ingredient-section" id="ingredient-feature">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="ingredient-content reveal">

                    <span class="section-tag">
                        Our Special Feature
                    </span>

                    <h2>
                        What's In Your Kitchen?
                    </h2>

                    <p>
                        Don't know what to cook? Simply tell SmartBite
                        what ingredients you already have. We'll help you
                        discover delicious Indian recipes without making
                        another unnecessary grocery trip.
                    </p>

                    <ul class="ingredient-list">

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            Match recipes with your available ingredients
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            See which ingredients are missing
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            Get an ingredient match percentage
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            Reduce unnecessary food waste
                        </li>

                    </ul>

                    <a href="register.php" class="primary-btn">
                        Try Ingredient Search
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="ingredient-visual reveal">

                    <img
                        src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=900&q=85"
                        alt="Indian Samosas"
                        class="ingredient-main-image"
                    >


                    <div class="ingredient-result-card">

                        <div class="d-flex gap-12 align-items-center">

                            <img
                                src="https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=200&q=80"
                                alt="Indian rice dish"
                                class="mini-recipe-image"
                            >

                            <div>
                                <h6>
                                    Tomato Rice
                                </h6>

                                <small>
                                    South Indian
                                </small>

                                <br>

                                <span class="score">
                                    92% Match
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     POPULAR INDIAN RECIPES
     ========================================================= -->

<section class="section" id="recipes">

    <div class="container">

        <div class="section-heading reveal">

            <span class="section-tag">
                Indian Favorites
            </span>

            <h2>
                Discover Delicious Recipes
            </h2>

            <p>
                From comforting South Indian classics to flavorful
                Indian favorites, discover something made for your taste.
            </p>

        </div>


        <div class="row g-4">

            <!-- RECIPE 1 -->
            <div class="col-md-6 col-lg-3">

                <div class="recipe-card reveal">

                    <div class="recipe-image-wrapper">

                        <img
                            src="https://images.unsplash.com/photo-1668236543090-82eba5ee5976?auto=format&fit=crop&w=700&q=85"
                            alt="Masala Dosa"
                            class="recipe-image"
                        >

                        <span class="recipe-tag">
                            South Indian
                        </span>

                        <button class="favorite-btn"
                                onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>

                    </div>

                    <div class="recipe-content">

                        <h5>
                            Masala Dosa
                        </h5>

                        <p class="recipe-description">
                            Crispy dosa filled with flavorful spiced potato masala.
                        </p>

                        <div class="recipe-meta">

                            <span>
                                <i class="fa-solid fa-fire"></i>
                                280 kcal
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                25 min
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RECIPE 2 -->
            <div class="col-md-6 col-lg-3">

                <div class="recipe-card reveal">

                    <div class="recipe-image-wrapper">

                        <img
                            src="assets/images/food/Vegetable Dum Biryani.jpg"
                            alt="Vegetable Biryani"
                            class="recipe-image"
                        >

                        <span class="recipe-tag">
                            Indian
                        </span>

                        <button class="favorite-btn"
                                onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>

                    </div>

                    <div class="recipe-content">

                        <h5>
                            Vegetable Biryani
                        </h5>

                        <p class="recipe-description">
                            Fragrant basmati rice cooked with vegetables and aromatic spices.
                        </p>

                        <div class="recipe-meta">

                            <span>
                                <i class="fa-solid fa-fire"></i>
                                360 kcal
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                45 min
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RECIPE 3 -->
            <div class="col-md-6 col-lg-3">

                <div class="recipe-card reveal">

                    <div class="recipe-image-wrapper">

                        <img
                            src="https://images.unsplash.com/photo-1601050690117-94f5f6fa8bd7?auto=format&fit=crop&w=700&q=85"
                            alt="Samosa"
                            class="recipe-image"
                        >

                        <span class="recipe-tag">
                            Snack
                        </span>

                        <button class="favorite-btn"
                                onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>

                    </div>

                    <div class="recipe-content">

                        <h5>
                            Vegetable Samosa
                        </h5>

                        <p class="recipe-description">
                            Golden crispy pastry filled with spiced potato and peas.
                        </p>

                        <div class="recipe-meta">

                            <span>
                                <i class="fa-solid fa-fire"></i>
                                240 kcal
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                35 min
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RECIPE 4 -->
            <div class="col-md-6 col-lg-3">

                <div class="recipe-card reveal">

                    <div class="recipe-image-wrapper">

                        <img
                            src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=700&q=85"
                            alt="Paneer curry"
                            class="recipe-image"
                        >

                        <span class="recipe-tag">
                            Vegetarian
                        </span>

                        <button class="favorite-btn"
                                onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>

                    </div>

                    <div class="recipe-content">

                        <h5>
                            Paneer Curry
                        </h5>

                        <p class="recipe-description">
                            Soft paneer cooked in a creamy, aromatic Indian curry.
                        </p>

                        <div class="recipe-meta">

                            <span>
                                <i class="fa-solid fa-fire"></i>
                                320 kcal
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                30 min
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="text-center mt-5 reveal">

            <a href="login.php" class="secondary-btn">
                Explore More Recipes
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- =========================================================
     AI EXPLANATION
     ========================================================= -->

<section class="ai-section">

    <div class="container">

        <div class="ai-card reveal">

            <div class="ai-content">

                <span class="section-tag">
                    The Smart Part
                </span>

                <h2>
                    Recommendations That Understand You
                </h2>

                <p>
                    SmartBite uses a machine-learning recommendation system
                    to compare your food preferences and ingredients with
                    recipe information and identify the recipes that best
                    match your needs.
                </p>

                <div class="ai-points">

                    <div class="ai-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Personalized
                    </div>

                    <div class="ai-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Ingredient-based
                    </div>

                    <div class="ai-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Budget-aware
                    </div>

                    <div class="ai-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Calorie-aware
                    </div>

                </div>

                <a href="register.php" class="primary-btn">
                    Get Your Recommendations
                    <i class="fa-solid fa-sparkles"></i>
                </a>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     ABOUT / MISSION
     ========================================================= -->

<section class="section section-soft" id="about">

    <div class="container">

        <div class="row align-items-center justify-content-center">

            <div class="col-lg-8 text-center reveal">

                <span class="section-tag">
                    Our Mission
                </span>

                <h2 class="section-heading mb-3"
                    style="font-family:'Playfair Display',serif;
                           color:var(--purple-text);
                           font-size:42px;">
                    Making Everyday Food Decisions Smarter
                </h2>

                <p style="color:#756b7b;line-height:1.9;max-width:700px;margin:auto;">

                    We believe deciding what to cook should be simple.
                    SmartBite brings together your preferences, ingredients,
                    budget and food choices to help you discover meals that
                    actually fit your life.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     CTA
     ========================================================= -->

<section class="cta-section">

    <div class="container">

        <div class="cta-box reveal">

            <h2>
                Ready to Find Your SmartBite?
            </h2>

            <p>
                Tell us what you like. Tell us what you have.
                Let SmartBite find something delicious for you.
            </p>

            <a href="register.php" class="cta-btn">
                Start Your Food Journey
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

        <div class="row g-5">

            <!-- BRAND -->
            <div class="col-lg-5">

                <div class="footer-brand">

                    <div class="brand">

                        <img src="assets/images/logo.png"
                             alt="SmartBite Logo"
                             class="brand-logo"
                             onerror="this.style.display='none'">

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

                        <a href="#" aria-label="Twitter">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- PRODUCT -->
            <div class="col-6 col-lg-2">

                <h6 class="footer-title">
                    Product
                </h6>

                <ul class="footer-links">

                    <li>
                        <a href="#features">Features</a>
                    </li>

                    <li>
                        <a href="#recipes">Recipes</a>
                    </li>

                    <li>
                        <a href="#ingredient-feature">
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


            <!-- COMPANY -->
            <div class="col-6 col-lg-2">

                <h6 class="footer-title">
                    Company
                </h6>

                <ul class="footer-links">

                    <li>
                        <a href="#about">About Us</a>
                    </li>

                    <li>
                        <a href="#how-it-works">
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


            <!-- SUPPORT -->
            <div class="col-6 col-lg-3">

                <h6 class="footer-title">
                    Support
                </h6>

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

            © <span id="currentYear"></span> SmartBite.
            All rights reserved.

        </div>

    </div>

</footer>


<!-- =========================================================
     JAVASCRIPT
     ========================================================= -->




<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/app.js"></script>
    <script src="assets/js/smartbite-enhancements.js?v=1" defer></script>
</body>
</html>