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

        /* NAVBAR */

        .admin-navbar {

            inline-size: 100%;

            background: white;

            border-block-end: 1px solid #e5e7eb;

            padding: 18px 8%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            position: sticky;
            inset-block-start: 0;

            z-index: 1000;

            box-shadow:
                0 4px 15px rgba(0, 0, 0, 0.03);

        }

        .admin-logo {

            font-size: 28px;

            font-weight: 700;

            color: #2563eb;

        }

        .admin-logo span {

            color: #111827;

        }

        /* MENU */

        .admin-menu {

            display: flex;

            align-items: center;

            gap: 14px;

            flex-wrap: wrap;

        }

        .admin-menu a {

            padding: 12px 16px;

            border-radius: 12px;

            color: #374151;

            font-weight: 700;

            transition: 0.3s;

        }

        .admin-menu a:hover {

            background: #dbeafe;

            color: #2563eb;

        }

        /* ACTIVE */

        .active-link {

            background: #2563eb;

            color: white !important;

        }

        .active-link:hover {

            background: #1d4ed8 !important;

            color: white !important;

        }

        /* ADMIN BOX */

        .admin-user {

            background: #eff6ff;

            color: #2563eb;

            padding: 10px 16px;

            border-radius: 14px;

            font-weight: 700;

        }

        /* LOGOUT */

        .logout-btn {

            background: #fee2e2;

            color: #dc2626 !important;

        }

        .logout-btn:hover {

            background: #dc2626 !important;

            color: white !important;

        }

        /* CONTAINER */

        .container {

            inline-size: 1300px;
            max-inline-size: 95%;

            margin: 40px auto;

        }

        @media(max-inline-size:950px) {

            .admin-navbar {

                flex-direction: column;

                gap: 18px;

            }

            .admin-menu {

                justify-content: center;

            }

        }
    </style>

</head>

<body>


    <!-- NAVBAR -->

    <nav class="admin-navbar">

        <div class="admin-logo">

            👑 <span>KursInfo Admin</span>

        </div>


        <div class="admin-menu">

            <a href="index.php" class="<?=
                basename($_SERVER['PHP_SELF']) ==
                'index.php'
                ? 'active-link'
                : ''
                ?>">

                Dashboard

            </a>


            <a href="users.php" class="<?=
                basename($_SERVER['PHP_SELF']) ==
                'users.php'
                ? 'active-link'
                : ''
                ?>">

                Foydalanuvchilar

            </a>


            <a href="subjects.php" class="<?=
                basename($_SERVER['PHP_SELF']) ==
                'subjects.php'
                ? 'active-link'
                : ''
                ?>">

                Kurslar

            </a>
            <a href="../logout.php" class="logout-btn">

                Chiqish

            </a>

        </div>

    </nav>


    <div class="container">