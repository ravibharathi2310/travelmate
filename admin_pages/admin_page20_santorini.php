<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Santorini Travel Itinerary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      background: linear-gradient(to right, #0077cc, #005fa3);
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    header h1 {
      font-size: 28px;
      font-weight: bold;
    }

    body {
      background: #f8f9fa;
    }

    .card {
      position: relative;
      border: none;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    /* Hide elements related to customization and booking */
    .card .remove-btn,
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

    .card img {
      height: 200px;
      object-fit: cover;
    }

    .place-details {
      font-size: 0.95rem;
      color: #555;
    }

    .fw-bold {
      color: #343a40;
    }

    h2 {
      color: #007bff;
    }
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header>
  <div class="container py-4">
    <h2 class="fw-bold mb-4">Santorini Travel Itinerary</h2>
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
        title: "Arrival & Fira Exploration",
        desc: "Fira Town, Cable Car, Sunset Dining",
        details: "Begin in the capital Fira with its whitewashed alleys, shops, and sunset dining overlooking the caldera.",
        budget: 180,
        img: "santorini1.jpg"
      },
      {
        title: "Oia & Amoudi Bay",
        desc: "Oia Village, Blue Domes, Amoudi Sunset",
        details: "Visit Oia for iconic blue domes, explore its boutiques, and enjoy seafood at Amoudi Bay during sunset.",
        budget: 190,
        img: "santorini2.jpg"
      },
      {
        title: "Beaches & Wine",
        desc: "Red Beach, Perissa, Santo Wines",
        details: "Relax at Red and Perissa beaches and taste famous Assyrtiko wines at Santo Winery.",
        budget: 180,
        img: "santorini3.jpg"
      },
      {
        title: "Caldera Cruise",
        desc: "Volcano, Hot Springs, Sunset Catamaran",
        details: "Take a cruise to the caldera’s volcano and hot springs, ending with a sunset sail and BBQ on board.",
        budget: 190,
        img: "santorini4.jpg"
      },
      {
        title: "Ancient Akrotiri & Farewell",
        desc: "Akrotiri Ruins, Lighthouse, Greek Tavern",
        details: "Discover the ancient ruins of Akrotiri, visit the lighthouse, and enjoy your last meal in a cliffside taverna.",
        budget: 180,
        img: "santorini5.jpg"
      }
    ];

    let days = [...defaultDays];
    // customizing variable and related logic removed

    const container = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");

    // References to customization buttons are removed

    function renderCards() {
      container.innerHTML = "";
      let total = 0;
      days.forEach((day, index) => {
        total += day.budget;

        const col = document.createElement("div");
        col.className = "col-md-6";
        // draggable attribute removed

        const card = document.createElement("div");
        card.className = "card p-3 h-100 position-relative";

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

    // Event listeners for remove button and customization buttons are removed.

    renderCards();

    // All date input, country/airport selection, and booking logic are removed.
  </script>
</body>
</html>