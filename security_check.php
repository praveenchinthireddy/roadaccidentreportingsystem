<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Security Check</title>
<style>
body { font-family:'Segoe UI',sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:black; color:white; }
.container { background:rgba(255,255,255,0.05); padding:30px; border-radius:12px; width:380px; text-align:center; }
select,input,button { width:100%; padding:10px; margin:10px 0; border-radius:8px; border:none; }
button { background:#ff4c4c; color:white; font-weight:bold; cursor:pointer; }
button:hover { background:#ff1a1a; }
</style>
</head>
<body>
<div class="container">
  <h2>Security Verification</h2>

<?php
$con = new mysqli("sql101.infinityfree.com","if0_39853742","Praveen7989","if0_39853742_praveen");
if($con->connect_error){ die("DB Error: ".$con->connect_error); }

$email = $_GET['email'] ?? '';

// if($_SERVER['REQUEST_METHOD'] === 'POST'){
//     $email = $_POST['email'];
//     $question = $_POST['security_question'];
//     $answer = trim($_POST['security_answer']);

//     $sql = "SELECT * FROM register WHERE email='$email'";
//     $res = $con->query($sql);

//     if($res->num_rows > 0){
//         $row = $res->fetch_assoc();

//         if($row['security_question'] === $question && strtolower($row['security_answer']) === strtolower($answer)){
//             header("Location: update_password.php?email=".$email);
//             exit();
//         } else {
//             echo "<p style='color:red;'>Invalid security details.</p>";
//         }
//     } else {
//         echo "<p style='color:red;'>Email not found.</p>";
//     }
// }
// ?>

<form method="POST" action="check_details.php">
  <input type="hidden" name="email" value="<?php echo $email; ?>">
  <select name="security_question" required>
<option value="pet">What is your favourite pet's name?</option>
          <option value="friend">What is your best friend's name?</option>
          <option value="school">What is your first school name?</option>
          <option value="city">Which city were you born in?</option>
  <input type="text" name="security_answer" placeholder="Enter Answer" required>
  <button type="submit">Verify</button>
</form>

<p><a href="login.html" style="color:#00ffb3;">Back to Login</a></p>
</div>
</body>
</html>
