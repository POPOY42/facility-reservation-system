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

if (!isset($_GET["reservation_id"])) {
    header("Location: create.php");
    exit;
}

$reservationID = $_GET["reservation_id"];

$stmt = $pdo->prepare(
    "SELECT * FROM reservations
    WHERE id = ? AND user_id = ?"
);

$stmt->execute([
    $reservationID,
    $userID
]);

$reservation = $stmt->fetch();

if (!$reservation) {
    header("Location: create.php");
    exit;
}

if (isset($_POST["update"])) {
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
            AND end_time > ?
            AND id != ?"
        );

        $checkStmt->execute([
            $facility,
            $reservationDate,
            $endTime,
            $startTime,
            $reservationID
        ]);

        if ($checkStmt->fetch()) {
            $errors["scheduleError"] = "This facility is already reserved during the selected date and time.";
        }
    }


    // part na toh ng pag uupdate
    if (empty($errors)) {
        $updateStmt = $pdo->prepare(
            "UPDATE reservations
            SET facility = ?,
            purpose = ?,
            reservation_date = ?,
            start_time = ?,
            end_time = ?
            WHERE id = ? AND user_id = ?"
        );

        $updateStmt->execute([
            $facility,
            $purpose,
            $reservationDate,
            $startTime,
            $endTime,
            $reservationID,
            $userID
        ]);

        header("Location: create.php");
        exit;
    }

    $reservation["facility"] = $facility;
    $reservation["purpose"] = $purpose;
    $reservation["reservation_date"] = $reservationDate;
    $reservation["start_time"] = $startTime;
    $reservation["end_time"] = $endTime;
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservation</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/create.css">
</head>
<body>

<div class="dashboard-layout">
    <?php include "sidebar.php"; ?>

    <main class="main-content">
        <div class="create-header">
            <h1>Edit Reservation</h1>
            <p>Update your facility reservation details.</p>
        </div>

        <div class="reservation-form">
            <form action="update.php?reservation_id=<?= $reservationID ?>" method="POST">

                <div class="forms">
                    <label for="facility">Facility</label>
                    <select name="facility" id="facility" required>
                        <option value="Computer Laboratory 1" <?= $reservation["facility"] == "Computer Laboratory 1" ? "selected" : "" ?>>Computer Laboratory 1</option>
                        <option value="Computer Laboratory 2" <?= $reservation["facility"] == "Computer Laboratory 2" ? "selected" : "" ?>>Computer Laboratory 2</option>
                        <option value="Gymnasium" <?= $reservation["facility"] == "Gymnasium" ? "selected" : "" ?>>Gymnasium</option>
                        <option value="Library" <?= $reservation["facility"] == "Library" ? "selected" : "" ?>>Library</option>
                        <option value="Drawing Room" <?= $reservation["facility"] == "Drawing Room" ? "selected" : "" ?>>Drawing Room</option>
                        <option value="Science Laboratory" <?= $reservation["facility"] == "Science Laboratory" ? "selected" : "" ?>>Science Laboratory</option>
                        <option value="MRM 101" <?= $reservation["facility"] == "MRM 101" ? "selected" : "" ?>>MRM 101</option>
                        <option value="ARM 202" <?= $reservation["facility"] == "ARM 202" ? "selected" : "" ?>>ARM 202</option>
                        <option value="ERM 303" <?= $reservation["facility"] == "ERM 303" ? "selected" : "" ?>>ERM 303</option>
                    </select>

                    <?php if (isset($errors["facilityError"])): ?>
                        <p class="error-message"><?= htmlspecialchars($errors["facilityError"]) ?></p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="purpose">Purpose</label>
                    <input type="text" id="purpose" name="purpose"
                    value="<?= htmlspecialchars($reservation["purpose"]) ?>" required>

                    <?php if (isset($errors["purposeError"])): ?>
                        <p class="error-message"><?= htmlspecialchars($errors["purposeError"]) ?></p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="reservationDate">Reservation Date</label>
                    <input type="date" id="reservationDate" name="reservationDate"
                    value="<?= htmlspecialchars($reservation["reservation_date"]) ?>" required>

                    <?php if (isset($errors["dateError"])): ?>
                        <p class="error-message"><?= htmlspecialchars($errors["dateError"]) ?></p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="startTime">Start Time</label>
                    <input type="time" id="startTime" name="startTime"
                    value="<?= htmlspecialchars($reservation["start_time"]) ?>" required>

                    <?php if (isset($errors["startTimeError"])): ?>
                        <p class="error-message"><?= htmlspecialchars($errors["startTimeError"]) ?></p>
                    <?php endif; ?>
                </div>

                <div class="forms">
                    <label for="endTime">End Time</label>
                    <input type="time" id="endTime" name="endTime"
                    value="<?= htmlspecialchars($reservation["end_time"]) ?>" required>

                    <?php if (isset($errors["endTimeError"])): ?>
                        <p class="error-message"><?= htmlspecialchars($errors["endTimeError"]) ?></p>
                    <?php endif; ?>
                </div>

                <?php if (isset($errors["scheduleError"])): ?>
                    <p class="error-message schedule-error">
                        <?= htmlspecialchars($errors["scheduleError"]) ?>
                    </p>
                <?php endif; ?>

                <div class="form-buttons">
                    <button type="submit" name="update" class="reserve-btn">
                        Update Reservation
                    </button>
                </div>

            </form>
        </div>
    </main>
</div>

</body>
</html>