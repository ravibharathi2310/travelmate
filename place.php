<?php
session_start();
include "server.php";

if (!isset($_SESSION['email'])) {
    echo "User not logged in!";
    exit;
}

$email = $_SESSION['email'];
$sql = "SELECT * FROM user WHERE email = '$email'";
$result = mysqli_query($con, $sql);

$_SESSION['booking_id'] = strtoupper(uniqid("TRVL-"));

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $username = $user['name'];
    $email = $user['email'];
    $bookingId = $_SESSION['booking_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Trip Summary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body class="bg-light">
<div id="billContent">
  <div class="container py-4">
    <h2 class="text-primary mb-4">Trip Summary</h2>
    <p><strong>Travel Date:</strong> <span id="summaryDate"></span></p>
    <p><strong>Departure Place:</strong> <span id="summaryDeparture"></span></p>
    <p><strong>Travel Cost:</strong> $<span id="summaryTravelCost"></span></p>
    <p><strong>Number of People:</strong> <span id="summaryNumPeople"></span></p>
    <div class="card p-3 mb-4 shadow-sm">
      <h5 class="fw-bold mb-2">Booking Details</h5>
      <p><strong>Name:</strong> <?= htmlspecialchars($username); ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($email); ?></p>
      <p><strong>Booking ID:</strong> <?= $bookingId; ?></p>
    </div>

    
      
    

    <div class="mt-4">
      <h4>Day-wise Itinerary</h4>
      <div id="summaryDays" class="row g-3"></div>
    </div>

    <div class="mt-4">
      <h4 class="text-success">Total Cost: $<span id="summaryGrandTotal"></span></h4>
    </div>
  </div>
</div>

<div class="container py-4">
  <button class="btn btn-primary px-4 py-2 fw-bold text-white" id="bookNowBtn">Book Now</button>
</div>
<div class="container py-2">
  <a href="user.php" class="btn btn-primary">← Back to Home</a>
</div>
<script>
  const itinerary = JSON.parse(sessionStorage.getItem("itinerary"));
  const date = sessionStorage.getItem("travelDate");
  const place = sessionStorage.getItem("departurePlace");
  const travelCost = parseFloat(sessionStorage.getItem("flightCost")) || 0;
  const grandTotal = parseFloat(sessionStorage.getItem("grandTotal")) || 0;
  const numPeople = parseInt(sessionStorage.getItem("numPeople")) || 1;

  document.getElementById("summaryDate").textContent = date;
  document.getElementById("summaryDeparture").textContent = place;
  document.getElementById("summaryTravelCost").textContent = travelCost;
  document.getElementById("summaryNumPeople").textContent = numPeople;

  const totalCostEl = document.getElementById("summaryGrandTotal");
  totalCostEl.textContent = (grandTotal * numPeople).toFixed(2);

  const container = document.getElementById("summaryDays");
  itinerary.forEach((day, index) => {
    const col = document.createElement("div");
    col.className = "col-md-6";
    col.innerHTML = `
      <div class="card p-3 h-100">
        <h5 class="fw-bold">Day ${index + 1}: ${day.title}</h5>
        <p>${day.desc}</p>
        <p><small>${day.details}</small></p>
        <p><strong>Budget:</strong> $${day.budget}</p>
      </div>
    `;
    container.appendChild(col);
  });

  document.getElementById("bookNowBtn").addEventListener("click", () => {
  const confirmBooking = confirm("Are you sure you want to book this trip?");
  if (!confirmBooking) return;

  const numPeople = parseInt(sessionStorage.getItem("numPeople")) || 1;
  const itinerary = JSON.parse(sessionStorage.getItem("itinerary"));
  const travelDate = sessionStorage.getItem("travelDate");
  const departurePlace = sessionStorage.getItem("departurePlace");
  const flightCost = parseFloat(sessionStorage.getItem("flightCost")) || 0;
  const baseTotal = parseFloat(sessionStorage.getItem("grandTotal")) || 0;
  const grandTotal = baseTotal * numPeople;
  const tourPlace = sessionStorage.getItem("destination");

  if (!tourPlace) {
    alert("Tour place not set in sessionStorage. Please go back and select a destination.");
    return;
  }

  fetch("insert_booking.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({
      tourPlace,
      departurePlace,
      travelDate,
      flightCost,
      totalCost: grandTotal,
      numPeople,
      itinerary
    })
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const bookBtn = document.getElementById("bookNowBtn");
        bookBtn.style.display = "none";

        const statusTag = document.createElement("span");
        statusTag.className = "badge bg-warning text-dark fw-bold mt-3";
        statusTag.textContent = "Pending";
        bookBtn.parentElement.appendChild(statusTag);
      } else {
        alert("Failed to book: " + data.message);
      }
    })
    .catch(error => {
      console.error("Error occurred during fetch:", error);
      alert("Unexpected error occurred.");
    });
});

</script>
</body>
</html>
