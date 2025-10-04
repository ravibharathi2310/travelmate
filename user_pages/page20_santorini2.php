<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Santorini Travel Itinerary</title>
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

    .card .remove-btn {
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

    .book-btn {
      background: #28a745;
      border: none;
      padding: 8px 16px;
      color: white;
      border-radius: 8px;
      transition: background 0.3s ease;
    }

    .book-btn:hover {
      background: #218838;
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
  <header><h1>TravelMate</h1></header>
  <div class="container py-4">
    <h2 class="fw-bold mb-4">Santorini Travel Itinerary</h2>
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
      {
        title: "Arrival & Fira Exploration",
        desc: "Fira Town, Cable Car, Sunset Dining",
        details: "Begin in the capital Fira with its whitewashed alleys, shops, and sunset dining overlooking the caldera.",
        budget: 180,
        img: "santorini1.jpg"
      },
      {
        title: "Oia & Amoudi Bay",
        desc: "Oia Village, Blue Domes, Amoudi Sunset",
        details: "Visit Oia for iconic blue domes, explore its boutiques, and enjoy seafood at Amoudi Bay during sunset.",
        budget: 190,
        img: "santorini2.jpg"
      },
      {
        title: "Beaches & Wine",
        desc: "Red Beach, Perissa, Santo Wines",
        details: "Relax at Red and Perissa beaches and taste famous Assyrtiko wines at Santo Winery.",
        budget: 180,
        img: "santorini3.jpg"
      },
      {
        title: "Caldera Cruise",
        desc: "Volcano, Hot Springs, Sunset Catamaran",
        details: "Take a cruise to the caldera’s volcano and hot springs, ending with a sunset sail and BBQ on board.",
        budget: 190,
        img: "santorini4.jpg"
      },
      {
        title: "Ancient Akrotiri & Farewell",
        desc: "Akrotiri Ruins, Lighthouse, Greek Tavern",
        details: "Discover the ancient ruins of Akrotiri, visit the lighthouse, and enjoy your last meal in a cliffside taverna.",
        budget: 180,
        img: "santorini5.jpg"
      }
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
    Chennai: 730,
    Delhi: 710,
    Mumbai: 720,
    Kolkata: 690,
    Hyderabad: 700,
    Bangalore: 705,
    Cochin: 680
  },
  USA: {
    JFK: 1150,
    LAX: 1200,
    SFO: 1180,
    "Chicago O'Hare": 1130,
    Miami: 1140,
    Dallas: 1155,
    Seattle: 1170
  },
  UK: {
    Heathrow: 950,
    Gatwick: 940,
    Manchester: 930,
    Stansted: 920,
    Luton: 910,
    Birmingham: 925,
    Glasgow: 915
  },
  Japan: {
    Narita: 890,
    Kansai: 900,
    Haneda: 880,
    Chitose: 910,
    Fukuoka: 905,
    Nagoya: 895,
    Sendai: 900
  },
  Germany: {
    Frankfurt: 880,
    Munich: 890,
    Berlin: 900,
    Hamburg: 870,
    Düsseldorf: 860,
    Cologne: 850,
    Stuttgart: 880
  },
  France: {
    "Charles de Gaulle": 870,
    Orly: 860,
    Nice: 855,
    Lyon: 850,
    Marseille: 845,
    Toulouse: 840,
    Bordeaux: 835
  },
  Australia: {
    Sydney: 1180,
    Melbourne: 1170,
    Brisbane: 1160,
    Perth: 1190,
    Adelaide: 1175,
    Canberra: 1165,
    "Gold Coast": 1170
  },
  UAE: {
    Dubai: 780,
    "Abu Dhabi": 770,
    Sharjah: 765,
    "Al Maktoum": 760,
    "Ras Al Khaimah": 750,
    Fujairah: 745,
    "Al Ain": 740
  },
  Singapore: {
    Changi: 800,
    Seletar: 790,
    "Paya Lebar": 780,
    Tengah: 770,
    Sembawang: 760,
    "Changi East": 800,
    "Air Base": 790
  },
  Canada: {
    Toronto: 1110,
    Vancouver: 1100,
    Montreal: 1090,
    Calgary: 1080,
    Ottawa: 1070,
    Edmonton: 1060,
    Winnipeg: 1050
  },
  Italy: {
    Rome: 850,
    Milan: 840,
    Venice: 835,
    Naples: 830,
    Florence: 825,
    Bologna: 820,
    Turin: 810
  },
  Spain: {
    Madrid: 860,
    Barcelona: 850,
    Malaga: 845,
    Palma: 835,
    Alicante: 830,
    Valencia: 820,
    Seville: 810
  },
  Brazil: {
    "São Paulo": 1190,
    Rio: 1180,
    Brasília: 1160,
    Recife: 1140,
    "Porto Alegre": 1130,
    Salvador: 1120,
    Fortaleza: 1110
  },
  "South Korea": {
    Incheon: 890,
    Gimpo: 880,
    Jeju: 870,
    Daegu: 860,
    Busan: 850,
    Cheongju: 840,
    Ulsan: 830
  },
  Russia: {
    Sheremetyevo: 920,
    Domodedovo: 910,
    Vnukovo: 900,
    Pulkovo: 890,
    Kazan: 880,
    Sochi: 870,
    Yekaterinburg: 860
  },
  "South Africa": {
    Johannesburg: 1080,
    "Cape Town": 1100,
    Durban: 1090,
    Lanseria: 1085,
    "Port Elizabeth": 1070,
    "East London": 1060,
    George: 1050
  },
  Thailand: {
    Suvarnabhumi: 770,
    "Don Mueang": 760,
    Phuket: 750,
    "Chiang Mai": 740,
    "Hat Yai": 730,
    Krabi: 725,
    "Udon Thani": 720
  },
  Malaysia: {
    "Kuala Lumpur": 790,
    Penang: 780,
    Langkawi: 770,
    "Kota Kinabalu": 760,
    Senai: 750,
    Subang: 740,
    Kuching: 730
  },
  "New Zealand": {
    Auckland: 1130,
    Wellington: 1140,
    Christchurch: 1120,
    Queenstown: 1110,
    Hamilton: 1100,
    Dunedin: 1090,
    Rotorua: 1080
  },
  Indonesia: {
    Soekarno: 780,
    "Ngurah Rai": 770,
    Juanda: 760,
    Hasanuddin: 750,
    Adisutjipto: 740,
    Kualanamu: 730,
    Minangkabau: 720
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
  sessionStorage.setItem("destination", "Santorini");
  window.location.href = "place.php";
});
  </script>
</body>
</html>