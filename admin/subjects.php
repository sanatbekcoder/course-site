<?php

require_once "auth.php";
require_once "../config/database.php";


/* STATUS TOGGLE */

if (isset($_GET["toggle"])) {

    $id = (int) $_GET["toggle"];

    $getSubject = $pdo->prepare(
        "SELECT * FROM subjects
         WHERE id = ?"
    );

    $getSubject->execute([$id]);

    $subject = $getSubject->fetch();

    if ($subject) {

        $newStatus =
            $subject["status"] == "active"
            ? "inactive"
            : "active";

        $update = $pdo->prepare(
            "UPDATE subjects
             SET status = ?
             WHERE id = ?"
        );

        $update->execute([
            $newStatus,
            $id
        ]);

    }

    header("Location: subjects.php");
    exit;

}


/* SUBJECTS */

$sql = "SELECT * FROM subjects
        ORDER BY id DESC";

$stmt = $pdo->query($sql);

$subjects = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Kurslar | Admin Panel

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

        /* PAGE HEADER */

        .page-header {

            background:
                linear-gradient(135deg,
                    #2563eb,
                    #38bdf8);

            color: white;

            padding: 35px;

            border-radius: 24px;

            margin-block-end: 30px;

            box-shadow:
                0 15px 35px rgba(37, 99, 235, 0.2);

        }

        .page-header h1 {

            font-size: 38px;

            margin-block-end: 10px;

        }

        .page-header p {

            opacity: 0.95;

            font-size: 17px;

        }

        /* TOP BAR */

        .top-bar {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;

            margin-block-end: 25px;

            flex-wrap: wrap;

        }

        .search-box {

            flex: 1;

        }

        .search-box input {

            inline-size: 100%;

            padding: 15px 18px;

            border-radius: 16px;

            border: 1px solid #cbd5e1;

            outline: none;

            font-size: 15px;

        }

        .search-box input:focus {

            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);

        }

        .add-btn {

            background: #2563eb;

            color: white;

            padding: 15px 22px;

            border-radius: 16px;

            font-weight: 700;

            transition: 0.3s;

        }

        .add-btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        /* GRID */

        .subjects-grid {

            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(320px, 1fr));

            gap: 25px;

        }

        /* CARD */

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

        .subject-card h2 {

            font-size: 28px;

            margin-block-end: 18px;

            color: #111827;

        }

        .subject-info {

            color: #6b7280;

            margin-block-end: 12px;

            line-height: 1.7;

            font-size: 15px;

        }

        .description {

            margin-block-start: 18px;

            color: #4b5563;

            line-height: 1.8;

        }

        /* STATUS */

        .status {

            display: inline-block;

            padding: 8px 14px;

            border-radius: 999px;

            font-size: 13px;

            font-weight: 700;

            margin-block-end: 18px;

        }

        .active-status {

            background: #dcfce7;

            color: #16a34a;

        }

        .inactive-status {

            background: #fee2e2;

            color: #dc2626;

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

            border-radius: 14px;

            font-size: 14px;

            font-weight: 700;

            transition: 0.3s;

        }

        .edit-btn {

            background: #dbeafe;

            color: #2563eb;

        }

        .edit-btn:hover {

            background: #2563eb;

            color: white;

        }

        .delete-btn {

            background: #fee2e2;

            color: #dc2626;

        }

        .delete-btn:hover {

            background: #dc2626;

            color: white;

        }

        .active-btn {

            background: #dcfce7;

            color: #16a34a;

        }

        .active-btn:hover {

            background: #16a34a;

            color: white;

        }

        .inactive-btn {

            background: #fef3c7;

            color: #d97706;

        }

        .inactive-btn:hover {

            background: #d97706;

            color: white;

        }

        /* EMPTY */

        .empty-box {

            background: white;

            padding: 45px;

            border-radius: 24px;

            text-align: center;

            color: #6b7280;

            border: 1px solid #e5e7eb;

            font-size: 18px;

        }

        @media(max-inline-size:768px) {

            .page-header {

                padding: 30px 25px;

            }

            .page-header h1 {

                font-size: 32px;

            }

        }
    </style>

</head>

<body>

    <?php include "header.php"; ?>


    <div class="container">


        <!-- PAGE HEADER -->

        <div class="page-header">

            <h1>

                📚 Kurslarni boshqarish

            </h1>

            <p>

                Kurslarni qo‘shish,
                tahrirlash,
                active/inactive qilish
                va o‘chirish imkoniyati.

            </p>

        </div>


        <!-- TOP BAR -->

        <div class="top-bar">

            <div class="search-box">

                <input type="text" id="searchInput" placeholder="Kurs qidiring...">

            </div>

            <a href="add-subject.php" class="add-btn">

                + Kurs qo‘shish

            </a>

        </div>


        <!-- SUBJECTS -->

        <?php if ($subjects): ?>

            <div class="subjects-grid">

                <?php foreach ($subjects as $subject): ?>

                    <div class="subject-card" data-title="<?= strtolower($subject["title"]) ?>">

                        <!-- STATUS -->

                        <?php if ($subject["status"] == "active"): ?>

                            <div class="status active-status">

                                ✅ Active

                            </div>

                        <?php else: ?>

                            <div class="status inactive-status">

                                ❌ Inactive

                            </div>

                        <?php endif; ?>


                        <!-- TITLE -->

                        <h2>

                            <?= htmlspecialchars($subject["title"]) ?>

                        </h2>


                        <!-- INFO -->

                        <div class="subject-info">

                            👨‍🏫 O‘qituvchi:
                            <?= htmlspecialchars($subject["teacher"]) ?>

                        </div>

                        <div class="subject-info">

                            💰 Narxi:
                            <?= htmlspecialchars($subject["price"]) ?>

                        </div>

                        <div class="subject-info">

                            🕒 Davomiyligi:
                            <?= htmlspecialchars($subject["duration"]) ?>

                        </div>


                        <!-- DESCRIPTION -->

                        <div class="description">

                            <?= nl2br(
                                htmlspecialchars(
                                    $subject["description"]
                                )
                            ) ?>

                        </div>


                        <!-- BUTTONS -->

                        <div class="buttons">

                            <a href="edit-subject.php?id=<?= $subject["id"] ?>" class="btn edit-btn">

                                Tahrirlash

                            </a>


                            <?php if ($subject["status"] == "active"): ?>

                                <a href="?toggle=<?= $subject["id"] ?>" class="btn inactive-btn">

                                    Inactive qilish

                                </a>

                            <?php else: ?>

                                <a href="?toggle=<?= $subject["id"] ?>" class="btn active-btn">

                                    Active qilish

                                </a>

                            <?php endif; ?>


                            <a href="delete-subject.php?id=<?= $subject["id"] ?>" class="btn delete-btn" onclick="return confirm(
                            'Kursni o‘chirishni istaysizmi?'
                            )">

                                O‘chirish

                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-box">

                Hozircha kurslar mavjud emas 😔

            </div>

        <?php endif; ?>

    </div>


    <script>

        const searchInput =
            document.getElementById("searchInput");

        const cards =
            document.querySelectorAll(".subject-card");

        searchInput.addEventListener("keyup", function () {

            let value =
                this.value.toLowerCase();

            cards.forEach(card => {

                let title =
                    card.dataset.title;

                if (title.includes(value)) {

                    card.style.display = "block";

                } else {

                    card.style.display = "none";

                }

            });

        });

    </script>

</body>

</html>