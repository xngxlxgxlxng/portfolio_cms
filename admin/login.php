<?php
require_once "../inc/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM admins WHERE username = ? AND password = ?"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION["admin"] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <!-- ADMIN CSS (same as dashboard) -->
    <link rel="stylesheet" href="admin.css">
</head>

<body class="login-page">

  <div class="login-wrapper">
    <div class="login-card">

      <h2>Admin</h2>
      <p>Sign in to manage your portfolio</p>

      <?php if (isset($error)): ?>
        <div class="login-error">
          <?= $error ?>
        </div>
      <?php endif; ?>

      <form method="POST">

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>

        <div class="actions-row">
          <button type="submit">Login</button>
        </div>

      </form>

    </div>
  </div>

</body>
</html>
