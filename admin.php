<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background-color: #2980b9;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px;
    }
    .sidebar a:hover {
      background-color: #2471a3;
    }
    .badge-warning { color: #856404; background-color: #fff3cd; }
  </style>
</head>
<body>
<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar p-3">
    <h4 class="mb-4">Admin Panel</h4>
    <a href="#">Dashboard</a>
    <a href="#">Bookings</a>
    <a href="#">Users</a>
    <a href="#">Destinations</a>
    <a href="#">Reports</a>
    <a href="#">Settings</a>
    <a href="#" class="mt-5">Logout</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <h3 class="mb-4">Dashboard Overview</h3>
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
          <div class="card-body">
            <h5 class="card-title">Total Users</h5>
            <p class="card-text">120</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
          <div class="card-body">
            <h5 class="card-title">Total Bookings</h5>
            <p class="card-text">235</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
          <div class="card-body">
            <h5 class="card-title">Pending Approvals</h5>
            <p class="card-text">15</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
          <div class="card-body">
            <h5 class="card-title">Rejected</h5>
            <p class="card-text">8</p>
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
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>TRVL-5AE7B2</td>
              <td>Ravi Bharathi</td>
              <td>Tokyo</td>
              <td>2025-07-10</td>
              <td><span class="badge bg-warning text-dark">Pending</span></td>
              <td>
                <button class="btn btn-success btn-sm">Accept</button>
                <button class="btn btn-danger btn-sm">Reject</button>
              </td>
            </tr>
            <!-- More bookings dynamically generated -->
          </tbody>
        </table>
      </div>
    </div>

    <!-- Chart -->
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
<!-- In this code give a backend that will be connected to our database and the booking details can be shown , In this code you seen booking id, name, destination, date , status and actions. give additional column that contain view option of full details of user and booking plans, and also above you see total user, total bookings, . . .  . are change according to the database. -->
