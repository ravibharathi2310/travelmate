<?php
include "server.php";
session_start();

$userexists = 0;
$invalid = 0;
$showMessage = false;
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $sql = "SELECT * FROM admin WHERE name='$name' AND email='$email' AND password='$password'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];

        // ✅ Redirect immediately
        header("Location: admin_dashboard1.php");
        exit;
    } else {
        $invalid = 1;
        $error_message = "Invalid Admin";
        $showMessage = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - TravelMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5, #9face6);
      font-family: 'Segoe UI', sans-serif;
    }

    .login-container {
      max-width: 450px;
      margin: 80px auto;
      background: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .logo {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 30px;
    }

    .logo img {
      height: 60px;
    }

    .logo-text {
      font-size: 24px;
      font-weight: 700;
      color: #2980b9;
      margin-left: 10px;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-primary {
      background-color: #2980b9;
      border: none;
    }

    .btn-primary:hover {
      background-color: #1e6aa3;
    }

    .form-footer {
      margin-top: 20px;
      text-align: center;
    }

    .form-footer a {
      color: #2980b9;
      text-decoration: none;
      font-weight: 500;
    }

    .form-footer a:hover {
      text-decoration: underline;
    }

    .message-box {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background-color: rgb(238, 241, 238);
      color: #000;
      padding: 15px;
      font-weight: bold;
      text-align: center;
      z-index: 9999;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<?php if ($showMessage): ?>
  <div class="message-box"><?= $error_message ?></div>
<?php endif; ?>

<div class="container">
  <div class="login-container">
    <div class="logo">
      <img src="logo.png" alt="TravelMate Logo">
      <span class="logo-text">TravelMate</span>
    </div>
    <h2 class="text-center mb-4">Admin Login</h2>
    <form action="admin_login.php" method="POST">
      <div class="mb-3">
        <label for="name" class="form-label">Admin Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <div class="form-footer">
      <div class="mb-3">
        <button type="button" class="btn btn-primary" onclick="window.location.href='index.html'">← Back</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
