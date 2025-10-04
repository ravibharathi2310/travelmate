<?php
include "server.php";

$submitted = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $place = $conn->real_escape_string($_POST['place']);

    $sql = "INSERT INTO bookings (name, email, place) VALUES ('$name', '$email', '$place')";
    if ($conn->query($sql)) {
        $submitted = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book a Place</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 40px; }
        .container { background: white; padding: 25px; width: 400px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        input[type="text"], input[type="email"], button { width: 100%; padding: 10px; margin: 10px 0; }
        button { background-color: #28a745; color: white; border: none; }
        .success { background: #d4edda; padding: 10px; margin-bottom: 15px; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
<div class="container">
    <h2>Book Your Trip</h2>

    <?php if ($submitted): ?>
        <div class="success">Your booking was submitted! Please wait for admin confirmation.</div>
    <?php endif; ?>

    <form method="POST">
        <label>Your Name:</label>
        <input type="text" name="name" required>

        <label>Your Email:</label>
        <input type="email" name="email" required>

        <label>Destination:</label>
        <input type="text" name="place" required>

        <button type="submit">Book Now</button>
    </form>

    <p><a href="accept_reject.php">Go to Admin Panel</a></p>
</div>
</body>
</html>
