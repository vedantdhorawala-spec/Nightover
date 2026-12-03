<?php
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Handle booking cancellation
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cancel_booking_id'])) {
    $cancel_id = (int)$_POST['cancel_booking_id'];

    // Ensure booking belongs to logged-in user and is currently Confirmed
    $cancel_stmt = mysqli_prepare($conn, "UPDATE bookings SET booking_status = 'Cancelled' WHERE booking_id = ? AND user_id = ? AND booking_status = 'Confirmed'");
    mysqli_stmt_bind_param($cancel_stmt, "ii", $cancel_id, $user_id);

    if (mysqli_stmt_execute($cancel_stmt) && mysqli_stmt_affected_rows($cancel_stmt) > 0) {
        $message = "Booking #NO-" . $cancel_id . " has been cancelled.";
    }
    mysqli_stmt_close($cancel_stmt);
}

// Fetch user's bookings
$sql = "SELECT b.*, c.court_name 
        FROM bookings b 
        JOIN courts c ON b.court_id = c.court_id 
        WHERE b.user_id = ? 
        ORDER BY b.booking_date DESC, b.start_time DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

require_once 'includes/header.php';
?>

<h2>My Turf Bookings</h2>
<p style="color: var(--text-muted); margin-bottom: 15px;">Manage your upcoming and past reservations.</p>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo clean($message); ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Court</th>
                <th>Date & Time</th>
                <th>Sport / Players</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="8" style="text-align: center;">You haven't made any bookings yet. <a href="book.php" style="color: var(--accent-green);">Book now!</a></td></tr>
            <?php endif; ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>#NO-<?php echo $row['booking_id']; ?></td>
                    <td><strong><?php echo clean($row['court_name']); ?></strong></td>
                    <td>
                        <?php echo date("d M Y", strtotime($row['booking_date'])); ?><br>
                        <small style="color: var(--text-muted);"><?php echo substr($row['start_time'], 0, 5) . " - " . substr($row['end_time'], 0, 5); ?></small>
                    </td>
                    <td><?php echo clean($row['sport_type']); ?> (<?php echo $row['players_count']; ?>)</td>
                    <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                    <td>
                        <span class="badge <?php echo ($row['payment_status'] === 'Paid') ? 'badge-green' : 'badge-yellow'; ?>">
                            <?php echo clean($row['payment_status']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?php echo ($row['booking_status'] === 'Confirmed') ? 'badge-green' : 'badge-red'; ?>">
                            <?php echo clean($row['booking_status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['booking_status'] === 'Confirmed'): ?>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                <input type="hidden" name="cancel_booking_id" value="<?php echo $row['booking_id']; ?>">
                                <button type="submit" class="btn btn-danger">Cancel</button>
                            </form>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
mysqli_stmt_close($stmt);
require_once 'includes/footer.php';
?>