<?php
$servername = "sql101.infinityfree.com";
$username   = "if0_39853742";
$password   = "Praveen7989";
$database   = "if0_39853742_praveen";

$Phone_Number = $_POST['Phone_Number'];
$location     = $_POST['location'];
$severity     = $_POST['severity'];
$vehicle      = $_POST['vehicle'];
$victims      = $_POST['victims'];
$description  = $_POST['description'];
$fullname     = $_POST['fullname'];

// Connect to DB
$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$status = "Pending";
$report_id = null; // Will hold inserted ID

if (isset($_FILES['accident_photos'])) {
    $files = $_FILES['accident_photos'];

    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] === UPLOAD_ERR_OK) {
            $tmpName = $files['tmp_name'][$i];

            // Read file as binary
            $imageData = addslashes(file_get_contents($tmpName));

            // Insert into DB
            $sql = "INSERT INTO reportnow 
                    (photos,victims,location,severity,vehicle,description,status,fullname,Phone_Number) 
                    VALUES 
                    ('$imageData','$victims','$location','$severity','$vehicle','$description','$status','$fullname','$Phone_Number')";

            if ($con->query($sql)) {
                // ✅ Get last inserted report_id
                $report_id = $con->insert_id;
            } else {
                echo "Error: " . $con->error . "<br>";
            }
        }
    }
}

// Show confirmation page
if ($report_id) {
    echo "
    <html>
    <head>
        <title>Report Submitted</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Poppins', sans-serif;
            }
            body {
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                background: linear-gradient(135deg, #1e3c72, #2a5298);
                overflow: hidden;
                color: #000000;
            }
            /* Animated background bubbles */
            .bubbles {
                position: absolute;
                width: 100%;
                height: 100%;
                z-index: 0;
                overflow: hidden;
                top: 0;
                left: 0;
            }
            .bubbles span {
                position: absolute;
                bottom: -150px;
                width: 40px;
                height: 40px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                animation: rise 20s infinite ease-in;
            }
            .bubbles span:nth-child(1) { left: 10%; width: 60px; height: 60px; animation-duration: 25s; }
            .bubbles span:nth-child(2) { left: 20%; animation-duration: 18s; }
            .bubbles span:nth-child(3) { left: 35%; width: 80px; height: 80px; animation-duration: 28s; }
            .bubbles span:nth-child(4) { left: 50%; animation-duration: 22s; }
            .bubbles span:nth-child(5) { left: 65%; width: 50px; height: 50px; animation-duration: 20s; }
            .bubbles span:nth-child(6) { left: 80%; animation-duration: 26s; }
            .bubbles span:nth-child(7) { left: 90%; width: 70px; height: 70px; animation-duration: 30s; }

            @keyframes rise {
                0% { transform: translateY(0) scale(1); opacity: 0; }
                50% { opacity: 1; }
                100% { transform: translateY(-1000px) scale(1.2); opacity: 0; }
            }

            .box {
                position: relative;
                z-index: 1;
                background: rgba(255,255,255,0.1);
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.3);
                text-align: center;
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255,255,255,0.2);
                animation: fadeIn 1.2s ease-in-out;
            }
            h2 {
                color: #00ff99;
                margin-bottom: 20px;
            }
            p {
                font-size: 18px;
                margin: 8px 0;
                color: #fff;
            }
            a {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 25px;
                background: #00ff99;
                color: #000;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
                transition: 0.3s;
            }
            a:hover {
                background: #fff;
                color: #000;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            a {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 30px;
    background: linear-gradient(45deg, #00ff99, #00ccff, #ff00cc, #ff9900);
    background-size: 400% 400%;
    color: #fff;
    text-decoration: none;
    border-radius: 50px;
    font-weight: bold;
    font-size: 18px;
    letter-spacing: 1px;
    box-shadow: 0 0 15px rgba(0,255,153,0.6), 0 0 25px rgba(0,204,255,0.6);
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease-in-out;
    animation: glitter 6s ease infinite;
}

a:hover {
    transform: scale(1.08);
    box-shadow: 0 0 20px rgba(255,255,255,0.9), 0 0 40px rgba(0,204,255,1);
}

@keyframes glitter {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

        </style>
    </head>
    <body>
        <div class='bubbles'>
            <span></span><span></span><span></span>
            <span></span><span></span><span></span>
            <span></span>
        </div>

        <div class='box'>
            <h2>✅ Report Submitted Successfully!</h2>
            <p><strong>Report ID:</strong> $report_id</p>
            <p><strong>Name:</strong> $fullname</p>
            <p><strong>Phone Number:</strong> $Phone_Number</p>
            <p><strong>Status:</strong> $status</p>
            <a href='home.html'>🏠 Go Back to Home</a>
        </div>
    </body>
    </html>";
} else {
    echo "No files uploaded or something went wrong.";
}

$con->close();
?>
