<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Paris Travel Itinerary</title>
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
      display: none; /* Hidden by default as customization is removed */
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
      <h2 class="fw-bold">Paris Travel Itinerary</h2>
    </div>

    <div id="daysContainer" class="row g-4"></div>

    <div class="mt-4 d-flex flex-column align-items-end">
      <p class="fs-5 fw-bold align-self-start">Total Budget: $<span id="totalBudget">0</span></p>
      
      </div>
  </div>

  <script>
    const defaultDays = [
      {
        title: "Iconic Paris",
        desc: "Eiffel Tower, Louvre, Notre-Dame",
        details: "Visit the world-famous Eiffel Tower, explore the art at the Louvre, and marvel at the gothic architecture of Notre-Dame.",
        budget: 200,
        img: "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1350&q=80"
      },
      {
        title: "Art & History",
        desc: "Louvre, Palais Royal, Notre-Dame",
        details: "Immerse in Parisian art and history, walk through the magnificent Palais Royal, and revisit Notre-Dame.",
        budget: 200,
        img: "https://sothebys-com.brightspotcdn.com/dims4/default/8903506/2147483647/strip/true/crop/4496x1030+0+747/resize/1440x330!/format/webp/quality/90/?url=http%3A%2F%2Fsothebys-brightspot.s3.amazonaws.com%2Fdotcom%2Fbb%2Fa7%2Fee4d8d0f6b71259f6c099877f7de%2Fthe-louvre.jpg"
      },
      {
        title: "Montmartre & Romance",
        desc: "Sacré-Cœur, Place du Tertre",
        details: "Stroll the romantic streets of Montmartre, see stunning views from Sacré-Cœur, and enjoy local artists at Place du Tertre.",
        budget: 180,
        img: "https://dynamic-media.tacdn.com/media/photo-o/2e/a7/90/f6/caption.jpg?w=700&h=500&s=1"
      },
      {
        title: "Versailles Day Trip",
        desc: "Palace of Versailles, Gardens",
        details: "Take a royal escape to Versailles. Discover the lavish palace and its stunning gardens.",
        budget: 220,
        img: "https://www.travelandleisure.com/thmb/sR2kS_tl_yz4bxFkxDWyaVv6lmw=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/versailles-palace-courtyard-SECRET1216-911d9538288141a686474b1ce08a2e1a.jpg"
      },
      {
        title: "Modern Paris & Shopping",
        desc: "La Défense, Galeries Lafayette",
        details: "Explore the business district of La Défense and indulge in world-class shopping at Galeries Lafayette.",
        budget: 200,
        img: "https://media.cntraveller.com/photos/6336d0b8d68dee18a8b96f0f/4:3/w_4160,h_3120,c_limit/La%20Samaritaine%20-2JHH8CK.jpeg"
      }
    ];

    let days = [...defaultDays];
    
    const container = document.getElementById("daysContainer");
    const budgetDisplay = document.getElementById("totalBudget");
    
    function renderCards() {
      container.innerHTML = "";
      let total = 0;

      days.forEach((day, index) => {
        total += day.budget;

        const col = document.createElement("div");
        col.className = "col-md-6";
        
        const card = document.createElement("div");
        card.className = "card p-3 h-100";

        card.innerHTML = `
          <h5 class="fw-bold mb-2">Day ${index + 1}: ${day.title}</h5>
          <p>${day.desc}</p>
          <p class="place-details">${day.details}</p>
          <p><strong>Budget:</strong> $${day.budget}</p>
          <img src="${day.img}" class="img-fluid rounded mb-3" alt="${day.title}">
        `;

        col.appendChild(card);
        container.appendChild(col);
      });

      budgetDisplay.textContent = total;
    }

    renderCards();

    // Removed Book Now button event listener and related sessionStorage logic
  </script>
</body>
</html>