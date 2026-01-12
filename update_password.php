<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Password</title>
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
  <h2>Reset Password</h2>

<?php
// $con = new mysqli("sql101.infinityfree.com","if0_39853742","Praveen7989","if0_39853742_praveen");
// if($con->connect_error){ die("DB Error: ".$con->connect_error); }

// $email = $_GET['email'] ?? '';

// if(isset($_POST['updatePass'])){
//     $email = $_POST['email'];
//     $newpass = $_POST['new_password'];
//     $cpass = $_POST['confirm_password'];

//     if($newpass === $cpass){
//         $sql = "UPDATE register SET password='$newpass' WHERE email='$email'";
//         if($con->query($sql) === TRUE){
//             echo "<script>alert('Password updated successfully!'); window.location.href='login.html';</script>";
//         } else {
//             echo "<p style='color:red;'>Error updating password.</p>";
//         }
//     } else {
//         echo "<p style='color:red;'>Passwords do not match.</p>";
//     }
// }
$email=$_GET['email'];
?>

<form method="POST" action="update_password2.php">
  <input type="hidden" name="email" value="<?php echo $email; ?>">
  New Password
  <input type="password" name="new_password" placeholder="New Password" required>
  Confirm Password
  <input type="password" name="confirm_password" placeholder="Confirm Password" required>
  <button type="submit" name="updatePass">Update Password</button>
</form>

<p><a href="login.html" style="color:#00ffb3;">Back to Login</a></p>
</div>
</body>
</html>
