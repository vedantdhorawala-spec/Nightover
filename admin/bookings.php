<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle Admin Actions (Mark Paid or Cancel Booking)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];

    if (isset($_POST['mark_paid'])) {
        $stmt = mysqli_prepare($conn, "UPDATE bookings SET payment_status = 'Paid' WHERE booking_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $booking_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Booking #NO-" . $booking_id . " marked as Paid.";
        }
        mysqli_stmt_close($stmt);
    }

    if (isset($_POST['cancel_booking'])) {
        $stmt = mysqli_prepare($conn, "UPDATE bookings SET booking_status = 'Cancelled' WHERE booking_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $booking_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Booking #NO-" . $booking_id . " has been Cancelled.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch all bookings joined with court and user details
$sql = "SELECT b.*, c.court_name, u.email 
        FROM bookings b 
        JOIN courts c ON b.court_id = c.court_id 
        JOIN users u ON b.user_id = u.user_id 
        ORDER BY b.booking_date DESC, b.start_time DESC";
$result = mysqli_query($conn, $sql);

require_once '../includes/header.php';
?>

<h2>All Customer Bookings</h2>
<p style="color: var(--text-muted); margin-bottom: 15px;">Verify venue payments or cancel reservations.</p>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo clean($message); ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Court</th>
                <th>Date & Slot</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Admin Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>#NO-<?php echo $row['booking_id']; ?></td>
                    <td>
                        <strong><?php echo clean($row['customer_name']); ?></strong><br>
                        <small style="color: var(--text-muted);"><?php echo clean($row['customer_phone']); ?></small>
                    </td>
                    <td><?php echo clean($row['court_name']); ?></td>
                    <td>
                        <?php echo date("d M Y", strtotime($row['booking_date'])); ?><br>
                        <small style="color: var(--text-muted);"><?php echo substr($row['start_time'], 0, 5) . " - " . substr($row['end_time'], 0, 5); ?></small>
                    </td>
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
                        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                            <?php if ($row['booking_status'] === 'Confirmed' && $row['payment_status'] === 'Pending'): ?>
                                <form method="POST">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                    <button type="submit" name="mark_paid" class="btn btn-sm">Mark Paid</button>
                                </form>
                            <?php endif; ?>

                            <?php if ($row['booking_status'] === 'Confirmed'): ?>
                                <form method="POST" onsubmit="return confirm('Cancel this customer booking?');">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                    <button type="submit" name="cancel_booking" class="btn btn-danger">Cancel</button>
                                </form>
                            <?php endif; ?>

                            <?php if ($row['booking_status'] === 'Cancelled'): ?>
                                <span style="color: var(--text-muted); font-size: 0.85rem;">No actions</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>