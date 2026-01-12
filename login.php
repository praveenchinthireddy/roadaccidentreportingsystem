<?php
$email = $_POST['email'];
$password1 = $_POST['password1'];
$c = 0;

$servername = "sql101.infinityfree.com";
$username = "if0_39853742";
$password = "Praveen7989";
$database = "if0_39853742_praveen";

$con = new mysqli($servername, $username, $password, $database);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Select user details
$sql = "SELECT email, password1 FROM register";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        if ($row['email'] == $email && $row['password1'] == $password1) {
            $c = 1;
            break;
        }
    }
}

if ($c == 1) {
    // ✅ Define admin email(s)
    $adminEmails = ["praveen@gmail.com", "deepikabathula36@gmail.com", "saireddyatla311@gmail.com"]; 

    if (in_array($email, $adminEmails)) {
        // Redirect to admin dashboard
        header("Location: admin.html");
        exit();
    } else {
        // Redirect to user home page
        header("Location: home.html");
        exit();
    }
} else {
    echo "<body bgcolor='blue'><center><h1>Invalid email or password</h1></center></body>";
}

$con->close();
?>
