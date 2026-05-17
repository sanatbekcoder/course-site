<?php

require_once "includes/auth.php";
require_once "config/database.php";

$userId = $_SESSION["user_id"];


/* UNSUBSCRIBE */

if (isset($_GET["unsubscribe"])) {

    $subjectId = (int) $_GET["unsubscribe"];

    $delete = $pdo->prepare(

        "DELETE FROM subscriptions

         WHERE user_id = ?
         AND subject_id = ?"

    );

    $delete->execute([
        $userId,
        $subjectId
    ]);

    header("Location: obuna.php");
    exit;

}


/* SUBSCRIPTIONS */

$sql = "

SELECT subjects.*

FROM subscriptions

INNER JOIN subjects
ON subscriptions.subject_id = subjects.id

WHERE subscriptions.user_id = ?

AND subjects.status = 'active'

ORDER BY subscriptions.id DESC

";

$stmt = $pdo->prepare($sql);

$stmt->execute([$userId]);

$subjects = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Mening obunalarim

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

        .container {

            inline-size: 1200px;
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

            padding: 40px;

            border-radius: 24px;

            margin-block-end: 30px;

            box-shadow:
                0 15px 35px rgba(37, 99, 235, 0.25);

        }

        .hero h1 {

            font-size: 40px;

            margin-block-end: 10px;

        }

        .hero p {

            opacity: 0.95;

            line-height: 1.7;

            font-size: 17px;

        }

        /* GRID */

        .grid {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(320px, 1fr));

            gap: 25px;

        }

        /* CARD */

        .card {

            background: white;

            padding: 30px;

            border-radius: 24px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

            transition: 0.3s;

        }

        .card:hover {

            transform: translateY(-6px);

            box-shadow:
                0 20px 35px rgba(37, 99, 235, 0.12);

        }

        .card h2 {

            font-size: 28px;

            margin-block-end: 15px;

            color: #111827;

        }

        .info {

            color: #6b7280;

            margin-block-end: 12px;

            line-height: 1.7;

        }

        /* BUTTONS */

        .buttons {

            display: flex;

            gap: 12px;

            flex-wrap: wrap;

            margin-block-start: 25px;

        }

        .btn {

            display: inline-block;

            padding: 12px 18px;

            border-radius: 14px;

            font-weight: 700;

            text-decoration: none;

            transition: 0.3s;

        }

        .detail-btn {

            background: #dbeafe;

            color: #2563eb;

        }

        .detail-btn:hover {

            background: #2563eb;

            color: white;

        }

        .unsubscribe-btn {

            background: #fee2e2;

            color: #dc2626;

        }

        .unsubscribe-btn:hover {

            background: #dc2626;

            color: white;

        }

        /* EMPTY */

        .empty {

            background: white;

            padding: 45px;

            border-radius: 24px;

            text-align: center;

            color: #6b7280;

            font-size: 18px;

            border: 1px solid #e5e7eb;

        }
    </style>

</head>

<body>

    <?php include "includes/header.php"; ?>


    <div class="container">


        <!-- HERO -->

        <div class="hero">

            <h1>

                📚 Mening obunalarim

            </h1>

            <p>

                Siz obuna bo‘lgan kurslar ro‘yxati.

            </p>

        </div>


        <!-- COURSES -->

        <?php if ($subjects): ?>

            <div class="grid">

                <?php foreach ($subjects as $subject): ?>

                    <div class="card">

                        <h2>

                            <?= htmlspecialchars($subject["title"]) ?>

                        </h2>


                        <div class="info">

                            👨‍🏫
                            O‘qituvchi:
                            <?= htmlspecialchars($subject["teacher"]) ?>

                        </div>


                        <div class="info">

                            💰
                            Narxi:
                            <?= htmlspecialchars($subject["price"]) ?>

                        </div>


                        <div class="info">

                            🕒
                            Davomiyligi:
                            <?= htmlspecialchars($subject["duration"]) ?>

                        </div>


                        <div class="buttons">

                            <a href="subject.php?id=<?= $subject["id"] ?>" class="btn detail-btn">

                                Batafsil ko‘rish

                            </a>


                            <a href="?unsubscribe=<?= $subject["id"] ?>" class="btn unsubscribe-btn" onclick="return confirm(
'Obunani bekor qilmoqchimisiz?'
)">

                                Obunani bekor qilish

                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty">

                Siz hali hech qaysi kursga obuna bo‘lmagansiz 😔

            </div>

        <?php endif; ?>

    </div>

</body>

</html>