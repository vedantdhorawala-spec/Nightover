<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch all active courts
$stmt = mysqli_prepare($conn, "SELECT court_id, court_name, sport_type, hourly_rate FROM courts WHERE status = 'Active'");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<section class="hero">
    <h1>Play Under the Lights at <span>NightOver</span></h1>
    <p>Premier floodlit Box Cricket & 5v5 Football Turfs. Check real-time slot availability and lock your game in seconds.</p>
    <a href="slots.php" class="btn">Check Available Slots</a>
    <a href="book.php" class="btn btn-outline" style="margin-left: 10px;">Book Now</a>
</section>

<h2>Our Active Arenas</h2>
<p style="color: var(--text-muted);">Open daily from 06:00 AM to 11:00 PM</p>

<div class="grid-3">
    <?php while ($court = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <h3><?php echo clean($court['court_name']); ?></h3>
            <p style="color: var(--text-muted);">Sport: <strong><?php echo clean($court['sport_type']); ?></strong></p>
            <div class="price-tag">₹<?php echo number_format($court['hourly_rate'], 2); ?> <span style="font-size: 0.9rem; color: var(--text-muted);">/ hour</span></div>
            <a href="slots.php?date=<?php echo date('Y-m-d'); ?>&court_id=<?php echo $court['court_id']; ?>" class="btn btn-sm">View Slots</a>
            <a href="book.php?court_id=<?php echo $court['court_id']; ?>" class="btn btn-outline btn-sm" style="margin-left: 6px;">Book Arena</a>
        </div>
    <?php endwhile; ?>
</div>

<?php
mysqli_stmt_close($stmt);
require_once 'includes/footer.php';
?>