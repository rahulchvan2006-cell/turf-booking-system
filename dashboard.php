<?php
require_once 'includes/header.php';
require_once 'config/db_connect.php';

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// Get stats
$totalBookings = $conn->query("SELECT COUNT(*) as c FROM booking WHERE user_id = $user_id")->fetch_assoc()['c'];
$confirmedBookings = $conn->query("SELECT COUNT(*) as c FROM booking WHERE user_id = $user_id AND booking_status = 'Confirmed'")->fetch_assoc()['c'];
$totalTurfs = $conn->query("SELECT COUNT(*) as c FROM turf WHERE is_available = 1")->fetch_assoc()['c'];
$totalReviews = $conn->query("SELECT COUNT(*) as c FROM reviews WHERE user_id = $user_id")->fetch_assoc()['c'];
?>

<div class="page-container">
    <!-- Hero Section -->
    <div class="dashboard-hero">
        <h1>👋 Welcome back, <?php echo htmlspecialchars($full_name); ?>!</h1>
        <p>Ready to book your next game? Let's find you a perfect turf.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-value"><?php echo $totalBookings; ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-value"><?php echo $confirmedBookings; ?></div>
            <div class="stat-label">Confirmed</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏟️</div>
            <div class="stat-value"><?php echo $totalTurfs; ?></div>
            <div class="stat-label">Available Turfs</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-value"><?php echo $totalReviews; ?></div>
            <div class="stat-label">Reviews Given</div>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="section-header">
        <h2>Quick Actions</h2>
    </div>
    <div class="action-grid">
        <a href="turfs.php" class="action-card">
            <div class="card-icon">🏟️</div>
            <h3>View Turfs</h3>
            <p>Browse all available sports turfs and their details</p>
        </a>
        <a href="book.php" class="action-card">
            <div class="card-icon">📅</div>
            <h3>Book a Turf</h3>
            <p>Reserve your preferred time slot now</p>
        </a>
        <a href="my_bookings.php" class="action-card">
            <div class="card-icon">📋</div>
            <h3>My Bookings</h3>
            <p>View and manage your booking history</p>
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
