<!doctype html>
<?php
session_start();
if (isset($_SESSION['username'])) {
  header('Location: dashboard.php');
  exit();
}
?>

<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      justify-content: center;
      align-items: center;
    }

    .card {
      width: 28rem;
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
      <h5 class="card-title mb-4 text-center">Register</h5>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>Error!</strong> <?= $_SESSION['error'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['log'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>Gagal!</strong> Username sudah terdaftar, <a href="loginpage.php">coba login.</a>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['log']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['success_login'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          Akun <strong>berhasil</strong> terdaftar, <a href="loginpage.php">coba login.</a>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_login']); ?>
      <?php endif; ?>


      <form action="regist.php" method="post">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-4">
          <label for="confirm_password" class="form-label">Konfirmasi Password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Submit</button>
      </form>
    </div>
    <p>Kembali ke <a href="loginpage.php">login</a>?</p>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>