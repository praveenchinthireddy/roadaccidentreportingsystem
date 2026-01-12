<?php 
$reportid=$_POST['report_id'];
$status=$_POST['status'];
$servername="sql101.infinityfree.com";
$username="if0_39853742";
$password="Praveen7989";
$database="if0_39853742_praveen";
$con=new mysqli($servername,$username,$password,$database);
$sql="update reportnow set status='$status' where Report_ID='$reportid'";
$res=$con->query($sql);
if($res)
{

    echo("updated");
}else{
    echo("not updated");
}
 
 ?>