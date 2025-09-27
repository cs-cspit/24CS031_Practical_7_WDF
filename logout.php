<?php
session_start();
session_unset();
session_destroy();

setcookie("username", "", time() - 3600, "/"); // delete cookie

session_start();
$_SESSION['success'] = "You have logged out successfully.";

header("Location: login.php");
exit();
?>
