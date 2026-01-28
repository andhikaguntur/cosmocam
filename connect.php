<?php
  $hostname = "localhost"; 
  $username = "root"; 
  $password = ""; 
  $database = "cosmodb"; 

  $conn = new mysqli($hostname, $username, $password, $database);
  if($conn->connect_error){
    die('Maaf koneksi gagal: ' . $conn->connect_error);
} 
?>