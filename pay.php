<?php
// 
// pay.php : payment form
// When the form is sent (POST):
//   1) check the fields
//   2) INSERT every cart course into "purchases"
//   3) DELETE the cart
//   4) go to enrolled.php
// NOTE: this is a demo payment. Card details are NOT saved.
// =============================================
require "includes/db.php";
require_login();

$userId = $_SESSION['user_id'];

// get the cart (same query as cart.php)
$sql = "SELECT courses.id, courses.title, courses.price
        FROM cart JOIN courses ON cart.course_id = courses.id
        WHERE cart.user_id = $userId";
$result = mysqli_query($conn, $sql);
$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
    $total  += $row['price'];
}

// nothing to pay for
if (count($items) == 0) {
    header("Location: cart.php");
    exit;
}

$errors = [];
$name  = $_SESSION['user_name'];
$email = $_SESSION['user_email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $card   = str_replace(' ', '', $_POST['card']);
    $expiry = trim($_POST['expiry']);
    $cvc    = trim($_POST['cvc']);

    // the same checks are done in JavaScript, but we check again in PHP
    if ($name == "")                                    $errors[] = "Please enter your full name.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = "Please enter a valid email.";
    if (!preg_match('/^\d{16}$/', $card))               $errors[] = "Card number must be 16 digits.";
    if (!preg_match('/^\d{2}\s?\/\s?\d{2}$/', $expiry)) $errors[] = "Expiry must look like 08/28.";
    if (!preg_match('/^\d{3}$/', $cvc))                 $errors[] = "CVC must be 3 digits.";

    if (count($errors) == 0) {
        // INSERT each course into purchases
        $stmt = mysqli_prepare($conn, "INSERT INTO purchases (user_id, course_id, price) VALUES (?, ?, ?)");
        foreach ($items as $item) {
            mysqli_stmt_bind_param($stmt, "iid", $userId, $item['id'], $item['price']);
            mysqli_stmt_execute($stmt);
        }

        // DELETE the cart (it is paid now)
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $userId");

        // remember the order to show it on enrolled.php
        $_SESSION['last_order'] = [
            'count' => count($items),
            'total' => $total,
            'email' => $email,
            'items' => $items
        ];

        header("Location: enrolled.php");
        exit;
    }
}

$title = "Payment";
$page  = "cart";
include "includes/header.php";
?>

<section class="page-head">
    <p class="eyebrow">Step 2 of 2</p>
    <h1>Payment</h1>
</section>

<div class="two-cols">
    <form action="pay.php" method="POST" class="box form" id="payForm" novalidate>

        <?php if (count($errors) > 0): ?>
            <div class="alert error">
                <?php foreach ($errors as $err): ?><p><?php echo e($err); ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <label for="name">Full name</label>
        <input type="text" id="name" name="name" class="input" value="<?php echo e($name); ?>">
        <small class="error-text"></small>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="input" value="<?php echo e($email); ?>">
        <small class="error-text"></small>

        <label for="card">Card number</label>
        <input type="text" id="card" name="card" class="input" placeholder="4242 4242 4242 4242" maxlength="19">
        <small class="error-text"></small>

        <div class="inputs-2">
            <div>
                <label for="expiry">Expiry</label>
                <input type="text" id="expiry" name="expiry" class="input" placeholder="08 / 28" maxlength="7">
                <small class="error-text"></small>
            </div>
            <div>
                <label for="cvc">CVC</label>
                <input type="text" id="cvc" name="cvc" class="input" placeholder="123" maxlength="3">
                <small class="error-text"></small>
            </div>
        </div>

        <p class="note">Demo payment for a university project. Card details are not saved.</p>
    </form>

    <aside class="box summary">
        <p class="eyebrow">Order</p>
        <?php foreach ($items as $item): ?>
            <div class="sum-row"><span><?php echo e($item['title']); ?></span><span>$<?php echo $item['price']; ?></span></div>
        <?php endforeach; ?>
        <div class="sum-row total"><strong>Total</strong><span class="big-price">$<?php echo number_format($total, 2); ?></span></div>
        <!-- form="payForm" lets this button submit the form on the left -->
        <button type="submit" form="payForm" class="btn btn-primary full">Pay $<?php echo number_format($total, 2); ?></button>
        <a href="cart.php" class="link-back center">Back to cart</a>
    </aside>
</div>

<?php include "includes/footer.php"; ?>
