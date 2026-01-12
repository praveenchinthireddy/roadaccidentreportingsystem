<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Accident</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: rgb(255, 255, 255);
      position: relative;
      overflow-x: hidden;
    }

    /* Background Animation */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(-45deg, #000000, #0a0a0a, #1a1a1a, #000000);
      background-size: 400% 400%;
      animation: gradientMove 12s ease infinite;
      z-index: -2;
    }
    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Floating particles */
    .particle {
      position: fixed;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      width: 5px;
      height: 5px;
      animation: floatUp linear infinite;
      z-index: -1;
    }
    @keyframes floatUp {
      0% { transform: translateY(100vh) scale(0.5); opacity: 0; }
      50% { opacity: 1; }
      100% { transform: translateY(-10vh) scale(1); opacity: 0; }
    }

    /* Navbar */
    header {
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(10px);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: cyan;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    header h1 {
      margin: 0;
      font-size: 24px;
      color: #ff4c4c;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-size: 16px;
      transition: 0.3s;
    }
    nav a:hover {
      color: #1cc88a;
    }

    /* Form Container */
    .form-container {
      max-width: 650px;
      margin: 60px auto;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 30px;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7);
      text-align: center;
      animation: floatBox 4s ease-in-out infinite;
    }
    @keyframes floatBox {
      0% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
      100% { transform: translateY(0); }
    }
    .form-container h2 {
      font-size: 32px;
      margin-bottom: 20px;
      text-shadow: 0 0 15px red;
    }

    /* Map Section */
    #map {
      height: 250px;
      width: 100%;
      margin-bottom: 10px;
      border-radius: 10px;
      border: 2px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    }

    /* Location Boxes */
    .location-boxes {
      display: grid;
      grid-template-columns: 1fr;
      gap: 10px;
      margin-bottom: 15px;
    }
    .location-box {
      background: rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.3);
      padding: 10px;
      border-radius: 10px;
      font-size: 14px;
      text-align: left;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    }

    label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      font-weight: bold;
      color: #1cc88a;
    }
    input, textarea, select {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: none;
      margin-bottom: 15px;
      outline: none;
      font-size: 16px;
      font-weight: 200;
      background: rgba(255, 255, 255, 0.1);
      color: rgb(255, 0, 157);
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.1);
      transition: 0.3s;
    }
    input:focus, textarea:focus, select:focus {
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 0 10px #1cc88a;
    }

    .file-upload {
      background: rgba(0, 4, 255, 0.1);
      border-radius: 10px;
      padding: 10px;
      text-align: center;
      margin-bottom: 15px;
      border: 2px dashed rgba(255, 255, 255, 0.3);
      cursor: pointer;
      color: red;
    }
    .file-upload:hover {
      background: rgba(0, 0, 0, 0.15);
    }
    input[type="file"] { display: none; }

    .btn {
      background: linear-gradient(45deg, #ff4c4c, #ff1a1a);
      color: white;
      padding: 14px 30px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      font-size: 18px;
      border: none;
      cursor: pointer;
      transition: 0.3s ease-in-out;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    }
    .btn:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 25px rgba(255, 76, 76, 0.7);
    }

    footer {
      background: rgba(0, 0, 0, 0.85);
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
      font-size: 14px;
    }
  </style>

  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>

  <!-- Floating Particles -->
  <script>
    for (let i = 0; i < 300; i++) {
      let particle = document.createElement("div");
      particle.classList.add("particle");
      particle.style.left = Math.random() * 100 + "vw";
      particle.style.animationDuration = (5 + Math.random() * 15) + "s";
      particle.style.width = particle.style.height = Math.random() * 6 + "px";
      document.body.appendChild(particle);
    }
  </script>

  <!-- Navbar -->
  <header>
    <h1>🚦 Road Accident Reporting</h1>
    <nav>
      <a href="home.html">Home</a>
      <a href="reportnow.html">Report Accident</a>
      <a href="trackstatus.html">Track Status/view details</a>
     
      <a href="index.html">Logout</a>
    </nav>
  </header>

  <!-- Location Permission Modal -->
  <div id="location-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:1000; display:flex; justify-content:center; align-items:center;">
    <div style="background:#111; color:white; padding:30px; border-radius:15px; text-align:center; max-width:400px; box-shadow:0 0 20px rgba(0,255,150,0.5);">
      <h2 style="color:#00ff99;">📍 Location Needed</h2>
      <p>To report the accident accurately,please allow✅ the location📍.<br>
      <button id="allow-location-btn" style="padding:12px 25px; font-size:16px; border:none; border-radius:10px; background:#00ff99; color:#000; font-weight:bold; cursor:pointer; transition:0.3s;">ALLOW✅</button>
    </div>
  </div>

  <!-- Form Section -->
  <div class="form-container">
    <h2>📍 Accident Location & Report</h2>

    <!-- Map Section -->
    <div id="map"></div>

    <!-- Latitude, Longitude, Live URL -->
    <div class="location-boxes">
      <div class="location-box" id="lat-box">🌍 Latitude: Detecting...</div>
      <div class="location-box" id="lng-box">🧭 Longitude: Detecting...</div>
      <div class="location-box" id="location-url">🌍 Live Location: Detecting...</div>
    </div>

    <form action="submit_report.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" id="latitude" name="latitude">
      <input type="hidden" id="longitude" name="longitude">
      <input type="text" placeholder="link" name="location" id="location">
      <label for="fullname">👤Enter Full Name</label>
      <input type="text" id="fullname" name="fullname" placeholder="Enter Full Name" required>
      <label for="Phone_Number">📞Enter Phone Number</label>
      <input type="text" id="Phone_Number" name="Phone_Number" placeholder="Enter Phone Number" required>
      <label for="severity">⚠️ Severity</label>
      <select id="severity" name="severity" required>
        <option value="">Select Severity</option>
        <option value="Minor">Minor</option>
        <option value="Moderate">Moderate</option>
        <option value="Severe">Severe</option>
      </select>
      <label for="vehicle">🚗 Type of Vehicle</label>
      <select id="vehicle" name="vehicle" required>
        <option value="">Select Vehicle</option>
        <option value="Car">Car</option>
        <option value="Bike">Bike</option>
        <option value="Truck">Truck</option>
        <option value="Bus">Bus</option>
        <option value="Other">Other</option>
      </select>
      <label for="victims">👥 Number of Victims</label>
      <input type="number" id="victims" name="victims" placeholder="Enter number of victims" required>
      <label for="description">📝 Description</label>
      <textarea id="description" name="description" rows="4" placeholder="Describe what happened..." required></textarea>
      <label>📸 Accident Photos (Optional)</label>
      <div class="file-upload" onclick="document.getElementById('fileInput').click()">
        Click to upload photos (optional)
      </div>
      <input type="file" id="fileInput" name="accident_photos[]" accept="image/*" multiple>
      <button type="submit" class="btn">🚨 Submit Report</button>
    </form>
  </div>

  <footer>
    &copy; 2025 Road Accident Reporting | Emergency Services
  </footer>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    // Floating Particles
    for (let i = 0; i < 300; i++) {
      let particle = document.createElement("div");
      particle.classList.add("particle");
      particle.style.left = Math.random() * 100 + "vw";
      particle.style.animationDuration = (5 + Math.random() * 15) + "s";
      particle.style.width = particle.style.height = Math.random() * 6 + "px";
      document.body.appendChild(particle);
    }

    // Map
    let map = L.map('map').setView([20.5937, 78.9629], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    let marker;

    function updateLatLngBox(lat, lng, city) {
      document.getElementById("lat-box").textContent = `🌍 Latitude: ${lat.toFixed(6)}`;
      document.getElementById("lng-box").textContent = `🧭 Longitude: ${lng.toFixed(6)}`;
      const liveLocationURL = `https://www.google.com/maps?q=${lat},${lng}`;
      document.querySelector("#location").value = liveLocationURL;
      document.getElementById("location-url").innerHTML = `🌍 Live Location: <a href="${liveLocationURL}" target="_blank">Open in Google Maps</a> - ${city}`;
    }

    function successCallback(position) {
      const lat = position.coords.latitude;
      const lng = position.coords.longitude;
      document.getElementById("latitude").value = lat;
      document.getElementById("longitude").value = lng;
      map.setView([lat, lng], 17);
      marker = L.marker([lat, lng], { draggable: true }).addTo(map).bindPopup("📍 Your Current Location").openPopup();

      fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
          const city = data.address.city || data.address.town || data.address.village || "Unknown Location";
          updateLatLngBox(lat, lng, city);
        });

      marker.on('dragend', function () {
        const newPos = marker.getLatLng();
        document.getElementById("latitude").value = newPos.lat;
        document.getElementById("longitude").value = newPos.lng;
        updateLatLngBox(newPos.lat, newPos.lng, "Detecting...");
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${newPos.lat}&lon=${newPos.lng}`)
          .then(res => res.json())
          .then(data => {
            const city = data.address.city || data.address.town || data.address.village || "Unknown Location";
            updateLatLngBox(newPos.lat, newPos.lng, city);
          });
      });
    }

    function errorCallback(error) {
      switch (error.code) {
        case error.PERMISSION_DENIED:
          alert("⚠️ Location access denied. Please allow location in your browser settings.");
          break;
        case error.POSITION_UNAVAILABLE:
          alert("⚠️ Location information is unavailable.");
          break;
        case error.TIMEOUT:
          alert("⚠️ Request timed out. Please try again.");
          break;
        default:
          alert("⚠️ An unknown error occurred.");
      }
    }

    function getLocation() {
      if (!navigator.geolocation) {
        alert("❌ Your browser does not support Geolocation.");
        return;
      }
      navigator.geolocation.getCurrentPosition(successCallback, errorCallback, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
      });
    }

    // Location modal
    const locationModal = document.getElementById("location-modal");
    const allowBtn = document.getElementById("allow-location-btn");

    window.addEventListener("load", () => {
      locationModal.style.display = "flex";
    });

    allowBtn.addEventListener("click", () => {
      locationModal.style.display = "none";
      getLocation();
    });
  </script>
</body>
</html>
