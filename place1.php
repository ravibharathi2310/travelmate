<?php
session_start();

if (!isset($_SESSION['booking_id'])) {
    $_SESSION['booking_id'] = strtoupper(uniqid("TRVL-"));
}
$bookingId = $_SESSION['booking_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Trip Summary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://js.stripe.com/v3/"></script>
</head>
<body class="bg-light">
  <div id="billContent">
    <div class="container py-4">
      <h2 class="text-primary mb-4">Trip Summary</h2>
      <p><strong>Travel Date:</strong> <span id="summaryDate"></span></p>
      <p><strong>Departure Place:</strong> <span id="summaryDeparture"></span></p>
      <p><strong>Travel Cost:</strong> $<span id="summaryTravelCost"></span></p>

      <div class="card p-3 mb-4 shadow-sm">
        <h5 class="fw-bold mb-2">Booking Details</h5>
        <p><strong>Booking ID:</strong> <?php echo $bookingId; ?></p>
      </div>

      <div class="mt-4">
        <h4>Day-wise Itinerary</h4>
        <div id="summaryDays" class="row g-3"></div>
      </div>

      <div class="mt-4">
        <h4 class="text-success">Total Cost: $<span id="summaryGrandTotal"></span></h4>
      </div>

      <div class="mt-4">
        <label for="numPeople" class="form-label fw-bold">Number of People:</label>
        <input type="number" id="numPeople" class="form-control w-25" value="1" min="1" />
      </div>
    </div>
  </div>

  <div class="container py-4">
    <button class="btn btn-primary px-4 py-2 fw-bold text-white" id="payNowBtn">Proceed to Pay</button>
  </div>

  <script>
    const itinerary = JSON.parse(sessionStorage.getItem("itinerary"));
    const date = sessionStorage.getItem("travelDate");
    const place = sessionStorage.getItem("departurePlace");
    const travelCost = parseFloat(sessionStorage.getItem("travelCost")) || 0;
    const grandTotal = parseFloat(sessionStorage.getItem("grandTotal")) || 0;

    document.getElementById("summaryDate").textContent = date;
    document.getElementById("summaryDeparture").textContent = place;
    document.getElementById("summaryTravelCost").textContent = travelCost;

    const totalCostEl = document.getElementById("summaryGrandTotal");
    const numPeopleEl = document.getElementById("numPeople");

    function updateTotalCost() {
      const numPeople = parseInt(numPeopleEl.value) || 1;
      const total = grandTotal * numPeople;
      totalCostEl.textContent = total.toFixed(2);
      return total;
    }

    // Initial total
    updateTotalCost();

    numPeopleEl.addEventListener("input", updateTotalCost);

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

    // Stripe Payment
    document.getElementById("payNowBtn").addEventListener("click", async () => {
      const amount = updateTotalCost(); // updated amount
      const stripe = Stripe("pk_test_51RZluXPvLz8xyi9cMF9zzV8EBxz6VbtqcDchYFt1dQfLgoMooYrUe9b2YJ0PQSAMq7c2eyv8R8gH2BRP2RHqv2vv00WdYzPnD7"); // your test public key

      const response = await fetch("http://localhost:4242/create-checkout-session", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ amount: Math.round(amount * 100) }) // in cents
      });

      const session = await response.json();
      if (session.id) {
        stripe.redirectToCheckout({ sessionId: session.id });
      } else {
        alert("Stripe session creation failed");
      }
    });
  </script>
</body>
</html>
