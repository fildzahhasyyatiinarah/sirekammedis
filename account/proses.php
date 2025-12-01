<?php
require_once "../_config/config.php";
require "../_assets/libs/vendor/autoload.php";

use Ramsey\Uuid\Uuid;

if (isset($_POST['add'])) {
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama']));
    $username = trim(mysqli_real_escape_string($con, $_POST['username']));
    $password = trim(mysqli_real_escape_string($con, $_POST['password']));
    $konfirmasi = trim(mysqli_real_escape_string($con, $_POST['konfirmasi']));
    $role_id = trim(mysqli_real_escape_string($con, $_POST['role_id']));

    // Validasi konfirmasi password
    if ($password !== $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak cocok!');window.location='add.php';</script>";
        exit;
    }

    // Validasi input kosong
    if ($nama === '' || $username === '' || $password === '' || $role_id === '') {
        echo "<script>alert('Mohon lengkapi semua field!');window.location='add.php';</script>";
        exit;
    }

    // Cek apakah username sudah ada
    $cek_username = mysqli_query($con, "SELECT * FROM tb_user WHERE username = '$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        echo "<script>alert('Username sudah digunakan, silakan pilih yang lain!');window.location='add.php';</script>";
        exit;
    }

    // Cek apakah role_id valid (ada di tabel hak_akses)
    $cek_role = mysqli_query($con, "SELECT * FROM tb_hak_akses WHERE id = '$role_id'");
    if (mysqli_num_rows($cek_role) == 0) {
        echo "<script>alert('Role tidak valid!');window.location='add.php';</script>";
        exit;
    }

    // Hash password
    $password_sha1 = sha1($password);

    // Simpan data
    $query = "INSERT INTO tb_user (nama_user, username, password, role_id) 
              VALUES ('$nama', '$username', '$password_sha1', '$role_id')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Data berhasil ditambahkan');window.location='data.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');window.location='add.php';</script>";
    }

} else if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama']));
    $username = trim(mysqli_real_escape_string($con, $_POST['username']));
    $role_id = trim(mysqli_real_escape_string($con, $_POST['role_id']));

    // Cek apakah username baru digunakan oleh pengguna lain
    $cek_username = mysqli_query($con, "SELECT * FROM tb_user WHERE username = '$username' AND id_user != '$id'");
    if (mysqli_num_rows($cek_username) > 0) {
        echo "<script>alert('Username sudah digunakan oleh pengguna lain!');window.location='data.php';</script>";
        exit;
    }

    // Cek apakah role_id valid (ada di tabel hak_akses)
    $cek_role = mysqli_query($con, "SELECT * FROM tb_hak_akses WHERE id = '$role_id'");
    if (mysqli_num_rows($cek_role) == 0) {
        echo "<script>alert('Role tidak valid!');window.location='data.php';</script>";
        exit;
    }

    $query = "UPDATE tb_user SET 
                nama_user = '$nama', 
                username = '$username', 
                role_id = '$role_id' 
              WHERE id_user = '$id'";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Data berhasil diubah');window.location='data.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data');window.location='data.php';</script>";
    }
}
?>