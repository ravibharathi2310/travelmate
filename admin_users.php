<?php
include "server.php";
include "admin_sidebar.php";

$search = $_GET['search'] ?? '';
$stmt = $con->prepare("SELECT * FROM user WHERE name LIKE ? ORDER BY name DESC");
$searchParam = '%' . $search . '%';
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$result = $stmt->get_result();
$totalUsers = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Users - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .main-content {
      margin-left: 230px;
      padding: 30px;
      background-color: #f8f9fa;
      min-height: 100vh;
    }

    .user-card {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      padding: 20px;
      margin-bottom: 20px;
      transition: transform 0.3s;
    }

    .user-card:hover {
      transform: scale(1.01);
    }

    .user-title {
      font-size: 1.2rem;
      font-weight: 600;
    }

    .user-info {
      margin: 0;
      color: #555;
    }

    .label {
      font-weight: 500;
      color: #333;
    }

    .search-bar {
      max-width: 400px;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>

<div class="main-content">
  <h3 class="mb-4">👥 Total Users: <?= $totalUsers ?></h3>

  <form method="GET" class="search-bar">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Search user by name..." value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-primary" type="submit">Search</button>
    </div>
  </form>

  <?php if ($totalUsers > 0): ?>
    <?php while ($user = $result->fetch_assoc()): ?>
      <div class="user-card">
        <p class="user-title"><?= htmlspecialchars($user['name']) ?></p>
        <p class="user-info"><span class="label">Email:</span> <?= htmlspecialchars($user['email']) ?></p>
        <p class="user-info"><span class="label">Phone:</span> <?= htmlspecialchars($user['mobile'] ?? 'N/A') ?></p>
        <p class="user-info"><span class="label">Address:</span> <?= htmlspecialchars($user['address'] ?? 'N/A') ?></p>
        <!-- Add more user details as needed -->
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No users found.</p>
  <?php endif; ?>
</div>

</body>
</html>
