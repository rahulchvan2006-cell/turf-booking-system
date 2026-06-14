<?php
require_once 'includes/header.php';
require_once 'config/db_connect.php';

$error = "";
$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

if ($booking_id === 0) {
    header("Location: book.php");
    exit();
}

// Get booking details
$stmt = $conn->prepare("SELECT b.*, t.turf_name, t.location FROM booking b JOIN turf t ON b.turf_id = t.turf_id WHERE b.booking_id = ? AND b.user_id = ?");
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $amount = $booking['total_amount'];
    $txn_id = 'TXN' . date('Ymd') . str_pad($booking_id, 4, '0', STR_PAD_LEFT);

    $pay = $conn->prepare("INSERT INTO payment (booking_id, payment_method, payment_status, amount, transaction_id) VALUES (?, ?, 'Completed', ?, ?)");
    $pay->bind_param("isds", $booking_id, $payment_method, $amount, $txn_id);

    if ($pay->execute()) {
        $conn->query("UPDATE booking SET booking_status = 'Confirmed' WHERE booking_id = $booking_id");
        header("Location: payment_success.php?booking_id=" . $booking_id);
        exit();
    } else {
        $error = "Payment failed. Please try again.";
    }
    $pay->close();
}
$stmt->close();
?>

<div class="page-container">
    <div class="form-container">
        <div class="form-card">
            <h2>💳 Complete Payment</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Booking Summary -->
            <div style="background:var(--input-bg);padding:1.2rem;border-radius:var(--radius-sm);margin-bottom:1.5rem;">
                <div style="display:flex;justify-content:space-between;padding:0.3rem 0;font-size:0.9rem;">
                    <span style="color:var(--text-secondary);">Turf</span>
                    <span style="font-weight:600;"><?php echo htmlspecialchars($booking['turf_name']); ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:0.3rem 0;font-size:0.9rem;">
                    <span style="color:var(--text-secondary);">Location</span>
                    <span style="font-weight:600;"><?php echo htmlspecialchars($booking['location']); ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:0.3rem 0;font-size:0.9rem;">
                    <span style="color:var(--text-secondary);">Date</span>
                    <span style="font-weight:600;"><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:0.3rem 0;font-size:0.9rem;">
                    <span style="color:var(--text-secondary);">Time</span>
                    <span style="font-weight:600;"><?php echo date('h:i A', strtotime($booking['start_time'])) . ' - ' . date('h:i A', strtotime($booking['end_time'])); ?></span>
                </div>
                <hr style="border:none;border-top:1px solid var(--border);margin:0.5rem 0;">
                <div style="display:flex;justify-content:space-between;padding:0.3rem 0;">
                    <span style="font-weight:700;font-size:1rem;">Total</span>
                    <span style="font-weight:800;font-size:1.3rem;color:var(--accent);">₹<?php echo number_format($booking['total_amount'], 2); ?></span>
                </div>
            </div>

            <form method="POST" action="">
                <label style="display:block;font-size:0.85rem;font-weight:600;color:var(--text-secondary);margin-bottom:0.8rem;">Select Payment Method</label>

                <div class="payment-methods">
                    <div class="payment-method active" data-method="UPI" onclick="selectPaymentMethod('UPI')">
                        <div class="method-icon">📱</div>
                        <div class="method-name">UPI</div>
                    </div>
                    <div class="payment-method" data-method="Card" onclick="selectPaymentMethod('Card')">
                        <div class="method-icon">💳</div>
                        <div class="method-name">Card</div>
                    </div>
                    <div class="payment-method" data-method="Cash" onclick="selectPaymentMethod('Cash')">
                        <div class="method-icon">💵</div>
                        <div class="method-name">Cash</div>
                    </div>
                </div>

                <input type="hidden" name="payment_method" id="selected-method" value="UPI">

                <!-- UPI Fields -->
                <div class="payment-fields active" id="UPI-fields">
                    <div class="form-group">
                        <label>UPI ID</label>
                        <input type="text" placeholder="yourname@upi">
                    </div>
                </div>

                <!-- Card Fields -->
                <div class="payment-fields" id="Card-fields">
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" placeholder="1234 5678 9012 3456" maxlength="19">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="text" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="password" placeholder="•••" maxlength="3">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Card Holder Name</label>
                        <input type="text" placeholder="Name on card">
                    </div>
                </div>

                <!-- Cash Fields -->
                <div class="payment-fields" id="Cash-fields">
                    <div class="alert alert-warning">💵 You can pay in cash at the turf location before your slot starts.</div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top:1rem;">✅ Confirm Payment</button>
            </form>
        </div>
    </div>
</div>

<?php $conn->close(); require_once 'includes/footer.php'; ?>
