<?php
require_once 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $password  = $_POST['password'];

    // Server-side validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone number must be 10 digits.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email already exists
        $check_stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = "An account with this email already exists.";
        } else {
            // Hash password securely using BCRYPT
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert_stmt, "ssss", $full_name, $email, $phone, $hashed_password);

            if (mysqli_stmt_execute($insert_stmt)) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
            mysqli_stmt_close($insert_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

require_once 'includes/header.php';
?>

<div class="form-box">
    <h2 style="margin-bottom: 18px;">Create Customer Account</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo clean($error); ?></div>
    <?php endif; ?>

    <form method="POST" id="registerForm">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required placeholder="e.g. Aarav Patel">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="aarav@example.com">
        </div>
        <div class="form-group">
            <label>Phone Number (10 Digits)</label>
            <input type="text" name="phone" id="phone" maxlength="10" required placeholder="9876543210">
        </div>
        <div class="form-group">
            <label>Password (Min 6 Characters)</label>
            <input type="password" name="password" id="password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn" style="width: 100%;">Register</button>
    </form>

    <p style="margin-top: 15px; text-align: center; color: var(--text-muted);">
        Already registered? <a href="login.php" style="color: var(--accent-green);">Login here</a>
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>