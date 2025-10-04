<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rio de Janeiro Travel Itinerary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
    }
    /* header {
      background: linear-gradient(to right, #0077cc, #005fa3);
      color: white;
      padding: 20px;
      
    } */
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
    header h1 { font-size: 28px; font-weight: bold; }
    body { background: #f8f9fa; }
    /* .card img {
      height: 200px;
      object-fit: cover;
    }
    .remove-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      background: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: none;
      z-index: 2;
    } */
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
    .remove-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      background: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: none;
      z-index: 2;
    }
    .card.dragging { opacity: 0.5; border: 2px dashed #007bff; }
    .book-btn {
      background: #28a745;
      border: none;
      padding: 8px 16px;
      color: white;
      border-radius: 8px;
      transition: background 0.3s ease;
    }
    .book-btn:hover { background: #218838; }
    .fw-bold { color: #343a40; }
    h2 { color: #6a11cb; }
  </style>
</head>
<body>
  <header><h1>TravelMate</h1></header>
  <div class="container py-4">
    <h2 class="fw-bold mb-4">Rio de Janeiro Travel Itinerary</h2>
    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4 d-flex flex-column align-items-end">
      <p class="fs-5 fw-bold align-self-start">Total Budget: $<span id="totalBudget">0</span></p>
      <div class="mb-3">
        <button class="btn btn-primary me-2" id="customizeBtn">Customize Days</button>
        <button class="btn btn-success d-none" id="saveBtn">Save</button>
        <button class="btn btn-secondary d-none" id="discardBtn">Discard</button>
      </div>
      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
        <label for="travelDate" class="fw-bold mb-0">Date of Travel:</label>
        <input type="date" id="travelDate" class="form-control" style="max-width: 200px;" />
      </div>
      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
  <label for="departureCountry" class="fw-bold mb-0">Country:</label>
  <select id="departureCountry" class="form-control" style="max-width: 200px;">
    <option value="">-- Select Country --</option>
    <!-- Populated by JS -->
  </select>
</div>

<!-- Airport Selection -->
<div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
  <label for="departurePlace" class="fw-bold mb-0">Airport:</label>
  <select id="departurePlace" class="form-control" style="max-width: 200px;" disabled>
    <option value="">-- Select Airport --</option>
  </select>
</div>
      <button class="btn btn-primary px-4 py-2 fw-bold text-white" id="bookNowBtn">Book Now</button>
    </div>
  </div>

  <script>
    const defaultDays = [
      { title: "Iconic Landmarks", desc: "Christ the Redeemer, Sugarloaf Mountain", details: "Start your adventure with Rio’s most famous sights.", budget: 180, img: "rio1.jpg" },
      { title: "Beaches & Sunset", desc: "Copacabana, Ipanema, Arpoador", details: "Relax and enjoy Rio’s famous beaches and sunsets.", budget: 160, img: "rio2.jpg" },
      { title: "Downtown Rio", desc: "Lapa Arches, Selarón Steps", details: "Discover historic architecture and artistic gems downtown.", budget: 140, img: "rio3.jpg" },
      { title: "Nature & Hiking", desc: "Tijuca Forest, Vista Chinesa", details: "Hike the largest urban forest and enjoy panoramic views.", budget: 140, img: "rio4.jpg" },
      { title: "Museum & Culture", desc: "Museum of Tomorrow, MAR", details: "Experience Rio’s modern culture and exhibitions.", budget: 150, img: "rio5.jpg" },
      { title: "Favela Tour & Samba", desc: "Santa Marta, Samba Night", details: "Feel the rhythm of Rio in local neighborhoods.", budget: 190, img: "rio6.jpg" },
      { title: "Botanical Garden & Lagoon", desc: "Jardim Botânico, Lagoa", details: "A peaceful end with nature and water views.", budget: 190, img: "rio7.jpg" }
    ];

    let days = [...defaultDays];
    let customizing = false;

    const container = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");
    const customizeBtn = document.getElementById("customizeBtn");
    const saveBtn = document.getElementById("saveBtn");
    const discardBtn = document.getElementById("discardBtn");

    function renderCards() {
      container.innerHTML = "";
      let total = 0;
      days.forEach((day, index) => {
        total += day.budget;

        const col = document.createElement("div");
        col.className = "col-md-6";
        col.setAttribute("draggable", customizing);

        const card = document.createElement("div");
        card.className = "card p-3 h-100 position-relative";

        card.innerHTML = `
          <button class="remove-btn" data-index="${index}">&times;</button>
          <h5 class="fw-bold mb-2">Day ${index + 1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;

        if (customizing) {
          card.querySelector(".remove-btn").style.display = "block";
        }

        col.appendChild(card);
        container.appendChild(col);

        if (customizing) {
          col.addEventListener("dragstart", () => {
            card.classList.add("dragging");
            col.setAttribute("data-dragging", index);
          });
          col.addEventListener("dragend", () => {
            card.classList.remove("dragging");
            col.removeAttribute("data-dragging");
          });
          col.addEventListener("dragover", (e) => {
            e.preventDefault();
            const fromIndex = parseInt(document.querySelector("[data-dragging]").getAttribute("data-dragging"));
            const toIndex = index;
            if (fromIndex !== toIndex) {
              const moved = days.splice(fromIndex, 1)[0];
              days.splice(toIndex, 0, moved);
              renderCards();
            }
          });
        }
      });

      budgetDisplay.textContent = total;
    }

    container.addEventListener("click", (e) => {
      if (e.target.classList.contains("remove-btn")) {
        const idx = parseInt(e.target.dataset.index);
        if (days.length > 1) {
          days.splice(idx, 1);
          renderCards();
        } else {
          alert("At least one day must be present.");
        }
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

    renderCards();

    const travelDateInput = document.getElementById("travelDate");
    const today = new Date();
    today.setDate(today.getDate() + 5);
    travelDateInput.min = today.toISOString().split("T")[0];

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

  const countrySelect = document.getElementById("departureCountry");
  const airportSelect = document.getElementById("departurePlace");

  // Populate countries
  for (let country in airportData) {
    let opt = document.createElement("option");
    opt.value = country;
    opt.textContent = country;
    countrySelect.appendChild(opt);
  }

  // Populate airports based on selected country
  countrySelect.addEventListener("change", () => {
    const selectedCountry = countrySelect.value;
    airportSelect.innerHTML = `<option value="">-- Select Airport --</option>`;

    if (selectedCountry) {
      airportSelect.disabled = false;
      airportData[selectedCountry].forEach(airport => {
        let opt = document.createElement("option");
        opt.value = airport;
        opt.textContent = airport;
        airportSelect.appendChild(opt);
      });
    } else {
      airportSelect.disabled = true;
    }
  });

  // Alert if trying to select airport before country
  airportSelect.addEventListener("focus", () => {
    if (!countrySelect.value) {
      alert("Please select the country first.");
      airportSelect.blur();
    }
  });

  const selectedCountry = document.getElementById("departureCountry").value;

    // Book Now with Date Validation
    document.getElementById("bookNowBtn").addEventListener("click", () => {
  const selectedDate = travelDateInput.value;
  const departurePlace = document.getElementById("departurePlace").value;
  const selectedCountry = document.getElementById("departureCountry").value; // <-- Add this

  if (!selectedDate) {
    alert("Please select your date of travel.");
    return;
  }

  if (!departurePlace) {
    alert("Please select your departure place.");
    return;
  }

  const travelCostMap = {
  India: {
    Chennai: 1100,
    Delhi: 1080,
    Mumbai: 1090,
    Kolkata: 1120,
    Hyderabad: 1095,
    Bangalore: 1100,
    Cochin: 1085
  },
  USA: {
    JFK: 630,
    LAX: 920,
    SFO: 940,
    "Chicago O'Hare": 700,
    Miami: 710,
    Dallas: 750,
    Seattle: 970
  },
  UK: {
    Heathrow: 690,
    Gatwick: 700,
    Manchester: 710,
    Stansted: 680,
    Luton: 670,
    Birmingham: 695,
    Glasgow: 720
  },
  Japan: {
    Narita: 1240,
    Kansai: 1260,
    Haneda: 1230,
    Chitose: 1280,
    Fukuoka: 1250,
    Nagoya: 1240,
    Sendai: 1250
  },
  Germany: {
    Frankfurt: 840,
    Munich: 860,
    Berlin: 850,
    Hamburg: 840,
    Düsseldorf: 830,
    Cologne: 820,
    Stuttgart: 835
  },
  France: {
    "Charles de Gaulle": 850,
    Orly: 830,
    Nice: 820,
    Lyon: 810,
    Marseille: 825,
    Toulouse: 820,
    Bordeaux: 815
  },
  Australia: {
    Sydney: 1350,
    Melbourne: 1370,
    Brisbane: 1360,
    Perth: 1330,
    Adelaide: 1340,
    Canberra: 1365,
    "Gold Coast": 1350
  },
  UAE: {
    Dubai: 950,
    "Abu Dhabi": 940,
    Sharjah: 930,
    "Al Maktoum": 935,
    "Ras Al Khaimah": 920,
    Fujairah: 925,
    "Al Ain": 915
  },
  Singapore: {
    Changi: 1200,
    Seletar: 1190,
    "Paya Lebar": 1180,
    Tengah: 1170,
    Sembawang: 1160,
    "Changi East": 1200,
    "Air Base": 1190
  },
  Canada: {
    Toronto: 950,
    Vancouver: 980,
    Montreal: 940,
    Calgary: 960,
    Ottawa: 930,
    Edmonton: 970,
    Winnipeg: 960
  },
  Italy: {
    Rome: 820,
    Milan: 810,
    Venice: 800,
    Naples: 790,
    Florence: 785,
    Bologna: 780,
    Turin: 770
  },
  Spain: {
    Madrid: 780,
    Barcelona: 770,
    Malaga: 760,
    Palma: 750,
    Alicante: 740,
    Valencia: 730,
    Seville: 720
  },
  Brazil: {
    "São Paulo": 260,
    Rio: 50,
    Brasília: 230,
    Recife: 340,
    "Porto Alegre": 300,
    Salvador: 320,
    Fortaleza: 360
  },
  "South Korea": {
    Incheon: 1230,
    Gimpo: 1220,
    Jeju: 1240,
    Daegu: 1225,
    Busan: 1230,
    Cheongju: 1215,
    Ulsan: 1220
  },
  Russia: {
    Sheremetyevo: 1030,
    Domodedovo: 1020,
    Vnukovo: 1010,
    Pulkovo: 1000,
    Kazan: 990,
    Sochi: 980,
    Yekaterinburg: 970
  },
  "South Africa": {
    Johannesburg: 860,
    "Cape Town": 880,
    Durban: 870,
    Lanseria: 865,
    "Port Elizabeth": 850,
    "East London": 840,
    George: 830
  },
  Thailand: {
    Suvarnabhumi: 1240,
    "Don Mueang": 1230,
    Phuket: 1220,
    "Chiang Mai": 1210,
    "Hat Yai": 1205,
    Krabi: 1215,
    "Udon Thani": 1200
  },
  Malaysia: {
    "Kuala Lumpur": 1220,
    Penang: 1200,
    Langkawi: 1190,
    "Kota Kinabalu": 1210,
    Senai: 1185,
    Subang: 1175,
    Kuching: 1165
  },
  "New Zealand": {
    Auckland: 1430,
    Wellington: 1440,
    Christchurch: 1420,
    Queenstown: 1410,
    Hamilton: 1400,
    Dunedin: 1390,
    Rotorua: 1380
  },
  Indonesia: {
    Soekarno: 1250,
    "Ngurah Rai": 1240,
    Juanda: 1230,
    Hasanuddin: 1220,
    Adisutjipto: 1210,
    Kualanamu: 1200,
    Minangkabau: 1190
  }
};


  const travelCost = travelCostMap[selectedCountry]?.[departurePlace] || 0;
  const totalBudget = days.reduce((sum, day) => sum + day.budget, 0);
  const grandTotal = travelCost + totalBudget;

  sessionStorage.setItem("itinerary", JSON.stringify(days));
  sessionStorage.setItem("travelDate", selectedDate);
  sessionStorage.setItem("departureCountry", selectedCountry);
  sessionStorage.setItem("departurePlace", departurePlace);
  sessionStorage.setItem("travelCost", travelCost);
  sessionStorage.setItem("grandTotal", grandTotal);
  sessionStorage.setItem("destination", "Rio de Janeiro");
  window.location.href = "place.php";
});
  </script>
</body>
</html>