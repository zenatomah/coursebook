<?php

$count = cart_count($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | Coursly</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-inner">
        <a href="index.php" class="logo">Coursly</a>

        <nav class="nav-links">
            <a href="index.php" class="<?php echo ($page == 'courses') ? 'active' : ''; ?>">Courses</a>
            <a href="purchases.php" class="<?php echo ($page == 'purchases') ? 'active' : ''; ?>">My purchases</a>

            <a href="cart.php" class="cart-link <?php echo ($page == 'cart') ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                Cart <span class="cart-count" id="cartCount"><?php echo $count; ?></span>
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="sign-link">Sign out</a>
                <span class="hello">Hi, <?php echo e($_SESSION['user_name']); ?></span>
            <?php else: ?>
                <a href="login.php" class="sign-link">Sign in</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
