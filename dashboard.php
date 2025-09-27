<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$roleClass = $username; // admin, student, faculty

$successMsg = "";
if (isset($_SESSION['success'])) {
    $successMsg = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard <?php echo $roleClass; ?>">
    <?php if ($successMsg) { ?>
      <div class="alert alert-success"><?php echo $successMsg; ?></div>
    <?php } ?>

    <h2>Welcome, <?php echo ucfirst($username); ?>!</h2>
    <p>You are successfully logged in.</p>

    <!-- Role-specific actions -->
    <?php if ($username == "admin") { ?>
      <a href="#">Manage Users</a>
      <a href="#">View Reports</a>
    <?php } elseif ($username == "student") { ?>
      <a href="#">View Profile</a>
      <a href="#">Check Events</a>
    <?php } elseif ($username == "faculty") { ?>
      <a href="#">Upload Notes</a>
      <a href="#">View Student List</a>
    <?php } ?>

    <a href="logout.php">Logout</a>
  </div>
</body>
</html>
