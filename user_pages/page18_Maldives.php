<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Maldives Travel Itinerary</title>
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
        <h2 class="fw-bold">Maldives Travel Itinerary</h2>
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
      {
        title: "Resort Arrival & Beach Relaxation",
        desc: "Check-in, Sunset Walk, Private Beach",
        details: "Arrive at your island resort and unwind on the white sandy beach with stunning sunset views.",
        budget: 200,
        img: "maldives-beach.jpg"
      },
      {
        title: "Snorkeling Adventure",
        desc: "Coral Reefs, Marine Life, Underwater Photos",
        details: "Explore the vibrant marine ecosystem with guided snorkeling tours in crystal-clear waters.",
        budget: 200,
        img: "snorkeling.jpg"
      },
      {
        title: "Island Hopping",
        desc: "Local Islands, Speedboat Transfers, Cultural Visits",
        details: "Hop between inhabited islands to experience authentic Maldivian culture and village life.",
        budget: 190,
        img: "island-hopping.jpg"
      },
      {
        title: "Water Sports & Relaxation",
        desc: "Jet Ski, Kayak, Paddleboard",
        details: "Enjoy thrilling water activities or just relax at the resort spa with ocean views.",
        budget: 200,
        img: "watersports.jpg"
      },
      {
        title: "Dolphin Cruise & Farewell Dinner",
        desc: "Sunset Cruise, Dolphin Watching, Beach BBQ",
        details: "End your trip with a magical dolphin cruise and a romantic dinner on the beach.",
        budget: 210,
        img: "dolphin-cruise.jpg"
      }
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
      India: { Chennai: 300, Delhi: 400, Mumbai: 350, Kolkata: 450, Hyderabad: 380, Bangalore: 330, Cochin: 280 },
      USA: { JFK: 1450, LAX: 1500, SFO: 1520, "Chicago O'Hare": 1480, Miami: 1460, Dallas: 1440, Seattle: 1490 },
      UK: { Heathrow: 900, Gatwick: 890, Manchester: 910, Stansted: 880, Luton: 870, Birmingham: 895, Glasgow: 920 },
      Japan: { Narita: 1300, Kansai: 1320, Haneda: 1290, Chitose: 1340, Fukuoka: 1325, Nagoya: 1310, Sendai: 1320 },
      Germany: { Frankfurt: 1000, Munich: 1020, Berlin: 1010, Hamburg: 1000, Düsseldorf: 990, Cologne: 980, Stuttgart: 995 },
      France: { "Charles de Gaulle": 1020, Orly: 1010, Nice: 1000, Lyon: 990, Marseille: 985, Toulouse: 980, Bordeaux: 970 },
      Australia: { Sydney: 1570, Melbourne: 1590, Brisbane: 1580, Perth: 1560, Adelaide: 1575, Canberra: 1585, "Gold Coast": 1590 },
      UAE: { Dubai: 650, "Abu Dhabi": 640, Sharjah: 630, "Al Maktoum": 635, "Ras Al Khaimah": 620, Fujairah: 625, "Al Ain": 615 },
      Singapore: { Changi: 700, Seletar: 690, "Paya Lebar": 680, Tengah: 670, Sembawang: 660, "Changi East": 700, "Air Base": 690 },
      Canada: { Toronto: 1500, Vancouver: 1520, Montreal: 1490, Calgary: 1510, Ottawa: 1480, Edmonton: 1505, Winnipeg: 1495 },
      Italy: { Rome: 1200, Milan: 1190, Venice: 1180, Naples: 1170, Florence: 1160, Bologna: 1150, Turin: 1140 },
      Spain: { Madrid: 1250, Barcelona: 1240, Malaga: 1230, Palma: 1220, Alicante: 1210, Valencia: 1200, Seville: 1190 },
      Brazil: { "São Paulo": 1550, Rio: 1540, Brasília: 1520, Recife: 1510, "Porto Alegre": 1500, Salvador: 1490, Fortaleza: 1480 },
      "South Korea": { Incheon: 1300, Gimpo: 1290, Jeju: 1310, Daegu: 1295, Busan: 1300, Cheongju: 1285, Ulsan: 1290 },
      Russia: { Sheremetyevo: 1120, Domodedovo: 1110, Vnukovo: 1100, Pulkovo: 1090, Kazan: 1080, Sochi: 1070, Yekaterinburg: 1060 },
      "South Africa": { Johannesburg: 1400, "Cape Town": 1420, Durban: 1410, Lanseria: 1405, "Port Elizabeth": 1390, "East London": 1380, George: 1370 },
      Thailand: { Suvarnabhumi: 1100, "Don Mueang": 1090, Phuket: 1080, "Chiang Mai": 1070, "Hat Yai": 1065, Krabi: 1075, "Udon Thani": 1060 },
      Malaysia: { "Kuala Lumpur": 1050, Penang: 1030, Langkawi: 1020, "Kota Kinabalu": 1040, Senai: 1015, Subang: 1005, Kuching: 995 },
      "New Zealand": { Auckland: 1600, Wellington: 1610, Christchurch: 1590, Queenstown: 1580, Hamilton: 1570, Dunedin: 1560, Rotorua: 1550 },
      Indonesia: { Soekarno: 1200, "Ngurah Rai": 1190, Juanda: 1180, Hasanuddin: 1170, Adisutjipto: 1160, Kualanamu: 1150, Minangkabau: 1140 }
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
      sessionStorage.setItem("destination", "Maldives");

      window.location.href = "place.php";
    });

    renderCards();
  </script>
</body>
</html>