<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>TravelMate - Book Your Dream Tour</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f2f6fc;
      color: #333;
      font-family: 'Segoe UI', sans-serif;
     background-image: url('https://c4.wallpaperflare.com/wallpaper/127/310/423/cityscape-night-hallstatt-see-lake-chruch-wallpaper-preview.jpg');
     background-size: cover;
     background-attachment: fixed;
    
    }
    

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

    .login-buttons button {
      margin-left: 10px;
      padding: 10px 16px;
      background-color: white;
      color: #0077cc;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      transition: 0.3s;
      cursor: pointer;
    }

    .login-buttons button:hover {
      background-color: #e0f0ff;
    }

    .description {
      padding: 30px 40px;
      background-color: #e3f2fd;
      text-align: center;
    }
    .description,.main {
       margin-top: 90px;
    }
    .description h2 {
      font-size: 26px;
      margin-bottom: 10px;
    }

    .main {
      display: flex;
      padding: 20px 40px;
    }

    .sidebar {
  position: sticky;
  top: 110px;
  align-self: flex-start;
  height: fit-content;
}

    .sidebar h3 {
      margin-bottom: 15px;
      color: #0077cc;
    }

    .sidebar label {
      margin-top: 15px;
      font-weight: bold;
      display: block;
    }

    .sidebar select,
    .sidebar input {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-top: 5px;
    }

    .sidebar button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #0077cc;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }

    .sidebar button:hover {
      background-color: #005fa3;
    }

 .content {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 2 columns */
  gap: 20px;
  padding: 20px;
}

.tour {
  width: 100%;
  height: 250px; /* Adjust height as needed */
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  background-color: rgba(255, 255, 255, 0.8);
  padding: 20px;
  border-radius: 12px;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
}

.tour {
  position: relative;
  overflow: hidden;
  
}

.tour::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  filter: blur(2px) brightness(0.7); /* blur + darken */
  z-index: 0;
}

/* Keep content above overlay */
.tour > * {
  position: relative;
  z-index: 1;
}
.tour-paris::before {
  background-image: url('paris.jpg');
  
}

.tour-tokyo::before {
  background-image: url('paris1.jpg');
}
.tour-bali::before {
  background-image: url('bali.jpg');
}
.tour-new::before {
  background-image: url('new_york.jpg');
}
.tour-swiss::before {
  background-image: url('swiss_alps.jpg');
}
.tour-bang::before {
  background-image: url('bangkok.jpg');
}
.tour-rome::before {
  background-image: url('rome.jpg');
}
.tour-cape::before {
  background-image: url('cape_town.jpg');
}
.tour-marrakech::before {
  background-image: url('marrakech.jpg');
}
.tour-sydney::before {
  background-image: url('sydney.jpg');
}
.tour-dubai::before {
  background-image: url('dubai.jpg');
}
.tour-amsterdam::before {
  background-image: url('amsterdam.jpg');
}
.tour-barcelona:before {
  background-image: url('barcelona.jpg');
}
.tour-istanbul::before {
  background-image: url('istanbul.jpg');
}
.tour-maldives::before {
  background-image: url('maldives.jpg');
}
.tour-vienna::before {
  background-image: url('vienna.jpg');
}
.tour-rio::before {
  background-image: url('rio.jpg');
}
.tour-petra::before {
  background-image: url('petra.jpg');
}
.tour-india::before {
  background-image: url('tajmaha.jpg');
}
.tour-santorini::before {
  background-image: url('santhorini.jpg');
}
.tour-kyoto::before {
  background-image: url('kyoto.jpg');
}
.tour:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}


    .tour h4 {
      color: 		#40E0D0;

      margin-bottom: 10px;
    }

    .tour p {
      margin-bottom: 15px;
      color: white;
    }

    .tour button {
      padding: 10px 16px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .tour button:hover {
      background-color: #1e7e34;
    }

    footer {
      background-color: #005fa3;
      color: white;
      padding: 30px;
      text-align: center;
      margin-top: 40px;
    }

    footer p {
      margin: 5px 0;
    }
    .login-dropdown {
  position: relative;
  display: inline-block;
}

.login-toggle {
  padding: 10px 16px;
  background-color: white;
  color: #0077cc;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}

.login-toggle:hover {
  background-color: #e0f0ff;
}

.dropdown-menu {
  display: none;
  position: absolute;
  right: 0;
  background-color: white;
  min-width: 160px;
  box-shadow: 0 8px 16px rgba(0,0,0,0.2);
  border-radius: 6px;
  z-index: 1001;
  overflow: hidden;
}

.dropdown-menu button {
  width: 100%;
  padding: 12px 16px;
  background-color: white;
  border: none;
  text-align: left;
  font-weight: bold;
  color: #0077cc;
  cursor: pointer;
}

.dropdown-menu button:hover {
  background-color: #e0f0ff;
}
.glass {
  background: rgba(255, 255, 255, 0.4);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}
  </style>
</head>
<body>
  <header>
  <h1><a href="user.php" style="text-decoration: none; color: inherit;">TravelMate</a></h1>

  <!-- ✅ Alert box for filters and login -->
  <div id="alert" style="
    visibility: hidden;
    min-width: 250px;
    background-color: #0077cc;
    color: white;
    text-align: left;
    border-radius: 5px;
    padding: 16px;
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 1000;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
  ">
    Filters applied successfully!
  </div>

  <!-- existing profile image & dropdown -->
  <div class="dropdown">
    <img src="profile.avif" alt="profile" height="40px" width="40px" class="rounded-circle dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="profile2.php">View Profile</a></li>
      <li><a class="dropdown-item" href="logout.php">Logout</a></li>
    </ul>
  </div>
</header>


  

  <div class="main">
    <aside class="sidebar">
      <h3 style="color: whitesmoke;">Filter Options</h3>
      <label for="budget" style="color: whitesmoke;">Budget:</label>
      <select id="budget">
        <option>Any</option>
        <option>Under $500</option>
        <option>$500 - $1000</option>
        <option>Above $1000</option>
      </select>

      <label for="duration" style="color: whitesmoke;">Duration:</label>
      <select id="duration">
        <option>Any</option>
        <option>1-3 Days</option>
        <option>4-7 Days</option>
        <option>8+ Days</option>
      </select>

    <label for="destination" style="color: whitesmoke;">Destination:</label>
  <select id="destination" class="form-select">
    <option value="">-- Select Destination --</option>
    <option value="paris france">Paris, France</option>
    <option value="tokyo japan">Tokyo, Japan</option>
    <option value="bali indonesia">Bali, Indonesia</option>
    <option value="new york usa">New York, USA</option>
    <option value="swiss alps switzerland">Swiss Alps, Switzerland</option>
    <option value="rome italy">Rome, Italy</option>
    <option value="bangkok thailand">Bangkok, Thailand</option>
    <option value="cape town south africa">Cape Town, South Africa</option>
    <option value="sydney australia">Sydney, Australia</option>
    <option value="dubai uae">Dubai, UAE</option>
    <option value="marrakech morocco">Marrakech, Morocco</option>
    <option value="amsterdam netherlands">Amsterdam, Netherlands</option>
    <option value="barcelona spain">Barcelona, Spain</option>
    <option value="istanbul turkey">Istanbul, Turkey</option>
    <option value="vienna austria">Vienna, Austria</option>
    <option value="rio de janeiro brazil">Rio de Janeiro, Brazil</option>
    <option value="petra jordan">Petra, Jordan</option>
    <option value="maldives">Maldives</option>
    <option value="india northindia">India, North India</option>
    <option value="santorini greece">Santorini, Greece</option>
    <option value="kyoto japan">Kyoto, Japan</option>
  </select>

      <button onclick="applyFilters()">Apply Filters</button>
    </aside>

    <section class="content">
  <div class="tour tour-paris" data-budget="1200" data-duration="5" data-destination="paris france">
    <h4>Paris, France - 5 Days</h4>
    <p>Romantic getaway in the city of lights.</p>
    <p>Budget : $1200</p>
    <button onclick="window.location.href='user_pages/page1_paris.php'">Book Now</button>
  </div>

  <div class="tour tour-tokyo" data-budget="900" data-duration="7" data-destination="tokyo japan">
    <h4>Tokyo, Japan - 7 Days</h4>
    <p>Explore the future with traditions in Tokyo.</p>
    <p>Budget : $900</p>
    <button onclick="window.location.href='user_pages/page2_japan21.php'">Book Now</button>
  </div>

  <div class="tour tour-bali" data-budget="1060" data-duration="6" data-destination="bali indonesia">
    <h4>Bali, Indonesia - 6 Days</h4>
    <p>Relax on serene beaches and rice fields.</p>
    <p>Budget : $1060</p>
    <button onclick="window.location.href='user_pages/page3_Bali.php'">Book Now</button>
  </div>

  <div class="tour tour-swiss" data-budget="1300" data-duration="8" data-destination="swiss alps switzerland">
    <h4>Swiss Alps, Switzerland - 8 Days</h4>
    <p>Skiing, mountains, and chocolate adventures.</p>
    <p>Budget : $1300</p>
    <button onclick="window.location.href='user_pages/page4_swiss.php'">Book Now</button>
  </div>

  <div class="tour tour-new" data-budget="600" data-duration="4" data-destination="new york usa">
    <h4>New York, USA - 4 Days</h4>
    <p>Experience the city that never sleeps.</p>
    <p>Budget : $600</p>
    <button onclick="window.location.href='user_pages/page5_usa.php'">Book Now</button>
  </div>

  <div class="tour tour-rome" data-budget="850" data-duration="6" data-destination="rome italy">
    <h4>Rome, Italy - 6 Days</h4>
    <p>History, pizza, and the Vatican in one place.</p>
    <p>Budget : $850</p>
    <button onclick="window.location.href='user_pages/page6_Rome.php'">Book Now</button>
  </div>

  <div class="tour tour-bang" data-budget="500" data-duration="5" data-destination="bangkok thailand">
    <h4>Bangkok, Thailand - 5 Days</h4>
    <p>Temples, food markets, and vibrant culture.</p>
    <p>Budget : $500</p>
    <button onclick="window.location.href='user_pages/page7_bangkok.php'">Book Now</button>
  </div>

  <div class="tour tour-cape" data-budget="1100" data-duration="7" data-destination="cape town south africa">
    <h4>Cape Town, South Africa - 7 Days</h4>
    <p>Nature, Table Mountain, and penguins.</p>
    <p>Budget : $1100</p>
    <button onclick="window.location.href='user_pages/page8_africa.php'">Book Now</button>
  </div>

  <div class="tour tour-sydney" data-budget="950" data-duration="6" data-destination="sydney australia">
    <h4>Sydney, Australia - 6 Days</h4>
    <p>Opera House and beach adventures await.</p>
    <p>Budget : $950</p>
    <button onclick="window.location.href='user_pages/page9_Australia.php'">Book Now</button>
  </div>

  <div class="tour tour-dubai" data-budget="1050" data-duration="5" data-destination="dubai uae">
    <h4>Dubai, UAE - 5 Days</h4>
    <p>Luxury, desert safaris, and skyscrapers.</p>
    <p>Budget : $1050</p>
    <button onclick="window.location.href='user_pages/page10_dubai.php'">Book Now</button>
  </div>

  <div class="tour tour-marrakech" data-budget="850" data-duration="6" data-destination="marrakech morocco">
    <h4>Marrakech, Morocco - 6 Days</h4>
    <p>Spices, souks, and Sahara sunsets.</p>
    <p>Budget : $850</p>
    <button onclick="window.location.href='user_pages/page11_morocco.php'">Book Now</button>
  </div>

  <div class="tour tour-amsterdam" data-budget="650" data-duration="4" data-destination="amsterdam netherlands">
    <h4>Amsterdam, Netherlands - 4 Days</h4>
    <p>Canals, bicycles, and tulips in bloom.</p>
    <p>Budget : $650</p>
    <button onclick="window.location.href='user_pages/page12_amsterdam.php'">Book Now</button>
  </div>

  <div class="tour tour-barcelona" data-budget="900" data-duration="5" data-destination="barcelona spain">
    <h4>Barcelona, Spain - 5 Days</h4>
    <p>Gaudi’s art, beaches, and tapas tours.</p>
    <p>Budget : $900</p>
    <button onclick="window.location.href='user_pages/page13_Spain.php'">Book Now</button>
  </div>

  <div class="tour tour-istanbul" data-budget="750" data-duration="6" data-destination="istanbul turkey">
    <h4>Istanbul, Turkey - 6 Days</h4>
    <p>East meets West in this historic city.</p>
    <p>Budget : $750</p>
    <button onclick="window.location.href='user_pages/page14_istanbul.php'">Book Now</button>
  </div>

  <div class="tour tour-vienna" data-budget="680" data-duration="5" data-destination="vienna austria">
    <h4>Vienna, Austria - 5 Days</h4>
    <p>Elegant palaces, music, and strudels.</p>
    <p>Budget : $680</p>
    <button onclick="window.location.href='user_pages/page15_Austria.php'">Book Now</button>
  </div>

  <div class="tour tour-rio" data-budget="1150" data-duration="7" data-destination="rio de janeiro brazil">
    <h4>Rio de Janeiro, Brazil - 7 Days</h4>
    <p>Carnival spirit and stunning beaches.</p>
    <p>Budget : $1150</p>
    <button onclick="window.location.href='user_pages/page16_1_rio_de_janeiro.php'">Book Now</button>
  </div>

  <div class="tour tour-petra" data-budget="400" data-duration="3" data-destination="petra jordan">
    <h4>Petra, Jordan - 3 Days</h4>
    <p>Explore the rose-red city carved in stone.</p>
    <p>Budget : $400</p>
    <button onclick="window.location.href='user_pages/page17_Petra.php'">Book Now</button>
  </div>

  <div class="tour tour-maldives" data-budget="1000" data-duration="5" data-destination="maldives">
    <h4>Maldives - 5 Days</h4>
    <p>Overwater bungalows and crystal lagoons.</p>
    <p>Budget : $1000</p>
    <button onclick="window.location.href='user_pages/page18_Maldives.php'">Book Now</button>
  </div>

  <div class="tour tour-india" data-budget="200" data-duration="6" data-destination="india northindia">
    <h4>India, North India - 6 Days</h4>
    <p>India Gate,Red Fort,Jaipur,Taj Mahal,Ladakh.</p>
    <p>Budget : $200</p>
    <button onclick="window.location.href='user_pages/page19_India.php'">Book Now</button>
  </div>

  <div class="tour tour-santorini" data-budget="920" data-duration="5" data-destination="santorini greece">
    <h4>Santorini, Greece - 5 Days</h4>
    <p>White domes, blue seas, and sunsets.</p>
    <p>Budget : $920</p>
    <button onclick="window.location.href='user_pages/page20_santorini2.php'">Book Now</button>
  </div>

  <div class="tour tour-kyoto" data-budget="890" data-duration="4" data-destination="kyoto japan">
    <h4>Kyoto, Japan - 4 Days</h4>
    <p>Zen gardens, geishas, and cherry blossoms.</p>
    <p>Budget : $890</p>
    <button onclick="window.location.href='user_pages/page21_kyoto.php'">Book Now</button>
  </div>
</section>
<div id="no-results" style="display: none; color: white; text-align: center; font-size: 20px; font-weight: bold; padding: 20px;">
  No relevant packages found.
</div>
  </div>

  <footer>
    <h3>Customer Support</h3>
    <p>📧 Email: support@travelmate.com</p>
    <p>📞 Phone: +91 98765 43210</p>
    <p>🗺️ Office Address:
3rd Floor, Explore Tower,
MG Road, Bengaluru – 560001, India</p>
<p>© <?php echo date('Y'); ?> TravelMate. All rights reserved. | Designed with 💙 for travel lovers.</p>
  </footer>

</body>
</html>
<script>
  function applyFilters() {
  const selectedBudget = document.getElementById("budget").value;
  const selectedDuration = document.getElementById("duration").value;
  const keyword = document.getElementById("destination").value.toLowerCase();

  const tours = document.querySelectorAll(".tour");
  let anyVisible = false;

  tours.forEach(tour => {
    const budget = parseInt(tour.getAttribute("data-budget"), 10);
    const duration = parseInt(tour.getAttribute("data-duration"), 10);
    const destination = tour.getAttribute("data-destination").toLowerCase();

    let show = true;

    if (selectedBudget === "Under $500" && budget >= 500) show = false;
    if (selectedBudget === "$500 - $1000" && (budget < 500 || budget > 1000)) show = false;
    if (selectedBudget === "Above $1000" && budget <= 1000) show = false;

    if (selectedDuration === "1-3 Days" && duration > 3) show = false;
    if (selectedDuration === "4-7 Days" && (duration < 4 || duration > 7)) show = false;
    if (selectedDuration === "8+ Days" && duration < 8) show = false;

    if (keyword && !destination.includes(keyword)) show = false;

    tour.style.display = show ? "block" : "none";
    if (show) anyVisible = true;
  });

  document.getElementById("no-results").style.display = anyVisible ? "none" : "block";

  showAlertMessage("Filters applied successfully!");
}


  function showAlertMessage(message) {
    const alertBox = document.getElementById("alert");
    alertBox.textContent = message;
    alertBox.classList.add("show");
    setTimeout(() => {
      alertBox.classList.remove("show");
    }, 4000);
  }
  document.querySelector('.login-toggle').addEventListener('click', function () {
    const menu = document.querySelector('.dropdown-menu');
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
  });

  // Optional: Close dropdown if clicked outside
  window.addEventListener('click', function(e) {
    const dropdown = document.querySelector('.dropdown-menu');
    const toggle = document.querySelector('.login-toggle');
    if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.style.display = 'none';
    }
  });
</script>