<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rome Travel Itinerary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    /* ────────────  LAYOUT & THEME  ──────────── */
    header{
      position:fixed;top:0;left:0;width:100%;z-index:1000;
      background:linear-gradient(to right,#0077cc,#005fa3);color:#fff;
      padding:20px 40px;display:flex;justify-content:space-between;align-items:center;
      box-shadow:0 4px 8px rgba(0,0,0,.1)
    }
    header h1{font-size:28px;font-weight:bold}
    body{background:#f8f9fa}
    h2{color:#007bff}

    /* ────────────  CARD STYLE  ──────────── */
    .card{
      position:relative;border:none;border-radius:16px;overflow:hidden;
      box-shadow:0 4px 12px rgba(0,0,0,.1);
      transition:transform .3s ease,box-shadow .3s ease
    }
    .card:hover{transform:translateY(-5px);box-shadow:0 6px 16px rgba(0,0,0,.15)}
    .card img{height:200px;object-fit:cover}
    .place-details{font-size:.95rem;color:#555}

    /* drag‑n‑drop & remove - These are now hidden */
    .card .remove-btn{ display:none; }
    .card.dragging{ opacity:1; border:none; } /* Resetting styles as not needed */

    /* buttons - Book now button is hidden */
    .book-btn{ display:none; }
    .fw-bold{color:#343a40}
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header>
  <br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">Rome, Italy&nbsp;‑&nbsp;6&nbsp;Days Travel Itinerary</h2>
    </div>

    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4 d-flex flex-column align-items-end">
      <p class="fs-5 fw-bold align-self-start">
        Total Budget: $<span id="totalBudget">0</span>
      </p>
      <div class="mb-3"></div>

      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2"></div>
      
      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2"></div>

      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2"></div>
      
      </div>
  </div>

  <script>
    /* ────────────  6‑DAY PLAN — TOTAL $850 ──────────── */
    const defaultDays = [
      {
        title: "Ancient Rome Highlights",
        desc: "Colosseum, Roman Forum, Palatine Hill",
        details: "Walk the arena floor of the Colosseum, then explore the ruins of Rome’s ancient political heart.",
        budget: 150,
        img: "caption (1).jpg"
      },
      {
        title: "Vatican City Wonders",
        desc: "St Peter’s Basilica, Vatican Museums, Sistine Chapel",
        details: "Marvel at Michelangelo’s frescoes and Bernini’s square on a full Vatican day.",
        budget: 140,
        img: "vatican.jpg"
      },
      {
        title: "Classical Rome Stroll",
        desc: "Pantheon, Piazza Navona, Campo de' Fiori",
        details: "Enjoy Rome’s lively squares and the best‑preserved ancient temple, with time for espresso breaks.",
        budget: 130,
        img: "pantheon.jpg"
      },
      {
        title: "Tivoli Day Trip",
        desc: "Villa d’Este & Hadrian’s Villa",
        details: "Ride out to Tivoli to see Renaissance fountains and Emperor Hadrian’s vast country estate.",
        budget: 135,
        img: "tivoli.jpg"
      },
      {
        title: "Trastevere & Gianicolo Hill",
        desc: "Hidden lanes, Basilica of Santa Maria, Sunset view",
        details: "Cross the Tiber to bohemian Trastevere, ending with sunset panoramas from Gianicolo Terrace.",
        budget: 145,
        img: "trastevere.jpg"
      },
      {
        title: "Roman Food & Wine Experience",
        desc: "Market tour, Pasta class, Evening wine tasting",
        details: "Cap your trip with a hands‑on cooking class and a guided tasting of regional wines.",
        budget: 150,
        img: "foodtour.jpg"
      }
    ];

    let days = [...defaultDays];
    // Customizing variable no longer needed
    // let customizing = false;

    const container     = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");
    // References to customization buttons removed
    // const customizeBtn  = document.getElementById("customizeBtn");
    // const saveBtn       = document.getElementById("saveBtn");
    // const discardBtn    = document.getElementById("discardBtn");

    /* ────────────  RENDER CARDS  ──────────── */
    function renderCards(){
      container.innerHTML = "";
      let total = 0;

      days.forEach((day,index)=>{
        total += day.budget;

        const col   = document.createElement("div");
        col.className = "col-md-6";
        // 'draggable' attribute removed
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

        // Conditional display for remove-btn removed
        // if(customizing) card.querySelector(".remove-btn").style.display = "block";

        col.appendChild(card);
        container.appendChild(col);

        /* Drag‑and‑drop for reorder - All related event listeners removed */
        // if(customizing){ ... }
      });

      budgetDisplay.textContent = total;
    }

    /* ────────────  EVENT LISTENERS  ──────────── */
    // Event listener for remove-btn removed
    // container.addEventListener("click",(e)=>{ ... });

    // Event listeners for customizeBtn, saveBtn, and discardBtn removed
    // customizeBtn.addEventListener("click",()=>{ ... });
    // saveBtn.addEventListener("click",()=>{ ... });
    // discardBtn.addEventListener("click",()=>{ ... });

    /* ────────────  INITIALISE  ──────────── */
    renderCards();

    // Date picker restriction logic removed
    // const travelDateInput = document.getElementById("travelDate");
    // const today = new Date();
    // today.setDate(today.getDate()+5);
    // travelDateInput.min = ${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')};

    // Airport data and related country/airport selection logic removed
    // const airportData = { ... };
    // const countrySelect = document.getElementById("departureCountry");
    // const airportSelect = document.getElementById("departurePlace");
    // countrySelect.addEventListener("change", () => { ... });
    // airportSelect.addEventListener("focus", () => { ... });

    // Book Now button event listener removed
    // document.getElementById("bookNowBtn").addEventListener("click", () => { ... });
  </script>
</body>
</html>