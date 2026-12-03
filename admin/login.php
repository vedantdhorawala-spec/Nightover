<?php
require_once '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter username and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT admin_id, username, password_hash FROM admins WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($admin = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $admin['password_hash'])) {
                $_SESSION['admin_id']   = $admin['admin_id'];
                $_SESSION['admin_user'] = $admin['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid admin credentials.";
            }
        } else {
            $error = "Invalid admin credentials.";
        }
        mysqli_stmt_close($stmt);
    }
}

require_once '../includes/header.php';
?>

<div class="form-box">
    <h2 style="margin-bottom: 18px;">Admin Control Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo clean($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Admin Username</label>
            <input type="text" name="username" required placeholder="admin">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn" style="width: 100%;">Access Dashboard</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>