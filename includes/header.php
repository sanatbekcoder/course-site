<?php

if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        KursInfo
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

        /* NAVBAR */

        .navbar {

            inline-size: 100%;

            padding: 18px 8%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            background: white;

            border-block-end: 1px solid #e5e7eb;

            position: sticky;
            inset-block-start: 0;

            z-index: 1000;

        }

        .logo {

            font-size: 28px;
            font-weight: 700;

            color: #2563eb;

        }

        .nav-links {

            display: flex;
            align-items: center;

            gap: 15px;

            flex-wrap: wrap;

        }

        .nav-links a {

            color: #374151;

            font-weight: 600;

            transition: 0.3s;

            padding: 10px 14px;

            border-radius: 10px;

        }

        .nav-links a:hover {

            background: #dbeafe;

            color: #2563eb;

        }

        .logout-btn {

            background: #2563eb;

            color: white !important;

        }

        .logout-btn:hover {

            background: #1d4ed8 !important;

            color: white !important;

        }

        .user-box {

            background: #eff6ff;

            color: #2563eb;

            padding: 10px 16px;

            border-radius: 12px;

            font-weight: 700;

        }

        .container {

            inline-size: 1200px;
            max-inline-size: 95%;

            margin: 40px auto;

        }

        @media(max-inline-size:768px) {

            .navbar {

                flex-direction: column;

                gap: 15px;

            }

            .nav-links {

                justify-content: center;

            }

        }
    </style>

</head>

<body>


    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="logo">

            📘 KursInfo

        </div>

        <div class="nav-links">

            <a href="dashboard.php">

                Bosh sahifa

            </a>

            <a href="obuna.php">

                Obunalar

            </a>

            <a href="profile.php">

                Profil

            </a>


            <a href="logout.php" class="logout-btn">

                Chiqish

            </a>

        </div>

    </nav>


    <div class="container"></div>