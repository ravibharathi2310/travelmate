<?php
include "server.php"; // Your DB connection file
session_start();

// Get summary stats
$totalUsers = $con->query("SELECT COUNT(*) as count FROM user")->fetch_assoc()['count'];
$totalBookings = $con->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$pending = $con->query("SELECT COUNT(*) as count FROM bookings WHERE status='pending'")->fetch_assoc()['count'];
$rejected = $con->query("SELECT COUNT(*) as count FROM bookings WHERE status='rejected'")->fetch_assoc()['count'];

// Get booking details
$bookingResult = $con->query("
  SELECT bookings.*, user.name 
  FROM bookings 
  JOIN user ON bookings.user_id = user.id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="d-flex">
  <div class="sidebar p-3" style="height: 100vh; background-color: #2980b9; color: white;">
    <h4 class="mb-4">Admin Panel</h4>
    <a href="#">Dashboard</a>
    <a href="#">Bookings</a>
    <a href="#">Users</a>
    <a href="#">Destinations</a>
    <a href="#">Reports</a>
    <a href="#">Settings</a>
    <a href="#" class="mt-5">Logout</a>
  </div>

  <div class="flex-grow-1 p-4">
    <h3 class="mb-4">Dashboard Overview</h3>
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
          <div class="card-body">
            <h5 class="card-title">Total Users</h5>
            <p class="card-text"><?= $totalUsers ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
          <div class="card-body">
            <h5 class="card-title">Total Bookings</h5>
            <p class="card-text"><?= $totalBookings ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
          <div class="card-body">
            <h5 class="card-title">Pending Approvals</h5>
            <p class="card-text"><?= $pending ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
          <div class="card-body">
            <h5 class="card-title">Rejected</h5>
            <p class="card-text"><?= $rejected ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking Table -->
    <div class="card mb-4">
      <div class="card-header bg-secondary text-white">Booking Management</div>
      <div class="card-body">
        <table class="table table-bordered table-hover">
          <thead class="table-light">
            <tr>
              <th>Booking ID</th>
              <th>Name</th>
              <th>Destination</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $bookingResult->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['booking_id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['destination']) ?></td>
                <td><?= htmlspecialchars($row['travel_date']) ?></td>
                <td>
                  <span class="badge <?= $row['status'] === 'pending' ? 'bg-warning text-dark' : ($row['status'] === 'accepted' ? 'bg-success' : 'bg-danger') ?>">
                    <?= ucfirst($row['status']) ?>
                  </span>
                </td>
                <td>
                  <form method="post" action="update_status.php" class="d-flex gap-1">
                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                    <button name="action" value="accept" class="btn btn-success btn-sm">Accept</button>
                    <button name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                  </form>
                </td>
                <td>
                  <a href="view_booking.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Dummy Chart -->
    <div class="card">
      <div class="card-header bg-info text-white">Monthly Booking Trends</div>
      <div class="card-body">
        <canvas id="bookingChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
const ctx = document.getElementById('bookingChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [{
      label: 'Bookings',
      data: [10, 20, 15, 30, 25, 40],
      backgroundColor: '#2980b9'
    }]
  },
  options: {
    scales: {
      y: {
        beginAtZero: true
      }
    }
  }
});
</script>
</body>
</html>
