<?php
// logout.php : end the session and go back to the courses page
require "includes/db.php";
session_destroy();
header("Location: index.php");
exit;
?>
