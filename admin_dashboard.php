<?php
include "server.php";
include "admin_sidebar.php";
// Count data for cards
$totalUsers = $con->query("SELECT COUNT(*) AS count FROM user")->fetch_assoc()['count'];
$totalBookings = $con->query("SELECT COUNT(*) AS count FROM bookings")->fetch_assoc()['count'];
$pending = $con->query("SELECT COUNT(*) AS count FROM bookings WHERE status='pending'")->fetch_assoc()['count'];
$rejected = $con->query("SELECT COUNT(*) AS count FROM bookings WHERE status='rejected'")->fetch_assoc()['count'];
$accepted = $con->query("SELECT COUNT(*) AS count FROM bookings WHERE status='accepted'")->fetch_assoc()['count'];

// Fetch all bookings
$bookingResult = $con->query("SELECT * FROM bookings ORDER BY booking_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .main-content {
      margin-left: 240px;
      padding: 30px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: 0.3s;
    }

    .card:hover {
      transform: scale(1.02);
    }

    .card-title {
      font-weight: 600;
    }

    table th, table td {
      vertical-align: middle !important;
    }

    .table thead {
      background-color: #e9ecef;
    }

    .btn-sm {
      padding: 4px 10px;
      font-size: 0.85rem;
    }
    
  </style>
</head>
<body>

<!-- Main Content -->
<div class="main-content">
  <h3 class="mb-4">📊 Dashboard Overview</h3>

  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="card text-bg-primary text-center">
        <div class="card-body">
          <h5 class="card-title">Total Users</h5>
          <p class="card-text fs-4"><?= $totalUsers ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-success text-center">
        <div class="card-body">
          <h5 class="card-title">Total Bookings</h5>
          <p class="card-text fs-4"><?= $totalBookings ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-warning text-center">
        <div class="card-body">
          <h5 class="card-title">Pending Approvals</h5>
          <p class="card-text fs-4"><?= $pending ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-danger text-center">
        <div class="card-body">
          <h5 class="card-title">Rejected</h5>
          <p class="card-text fs-4"><?= $rejected ?></p>
        </div>
      </div>
    </div>
  
    <div class="col-md-3">
  <div class="card text-bg-info text-center">
    <div class="card-body">
      <h5 class="card-title">Accepted</h5>
      <p class="card-text fs-4"><?= $accepted ?></p>
    </div>
  </div>
</div>
</div>
<br>
  <!-- Booking Table -->
  <div class="card mb-5">
    <div class="card-header bg-secondary text-white">
      <strong>📁 Booking Management</strong>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
          <thead>
            <tr>
              <th>Booking ID</th>
              <th>Name</th>
              <th>Destination</th>
              <th>Departure</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
  <?php while($row = $bookingResult->fetch_assoc()): ?>
    <tr>
      <td><?= $row['booking_id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['tour_place']) ?></td>
      <td><?= htmlspecialchars($row['departure_place']) ?></td>
      <td><?= $row['travel_date'] ?></td>
      <td>
        <?php
          $status = strtolower(trim($row['status']));
          if ($status === 'pending') {
            echo '<span class="badge bg-warning text-dark">Pending</span>';
          } elseif ($status === 'accepted') {
            echo '<span class="badge bg-success">Accepted</span>';
          } else {
            echo '<span class="badge bg-danger">Rejected</span>';
          }
        ?>
      </td>
      <td>
        <!-- ✅ THIS IS THE VIEW BUTTON YOU NEED -->
        <a href="admin_view.php?booking_id=<?= urlencode($row['booking_id']) ?>" class="btn btn-outline-primary btn-sm">View</a>


        <a href="update_status.php?id=<?= $row['booking_id'] ?>&status=accepted" class="btn btn-success btn-sm">Accept</a>
        <a href="update_status.php?id=<?= $row['booking_id'] ?>&status=rejected" class="btn btn-danger btn-sm">Reject</a>
      </td>
    </tr>
  <?php endwhile; ?>
</tbody>
        </table>
      </div>
    </div>
  </div>

</div>

</body>
</html>
