<?php
include "server.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $contact = mysqli_real_escape_string($con, $_POST['mobile']);

    // Check if user already exists
    $checkUser = mysqli_query($con, "SELECT * FROM user WHERE name='$username'");
    if ($checkUser && mysqli_num_rows($checkUser) > 0) {
        $error_message = "Username already exists";
    } else {
        // Insert into DB
        $insert = mysqli_query($con, "INSERT INTO user VALUES('$username', '$email', '$password', '$address', '$contact')");
        if ($insert) {
            $_SESSION['name'] = $username;
            $_SESSION['email'] = $email;
            header("Location: user.php");
            exit;
        } else {
            $error_message = "Failed to register. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup - TravelMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #6dd5fa, #2980b9);
      font-family: 'Segoe UI', sans-serif;
    }

    .signup-box {
      max-width: 500px;
      margin: 60px auto;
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

    h2 {
      color: #333;
      font-weight: bold;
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
  <div class="signup-box">
    <div class="logo">
      <img src="logo.png" alt="TravelMate Logo">
      <span class="logo-text">TravelMate</span>
    </div>
    <h2 class="text-center mb-4">Create Your Account</h2>

    <?php if (isset($error_message)): ?>
      <div class="message-box"><?= $error_message ?></div>
    <?php endif; ?>

    <form action="signup.php" method="POST">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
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

      <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea class="form-control" id="address" name="address" required></textarea>
      </div>

      <div class="mb-3">
        <label for="mobile" class="form-label">Mobile Number</label>
        <input type="tel" class="form-control" id="mobile" name="mobile" pattern="[0-9]{10}" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Sign Up</button>

      <div class="mt-3 text-center">
        <button type="button" class="btn btn-primary" onclick="history.back()">← Back</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
