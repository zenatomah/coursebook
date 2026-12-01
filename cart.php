<?php

// cart.php : shows the courses in the user's cart

require "includes/db.php";
require_login();

$userId = $_SESSION['user_id'];

// READ: join cart with courses to get the title, duration and price
$sql = "SELECT cart.id AS cart_id, courses.id, courses.title, courses.category, courses.duration, courses.price
        FROM cart
        JOIN courses ON cart.course_id = courses.id
        WHERE cart.user_id = $userId
        ORDER BY cart.added_at";
$result = mysqli_query($conn, $sql);

$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
    $total  += $row['price'];
}

$title = "Your cart";
$page  = "cart";
include "includes/header.php";
?>

<section class="page-head">
    <p class="eyebrow">Step 1 of 2</p>
    <h1>Your cart</h1>
</section>

<?php if (count($items) == 0): ?>

    <div class="box empty">
        <h2>Your cart is empty</h2>
        <p class="muted">Browse the courses and add the ones you like.</p>
        <a href="index.php" class="btn btn-primary">Browse courses</a>
    </div>

<?php else: ?>

<div class="two-cols">
    <table class="table">
        <thead>
            <tr>
                <th>Course</th>
                <th>Duration</th>
                <th>Price</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <a href="course.php?id=<?php echo $item['id']; ?>" class="row-title"><?php echo e($item['title']); ?></a>
                    <span class="muted"><?php echo e($item['category']); ?></span>
                </td>
                <td><?php echo e($item['duration']); ?></td>
                <td>$<?php echo $item['price']; ?></td>
                <td class="right">
                    <!-- DELETE one course: JavaScript asks first (data-confirm) -->
                    <a href="remove_from_cart.php?id=<?php echo $item['cart_id']; ?>" class="delete-link" data-confirm="Remove &quot;<?php echo e($item['title']); ?>&quot; from your cart?">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <aside class="box summary">
        <p class="eyebrow">Summary</p>
        <div class="sum-row"><span><?php echo count($items); ?> course(s)</span><span>$<?php echo number_format($total, 2); ?></span></div>
        <div class="sum-row total"><strong>Total</strong><span class="big-price">$<?php echo number_format($total, 2); ?></span></div>
        <a href="pay.php" class="btn btn-primary full">Checkout</a>
        <a href="clear_cart.php" class="btn btn-outline full" data-confirm="Delete all courses from your cart?">
            Delete cart
        </a>
    </aside>
</div>

<?php endif; ?>

<?php include "includes/footer.php"; ?>
