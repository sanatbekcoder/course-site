<?php

require_once "auth.php";
require_once "../config/database.php";


/* BLOCK / UNBLOCK */

if (isset($_GET["toggle"])) {

    $id = (int) $_GET["toggle"];

    $getUser = $pdo->prepare(
        "SELECT * FROM users WHERE id = ?"
    );

    $getUser->execute([$id]);

    $selectedUser = $getUser->fetch();

    // Adminni block qilmaslik
    if (
        $selectedUser &&
        $selectedUser["role"] != "admin"
    ) {

        $newStatus =
            $selectedUser["status"] == "active"
            ? "blocked"
            : "active";

        $update = $pdo->prepare(
            "UPDATE users
             SET status = ?
             WHERE id = ?"
        );

        $update->execute([
            $newStatus,
            $id
        ]);

    }

    header("Location: users.php");
    exit;

}


/* USERS */

$sql = "SELECT * FROM users
        ORDER BY id DESC";

$stmt = $pdo->query($sql);

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="uz">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Foydalanuvchilar | Admin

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

            inline-size: 1300px;
            max-inline-size: 95%;

            margin: 40px auto;

        }

        /* HEADER */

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

        /* TABLE */

        .table-box {

            background: white;

            border-radius: 24px;

            overflow: hidden;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.05);

            border: 1px solid #e5e7eb;

        }

        table {

            inline-size: 100%;

            border-collapse: collapse;

        }

        thead {

            background: #eff6ff;

        }

        th {

            padding: 18px;

            text-align: start;

            color: #2563eb;

            font-size: 15px;

        }

        td {

            padding: 18px;

            border-block-start: 1px solid #f1f5f9;

            color: #374151;

        }

        tr:hover {

            background: #f8fbff;

        }

        /* STATUS */

        .status {

            padding: 8px 14px;

            border-radius: 999px;

            font-size: 13px;

            font-weight: 700;

            display: inline-block;

        }

        .active {

            background: #dcfce7;

            color: #16a34a;

        }

        .blocked {

            background: #fee2e2;

            color: #dc2626;

        }

        .admin {

            background: #dbeafe;

            color: #2563eb;

            padding: 8px 14px;

            border-radius: 999px;

            font-size: 13px;

            font-weight: 700;

            display: inline-block;

        }

        .user {

            background: #f3f4f6;

            color: #374151;

            padding: 8px 14px;

            border-radius: 999px;

            font-size: 13px;

            font-weight: 700;

            display: inline-block;

        }

        /* BUTTONS */

        .actions {

            display: flex;

            gap: 10px;

            flex-wrap: wrap;

        }

        .btn {

            padding: 10px 14px;

            border-radius: 12px;

            text-decoration: none;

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

        .block-btn {

            background: #fee2e2;

            color: #dc2626;

        }

        .block-btn:hover {

            background: #dc2626;

            color: white;

        }

        .unblock-btn {

            background: #dcfce7;

            color: #16a34a;

        }

        .unblock-btn:hover {

            background: #16a34a;

            color: white;

        }

        .admin-text {

            color: #9ca3af;

            font-size: 14px;

            font-weight: 700;

        }

        @media(max-inline-size:900px) {

            .table-box {

                overflow-x: auto;

            }

            table {

                min-inline-size: 900px;

            }

        }
    </style>

</head>

<body>
    <?php include "header.php"; ?>
    <div class="container">


        <!-- HEADER -->

        <div class="page-header">

            <h1>

                👥 Foydalanuvchilar

            </h1>

            <p>

                Foydalanuvchilarni boshqarish,
                tahrirlash va block/unblock qilish.

            </p>

        </div>


        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>To‘liq ism</th>

                        <th>Username</th>

                        <th>Status</th>

                        <th>Role</th>

                        <th>Amallar</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>

                                #<?= $user["id"] ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($user["fullname"]) ?>

                            </td>

                            <td>

                                @<?= htmlspecialchars($user["username"]) ?>

                            </td>

                            <td>

                                <span class="status <?= $user["status"] ?>">

                                    <?= $user["status"] ?>

                                </span>

                            </td>

                            <td>

                                <span class="<?= $user["role"] ?>">

                                    <?= $user["role"] ?>

                                </span>

                            </td>

                            <td>

                                <div class="actions">

                                    <a href="edit-user.php?id=<?= $user["id"] ?>" class="btn edit-btn">

                                        Tahrirlash

                                    </a>


                                    <?php if ($user["role"] != "admin"): ?>

                                        <?php if ($user["status"] == "active"): ?>

                                            <a href="?toggle=<?= $user["id"] ?>" class="btn block-btn">

                                                Block

                                            </a>

                                        <?php else: ?>

                                            <a href="?toggle=<?= $user["id"] ?>" class="btn unblock-btn">

                                                Unblock

                                            </a>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <span class="admin-text">

                                            Admin

                                        </span>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>