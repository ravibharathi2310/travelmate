<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Paris Travel Itinerary</title>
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
        <h2 class="fw-bold">Paris Travel Itinerary</h2>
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
              <input type="text" class="form-control" id="dayTitle" placeholder="e.g., Eiffel Tower Day">
            </div>
            <div class="mb-3">
              <label for="dayDesc" class="form-label">Description</label>
              <input type="text" class="form-control" id="dayDesc" placeholder="e.g., Eiffel Tower, Seine Cruise">
            </div>
            <div class="mb-3">
              <label for="dayDetails" class="form-label">Details</label>
              <textarea class="form-control" id="dayDetails" rows="4" placeholder="e.g., Visit the Eiffel Tower..."></textarea>
            </div>
            <div class="mb-3">
              <label for="dayBudget" class="form-label">Budget ($)</label>
              <input type="number" class="form-control" id="dayBudget" min="0" placeholder="e.g., 120">
            </div>
            <div class="mb-3">
              <label for="dayImage" class="form-label">Image Name</label>
              <input type="text" class="form-control" id="dayImage" placeholder="e.g., eiffeltower.jpg">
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
        title: "Eiffel Tower Day",
        desc: "Eiffel Tower, Champ de Mars, Seine River Cruise",
        details: "Visit the iconic Eiffel Tower, stroll through Champ de Mars, and enjoy a scenic Seine River cruise.",
        budget: 120,
        img: "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1350&q=80"
      },
      {
        title: "Louvre & Tuileries",
        desc: "Louvre Museum, Tuileries Garden, Place de la Concorde",
        details: "Explore the Louvre Museum’s art collections, walk through Tuileries Garden, and visit Place de la Concorde.",
        budget: 130,
        img: "https://sothebys-com.brightspotcdn.com/dims4/default/8903506/2147483647/strip/true/crop/4496x1030+0+747/resize/1440x330!/format/webp/quality/90/?url=http%3A%2F%2Fsothebys-brightspot.s3.amazonaws.com%2Fdotcom%2Fbb%2Fa7%2Fee4d8d0f6b71259f6c099877f7de%2Fthe-louvre.jpg"
      },
      {
        title: "Notre-Dame & Latin Quarter",
        desc: "Notre-Dame Cathedral, Latin Quarter, Shakespeare and Company",
        details: "Tour Notre-Dame, wander the vibrant Latin Quarter, and browse at Shakespeare and Company bookstore.",
        budget: 110,
        img: "https://dynamic-media.tacdn.com/media/photo-o/2e/a7/90/f6/caption.jpg?w=700&h=500&s=1"
      },
      {
        title: "Montmartre Exploration",
        desc: "Sacré-Cœur Basilica, Montmartre, Place du Tertre",
        details: "Visit Sacré-Cœur Basilica, explore the artistic Montmartre district, and see artists at Place du Tertre.",
        budget: 115,
        img: "https://www.travelandleisure.com/thmb/sR2kS_tl_yz4bxFkxDWyaVv6lmw=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/versailles-palace-courtyard-SECRET1216-911d9538288141a686474b1ce08a2e1a.jpg"
      },
      {
        title: "Versailles Day Trip",
        desc: "Palace of Versailles, Gardens of Versailles, Trianon Estate",
        details: "Take a day trip to the opulent Palace of Versailles, tour its gardens, and visit the Trianon Estate.",
        budget: 140,
        img: "https://media.cntraveller.com/photos/6336d0b8d68dee18a8b96f0f/4:3/w_4160,h_3120,c_limit/La%20Samaritaine%20-2JHH8CK.jpeg"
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
      const img = document.getElementById("dayImage").value.trim() || "default-paris.jpg";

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
        Chennai: 800,
        Delhi: 780,
        Mumbai: 790,
        Kolkata: 770,
        Hyderabad: 780,
        Bangalore: 790,
        Cochin: 760
      },
      USA: {
        JFK: 600,
        LAX: 650,
        SFO: 620,
        "Chicago O'Hare": 580,
        Miami: 550,
        Dallas: 570,
        Seattle: 590
      },
      UK: {
        Heathrow: 100,
        Gatwick: 90,
        Manchester: 80,
        Stansted: 70,
        Luton: 60,
        Birmingham: 70,
        Glasgow: 80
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
        Frankfurt: 150,
        Munich: 170,
        Berlin: 160,
        Hamburg: 150,
        Düsseldorf: 140,
        Cologne: 130,
        Stuttgart: 140
      },
      France: {
        "Charles de Gaulle": 50,
        Orly: 40,
        Nice: 100,
        Lyon: 110,
        Marseille: 90,
        Toulouse: 80,
        Bordeaux: 70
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
        Toronto: 550,
        Vancouver: 530,
        Montreal: 520,
        Calgary: 500,
        Ottawa: 510,
        Edmonton: 490,
        Winnipeg: 480
      },
      Italy: {
        Rome: 200,
        Milan: 180,
        Venice: 170,
        Naples: 190,
        Florence: 170,
        Bologna: 160,
        Turin: 150
      },
      Spain: {
        Madrid: 250,
        Barcelona: 240,
        Malaga: 230,
        Palma: 220,
        Alicante: 210,
        Valencia: 200,
        Seville: 190
      },
      Brazil: {
        "São Paulo": 950,
        Rio: 940,
        Brasília: 920,
        Recife: 900,
        "Porto Alegre": 890,
        Salvador: 880,
        Fortaleza: 870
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
        Sheremetyevo: 400,
        Domodedovo: 390,
        Vnukovo: 380,
        Pulkovo: 370,
        Kazan: 360,
        Sochi: 350,
        Yekaterinburg: 340
      },
      "South Africa": {
        Johannesburg: 850,
        "Cape Town": 870,
        Durban: 860,
        Lanseria: 850,
        "Port Elizabeth": 840,
        "East London": 830,
        George: 820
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
      sessionStorage.setItem("destination", "Paris");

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