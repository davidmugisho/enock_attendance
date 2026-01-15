<?php
$server_name = "localhost";
$user_name = "enock_user";    // Changed from 'root'
$password = "enock123";       // Changed from empty
$dab_name= "enock_db";        // Same database
try {
  $conn = new PDO("mysql:host=$server_name;dbname=$dab_name", $user_name, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>











