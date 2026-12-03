<?php
require_once 'includes/db.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$role  = isset($_POST['role']) ? $_POST['role'] : (isset($_GET['role']) ? $_GET['role'] : 'customer');
$role  = ($role === 'admin') ? 'admin' : 'customer';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login_id = trim($_POST['login_id']);
    $password = $_POST['password'];

    if (empty($login_id) || empty($password)) {
        $error = "Please enter both your login ID/email and password.";
    } elseif ($role === 'admin') {
        // Admin login check against `admins` table
        $stmt = mysqli_prepare($conn, "SELECT admin_id, username, password_hash FROM admins WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $login_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($admin = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $admin['password_hash'])) {
                $_SESSION['admin_id']   = $admin['admin_id'];
                $_SESSION['admin_user'] = $admin['username'];
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $error = "Invalid admin username or password.";
            }
        } else {
            $error = "Invalid admin username or password.";
        }
        mysqli_stmt_close($stmt);
    } else {
        // Customer login check against `users` table
        $stmt = mysqli_prepare($conn, "SELECT user_id, full_name, phone, password_hash FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $login_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id']    = $user['user_id'];
                $_SESSION['user_name']  = $user['full_name'];
                $_SESSION['user_phone'] = $user['phone'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        mysqli_stmt_close($stmt);
    }
}

require_once 'includes/header.php';
?>

<div class="form-box">
    <h2 style="margin-bottom: 14px;" id="loginTitle">
        <?php echo ($role === 'admin') ? 'Admin Login' : 'Customer Login'; ?>
    </h2>

    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Registration successful! Please log in.</div>
    <?php endif; ?>

    <?php if (isset($_GET['login_required'])): ?>
        <div class="alert alert-error">Please log in to book a turf slot.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo clean($error); ?></div>
    <?php endif; ?>

    <form method="POST" id="loginForm">
        <div class="form-group">
            <label for="role">Login As</label>
            <select name="role" id="role">
                <option value="customer" <?php echo ($role === 'customer') ? 'selected' : ''; ?>>Customer</option>
                <option value="admin" <?php echo ($role === 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>

        <div class="form-group">
            <label for="login_id" id="loginIdLabel">
                <?php echo ($role === 'admin') ? 'Admin Username' : 'Email Address'; ?>
            </label>
            <input type="text"
                   name="login_id"
                   id="login_id"
                   value="<?php echo isset($_POST['login_id']) ? clean($_POST['login_id']) : ''; ?>"
                   placeholder="<?php echo ($role === 'admin') ? 'admin' : 'rahul@example.com'; ?>"
                   required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn" style="width: 100%;" id="loginBtn">
            <?php echo ($role === 'admin') ? 'Login as Admin' : 'Login as Customer'; ?>
        </button>
    </form>

    <p style="margin-top: 15px; text-align: center; color: var(--text-muted);" id="registerPrompt">
        New to NightOver? <a href="register.php" style="color: var(--accent-green);">Create an account</a>
    </p>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const roleSelect = document.getElementById("role");
    const loginTitle = document.getElementById("loginTitle");
    const loginIdLabel = document.getElementById("loginIdLabel");
    const loginIdInput = document.getElementById("login_id");
    const loginBtn = document.getElementById("loginBtn");

    function syncRoleUI() {
        if (roleSelect.value === "admin") {
            loginTitle.textContent = "Admin Login";
            loginIdLabel.textContent = "Admin Username";
            loginIdInput.type = "text";
            loginIdInput.placeholder = "admin";
            loginBtn.textContent = "Login as Admin";
        } else {
            loginTitle.textContent = "Customer Login";
            loginIdLabel.textContent = "Email Address";
            loginIdInput.type = "email";
            loginIdInput.placeholder = "rahul@example.com";
            loginBtn.textContent = "Login as Customer";
        }
    }

    if (roleSelect) {
        roleSelect.addEventListener("change", syncRoleUI);
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>