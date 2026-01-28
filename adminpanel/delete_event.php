<?php
include '../connect.php';
session_start();

$id = $_GET['id'];

$get = mysqli_query($conn, "SELECT gambar FROM event WHERE id='$id'");
$data = mysqli_fetch_assoc($get);
if (!empty($data['gambar'])) {
    $file = "../img/event/" . $data['gambar'];
    if (file_exists($file)) {
        unlink($file); 
    }
}

mysqli_query($conn, "DELETE FROM event WHERE id='$id'");

$_SESSION['success'] = "Event berhasil dihapus!";
header('Location: dashboard.php');
exit;