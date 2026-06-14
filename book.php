<?php
require_once 'includes/header.php';
require_once 'config/db_connect.php';

$error = "";
$success = "";
$user_id = $_SESSION['user_id'];
$selected_turf = isset($_GET['turf_id']) ? intval($_GET['turf_id']) : 0;

// Get all turfs for dropdown
$turfs = $conn->query("SELECT turf_id, turf_name, price FROM turf WHERE is_available = 1 ORDER BY turf_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $turf_id = intval($_POST['turf_id']);
    $booking_date = $conn->real_escape_string($_POST['booking_date']);
    $start_time = $conn->real_escape_string($_POST['start_time']);
    $end_time = $conn->real_escape_string($_POST['end_time']);
    $total_amount = floatval($_POST['total_amount']);

    // Check for duplicate booking
    $dup = $conn->prepare("SELECT booking_id FROM booking WHERE turf_id = ? AND booking_date = ? AND start_time = ? AND booking_status != 'Cancelled'");
    $dup->bind_param("iss", $turf_id, $booking_date, $start_time);
    $dup->execute();
    if ($dup->get_result()->num_rows > 0) {
        $error = "This slot is already booked! Please choose a different time.";
    } else {
        $stmt = $conn->prepare("INSERT INTO booking (user_id, turf_id, booking_date, start_time, end_time, total_amount, booking_status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("iisssd", $user_id, $turf_id, $booking_date, $start_time, $end_time, $total_amount);
        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;
            header("Location: payment.php?booking_id=" . $booking_id);
            exit();
        } else {
            $error = "Booking failed. Please try again.";
        }
        $stmt->close();
    }
    $dup->close();
}
?>

<div class="page-container">
    <div class="form-container">
        <div class="form-card">
            <h2>📅 Book a Turf</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" onsubmit="return validateBookingForm()">
                <div class="form-group">
                    <label for="turf_id">Select Turf</label>
                    <select id="turf_id" name="turf_id" required onchange="calculateTotal()">
                        <option value="">-- Choose a Turf --</option>
                        <?php while ($t = $turfs->fetch_assoc()): ?>
                            <option value="<?php echo $t['turf_id']; ?>"
                                data-price="<?php echo $t['price']; ?>"
                                <?php echo ($selected_turf == $t['turf_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($t['turf_name']); ?> — ₹<?php echo number_format($t['price'], 0); ?>/hr
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="booking_date">Booking Date</label>
                    <input type="date" id="booking_date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="start_time">Start Time</label>
                        <input type="time" id="start_time" name="start_time" required onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label for="end_time">End Time</label>
                        <input type="time" id="end_time" name="end_time" required onchange="calculateTotal()">
                    </div>
                </div>

                <div class="form-group" style="background:var(--input-bg);padding:1rem;border-radius:var(--radius-sm);text-align:center;">
                    <label style="margin-bottom:0.5rem;">Estimated Total</label>
                    <div id="total_amount_display" style="font-size:1.8rem;font-weight:800;color:var(--accent);">₹0.00</div>
                </div>

                <input type="hidden" id="total_amount" name="total_amount" value="0">
                <button type="submit" class="btn btn-primary">🎯 Proceed to Payment</button>
            </form>
        </div>
    </div>
</div>

<?php $conn->close(); require_once 'includes/footer.php'; ?>
