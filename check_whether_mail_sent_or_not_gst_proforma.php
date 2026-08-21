<?php


/*$con = mysql_connect("216.69.181.87","srisiddh_srisidd","Srisiddh!5@4#3$2%1^");
mysql_select_db("srisiddh_admin1",$con);*/
// Create connection
//$conn = mysqli_connect("localhost","root","","siddha");

//$id1 = $_POST['val'];
$id=$_POST['val1'];

$conn = mysqli_connect("localhost","pragnyacloplus","vHjy91$3","bheruerp");

//$conn = mysqli_connect("localhost","root","","admin_deltonaircontrol_pneumaticsmart");

$result = $conn->query("select * from `gst_proforma_mails` WHERE `id` = '$id'");

$row = $result->fetch_assoc();

echo $row['send_status'];


$conn->close();	
			
			
			
			


?>