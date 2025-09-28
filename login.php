<?php
require 'includes/config.php'; 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION['user_id'])) {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
        header("Location: admin/dashboard.php");
        exit();
    } else {
        header("Location: profile.php");
        exit();
    }
}

$error = '';
$email = '';
$password = '';

// --- Hardcoded admin credentials ---
$admin_email = 'admin@example.com';
$admin_password = 'admin123'; // Change as needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } 
    // --- Check for hardcoded admin login ---
    elseif ($email === $admin_email && $password === $admin_password) {
        // Set admin session variables
        $_SESSION['user_id'] = 0; // You can use 0 or any fixed value for admin
        $_SESSION['user_name'] = 'Admin';
        $_SESSION['is_admin'] = 1;
        header("Location: admin/dashboard.php");
        exit();
    }
    // --- Regular user login (from database) ---
    elseif (!isset($conn) || !$conn || (isset($conn->connect_error) && $conn->connect_error)) {
        $error = "System error: Database connection is unavailable. Please check XAMPP services.";
    } else {
        $sql = "SELECT id AS user_id, name AS full_name, email, password AS password_hash, is_admin FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $error = "Database query preparation failed: " . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['is_admin'] = $user['is_admin'];
                if ($_SESSION['is_admin'] == 1) {
                    header("Location: admin/dashboard.php"); 
                    exit();
                } else {
                    header("Location: profile.php");
                    exit();
                }
            } else {
                $error = "Invalid email or password";
            }
        }
    }
}

require 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg p-4 mt-5">
            <h2 class="text-center mb-4 text-primary">User Login</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2">Log In</button>
            </form>

            <div class="text-center mt-3">
                Don't have an account? <a href="register.php" class="text-decoration-none">Register here</a>
            </div>
        </div>
    </div>
</div>

<?php 
require 'includes/footer.php';
?>