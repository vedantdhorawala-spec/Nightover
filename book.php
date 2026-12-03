<?php
require_once 'includes/db.php';

// Require customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?login_required=1");
    exit();
}

$today = date('Y-m-d');
$error = "";

// Pre-fill values from GET parameters if clicked from slots.php
$pre_court = isset($_GET['court_id']) ? (int)$_GET['court_id'] : 0;
$pre_date  = isset($_GET['date']) ? $_GET['date'] : $today;
$pre_start = isset($_GET['start']) ? $_GET['start'] : "18:00";
$pre_end   = isset($_GET['end']) ? $_GET['end'] : "19:00";

// Fetch active courts for dropdown
$courts_res = mysqli_query($conn, "SELECT * FROM courts WHERE status = 'Active'");
$courts = [];
while ($row = mysqli_fetch_assoc($courts_res)) {
    $courts[$row['court_id']] = $row;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id        = $_SESSION['user_id'];
    $court_id       = (int)$_POST['court_id'];
    $customer_name  = trim($_POST['customer_name']);
    $customer_phone = trim($_POST['customer_phone']);
    $sport_type     = trim($_POST['sport_type']);
    $players_count  = (int)$_POST['players_count'];
    $booking_date   = $_POST['booking_date'];
    $start_time     = $_POST['start_time']; // e.g., "18:00"
    $end_time       = $_POST['end_time'];   // e.g., "20:00"

    $start_hour = (int)substr($start_time, 0, 2);
    $end_hour   = (int)substr($end_time, 0, 2);
    $now_date   = date('Y-m-d');
    $now_time   = date('H:i');

    // 1. Validate inputs & reject past dates/times
    if (!isset($courts[$court_id])) {
        $error = "Selected court is invalid or inactive.";
    } elseif (empty($customer_name) || !preg_match("/^[0-9]{10}$/", $customer_phone)) {
        $error = "Please provide a valid name and 10-digit phone number.";
    } elseif ($players_count < 2 || $players_count > 30) {
        $error = "Players count must be between 2 and 30.";
    } elseif ($booking_date < $now_date) {
        $error = "You cannot book a slot for a past date.";
        // this is show passed slote
    } elseif ($booking_date === $now_date && $start_time <= $now_time) {
        $error = "You cannot book a time slot that has already started or passed.";
    } elseif ($end_hour <= $start_hour) {
        $error = "End time must be after start time.";
    } else {
        $start_sql = $start_time . ":00";
        $end_sql   = $end_time . ":00";

        // 2. CORE LOGIC: Check for overlapping bookings on the same court & date
        // Two intervals [StartA, EndA) and [StartB, EndB) overlap if StartA < EndB AND EndA > StartB
        $overlap_sql = "SELECT booking_id FROM bookings 
                        WHERE court_id = ? 
                          AND booking_date = ? 
                          AND booking_status = 'Confirmed'
                          AND (start_time < ? AND end_time > ?)";
        $check_stmt = mysqli_prepare($conn, $overlap_sql);
        mysqli_stmt_bind_param($check_stmt, "isss", $court_id, $booking_date, $end_sql, $start_sql);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = "Sorry! This court is already booked during part or all of your selected time range.";
        } else {
            // 3. CORE LOGIC: Calculate duration & total price
            $total_hours  = $end_hour - $start_hour;
            $hourly_rate  = (float)$courts[$court_id]['hourly_rate'];
            $total_amount = $total_hours * $hourly_rate;

            // Insert confirmed booking
            $insert_sql = "INSERT INTO bookings 
                (user_id, court_id, customer_name, customer_phone, sport_type, players_count, booking_date, start_time, end_time, total_hours, total_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $ins_stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param(
                $ins_stmt,
                "iisssisssid",
                $user_id, $court_id, $customer_name, $customer_phone, $sport_type,
                $players_count, $booking_date, $start_sql, $end_sql, $total_hours, $total_amount
            );

            if (mysqli_stmt_execute($ins_stmt)) {
                $new_booking_id = mysqli_insert_id($conn);
                header("Location: confirmation.php?id=" . $new_booking_id);
                exit();
            } else {
                $error = "Could not complete booking. Please try again.";
            }
            mysqli_stmt_close($ins_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

require_once 'includes/header.php';
?>

<div class="form-box" style="max-width: 600px;">
    <h2 style="margin-bottom: 18px;">Book a Turf / Box Cricket Slot</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo clean($error); ?></div>
    <?php endif; ?>

    <form method="POST" id="bookingForm">
        <div class="form-group">
            <label>Select Arena / Court</label>
            <select name="court_id" id="court_id" required>
                <?php foreach ($courts as $c): ?>
                    <option value="<?php echo $c['court_id']; ?>" 
                            data-rate="<?php echo $c['hourly_rate']; ?>"
                            <?php echo ($pre_court == $c['court_id']) ? 'selected' : ''; ?>>
                        <?php echo clean($c['court_name']); ?> (₹<?php echo number_format($c['hourly_rate'], 0); ?>/hr)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Player / Captain Name</label>
                <input type="text" name="customer_name" value="<?php echo clean($_SESSION['user_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Contact Phone (10 Digits)</label>
                <input type="text" name="customer_phone" id="customer_phone" maxlength="10" value="<?php echo clean($_SESSION['user_phone']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Sport Type</label>
                <select name="sport_type" required>
                    <option value="Box Cricket">Box Cricket</option>
                    <option value="5v5 Football">5v5 Football</option>
                    <option value="7v7 Football">7v7 Football</option>
                </select>
            </div>
            <div class="form-group">
                <label>Number of Players</label>
                <input type="number" name="players_count" id="players_count" min="2" max="30" value="12" required>
            </div>
        </div>

        <div class="form-group">
            <label>Booking Date</label>
            <input type="date" name="booking_date" min="<?php echo $today; ?>" value="<?php echo clean($pre_date); ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Start Time</label>
                <select name="start_time" id="start_time" required>
                    <?php for ($h = 6; $h < 23; $h++): $t = sprintf("%02d:00", $h); ?>
                        <option value="<?php echo $t; ?>" <?php echo ($pre_start === $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label>End Time</label>
                <select name="end_time" id="end_time" required>
                    <?php for ($h = 7; $h <= 23; $h++): $t = sprintf("%02d:00", $h); ?>
                        <option value="<?php echo $t; ?>" <?php echo ($pre_end === $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="price-summary">
            <div>
                <span style="color: var(--text-muted);">Duration:</span> <strong id="calc_hours">1 Hour</strong>
            </div>
            <div>
                <span style="color: var(--text-muted);">Total Payable:</span> <strong id="calc_total" style="color: var(--accent-green); font-size: 1.2rem;">₹0.00</strong>
            </div>
        </div>

        <button type="submit" class="btn" style="width: 100%;">Confirm Booking</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>