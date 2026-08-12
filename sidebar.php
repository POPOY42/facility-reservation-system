<?php
    $currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <div class="system-title">
        <h2>PSU Lubao <br>Facility Reservation</h2>
    </div>

    <nav class="sidebar-nav">
        <a href="dashboard.php"
           class="<?= $currentPage == "dashboard.php" ? "active" : "" ?>"
        >
            Dashboard
        </a>
        <a href="read.php"
           class="<?=  $currentPage == "read.php" ? "active" : "" ?>"
        >
            Reservations    
        </a>

        <a href="create.php"
           class="<?= $currentPage == "create.php" ? "active" : "" ?>"
        >
            My Reservations
        </a>
        <a href="logout.php">Logout</a>
    </nav>
</aside>
