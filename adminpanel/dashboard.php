<!doctype html>

<?php

include '../connect.php';

session_start();
if (!isset($_SESSION['username'])) {
  header('location: ../index.php');
}
?>

<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cosmocam Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <link rel="icon" type="image/png" href="../img/cosmocam.png">

</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid w-75">
      <a class="navbar-brand" href="#">Dashboard Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="ms-auto">
          <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container w-75 mt-3">
    <?php
    if (isset($_SESSION['success'])) {
      echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
      unset($_SESSION['success']);
    } ?>

<div class="alert alert-info mb-4">
  Selamat datang, <strong><?= $_SESSION['username']; ?></strong> di Dashboard Admin Cosmocam!
</div>

<h2 class="my-4">Kelola Event</h2>

    <!-- Modal Tambah Event -->
    <div class="modal fade" id="modalTambahEvent" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalTambahEventLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="modalTambahEventLabel">Form Tambah Event</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="event.php" method="post" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="mb-3">
                <label for="judul_event" class="form-label">Judul Event</label>
                <input type="text" class="form-control" id="judul_event" name="judul_event" required>
              </div>
              <div class="mb-3">
                <label for="tanggal_event" class="form-label">Tanggal Event</label>
                <input type="date" class="form-control" id="tanggal_event" name="tanggal_event" required>
              </div>
              <div class="mb-3">
                <label for="gambar_event" class="form-label">Gambar Event</label>
                <input class="form-control" type="file" id="gambar_event" name="gambar_event" accept="image/*">
              </div>
              <div class="mb-3">
                <label for="deskripsi_event" class="form-label">Deskripsi Event</label>
                <textarea class="form-control" id="deskripsi_event" name="deskripsi_event" rows="3" required></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" name="simpan_event">Simpan Event</button>
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Keluar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <button type="button" class="btn btn-success my-3" data-bs-toggle="modal" data-bs-target="#modalTambahEvent">
      Tambah Event
    </button>

    <!-- Table tambah event -->
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Tanggal</th>
          <th>Gambar</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = mysqli_query($conn, "SELECT * FROM event ORDER BY tanggal DESC");
        while ($result = mysqli_fetch_assoc($sql)) {
        ?>
          <tr>
            <td><?= $result['judul']; ?></td>
            <td><?= $result['tanggal']; ?></td>
            <td>
              <?php if (!empty($result['gambar'])): ?>
                <img src="../img/event/<?= $result['gambar']; ?>" width="100">
              <?php else: ?>
                <span class="text-muted">Tidak ada gambar</span>
              <?php endif; ?>
            </td>
            <td><?= $result['deskripsi']; ?></td>
            <td>
              <a href="delete_event.php?id=<?= $result['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus event ini?')">Hapus</a>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>

  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>