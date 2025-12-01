<?php
require_once "../_config/config.php"; // Pastikan file ini ada dan koneksi $con sudah benar

if (isset($_POST['add'])) {
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama_tindakan']));
    $deskripsi = trim(mysqli_real_escape_string($con, $_POST['deskripsi_tindakan']));

    $query = "INSERT INTO tb_tindakan (nama_tindakan, deskripsi_tindakan) VALUES ('$nama', '$deskripsi')";
    if (mysqli_query($con, $query)) {
        echo "<script>
                alert('Data tindakan berhasil ditambahkan!');
                window.location='data.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan data tindakan!');
                window.location='data.php';
              </script>";
    }

} else if (isset($_POST['edit'])) {
    $id = $_POST['id_tindakan'];
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama_tindakan']));
    $deskripsi = trim(mysqli_real_escape_string($con, $_POST['deskripsi_tindakan']));

    $query = "UPDATE tb_tindakan SET 
    nama_tindakan = '$nama', 
    deskripsi_tindakan = '$deskripsi' 
    WHERE id_tindakan = '$id'";

    if (mysqli_query($con, $query)) {
        echo "<script>
                alert('Data tindakan berhasil diubah!');
                window.location='data.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengubah data tindakan!');
                window.location='data.php';
              </script>";
    }
}
?>