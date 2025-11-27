<?php
require 'koneksi.php';

// Insert Data
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $query = "INSERT INTO tamu(nama, email, komentar) VALUES('$nama', '$email', '$komentar')";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php?status=berhasil");
        exit();
    } else {
        echo "Gagal menyimpan data!";
    }
}

// Update Data (Edit)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $query = "UPDATE tamu SET nama='$nama', email='$email', komentar='$komentar' WHERE id='$id'";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data!";
    }
}

// Delete Data (Hapus)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $query = "DELETE FROM tamu WHERE id='$id'";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php");
    } else {
        echo "Gagal menghapus data!";
    }
}

// kembali ke index
if (!isset($_POST['submit']) && !isset($_POST['update']) && !isset($_GET['delete'])) {
    header("Location: index.php");
    exit();
}
?>
