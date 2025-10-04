<?php
session_start();
header('Content-Type: application/json');
include "server.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
        exit;
    }
    $email = $_SESSION['email'] ?? '';
    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'User not logged in']);
        exit;
    }

    // Now safe to use $email to fetch the user's name
    $name = '';
    $userQuery = $con->prepare("SELECT name FROM user WHERE email = ?");
    $userQuery->bind_param("s", $email);
    $userQuery->execute();
    $userResult = $userQuery->get_result();

    if ($userRow = $userResult->fetch_assoc()) {
        $name = $userRow['name'];
    }
    $userQuery->close();
    
    $booking_id = $_SESSION['booking_id'] ?? strtoupper(uniqid("TRVL-"));
    $tourPlace = $input['tourPlace'] ?? '';
    $departurePlace = $input['departurePlace'] ?? '';
    $travelDate = $input['travelDate'] ?? '';
    $travelCost = floatval($input['flightCost'] ?? 0);
    $totalCost = floatval($input['totalCost'] ?? 0);
    $numPeople = intval($input['numPeople'] ?? 1);
    $itinerary = json_encode($input['itinerary'] ?? []);

    if (empty($email) || empty($tourPlace) || empty($departurePlace) || empty($travelDate)) {
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
        exit;
    }

    $stmt = $con->prepare("INSERT INTO bookings (booking_id, name, email, tour_place, departure_place, travel_date, travel_cost, total_cost, num_people, itinerary, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("ssssssddis", $booking_id, $name, $email, $tourPlace, $departurePlace, $travelDate, $travelCost, $totalCost, $numPeople, $itinerary);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
