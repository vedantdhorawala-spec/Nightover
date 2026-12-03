<?php
// Determine path prefix depending on whether the page is inside /admin/
$is_admin_folder = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$base = $is_admin_folder ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NightOver | Box Cricket & Turf Booking</title>
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-flex">
        <a href="<?php echo $base; ?>index.php" class="brand">Night<span>Over</span></a>
        <ul class="nav-links">
            <?php if ($is_admin_folder && isset($_SESSION['admin_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="courts.php">Manage Courts</a></li>
                <li><a href="bookings.php">All Bookings</a></li>
                <li><a href="logout.php" class="btn-nav-danger">Admin Logout</a></li>
            <?php elseif (isset($_SESSION['user_id'])): ?>
                <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                <li><a href="<?php echo $base; ?>slots.php">Check Slots</a></li>
                <li><a href="<?php echo $base; ?>book.php">Book Turf</a></li>
                <li><a href="<?php echo $base; ?>my_bookings.php">My Bookings</a></li>
                <li><a href="<?php echo $base; ?>logout.php" class="btn-nav-danger">Logout (<?php echo clean($_SESSION['user_name']); ?>)</a></li>
            <?php else: ?>
                <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                <li><a href="<?php echo $base; ?>slots.php">Check Slots</a></li>
                <li><a href="<?php echo $base; ?>login.php">Login</a></li>
                <li><a href="<?php echo $base; ?>register.php" class="btn-nav-primary">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<main class="container main-content">