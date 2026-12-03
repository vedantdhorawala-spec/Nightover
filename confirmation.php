<?php
require_once 'includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$booking_id = (int)$_GET['id'];
$user_id    = $_SESSION['user_id'];

$sql = "SELECT b.*, c.court_name 
        FROM bookings b 
        JOIN courts c ON b.court_id = c.court_id 
        WHERE b.booking_id = ? AND b.user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$booking) {
    header("Location: my_bookings.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="form-box" style="max-width: 580px; border-color: var(--accent-green);">
    <div style="text-align: center; margin-bottom: 20px;">
        <span class="badge badge-green" style="font-size: 0.95rem;">BOOKING CONFIRMED</span>
        <h2 style="margin-top: 10px;">Booking Reference #NO-<?php echo $booking['booking_id']; ?></h2>
        <p style="color: var(--text-muted);">Show this confirmation at the turf counter upon arrival.</p>
    </div>

    <table>
        <tr>
            <th>Arena / Court</th>
            <td><strong><?php echo clean($booking['court_name']); ?></strong></td>
        </tr>
        <tr>
            <th>Customer Name</th>
            <td><?php echo clean($booking['customer_name']); ?> (<?php echo clean($booking['customer_phone']); ?>)</td>
        </tr>
        <tr>
            <th>Sport & Players</th>
            <td><?php echo clean($booking['sport_type']); ?> — <?php echo $booking['players_count']; ?> Players</td>
        </tr>
        <tr>
            <th>Date</th>
            <td><?php echo date("d M Y", strtotime($booking['booking_date'])); ?></td>
        </tr>
        <tr>
            <th>Time Slot</th>
            <td><?php echo substr($booking['start_time'], 0, 5) . " to " . substr($booking['end_time'], 0, 5); ?> (<?php echo $booking['total_hours']; ?> hrs)</td>
        </tr>
        <tr>
            <th>Total Amount</th>
            <td style="color: var(--accent-green); font-weight: bold; font-size: 1.1rem;">₹<?php echo number_format($booking['total_amount'], 2); ?></td>
        </tr>
        <tr>
            <th>Payment Status</th>
            <td><span class="badge badge-yellow"><?php echo clean($booking['payment_status']); ?> (Pay at Venue)</span></td>
        </tr>
    </table>

    <div style="margin-top: 22px; display: flex; gap: 10px; justify-content: center;">
        <a href="my_bookings.php" class="btn">View My Bookings</a>
        <a href="index.php" class="btn btn-outline">Back to Home</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>