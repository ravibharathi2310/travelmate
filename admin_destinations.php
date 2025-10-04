<?php include 'admin_sidebar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Destinations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .content {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      padding: 20px;
    }

    .tour {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .tour:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .tour h4 {
      margin-bottom: 10px;
    }

    .tour p {
      margin-bottom: 10px;
      color: #333;
    }

    .tour .view-btn {
      padding: 10px 16px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .tour .view-btn:hover {
      background-color: #0056b3;
    }

    .main-content {
      margin-left: 230px;
      padding: 30px;
      background-color: #f0f4f8;
      min-height: 100vh;
    }
  </style>
</head>
<body>
  <div class="main-content">
    <h2 class="mb-4">Available Destinations</h2>
    <section class="content">
      
      <!-- Example Destination Cards -->
      <div class="tour">
        <h4>Paris, France - 5 Days</h4>
        <p>Romantic getaway in the city of lights.</p>
        <p>Budget: $1200</p>
        <button class="view-btn" onclick="window.location.href='admin_page1_paris.php'">View</button>
      </div>

      <div class="tour">
        <h4>Tokyo, Japan - 7 Days</h4>
        <p>Explore the future with traditions in Tokyo.</p>
        <p>Budget: $900</p>
        <button class="view-btn" onclick="window.location.href='admin_page2_tokyo.php'">View</button>
      </div>

      <div class="tour">
        <h4>Bali, Indonesia - 6 Days</h4>
        <p>Relax on serene beaches and rice fields.</p>
        <p>Budget: $1060</p>
        <button class="view-btn" onclick="window.location.href='admin_page3_bali.php'">View</button>
      </div>

      <!-- Repeat this structure for other destinations -->

      <div class="tour">
    <h4>Swiss Alps, Switzerland - 8 Days</h4>
    <p>Skiing, mountains, and chocolate adventures.</p>
    <p>Budget : $1300</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page4_swiss.php'">View</button>
  </div>

  <div class="tour">
    <h4>New York, USA - 4 Days</h4>
    <p>Experience the city that never sleeps.</p>
    <p>Budget : $600</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page5_usa.php'">View</button>
  </div>

  <div class="tour">
    <h4>Rome, Italy - 6 Days</h4>
    <p>History, pizza, and the Vatican in one place.</p>
    <p>Budget : $850</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page6_Rome.php'">View</button>
  </div>

  <div class="tour">
    <h4>Bangkok, Thailand - 5 Days</h4>
    <p>Temples, food markets, and vibrant culture.</p>
    <p>Budget : $500</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page7_bangkok.php'">View</button>
  </div>

  <div class="tour">
    <h4>Cape Town, South Africa - 7 Days</h4>
    <p>Nature, Table Mountain, and penguins.</p>
    <p>Budget : $1100</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page8_africa.php'">View</button>
  </div>

  <div class="tour">
    <h4>Sydney, Australia - 6 Days</h4>
    <p>Opera House and beach adventures await.</p>
    <p>Budget : $950</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page9_Australia.php'">View</button>
  </div>

  <div class="tour">
    <h4>Dubai, UAE - 5 Days</h4>
    <p>Luxury, desert safaris, and skyscrapers.</p>
    <p>Budget : $1050</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page10_dubai.php'">View</button>
  </div>

  <div class="tour">
    <h4>Marrakech, Morocco - 6 Days</h4>
    <p>Spices, souks, and Sahara sunsets.</p>
    <p>Budget : $850</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page11_marrakech.php'">View</button>
  </div>

  <div class="tour">
    <h4>Amsterdam, Netherlands - 4 Days</h4>
    <p>Canals, bicycles, and tulips in bloom.</p>
    <p>Budget : $650</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page12_amsterdam.php'">View</button>
  </div>

  <div class="tour">
    <h4>Barcelona, Spain - 5 Days</h4>
    <p>Gaudi’s art, beaches, and tapas tours.</p>
    <p>Budget : $900</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page13_barcelona.php'">View</button>
  </div>

  <div class="tour">
    <h4>Istanbul, Turkey - 6 Days</h4>
    <p>East meets West in this historic city.</p>
    <p>Budget : $750</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page14_istanbul.php'">View</button>
  </div>

  <div class="tour">
    <h4>Vienna, Austria - 5 Days</h4>
    <p>Elegant palaces, music, and strudels.</p>
    <p>Budget : $680</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page15_austria.php'">View</button>
  </div>

  <div class="tour">
    <h4>Rio de Janeiro, Brazil - 7 Days</h4>
    <p>Carnival spirit and stunning beaches.</p>
    <p>Budget : $1150</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page16_rio.php'">View</button>
  </div>

  <div class="tour">
    <h4>Petra, Jordan - 3 Days</h4>
    <p>Explore the rose-red city carved in stone.</p>
    <p>Budget : $400</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page17_petra.php'">View</button>
  </div>

  <div class="tour">
    <h4>Maldives - 5 Days</h4>
    <p>Overwater bungalows and crystal lagoons.</p>
    <p>Budget : $1000</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page18_maldives.php'">View</button>
  </div>

  <div class="tour">
    <h4>India, North India - 6 Days</h4>
    <p>India Gate,Red Fort,Jaipur,Taj Mahal,Ladakh.</p>
    <p>Budget : $200</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page19_india.php'">View</button>
  </div>

  <div class="tour">
    <h4>Santorini, Greece - 5 Days</h4>
    <p>White domes, blue seas, and sunsets.</p>
    <p>Budget : $920</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page20_santorini.php'">View</button>
  </div>

  <div class="tour">
    <h4>Kyoto, Japan - 4 Days</h4>
    <p>Zen gardens, geishas, and cherry blossoms.</p>
    <p>Budget : $890</p>
    <button class="view-btn" onclick="window.location.href='admin_pages/admin_page21_kyoto.php'">View</button>
  </div>

    </section>
  </div>
</body>
</html>
