<?php
require 'includes/config.php';
if(isset($_SESSION['user_id'])) header("Location: index.php");

$error = '';

if(isset($_POST['register'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);

    // Check if email already exists
    $check_email = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check_email->num_rows > 0) {
        $error = "This email is already registered.";
    } else {
        $conn->query("INSERT INTO users(name,email,password,phone,address) VALUES('$name','$email','$password','$phone','$address')");
        // Auto-login after registration
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['is_admin'] = 0;
        header("Location: profile.php");
        exit;
    }
}
require 'includes/header.php';
?>

<div class="auth-card">
    <h2 class="text-center mb-4 text-primary fw-bold">Create Account</h2>
    <?php if(!empty($error)) echo "<p class='alert alert-danger text-center'>$error</p>"; ?>
    
    <form method="post">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required minlength="6">
      </div>
      <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" name="phone" id="phone" class="form-control">
      </div>
      <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea name="address" id="address" class="form-control"></textarea>
      </div>
      <button name="register" class="btn btn-success w-100 mt-3 py-2">Register</button>
    </form>
    
    <p class="text-center mt-3">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>

<?php require 'includes/footer.php'; ?>
