<?php

session_start();

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (
        !empty($username) &&
        !empty($password)
    ) {

        $hashedPassword = md5($password);

        $sql = "SELECT * FROM users
                WHERE username = ?
                AND password = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $username,
            $hashedPassword
        ]);

        $user = $stmt->fetch();

        if ($user) {

            // BLOCK CHECK
            if ($user["status"] == "blocked") {

                $error =
                    "Akkauntingiz bloklangan";

            } else {

                session_regenerate_id(true);

                $_SESSION["user_id"] =
                    $user["id"];

                $_SESSION["user"] =
                    $user["fullname"];

                $_SESSION["username"] =
                    $user["username"];

                $_SESSION["role"] =
                    $user["role"];


                // ADMIN REDIRECT
                if ($user["role"] == "admin") {

                    header(
                        "Location: admin/index.php"
                    );

                    exit;

                } else {

                    header(
                        "Location: dashboard.php"
                    );

                    exit;

                }

            }

        } else {

            $error =
                "Username yoki parol noto‘g‘ri";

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

        Kirish | KursInfo

    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: Arial, sans-serif;

            background:
                linear-gradient(135deg,
                    #dbeafe,
                    #f0f9ff);

            min-block-size: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            overflow: hidden;

        }

        body::before {

            content: "";

            position: absolute;

            inline-size: 450px;
            block-size: 450px;

            background: #60a5fa;

            border-radius: 50%;

            inset-block-start: -120px;
            inset-inline-start: -120px;

            opacity: 0.2;

            filter: blur(80px);

        }

        body::after {

            content: "";

            position: absolute;

            inline-size: 400px;
            block-size: 400px;

            background: #2563eb;

            border-radius: 50%;

            inset-block-end: -140px;
            inset-inline-end: -140px;

            opacity: 0.15;

            filter: blur(80px);

        }

        .login-box {

            inline-size: 400px;

            background:
                rgba(255, 255, 255, 0.92);

            backdrop-filter: blur(15px);

            padding: 40px;

            border-radius: 24px;

            box-shadow:
                0 15px 40px rgba(37, 99, 235, 0.15);

            position: relative;

            z-index: 10;

            border: 1px solid #e0f2fe;

        }

        .logo {

            text-align: center;

            font-size: 30px;
            font-weight: 700;

            color: #2563eb;

            margin-block-end: 10px;

        }

        h2 {

            text-align: center;

            margin-block-end: 30px;

            color: #111827;

            font-size: 28px;

        }

        .input-group {

            margin-block-end: 18px;

        }

        .input-group label {

            display: block;

            margin-block-end: 8px;

            color: #374151;

            font-weight: 600;

        }

        input {

            inline-size: 100%;

            padding: 14px 15px;

            border-radius: 12px;

            border: 1px solid #cbd5e1;

            outline: none;

            font-size: 15px;

            transition: 0.3s;

            background: white;

        }

        input:focus {

            border-color: #2563eb;

            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.12);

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

            margin-block-start: 10px;

        }

        button:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        .error {

            background: #fee2e2;

            color: #dc2626;

            padding: 12px;

            border-radius: 10px;

            margin-block-end: 18px;

            text-align: center;

            font-size: 14px;

        }

        .register-link {

            text-align: center;

            margin-block-start: 20px;

            color: #4b5563;

        }

        .register-link a {

            color: #2563eb;

            font-weight: 700;

            text-decoration: none;

        }

        .register-link a:hover {

            text-decoration: underline;

        }
    </style>

</head>

<body>

    <div class="login-box">

        <div class="logo">

            📘 KursInfo

        </div>

        <h2>

            Tizimga Kirish

        </h2>

        <?php if ($error): ?>

            <div class="error">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="input-group">

                <label>

                    Username

                </label>

                <input type="text" name="username" placeholder="Username kiriting" required>

            </div>


            <div class="input-group">

                <label>

                    Parol

                </label>

                <input type="password" name="password" placeholder="Parolingizni kiriting" required>

            </div>

            <button type="submit">

                Kirish

            </button>

        </form>

        <div class="register-link">

            Akkauntingiz yo‘qmi?

            <a href="register.php">

                Ro‘yxatdan o‘tish

            </a>

        </div>

    </div>

</body>

</html>