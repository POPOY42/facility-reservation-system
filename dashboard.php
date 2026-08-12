<?php
session_start();
include "functions.php";

$pdo = pdo_connect_mysql();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userID]);
$user = $stmt->fetch();

$totalStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM reservations"
);
$totalStmt->execute();
$totalReservations = $totalStmt->fetchColumn();

$reservedStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM reservations
    WHERE status = 'Reserved'"
);
$reservedStmt->execute();
$reservedReservations = $reservedStmt->fetchColumn();

$cancelledStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM reservations
    WHERE status = 'Cancelled'"
);
$cancelledStmt->execute();
$cancelledReservations = $cancelledStmt->fetchColumn();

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
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
<div class="dashboard-layout">
    <?php include "sidebar.php"; ?>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome Back, <?= htmlspecialchars($user["full_name"]) ?>!</p>
            </div>

            <div class="student-info">
                <p>Student ID: <?= htmlspecialchars($user["student_id"]) ?></p>
            </div>
        </header>

        <section class="dashboard-cards">
            <div class="dashboard-card">
                <h3>Total Reservations</h3>
                <p><?= $totalReservations ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Reserved</h3>
                <p><?= $reservedReservations ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Cancelled</h3>
                <p><?= $cancelledReservations ?></p>
            </div>
        </section>

        <section class="reservation-section">
            <div class="section-header">
                <h2>Facility Reservations</h2>
                <p>View all facility reservations from all users.</p>
            </div>

            <?php if (!empty($reservations)): ?>
                <div class="table-container">
                    <table class="reservation-table">
                        <thead>
                            <tr>
                                <th>Facility</th>
                                <th>Reserved By</th>
                                <th>Purpose</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reservation["facility"]) ?></td>
                                    <td><?= htmlspecialchars($reservation["full_name"]) ?></td>                                    <td><?= htmlspecialchars($reservation["purpose"]) ?></td>
                                    <td><?= htmlspecialchars($reservation["reservation_date"]) ?></td>
                                    <td>
                                        <?= htmlspecialchars($reservation["start_time"]) ?> -
                                        <?= htmlspecialchars($reservation["end_time"]) ?>
                                    </td>
                                    <td>
                                        <span class="status-badge">
                                            <?= htmlspecialchars($reservation["status"]) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-reservations">
                    <p>No facility reservations found.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
