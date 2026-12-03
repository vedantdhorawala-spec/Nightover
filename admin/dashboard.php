<?php
require_once '../includes/db.php';

// Session protection for Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$today = date('Y-m-d');

// 1. Summary Metrics Queries
// Today's confirmed bookings count
$stmt1 = mysqli_prepare($conn, "SELECT COUNT(*) AS count FROM bookings WHERE booking_date = ? AND booking_status = 'Confirmed'");
mysqli_stmt_bind_param($stmt1, "s", $today);
mysqli_stmt_execute($stmt1);
$today_bookings_count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt1))['count'];
mysqli_stmt_close($stmt1);

// Today's revenue (Confirmed bookings today)
$stmt2 = mysqli_prepare($conn, "SELECT COALESCE(SUM(total_amount), 0) AS rev FROM bookings WHERE booking_date = ? AND booking_status = 'Confirmed'");
mysqli_stmt_bind_param($stmt2, "s", $today);
mysqli_stmt_execute($stmt2);
$today_revenue = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2))['rev'];
mysqli_stmt_close($stmt2);

// Total collected revenue (All Paid bookings)
$res3 = mysqli_query($conn, "SELECT COALESCE(SUM(total_amount), 0) AS total_paid FROM bookings WHERE payment_status = 'Paid' AND booking_status = 'Confirmed'");
$total_paid_revenue = mysqli_fetch_assoc($res3)['total_paid'];

// Active courts count
$res4 = mysqli_query($conn, "SELECT COUNT(*) AS active_courts FROM courts WHERE status = 'Active'");
$active_courts = mysqli_fetch_assoc($res4)['active_courts'];

// 2. Fetch Today's Bookings List
$list_sql = "SELECT b.*, c.court_name 
             FROM bookings b 
             JOIN courts c ON b.court_id = c.court_id 
             WHERE b.booking_date = ? 
             ORDER BY b.start_time ASC";
$list_stmt = mysqli_prepare($conn, $list_sql);
mysqli_stmt_bind_param($list_stmt, "s", $today);
mysqli_stmt_execute($list_stmt);
$today_list = mysqli_stmt_get_result($list_stmt);

require_once '../includes/header.php';
?>

<h2>Admin Dashboard</h2>
<p style="color: var(--text-muted);">Welcome back, <strong><?php echo clean($_SESSION['admin_user']); ?></strong> | Date: <?php echo date("d M Y"); ?></p>

<div class="grid-3" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 35px;">
    <div class="card">
        <p style="color: var(--text-muted);">Today's Bookings</p>
        <div class="price-tag" style="font-size: 1.8rem; color: var(--accent-green);"><?php echo $today_bookings_count; ?></div>
    </div>
    <div class="card">
        <p style="color: var(--text-muted);">Today's Expected Revenue</p>
        <div class="price-tag" style="font-size: 1.8rem;">₹<?php echo number_format($today_revenue, 2); ?></div>
    </div>
    <div class="card">
        <p style="color: var(--text-muted);">Total Collected (Paid)</p>
        <div class="price-tag" style="font-size: 1.8rem; color: var(--accent-green);">₹<?php echo number_format($total_paid_revenue, 2); ?></div>
    </div>
    <div class="card">
        <p style="color: var(--text-muted);">Active Courts</p>
        <div class="price-tag" style="font-size: 1.8rem;"><?php echo $active_courts; ?></div>
    </div>
</div>

<h3>Today's Schedule (<?php echo date("d M Y"); ?>)</h3>
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Time Slot</th>
                <th>Court</th>
                <th>Customer</th>
                <th>Sport</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($today_list) === 0): ?>
                <tr><td colspan="7" style="text-align: center;">No bookings scheduled for today.</td></tr>
            <?php endif; ?>

            <?php while ($row = mysqli_fetch_assoc($today_list)): ?>
                <tr>
                    <td><strong><?php echo substr($row['start_time'], 0, 5) . " - " . substr($row['end_time'], 0, 5); ?></strong></td>
                    <td><?php echo clean($row['court_name']); ?></td>
                    <td><?php echo clean($row['customer_name']); ?> (<?php echo clean($row['customer_phone']); ?>)</td>
                    <td><?php echo clean($row['sport_type']); ?></td>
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
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
mysqli_stmt_close($list_stmt);
require_once '../includes/footer.php';
?>