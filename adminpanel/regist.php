<?php
require('../connect.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Password dan konfirmasi password tidak sama!';
        header('Location: register.php');
        exit();
    }

    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['log'] = 'Username sudah digunakan!';
        header('Location: register.php');
        exit();
    }

    $insert_query = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";
    
    if (mysqli_query($conn, $insert_query)) {
        $_SESSION['success_login'] = 'Akun berhasil didaftarkan, silahkan login';
        header('Location: register.php');
        exit();
    } 
}
if (isset($conn)) {
    mysqli_close($conn);
}