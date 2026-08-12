<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

if (isset($_POST["cancel"])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="logout-container">
    <div class="logout-box">
        <h2>Logout</h2>
        <p>Are you sure you want to logout?</p>

        <form method="POST" action="logout.php">
            <button type="submit" name="cancel">Cancel</button>
            <button type="submit" name="logout">Yes, Logout</button>
        </form>
    </div>
</div>

</body>
</html>