<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cape Town Travel Itinerary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    /* ─────────  Global Theme  ───────── */
    header{
      position:fixed;top:0;left:0;width:100%;z-index:1000;
      background:linear-gradient(to right,#0077cc,#005fa3);color:#fff;
      padding:20px 40px;display:flex;justify-content:space-between;align-items:center;
      box-shadow:0 4px 8px rgba(0,0,0,.1)
    }
    header h1{font-size:28px;font-weight:bold}
    body{background:#f8f9fa}
    h2{color:#007bff}

    /* ─────────  Card Design  ───────── */
    .card{
      position:relative;border:none;border-radius:16px;overflow:hidden;
      box-shadow:0 4px 12px rgba(0,0,0,.1);
      transition:transform .3s ease,box-shadow .3s ease
    }
    .card:hover{transform:translateY(-5px);box-shadow:0 6px 16px rgba(0,0,0,.15)}
    .card img{height:200px;object-fit:cover}
    .place-details{font-size:.95rem;color:#555}

    /* Remove button + drag state - These are now hidden */
    .remove-btn{ display:none; }
    .card.dragging{ opacity:1; border:none; } /* Resetting styles as not needed */

    /* Action buttons - All control buttons are hidden */
    .btn, .form-control, label[for="travelDate"], label[for="departureCountry"], label[for="departurePlace"] {
      display: none !important;
    }
    .fw-bold{color:#343a40} /* Keep this for the total budget text */
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header>
  <br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">Cape Town, South Africa ‑ 7 Days Travel Itinerary</h2>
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
    /* ─────────  7‑Day Cape Town Plan — Total $1100  ───────── */
    const defaultDays = [
      {
        title: "Table Mountain & City Bowl",
        desc: "Cableway, Company’s Garden, Bo‑Kaap",
        details: "Ride the rotating cable car to the summit of Table Mountain, stroll the historic Company’s Garden and photograph Bo‑Kaap’s colorful houses.",
        budget: 160,
        img: "tablemountain.jpg"
      },
      {
        title: "Robben Island & V&A Waterfront",
        desc: "Ferry tour, Nelson Mandela’s Cell, Harbour Walk",
        details: "Sail to Robben Island for its poignant history, then browse restaurants and boutiques around the vibrant V&A Waterfront.",
        budget: 150,
        img: "robbenisland.jpg"
      },
      {
        title: "Cape Peninsula Road‑trip",
        desc: "Chapman’s Peak, Cape Point, Boulders Beach penguins",
        details: "Scenic drive along Chapman’s Peak to Cape of Good Hope, meeting African penguins at Boulders Beach.",
        budget: 160,
        img: "capepeninsula.jpg"
      },
      {
        title: "Winelands Excursion",
        desc: "Stellenbosch & Franschhoek tastings",
        details: "Sip award‑winning Chenin and Pinotage, wander oak‑lined streets, and ride the Franschhoek Wine Tram.",
        budget: 150,
        img: "winelands.jpg"
      },
      {
        title: "Kirstenbosch & Constantia",
        desc: "Tree Canopy Walkway, Groot Constantia Estate",
        details: "Explore one of the world’s great botanical gardens, then sample vintages at South Africa’s oldest wine estate.",
        budget: 155,
        img: "kirstenbosch.jpg"
      },
      {
        title: "Atlantic Seaboard Leisure",
        desc: "Sea Point Promenade, Camps Bay Beach, Sunset Cruise",
        details: "Cycle the promenade, relax on Camps Bay’s white sands, and finish with a sunset catamaran cruise.",
        budget: 165,
        img: "campsbay.jpg"
      },
      {
        title: "Township Culture & Markets",
        desc: "Langa walking tour, Old Biscuit Mill, Greenmarket Square",
        details: "Gain insight on a guided township visit, then shop local crafts and gourmet treats at buzzing markets.",
        budget: 160,
        img: "township.jpg"
      }
    ];

    let days = [...defaultDays];
    // 'customizing' variable is no longer needed
    // let customizing = false;

    const container     = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");
    // References to customize, save, and discard buttons are removed
    // const customizeBtn  = document.getElementById("customizeBtn");
    // const saveBtn       = document.getElementById("saveBtn");
    // const discardBtn    = document.getElementById("discardBtn");

    /* ─────────  Render Cards  ───────── */
    function renderCards(){
      container.innerHTML = "";
      let total = 0;

      days.forEach((day,index)=>{
        total += day.budget;

        const col   = document.createElement("div");
        col.className = "col-md-6";
        // 'draggable' attribute is removed as customization is disabled
        // col.setAttribute("draggable", customizing);

        const card = document.createElement("div");
        card.className = "card p-3 h-100";
        card.innerHTML = `
          <h5 class="fw-bold mb-2">Day ${index+1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;

        // Conditional display for remove-btn is no longer needed
        // if(customizing) card.querySelector(".remove-btn").style.display = "block";

        col.appendChild(card);
        container.appendChild(col);

        /* Drag‑and‑drop - All related event listeners are removed */
        // if(customizing){ ... }
      });

      budgetDisplay.textContent = total;
    }

    /* ─────────  Interaction Controls - All event listeners are removed  ───────── */
    // container.addEventListener("click",(e)=>{ ... });
    // customizeBtn.addEventListener("click",()=>{ ... });
    // saveBtn.addEventListener("click",()=>{ ... });
    // discardBtn.addEventListener("click",()=>{ ... });

    /* ─────────  Init  ───────── */
    renderCards();

    /* Travel‑date minimum (today +5) - All related logic is removed */
    // const travelDateInput = document.getElementById("travelDate");
    // const today = new Date();
    // today.setDate(today.getDate()+5);
    // travelDateInput.min = ${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')};

    // Airport data remains, but its functionality for selection is removed.
    // const airportData = { ... };

    // const countrySelect = document.getElementById("departureCountry");
    // const airportSelect = document.getElementById("departurePlace");

    // Populate countries and airports logic removed
    // for (let country in airportData) { ... }
    // countrySelect.addEventListener("change", () => { ... });
    // airportSelect.addEventListener("focus", () => { ... });

    // Book Now button event listener is removed
    // document.getElementById("bookNowBtn").addEventListener("click", () => { ... });
  </script>
</body>
</html>