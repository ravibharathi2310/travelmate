<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tokyo Travel Itinerary</title>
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
  <header>
    <h1>TravelMate</h1>
  </header>
  <br><br><br>

  <div class="container py-4">
    <div class="mb-3">
      <h2 class="fw-bold">Tokyo Travel Itinerary</h2>
    </div>

    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4 d-flex flex-column align-items-end">
      <p class="fs-5 fw-bold align-self-start">Total Budget: $<span id="totalBudget">0</span></p>
      <div class="mb-3">
        <button class="btn btn-primary me-2" id="customizeBtn">Customize Days</button>
        <button class="btn btn-success d-none" id="saveBtn">Save</button>
        <button class="btn btn-secondary d-none" id="discardBtn">Discard</button>
      </div>

      <!-- Date of Travel Input -->
      <div class="mb-3 w-100 d-flex justify-content-end align-items-center gap-2">
        <label for="travelDate" class="fw-bold mb-0">Date of Travel:</label>
        <input type="date" id="travelDate" class="form-control" style="max-width: 200px;" />
      </div>
     <!-- Country Selection -->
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

  


      <button class="btn btn-primary px-4 py-2 fw-bold" style="margin-right: 0.7%; color: #f8f9fa;" id="bookNowBtn">Book Now</button>
    </div>
  </div>

  <script>
    const defaultDays = [
      {
        title: "Tokyo Highlights",
        desc: "Tokyo Tower, Shibuya Crossing, Meiji Shrine",
        details: "Start with Tokyo Tower, witness the buzz of Shibuya Crossing, and enjoy peace at Meiji Shrine.",
        budget: 200,
        img: "tokyo-tower.jpg"
      },
      {
        title: "Asakusa & Ueno",
        desc: "Senso-ji Temple, Ueno Park, Ameya-Yokocho",
        details: "Visit historic Senso-ji, stroll through Ueno Park, and shop in the bustling Ameya-Yokocho market.",
        budget: 180,
        img: "Asakusa & Ueno.jpg"
      },
      {
        title: "Modern Tokyo",
        desc: "Odaiba, TeamLab Planets, Rainbow Bridge",
        details: "Enjoy interactive digital art at TeamLab, relax in Odaiba, and see the city skyline from Rainbow Bridge.",
        budget: 220,
        img: "modtokyo.jpg"
      },
      {
        title: "Anime & Pop Culture",
        desc: "Akihabara, Pokémon Center, Ghibli Museum",
        details: "Experience anime heaven in Akihabara, visit the Pokémon Center, and explore the world of Ghibli.",
        budget: 200,
        img: "pokemon.jpg"
      },
      {
        title: "Nature & History",
        desc: "Imperial Palace, Shinjuku Gyoen, Tokyo National Museum",
        details: "Visit the Imperial Palace, enjoy nature in Shinjuku Gyoen, and learn history at the national museum.",
        budget: 190,
        img: "shinjiku.jpg"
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
        card.className = "card p-3 h-100";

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
          alert("At least one day must be present in the itinerary.");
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

    // Set min date to today + 5 days
    const travelDateInput = document.getElementById("travelDate");
    const today = new Date();
    today.setDate(today.getDate() + 5);
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    travelDateInput.min = `${yyyy}-${mm}-${dd}`;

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
      Chennai: 700,
      Delhi: 500,
      Mumbai: 550,
      Kolkata: 420,
      Hyderabad: 450,
      Bangalore: 480,
      Cochin: 400
    },
    USA: {
      JFK: 1000,
      LAX: 1100,
      SFO: 1050,
      "Chicago O'Hare": 950,
      Miami: 980,
      Dallas: 990,
      Seattle: 1020
    },
    UK: {
      Heathrow: 900,
      Gatwick: 870,
      Manchester: 860,
      Stansted: 850,
      Luton: 820,
      Birmingham: 880,
      Glasgow: 800
    },
    Japan: {
      Narita: 50,
      Kansai: 60,
      Haneda: 40,
      Chitose: 70,
      Fukuoka: 65,
      Nagoya: 55,
      Sendai: 60
    },
    Germany: {
      Frankfurt: 850,
      Munich: 870,
      Berlin: 880,
      Hamburg: 860,
      Düsseldorf: 840,
      Cologne: 830,
      Stuttgart: 850
    },
    France: {
      "Charles de Gaulle": 890,
      Orly: 870,
      Nice: 880,
      Lyon: 860,
      Marseille: 870,
      Toulouse: 850,
      Bordeaux: 840
    },
    Australia: {
      Sydney: 920,
      Melbourne: 940,
      Brisbane: 930,
      Perth: 960,
      Adelaide: 950,
      Canberra: 910,
      "Gold Coast": 920
    },
    UAE: {
      Dubai: 650,
      "Abu Dhabi": 640,
      Sharjah: 620,
      "Al Maktoum": 630,
      "Ras Al Khaimah": 600,
      Fujairah: 610,
      "Al Ain": 605
    },
    Singapore: {
      Changi: 450,
      Seletar: 430,
      "Paya Lebar": 420,
      Tengah: 400,
      Sembawang: 390,
      "Changi East": 450,
      "Air Base": 440
    },
    Canada: {
      Toronto: 980,
      Vancouver: 970,
      Montreal: 960,
      Calgary: 940,
      Ottawa: 950,
      Edmonton: 930,
      Winnipeg: 920
    },
    Italy: {
      Rome: 890,
      Milan: 880,
      Venice: 870,
      Naples: 860,
      Florence: 850,
      Bologna: 840,
      Turin: 830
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
      "São Paulo": 990,
      Rio: 980,
      Brasília: 960,
      Recife: 950,
      "Porto Alegre": 940,
      Salvador: 930,
      Fortaleza: 920
    },
    "South Korea": {
      Incheon: 150,
      Gimpo: 140,
      Jeju: 160,
      Daegu: 145,
      Busan: 150,
      Cheongju: 135,
      Ulsan: 140
    },
    Russia: {
      Sheremetyevo: 780,
      Domodedovo: 770,
      Vnukovo: 760,
      Pulkovo: 750,
      Kazan: 740,
      Sochi: 730,
      Yekaterinburg: 720
    },
    "South Africa": {
      Johannesburg: 960,
      "Cape Town": 980,
      Durban: 970,
      Lanseria: 960,
      "Port Elizabeth": 950,
      "East London": 940,
      George: 930
    },
    Thailand: {
      Suvarnabhumi: 420,
      "Don Mueang": 430,
      Phuket: 410,
      "Chiang Mai": 390,
      "Hat Yai": 400,
      Krabi: 410,
      "Udon Thani": 400
    },
    Malaysia: {
      "Kuala Lumpur": 460,
      Penang: 440,
      Langkawi: 430,
      "Kota Kinabalu": 450,
      Senai: 420,
      Subang: 410,
      Kuching: 400
    },
    "New Zealand": {
      Auckland: 960,
      Wellington: 970,
      Christchurch: 950,
      Queenstown: 940,
      Hamilton: 930,
      Dunedin: 920,
      Rotorua: 910
    },
    Indonesia: {
      Soekarno: 450,
      "Ngurah Rai": 440,
      Juanda: 430,
      Hasanuddin: 420,
      Adisutjipto: 410,
      Kualanamu: 400,
      Minangkabau: 390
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
  sessionStorage.setItem("destination", "Tokyo");
  window.location.href = "place.php";
});
  </script>
</body>
</html>
