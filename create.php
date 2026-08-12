<?php
session_start();
include "functions.php";

$pdo = pdo_connect_mysql();
$errors = [];

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION["user_id"];

if (isset($_POST["reserve"])) {
    $facility = trim($_POST["facility"]);
    $purpose = trim($_POST["purpose"]);
    $reservationDate = $_POST["reservationDate"];
    $startTime = $_POST["startTime"];
    $endTime = $_POST["endTime"];

    if (empty($facility)) {
        $errors["facilityError"] = "Facility is required.";
    }

    if (empty($purpose)) {
        $errors["purposeError"] = "Purpose is required.";
    }

    if (empty($reservationDate)) {
        $errors["dateError"] = "Reservation date is required.";
    }

    if (empty($startTime)) {
        $errors["startTimeError"] = "Start time is required.";
    }

    if (empty($endTime)) {
        $errors["endTimeError"] = "End time is required.";
    }

    if (!empty($reservationDate) && $reservationDate < date("Y-m-d")) {
        $errors["dateError"] = "Reservation date cannot be in the past.";
    }

    if (!empty($startTime) && !empty($endTime) && $endTime <= $startTime) {
        $errors["endTimeError"] = "End time must be later than start time.";
    }

    if (empty($errors)) {
        $checkStmt = $pdo->prepare(
            "SELECT id FROM reservations
            WHERE facility = ?
            AND reservation_date = ?
            AND status = 'Reserved'
            AND start_time < ?
            AND end_time > ?"
        );

        $checkStmt->execute([
            $facility,
            $reservationDate,
            $endTime,
            $startTime
        ]);

        if ($checkStmt->fetch()) {
            $errors["scheduleError"] = "This facility is already reserved during the selected date and time.";
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO reservations
            (user_id, facility, purpose, reservation_date, start_time, end_time, status)
            VALUES (?, ?, ?, ?, ?, ?, 'Reserved')"
        );

        $stmt->execute([
            $userID,
            $facility,
            $purpose,
            $reservationDate,
            $startTime,
            $endTime
        ]);

        header("Location: create.php");
        exit;
    }
}

        $reservationStmt = $pdo->prepare(
            "SELECT * FROM reservations
            WHERE user_id = ?
            ORDER BY reservation_date DESC, start_time DESC"
        );

        $reservationStmt->execute([$userID]);
        $reservations = $reservationStmt->fetchAll();

        if (isset($_POST["cancel"])) {
        $reservationID = $_POST["reservation_id"];

        $cancelStmt = $pdo->prepare(
            "UPDATE reservations
            SET status = 'Cancelled'
            WHERE id = ? AND user_id = ?"
        );

        $cancelStmt->execute([
            $reservationID,
            $userID
        ]);

        header("Location: create.php");
        exit;


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/create.css">
</head>

<body>
<div class="dashboard-layout">

    <?php include "sidebar.php"; ?>

    <main class="main-content">

        <div class="create-header">
            <h1>My Reservations</h1>
            <p>Reserve a school facility and view your reservations.</p>
        </div>

        <div class="reservation-form">
            <form action="create.php" method="POST">

                <div class="forms">
                    <label for="facility">Facility</label>
                    <select name="facility" id="facility" required>
                        <option value="" disabled selected>Select Facility</option>
                        <option value="Computer Laboratory 1">Computer Laboratory 1</option>
                        <option value="Computer Laboratory 2">Computer Laboratory 2</option>
                        <option value="Gymnasium">Gymnasium</option>
                        <option value="Library">Library</option>
                        <option value="Drawing Room">Drawing Room</option>
                        <option value="Science Laboratory">Science Laboratory</option>
                        <option value="MRM 101">MRM 101</option>
                        <option value="ARM 202">ARM 202</option>
                        <option value="ERM 303">ERM 303</option>
                    </select>

                    <?php if (isset($errors["facilityError"])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors["facilityError"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="purpose">Purpose</label>
                    <input
                        type="text"
                        id="purpose"
                        name="purpose"
                        placeholder="e.g. Meeting"
                        required
                    >

                    <?php if (isset($errors["purposeError"])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors["purposeError"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="reservationDate">Reservation Date</label>
                    <input
                        type="date"
                        id="reservationDate"
                        name="reservationDate"
                        required
                    >

                    <?php if (isset($errors["dateError"])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors["dateError"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="startTime">Start Time</label>
                    <input
                        type="time"
                        id="startTime"
                        name="startTime"
                        required
                    >

                    <?php if (isset($errors["startTimeError"])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors["startTimeError"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="endTime">End Time</label>
                    <input
                        type="time"
                        id="endTime"
                        name="endTime"
                        required
                    >

                    <?php if (isset($errors["endTimeError"])): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($errors["endTimeError"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if (isset($errors["scheduleError"])): ?>
                    <p class="error-message">
                        <?= htmlspecialchars($errors["scheduleError"]) ?>
                    </p>
                <?php endif; ?>

                <div class="form-buttons">
                    <button type="submit" name="reserve" class="reserve-btn">
                        Reserve Facility
                    </button>
                </div>

            </form>
        </div>

        <div class="reservations-list">
            <h2>My Facility Reservations</h2>
            <p>View all of your facility reservations.</p>

            <?php if (!empty($reservations)): ?>

                <div class="reservation-boxes">

                    <?php foreach ($reservations as $reservation): ?>

                        <div class="reservation-box">
                            <h3><?= htmlspecialchars($reservation["facility"]) ?></h3>

                            <p>
                                <strong>Purpose:</strong>
                                <?= htmlspecialchars($reservation["purpose"]) ?>
                            </p>

                            <p>
                                <strong>Date:</strong>
                                <?= htmlspecialchars($reservation["reservation_date"]) ?>
                            </p>

                            <p>
                                <strong>Time:</strong>
                                <?= htmlspecialchars($reservation["start_time"]) ?>
                                -
                                <?= htmlspecialchars($reservation["end_time"]) ?>
                            </p>


                            <span class="reservation-status">
                                <?= htmlspecialchars($reservation["status"]) ?>
                            </span>

                            <?php if ($reservation["status"] === "Reserved"): ?>
                                <form action="create.php" method="POST" class="cancel-form">
                                    <input
                                        type="hidden"
                                        name="reservation_id"
                                        value="<?= $reservation["id"] ?>"
                                    >

                                    <button type="submit" name="cancel" class="cancel-btn">
                                        Cancel Reservation
                                    </button>
                                </form>
                            <?php endif; ?>


                            <div class="reservation-actions">
                                <form action="update.php" method="GET">
                                    <input
                                        type="hidden"
                                        name="reservation_id"
                                        value="<?= $reservation["id"] ?>"
                                    >

                                    <button type="submit" class="edit-btn">
                                        Edit
                                    </button>
                                </form>

                                <form action="delete.php" method="POST">
                                    <input
                                        type="hidden"
                                        name="reservation_id"
                                        value="<?= $reservation["id"] ?>"
                                    >

                                    <button type="submit" name="delete" class="delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-reservations">
                    <p>You have no facility reservations yet.</p>
                </div>

            <?php endif; ?>

        </div>

    </main>
</div>
</body>
</html>