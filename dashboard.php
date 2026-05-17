<?php

require_once "includes/auth.php";
require_once "config/database.php";


/* SEARCH */

$search = "";

$userId = $_SESSION["user_id"];


if (isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    $sql = "

    SELECT *

    FROM subjects

    WHERE status = 'active'

    AND (

        title LIKE ?
        OR teacher LIKE ?

    )

    ORDER BY id DESC

    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "%$search%",
        "%$search%"
    ]);

} else {

    $sql = "

    SELECT *

    FROM subjects

    WHERE status = 'active'

    ORDER BY id DESC

    ";

    $stmt = $pdo->query($sql);

}

$subjects = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Dashboard | KursInfo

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

        /* WELCOME */

        .welcome-box {

            background:
                linear-gradient(135deg,
                    #2563eb,
                    #38bdf8);

            color: white;

            padding: 40px;

            border-radius: 24px;

            margin-block-end: 35px;

            box-shadow:
                0 15px 35px rgba(37, 99, 235, 0.25);

        }

        .welcome-box h1 {

            font-size: 38px;

            margin-block-end: 10px;

        }

        .welcome-box p {

            font-size: 18px;

            opacity: 0.95;

            line-height: 1.7;

        }

        /* SEARCH */

        .search-box {

            background: white;

            padding: 25px;

            border-radius: 20px;

            margin-block-end: 35px;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

        }

        .search-form {

            display: flex;

            gap: 15px;

            flex-wrap: wrap;

        }

        .search-form input {

            flex: 1;

            min-inline-size: 250px;

            padding: 14px 16px;

            border-radius: 14px;

            border: 1px solid #cbd5e1;

            outline: none;

            font-size: 15px;

        }

        .search-form input:focus {

            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);

        }

        .search-form button {

            padding: 14px 25px;

            border: none;

            border-radius: 14px;

            background: #2563eb;

            color: white;

            font-weight: 700;

            cursor: pointer;

            transition: 0.3s;

        }

        .search-form button:hover {

            background: #1d4ed8;

        }

        /* SUBJECTS */

        .subjects-grid {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(320px, 1fr));

            gap: 25px;

        }

        .subject-card {

            background: white;

            border-radius: 24px;

            padding: 30px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

            transition: 0.3s;

        }

        .subject-card:hover {

            transform: translateY(-6px);

            box-shadow:
                0 20px 35px rgba(37, 99, 235, 0.12);

        }

        .subject-title {

            font-size: 28px;

            color: #111827;

            margin-block-end: 15px;

        }

        .subject-info {

            color: #6b7280;

            margin-block-end: 10px;

            line-height: 1.7;

        }

        .description {

            margin-block-start: 15px;

            color: #4b5563;

            line-height: 1.8;

        }

        /* BADGE */

        .subscribed-badge {

            display: inline-block;

            background: #dcfce7;

            color: #16a34a;

            padding: 8px 14px;

            border-radius: 999px;

            font-size: 13px;

            font-weight: 700;

            margin-block-end: 18px;

        }

        /* BUTTONS */

        .buttons {

            display: flex;

            gap: 12px;

            flex-wrap: wrap;

            margin-block-start: 25px;

        }

        .btn {

            padding: 12px 18px;

            border-radius: 12px;

            font-weight: 700;

            transition: 0.3s;

            display: inline-block;

            text-decoration: none;

        }

        .detail-btn {

            background: #dbeafe;

            color: #2563eb;

        }

        .detail-btn:hover {

            background: #2563eb;

            color: white;

        }

        .subscribe-btn {

            background: #2563eb;

            color: white;

        }

        .subscribe-btn:hover {

            background: #1d4ed8;

        }

        .empty-box {

            background: white;

            padding: 40px;

            border-radius: 20px;

            text-align: center;

            color: #6b7280;

            font-size: 18px;

            border: 1px solid #e5e7eb;

        }
    </style>

</head>

<body>

    <?php include "includes/header.php"; ?>


    <!-- WELCOME -->

    <div class="welcome-box">

        <h1>

            Xush kelibsiz,
            <?= htmlspecialchars($_SESSION["user"]) ?> 👋

        </h1>

        <p>

            Kurslarni ko‘ring,
            qidiring va o‘zingizga mos
            kurslarga obuna bo‘ling.

        </p>

    </div>


    <!-- SEARCH -->

    <div class="search-box">

        <form method="GET" class="search-form">

            <input type="text" name="search" placeholder="Kurs yoki o‘qituvchi qidiring..."
                value="<?= htmlspecialchars($search) ?>">

            <button type="submit">

                Qidirish

            </button>

        </form>

    </div>


    <!-- SUBJECTS -->

    <?php if ($subjects): ?>

        <div class="subjects-grid">

            <?php foreach ($subjects as $subject): ?>


                <?php

                $check = $pdo->prepare(

                    "SELECT id FROM subscriptions

                 WHERE user_id = ?
                 AND subject_id = ?"

                );

                $check->execute([
                    $userId,
                    $subject["id"]
                ]);

                $isSubscribed = $check->fetch();

                ?>


                <div class="subject-card">


                    <?php if ($isSubscribed): ?>

                        <div class="subscribed-badge">

                            ✅ Obuna bo‘lgansiz

                        </div>

                    <?php endif; ?>


                    <h2 class="subject-title">

                        <?= htmlspecialchars($subject["title"]) ?>

                    </h2>


                    <div class="subject-info">

                        👨‍🏫
                        O‘qituvchi:
                        <?= htmlspecialchars($subject["teacher"]) ?>

                    </div>


                    <div class="subject-info">

                        💰
                        Narxi:
                        <?= htmlspecialchars($subject["price"]) ?>

                    </div>


                    <div class="subject-info">

                        🕒
                        Davomiyligi:
                        <?= htmlspecialchars($subject["duration"]) ?>

                    </div>


                    <div class="description">

                        <?= mb_strimwidth(

                            htmlspecialchars(
                                $subject["description"]
                            ),

                            0,
                            120,
                            "..."

                        ) ?>

                    </div>


                    <div class="buttons">

                        <a href="subject.php?id=<?= $subject["id"] ?>" class="btn detail-btn">

                            Batafsil ko‘rish

                        </a>


                        <?php if (!$isSubscribed): ?>

                            <a href="subject.php?id=<?= $subject["id"] ?>" class="btn subscribe-btn">

                                Obuna bo‘lish

                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-box">

            Hech qanday kurs topilmadi 😔

        </div>

    <?php endif; ?>


    <?php include "includes/footer.php"; ?>

</body>

</html>