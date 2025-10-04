<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Swiss Alps Travel Itinerary</title>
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

    /* .card .remove-btn is no longer needed as customization is removed */
    .card .remove-btn { 
      display: none; 
    }

    /* .card.dragging is no longer needed as drag-and-drop is removed */
    .card.dragging {
      opacity: 1; /* Reset opacity */
      border: none; /* Remove border */
    }

    .card img {
      height: 200px;
      object-fit: cover;
    }

    .place-details {
      font-size: 0.95rem;
      color: #555;
    }

    /* .book-btn is no longer needed as the button is removed */
    .book-btn {
      display: none;
    }

    h2 {
      color: #0077cc;
    }
  </style>
</head>
<body>
  <header>
    <h1>TravelMate</h1>
  </header>
  <br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">Swiss Alps Travel Itinerary</h2>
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
        title: "Arrival in Zurich",
        desc: "Explore Bahnhofstrasse and Lake Zurich",
        details: "Start your journey with a relaxing walk along Bahnhofstrasse and a boat ride on Lake Zurich.",
        budget: 140,
        img: "zurich.jpg"
      },
      {
        title: "Lucerne City Tour",
        desc: "Chapel Bridge, Old Town, Lion Monument",
        details: "Visit the charming town of Lucerne with its medieval bridges and colorful old town.",
        budget: 160,
        img: "lucerne.jpg"
      },
      {
        title: "Mt. Pilatus Adventure",
        desc: "Cable car & Cogwheel railway",
        details: "Enjoy the world's steepest cogwheel railway and panoramic views from the summit.",
        budget: 155,
        img: "cogwheel.jpg"
      },
      {
        title: "Interlaken Exploration",
        desc: "Harder Kulm, Lakes Thun & Brienz",
        details: "Take in breathtaking mountain views and tranquil lakeside towns.",
        budget: 145,
        img: "Harder Kulm.jpg"
      },
      {
        title: "Jungfraujoch Day Trip",
        desc: "Top of Europe - Snow & Ice",
        details: "Ride to the highest railway station in Europe and play in year-round snow.",
        budget: 170,
        img: "Jungfraujoch.jpg"
      },
      {
        title: "Zermatt & Matterhorn Views",
        desc: "Gornergrat Railway, Alpine Village",
        details: "Marvel at the iconic Matterhorn and explore car-free Zermatt.",
        budget: 160,
        img: "zermatt.jpg"
      },
      {
        title: "Montreux & Lake Geneva",
        desc: "Chillon Castle, Lakeside Walk",
        details: "Walk along Lake Geneva and visit the fairy-tale Chillon Castle.",
        budget: 180,
        img: "Montreux.jpg"
      },
      {
        title: "Bern & Departure",
        desc: "UNESCO Old Town, Zytglogge",
        details: "Stroll through Bern's UNESCO old town before returning home.",
        budget: 190,
        img: "zytglogge.jpg"
      }
    ];

    let days = [...defaultDays];
    // Removed 'customizing' variable as customization is no longer present
    // let customizing = false; 

    const container = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");
    // Removed references to customizeBtn, saveBtn, discardBtn as they are removed from HTML

    function renderCards() {
      container.innerHTML = "";
      let total = 0;

      days.forEach((day, index) => {
        total += day.budget;

        const col = document.createElement("div");
        col.className = "col-md-6";
        // Removed draggable attribute as customization is no longer active
        // col.setAttribute("draggable", customizing); 

        const card = document.createElement("div");
        card.className = "card p-3 h-100";

        // Removed the remove-btn from the card's innerHTML
        card.innerHTML = `
          <h5 class="fw-bold mb-2">Day ${index + 1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;

        // Removed conditional display for remove-btn
        // if (customizing) {
        //   card.querySelector(".remove-btn").style.display = "block";
        // }

        col.appendChild(card);
        container.appendChild(col);

        // Removed drag and drop event listeners
      });

      budgetDisplay.textContent = total;
    }

    // Removed event listener for remove-btn
    // container.addEventListener("click", (e) => {
    //   if (e.target.classList.contains("remove-btn")) {
    //     const idx = parseInt(e.target.dataset.index);
    //     if (days.length > 1) {
    //       days.splice(idx, 1);
    //       renderCards();
    //     } else {
    //       alert("At least one day must be present in the itinerary.");
    //     }
    //   }
    // });

    // Removed event listeners for customizeBtn, saveBtn, discardBtn

    renderCards();

    // All date, country, airport selection logic, and the 'Book Now' button's event listener are removed.
  </script>
</body>
</html>