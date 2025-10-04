<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rome Travel Itinerary</title>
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
        <h2 class="fw-bold">Rome Travel Itinerary</h2>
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
              <input type="text" class="form-control" id="dayTitle" placeholder="e.g., Ancient Rome Tour">
            </div>
            <div class="mb-3">
              <label for="dayDesc" class="form-label">Description</label>
              <input type="text" class="form-control" id="dayDesc" placeholder="e.g., Colosseum, Roman Forum">
            </div>
            <div class="mb-3">
              <label for="dayDetails" class="form-label">Details</label>
              <textarea class="form-control" id="dayDetails" rows="4" placeholder="e.g., Explore the Colosseum..."></textarea>
            </div>
            <div class="mb-3">
              <label for="dayBudget" class="form-label">Budget ($)</label>
              <input type="number" class="form-control" id="dayBudget" min="0" placeholder="e.g., 120">
            </div>
            <div class="mb-3">
              <label for="dayImage" class="form-label">Image Name</label>
              <input type="text" class="form-control" id="dayImage" placeholder="e.g., colosseum.jpg">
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
        title: "Ancient Rome Tour",
        desc: "Colosseum, Roman Forum, Palatine Hill",
        details: "Explore the iconic Colosseum, wander through the Roman Forum, and visit Palatine Hill to see ancient ruins.",
        budget: 120,
        img: "colosseum.jpg"
      },
      {
        title: "Vatican City Visit",
        desc: "St. Peter’s Basilica, Sistine Chapel, Vatican Museums",
        details: "Tour the Vatican Museums, marvel at the Sistine Chapel, and visit St. Peter’s Basilica.",
        budget: 130,
        img: "vatican.jpg"
      },
      {
        title: "Historic Rome Exploration",
        desc: "Pantheon, Piazza Navona, Trevi Fountain",
        details: "Visit the ancient Pantheon, stroll through Piazza Navona, and toss a coin into the Trevi Fountain.",
        budget: 110,
        img: "trevi.jpg"
      },
      {
        title: "Trastevere & Local Food",
        desc: "Trastevere, Campo de’ Fiori, Roman Cuisine",
        details: "Wander the charming Trastevere neighborhood, shop at Campo de’ Fiori, and enjoy authentic Roman dishes.",
        budget: 115,
        img: "trastevere.jpg"
      },
      {
        title: "Appian Way & Catacombs",
        desc: "Appian Way, Catacombs of San Callisto, Baths of Caracalla",
        details: "Cycle along the ancient Appian Way, explore the Catacombs, and visit the Baths of Caracalla.",
        budget: 125,
        img: "appian.jpg"
      },
      {
        title: "Day Trip to Tivoli",
        desc: "Villa d’Este, Hadrian’s Villa, Tivoli Gardens",
        details: "Take a day trip to Tivoli to see the stunning Villa d’Este gardens and the ruins of Hadrian’s Villa.",
        budget: 140,
        img: "tivoli.jpg"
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
      const img = document.getElementById("dayImage").value.trim() || "default-rome.jpg";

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
        Chennai: 850,
        Delhi: 830,
        Mumbai: 820,
        Kolkata: 810,
        Hyderabad: 840,
        Bangalore: 860,
        Cochin: 800
      },
      USA: {
        JFK: 1100,
        LAX: 1150,
        SFO: 1120,
        "Chicago O'Hare": 1080,
        Miami: 1050,
        Dallas: 1070,
        Seattle: 1090
      },
      UK: {
        Heathrow: 400,
        Gatwick: 390,
        Manchester: 380,
        Stansted: 370,
        Luton: 360,
        Birmingham: 370,
        Glasgow: 380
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
        Frankfurt: 300,
        Munich: 320,
        Berlin: 310,
        Hamburg: 300,
        Düsseldorf: 290,
        Cologne: 280,
        Stuttgart: 290
      },
      France: {
        "Charles de Gaulle": 250,
        Orly: 240,
        Nice: 260,
        Lyon: 270,
        Marseille: 250,
        Toulouse: 240,
        Bordeaux: 230
      },
      Australia: {
        Sydney: 1000,
        Melbourne: 1020,
        Brisbane: 980,
        Perth: 950,
        Adelaide: 970,
        Canberra: 990,
        "Gold Coast": 980
      },
      UAE: {
        Dubai: 700,
        "Abu Dhabi": 690,
        Sharjah: 680,
        "Al Maktoum": 670,
        "Ras Al Khaimah": 660,
        Fujairah: 650,
        "Al Ain": 640
      },
      Singapore: {
        Changi: 750,
        Seletar: 740,
        "Paya Lebar": 730,
        Tengah: 720,
        Sembawang: 710,
        "Changi East": 750,
        "Air Base": 740
      },
      Canada: {
        Toronto: 1050,
        Vancouver: 1030,
        Montreal: 1020,
        Calgary: 1000,
        Ottawa: 1010,
        Edmonton: 990,
        Winnipeg: 980
      },
      Italy: {
        Rome: 50,
        Milan: 100,
        Venice: 120,
        Naples: 110,
        Florence: 90,
        Bologna: 80,
        Turin: 70
      },
      Spain: {
        Madrid: 320,
        Barcelona: 310,
        Malaga: 300,
        Palma: 290,
        Alicante: 280,
        Valencia: 270,
        Seville: 260
      },
      Brazil: {
        "São Paulo": 1150,
        Rio: 1140,
        Brasília: 1120,
        Recife: 1100,
        "Porto Alegre": 1090,
        Salvador: 1080,
        Fortaleza: 1070
      },
      "South Korea": {
        Incheon: 850,
        Gimpo: 840,
        Jeju: 860,
        Daegu: 830,
        Busan: 840,
        Cheongju: 820,
        Ulsan: 830
      },
      Russia: {
        Sheremetyevo: 500,
        Domodedovo: 490,
        Vnukovo: 480,
        Pulkovo: 470,
        Kazan: 460,
        Sochi: 450,
        Yekaterinburg: 440
      },
      "South Africa": {
        Johannesburg: 1000,
        "Cape Town": 1020,
        Durban: 1010,
        Lanseria: 1000,
        "Port Elizabeth": 990,
        "East London": 980,
        George: 970
      },
      Thailand: {
        Suvarnabhumi: 750,
        "Don Mueang": 740,
        Phuket: 730,
        "Chiang Mai": 720,
        "Hat Yai": 710,
        Krabi: 720,
        "Udon Thani": 710
      },
      Malaysia: {
        "Kuala Lumpur": 760,
        Penang: 750,
        Langkawi: 740,
        "Kota Kinabalu": 730,
        Senai: 720,
        Subang: 710,
        Kuching: 700
      },
      "New Zealand": {
        Auckland: 1050,
        Wellington: 1060,
        Christchurch: 1040,
        Queenstown: 1030,
        Hamilton: 1020,
        Dunedin: 1010,
        Rotorua: 1000
      },
      Indonesia: {
        Soekarno: 800,
        "Ngurah Rai": 780,
        Juanda: 770,
        Hasanuddin: 760,
        Adisutjipto: 750,
        Kualanamu: 740,
        Minangkabau: 730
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
      sessionStorage.setItem("destination", "Rome");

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