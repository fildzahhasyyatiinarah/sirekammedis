<?php
require_once "../_config/config.php"; // Pastikan file ini ada dan koneksi $con sudah benar

if (isset($_POST['add'])) {
    $nama = trim(mysqli_real_escape_string($con, $_POST['jenis_terapi']));
    $deskripsi = trim(mysqli_real_escape_string($con, $_POST['deskripsi_terapi']));

    $query = "INSERT INTO tb_jenis_terapi (jenis_terapi, deskripsi_terapi) VALUES ('$nama', '$deskripsi')";
    if (mysqli_query($con, $query)) {
        echo "<script>
                alert('Data jenis terapi berhasil ditambahkan!');
                window.location='data.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan data jenis terapi!');
                window.location='data.php';
              </script>";
    }

} else if (isset($_POST['edit'])) {
    $id = $_POST['id_jenis_terapi'];
    $nama = trim(mysqli_real_escape_string($con, $_POST['jenis_terapi']));
    $deskripsi = trim(mysqli_real_escape_string($con, $_POST['deskripsi_terapi']));

    $query = "UPDATE tb_jenis_terapi SET 
                jenis_terapi = '$nama', 
                deskripsi_terapi = '$deskripsi' 
              WHERE id_jenis_terapi = '$id'";

    if (mysqli_query($con, $query)) {
        echo "<script>
                alert('Data jenis terapi berhasil diubah!');
                window.location='data.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengubah data jenis terapi!');
                window.location='data.php';
              </script>";
    }
}
?>