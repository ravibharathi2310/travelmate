<?php
include "server.php";

$booking_id = $_GET['id'] ?? '';
$status = $_GET['status'] ?? '';

if ($booking_id && in_array($status, ['accepted', 'rejected'])) {
    $stmt = $con->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->bind_param("ss", $status, $booking_id);
    $stmt->execute();
}

header("Location: admin_dashboard1.php");
exit;
?>
