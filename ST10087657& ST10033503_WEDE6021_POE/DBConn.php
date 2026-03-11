<?php
$dbName = "if0_41361406_TwiceAsBooks";
$server = "sql100.infinityfree.com";
$username = "if0_41361406";
$password = "YOUR_CPANEL_PASSWORD";
$conn = @mysqli_connect($server,$username,$password,$dbName);
if($conn->connect_error)
{
die("Connection failed:".$conn->connect_error);

}
?>