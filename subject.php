<?php

require_once "includes/auth.php";
require_once "config/database.php";


/* SUBJECT */

if (!isset($_GET["id"])) {

    die("Kurs topilmadi");

}

$id = (int) $_GET["id"];

$userId = $_SESSION["user_id"];


/* SUBJECT QUERY */

$sql = "SELECT * FROM subjects
        WHERE id = ?
        AND status = 'active'";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$subject = $stmt->fetch();

if (!$subject) {

    die("Kurs topilmadi");

}


/* CHECK SUBSCRIPTION */

$check = $pdo->prepare(
    "SELECT id FROM subscriptions

     WHERE user_id = ?
     AND subject_id = ?"
);

$check->execute([
    $userId,
    $id
]);

$isSubscribed = $check->fetch();


/* SUBSCRIBE */

if (
    isset($_POST["subscribe"]) &&
    !$isSubscribed
) {

    $insert = $pdo->prepare(
        "INSERT INTO subscriptions
        (user_id, subject_id)

        VALUES (?, ?)"
    );

    $insert->execute([
        $userId,
        $id
    ]);

    header(
        "Location: subject.php?id=" . $id
    );

    exit;

}

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        <?= htmlspecialchars($subject["title"]) ?>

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

            inline-size: 1000px;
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

            margin-block-end: 30px;

            box-shadow:
                0 15px 35px rgba(37, 99, 235, 0.25);

        }

        .hero h1 {

            font-size: 42px;

            margin-block-end: 15px;

            line-height: 1.3;

        }

        .hero p {

            line-height: 1.8;

            opacity: 0.95;

            font-size: 17px;

        }

        .meta {

            display: flex;

            flex-wrap: wrap;

            gap: 15px;

            margin-block-start: 25px;

        }

        .meta-box {

            background:
                rgba(255, 255, 255, 0.18);

            backdrop-filter: blur(10px);

            padding: 12px 18px;

            border-radius: 14px;

            font-size: 15px;

            font-weight: 600;

        }

        /* INFO GRID */

        .info-grid {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));

            gap: 20px;

            margin-block-end: 25px;

        }

        .info-card {

            background: white;

            padding: 25px;

            border-radius: 20px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.04);

        }

        .info-card h3 {

            color: #2563eb;

            margin-block-end: 12px;

            font-size: 18px;

        }

        .info-card p {

            color: #6b7280;

            line-height: 1.7;

        }

        /* CONTENT */

        .content-card {

            background: white;

            border-radius: 24px;

            padding: 35px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

        }

        .content-card h2 {

            font-size: 28px;

            margin-block-end: 20px;

            color: #111827;

        }

        .description {

            line-height: 2;

            color: #4b5563;

            font-size: 16px;

        }

        /* ACTIONS */

        .actions {

            display: flex;

            gap: 15px;

            flex-wrap: wrap;

            align-items: center;

            margin-block-start: 30px;

        }

        .btn {

            display: inline-block;

            padding: 14px 22px;

            border-radius: 16px;

            font-weight: 700;

            border: none;

            cursor: pointer;

            transition: 0.3s;

            font-size: 15px;

        }

        .back-btn {

            background: #dbeafe;

            color: #2563eb;

        }

        .back-btn:hover {

            background: #2563eb;

            color: white;

        }

        .subscribe-btn {

            background: #2563eb;

            color: white;

        }

        .subscribe-btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        .subscribed {

            background: #dcfce7;

            color: #16a34a;

            padding: 14px 22px;

            border-radius: 16px;

            font-weight: 700;

        }

        @media(max-inline-size:768px) {

            .hero {

                padding: 35px 25px;

            }

            .hero h1 {

                font-size: 32px;

            }

        }
    </style>

</head>

<body>

    <?php include "includes/header.php"; ?>


    <div class="container">


        <!-- HERO -->

        <div class="hero">

            <h1>

                📘
                <?= htmlspecialchars($subject["title"]) ?>

            </h1>

            <p>

                Kurs haqida to‘liq ma’lumot,
                tavsif va o‘qituvchi ma’lumotlari.

            </p>


            <div class="meta">

                <div class="meta-box">

                    👨‍🏫
                    <?= htmlspecialchars($subject["teacher"]) ?>

                </div>

                <div class="meta-box">

                    💰
                    <?= htmlspecialchars($subject["price"]) ?>

                </div>

                <div class="meta-box">

                    🕒
                    <?= htmlspecialchars($subject["duration"]) ?>

                </div>

            </div>

        </div>


        <!-- INFO -->

        <div class="info-grid">

            <div class="info-card">

                <h3>

                    📖 Kurs turi

                </h3>

                <p>

                    Professional online kurs

                </p>

            </div>


            <div class="info-card">

                <h3>

                    🧑‍🎓 O‘quvchilar

                </h3>

                <p>

                    Barcha o‘rganuvchilar uchun

                </p>

            </div>


            <div class="info-card">

                <h3>

                    🕒 Kurs davomiyligi

                </h3>

                <p>

                    <?= htmlspecialchars($subject["duration"]) ?>

                </p>

            </div>

        </div>


        <!-- DESCRIPTION -->

        <div class="content-card">

            <h2>

                📄 Kurs tavsifi

            </h2>

            <div class="description">

                <?= nl2br(
                    htmlspecialchars(
                        $subject["description"]
                    )
                ) ?>

            </div>


            <!-- ACTIONS -->

            <div class="actions">

                <a href="dashboard.php" class="btn back-btn">

                    ← Orqaga

                </a>


                <?php if ($isSubscribed): ?>

                    <div class="subscribed">

                        ✅ Siz obuna bo‘lgansiz

                    </div>

                <?php else: ?>

                    <form method="POST">

                        <button type="submit" name="subscribe" class="btn subscribe-btn">

                            Obuna bo‘lish

                        </button>

                    </form>

                <?php endif; ?>

            </div>

        </div>

    </div>

</body>

</html>