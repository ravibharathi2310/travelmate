<?php
session_start();
include "server.php";

// Step 1: Get booking ID from GET or SESSION
$bookingId = $_GET['booking_id'] ?? $_SESSION['booking_id'] ?? null;

if (!$bookingId) {
    echo "Booking ID is missing!";
    exit;
}

// Step 2: Fetch booking and user data
$query = "SELECT b.*, u.name 
          FROM bookings b 
          JOIN user u ON b.email = u.email 
          WHERE b.booking_id = '$bookingId' LIMIT 1";

$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Booking not found!";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Step 3: Extract info for display
$username = htmlspecialchars($data['name']);
$email = htmlspecialchars($data['email']);
$destination = htmlspecialchars($data['tour_place']);
$departure = htmlspecialchars($data['departure_place']);
$totalCost = htmlspecialchars($data['total_cost']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Successful</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      background: #e9f7ef;
      font-family: 'Poppins', sans-serif;
      text-align: center;
      padding: 50px;
      color: #2e4053;
    }

    .container {
      background: #ffffff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      display: inline-block;
      max-width: 600px;
    }

    h1 {
      color: #28a745;
      font-size: 34px;
    }

    p {
      font-size: 18px;
      margin: 10px 0;
    }

    .btn {
      background-color: #007bff;
      color: #fff;
      padding: 12px 25px;
      border: none;
      border-radius: 25px;
      font-size: 16px;
      margin-top: 20px;
      cursor: pointer;
      text-decoration: none;
    }

    .btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Payment Successful!</h1>
    <p>Thank you, <strong><?php echo $username; ?></strong>.</p>
    <p>Your booking ID is <strong><?php echo $bookingId; ?></strong></p>
    <p>Your trip to <strong><?php echo $destination; ?></strong> from <strong><?php echo $departure; ?></strong> is confirmed.</p>
    <p><strong>Total Cost:</strong> $<?php echo $totalCost; ?></p>
    <button class="btn" onclick="generatePDF()">Download Invoice PDF</button>
    <br><br>
    <a href="user.php" class="btn">Go to Dashboard</a>
  </div>

  <!-- jsPDF (stable version) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
  <script>
    function generatePDF() {
      var doc = new jsPDF();

      var username = "<?php echo $username; ?>";
      var email = "<?php echo $email; ?>";
      var bookingId = "<?php echo $bookingId; ?>";
      var destination = "<?php echo $destination; ?>";
      var departure = "<?php echo $departure; ?>";
      var totalCost = "<?php echo $totalCost; ?>";

      doc.setFontSize(20);
      doc.setTextColor(40, 116, 166);
      doc.text("TravelMate - Booking Invoice", 20, 20);

      doc.setFontSize(14);
      doc.setTextColor(0, 0, 0);
      doc.text("Username: " + username, 20, 40);
      doc.text("Email: " + email, 20, 50);
      doc.text("Booking ID: " + bookingId, 20, 60);
      doc.text("Destination: " + destination, 20, 70);
      doc.text("Departure Point: " + departure, 20, 80);
      doc.text("Total Cost: $" + totalCost, 20, 90);

      doc.setFontSize(12);
      doc.setTextColor(100);
      doc.text("Thank you for booking with TravelMate!", 20, 110);

      doc.save("Invoice_" + bookingId + ".pdf");
    }
  </script>
</body>
</html>
