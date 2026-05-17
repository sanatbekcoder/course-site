<?php

require_once "includes/auth.php";
require_once "config/database.php";

$userId = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$userId]);

$user = $stmt->fetch();

$message = "";
$error = "";


/* PROFILE UPDATE */

if (isset($_POST["update_profile"])) {

    $fullname = trim($_POST["fullname"]);

    if (!empty($fullname)) {

        $update = $pdo->prepare(
            "UPDATE users
             SET fullname = ?
             WHERE id = ?"
        );

        $update->execute([
            $fullname,
            $userId
        ]);

        $_SESSION["user"] = $fullname;

        $message =
            "Profil muvaffaqiyatli yangilandi";

        // User ma'lumotlarini yangilash
        $stmt->execute([$userId]);

        $user = $stmt->fetch();

    } else {

        $error =
            "To‘liq ismni kiriting";

    }

}


/* PASSWORD UPDATE */

if (isset($_POST["change_password"])) {

    $oldPassword = md5(
        trim($_POST["old_password"])
    );

    $newPassword = trim(
        $_POST["new_password"]
    );

    $confirmPassword = trim(
        $_POST["confirm_password"]
    );

    if (
        !empty($newPassword) &&
        !empty($confirmPassword)
    ) {

        if ($oldPassword == $user["password"]) {

            if ($newPassword == $confirmPassword) {

                if (strlen($newPassword) >= 6) {

                    $newHashedPassword =
                        md5($newPassword);

                    $updatePass = $pdo->prepare(
                        "UPDATE users
                         SET password = ?
                         WHERE id = ?"
                    );

                    $updatePass->execute([
                        $newHashedPassword,
                        $userId
                    ]);

                    $message =
                        "Parol muvaffaqiyatli o‘zgartirildi";

                } else {

                    $error =
                        "Parol kamida 6 ta belgidan iborat bo‘lishi kerak";

                }

            } else {

                $error =
                    "Yangi parollar mos emas";

            }

        } else {

            $error =
                "Eski parol noto‘g‘ri";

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

        Profil | KursInfo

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

        .profile-wrapper {

            inline-size: 1000px;
            max-inline-size: 95%;

            margin: 40px auto;

            display: grid;

            grid-template-columns:
                320px 1fr;

            gap: 25px;

        }

        .profile-card,
        .form-card {

            background: white;

            border-radius: 24px;

            padding: 35px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.05);

            border: 1px solid #e5e7eb;

        }

        .profile-card {

            text-align: center;

        }

        .avatar {

            inline-size: 120px;
            block-size: 120px;

            border-radius: 50%;

            background:
                linear-gradient(135deg,
                    #2563eb,
                    #38bdf8);

            display: flex;
            justify-content: center;
            align-items: center;

            margin: 0 auto 20px;

            color: white;

            font-size: 42px;
            font-weight: 700;

        }

        .profile-card h2 {

            margin-block-end: 10px;

        }

        .username {

            color: #2563eb;

            font-weight: 700;

            margin-block-end: 20px;

        }

        .profile-info {

            background: #eff6ff;

            padding: 14px;

            border-radius: 14px;

            margin-block-start: 10px;

            color: #374151;

        }

        .form-card {

            margin-block-end: 25px;

        }

        .form-card h2 {

            margin-block-end: 25px;

            color: #111827;

        }

        .input-group {

            margin-block-end: 18px;

        }

        .input-group label {

            display: block;

            margin-block-end: 8px;

            font-weight: 600;

            color: #374151;

        }

        input {

            inline-size: 100%;

            padding: 14px 15px;

            border-radius: 14px;

            border: 1px solid #cbd5e1;

            outline: none;

            font-size: 15px;

            transition: 0.3s;

        }

        input:focus {

            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);

        }

        input[readonly] {

            background: #f1f5f9;

            color: #64748b;

            cursor: not-allowed;

        }

        button {

            inline-size: 100%;

            padding: 14px;

            border: none;

            border-radius: 14px;

            background: #2563eb;

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.3s;

        }

        button:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        .success {

            background: #dcfce7;

            color: #16a34a;

            padding: 14px;

            border-radius: 14px;

            margin-block-end: 20px;

            text-align: center;

            font-weight: 600;

        }

        .error {

            background: #fee2e2;

            color: #dc2626;

            padding: 14px;

            border-radius: 14px;

            margin-block-end: 20px;

            text-align: center;

            font-weight: 600;

        }

        @media(max-inline-size:900px) {

            .profile-wrapper {

                grid-template-columns: 1fr;

            }

        }
    </style>

</head>

<body>

    <?php include "includes/header.php"; ?>


    <div class="profile-wrapper">


        <!-- PROFILE CARD -->

        <div class="profile-card">

            <div class="avatar">

                <?= strtoupper(
                    substr($user["fullname"], 0, 1)
                ) ?>

            </div>

            <h2>

                <?= htmlspecialchars($user["fullname"]) ?>

            </h2>

            <div class="username">

                @<?= htmlspecialchars($user["username"]) ?>

            </div>

            <div class="profile-info">

                👤 Foydalanuvchi profili

            </div>

            <div class="profile-info">

                🔐 Himoyalangan akkaunt

            </div>

        </div>


        <!-- FORMS -->

        <div>

            <?php if ($message): ?>

                <div class="success">

                    <?= htmlspecialchars($message) ?>

                </div>

            <?php endif; ?>


            <?php if ($error): ?>

                <div class="error">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <!-- PROFILE UPDATE -->

            <div class="form-card">

                <h2>

                    Profil ma’lumotlari

                </h2>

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
                            (o‘zgartirib bo‘lmaydi)

                        </label>

                        <input type="text" value="<?= htmlspecialchars($user["username"]) ?>" readonly>

                    </div>


                    <button type="submit" name="update_profile">

                        Profilni saqlash

                    </button>

                </form>

            </div>


            <!-- PASSWORD UPDATE -->

            <div class="form-card">

                <h2>

                    Parolni o‘zgartirish

                </h2>

                <form method="POST">

                    <div class="input-group">

                        <label>

                            Eski parol

                        </label>

                        <input type="password" name="old_password" required>

                    </div>


                    <div class="input-group">

                        <label>

                            Yangi parol

                        </label>

                        <input type="password" name="new_password" required>

                    </div>


                    <div class="input-group">

                        <label>

                            Yangi parolni tasdiqlang

                        </label>

                        <input type="password" name="confirm_password" required>

                    </div>


                    <button type="submit" name="change_password">

                        Parolni yangilash

                    </button>

                </form>

            </div>

        </div>

    </div>


    <?php include "includes/footer.php"; ?>

</body>

</html>