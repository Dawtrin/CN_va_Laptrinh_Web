<?php
$server = $_SERVER['SERVER_NAME']; 
$user = "root";
$pass = ""; 
$db = "udn"; 

$con = mysqli_connect($server, $user, $pass, $db);

if (!$con) {
 
  die("Kết nối CSDL thất bại: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");
?>