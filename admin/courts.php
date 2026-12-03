<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$error   = "";

// 1. Add New Court
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_court'])) {
    $court_name  = trim($_POST['court_name']);
    $sport_type  = trim($_POST['sport_type']);
    $hourly_rate = (float)$_POST['hourly_rate'];

    if (empty($court_name) || empty($sport_type) || $hourly_rate <= 0) {
        $error = "Please enter valid court details and a positive hourly rate.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO courts (court_name, sport_type, hourly_rate, status) VALUES (?, ?, ?, 'Active')");
        mysqli_stmt_bind_param($stmt, "ssd", $court_name, $sport_type, $hourly_rate);
        if (mysqli_stmt_execute($stmt)) {
            $message = "New court added successfully.";
        }
        mysqli_stmt_close($stmt);
    }
}

// 2. Edit Court Name / Rate / Sport
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_court'])) {
    $court_id    = (int)$_POST['court_id'];
    $court_name  = trim($_POST['court_name']);
    $sport_type  = trim($_POST['sport_type']);
    $hourly_rate = (float)$_POST['hourly_rate'];

    if ($court_id > 0 && !empty($court_name) && $hourly_rate > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE courts SET court_name = ?, sport_type = ?, hourly_rate = ? WHERE court_id = ?");
        mysqli_stmt_bind_param($stmt, "ssdi", $court_name, $sport_type, $hourly_rate, $court_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Court details updated.";
        }
        mysqli_stmt_close($stmt);
    }
}

// 3. Toggle Active / Inactive Status
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['toggle_status'])) {
    $court_id   = (int)$_POST['court_id'];
    $new_status = ($_POST['current_status'] === 'Active') ? 'Inactive' : 'Active';

    $stmt = mysqli_prepare($conn, "UPDATE courts SET status = ? WHERE court_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_status, $court_id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "Court status changed to " . $new_status . ".";
    }
    mysqli_stmt_close($stmt);
}

// Check if editing a specific court
$edit_court = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM courts WHERE court_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $edit_court = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$all_courts = mysqli_query($conn, "SELECT * FROM courts ORDER BY court_id ASC");

require_once '../includes/header.php';
?>

<h2>Manage Arenas & Hourly Pricing</h2>

<?php if ($message): ?><div class="alert alert-success"><?php echo clean($message); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo clean($error); ?></div><?php endif; ?>

<!-- Add or Edit Court Form -->
<div class="card" style="margin: 20px 0;">
    <h3><?php echo $edit_court ? "Edit Court: " . clean($edit_court['court_name']) : "Add New Court"; ?></h3>
    <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end; margin-top: 12px;">
        <?php if ($edit_court): ?>
            <input type="hidden" name="court_id" value="<?php echo $edit_court['court_id']; ?>">
        <?php endif; ?>

        <div class="form-group" style="margin-bottom: 0;">
            <label>Court Name</label>
            <input type="text" name="court_name" required value="<?php echo $edit_court ? clean($edit_court['court_name']) : ''; ?>" placeholder="e.g. Turf Charlie">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sport Type</label>
            <input type="text" name="sport_type" required value="<?php echo $edit_court ? clean($edit_court['sport_type']) : ''; ?>" placeholder="e.g. Box Cricket">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Hourly Rate (₹)</label>
            <input type="number" step="0.01" name="hourly_rate" required value="<?php echo $edit_court ? $edit_court['hourly_rate'] : ''; ?>" placeholder="1200">
        </div>
        <div>
            <?php if ($edit_court): ?>
                <button type="submit" name="edit_court" class="btn">Update Court</button>
                <a href="courts.php" class="btn btn-outline">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_court" class="btn">Add Court</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Courts Table -->
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Court Name</th>
                <th>Sport Type</th>
                <th>Hourly Rate</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($c = mysqli_fetch_assoc($all_courts)): ?>
                <tr>
                    <td><?php echo $c['court_id']; ?></td>
                    <td><strong><?php echo clean($c['court_name']); ?></strong></td>
                    <td><?php echo clean($c['sport_type']); ?></td>
                    <td>₹<?php echo number_format($c['hourly_rate'], 2); ?>/hr</td>
                    <td>
                        <span class="badge <?php echo ($c['status'] === 'Active') ? 'badge-green' : 'badge-red'; ?>">
                            <?php echo clean($c['status']); ?>
                        </span>
                    </td>
                    <td style="display: flex; gap: 8px;">
                        <a href="courts.php?edit=<?php echo $c['court_id']; ?>" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST">
                            <input type="hidden" name="court_id" value="<?php echo $c['court_id']; ?>">
                            <input type="hidden" name="current_status" value="<?php echo $c['status']; ?>">
                            <button type="submit" name="toggle_status" class="btn btn-sm <?php echo ($c['status'] === 'Active') ? 'btn-danger' : ''; ?>">
                                <?php echo ($c['status'] === 'Active') ? 'Deactivate' : 'Activate'; ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>