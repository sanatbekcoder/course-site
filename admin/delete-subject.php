<?php

require_once "auth.php";
require_once "../config/database.php";

$id = $_GET["id"];

$delete = $pdo->prepare(
    "DELETE FROM subjects WHERE id = ?"
);

$delete->execute([$id]);

header("Location: subjects.php");
exit;