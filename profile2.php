<?php
session_start();
include "server.php";

if (!isset($_SESSION['name'])) {
    echo "User not logged in!";
    exit;
}

$email = $_SESSION['email']; // 'name' holds the email from login
$sql = "SELECT * FROM user WHERE email = '$email'";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $username = $user['name'];
    $email = $user['email'];
    $address = $user['address'];
    $mobile = $user['mobile'];
} else {
    echo "User not found!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - TravelMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2980b9;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        .container-flex {
            display: flex;
            height: 100vh;
        }
        .left-panel {
            width: 30%;
            background-color: white;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }
        .right-panel {
            width: 70%;
            padding: 40px;
            overflow-y: auto;
        }
        h2 {
            color: #2980b9;
            font-weight: bold;
        }
        .profile-info p {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .btn-back {
            background-color: #2980b9;
            color: white;
            margin-top: 20px;
        }
        .btn-back:hover {
            background-color: #1e6aa3;
            color: white;
        }
        .booking-details h3 {
            color: #FFFFFF;;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-flex">
        <!-- Left Panel: User Profile -->
        <div class="left-panel">
            <h2 class="text-center">Your Profile</h2>
            <div class="profile-info">
                <p><strong>Name:</strong> <?= htmlspecialchars($username) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
                <p><strong>Mobile:</strong> <?= htmlspecialchars($mobile) ?></p>
            </div>
            <a href="user.php" class="btn btn-back w-100">← Back to Home</a>
        </div>

        <!-- Right Panel: Booking Details -->
        <!-- Right Panel: Booking Details -->
<div class="right-panel">
    <div class="booking-details">
        <h3>Your Booking Details</h3>

        <?php
        $bookingSql = "SELECT * FROM bookings WHERE email = '$email' ORDER BY id DESC";
        $bookingResult = mysqli_query($con, $bookingSql);

        if ($bookingResult && mysqli_num_rows($bookingResult) > 0) {
            while ($booking = mysqli_fetch_assoc($bookingResult)) {
    echo '<div class="card mb-4 shadow-sm p-3">'; // <- added mb-4 for spacing
    echo '<p><strong>📌 Destination:</strong> ' . htmlspecialchars($booking['tour_place']) . '</p>';
    echo '<p><strong>🛫 Departure:</strong> ' . htmlspecialchars($booking['departure_place']) . '</p>';
    echo '<p><strong>📅 Travel Date:</strong> ' . htmlspecialchars($booking['travel_date']) . '</p>';
    echo '<p><strong>👥 People:</strong> ' . htmlspecialchars($booking['num_people']) . '</p>';
    echo '<p><strong>💰 Total Cost:</strong> $ ' . number_format($booking['total_cost']) . '</p>';
    echo '<p><strong>🆔 Booking ID:</strong> ' . htmlspecialchars($booking['booking_id']) . '</p>';

    if (!empty($booking['itinerary'])) {
        echo '<div class="mt-3">';
        echo '<strong>🗓️ Itinerary:</strong><br>';
        $itinerary = json_decode($booking['itinerary'], true);

        if (is_array($itinerary)) {
            echo '<ul class="list-group">';
            foreach ($itinerary as $index => $day) {
                echo '<li class="list-group-item">';
                echo '<strong>Day ' . ($index + 1) . ':</strong> ' . htmlspecialchars($day['title']) . '<br>';
                echo '<small>' . htmlspecialchars($day['desc']) . '</small><br>';
                echo '<small><em>' . htmlspecialchars($day['details']) . '</em></small><br>';
                echo '💵 Budget: $' . htmlspecialchars($day['budget']);
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>(Itinerary data corrupted or missing)</p>';
        }
        echo '</div>';
    }

    echo '<br>';

    $status = ucfirst($booking['status']);
    $badgeColor = match($status) {
        'Accepted' => 'success',
        'Rejected' => 'danger',
        default => 'warning'
    };
    echo '<span class="badge bg-' . $badgeColor . '">' . $status . '</span>';

    // Show "Proceed to Pay" only if accepted and not paid
    if ($status === 'Accepted' && $booking['payment_status'] !== 'paid') {
        echo '<form method="POST" action="place2.php">';
        echo '<input type="hidden" name="booking_id" value="' . htmlspecialchars($booking['booking_id']) . '">';
        echo '<input type="hidden" name="amount" value="' . htmlspecialchars($booking['total_cost']) . '">';
        echo '<button type="submit" class="btn btn-primary mt-3 me-2">Proceed to Pay</button>';
        echo '</form>';
    }

    // Show Cancel button for Accepted and Pending bookings
    if ($status === 'Accepted' || $status === 'Pending') {
        echo '<form method="POST" action="cancel_booking.php" onsubmit="return confirm(\'Are you sure you want to cancel this booking?\')">';
        echo '<input type="hidden" name="booking_id" value="' . htmlspecialchars($booking['booking_id']) . '">';
        echo '<button type="submit" class="btn btn-danger mt-2">Cancel Booking</button>';
        echo '</form>';
    }

    // Show Paid badge if paid
    if ($booking['payment_status'] === 'paid') {
        echo '<span class="badge bg-primary mt-3">✅ Paid</span>';
    }

    echo '</div>'; // close card
}

  }  else {
            echo '<p>No bookings found.</p>';
        }
        ?>
    </div>
</div>

    </div>
</body>
</html>