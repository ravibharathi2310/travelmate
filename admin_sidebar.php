<!-- admin_sidebar.php -->
<div class="sidebar">
  <h4 class="mb-4">Admin Panel</h4>
  <a href="admin_dashboard1.php" class="<?= basename($_SERVER['PHP_SELF']) === 'admin_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
  <a href="admin_bookings.php" class="<?= basename($_SERVER['PHP_SELF']) === 'admin_bookings.php' ? 'active' : '' ?>">Bookings</a>
  <a href="admin_users.php" class="<?= basename($_SERVER['PHP_SELF']) === 'admin_users.php' ? 'active' : '' ?>">Users</a>
  <a href="admin_destinations.php" class="<?= basename($_SERVER['PHP_SELF']) === 'admin_destinations.php' ? 'active' : '' ?>">Destinations</a>
  <a href="admin_logout.php" class="mt-5">Logout</a>
</div>

<style>
  .sidebar {
    width: 230px;
    background-color: #2980b9;
    color: white;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    padding: 20px;
  }

  .sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 12px 15px;
    margin-bottom: 10px;
    border-radius: 5px;
    font-weight: 500;
  }

  .sidebar a:hover,
  .sidebar a.active {
    background-color: #1f5f8b;
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
  }

  .main-content {
    margin-left: 230px;
    padding: 30px;
    background-color: #f0f4f8;
    min-height: 100vh;
  }
</style>
