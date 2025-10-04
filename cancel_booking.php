<?php
session_start();
include "server.php";

if (!isset($_SESSION['name'])) {
    echo "Unauthorized access.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];

    $sql = "UPDATE bookings SET status = 'cancelled' WHERE booking_id = '$booking_id'";
    if (mysqli_query($con, $sql)) {
        header("Location: profile2.php?cancel=success");
        exit;
    } else {
        echo "Error cancelling booking.";
    }
} else {
    echo "Invalid request.";
}
?>