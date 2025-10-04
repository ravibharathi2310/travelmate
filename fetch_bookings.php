<?php
include "server.php";
header('Content-Type: application/json');

// Get all bookings
$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($con, $sql);

$bookings = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $row['itinerary'] = json_decode($row['itinerary'], true); // decode for clarity if needed
        $bookings[] = $row;
    }
    echo json_encode(['success' => true, 'bookings' => $bookings]);
} else {
    echo json_encode(['success' => false, 'message' => 'No bookings found']);
}
?>
