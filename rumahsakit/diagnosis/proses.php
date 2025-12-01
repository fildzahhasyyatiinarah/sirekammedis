<?php
require_once "../_config/config.php"; // Pastikan file ini ada dan koneksi $con sudah benar

if (isset($_POST['add'])) {
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama_diagnosis']));
    $deskripsi = trim(mysqli_real_escape_string($con, $_POST['deskripsi_diagnosis']));

    $query = "INSERT INTO diagnosis (nama_diagnosis, deskripsi_diagnosis) VALUES ('$nama', '$deskripsi')";
    if (mysqli_query($con, $query)) {
        echo "<script>
                alert('Data diagnosis berhasil ditambahkan!');
                window.location='data.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan data diagnosis!');
                window.location='data.php';
              </script>";
    }

} else if (isset($_POST['edit'])) {
    $id = $_POST['id_diagnosis'];
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama_diagnosis']));
    $deskripsi = trim(mysqli_real_escape_string($con, $_POST['deskripsi_diagnosis']));

    $query = "UPDATE diagnosis SET 
                nama_diagnosis = '$nama', 
                deskripsi_diagnosis = '$deskripsi' 
              WHERE id_diagnosis = '$id'";

    if (mysqli_query($con, $query)) {
        echo "<script>
                alert('Data diagnosis berhasil diubah!');
                window.location='data.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengubah data diagnosis!');
                window.location='data.php';
              </script>";
    }
}
?>