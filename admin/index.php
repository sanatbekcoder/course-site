<?php

require_once "auth.php";
require_once "../config/database.php";


/* STATS */

$usersCount = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$subjectsCount = $pdo->query(
    "SELECT COUNT(*) FROM subjects"
)->fetchColumn();

$activeSubjects = $pdo->query(
    "SELECT COUNT(*) FROM subjects
     WHERE status = 'active'"
)->fetchColumn();

$blockedUsers = $pdo->query(
    "SELECT COUNT(*) FROM users
     WHERE status = 'blocked'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Admin Panel | KursInfo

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

        }

        a {
            text-decoration: none;
        }

        .container {

            inline-size: 1300px;
            max-inline-size: 95%;

            margin: 40px auto;

        }

        /* HERO */

        .hero {

            background:
                linear-gradient(135deg,
                    #2563eb,
                    #38bdf8);

            color: white;

            padding: 45px;

            border-radius: 28px;

            margin-block-end: 35px;

            box-shadow:
                0 15px 35px rgba(37, 99, 235, 0.25);

        }

        .hero h1 {

            font-size: 42px;

            margin-block-end: 12px;

        }

        .hero p {

            font-size: 18px;

            opacity: 0.95;

            line-height: 1.7;

        }

        /* STATS */

        .stats-grid {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(260px, 1fr));

            gap: 25px;

            margin-block-end: 35px;

        }

        .stat-card {

            background: white;

            padding: 30px;

            border-radius: 24px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

            transition: 0.3s;

        }

        .stat-card:hover {

            transform: translateY(-6px);

            box-shadow:
                0 20px 35px rgba(37, 99, 235, 0.12);

        }

        .stat-icon {

            font-size: 42px;

            margin-block-end: 18px;

        }

        .stat-number {

            font-size: 40px;

            font-weight: 700;

            color: #2563eb;

            margin-block-end: 10px;

        }

        .stat-title {

            color: #6b7280;

            font-size: 17px;

        }

        /* MENU */

        .menu-grid {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(320px, 1fr));

            gap: 25px;

        }

        .menu-card {

            background: white;

            padding: 35px;

            border-radius: 24px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

            transition: 0.3s;

        }

        .menu-card:hover {

            transform: translateY(-6px);

            box-shadow:
                0 20px 35px rgba(37, 99, 235, 0.12);

        }

        .menu-icon {

            inline-size: 75px;
            block-size: 75px;

            border-radius: 20px;

            background: #dbeafe;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 34px;

            margin-block-end: 20px;

        }

        .menu-card h2 {

            font-size: 28px;

            margin-block-end: 15px;

            color: #111827;

        }

        .menu-card p {

            color: #6b7280;

            line-height: 1.7;

            margin-block-end: 25px;

        }

        .menu-btn {

            display: inline-block;

            padding: 14px 20px;

            border-radius: 14px;

            background: #2563eb;

            color: white;

            font-weight: 700;

            transition: 0.3s;

        }

        .menu-btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        @media(max-inline-size:768px) {

            .hero {

                padding: 35px 25px;

            }

            .hero h1 {

                font-size: 34px;

            }

        }
    </style>

</head>

<body>

    <?php include "header.php"; ?>


    <div class="container">


        <!-- HERO -->

        <div class="hero">

            <h1>

                👑 Admin Panel

            </h1>

            <p>

                KursInfo tizimini boshqarish,
                foydalanuvchilar va kurslarni
                nazorat qilish paneli.

            </p>

        </div>


        <!-- STATS -->

        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon">

                    👥

                </div>

                <div class="stat-number">

                    <?= $usersCount ?>

                </div>

                <div class="stat-title">

                    Foydalanuvchilar

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">

                    📚

                </div>

                <div class="stat-number">

                    <?= $subjectsCount ?>

                </div>

                <div class="stat-title">

                    Jami kurslar

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">

                    ✅

                </div>

                <div class="stat-number">

                    <?= $activeSubjects ?>

                </div>

                <div class="stat-title">

                    Active kurslar

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">

                    🚫

                </div>

                <div class="stat-number">

                    <?= $blockedUsers ?>

                </div>

                <div class="stat-title">

                    Block foydalanuvchilar

                </div>

            </div>

        </div>


        <!-- MENU -->

        <div class="menu-grid">


            <div class="menu-card">

                <div class="menu-icon">

                    👥

                </div>

                <h2>

                    Foydalanuvchilar

                </h2>

                <p>

                    Userlarni ko‘rish,
                    tahrirlash va
                    block/unblock qilish.

                </p>

                <a href="users.php" class="menu-btn">

                    Boshqarish

                </a>

            </div>



            <div class="menu-card">

                <div class="menu-icon">

                    📚

                </div>

                <h2>

                    Kurslar

                </h2>

                <p>

                    Kurslarni qo‘shish,
                    tahrirlash,
                    active/inactive qilish
                    va o‘chirish.

                </p>

                <a href="subjects.php" class="menu-btn">

                    Kurslarni boshqarish

                </a>

            </div>


        </div>

    </div>

</body>

</html>