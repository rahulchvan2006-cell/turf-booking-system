<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Multi-Sport Turf Booking System - Book your favourite sports turf online">
    <title>TurfBook - <?php echo ucfirst(str_replace('.php', '', $current_page)); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-brand">
            <span class="nav-logo">⚽</span>
            <span class="nav-title">TurfBook</span>
        </div>
        <div class="nav-links" id="navLinks">
            <a href="dashboard.php" class="nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a href="turfs.php" class="nav-link <?php echo $current_page === 'turfs.php' ? 'active' : ''; ?>">
                <span class="nav-icon">🏟️</span> Turfs
            </a>
            <a href="book.php" class="nav-link <?php echo $current_page === 'book.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📅</span> Book Turf
            </a>
            <a href="my_bookings.php" class="nav-link <?php echo $current_page === 'my_bookings.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📋</span> My Bookings
            </a>
            <a href="logout.php" class="nav-link nav-logout">
                <span class="nav-icon">🚪</span> Logout
            </a>
        </div>
        <div class="nav-right">
            <button class="theme-toggle" id="themeToggle" title="Toggle Theme">🌙</button>
            <button class="nav-hamburger" id="navHamburger">☰</button>
        </div>
    </nav>
