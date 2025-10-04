<?php
include "server.php";

if (!isset($_GET['booking_id'])) {
    echo "Booking ID not specified.";
    exit;
}

$booking_id = $_GET['booking_id']; // varchar, no intval
$query = $con->prepare("SELECT * FROM bookings WHERE booking_id = ?");
$query->bind_param("s", $booking_id); // "s" for string
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "No booking found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Booking Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4>Booking Details - ID <?= htmlspecialchars($row['booking_id']) ?></h4>
    </div>
    <div class="card-body">
      <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
      <p><strong>Destination:</strong> <?= htmlspecialchars($row['tour_place']) ?></p>
      <p><strong>Departure:</strong> <?= htmlspecialchars($row['departure_place']) ?></p>
      <p><strong>Travel Date:</strong> <?= htmlspecialchars($row['travel_date']) ?></p>
      <p><strong>Total Cost:</strong> ₹<?= htmlspecialchars($row['total_cost']) ?></p>
      <p><strong>Status:</strong>
        <?php
          $status = strtolower(trim($row['status']));
          if ($status === 'pending'): ?>
            <span class="badge bg-warning text-dark">Pending</span>
          <?php elseif ($status === 'accepted'): ?>
            <span class="badge bg-success">Accepted</span>
          <?php elseif ($status === 'rejected'): ?>
            <span class="badge bg-danger">Rejected</span>
          <?php else: ?>
            <span class="badge bg-secondary">Unknown</span>
        <?php endif; ?>
      </p>
    </div>
    <div class="card-footer text-end">
      <a href="admin_dashboard1.php" class="btn btn-primary">⬅ Back to Dashboard</a>
    </div>
  </div>
</div>
</body>
</html>
