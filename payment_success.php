<?php
require_once 'includes/header.php';
require_once 'config/db_connect.php';

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
$stmt = $conn->prepare("SELECT b.*, t.turf_name, t.location, p.payment_method, p.transaction_id, p.paid_at FROM booking b JOIN turf t ON b.turf_id = t.turf_id JOIN payment p ON b.booking_id = p.booking_id WHERE b.booking_id = ? AND b.user_id = ?");
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<div class="page-container">
    <div class="success-container">
        <div class="success-card">
            <div class="success-icon">🎉</div>
            <h1>Booking Confirmed!</h1>
            <p>Your turf has been successfully booked.</p>

            <?php if ($data): ?>
            <div class="success-details">
                <div class="detail-row"><span>Booking ID</span><span>#<?php echo $data['booking_id']; ?></span></div>
                <div class="detail-row"><span>Turf</span><span><?php echo htmlspecialchars($data['turf_name']); ?></span></div>
                <div class="detail-row"><span>Location</span><span><?php echo htmlspecialchars($data['location']); ?></span></div>
                <div class="detail-row"><span>Date</span><span><?php echo date('d M Y', strtotime($data['booking_date'])); ?></span></div>
                <div class="detail-row"><span>Time</span><span><?php echo date('h:i A', strtotime($data['start_time'])) . ' - ' . date('h:i A', strtotime($data['end_time'])); ?></span></div>
                <div class="detail-row"><span>Payment</span><span><?php echo $data['payment_method']; ?></span></div>
                <div class="detail-row"><span>Transaction</span><span><?php echo $data['transaction_id']; ?></span></div>
                <hr style="border:none;border-top:1px solid var(--border);margin:0.5rem 0;">
                <div class="detail-row"><span style="font-weight:700;">Amount Paid</span><span style="color:var(--accent);font-weight:800;font-size:1.2rem;">₹<?php echo number_format($data['total_amount'], 2); ?></span></div>
            </div>
            <?php endif; ?>

            <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap;">
                <a href="my_bookings.php" class="btn btn-primary" style="flex:1;">📋 My Bookings</a>
                <a href="dashboard.php" class="btn btn-secondary" style="flex:1;">🏠 Dashboard</a>
            </div>
        </div>
    </div>
</div>

<?php $stmt->close(); $conn->close(); require_once 'includes/footer.php'; ?>
