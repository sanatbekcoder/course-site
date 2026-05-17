<?php

require_once "auth.php";
require_once "../config/database.php";


/* SUBJECT */

if (!isset($_GET["id"])) {

    die("Kurs topilmadi");

}

$id = (int) $_GET["id"];

$sql = "SELECT * FROM subjects
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$subject = $stmt->fetch();

if (!$subject) {

    die("Kurs topilmadi");

}

$error = "";


/* UPDATE */

if (isset($_POST["save"])) {

    $title = trim($_POST["title"]);
    $teacher = trim($_POST["teacher"]);
    $price = trim($_POST["price"]);
    $duration = trim($_POST["duration"]);
    $description = trim($_POST["description"]);
    $status = $_POST["status"];

    if (
        !empty($title) &&
        !empty($teacher) &&
        !empty($price) &&
        !empty($duration) &&
        !empty($description)
    ) {

        $update = $pdo->prepare(
            "UPDATE subjects

             SET title = ?,
                 teacher = ?,
                 price = ?,
                 duration = ?,
                 description = ?,
                 status = ?

             WHERE id = ?"
        );

        $result = $update->execute([

            $title,
            $teacher,
            $price,
            $duration,
            $description,
            $status,
            $id

        ]);

        if ($result) {

            header("Location: subjects.php");
            exit;

        } else {

            $error =
                "Kursni yangilashda xatolik yuz berdi";

        }

    } else {

        $error =
            "Barcha maydonlarni to‘ldiring";

    }

}

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Kursni tahrirlash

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

            inline-size: 850px;
            max-inline-size: 95%;

            margin: 40px auto;

        }

        .form-box {

            background: white;

            padding: 35px;

            border-radius: 24px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

        }

        .form-box h1 {

            font-size: 34px;

            margin-block-end: 10px;

            color: #111827;

        }

        .form-box p {

            color: #6b7280;

            margin-block-end: 30px;

        }

        .input-group {

            margin-block-end: 20px;

        }

        .input-group label {

            display: block;

            margin-block-end: 8px;

            font-weight: 700;

            color: #374151;

        }

        input,
        textarea,
        select {

            inline-size: 100%;

            padding: 15px;

            border-radius: 14px;

            border: 1px solid #cbd5e1;

            outline: none;

            font-size: 15px;

            transition: 0.3s;

        }

        input:focus,
        textarea:focus,
        select:focus {

            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);

        }

        textarea {

            min-block-size: 150px;

            resize: vertical;

        }

        .submit-btn {

            inline-size: 100%;

            padding: 16px;

            border: none;

            border-radius: 16px;

            background: #2563eb;

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.3s;

        }

        .submit-btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        .error {

            background: #fee2e2;

            color: #dc2626;

            padding: 14px;

            border-radius: 14px;

            margin-block-end: 20px;

            font-weight: 600;

        }

        .status-box {

            display: inline-block;

            margin-block-end: 20px;

            padding: 10px 16px;

            border-radius: 999px;

            font-size: 14px;

            font-weight: 700;

        }

        .active {

            background: #dcfce7;

            color: #16a34a;

        }

        .inactive {

            background: #fee2e2;

            color: #dc2626;

        }

        @media(max-inline-size:768px) {

            .form-box {

                padding: 25px;

            }

            .form-box h1 {

                font-size: 28px;

            }

        }
    </style>

</head>

<body>

    <?php include "header.php"; ?>


    <div class="container">

        <div class="form-box">


            <!-- STATUS -->

            <?php if ($subject["status"] == "active"): ?>

                <div class="status-box active">

                    ✅ Active kurs

                </div>

            <?php else: ?>

                <div class="status-box inactive">

                    ❌ Inactive kurs

                </div>

            <?php endif; ?>


            <h1>

                ✏️ Kursni tahrirlash

            </h1>

            <p>

                Kurs ma’lumotlarini yangilang.

            </p>


            <?php if ($error): ?>

                <div class="error">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <form method="POST">


                <div class="input-group">

                    <label>

                        Kurs nomi

                    </label>

                    <input type="text" name="title" value="<?= htmlspecialchars($subject["title"]) ?>" required>

                </div>


                <div class="input-group">

                    <label>

                        O‘qituvchi

                    </label>

                    <input type="text" name="teacher" value="<?= htmlspecialchars($subject["teacher"]) ?>" required>

                </div>


                <div class="input-group">

                    <label>

                        Kurs narxi

                    </label>

                    <input type="text" name="price" value="<?= htmlspecialchars($subject["price"]) ?>"
                        placeholder="Masalan: 500 000 so‘m" required>

                </div>


                <div class="input-group">

                    <label>

                        Davomiyligi

                    </label>

                    <input type="text" name="duration" value="<?= htmlspecialchars($subject["duration"]) ?>"
                        placeholder="Masalan: 3 oy" required>

                </div>


                <div class="input-group">

                    <label>

                        Status

                    </label>

                    <select name="status">

                        <option value="active" <?= $subject["status"] == "active"
                            ? "selected"
                            : "" ?>>

                            Active

                        </option>

                        <option value="inactive" <?= $subject["status"] == "inactive"
                            ? "selected"
                            : "" ?>>

                            Inactive

                        </option>

                    </select>

                </div>


                <div class="input-group">

                    <label>

                        Kurs tavsifi

                    </label>

                    <textarea name="description" required><?= htmlspecialchars($subject["description"]) ?></textarea>

                </div>


                <button type="submit" name="save" class="submit-btn">

                    Saqlash

                </button>

            </form>

        </div>

    </div>

</body>

</html>