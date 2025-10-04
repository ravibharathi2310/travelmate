<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cape Town Travel Itinerary</title>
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
        <h2 class="fw-bold">Cape Town Travel Itinerary</h2>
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
              <input type="text" class="form-control" id="dayTitle" placeholder="e.g., Table Mountain Adventure">
            </div>
            <div class="mb-3">
              <label for="dayDesc" class="form-label">Description</label>
              <input type="text" class="form-control" id="dayDesc" placeholder="e.g., Table Mountain, Lion’s Head">
            </div>
            <div class="mb-3">
              <label for="dayDetails" class="form-label">Details</label>
              <textarea class="form-control" id="dayDetails" rows="4" placeholder="e.g., Hike or take the cable car to Table Mountain..."></textarea>
            </div>
            <div class="mb-3">
              <label for="dayBudget" class="form-label">Budget ($)</label>
              <input type="number" class="form-control" id="dayBudget" min="0" placeholder="e.g., 100">
            </div>
            <div class="mb-3">
              <label for="dayImage" class="form-label">Image Name</label>
              <input type="text" class="form-control" id="dayImage" placeholder="e.g., tablemountain.jpg">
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
        title: "Table Mountain Adventure",
        desc: "Table Mountain, Lion’s Head, Signal Hill",
        details: "Hike or take the cable car to Table Mountain, enjoy views from Lion’s Head, and watch sunset at Signal Hill.",
        budget: 100,
        img: "tablemountain.jpg"
      },
      {
        title: "Cape Peninsula Tour",
        desc: "Cape of Good Hope, Boulders Beach, Chapman’s Peak",
        details: "Drive to Cape of Good Hope, visit the penguins at Boulders Beach, and scenic Chapman’s Peak Drive.",
        budget: 120,
        img: "capeofgoodhope.jpg"
      },
      {
        title: "Robben Island & V&A Waterfront",
        desc: "Robben Island, V&A Waterfront, Two Oceans Aquarium",
        details: "Tour Robben Island’s historic prison, shop and dine at V&A Waterfront, and visit Two Oceans Aquarium.",
        budget: 110,
        img: "robbenisland.jpg"
      },
      {
        title: "Wine Tasting in Stellenbosch",
        desc: "Stellenbosch Wineries, Franschhoek, Wine Tram",
        details: "Explore Stellenbosch’s wine estates, taste wines in Franschhoek, and ride the Franschhoek Wine Tram.",
        budget: 130,
        img: "stellenbosch.jpg"
      },
      {
        title: "Kirstenbosch & City Exploration",
        desc: "Kirstenbosch Gardens, Bo-Kaap, Castle of Good Hope",
        details: "Stroll through Kirstenbosch Botanical Gardens, visit colorful Bo-Kaap, and tour the Castle of Good Hope.",
        budget: 105,
        img: "kirstenbosch.jpg"
      },
      {
        title: "Township Cultural Tour",
        desc: "Langa Township, District Six Museum, Local Markets",
        details: "Experience Langa Township’s culture, learn history at District Six Museum, and shop at local markets.",
        budget: 115,
        img: "langa.jpg"
      },
      {
        title: "Hout Bay & Seal Island",
        desc: "Hout Bay, Seal Island, Duiker Island Boat Trip",
        details: "Visit Hout Bay’s harbor, take a boat trip to Seal Island, and explore the scenic Duiker Island area.",
        budget: 125,
        img: "houtbay.jpg"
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
      const img = document.getElementById("dayImage").value.trim() || "default-capetown.jpg";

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
        Chennai: 600,
        Delhi: 580,
        Mumbai: 590,
        Kolkata: 570,
        Hyderabad: 580,
        Bangalore: 590,
        Cochin: 560
      },
      USA: {
        JFK: 1200,
        LAX: 1250,
        SFO: 1220,
        "Chicago O'Hare": 1180,
        Miami: 1150,
        Dallas: 1170,
        Seattle: 1190
      },
      UK: {
        Heathrow: 800,
        Gatwick: 790,
        Manchester: 780,
        Stansted: 770,
        Luton: 760,
        Birmingham: 770,
        Glasgow: 780
      },
      Japan: {
        Narita: 900,
        Kansai: 880,
        Haneda: 890,
        Chitose: 910,
        Fukuoka: 870,
        Nagoya: 860,
        Sendai: 880
      },
      Germany: {
        Frankfurt: 850,
        Munich: 870,
        Berlin: 860,
        Hamburg: 850,
        Düsseldorf: 840,
        Cologne: 830,
        Stuttgart: 840
      },
      France: {
        "Charles de Gaulle": 820,
        Orly: 810,
        Nice: 830,
        Lyon: 820,
        Marseille: 810,
        Toulouse: 800,
        Bordeaux: 790
      },
      Australia: {
        Sydney: 900,
        Melbourne: 920,
        Brisbane: 880,
        Perth: 850,
        Adelaide: 870,
        Canberra: 890,
        "Gold Coast": 880
      },
      UAE: {
        Dubai: 500,
        "Abu Dhabi": 490,
        Sharjah: 480,
        "Al Maktoum": 470,
        "Ras Al Khaimah": 460,
        Fujairah: 450,
        "Al Ain": 440
      },
      Singapore: {
        Changi: 600,
        Seletar: 590,
        "Paya Lebar": 580,
        Tengah: 570,
        Sembawang: 560,
        "Changi East": 600,
        "Air Base": 590
      },
      Canada: {
        Toronto: 1150,
        Vancouver: 1130,
        Montreal: 1120,
        Calgary: 1100,
        Ottawa: 1110,
        Edmonton: 1090,
        Winnipeg: 1080
      },
      Italy: {
        Rome: 850,
        Milan: 830,
        Venice: 820,
        Naples: 840,
        Florence: 820,
        Bologna: 810,
        Turin: 800
      },
      Spain: {
        Madrid: 870,
        Barcelona: 860,
        Malaga: 850,
        Palma: 840,
        Alicante: 830,
        Valencia: 820,
        Seville: 810
      },
      Brazil: {
        "São Paulo": 1000,
        Rio: 990,
        Brasília: 970,
        Recife: 950,
        "Porto Alegre": 940,
        Salvador: 930,
        Fortaleza: 920
      },
      "South Korea": {
        Incheon: 700,
        Gimpo: 690,
        Jeju: 710,
        Daegu: 680,
        Busan: 690,
        Cheongju: 670,
        Ulsan: 680
      },
      Russia: {
        Sheremetyevo: 750,
        Domodedovo: 740,
        Vnukovo: 730,
        Pulkovo: 720,
        Kazan: 710,
        Sochi: 700,
        Yekaterinburg: 690
      },
      "South Africa": {
        Johannesburg: 100,
        "Cape Town": 50,
        Durban: 120,
        Lanseria: 110,
        "Port Elizabeth": 130,
        "East London": 140,
        George: 150
      },
      Thailand: {
        Suvarnabhumi: 600,
        "Don Mueang": 590,
        Phuket: 580,
        "Chiang Mai": 570,
        "Hat Yai": 560,
        Krabi: 570,
        "Udon Thani": 560
      },
      Malaysia: {
        "Kuala Lumpur": 550,
        Penang: 540,
        Langkawi: 530,
        "Kota Kinabalu": 560,
        Senai: 540,
        Subang: 530,
        Kuching: 520
      },
      "New Zealand": {
        Auckland: 950,
        Wellington: 960,
        Christchurch: 940,
        Queenstown: 930,
        Hamilton: 920,
        Dunedin: 910,
        Rotorua: 900
      },
      Indonesia: {
        Soekarno: 600,
        "Ngurah Rai": 580,
        Juanda: 570,
        Hasanuddin: 560,
        Adisutjipto: 550,
        Kualanamu: 540,
        Minangkabau: 530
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
      sessionStorage.setItem("destination", "Cape Town");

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