<?php

// purchases.php : courses the user bought

require "includes/db.php";
require_login();
header("Cache-Control: no-store");   // do not keep an old copy: always show the latest status
$userId = $_SESSION['user_id'];

// READ: purchases joined with courses
$sql = "SELECT purchases.id AS purchase_id, purchases.price, purchases.completed, purchases.purchased_at,
               courses.id, courses.title, courses.category, courses.duration, courses.image
        FROM purchases
        JOIN courses ON purchases.course_id = courses.id
        WHERE purchases.user_id = $userId
        ORDER BY purchases.purchased_at DESC";
$result = mysqli_query($conn, $sql);

$title = "My purchases";
$page  = "purchases";
include "includes/header.php";
?>

<section class="page-head">
    <p class="eyebrow">Library</p>
    <h1>My purchases</h1>
    <p class="lead"><?php echo mysqli_num_rows($result); ?> course(s) you can watch any time.</p>
</section>

<?php if (mysqli_num_rows($result) == 0): ?>

    <div class="box empty">
        <h2>You have not bought any course yet</h2>
        <a href="index.php" class="btn btn-primary">Browse courses</a>
    </div>

<?php else: ?>

<div class="purchases">
    <?php while ($p = mysqli_fetch_assoc($result)): ?>
        <article class="purchase">
            <a href="course.php?id=<?php echo $p['id']; ?>">
                <img src="<?php echo e($p['image']); ?>" alt="<?php echo e($p['title']); ?>" class="course-img small">
            </a>

            <div class="purchase-info">
                <p class="eyebrow"><?php echo e($p['category']); ?></p>
                <h3><?php echo e($p['title']); ?></h3>
                <small class="muted">
                    Video &middot; <?php echo e($p['duration']); ?> &middot;
                    Bought on <?php echo date("d M Y", strtotime($p['purchased_at'])); ?> &middot; $<?php echo $p['price']; ?>
                </small>
            </div>

            <div class="purchase-action">
                <a href="course.php?id=<?php echo $p['id']; ?>" class="btn btn-outline">Watch video</a>

                <?php if ($p['completed'] == 1): ?>
                    <span class="badge">Completed</span>
                    <a href="certificates/certificate<?php echo $p['id']; ?>.html" class="btn btn-primary">View certificate</a>
                <?php else: ?>
                    <!-- UPDATE operation: mark the course as completed -->
                    <form action="complete_course.php" method="POST">
                        <input type="hidden" name="purchase_id" value="<?php echo $p['purchase_id']; ?>">
                        <button type="submit" class="btn btn-primary">Mark as complete</button>
                    </form>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php endif; ?>

<?php include "includes/footer.php"; ?>
