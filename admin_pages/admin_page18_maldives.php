<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Maldives Travel Itinerary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    header {
      position: fixed;
      top: 0; left: 0; width: 100%;
      z-index: 1000;
      background: linear-gradient(to right, #0077cc, #005fa3);
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    header h1 { font-size: 28px; font-weight: bold; }
    body { background: #f8f9fa; }
    .card {
      position: relative;
      border: none;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15); }
    .card img { height: 200px; object-fit: cover; }
    .place-details { font-size: 0.95rem; color: #555; }

    /* Hide elements related to customization and booking */
    .remove-btn,
    #customizeBtn,
    #saveBtn,
    #discardBtn,
    #travelDate,
    label[for="travelDate"],
    #departureCountry,
    label[for="departureCountry"],
    #departurePlace,
    label[for="departurePlace"],
    #bookNowBtn {
      display: none !important;
    }

    .book-btn {
      background: #28a745;
      border: none;
      padding: 8px 16px;
      color: white;
      border-radius: 8px;
      transition: background 0.3s ease;
    }
    .book-btn:hover { background: #218838; }
    .fw-bold { color: #343a40; }
    h2 { color: #0072ff; }
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header><br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">Maldives - 5 Days Travel Itinerary</h2>
    </div>

    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4 d-flex flex-column align-items-end">
      <p class="fs-5 fw-bold align-self-start">Total Budget: $<span id="totalBudget">0</span></p>
      <div class="mb-3">
        </div>

      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
        </div>
      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
        </div>

      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
        </div>
      </div>
  </div>

  <script>
    const defaultDays = [
      {
        title: "Resort Arrival & Beach Relaxation",
        desc: "Check-in, Sunset Walk, Private Beach",
        details: "Arrive at your island resort and unwind on the white sandy beach with stunning sunset views.",
        budget: 200,
        img: "maldives-beach.jpg"
      },
      {
        title: "Snorkeling Adventure",
        desc: "Coral Reefs, Marine Life, Underwater Photos",
        details: "Explore the vibrant marine ecosystem with guided snorkeling tours in crystal-clear waters.",
        budget: 200,
        img: "snorkeling.jpg"
      },
      {
        title: "Island Hopping",
        desc: "Local Islands, Speedboat Transfers, Cultural Visits",
        details: "Hop between inhabited islands to experience authentic Maldivian culture and village life.",
        budget: 190,
        img: "island-hopping.jpg"
      },
      {
        title: "Water Sports & Relaxation",
        desc: "Jet Ski, Kayak, Paddleboard",
        details: "Enjoy thrilling water activities or just relax at the resort spa with ocean views.",
        budget: 200,
        img: "watersports.jpg"
      },
      {
        title: "Dolphin Cruise & Farewell Dinner",
        desc: "Sunset Cruise, Dolphin Watching, Beach BBQ",
        details: "End your trip with a magical dolphin cruise and a romantic dinner on the beach.",
        budget: 210,
        img: "dolphin-cruise.jpg"
      }
    ];

    let days = [...defaultDays];
    // customizing variable is no longer needed

    const container = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");

    // References to customize, save, and discard buttons are removed

    function renderCards() {
      container.innerHTML = "";
      let total = 0;

      days.forEach((day, index) => {
        total += day.budget;

        const col = document.createElement("div");
        col.className = "col-md-6";
        // draggable attribute removed

        const card = document.createElement("div");
        card.className = "card p-3 h-100";

        card.innerHTML = `
          <h5 class="fw-bold mb-2">Day ${index + 1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;

        col.appendChild(card);
        container.appendChild(col);

        // Drag and drop event listeners are removed
      });

      budgetDisplay.textContent = total;
    }

    // Event listener for remove-btn is removed
    // Event listeners for customize, save, and discard buttons are removed

    renderCards();

    // Date input and airport selection logic are removed
    // const travelDateInput = document.getElementById("travelDate");
    // const today = new Date();
    // today.setDate(today.getDate() + 5);
    // const yyyy = today.getFullYear();
    // const mm = String(today.getMonth() + 1).padStart(2, '0');
    // const dd = String(today.getDate()).padStart(2, '0');
    // travelDateInput.min = ${yyyy}-${mm}-${dd};

    // The airportData object is no longer needed since the airport selection functionality is removed.
    // const airportData = { ... };

    // const countrySelect = document.getElementById("departureCountry");
    // const airportSelect = document.getElementById("departurePlace");

    // All logic related to populating and interacting with country and airport selectors is removed.

    // Book Now button event listener is removed.
  </script>
</body>
</html>