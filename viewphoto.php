<?php
$id=$_GET['id'];

$servername = "sql101.infinityfree.com";
$username = "if0_39853742";
$password = "Praveen7989";
$database = "if0_39853742_praveen";

$con = new mysqli($servername, $username, $password, $database);



$sql = "SELECT photos FROM reportnow WHERE Report_ID='$id'";
$result = $con->query($sql);

while ($row = $result->fetch_assoc()) {
    echo '<img src="data:image/jpeg;base64,' . base64_encode($row['photos']) . '" width="200" style="margin:10px;">';
}

$con->close();


 ?>