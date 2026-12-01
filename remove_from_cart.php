<?php
// =============================================
// remove_from_cart.php : DELETE one course from the cart
// Example link: remove_from_cart.php?id=5
// =============================================
require "includes/db.php";
require_login();

$cartId = (int) $_GET['id'];
$userId = $_SESSION['user_id'];

// DELETE operation (user_id makes sure users delete only their own rows)
$stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $cartId, $userId);
mysqli_stmt_execute($stmt);

header("Location: cart.php");
exit;
?>
