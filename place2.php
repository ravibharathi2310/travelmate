<?php
session_start();
include "server.php";

if (!isset($_SESSION['name'])) {
    echo "User not logged in!";
    exit;
}

$email = $_SESSION['email'];
$userQuery = mysqli_query($con, "SELECT * FROM user WHERE email = '$email'");
$user = mysqli_fetch_assoc($userQuery);

$bookingQuery = mysqli_query($con, "SELECT * FROM bookings WHERE email = '$email' ORDER BY id DESC LIMIT 1");
$booking = mysqli_fetch_assoc($bookingQuery);

$itinerary = json_decode($booking['itinerary'], true);
$bookingId = $booking['booking_id'];
$_SESSION['email'] = $user['email'];
$_SESSION['username'] = $user['name'];
$_SESSION['booking_id'] = $bookingId;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Summary - TravelMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-primary mb-4">Trip Summary</h2>

    <div class="mb-4 p-4 bg-white shadow-sm rounded">
        <h5 class="fw-bold">User Details</h5>
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($user['mobile']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
    </div>

    <div class="mb-4 p-4 bg-white shadow-sm rounded">
        <h5 class="fw-bold">Booking Details</h5>
        <p><strong>Booking ID:</strong> <?= $bookingId ?></p>
        <p><strong>Tour Place:</strong> <?= htmlspecialchars($booking['tour_place']) ?></p>
        <p><strong>Departure:</strong> <?= htmlspecialchars($booking['departure_place']) ?></p>
        <p><strong>Travel Date:</strong> <?= htmlspecialchars($booking['travel_date']) ?></p>
        <p><strong>People:</strong> <?= htmlspecialchars($booking['num_people']) ?></p>
        <p><strong>Travel Cost:</strong> ₹ <?= number_format($booking['travel_cost']) ?></p>
    </div>

    <div class="mb-4 p-4 bg-white shadow-sm rounded">
        <h5 class="fw-bold">Day-wise Itinerary</h5>
        <?php if (is_array($itinerary)) : ?>
            <div class="row g-3">
                <?php foreach ($itinerary as $index => $day): ?>
                    <div class="col-md-6">
                        <div class="card h-100 p-3">
                            <h6 class="fw-bold">Day <?= $index + 1 ?>: <?= htmlspecialchars($day['title']) ?></h6>
                            <p><?= htmlspecialchars($day['desc']) ?></p>
                            <small><?= htmlspecialchars($day['details']) ?></small>
                            <p><strong>Budget:</strong> $<?= htmlspecialchars($day['budget']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>(Itinerary not found)</p>
        <?php endif; ?>
    </div>

    <div class="mb-4 p-4 bg-white shadow-sm rounded">
        <h4 class="text-success">Total Cost: $ <?= number_format($booking['total_cost']) ?></h4>
    </div>

    <div class="text-center">
    <button class="btn btn-primary px-4 py-2 fw-bold me-3" id="payNowBtn">Proceed to Pay</button>
    <a href="user.php" class="btn btn-secondary px-4 py-2 fw-bold">Back to Dashboard</a>
</div>
</div>

<script>
document.getElementById("payNowBtn").addEventListener("click", async () => {
    const stripe = Stripe("pk_test_51RZluXPvLz8xyi9cMF9zzV8EBxz6VbtqcDchYFt1dQfLgoMooYrUe9b2YJ0PQSAMq7c2eyv8R8gH2BRP2RHqv2vv00WdYzPnD7");
    const response = await fetch("http://localhost:4242/create-checkout-session", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            amount: <?= $booking['total_cost'] * 100 ?> // convert to paise for Stripe
        })
    });

    const session = await response.json();
    if (session.id) {
        stripe.redirectToCheckout({ sessionId: session.id });
    } else {
        alert("Stripe session creation failed.");
    }
});
</script>
</body>
</html>
