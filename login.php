<?php
session_start();

$users = [
    "admin" => "12345",
    "student" => "pass123",
    "faculty" => "teach@2025"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    if (isset($users[$username]) && $users[$username] == $password) {
        $_SESSION['username'] = $username;

        if ($remember) {
            setcookie("username", $username, time() + (86400 * 7), "/"); // 7 days
        }

        $_SESSION['success'] = "Login successful! Welcome $username.";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Login</h2>

    <?php if (!empty($error)) { ?>
      <div class="alert alert-error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post" action="">
      <label>Username:</label>
      <input type="text" name="username" value="<?php echo $_COOKIE['username'] ?? ''; ?>" required>

      <label>Password:</label>
      <input type="password" name="password" required>

      <div style="text-align:left;">
        <input type="checkbox" name="remember"> Remember Me
      </div>

      <button type="submit" style="background:#28a745;">Login</button>
    </form>
  </div>
</body>
</html>
