<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bali Travel Itinerary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background: #f8f9fa; padding-top: 100px; }
    header {
      position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
      background: linear-gradient(to right, #0077cc, #005fa3);
      color: white; padding: 15px 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .nav-btns button {
      margin-left: 10px;
    }
    .card {
      border: none; border-radius: 16px; overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.15); }
    .remove-btn {
      position: absolute; top: 10px; right: 10px;
      background: red; color: white; border: none;
      border-radius: 50%; width: 30px; height: 30px;
      display: none; z-index: 2;
    }
    .card.dragging { opacity: 0.5; border: 2px dashed #007bff; }
    .card img { height: 200px; object-fit: cover; }
    .place-details { font-size: 0.95rem; color: #555; }
    .book-btn {
      background: #28a745; border: none; padding: 8px 16px;
      color: white; border-radius: 8px; transition: background 0.3s ease;
    }
    .book-btn:hover { background: #218838; }
    h2 { color: #007bff; }
    #addDayModal .modal-content { border-radius: 12px; }
    #addDayModal .form-control { margin-bottom: 10px; }
  </style>
</head>
<body>

  <!-- Header with navigation buttons -->
  <header class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">TravelMate</h1>
    <div class="nav-btns">
      <a href="user.php" class="btn btn-outline-light">Home</a>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
    <div id="customAlert" style="
      display: none;
      position: fixed;
      top: 80px;
      right: 20px;
      background-color: #0077cc;
      color: white;
      padding: 12px 20px;
      border-radius: 6px;
      font-size: 16px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      z-index: 9999;
    "></div>
  </header>

  <!-- Main content -->
  <div class="container py-4">
    <div class="mb-3 d-flex justify-content-between flex-wrap align-items-center">
      <div>
        <h2 class="fw-bold">Bali Travel Itinerary</h2>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-primary" id="customizeBtn">Customize Days</button>
        <button class="btn btn-primary" id="addDayBtn" style="display: none;">Add Day</button>
        <button class="btn btn-success d-none" id="saveBtn">Save</button>
        <button class="btn btn-secondary d-none" id="discardBtn">Discard</button>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <label>Date:</label>
        <input type="date" id="travelDate" class="form-control">
      </div>
      <div class="col-md-3">
        <label>Country:</label>
        <select id="departureCountry" class="form-control">
          <option value="">-- Select --</option>
        </select>
      </div>
      <div class="col-md-3">
        <label>Airport:</label>
        <select id="departurePlace" class="form-control" disabled>
          <option value="">-- Select --</option>
        </select>
      </div>
      <div class="col-md-2">
        <label>People:</label>
        <input type="number" id="numPeople" class="form-control" min="1" value="1">
      </div>
      <div class="col-md-auto d-flex align-items-end mt-md-4">
        <button class="btn btn-primary w-100" id="bookNowBtn">Book Now</button>
      </div>
    </div>

    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4">
      <p class="fs-5 fw-bold">Total Budget: $<span id="totalBudget">0</span></p>
      <p class="fs-6 text-muted">+ Flight Cost: $<span id="flightCost">0</span></p>
      <p class="fs-5 fw-bold text-success">Total Estimated Cost: $<span id="grandTotal">0</span></p>
    </div>

    <!-- Add Day Modal -->
    <div class="modal fade" id="addDayModal" tabindex="-1" aria-labelledby="addDayModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addDayModalLabel">Add New Day</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="dayTitle" class="form-label">Day Title</label>
              <input type="text" class="form-control" id="dayTitle" placeholder="e.g., Ubud Exploration">
            </div>
            <div class="mb-3">
              <label for="dayDesc" class="form-label">Description</label>
              <input type="text" class="form-control" id="dayDesc" placeholder="e.g., Monkey Forest, Ubud Market">
            </div>
            <div class="mb-3">
              <label for="dayDetails" class="form-label">Details</label>
              <textarea class="form-control" id="dayDetails" rows="4" placeholder="e.g., Visit the Monkey Forest..."></textarea>
            </div>
            <div class="mb-3">
              <label for="dayBudget" class="form-label">Budget ($)</label>
              <input type="number" class="form-control" id="dayBudget" min="0" placeholder="e.g., 150">
            </div>
            <div class="mb-3">
              <label for="dayImage" class="form-label">Image Name</label>
              <input type="text" class="form-control" id="dayImage" placeholder="e.g., bali-beach.jpg">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" id="saveDayBtn">Add Day</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const defaultDays = [
      {
        title: "Ubud Exploration",
        desc: "Monkey Forest, Ubud Market, Rice Terraces",
        details: "Start with a visit to the Sacred Monkey Forest, shop local crafts at Ubud Market, and explore the scenic Tegallalang Rice Terraces.",
        budget: 150,
        img: "ASBLPVTUBUDDAY-2.jpg"
      },
      {
        title: "Beach Day at Seminyak",
        desc: "Seminyak Beach, Surfing, Beach Clubs",
        details: "Enjoy sunbathing and surfing at Seminyak Beach, then relax at Potato Head Beach Club in the evening.",
        budget: 170,
        img: "THUMBNAIL-12.jpg"
      },
      {
        title: "Cultural Temples Tour",
        desc: "Tanah Lot, Uluwatu Temple, Kecak Dance",
        details: "Visit iconic sea temples and end the day with a sunset Kecak Fire Dance at Uluwatu.",
        budget: 180,
        img: "87.jpg"
      },
      {
        title: "Nusa Penida Island Adventure",
        desc: "Kelingking Beach, Broken Beach, Angel’s Billabong",
        details: "Take a boat to Nusa Penida and witness stunning cliffs, beaches, and natural pools.",
        budget: 220,
        img: "caption.jpg"
      },
      {
        title: "Relax & Spa Day",
        desc: "Balinese Spa, Yoga, Local Cuisine",
        details: "Unwind with a Balinese massage, join a morning yoga session, and enjoy local delicacies.",
        budget: 140,
        img: "Things-to-do-in-Bali-22.jpg"
      },
      {
        title: "Mount Batur Sunrise Trek",
        desc: "Sunrise Hike, Hot Springs, Coffee Plantation",
        details: "Begin early with a hike up Mount Batur for sunrise, relax in hot springs, and tour a Luwak coffee plantation.",
        budget: 200,
        img: "mount-batur-bali-trekking.jpg"
      }
    ];
    let days = [...defaultDays];
    let customizing = false;

    const container = document.getElementById("daysContainer");
    const totalBudgetSpan = document.getElementById("totalBudget");
    const flightCostSpan = document.getElementById("flightCost");
    const grandTotalSpan = document.getElementById("grandTotal");
    const customizeBtn = document.getElementById("customizeBtn");
    const addDayBtn = document.getElementById("addDayBtn");
    const saveBtn = document.getElementById("saveBtn");
    const discardBtn = document.getElementById("discardBtn");
    const countrySelect = document.getElementById("departureCountry");
    const airportSelect = document.getElementById("departurePlace");
    const numPeopleInput = document.getElementById("numPeople");

    function renderCards() {
      container.innerHTML = "";
      days.forEach((day, i) => {
        const col = document.createElement("div");
        col.className = "col-md-6";
        col.draggable = customizing;
        const card = document.createElement("div");
        card every.4.3s ease, box-shadow 0.3s ease;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.15); }
    .remove-btn {
      position: absolute; top: 10px; right: 10px;
      background: red; color: white; border: none;
      border-radius: 50%; width: 30px; height: 30px;
      display: none; z-index: 2;
    }
    .card.dragging { opacity: 0.5; border: 2px dashed #007bff; }
    .card img { height: 200px; object-fit: cover; }
    .place-details { font-size: 0.95rem; color: #555; }
    .book-btn {
      background: #28a745; border: none; padding: 8px 16px;
      color: white; border-radius: 8px; transition: background 0.3s ease;
    }
    .book-btn:hover { background: #218838; }
    h2 { color: #007bff; }
    #addDayModal .modal-content { border-radius: 12px; }
    #addDayModal .form-control { margin-bottom: 10px; }
  </style>
</head>
<body>

  <!-- Header with navigation buttons -->
  <header class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">TravelMate</h1>
    <div class="nav-btns">
      <a href="home.php" class="btn btn-outline-light">Home</a>
      <a href="login.php" class="btn btn-outline-light">Login</a>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
    <div id="customAlert" style="
      display: none;
      position: fixed;
      top: 80px;
      right: 20px;
      background-color: #0077cc;
      color: white;
      padding: 12px 20px;
      border-radius: 6px;
      font-size: 16px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      z-index: 9999;
    "></div>
  </header>

  <!-- Main content -->
  <div class="container py-4">
    <div class="mb-3 d-flex justify-content-between flex-wrap align-items-center">
      <div>
        <h2 class="fw-bold">Bali Travel Itinerary</h2>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-primary" id="customizeBtn">Customize Days</button>
        <button class="btn btn-primary" id="addDayBtn" style="display: none;">Add Day</button>
        <button class="btn btn-success d-none" id="saveBtn">Save</button>
        <button class="btn btn-secondary d-none" id="discardBtn">Discard</button>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <label>Date:</label>
        <input type="date" id="travelDate" class="form-control">
      </div>
      <div class="col-md-3">
        <label>Country:</label>
        <select id="departureCountry" class="form-control">
          <option value="">-- Select --</option>
        </select>
      </div>
      <div class="col-md-3">
        <label>Airport:</label>
        <select id="departurePlace" class="form-control" disabled>
          <option value="">-- Select --</option>
        </select>
      </div>
      <div class="col-md-2">
        <label>People:</label>
        <input type="number" id="numPeople" class="form-control" min="1" value="1">
      </div>
      <div class="col-md-auto d-flex align-items-end mt-md-4">
        <button class="btn btn-primary w-100" id="bookNowBtn">Book Now</button>
      </div>
    </div>

    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4">
      <p class="fs-5 fw-bold">Total Budget: $<span id="totalBudget">0</span></p>
      <p class="fs-6 text-muted">+ Flight Cost: $<span id="flightCost">0</span></p>
      <p class="fs-5 fw-bold text-success">Total Estimated Cost: $<span id="grandTotal">0</span></p>
    </div>

    <!-- Add Day Modal -->
    <div class="modal fade" id="addDayModal" tabindex="-1" aria-labelledby="addDayModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addDayModalLabel">Add New Day</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="dayTitle" class="form-label">Day Title</label>
              <input type="text" class="form-control" id="dayTitle" placeholder="e.g., Ubud Exploration">
            </div>
            <div class="mb-3">
              <label for="dayDesc" class="form-label">Description</label>
              <input type="text" class="form-control" id="dayDesc" placeholder="e.g., Monkey Forest, Ubud Market">
            </div>
            <div class="mb-3">
              <label for="dayDetails" class="form-label">Details</label>
              <textarea class="form-control" id="dayDetails" rows="4" placeholder="e.g., Visit the Monkey Forest..."></textarea>
            </div>
            <div class="mb-3">
              <label for="dayBudget" class="form-label">Budget ($)</label>
              <input type="number" class="form-control" id="dayBudget" min="0" placeholder="e.g., 150">
            </div>
            <div class="mb-3">
              <label for="dayImage" class="form-label">Image Name</label>
              <input type="text" class="form-control" id="dayImage" placeholder="e.g., bali-beach.jpg">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" id="saveDayBtn">Add Day</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const defaultDays = [
      {
        title: "Ubud Exploration",
        desc: "Monkey Forest, Ubud Market, Rice Terraces",
        details: "Start with a visit to the Sacred Monkey Forest, shop local crafts at Ubud Market, and explore the scenic Tegallalang Rice Terraces.",
        budget: 150,
        img: "ASBLPVTUBUDDAY-2.jpg"
      },
      {
        title: "Beach Day at Seminyak",
        desc: "Seminyak Beach, Surfing, Beach Clubs",
        details: "Enjoy sunbathing and surfing at Seminyak Beach, then relax at Potato Head Beach Club in the evening.",
        budget: 170,
        img: "THUMBNAIL-12.jpg"
      },
      {
        title: "Cultural Temples Tour",
        desc: "Tanah Lot, Uluwatu Temple, Kecak Dance",
        details: "Visit iconic sea temples and end the day with a sunset Kecak Fire Dance at Uluwatu.",
        budget: 180,
        img: "87.jpg"
      },
      {
        title: "Nusa Penida Island Adventure",
        desc: "Kelingking Beach, Broken Beach, Angel’s Billabong",
        details: "Take a boat to Nusa Penida and witness stunning cliffs, beaches, and natural pools.",
        budget: 220,
        img: "caption.jpg"
      },
      {
        title: "Relax & Spa Day",
        desc: "Balinese Spa, Yoga, Local Cuisine",
        details: "Unwind with a Balinese massage, join a morning yoga session, and enjoy local delicacies.",
        budget: 140,
        img: "Things-to-do-in-Bali-22.jpg"
      },
      {
        title: "Mount Batur Sunrise Trek",
        desc: "Sunrise Hike, Hot Springs, Coffee Plantation",
        details: "Begin early with a hike up Mount Batur for sunrise, relax in hot springs, and tour a Luwak coffee plantation.",
        budget: 200,
        img: "mount-batur-bali-trekking.jpg"
      }
    ];
    let days = [...defaultDays];
    let customizing = false;

    const container = document.getElementById("daysContainer");
    const totalBudgetSpan = document.getElementById("totalBudget");
    const flightCostSpan = document.getElementById("flightCost");
    const grandTotalSpan = document.getElementById("grandTotal");
    const customizeBtn = document.getElementById("customizeBtn");
    const addDayBtn = document.getElementById("addDayBtn");
    const saveBtn = document.getElementById("saveBtn");
    const discardBtn = document.getElementById("discardBtn");
    const countrySelect = document.getElementById("departureCountry");
    const airportSelect = document.getElementById("departurePlace");
    const numPeopleInput = document.getElementById("numPeople");

    function renderCards() {
      container.innerHTML = "";
      days.forEach((day, i) => {
        const col = document.createElement("div");
        col.className = "col-md-6";
        col.draggable = customizing;
        const card = document.createElement("div");
        card.className = "card p-3 h-100";
        card.innerHTML = `
          <button class="remove-btn" data-index="${i}">&times;</button>
          <h5 class="fw-bold mb-2">Day ${i+1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;
        if (customizing) card.querySelector(".remove-btn").style.display = "block";
        col.appendChild(card);
        container.appendChild(col);

        if (customizing) {
          col.addEventListener("dragstart", () => {
            card.classList.add("dragging");
            col.setAttribute("data-dragging", i);
          });
          col.addEventListener("dragend", () => {
            card.classList.remove("dragging");
            col.removeAttribute("data-dragging");
          });
          col.addEventListener("dragover", e => {
            e.preventDefault();
            const from = +document.querySelector("[data-dragging]").dataset.dragging;
            const to = i;
            if (from !== to) {
              const moved = days.splice(from, 1)[0];
              days.splice(to, 0, moved);
              renderCards();
            }
          });
        }
      });
      updateTotals();
      addDayBtn.style.display = customizing ? "inline-block" : "none";
    }

    container.addEventListener("click", e => {
      if (e.target.classList.contains("remove-btn")) {
        if (days.length > 1) {
          days.splice(+e.target.dataset.index, 1);
          renderCards();
        } else showCustomAlert("At least one day required.");
      }
    });

    customizeBtn.addEventListener("click", () => {
      customizing = true;
      customizeBtn.classList.add("d-none");
      saveBtn.classList.remove("d-none");
      discardBtn.classList.remove("d-none");
      renderCards();
    });
    saveBtn.addEventListener("click", () => {
      customizing = false;
      customizeBtn.classList.remove("d-none");
      saveBtn.classList.add("d-none");
      discardBtn.classList.add("d-none");
      renderCards();
    });
    discardBtn.addEventListener("click", () => {
      customizing = false;
      days = [...defaultDays];
      customizeBtn.classList.remove("d-none");
      saveBtn.classList.add("d-none");
      discardBtn.classList.add("d-none");
      renderCards();
    });

    // Add Day Modal Logic
    addDayBtn.addEventListener("click", () => {
      const modal = new bootstrap.Modal(document.getElementById("addDayModal"));
      modal.show();
    });

    document.getElementById("saveDayBtn").addEventListener("click", () => {
      const title = document.getElementById("dayTitle").value.trim();
      const desc = document.getElementById("dayDesc").value.trim();
      const details = document.getElementById("dayDetails").value.trim();
      const budget = +document.getElementById("dayBudget").value || 0;
      const img = document.getElementById("dayImage").value.trim() || "default-bali.jpg";

      if (!title || !desc || !details || budget <= 0) {
        showCustomAlert("Please fill all fields with valid values.");
        return;
      }

      days.push({ title, desc, details, budget, img });
      renderCards();
      document.getElementById("dayTitle").value = "";
      document.getElementById("dayDesc").value = "";
      document.getElementById("dayDetails").value = "";
      document.getElementById("dayBudget").value = "";
      document.getElementById("dayImage").value = "";
      bootstrap.Modal.getInstance(document.getElementById("addDayModal")).hide();
    });

    // Set min date to today +5 days
    const travelDateInput = document.getElementById("travelDate");
    const future = new Date();
    future.setDate(future.getDate() + 5);
    travelDateInput.min = future.toISOString().split("T")[0];

    const airportData = {
      "India": ["Chennai", "Delhi", "Mumbai", "Kolkata", "Hyderabad", "Bangalore", "Cochin"],
      "USA": ["JFK", "LAX", "SFO", "Chicago O'Hare", "Miami", "Dallas", "Seattle"],
      "UK": ["Heathrow", "Gatwick", "Manchester", "Stansted", "Luton", "Birmingham", "Glasgow"],
      "Japan": ["Narita", "Kansai", "Haneda", "Chitose", "Fukuoka", "Nagoya", "Sendai"],
      "Germany": ["Frankfurt", "Munich", "Berlin", "Hamburg", "Düsseldorf", "Cologne", "Stuttgart"],
      "France": ["Charles de Gaulle", "Orly", "Nice", "Lyon", "Marseille", "Toulouse", "Bordeaux"],
      "Australia": ["Sydney", "Melbourne", "Brisbane", "Perth", "Adelaide", "Canberra", "Gold Coast"],
      "UAE": ["Dubai", "Abu Dhabi", "Sharjah", "Al Maktoum", "Ras Al Khaimah", "Fujairah", "Al Ain"],
      "Singapore": ["Changi", "Seletar", "Paya Lebar", "Tengah", "Sembawang", "Changi East", "Air Base"],
      "Canada": ["Toronto", "Vancouver", "Montreal", "Calgary", "Ottawa", "Edmonton", "Winnipeg"],
      "Italy": ["Rome", "Milan", "Venice", "Naples", "Florence", "Bologna", "Turin"],
      "Spain": ["Madrid", "Barcelona", "Malaga", "Palma", "Alicante", "Valencia", "Seville"],
      "Brazil": ["São Paulo", "Rio", "Brasília", "Recife", "Porto Alegre", "Salvador", "Fortaleza"],
      "South Korea": ["Incheon", "Gimpo", "Jeju", "Daegu", "Busan", "Cheongju", "Ulsan"],
      "Russia": ["Sheremetyevo", "Domodedovo", "Vnukovo", "Pulkovo", "Kazan", "Sochi", "Yekaterinburg"],
      "South Africa": ["Johannesburg", "Cape Town", "Durban", "Lanseria", "Port Elizabeth", "East London", "George"],
      "Thailand": ["Suvarnabhumi", "Don Mueang", "Phuket", "Chiang Mai", "Hat Yai", "Krabi", "Udon Thani"],
      "Malaysia": ["Kuala Lumpur", "Penang", "Langkawi", "Kota Kinabalu", "Senai", "Subang", "Kuching"],
      "New Zealand": ["Auckland", "Wellington", "Christchurch", "Queenstown", "Hamilton", "Dunedin", "Rotorua"],
      "Indonesia": ["Soekarno", "Ngurah Rai", "Juanda", "Hasanuddin", "Adisutjipto", "Kualanamu", "Minangkabau"]
    };

    Object.keys(airportData).forEach(c => {
      const opt = document.createElement("option");
      opt.value = c;
      opt.textContent = c;
      countrySelect.appendChild(opt);
    });

    countrySelect.addEventListener("change", () => {
      const c = countrySelect.value;
      airportSelect.innerHTML = '<option value="">-- Select --</option>';
      if (c) {
        airportSelect.disabled = false;
        airportData[c].forEach(a => {
          const opt = document.createElement("option");
          opt.value = a;
          opt.textContent = a;
          airportSelect.appendChild(opt);
        });
      } else airportSelect.disabled = true;
    });

    const travelCostMap = {
      India: {
        Chennai: 520,
        Delhi: 540,
        Mumbai: 510,
        Kolkata: 500,
        Hyderabad: 490,
        Bangalore: 500,
        Cochin: 480
      },
      USA: {
        JFK: 1100,
        LAX: 1080,
        SFO: 1060,
        "Chicago O'Hare": 1120,
        Miami: 1140,
        Dallas: 1110,
        Seattle: 1060
      },
      UK: {
        Heathrow: 950,
        Gatwick: 940,
        Manchester: 960,
        Stansted: 930,
        Luton: 920,
        Birmingham: 940,
        Glasgow: 970
      },
      Japan: {
        Narita: 450,
        Kansai: 430,
        Haneda: 440,
        Chitose: 470,
        Fukuoka: 460,
        Nagoya: 445,
        Sendai: 455
      },
      Germany: {
        Frankfurt: 990,
        Munich: 1000,
        Berlin: 980,
        Hamburg: 970,
        Düsseldorf: 980,
        Cologne: 960,
        Stuttgart: 970
      },
      France: {
        "Charles de Gaulle": 980,
        Orly: 960,
        Nice: 970,
        Lyon: 950,
        Marseille: 940,
        Toulouse: 930,
        Bordeaux: 940
      },
      Australia: {
        Sydney: 530,
        Melbourne: 560,
        Brisbane: 520,
        Perth: 490,
        Adelaide: 510,
        Canberra: 550,
        "Gold Coast": 520
      },
      UAE: {
        Dubai: 670,
        "Abu Dhabi": 680,
        Sharjah: 660,
        "Al Maktoum": 670,
        "Ras Al Khaimah": 660,
        Fujairah: 650,
        "Al Ain": 645
      },
      Singapore: {
        Changi: 300,
        Seletar: 290,
        "Paya Lebar": 280,
        Tengah: 270,
        Sembawang: 265,
        "Changi East": 300,
        "Air Base": 290
      },
      Canada: {
        Toronto: 1120,
        Vancouver: 1050,
        Montreal: 1110,
        Calgary: 1070,
        Ottawa: 1090,
        Edmonton: 1060,
        Winnipeg: 1050
      },
      Italy: {
        Rome: 970,
        Milan: 960,
        Venice: 950,
        Naples: 940,
        Florence: 930,
        Bologna: 920,
        Turin: 910
      },
      Spain: {
        Madrid: 940,
        Barcelona: 930,
        Malaga: 920,
        Palma: 910,
        Alicante: 900,
        Valencia: 890,
        Seville: 880
      },
      Brazil: {
        "São Paulo": 1180,
        Rio: 1170,
        Brasília: 1160,
        Recife: 1140,
        "Porto Alegre": 1130,
        Salvador: 1120,
        Fortaleza: 1110
      },
      "South Korea": {
        Incheon: 460,
        Gimpo: 450,
        Jeju: 470,
        Daegu: 455,
        Busan: 460,
        Cheongju: 445,
        Ulsan: 450
      },
      Russia: {
        Sheremetyevo: 910,
        Domodedovo: 900,
        Vnukovo: 890,
        Pulkovo: 880,
        Kazan: 870,
        Sochi: 860,
        Yekaterinburg: 850
      },
      "South Africa": {
        Johannesburg: 1020,
        "Cape Town": 1040,
        Durban: 1030,
        Lanseria: 1020,
        "Port Elizabeth": 1010,
        "East London": 1000,
        George: 990
      },
      Thailand: {
        Suvarnabhumi: 310,
        "Don Mueang": 320,
        Phuket: 300,
        "Chiang Mai": 290,
        "Hat Yai": 280,
        Krabi: 290,
        "Udon Thani": 275
      },
      Malaysia: {
        "Kuala Lumpur": 260,
        Penang: 240,
        Langkawi: 230,
        "Kota Kinabalu": 250,
        Senai: 220,
        Subang: 210,
        Kuching: 200
      },
      "New Zealand": {
        Auckland: 550,
        Wellington: 570,
        Christchurch: 560,
        Queenstown: 550,
        Hamilton: 540,
        Dunedin: 530,
        Rotorua: 520
      },
      Indonesia: {
        Soekarno: 150,
        "Ngurah Rai": 50,
        Juanda: 120,
        Hasanuddin: 110,
        Adisutjipto: 100,
        Kualanamu: 90,
        Minangkabau: 80
      }
    };

    function updateTotals() {
      const country = countrySelect.value;
      const airport = airportSelect.value;
      const people = +numPeopleInput.value || 1;
      const itineraryBudget = days.reduce((sum, d) => sum + d.budget, 0) * people;
      const flightCost = (travelCostMap[country]?.[airport] || 0) * people;
      const total = itineraryBudget + flightCost;
      totalBudgetSpan.textContent = itineraryBudget;
      flightCostSpan.textContent = flightCost;
      grandTotalSpan.textContent = total;
    }

    countrySelect.addEventListener("change", updateTotals);
    airportSelect.addEventListener("change", updateTotals);
    numPeopleInput.addEventListener("input", updateTotals);

    document.getElementById("bookNowBtn").addEventListener("click", () => {
      const date = travelDateInput.value;
      const country = countrySelect.value;
      const airport = airportSelect.value;
      const people = +numPeopleInput.value;
      if (!date) return showCustomAlert("Please select a travel date.");
      if (!country) return showCustomAlert("Please select a country.");
      if (!airport) return showCustomAlert("Please select an airport.");
      if (people < 1) return showCustomAlert("Please enter number of people.");

      const itineraryBudget = days.reduce((sum, d) => sum + d.budget, 0) * people;
      const flightCost = (travelCostMap[country][airport] || 0) * people;
      const total = itineraryBudget + flightCost;

      sessionStorage.setItem("itinerary", JSON.stringify(days));
      sessionStorage.setItem("travelDate", date);
      sessionStorage.setItem("departureCountry", country);
      sessionStorage.setItem("departurePlace", airport);
      sessionStorage.setItem("numPeople", people);
      sessionStorage.setItem("flightCost", flightCost);
      sessionStorage.setItem("itineraryBudget", itineraryBudget);
      sessionStorage.setItem("grandTotal", total);
      sessionStorage.setItem("destination", "Bali");

      window.location.href = "place.php";
    });

    function showCustomAlert(message) {
      const alertBox = document.getElementById("customAlert");
      alertBox.textContent = message;
      alertBox.style.display = "block";
      setTimeout(() => {
        alertBox.style.display = "none";
      }, 4000);
    }

    renderCards();
  </script>
</body>
</html>