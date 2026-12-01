<?php

// complete_course.php : UPDATE a purchased course to "completed"
// then open the certificate page

require "includes/db.php";
require_login();

$purchaseId = (int) $_POST['purchase_id'];
$userId     = $_SESSION['user_id'];

// UPDATE operation: completed = 1 (user_id makes sure users change only their own rows)
$stmt = mysqli_prepare($conn, "UPDATE purchases SET completed = 1 WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $purchaseId, $userId);
mysqli_stmt_execute($stmt);

// find which course this purchase is for, to open its certificate page
// (certificates/certificate1.html is for course 1, certificate2.html for course 2, ...)
$result = mysqli_query($conn, "SELECT course_id FROM purchases WHERE id = $purchaseId AND user_id = $userId");
$row = mysqli_fetch_assoc($result);

if ($row) {
    header("Location: certificates/certificate" . $row['course_id'] . ".html");
} else {
    header("Location: purchases.php");
}
exit;
?>
