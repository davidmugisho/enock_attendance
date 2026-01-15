<?php
$server_name = "localhost";
$user_name = "root";
$password = "";
$dab_name= "enock_db";      

try {
  $conn = new PDO("mysql:host=$server_name;dbname=$dab_name", $user_name, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>