<?php

// login.php : sign in
require "includes/db.php";

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // READ: find the user by email
    $stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // check the password against the saved hash
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong email or password.";
    }
}

$title = "Sign in";
$page  = "login";
include "includes/header.php";
?>

<form action="login.php" method="POST" class="box auth form" id="loginForm" novalidate>
    <p class="eyebrow">Account</p>
    <h1>Sign in</h1>

    <?php if (isset($_GET['need'])): ?>
        <div class="alert">Please sign in first to add courses to your cart.</div>
    <?php endif; ?>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert ok">Account created. You can sign in now.</div>
    <?php endif; ?>
    <?php if ($error != ""): ?>
        <div class="alert error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" class="input" placeholder="you@example.com" value="<?php echo e($email); ?>">
    <small class="error-text"></small>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" class="input" placeholder="••••••••">
    <small class="error-text"></small>

    <button type="submit" class="btn btn-primary full">Sign in</button>

    <div class="auth-links">
        <a href="register.php">Create an account</a>
    </div>
</form>

<?php include "includes/footer.php"; ?>
