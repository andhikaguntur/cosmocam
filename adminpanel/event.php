<?php
include '../connect.php';
session_start();

if (isset($_POST['simpan_event'])) {
    $judul = $_POST['judul_event'];
    $tanggal = $_POST['tanggal_event'];
    $deskripsi = $_POST['deskripsi_event'];

    $gambar = '';
    if (!empty($_FILES['gambar_event']['name'])) {
        // Validasi file gambar
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['gambar_event']['type'];
        $file_tmp = $_FILES['gambar_event']['tmp_name'];
        $file_name = $_FILES['gambar_event']['name'];

        // Validasi tipe file
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['success'] = "File harus berupa gambar (jpg, png, gif, webp)!";
            header('Location: dashboard.php');
            exit;
        }

        move_uploaded_file($file_tmp, "../img/event/" . $file_name);
        $gambar = $file_name;
    }

    $query = "INSERT INTO event (judul, tanggal, gambar, deskripsi) VALUES ('$judul', '$tanggal', '$gambar', '$deskripsi')";
    mysqli_query($conn, $query);

    $_SESSION['success'] = "Event berhasil ditambahkan!";
    header('Location: dashboard.php');
    exit;
}
?>