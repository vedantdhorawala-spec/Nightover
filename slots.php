<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$today = date('Y-m-d');// Aaj ni date le chhe
$selected_date = isset($_GET['date']) && $_GET['date'] >= $today ? $_GET['date'] : $today;

// Fetch active courts
$courts_res = mysqli_query($conn, "SELECT * FROM courts WHERE status = 'Active'");
$courts = [];
while ($row = mysqli_fetch_assoc($courts_res)) {
    $courts[] = $row;
}

// Fetch all confirmed bookings for the selected date
$stmt = mysqli_prepare($conn, "SELECT court_id, start_time, end_time FROM bookings WHERE booking_date = ? AND booking_status = 'Confirmed'");
mysqli_stmt_bind_param($stmt, "s", $selected_date);
mysqli_stmt_execute($stmt);
$bookings_res = mysqli_stmt_get_result($stmt);

$booked_ranges = [];
while ($b = mysqli_fetch_assoc($bookings_res)) {
    $booked_ranges[$b['court_id']][] = [
        'start' => (int)substr($b['start_time'], 0, 2),
        'end'   => (int)substr($b['end_time'], 0, 2)
    ];
}
mysqli_stmt_close($stmt);

$current_hour = (int)date('H');//System (server) no atyar no kalak le chhe
?>

<h2>Check Slot Availability</h2>
<p style="color: var(--text-muted); margin-bottom: 20px;">Select a date to view open hourly slots. Click any green slot to book directly.</p>

<form method="GET" class="card" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 25px;">
    <div class="form-group" style="margin-bottom: 0; min-width: 220px;">
        <label>Select Date</label>
        <input type="date" name="date" min="<?php echo $today; ?>" value="<?php echo clean($selected_date); ?>" required>
    </div>
    <button type="submit" class="btn">Check Slots</button>
</form>

<?php foreach ($courts as $court): ?>
    <div class="card" style="margin-bottom: 22px;">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
            <h3><?php echo clean($court['court_name']); ?> (<?php echo clean($court['sport_type']); ?>)</h3>
            <span class="price-tag" style="margin: 0;">₹<?php echo number_format($court['hourly_rate'], 2); ?>/hr</span>
        </div>

        <div class="slot-grid">
            <?php
            // Loop from 06:00 (6) to 22:00 (22 -> ends at 23:00)
            for ($hour = 6; $hour < 23; $hour++):
                $slot_start = sprintf("%02d:00", $hour);
                $slot_end   = sprintf("%02d:00", $hour + 1);
                $label      = $slot_start . " - " . $slot_end;

                // Check if time has already passed today
                $is_past = ($selected_date === $today && $hour <= $current_hour);

                // Check if this 1-hour slot overlaps with any confirmed booking
                $is_booked = false;
                if (isset($booked_ranges[$court['court_id']])) {
                    foreach ($booked_ranges[$court['court_id']] as $range) {
                        if ($hour < $range['end'] && ($hour + 1) > $range['start']) {
                            $is_booked = true;
                            break;
                        }
                    }
                }
            ?>
                <?php if ($is_past): ?>
                    <div class="slot-box slot-past"><?php echo $label; ?><br><small>Passed</small></div>
                <?php elseif ($is_booked): ?>
                    <div class="slot-box slot-booked"><?php echo $label; ?><br><small>Booked</small></div>
                <?php else: ?>
                    <a href="book.php?court_id=<?php echo $court['court_id']; ?>&date=<?php echo clean($selected_date); ?>&start=<?php echo $slot_start; ?>&end=<?php echo $slot_end; ?>" class="slot-box slot-available">
                        <?php echo $label; ?><br><small>Available</small>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>