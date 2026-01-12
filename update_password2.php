<?php
$servername = "sql101.infinityfree.com";
$username   = "if0_39853742";
$password   = "Praveen7989";
$database   = "if0_39853742_praveen";

// Connect to DB
$con = new mysqli($servername, $username, $password, $database);
if($con->connect_error){
    die("<script>alert('Connection failed: ".$con->connect_error."'); </script>");
}

// Get data from POST or GET
$email = $_POST['email'];
$new_pass = $_POST['new_password'] ?? '';
$cpass    = $_POST['confirm_password'] ?? '';

// Validate input
if(empty($email) || empty($new_pass) || empty($cpass)){
    echo "<script>alert('All fields are required.'); window.history.back();</script>";
    exit;
}

// Check if passwords match
if($new_pass !== $cpass){
    echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
    exit;
}

// Check if email exists


// if(!$result || $result->num_rows === 0){
//     echo "<script>alert('Email does not exist.'); window.history.back();</script>";
//     exit;
// }

// Update password (plain text as per your request)
$update_sql = "UPDATE register SET password1='$new_pass' WHERE email='$email'";
if($con->query($update_sql) === TRUE){
    echo "<script>alert('Password updated successfully! Please login.'); window.location.href='login.html';</script>";
} else {
    echo "<script>alert('Error updating password: ".$con->error."'); window.history.back();</script>";
}

$con->close();
?>
