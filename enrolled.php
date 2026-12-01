<?php

// enrolled.php : success page after paying

require "includes/db.php";
require_login();

// no order in the session -> go to purchases
if (!isset($_SESSION['last_order'])) {
    header("Location: purchases.php");
    exit;
}
$order = $_SESSION['last_order'];

$title = "You're enrolled";
$page  = "purchases";
include "includes/header.php";
?>

<section class="box success">
    <svg class="check" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
    <p class="eyebrow">Payment received</p>
    <h1>You're enrolled</h1>
    <p class="lead">
        <?php echo $order['count']; ?> course(s) &middot; $<?php echo number_format($order['total'], 2); ?>.
        A receipt was sent to <?php echo e($order['email']); ?>.
    </p>

    <ul class="enrolled-list">
        <?php foreach ($order['items'] as $item): ?>
            <li><span><?php echo e($item['title']); ?></span><span>$<?php echo $item['price']; ?></span></li>
        <?php endforeach; ?>
    </ul>

    <div class="buttons">
        <a href="purchases.php" class="btn btn-primary">Go to my purchases</a>
        <a href="index.php" class="btn btn-outline">Browse more courses</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>
