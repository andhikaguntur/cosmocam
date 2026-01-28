<!doctype html>

<?php
session_start();
if (isset($_SESSION['username'])) {
  header('Location: dashboard.php');
}
?>

<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      justify-content: center;
      align-items: center;
    }


    .card-title img {
      width: 12rem;
    }

    .card {
      width: 25rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .form-control {
      margin-bottom: 1rem;
    }

    p {
      text-align: center;
      margin-bottom: 30px;
    }
  </style>
  <link rel="icon" type="image/png" href="../img/cosmocam.png">

</head>
<body>
  <div class="card">
    <div class="card-body p-4">
      <h5 class="card-title mb-4 text-center"><img src="../img/cosmocam2.png" alt=""></h5>
      <form action="login.php" method="post">
      
        <?php
        if (isset($_SESSION['login_error'])) {
        ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> Username atau password salah!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php
          session_unset();
        }
        ?>
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Login</button>
      </form>
    </div>
    <p>Belum punya akun? <a href="register.php">register</a> di sini</p>
    <p>Kembali ke <a href="../index.php">home</a></p>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>