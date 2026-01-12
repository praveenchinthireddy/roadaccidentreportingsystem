<?php
$servername = "sql101.infinityfree.com";
$username   = "if0_39853742";
$password   = "Praveen7989";
$database   = "if0_39853742_praveen";

// Create connection
$con = new mysqli($servername, $username, $password, $database);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Get values from form
$fullname = $_POST['fullname'];
$email    = $_POST['email'];
$password1 = $_POST['password1'];
$question = $_POST['security_question'];
$answer   = $_POST['security_answer'];

// Insert query
$sql = "INSERT INTO register (fullname, email, password1, security_question, security_answer) 
        VALUES ('$fullname', '$email', '$password1', '$question', '$answer')";

if ($con->query($sql) === TRUE) {
    echo "<script>alert('✅ Registration Successful!'); window.location='login.html';</script>";
} else {
    echo "❌ Error: " . $con->error;
}

$con->close();
?>
