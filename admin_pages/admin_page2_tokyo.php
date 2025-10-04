<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tokyo Travel Itinerary</title>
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

    .card.dragging {
      opacity: 0.5;
      border: 2px dashed #007bff;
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

    .fw-bold {
      color: #343a40;
    }

    h2 {
      color: #007bff;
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
      <h2 class="fw-bold">Tokyo Travel Itinerary</h2>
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
        title: "Tokyo Highlights",
        desc: "Tokyo Tower, Shibuya Crossing, Meiji Shrine",
        details: "Start with Tokyo Tower, witness the buzz of Shibuya Crossing, and enjoy peace at Meiji Shrine.",
        budget: 200,
        img: "tokyo-tower.jpg"
      },
      {
        title: "Asakusa & Ueno",
        desc: "Senso-ji Temple, Ueno Park, Ameya-Yokocho",
        details: "Visit historic Senso-ji, stroll through Ueno Park, and shop in the bustling Ameya-Yokocho market.",
        budget: 180,
        img: "Asakusa & Ueno.jpg"
      },
      {
        title: "Modern Tokyo",
        desc: "Odaiba, TeamLab Planets, Rainbow Bridge",
        details: "Enjoy interactive digital art at TeamLab, relax in Odaiba, and see the city skyline from Rainbow Bridge.",
        budget: 220,
        img: "modtokyo.jpg"
      },
      {
        title: "Anime & Pop Culture",
        desc: "Akihabara, Pokémon Center, Ghibli Museum",
        details: "Experience anime heaven in Akihabara, visit the Pokémon Center, and explore the world of Ghibli.",
        budget: 200,
        img: "pokemon.jpg"
      },
      {
        title: "Nature & History",
        desc: "Imperial Palace, Shinjuku Gyoen, Tokyo National Museum",
        details: "Visit the Imperial Palace, enjoy nature in Shinjuku Gyoen, and learn history at the national museum.",
        budget: 190,
        img: "shinjiku.jpg"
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
    // The PHP session_start() is kept as it was part of the original request's PHP block.
  </script>
</body>
</html>