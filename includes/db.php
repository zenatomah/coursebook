<?php


session_start();                       // we use $_SESSION to remember the logged-in user

$host     = "localhost";
$username = "root";                    // XAMPP default user
$password = "";                        // XAMPP default password is empty
$database = "coursebook";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// if the logged-in user is not in the database anymore
// (for example after importing coursebook.sql again), sign them out
if (isset($_SESSION['user_id'])) {
    $check = mysqli_query($conn, "SELECT id FROM users WHERE id = " . (int) $_SESSION['user_id']);
    if (mysqli_num_rows($check) == 0) {
        $_SESSION = [];
        session_destroy();
    }
}

// small helper: print text safely inside HTML
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// small helper: send the user to the login page if not logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

// number of courses in the cart (shown in the navbar)
function cart_count($conn) {
    if (!isset($_SESSION['user_id'])) {
        return 0;
    }
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM cart WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $count;
}
?>
