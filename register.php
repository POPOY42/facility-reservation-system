<?php

include "functions.php";

$pdo = pdo_connect_mysql();
$errors = [];

if (isset($_POST["submit"])) {

    $studentID = trim($_POST["studentID"]);
    $fullName = trim($_POST["fullName"]);
    $phoneNumber = trim($_POST["phoneNumber"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    if (empty($studentID)) {
        $errors[] = "Student ID is required.";
    }

    if (!empty($studentID) && !preg_match('/^\d{10}$/', $studentID)) {
        $errors[] = "Student ID must contain exactly 10 digits.";
    }

    if (empty($fullName)) {
        $errors[] = "Full name is required.";
    }

    if (empty($phoneNumber)) {
        $errors[] = "Phone number is required.";
    }

    if (!empty($phoneNumber) && !preg_match('/^09\d{9}$/', $phoneNumber)) {
        $errors[] = "Phone number must contain 11 digits and start with 09.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (!empty($password) && strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if (empty($confirmPassword)) {
        $errors[] = "Confirm password is required.";
    }

    if (!empty($password) && !empty($confirmPassword) && $password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }



    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE student_id = ?"
        );

        $stmt->execute([$studentID]);

        if ($stmt->fetch()) {
            $errors[] = "Student ID is already registered.";
        }
    }

    // INSERT USER
    if (empty($errors)) {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $pdo->prepare(
            "INSERT INTO users
            (student_id, full_name, phone_number, password)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $studentID,
            $fullName,
            $phoneNumber,
            $hashedPassword
        ]);

        header("Location: login.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/register.css">
</head>

<body>
<div class="register-container">

    <div class="register-card">
        <h1>Create an Account</h1>
        <p class="dis" >Register to Reserve School Facilities</p>
        <form action="register.php" method="POST">
            <!-- STUDENT ID INPUT -->
            <div class="form-group">
                <label for="studentID">Student ID</label>
                <input
                    type="text"
                    id="studentID"
                    name="studentID"
                    maxlength="10"
                    placeholder="Enter your student ID"
                    value="<?= isset($studentID) ? htmlspecialchars($studentID) : '' ?>"
                    required
                >
            </div>

            <!-- FULL NAME INPUT -->
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input
                    type="text"
                    id="fullName"
                    name="fullName"
                    placeholder="Enter your full name"
                    value="<?= isset($fullName) ? htmlspecialchars($fullName) : '' ?>"
                    required
                >
            </div>

            <!-- PHONE NUMBER INPUT -->
            <div class="form-group">
                <label for="phoneNumber">Phone Number</label>
                <input
                    type="text"
                    id="phoneNumber"
                    name="phoneNumber"
                    maxlength="11"
                    placeholder="09XXXXXXXXX"
                    value="<?= isset($phoneNumber) ? htmlspecialchars($phoneNumber) : '' ?>"
                    required
                >
            </div>

            <!-- PASSWORD INPUT -->
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <!-- CONFIRM PASSWORD INPUT -->
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input
                    type="password"
                    id="confirmPassword"
                    name="confirmPassword"
                    placeholder="Confirm your password"
                    required
                >
            </div>

            <!-- ERROR MESSAGES -->
            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <button type="submit" name="submit">Register</button>
        </form>

        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>
</body>
</html>