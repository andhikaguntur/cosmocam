<?php
session_start();
$_SESSION['logout_success'] = "Berhasil Logout"; 
unset($_SESSION['username']); 
header('location: ../index.php');
exit();
?>