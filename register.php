<?php
// =============================================
// register.php : create a new account (INSERT into users)
// =============================================
require "includes/db.php";

$error = "";
$name  = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($name == "" || $email == "" || $password == "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password != $confirm) {
        $error = "Passwords do not match.";
    } else {
        // is the email already used?
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "This email already has an account.";
        } else {
            // INSERT the new user (password is saved as a hash, never as plain text)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
            mysqli_stmt_execute($stmt);

            header("Location: login.php?registered=1");
            exit;
        }
    }
}

$title = "Create an account";
$page  = "login";
include "includes/header.php";
?>

<form action="register.php" method="POST" class="box auth form" id="registerForm" novalidate>
    <p class="eyebrow">Account</p>
    <h1>Create an account</h1>

    <?php if ($error != ""): ?>
        <div class="alert error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <label for="name">Full name</label>
    <input type="text" id="name" name="name" class="input" value="<?php echo e($name); ?>">
    <small class="error-text"></small>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" class="input" placeholder="you@example.com" value="<?php echo e($email); ?>">
    <small class="error-text"></small>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" class="input" placeholder="At least 6 characters">
    <small class="error-text"></small>

    <label for="confirm">Confirm password</label>
    <input type="password" id="confirm" name="confirm" class="input">
    <small class="error-text"></small>

    <button type="submit" class="btn btn-primary full">Create account</button>

    <div class="auth-links">
        <a href="login.php">I already have an account</a>
    </div>
</form>

<?php include "includes/footer.php"; ?>
