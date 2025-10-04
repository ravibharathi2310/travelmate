<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>New York Travel Itinerary</title>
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
    
    /* Remove-btn is hidden as customization is removed */
    .remove-btn { display: none; }
    
    /* Dragging styles are no longer needed */
    .card.dragging {
      opacity: 1; 
      border: none;
    }
    .place-details { font-size: 0.95rem; color: #555; }
    
    /* Book-btn is hidden as it's no longer used */
    .book-btn { display: none; }
    
    .fw-bold { color: #343a40; }
    h2 { color: #007bff; }
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header><br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">New York, USA - 4 Days Travel Itinerary</h2>
    </div>
    <div id="daysContainer" class="row g-4"></div>
    <div class="mt-4 d-flex flex-column align-items-end">
      <p class="fs-5 fw-bold align-self-start">Total Budget: $<span id="totalBudget">0</span></p>
      
      <div class="mb-3"></div>
      
      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2"></div>

      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2"></div>

      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2"></div>
      
      </div>
  </div>

  <script>
    const defaultDays = [
      {
        title: "Manhattan Marvels",
        desc: "Times Square, Empire State Building, Bryant Park",
        details: "Start your trip with iconic landmarks in Midtown Manhattan, including Times Square and Empire State Building.",
        budget: 150,
        img: "manhattan.jpg"
      },
      {
        title: "Statue of Liberty & Downtown",
        desc: "Liberty Island, Wall Street, 9/11 Memorial",
        details: "Take a ferry to the Statue of Liberty, walk through Wall Street, and visit the 9/11 Memorial.",
        budget: 140,
        img: "liberty.jpg"
      },
      {
        title: "Central Park & Museums",
        desc: "Central Park, The Met, Natural History Museum",
        details: "Spend the day exploring Central Park and world-class museums nearby.",
        budget: 160,
        img: "centralpark.jpg"
      },
      {
        title: "Brooklyn Vibes",
        desc: "Brooklyn Bridge, DUMBO, Prospect Park",
        details: "Walk across Brooklyn Bridge, explore the DUMBO arts district and relax at Prospect Park.",
        budget: 150,
        img: "brooklyn.jpg"
      }
    ];

    let days = [...defaultDays];
    // 'customizing' variable is no longer needed
    // let customizing = false; 

    const container = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");
    // References to customization buttons are removed
    // const customizeBtn = document.getElementById("customizeBtn");
    // const saveBtn = document.getElementById("saveBtn");
    // const discardBtn = document.getElementById("discardBtn");

    function renderCards() {
      container.innerHTML = "";
      let total = 0;
      days.forEach((day, index) => {
        total += day.budget;
        const col = document.createElement("div");
        col.className = "col-md-6";
        // 'draggable' attribute is removed as customization is disabled
        // col.setAttribute("draggable", customizing); 
        const card = document.createElement("div");
        card.className = "card p-3 h-100";
        card.innerHTML = `
          <h5 class="fw-bold mb-2">Day ${index + 1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;
        // Conditional display for remove-btn is no longer needed
        // if (customizing) card.querySelector(".remove-btn").style.display = "block";
        col.appendChild(card);
        container.appendChild(col);
        // Drag and drop event listeners are removed
      });
      budgetDisplay.textContent = total;
    }

    // Event listener for remove-btn is removed
    // container.addEventListener("click", (e) => { ... });

    // Event listeners for customize, save, and discard buttons are removed
    // customizeBtn.addEventListener("click", () => { ... });
    // saveBtn.addEventListener("click", () => { ... });
    // discardBtn.addEventListener("click", () => { ... });

    renderCards();

    // Date input and airport selection logic are removed
    // const travelDateInput = document.getElementById("travelDate");
    // const today = new Date();
    // today.setDate(today.getDate() + 5);
    // const yyyy = today.getFullYear();
    // const mm = String(today.getMonth() + 1).padStart(2, '0');
    // const dd = String(today.getDate()).padStart(2, '0');
    // travelDateInput.min = ${yyyy}-${mm}-${dd};

    // const airportData = { ... }; // Airport data remains, but related functionality is gone.
    // const countrySelect = document.getElementById("departureCountry");
    // const airportSelect = document.getElementById("departurePlace");

    // Populate countries logic removed
    // countrySelect.addEventListener("change", () => { ... });
    // airportSelect.addEventListener("focus", () => { ... });

    // Book Now button event listener is removed
    // document.getElementById("bookNowBtn").addEventListener("click", () => { ... });
  </script>
</body>
</html>