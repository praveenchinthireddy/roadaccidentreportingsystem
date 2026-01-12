<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<style>
body { font-family:'Segoe UI',sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:black; color:white; }
.container { background:rgba(255,255,255,0.05); padding:30px; border-radius:12px; width:350px; text-align:center; }
input,button { width:100%; padding:10px; margin:10px 0; border-radius:8px; border:none; }
button { background:#ff4c4c; color:white; font-weight:bold; cursor:pointer; }
button:hover { background:#ff1a1a; }
</style>
</head>
<body>
<div class="container">
  <h2>Forgot Password</h2>
  <form method="POST">
    <input type="email" name="email" placeholder="Enter Registered Email" required>
    <button type="submit" name="checkEmail">Next</button>
  </form>
  <p><a href="login.html" style="color:#00ffb3;">Back to Login</a></p>

<?php
if(isset($_POST['checkEmail'])){
    $con = new mysqli("sql101.infinityfree.com","if0_39853742","Praveen7989","if0_39853742_praveen");
    if($con->connect_error){ die("DB Error: ".$con->connect_error); }

    $email = $_POST['email'];
    $sql = "SELECT * FROM register WHERE email='$email'";
    $res = $con->query($sql);

    if($res->num_rows > 0){
        header("Location: security_check.php?email=".$email);
        exit();
    } else {
        echo "<p style='color:red;'>Email not found. Please register first.</p>";
    }
    $con->close();
}
?>
</div>
</body>
</html>
