<?php
require_once "../_config/config.php";
require "../_assets/libs/vendor/autoload.php";

use Ramsey\Uuid\Uuid;

if (isset($_POST['add'])) {
    $uuid = Uuid::uuid4()->toString();
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama']));
    $ket = trim(mysqli_real_escape_string($con, $_POST['ket']));
    $stok = intval($_POST['stok']); // Menyimpan stok

    // Masukkan data obat beserta stok ke database
    if (mysqli_query($con, "INSERT INTO tb_obat (id_obat, nama_obat, ket_obat, stok) VALUES('$uuid', '$nama', '$ket', '$stok')")) {
        echo "<script>alert('Data obat berhasil ditambahkan!'); window.location='data.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data obat. Silakan coba lagi.'); window.location='data.php';</script>";
    }
}
else if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = trim(mysqli_real_escape_string($con, $_POST['nama']));
    $ket = trim(mysqli_real_escape_string($con, $_POST['ket']));
    $stok = intval($_POST['stok']); // Ambil nilai stok yang diedit

    // Update data obat, termasuk stok
    if (mysqli_query($con, "UPDATE tb_obat SET nama_obat = '$nama', ket_obat = '$ket', stok = '$stok' WHERE id_obat = '$id'")) {
        echo "<script>alert('Data obat berhasil diperbarui!'); window.location='data.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data obat. Silakan coba lagi.'); window.location='data.php';</script>";
    }
}
?>
