<?php 
$reportid = $_GET['report_id'];

$servername="sql101.infinityfree.com";
$username="if0_39853742";
$password="Praveen7989";
$database="if0_39853742_praveen";
$con=new mysqli($servername,$username,$password,$database);

$sql="SELECT * FROM reportnow WHERE Report_ID='$reportid'";
$res=$con->query($sql);
$row=$res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accident Report Details</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: #fff;
      text-align: center;
      overflow-x: hidden;
    }

    /* Animated Gradient Background */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(-45deg, #000000, #000000ff, #000000ff, #000000);
      background-size: 400% 400%;
      animation: gradientMove 12s ease infinite;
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
      background: rgba(255, 255, 255, 0.8);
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

    /* Container */
    .container {
      max-width: 1400px;
      margin: 80px auto;
      padding: 25px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.7);
      animation: fadeIn 1.5s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      margin-bottom: 20px;
      color: #00ffd5;
      text-shadow: 0 0 12px rgba(0,255,213,0.8);
    }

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
      background: rgba(255, 76, 76, 0.9);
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
    tbody tr:hover {
      background: rgba(255,255,255,0.08);
    }

    /* Stylish Buttons */
    .btn {
      display: inline-block;
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn-location {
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
    .btn-location:hover {
      background: linear-gradient(45deg, #ffd500, #ff4c4c);
      transform: scale(1.08);
      box-shadow: 0 6px 20px rgba(255, 76, 76, 0.7);
    }
    .btn-photo {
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
    .btn-photo:hover {
       background: linear-gradient(45deg, #00ffd5, #0099ff);
      transform: scale(1.08);
      box-shadow: 0 6px 20px rgba(0,255,213,0.7);
    }

    /* Status Badge */
    .status {
     font-weight: bold;
      padding: 6px 12px;
      border-radius: 20px;
      display: inline-block;
    }
    .pending {color: #ffcc00;
      background: rgba(255, 204, 0, 0.1); }
    .inprogress { color: #00aaff;
      background: rgba(0, 170, 255, 0.1); }
    .resolved { color: #00ff88;
      background: rgba(0, 255, 136, 0.1); }

    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 10px;
      font-size: 14px;
      color: #bbb;
      background: rgba(0, 0, 0, 0.5);
      text-align: center;
      backdrop-filter: blur(6px);
    }
  </style>
</head>
<body>

<!-- Floating particles -->
<script>
  for (let i = 0; i < 200; i++) {
    let particle = document.createElement("div");
    particle.classList.add("particle");
    particle.style.left = Math.random() * 100 + "vw";
    particle.style.animationDuration = (5 + Math.random() * 15) + "s";
    particle.style.width = particle.style.height = Math.random() * 5 + "px";
    document.body.appendChild(particle);
  }
</script>

<div class="container">
  <h2>📑 Accident Report Details</h2>

  <?php if($res && $row): ?>
  <?php 
    $status = strtolower($row['status']);
    $statusDisplay = "";
    if($status == "pending") $statusDisplay = "<span class='status pending'>🕒 Pending</span>";
    elseif($status == "in progress") $statusDisplay = "<span class='status inprogress'>🚑 In Progress</span>";
    elseif($status == "resolved") $statusDisplay = "<span class='status resolved'>✅ Resolved</span>";
    else $statusDisplay = "<span class='status'>".$row['status']."</span>";
  ?>
  <table>
    <thead>
      <tr>
        <th>Report ID</th>
        <th>Full Name</th>
        <th>Date</th>
        <th>Phone_Number</th>
        <th>Location</th>
        <th>Severity</th>
        <th>Vehicle</th>
        <th>Victims</th>
        <th>Description</th>
        <th>Photo</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><?php echo($row['Report_ID']); ?></td>
        <td><?php echo($row['fullname']); ?></td>
        <td><?php echo($row['date']); ?></td>
        <td><?php echo($row['Phone_Number']); ?></td>
        <td><a class="btn btn-location" href="<?php echo($row['location']); ?>" target="_blank">📍 View Location</a></td>
        <td><?php echo($row['severity']); ?></td>
        <td><?php echo($row['vehicle']); ?></td>
        <td><?php echo($row['victims']); ?></td>
        <td><?php echo($row['description']); ?></td>
        <td><a class="btn btn-photo" href="viewphoto.php?id=<?php echo($reportid); ?>">🖼️ View Photo</a></td>
        <td><?php echo $statusDisplay; ?></td>
      </tr>
    </tbody>
  </table>
  <?php else: ?>
    <p style="color:#ff4c4c; font-weight:bold;">❌ Report not found or not updated.</p>
  <?php endif; ?>
</div>

<footer>
  &copy; 2025 Road Accident Reporting | Safety First
</footer>

</body>
</html>
