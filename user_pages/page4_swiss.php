<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Swiss Alps Travel Itinerary</title>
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
        <h2 class="fw-bold">Swiss Alps Travel Itinerary</h2>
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
              <input type="text" class="form-control" id="dayTitle" placeholder="e.g., Zermatt Adventure">
            </div>
            <div class="mb-3">
              <label for="dayDesc" class="form-label">Description</label>
              <input type="text" class="form-control" id="dayDesc" placeholder="e.g., Matterhorn, Skiing, Gornergrat">
            </div>
            <div class="mb-3">
              <label for="dayDetails" class="form-label">Details</label>
              <textarea class="form-control" id="dayDetails" rows="4" placeholder="e.g., Ski the slopes of Zermatt..."></textarea>
            </div>
            <div class="mb-3">
              <label for="dayBudget" class="form-label">Budget ($)</label>
              <input type="number" class="form-control" id="dayBudget" min="0" placeholder="e.g., 250">
            </div>
            <div class="mb-3">
              <label for="dayImage" class="form-label">Image Name</label>
              <input type="text" class="form-control" id="dayImage" placeholder="e.g., matterhorn.jpg">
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
        title: "Zermatt Adventure",
        desc: "Matterhorn, Skiing, Gornergrat Railway",
        details: "Ski the slopes of Zermatt, visit the iconic Matterhorn, and ride the Gornergrat Railway for stunning views.",
        budget: 250,
        img: "matterhorn.jpg"
      },
      {
        title: "Interlaken Exploration",
        desc: "Jungfraujoch, Lake Thun, Paragliding",
        details: "Travel to Jungfraujoch, the 'Top of Europe,' cruise Lake Thun, and try paragliding in Interlaken.",
        budget: 270,
        img: "jungfraujoch.jpg"
      },
      {
        title: "Lucerne & Mount Pilatus",
        desc: "Chapel Bridge, Mount Pilatus, Lake Lucerne",
        details: "Walk the historic Chapel Bridge, ascend Mount Pilatus, and enjoy a boat ride on Lake Lucerne.",
        budget: 230,
        img: "lucerne.jpg"
      },
      {
        title: "Bern & Zermatt Village",
        desc: "Bern Old Town, Bear Park, Zermatt Village",
        details: "Explore the medieval Old Town of Bern, visit the Bear Park, and wander the car-free Zermatt Village.",
        budget: 200,
        img: "bern.jpg"
      },
      {
        title: "Chamonix & Mont Blanc",
        desc: "Mont Blanc, Aiguille du Midi, Chamonix",
        details: "Take a cable car to Aiguille du Midi, marvel at Mont Blanc, and explore the alpine town of Chamonix.",
        budget: 260,
        img: "mont-blanc.jpg"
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
      const img = document.getElementById("dayImage").value.trim() || "default-swiss.jpg";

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
        Chennai: 900,
        Delhi: 880,
        Mumbai: 860,
        Kolkata: 850,
        Hyderabad: 870,
        Bangalore: 890,
        Cochin: 840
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
        Heathrow: 600,
        Gatwick: 590,
        Manchester: 580,
        Stansted: 570,
        Luton: 560,
        Birmingham: 570,
        Glasgow: 580
      },
      Japan: {
        Narita: 1000,
        Kansai: 980,
        Haneda: 990,
        Chitose: 1010,
        Fukuoka: 970,
        Nagoya: 960,
        Sendai: 980
      },
      Germany: {
        Frankfurt: 400,
        Munich: 420,
        Berlin: 410,
        Hamburg: 400,
        Düsseldorf: 390,
        Cologne: 380,
        Stuttgart: 390
      },
      France: {
        "Charles de Gaulle": 350,
        Orly: 340,
        Nice: 360,
        Lyon: 370,
        Marseille: 350,
        Toulouse: 340,
        Bordeaux: 330
      },
      Australia: {
        Sydney: 1100,
        Melbourne: 1120,
        Brisbane: 1080,
        Perth: 1050,
        Adelaide: 1070,
        Canberra: 1090,
        "Gold Coast": 1080
      },
      UAE: {
        Dubai: 800,
        "Abu Dhabi": 790,
        Sharjah: 780,
        "Al Maktoum": 770,
        "Ras Al Khaimah": 760,
        Fujairah: 750,
        "Al Ain": 740
      },
      Singapore: {
        Changi: 850,
        Seletar: 840,
        "Paya Lebar": 830,
        Tengah: 820,
        Sembawang: 810,
        "Changi East": 850,
        "Air Base": 840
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
        Rome: 400,
        Milan: 380,
        Venice: 370,
        Naples: 360,
        Florence: 350,
        Bologna: 340,
        Turin: 330
      },
      Spain: {
        Madrid: 420,
        Barcelona: 410,
        Malaga: 400,
        Palma: 390,
        Alicante: 380,
        Valencia: 370,
        Seville: 360
      },
      Brazil: {
        "São Paulo": 1250,
        Rio: 1240,
        Brasília: 1220,
        Recife: 1200,
        "Porto Alegre": 1190,
        Salvador: 1180,
        Fortaleza: 1170
      },
      "South Korea": {
        Incheon: 950,
        Gimpo: 940,
        Jeju: 960,
        Daegu: 930,
        Busan: 940,
        Cheongju: 920,
        Ulsan: 930
      },
      Russia: {
        Sheremetyevo: 600,
        Domodedovo: 590,
        Vnukovo: 580,
        Pulkovo: 570,
        Kazan: 560,
        Sochi: 550,
        Yekaterinburg: 540
      },
      "South Africa": {
        Johannesburg: 1100,
        "Cape Town": 1120,
        Durban: 1110,
        Lanseria: 1100,
        "Port Elizabeth": 1090,
        "East London": 1080,
        George: 1070
      },
      Thailand: {
        Suvarnabhumi: 850,
        "Don Mueang": 840,
        Phuket: 830,
        "Chiang Mai": 820,
        "Hat Yai": 810,
        Krabi: 820,
        "Udon Thani": 810
      },
      Malaysia: {
        "Kuala Lumpur": 860,
        Penang: 850,
        Langkawi: 840,
        "Kota Kinabalu": 830,
        Senai: 820,
        Subang: 810,
        Kuching: 800
      },
      "New Zealand": {
        Auckland: 1150,
        Wellington: 1160,
        Christchurch: 1140,
        Queenstown: 1130,
        Hamilton: 1120,
        Dunedin: 1110,
        Rotorua: 1100
      },
      Indonesia: {
        Soekarno: 900,
        "Ngurah Rai": 880,
        Juanda: 870,
        Hasanuddin: 860,
        Adisutjipto: 850,
        Kualanamu: 840,
        Minangkabau: 830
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
      sessionStorage.setItem("destination", "Swiss Alps");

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