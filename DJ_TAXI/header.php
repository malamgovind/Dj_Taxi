<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<head>
    <meta charset="UTF-8">
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="css/header.css">
</head>

<body>
    <header>
        <div class="logo">
            <h1>Dj_Taxi</h1>
        </div>
        <nav>
            <a href="index.php" class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Home
            </a>

            <a href="review.php" class="<?= ($currentPage == 'review.php') ? 'active' : '' ?>">
                review
            </a>

            <a href="login.php" class="<?= ($currentPage == 'login.php') ? 'active' : '' ?>">
                <i class="fas fa-user"></i> Login
            </a>

            <a href="about.php" class="<?= ($currentPage == 'about.php') ? 'active' : '' ?>">
                <i class="fa-solid fa-circle-info"></i> About
            </a>
        </nav>
    </header>