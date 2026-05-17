<?php
require_once "config/database.php";
session_start();

if (isset($_SESSION["user"])) {

    header("Location: dashboard.php");
    exit;

}
$subjectsCount = $pdo->query(
    "SELECT COUNT(*) FROM subjects"
)->fetchColumn();

$usersCount = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Kurs Fanlari Platformasi
    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f9ff;
            color: #111827;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {

            inline-size: 100%;
            padding: 20px 8%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            background: rgba(255, 255, 255, 0.9);

            backdrop-filter: blur(10px);

            position: sticky;
            inset-block-start: 0;

            z-index: 1000;

            border-block-end: 1px solid #e5e7eb;

        }

        .logo {

            font-size: 28px;
            font-weight: 700;

            color: #2563eb;

        }

        .nav-buttons {

            display: flex;
            gap: 12px;

        }

        .nav-buttons a {

            padding: 12px 22px;

            border-radius: 12px;

            font-weight: 600;

            transition: 0.3s;

        }

        .login-btn {

            background: #2563eb;
            color: white;

        }

        .login-btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        .register-btn {

            background: white;
            color: #2563eb;

            border: 2px solid #2563eb;

        }

        .register-btn:hover {

            background: #2563eb;
            color: white;

            transform: translateY(-2px);

        }

        /* HERO */

        .hero {

            min-block-size: 90vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 50px 8%;

            position: relative;

        }

        .hero::before {

            content: "";

            position: absolute;

            inline-size: 500px;
            block-size: 500px;

            background: #60a5fa;

            border-radius: 50%;

            inset-block-start: -150px;
            inset-inline-end: -150px;

            opacity: 0.15;

            filter: blur(80px);

        }

        .hero::after {

            content: "";

            position: absolute;

            inline-size: 400px;
            block-size: 400px;

            background: #2563eb;

            border-radius: 50%;

            inset-block-end: -150px;
            inset-inline-start: -150px;

            opacity: 0.12;

            filter: blur(80px);

        }

        .hero-content {

            max-inline-size: 850px;

            text-align: center;

            position: relative;

            z-index: 2;

        }

        .hero h1 {

            font-size: 64px;

            line-height: 1.2;

            margin-block-end: 25px;

            font-weight: 800;

        }

        .gradient {

            background: linear-gradient(90deg,
                    #2563eb,
                    #38bdf8);

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

        }

        .hero p {

            font-size: 21px;

            color: #4b5563;

            line-height: 1.8;

            margin-block-end: 40px;

        }

        .hero-buttons {

            display: flex;
            justify-content: center;

            gap: 15px;

            flex-wrap: wrap;

        }

        .hero-buttons a {

            padding: 16px 30px;

            border-radius: 14px;

            font-size: 16px;
            font-weight: 700;

            transition: 0.3s;

        }

        .start-btn {

            background: #2563eb;
            color: white;

            box-shadow:
                0 10px 25px rgba(37, 99, 235, 0.3);

        }

        .start-btn:hover {

            transform: translateY(-3px);

            background: #1d4ed8;

        }

        .about-btn {

            background: white;

            color: #2563eb;

            border: 2px solid #dbeafe;

        }

        .about-btn:hover {

            border-color: #2563eb;

            transform: translateY(-3px);

        }

        /* FEATURES */

        .features-section {

            padding: 40px 8% 80px;

        }

        .section-title {

            text-align: center;

            font-size: 38px;

            margin-block-end: 50px;

            font-weight: 800;

        }

        .features {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(280px, 1fr));

            gap: 25px;

        }

        .card {

            background: white;

            border-radius: 24px;

            padding: 35px;

            transition: 0.3s;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.05);

        }

        .card:hover {

            transform: translateY(-8px);

            box-shadow:
                0 20px 40px rgba(37, 99, 235, 0.12);

        }

        .icon {

            inline-size: 65px;
            block-size: 65px;

            border-radius: 18px;

            background: #dbeafe;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 28px;

            margin-block-end: 20px;

        }

        .card h3 {

            margin-block-end: 15px;

            font-size: 24px;

            color: #111827;

        }

        .card p {

            color: #6b7280;

            line-height: 1.7;

        }

        /* STATS */

        .stats {

            inline-size: 100%;

            padding: 70px 8%;

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));

            gap: 25px;

        }

        .stat-box {

            background: white;

            padding: 35px;

            border-radius: 24px;

            text-align: center;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

        }

        .stat-box h2 {

            font-size: 42px;

            color: #2563eb;

            margin-block-end: 10px;

        }

        .stat-box p {

            color: #6b7280;

            font-size: 18px;

        }

        /* FOOTER */

        footer {

            margin-block-start: 40px;

            background: white;

            padding: 30px;

            text-align: center;

            color: #6b7280;

            border-block-start: 1px solid #e5e7eb;

        }

        /* RESPONSIVE */

        @media(max-inline-size:768px) {

            .hero h1 {

                font-size: 42px;

            }

            .hero p {

                font-size: 18px;

            }

            .navbar {

                flex-direction: column;

                gap: 15px;

            }

        }
    </style>

</head>

<body>


    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="logo">

            📘 Kurslar

        </div>

        <div class="nav-buttons">

            <a href="login.php" class="login-btn">

                Kirish

            </a>

            <a href="register.php" class="register-btn">

                Ro‘yxatdan o‘tish

            </a>

        </div>

    </nav>



    <!-- HERO -->

    <section class="hero">

        <div class="hero-content">

            <h1>

                Zamonaviy

                <span class="gradient">

                    Kurs Platformasi

                </span>

            </h1>

            <p>

                Kurs fanlari haqida ma’lumot olish,
                fanlarni ko‘rish va o‘quv tizimini
                zamonaviy platforma orqali boshqarish imkoniyati.

            </p>

            <div class="hero-buttons">

                <a href="register.php" class="start-btn">

                    Boshlash

                </a>

                <a href="login.php" class="about-btn">

                    Akkauntga kirish

                </a>

            </div>

        </div>

    </section>



    <!-- FEATURES -->

    <section class="features-section">

        <h2 class="section-title">

            Platforma Imkoniyatlari

        </h2>

        <div class="features">


            <div class="card">

                <div class="icon">

                    📚

                </div>

                <h3>

                    Fanlar

                </h3>

                <p>

                    Kurs fanlari haqida
                    to‘liq va qulay ma’lumotlarni
                    ko‘rish imkoniyati.

                </p>

            </div>



            <div class="card">

                <div class="icon">

                    👤

                </div>

                <h3>

                    Foydalanuvchi Profili

                </h3>

                <p>

                    Profilni boshqarish,
                    username va parolni
                    xavfsiz o‘zgartirish imkoniyati.

                </p>

            </div>



            <div class="card">

                <div class="icon">

                    🔒

                </div>

                <h3>

                    Xavfsiz Tizim

                </h3>

                <p>

                    Login va autentifikatsiya
                    tizimi bilan himoyalangan platforma.

                </p>

            </div>

        </div>

    </section>



    <!-- STATS -->

    <section class="stats">

        <div class="stat-box">

            <h2>

                <?= $subjectsCount ?>+

            </h2>

            <p>

                Kurs Fanlari

            </p>

        </div>


        <div class="stat-box">

            <h2>

                <?= $usersCount ?>+

            </h2>

            <p>

                Foydalanuvchilar

            </p>

        </div>


        <div class="stat-box">

            <h2>

                24/7

            </h2>

            <p>

                Platforma Ishlashi

            </p>

        </div>

    </section>



    <!-- FOOTER -->

    <footer>

        © <?= date("Y") ?>

        KursInfo Tizimi |

        Barcha huquqlar himoyalangan

    </footer>

</body>

</html>