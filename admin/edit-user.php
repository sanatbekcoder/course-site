<?php

require_once "auth.php";
require_once "../config/database.php";


/* USER */

if (!isset($_GET["id"])) {

    header("Location: users.php");
    exit;

}

$id = (int) $_GET["id"];

$sql = "SELECT * FROM users
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$user = $stmt->fetch();

if (!$user) {

    die("Foydalanuvchi topilmadi");

}

$error = "";


/* UPDATE */

if (isset($_POST["save"])) {

    $fullname = trim($_POST["fullname"]);
    $username = trim($_POST["username"]);
    $status = $_POST["status"];
    $role = $_POST["role"];

    if (
        !empty($fullname) &&
        !empty($username)
    ) {

        // Username unique check
        $check = $pdo->prepare(
            "SELECT id FROM users
             WHERE username = ?
             AND id != ?"
        );

        $check->execute([
            $username,
            $id
        ]);

        if ($check->fetch()) {

            $error =
                "Bu username band";

        } else {

            $update = $pdo->prepare(
                "UPDATE users

                 SET fullname = ?,
                     username = ?,
                     status = ?,
                     role = ?

                 WHERE id = ?"
            );

            $update->execute([

                $fullname,
                $username,
                $status,
                $role,
                $id

            ]);

            header("Location: users.php");
            exit;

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

        User tahrirlash | Admin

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

            inline-size: 800px;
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
        select:focus {

            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);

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

        .user-badge {

            display: inline-block;

            padding: 8px 14px;

            border-radius: 999px;

            background: #dbeafe;

            color: #2563eb;

            font-size: 13px;

            font-weight: 700;

            margin-block-end: 20px;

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

            <div class="user-badge">

                👤 ID:
                <?= $user["id"] ?>

            </div>

            <h1>

                User tahrirlash

            </h1>

            <p>

                Foydalanuvchi ma’lumotlarini
                yangilash va boshqarish.

            </p>


            <?php if ($error): ?>

                <div class="error">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="input-group">

                    <label>

                        To‘liq ism

                    </label>

                    <input type="text" name="fullname" value="<?= htmlspecialchars($user["fullname"]) ?>" required>

                </div>


                <div class="input-group">

                    <label>

                        Username

                    </label>

                    <input type="text" name="username" value="<?= htmlspecialchars($user["username"]) ?>" required>

                </div>


                <div class="input-group">

                    <label>

                        Status

                    </label>

                    <select name="status">

                        <option value="active" <?= $user["status"] == "active"
                            ? "selected"
                            : "" ?>>

                            Active

                        </option>

                        <option value="blocked" <?= $user["status"] == "blocked"
                            ? "selected"
                            : "" ?>>

                            Blocked

                        </option>

                    </select>

                </div>


                <div class="input-group">

                    <label>

                        Role

                    </label>

                    <select name="role">

                        <option value="user" <?= $user["role"] == "user"
                            ? "selected"
                            : "" ?>>

                            User

                        </option>

                        <option value="admin" <?= $user["role"] == "admin"
                            ? "selected"
                            : "" ?>>

                            Admin

                        </option>

                    </select>

                </div>


                <button type="submit" name="save" class="submit-btn">

                    Saqlash

                </button>

            </form>

        </div>

    </div>

</body>

</html>