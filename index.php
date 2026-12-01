<?php
// =============================================
// index.php : Courses page (catalog)
// Shows every course from the "courses" table
// =============================================
require "includes/db.php";

$title = "Courses";
$page  = "courses";

// READ: get all courses from the database
$result = mysqli_query($conn, "SELECT * FROM courses ORDER BY id");

// Which courses does this user already have in the cart / purchases?
$inCart = [];
$owned  = [];
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $r1 = mysqli_query($conn, "SELECT course_id FROM cart WHERE user_id = $uid");
    while ($row = mysqli_fetch_assoc($r1)) { $inCart[] = $row['course_id']; }
    $r2 = mysqli_query($conn, "SELECT course_id FROM purchases WHERE user_id = $uid");
    while ($row = mysqli_fetch_assoc($r2)) { $owned[] = $row['course_id']; }
}

include "includes/header.php";
?>

<section class="page-head">
    <p class="eyebrow">Catalog</p>
    <h1>Courses</h1>
    <p class="lead">Pick a course, add it to your cart, pay once. Access starts right away.</p>
</section>

<!-- Category filter works with JavaScript -->
<div class="toolbar">
    <div class="filters">
        <button type="button" class="filter active" data-category="all">All</button>
        <button type="button" class="filter" data-category="Programming">Programming</button>
        <button type="button" class="filter" data-category="Web">Web</button>
        <button type="button" class="filter" data-category="Design">Design</button>
        <button type="button" class="filter" data-category="AI">AI</button>
    </div>
</div>

<div class="courses" id="courseList">
    <?php while ($course = mysqli_fetch_assoc($result)): ?>
        <article class="card" data-category="<?php echo e($course['category']); ?>">

            <a href="course.php?id=<?php echo $course['id']; ?>">
                <img src="<?php echo e($course['image']); ?>" alt="<?php echo e($course['title']); ?>" class="course-img">
            </a>

            <div class="card-body">
                <p class="eyebrow"><?php echo e($course['category']); ?></p>
                <h3><?php echo e($course['title']); ?></h3>
                <p><?php echo e($course['short_desc']); ?></p>
                <small>Video course &middot; <?php echo e($course['duration']); ?></small>
            </div>

            <div class="card-footer">
                <strong class="price">$<?php echo $course['price']; ?></strong>
                <div class="card-actions">
                    <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-outline">View details</a>

                    <?php if (in_array($course['id'], $owned)): ?>
                        <a href="purchases.php" class="btn btn-done">Purchased</a>
                    <?php elseif (in_array($course['id'], $inCart)): ?>
                        <a href="cart.php" class="btn btn-done">In cart</a>
                    <?php else: ?>
                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <input type="hidden" name="back" value="index.php">
                            <button type="submit" class="btn btn-primary">Add to cart</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>
