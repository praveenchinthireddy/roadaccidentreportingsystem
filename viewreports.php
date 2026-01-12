<?php
$servername = "sql101.infinityfree.com";
$username = "if0_39853742";
$password = "Praveen7989";
$database = "if0_39853742_praveen";

$con = new mysqli($servername, $username, $password, $database);
$sql="SELECT * FROM reportnow";
$res=$con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Accident Reports</title>
  <style>
    /* Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: Arial, sans-serif;
      color: #fff;
      position: relative;
      overflow-x: hidden;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Background */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(-45deg, #000000, #0d0d0d, #1a1a1a, #000000);
      background-size: 400% 400%;
      animation: gradientMove 15s ease infinite;
      z-index: -2;
    }
    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Floating glowing particles */
    .particle {
      position: fixed;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 50%;
      width: 6px;
      height: 6px;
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
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(8px);
      z-index: 10;
    }
    header h1 { font-size: 24px; color: #ff4c4c; }
    nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      transition: 0.3s;
    }
    nav a:hover { color: #ffd500; }

    /* Main Content */
    .container {
      flex: 1;
      padding: 40px;
      text-align: center;
    }
    .container h2 {
      font-size: 32px;
      margin-bottom: 20px;
      color: #00ffd0;
      text-shadow: 0 0 10px rgba(0,255,208,0.7);
    }

    /* Table */
    table {
      width: 100%;
      max-width: 1500px;
      margin: 0 auto;
      border-collapse: collapse;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 15px 30px rgba(0,0,0,0.7);
    }
    thead {
      background: rgba(255, 76, 76, 0.8);
    }
    thead th {
      padding: 14px;
      color: #fff;
      font-size: 18px;
      text-align: center;
    }
    tbody td {
      padding: 12px;
      font-size: 16px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      text-align: center;
    }
    tbody tr:hover { background: rgba(255,255,255,0.1); }

    /* Location Link */
    a.location-link {
      display: inline-block;
      padding: 8px 14px;
      border-radius: 25px;
      background: linear-gradient(45deg, #00ffd5, #0099ff);
      color: #fff;
      font-weight: bold;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0,255,213,0.4);
    }
    a.location-link:hover {
      background: linear-gradient(45deg, #ffd500, #ff4c4c);
      transform: scale(1.08);
      box-shadow: 0 6px 20px rgba(255, 76, 76, 0.7);
    }

    /* View Photo Button */
    .view-btn {
      padding: 8px 18px;
      border-radius: 25px;
      border: none;
      background: linear-gradient(45deg, #ff4c4c, #ff1a75);
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 76, 76, 0.5);
    }
    .view-btn:hover {
      background: linear-gradient(45deg, #00ffd5, #0099ff);
      transform: scale(1.08);
      box-shadow: 0 6px 20px rgba(0,255,213,0.7);
    }

    /* Status styles */
    .status {
      font-weight: bold;
      padding: 6px 12px;
      border-radius: 20px;
      display: inline-block;
    }
    .status-pending {
      color: #ffcc00;
      background: rgba(255, 204, 0, 0.1);
    }
    .status-progress {
      color: #00aaff;
      background: rgba(0, 170, 255, 0.1);
    }
    .status-resolved {
      color: #00ff88;
      background: rgba(0, 255, 136, 0.1);
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 15px;
      background: rgba(0,0,0,0.7);
      font-size: 14px;
      backdrop-filter: blur(5px);
      color: #fff;
    }
  </style>
</head>
<body>
  <!-- Floating Particles -->
  <script>
    for (let i = 0; i < 400; i++) {
      let particle = document.createElement("div");
      particle.classList.add("particle");
      particle.style.left = Math.random() * 100 + "vw";
      particle.style.animationDuration = (5 + Math.random() * 20) + "s";
      particle.style.width = particle.style.height = Math.random() * 5 + "px";
      document.body.appendChild(particle);
    }
  </script>

  <!-- Navbar -->
  <header>
      <h1>🚨 Emergency Services</h1>
      <nav>
        <a href="admin.html">Home</a>
        <a href="viewreports.html">View Reports</a>
        <a href="updatestatus.html">Update Status</a>
        
        <a href="index.html">Logout</a>
      </nav>
  </header>

  <!-- Main Section -->
  <div class="container">
    <h2>📑 Accident Reports</h2>
    <table>
      <thead>
        <tr>
          <th>Report ID</th>
          <th>Full Name</th>
          <th>Date</th>
          <th>Phone Number</th>
          <th>Location</th>
          <th>Severity</th>
          <th>Vehicle</th>
          <th>Victims</th>
          <th>Description</th>
          <th>Photos</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row=$res->fetch_assoc()){ ?>
        <tr>
          <td><?php echo($row['Report_ID']); ?></td>
          <td><?php echo($row['fullname']); ?></td>
          <td><?php echo($row['date']); ?></td>
          <td><?php echo($row['Phone_Number']); ?></td>
          <td><a href="<?php echo($row['location']); ?>" target="_blank" class="location-link">📍 View Location</a></td>
          <td><?php echo($row['severity']); ?></td>
          <td><?php echo($row['vehicle']); ?></td>
          <td><?php echo($row['victims']); ?></td>
          <td><?php echo($row['description']); ?></td>
          <td>
            <form method="post" action="viewphoto.php?id=<?php echo($row['Report_ID']); ?>">
              <button class="view-btn">🖼️ View</button>
            </form>
          </td>
          <td>
            <?php
              if(strtolower($row['status']) == "pending"){
                echo '<span class="status status-pending">🕒 Pending</span>';
              } elseif(strtolower($row['status']) == "in progress"){
                echo '<span class="status status-progress">🚑 In Progress</span>';
              } elseif(strtolower($row['status']) == "resolved"){
                echo '<span class="status status-resolved">✅ Resolved</span>';
              } else {
                echo htmlspecialchars($row['status']);
              }
            ?>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <!-- Footer -->
  <footer>
    &copy; 2025 Road Accident Reporting | Emergency Dashboard
  </footer>
</body>
</html>
