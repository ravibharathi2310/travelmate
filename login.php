<?php
include "server.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];

        header("Location: user.php");
        exit;
    } else {
        $error_message = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - TravelMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      background: linear-gradient(to right, #0077cc, #005fa3);
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    header h1 {
      font-size: 28px;
      font-weight: bold;
    }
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
      background-color: rgb(255, 228, 228);
      color: #000;
      padding: 12px;
      font-weight: bold;
      text-align: center;
      border-radius: 8px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="login-container">
    <div class="logo">
      <img src="logo.png" alt="TravelMate Logo">
      <span class="logo-text">TravelMate</span>
    </div>
    <h2 class="text-center mb-4">Welcome Back</h2>

    <?php if (isset($error_message)): ?>
      <div class="message-box"><?= $error_message ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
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
      <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
      <div class="mb-3">
        <button type="button" class="btn btn-primary" onclick="window.location.href='index.html'">← Back</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
