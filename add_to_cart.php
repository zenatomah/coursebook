<?php

require "includes/db.php";

// you must sign in before adding to the cart
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?need=1");
    exit;
}

$userId   = $_SESSION['user_id'];
$courseId = (int) $_POST['course_id'];

// where to go back after adding (only our own pages are allowed)
$back = "index.php";
if (isset($_POST['back']) && preg_match('/^course\.php\?id=\d+$/', $_POST['back'])) {
    $back = $_POST['back'];
}

// do not add the same course twice, and do not add a course the user already bought
$check = mysqli_prepare($conn, "SELECT id FROM cart WHERE user_id = ? AND course_id = ?
                                UNION
                                SELECT id FROM purchases WHERE user_id = ? AND course_id = ?");
mysqli_stmt_bind_param($check, "iiii", $userId, $courseId, $userId, $courseId);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) == 0) {
    // INSERT operation
    $stmt = mysqli_prepare($conn, "INSERT INTO cart (user_id, course_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $userId, $courseId);
    mysqli_stmt_execute($stmt);
}

header("Location: " . $back);
exit;
?>
