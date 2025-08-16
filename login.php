<?php
session_start();

// Already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header("Location: control.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Load XML
    if (file_exists("users.xml")) {
        $xml = simplexml_load_file("users.xml");
        foreach ($xml->user as $user) {
            $u = (string) $user->username;
            $p = (string) $user->password;

            if ($username === $u && $password === $p) {
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $u;
                header("Location: control.php");
                exit;
            }
        }
        $error = "❌ Invalid username or password.";
    } else {
        $error = "❌ users.xml file not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 400px;">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title text-center mb-4">🔐 Login</h4>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label>Username:</label>
          <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="form-group">
          <label>Password:</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary btn-block">Login</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>