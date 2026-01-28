<?php
require('../connect.php');
    session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username = '$username'";
    $sql = mysqli_query($conn,$query);
    $result = mysqli_fetch_assoc($sql);


    if ($result) {
        if ($password == $result['password']) {
            $_SESSION['username'] = $username;
            header('Location: dashboard.php');
        } else {
         $_SESSION['login_error'] = true;
         header('Location: loginpage.php');
    }
    } else {
         $_SESSION['login_error'] = true;
         header('Location: loginpage.php');
    }
}
?>