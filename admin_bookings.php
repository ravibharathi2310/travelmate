<?php
include "server.php";
include "admin_sidebar.php";
$result = $con->query("SELECT * FROM bookings ORDER BY travel_date DESC");
$totalBookings = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bookings - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .main-content {
      margin-left: 230px;
      padding: 30px;
    }
    .booking-card {
      border-left: 6px solid #2980b9;
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      margin-bottom: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: 0.3s;
    }
    .booking-card:hover {
      transform: scale(1.01);
    }
    .badge-status {
      font-size: 0.85rem;
      padding: 7px 14px;
      border-radius: 20px;
    }
    .badge-pending { background-color: #fff3cd; color: #856404; }
    .badge-accepted { background-color: #d4edda; color: #155724; }
    .badge-rejected { background-color: #f8d7da; color: #721c24; }
    .btn-view {
      background-color: #2980b9;
      color: white;
      padding: 6px 14px;
      font-size: 0.9rem;
      border: none;
      border-radius: 8px;
    }
    .btn-view:hover {
      background-color: #21618c;
    }
    .modal-header {
      background-color: #2980b9;
      color: white;
    }
    

  </style>
</head>
<body>


<!-- Main Content -->
<div class="main-content">
  <h3 class="mb-4">📋 Total Bookings: <?= $totalBookings ?></h3>

  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="booking-card">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-1"><?= htmlspecialchars($row['name']) ?> → <span class="text-primary"><?= htmlspecialchars($row['tour_place']) ?></span></h5>
          <p class="mb-1"><strong>From:</strong> <?= htmlspecialchars($row['departure_place']) ?></p>
          <p class="mb-1"><strong>Date:</strong> <?= htmlspecialchars($row['travel_date']) ?></p>
        </div>
        <div class="text-end">
          <?php
            $status = strtolower($row['status']);
            $badgeClass = $status === 'pending' ? 'badge-pending' : ($status === 'accepted' ? 'badge-accepted' : 'badge-rejected');
          ?>
          <span class="badge badge-status <?= $badgeClass ?>"><?= ucfirst($status) ?></span><br><br>
          <button class="btn-view" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['booking_id'] ?>">View</button>
        </div>
      </div>
    </div>

    <!-- Modal for View Details -->
    <div class="modal fade" id="viewModal<?= $row['booking_id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $row['booking_id'] ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLabel<?= $row['booking_id'] ?>">Booking ID: <?= $row['booking_id'] ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
            <p><strong>Tour Place:</strong> <?= htmlspecialchars($row['tour_place']) ?></p>
            <p><strong>Departure:</strong> <?= htmlspecialchars($row['departure_place']) ?></p>
            <p><strong>Date of Travel:</strong> <?= htmlspecialchars($row['travel_date']) ?></p>
            <p><strong>Number of People:</strong> <?= $row['num_people'] ?></p>
            <p><strong>Travel Cost:</strong> ₹<?= number_format($row['travel_cost'], 2) ?></p>
            <p><strong>Total Cost:</strong> ₹<?= number_format($row['total_cost'], 2) ?></p>
            <p><strong>Status:</strong> <?= ucfirst($row['status']) ?></p>
            <?php
            if (!empty($row['itinerary'])) {
    echo '<div class="mt-3">';
    echo '<strong>🗓️ Itinerary:</strong><br>';
    $itinerary = json_decode($row['itinerary'], true);

    if (is_array($itinerary)) {
        echo '<ul class="list-group">';
        foreach ($itinerary as $index => $day) {
            echo '<li class="list-group-item">';
            echo '<strong>Day ' . ($index + 1) . ':</strong> ' . htmlspecialchars($day['title']) . '<br>';
            echo '<small>' . htmlspecialchars($day['desc']) . '</small><br>';
            echo '<small><em>' . htmlspecialchars($day['details']) . '</em></small><br>';
            echo '💵 Budget: $' . htmlspecialchars($day['budget']);
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>(Itinerary data corrupted or missing)</p>';
    }

    echo '</div>';
}
    echo '<br>';
    ?>
          </div>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

</body>
</html>
