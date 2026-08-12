<?php
session_start();
include "functions.php";

$pdo = pdo_connect_mysql();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$reservationStmt = $pdo->prepare(
    "SELECT reservations.*, users.full_name
    FROM reservations
    JOIN users ON reservations.user_id = users.id
    ORDER BY reservations.reservation_date DESC,
    reservations.start_time DESC"
);

$reservationStmt->execute();
$reservations = $reservationStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/read.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "sidebar.php"; ?>

    <main class="main-content">

        <div class="read-header">
            <h1>Reservations</h1>
            <p>View all facility reservations.</p>
        </div>

        <div class="read-container">

            <?php if (!empty($reservations)): ?>

                <?php foreach ($reservations as $reservation): ?>

                    <div class="reservation-card">

                        <div class="reservation-card-header">
                            <h2>
                                <?= htmlspecialchars($reservation["facility"]) ?>
                            </h2>

                            <span class="reservation-status">
                                <?= htmlspecialchars($reservation["status"]) ?>
                            </span>
                        </div>

                        <div class="reservation-details">

                            <p>
                                <strong>Reserved By:</strong>
                                <?= htmlspecialchars($reservation["full_name"]) ?>
                            </p>

                            <p>
                                <strong>Purpose:</strong>
                                <?= htmlspecialchars($reservation["purpose"]) ?>
                            </p>

                            <p>
                                <strong>Date:</strong>
                                <?= htmlspecialchars($reservation["reservation_date"]) ?>
                            </p>

                            <p>
                                <strong>Start Time:</strong>
                                <?= htmlspecialchars($reservation["start_time"]) ?>
                            </p>

                            <p>
                                <strong>End Time:</strong>
                                <?= htmlspecialchars($reservation["end_time"]) ?>
                            </p>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="no-reservations">
                    <p>No reservations found.</p>
                </div>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>