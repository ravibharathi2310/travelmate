<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Marrakech Travel Itinerary</title>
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
  </header>

  <!-- Main content -->
  <div class="container py-4">
    <div class="mb-3 d-flex justify-content-between flex-wrap align-items-center">
      <div>
        <h2 class="fw-bold">Marrakech Travel Itinerary</h2>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-primary" id="customizeBtn">Customize Days</button>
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
  </div>

  <!-- JavaScript logic -->
  <script>
    const defaultDays = [
      { title: "Jemaa el-Fnaa & Souks", desc: "Jemaa el-Fnaa Square, Marrakech Souks", details: "Experience the vibrant Jemaa el-Fnaa Square and shop in the bustling Marrakech Souks.", budget: 140, img: "jemaa_el_fnaa.jpg" },
      { title: "Medina & Palaces", desc: "Bahia Palace, El Badi Palace", details: "Tour the ornate Bahia Palace and explore the historic ruins of El Badi Palace in the Medina.", budget: 130, img: "bahia_palace.jpg" },
      { title: "Majorelle Garden & Museums", desc: "Majorelle Garden, Berber Museum", details: "Visit the stunning Majorelle Garden and learn about local culture at the Berber Museum.", budget: 150, img: "majorelle_garden.jpg" },
      { title: "Atlas Mountains Day Trip", desc: "Ourika Valley, Berber Villages", details: "Take a day trip to the Atlas Mountains, visiting Ourika Valley and traditional Berber villages.", budget: 170, img: "atlas_mountains.jpg" },
      { title: "Saadian Tombs & Menara Gardens", desc: "Saadian Tombs, Menara Gardens", details: "Discover the historic Saadian Tombs and relax in the serene Menara Gardens.", budget: 130, img: "saadian_tombs.jpg" },
      { title: "Hammam & Cooking Class", desc: "Traditional Hammam, Moroccan Cooking Class", details: "Enjoy a relaxing traditional hammam experience and learn to cook Moroccan dishes.", budget: 160, img: "moroccan_hammam.jpg" }
    ];
    let days = [...defaultDays];
    let customizing = false;

    const container = document.getElementById("daysContainer");
    const totalBudgetSpan = document.getElementById("totalBudget");
    const flightCostSpan = document.getElementById("flightCost");
    const grandTotalSpan = document.getElementById("grandTotal");
    const customizeBtn = document.getElementById("customizeBtn");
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
          <button class="remove-btn" data-index="${i}">×</button>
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
    }

    container.addEventListener("click", e => {
      if (e.target.classList.contains("remove-btn")) {
        if (days.length > 1) {
          days.splice(+e.target.dataset.index, 1);
          renderCards();
        } else alert("At least one day required.");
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

    // Set min date to today +5 days
    const travelDateInput = document.getElementById("travelDate");
    const future = new Date(); future.setDate(future.getDate() + 5);
    travelDateInput.min = future.toISOString().split('T')[0];

    const airportData = {
      "India": ["Chennai", "Delhi", "Mumbai", "Kolkata", "Hyderabad", "Bangalore", "Cochin"],
      "USA": ["JFK", "LAX", "SFO", "Chicago O'Hare", "Miami", "Dallas", "Seattle"],
      "UK": ["Heathrow", "Gatwick", "Manchester", "Stansted", "Luton", "Birmingham", "Glasgow"],
      "Japan": ["Narita", "Kansai", "Haneda", "Chitose", "Fukuoka", "Nagoya", "Sendai"],
      "Morocco": ["Marrakech", "Casablanca", "Rabat"]
    };

    Object.keys(airportData).forEach(c => {
      const opt = document.createElement("option");
      opt.value = c; opt.textContent = c;
      countrySelect.appendChild(opt);
    });

    countrySelect.addEventListener("change", () => {
      const c = countrySelect.value;
      airportSelect.innerHTML = '<option value="">-- Select --</option>';
      if (c) {
        airportSelect.disabled = false;
        airportData[c].forEach(a => {
          const opt = document.createElement("option");
          opt.value = a; opt.textContent = a;
          airportSelect.appendChild(opt);
        });
      } else airportSelect.disabled = true;
    });

    const travelCostMap = {
      India: { Chennai: 800, Delhi: 750, Mumbai: 770, Kolkata: 790, Hyderabad: 780, Bangalore: 760, Cochin: 740 },
      USA: { JFK: 1200, LAX: 1250, SFO: 1220, "Chicago O'Hare": 1180, Miami: 1190, Dallas: 1200, Seattle: 1210 },
      UK: { Heathrow: 700, Gatwick: 680, Manchester: 670, Stansted: 660, Luton: 650, Birmingham: 690, Glasgow: 680 },
      Japan: { Narita: 1100, Kansai: 1110, Haneda: 1090, Chitose: 1120, Fukuoka: 1115, Nagoya: 1105, Sendai: 1110 },
      Morocco: { Marrakech: 50, Casablanca: 80, Rabat: 90 }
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
      if (!date) return alert("Select travel date.");
      if (!country) return alert("Select country.");
      if (!airport) return alert("Select airport.");
      if (people < 1) return alert("Enter number of people.");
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
      sessionStorage.setItem("destination", "Marrakech");

      window.location.href = "place.php";
    });

    renderCards();
  </script>
</body>
</html>