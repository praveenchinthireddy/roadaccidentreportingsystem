<?php
$con = new mysqli("sql101.infinityfree.com","if0_39853742","Praveen7989","if0_39853742_praveen");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$email   = $_POST['email'];
$question = $_POST['security_question'];
$answer   = $_POST['security_answer'];

$sql = "SELECT security_question, security_answer FROM register WHERE email='$email'";
$res = $con->query($sql);
// echo($sql);
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();

    if ($question === $row['security_question'] && strtolower(trim($answer)) === strtolower(trim($row['security_answer']))) {
        header("Location: update_password.php?email=$email");
        exit();
    } else {
        echo "<script>alert('Invalid security details'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Email not found in database'); window.history.back();</script>";
}

$con->close();
?>
