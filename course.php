<?php
// course.php : details page for ONE course
// Example link: course.php?id=3
require "includes/db.php";

// 1) read the id from the link and make sure it is a number
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// 2) READ: get this course from the database
$stmt = mysqli_prepare($conn, "SELECT * FROM courses WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$course = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// course not found -> go back to the courses page
if (!$course) {
    header("Location: index.php");
    exit;
}

// 3) is it already in the cart or purchased?
$status = "new";
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM purchases WHERE user_id = $uid AND course_id = $id")) > 0) {
        $status = "owned";
    } elseif (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM cart WHERE user_id = $uid AND course_id = $id")) > 0) {
        $status = "cart";
    }
}

// "what you will learn" is saved as one text separated by |
$learnList = explode("|", $course['learn']);

$title = $course['title'];
$page  = "courses";
include "includes/header.php";
?>

<p class="breadcrumb"><a href="index.php">Courses</a> / <?php echo e($course['title']); ?></p>

<div class="details">
    <!-- left side: information -->
    <section class="details-main">
        <?php if ($status == "owned"): ?>
            <!-- the user bought this course: show the YouTube video -->
            <div class="video">
                <iframe src="https://www.youtube.com/embed/<?php echo e($course['video']); ?>" allowfullscreen></iframe>
            </div>
        <?php else: ?>
            <img src="<?php echo e($course['image']); ?>" alt="<?php echo e($course['title']); ?>" class="course-img big">
        <?php endif; ?>

        <p class="eyebrow"><?php echo e($course['category']); ?></p>
        <h1><?php echo e($course['title']); ?></h1>
        <p class="lead"><?php echo e($course['description']); ?></p>

        <ul class="facts">
            <li><strong>1</strong> video</li>
            <li><strong><?php echo e($course['duration']); ?></strong> long</li>
            <li><strong><?php echo e($course['level']); ?></strong> level</li>
        </ul>

        <h2>What you'll learn</h2>
        <ul class="learn-list">
            <?php foreach ($learnList as $item): ?>
                <li><?php echo e($item); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- right side: price box -->
    <aside class="box price-box">
        <p class="eyebrow">Price</p>
        <p class="big-price">$<?php echo $course['price']; ?></p>
        <?php if ($status == "owned"): ?>
            <p class="muted">You own this course. Watch the video on the left.</p>
        <?php else: ?>
            <p class="muted">Pay once. The video opens on this page after you buy.</p>
        <?php endif; ?>

        <?php if ($status == "owned"): ?>
            <a href="purchases.php" class="btn btn-primary full">Go to my purchases</a>
        <?php elseif ($status == "cart"): ?>
            <a href="cart.php" class="btn btn-primary full">Already in cart &rarr; open cart</a>
        <?php else: ?>
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                <input type="hidden" name="back" value="course.php?id=<?php echo $course['id']; ?>">
                <button type="submit" class="btn btn-primary full">Add to cart</button>
            </form>
        <?php endif; ?>

        <a href="index.php" class="link-back">&larr; Back to courses</a>
    </aside>
</div>

<?php include "includes/footer.php"; ?>
