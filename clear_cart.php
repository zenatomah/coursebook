<?php

// clear_cart.php : DELETE all courses from the user's cart

require "includes/db.php";
require_login();

$userId = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);

header("Location: cart.php");
exit;
?>
