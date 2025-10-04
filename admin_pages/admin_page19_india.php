<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>North India Travel Itinerary</title>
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

    .fw-bold { color: #343a40; }
    h2 { color: #dd2476; }
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header>
  <br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">North India, India - 6 Days Travel Itinerary</h2>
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
        title: "Delhi Delights",
        desc: "Red Fort, India Gate, Chandni Chowk",
        details: "Explore Delhi’s rich heritage with a visit to the Red Fort, bustling bazaars of Chandni Chowk, and a drive past India Gate.",
        budget: 150,
        img: "delhi.jpg"
      },
      {
        title: "Agra Day Trip",
        desc: "Taj Mahal, Agra Fort, Mehtab Bagh",
        details: "Marvel at the iconic Taj Mahal and discover Mughal architecture at Agra Fort with riverside views from Mehtab Bagh.",
        budget: 160,
        img: "agra.jpg"
      },
      {
        title: "Jaipur – The Pink City",
        desc: "Amber Fort, City Palace, Hawa Mahal",
        details: "Step into Rajasthan’s regal past with palace tours, elephant rides, and pink-hued architecture.",
        budget: 160,
        img: "jaipur.jpg"
      },
      {
        title: "Rishikesh Spiritual Escape",
        desc: "Ganga Aarti, Suspension Bridge, Yoga by the River",
        details: "Head north to Rishikesh for spiritual calm, yoga sessions, and evening Ganga aarti ceremonies.",
        budget: 140,
        img: "rishikesh.jpg"
      },
      {
        title: "Varanasi – Ancient City",
        desc: "Sunrise Boat Ride, Ghats Walk, Sarnath Visit",
        details: "Witness sunrise rituals on the Ganges, explore the ghats and learn Buddhist history in Sarnath.",
        budget: 160,
        img: "varanasi.jpg"
      },
      {
        title: "Amritsar – Golden Temple",
        desc: "Golden Temple, Wagah Border Ceremony, Jallianwala Bagh",
        details: "Visit the serene Golden Temple, watch the India-Pakistan flag ceremony, and reflect at the historic memorial.",
        budget: 180,
        img: "amritsar.jpg"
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

    // Event listeners for remove button and customization buttons are removed.

    renderCards();

    // All date input, country/airport selection, and booking logic are removed.
  </script>
</body>
</html>