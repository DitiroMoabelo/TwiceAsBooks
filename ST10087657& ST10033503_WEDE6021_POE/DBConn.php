<?php
$dbName = "bookstore";
$server = "localhost";
$username = "root";
$password ="";
$conn = @mysqli_connect($server,$username,$password,$dbName);
if($conn->connect_error)
{
die("Connection failed:".$conn->connect_error);

}
?>