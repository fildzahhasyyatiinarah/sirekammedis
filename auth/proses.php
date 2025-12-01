<?php
require_once "../_config/config.php";

if (isset($_POST['register'])) { // Cek apakah tombol 'register' diklik
    // Ambil dan sanitasi data
    $username = trim(mysqli_real_escape_string($con, $_POST['username']));
    $password = trim($_POST['password']);
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama']));
    
    // Ambil role_id untuk pasien
    $role_query = mysqli_query($con, "SELECT id FROM tb_hak_akses WHERE nama_hak_akses = 'pasien' LIMIT 1");
    if ($role_query && mysqli_num_rows($role_query) > 0) {
        $role = mysqli_fetch_assoc($role_query);
        $role_id = $role['id'];
    } else {
        // Jika role 'pasien' tidak ditemukan, tampilkan error atau set role_id default
        echo "<script>alert('Role pasien tidak ditemukan!');window.location='" . base_url('register.php') . "';</script>";
        exit;
    }

    // Validasi input
    if (empty($username) || empty($password) || empty($nama)) {
        echo "<script>alert('Semua field harus diisi!');window.location='" . base_url('register.php') . "';</script>";
        exit;
    }

    // Cek apakah username sudah ada
    $cek_user = mysqli_query($con, "SELECT * FROM tb_user WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah digunakan!');window.location='" . base_url('register.php') . "';</script>";
    } else {
        // Hash password menggunakan sha1()
        $hashed_password = sha1($password);

        // Insert data user baru dengan role_id
        $query = "INSERT INTO tb_user (username, password, nama_user, role_id) 
                  VALUES ('$username', '$hashed_password', '$nama', '$role_id')";
        if (mysqli_query($con, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.');window.location='" . base_url('auth/login.php') . "';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan. Silakan coba lagi.');window.location='" . base_url('register.php') . "';</script>";
        }
    }
} else {
    echo "<script>alert('Metode permintaan tidak diperbolehkan');window.location='" . base_url() . "';</script>";
}
?>
