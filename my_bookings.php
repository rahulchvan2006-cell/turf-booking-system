<?php
require_once 'includes/header.php';
require_once 'config/db_connect.php';

$user_id = $_SESSION['user_id'];

// Cancel booking action
if (isset($_GET['cancel']) && intval($_GET['cancel']) > 0) {
    $cancel_id = intval($_GET['cancel']);
    $conn->query("UPDATE booking SET booking_status = 'Cancelled' WHERE booking_id = $cancel_id AND user_id = $user_id AND booking_status = 'Pending'");
    header("Location: my_bookings.php");
    exit();
}

$result = $conn->query("SELECT b.*, t.turf_name, t.location FROM booking b JOIN turf t ON b.turf_id = t.turf_id WHERE b.user_id = $user_id ORDER BY b.created_at DESC");
?>

<div class="page-container">
    <div class="section-header">
        <h2>📋 My Bookings</h2>
        <a href="book.php" class="btn btn-primary btn-sm">+ New Booking</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
    <div class="table-container">
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Turf</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $b['booking_id']; ?></td>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($b['turf_name']); ?></td>
                    <td><?php echo htmlspecialchars($b['location']); ?></td>
                    <td><?php echo date('d M Y', strtotime($b['booking_date'])); ?></td>
                    <td><?php echo date('h:i A', strtotime($b['start_time'])) . ' - ' . date('h:i A', strtotime($b['end_time'])); ?></td>
                    <td style="font-weight:700;color:var(--accent);">₹<?php echo number_format($b['total_amount'], 0); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($b['booking_status']); ?>">
                            <?php echo $b['booking_status']; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($b['booking_status'] === 'Pending'): ?>
                            <a href="payment.php?booking_id=<?php echo $b['booking_id']; ?>" class="btn btn-primary btn-sm">Pay</a>
                            <a href="my_bookings.php?cancel=<?php echo $b['booking_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this booking?')">Cancel</a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h3>No bookings yet</h3>
        <p>You haven't booked any turfs. Start by browsing available turfs!</p>
        <a href="turfs.php" class="btn btn-primary" style="margin-top:1rem;display:inline-flex;">🏟️ Browse Turfs</a>
    </div>
    <?php endif; ?>
</div>

<?php $conn->close(); require_once 'includes/footer.php'; ?>
