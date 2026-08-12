<?php
session_start();
include "functions.php";

$pdo = pdo_connect_mysql();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION["user_id"];

if (isset($_POST["delete"])) {
    $reservationID = $_POST["reservation_id"];

    $stmt = $pdo->prepare(
        "DELETE FROM reservations
        WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([
        $reservationID,
        $userID
    ]);

    header("Location: create.php");
    exit;
}

header("Location: create.php");
exit;
?>