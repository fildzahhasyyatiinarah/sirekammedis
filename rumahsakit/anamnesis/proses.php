<?php
require_once "../_config/config.php";

if (isset($_POST['simpan'])) {
    $id_pasien = $_POST['id_pasien'];
    $keluhan_utama = $_POST['keluhan_utama'];
    $riwayat_penyakit_sekarang = $_POST['riwayat_penyakit_sekarang'];
    $alergi = $_POST['alergi'];
    $riwayat_penyakit_dahulu = $_POST['riwayat_penyakit_dahulu'];

    // Validasi input (contoh sederhana)
    if (empty($keluhan_utama) || empty($riwayat_penyakit_sekarang) || empty($alergi) || empty($riwayat_penyakit_dahulu)) {
        echo "<script>alert('Semua kolom harus diisi!'); window.location='add.php?id_pasien=$id_pasien';</script>";
    } else {
        // Menyimpan data anamnesis
        $query = "INSERT INTO tb_anamnesis (id_pasien, keluhan_utama, riwayat_penyakit_sekarang, alergi, riwayat_penyakit_dahulu) 
                  VALUES ('$id_pasien', '$keluhan_utama', '$riwayat_penyakit_sekarang', '$alergi', '$riwayat_penyakit_dahulu' )";

        $result = mysqli_query($con, $query);

        if ($result) {
            echo "<script>alert('Data anamnesis berhasil disimpan'); window.location='data.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data anamnesis'); window.location='atur_anamnesis.php?id_pasien=$id_pasien';</script>";
        }
    }
} elseif (isset($_POST['edit'])) {
    $id_anamnesis = $_POST['id_anamnesis'];
    $keluhan_utama = $_POST['keluhan_utama'];
    $riwayat_penyakit_sekarang = $_POST['riwayat_penyakit_sekarang'];
    $alergi = $_POST['alergi'];
    $riwayat_penyakit_dahulu = $_POST['riwayat_penyakit_dahulu'];

    // Validasi input (opsional, bisa ditambah)
    if (empty($keluhan_utama) || empty($riwayat_penyakit_sekarang) || empty($alergi) || empty($riwayat_penyakit_dahulu)) {
        echo "<script>alert('Semua kolom harus diisi!'); window.location='edit.php?id=$id_anamnesis';</script>";
    } else {
        $query = "UPDATE tb_anamnesis SET 
                    keluhan_utama = '$keluhan_utama',
                    riwayat_penyakit_sekarang = '$riwayat_penyakit_sekarang',
                    alergi = '$alergi',
                    riwayat_penyakit_dahulu = '$riwayat_penyakit_dahulu'
                  WHERE id_anamnesis = '$id_anamnesis'";

        $result = mysqli_query($con, $query);

        if ($result) {
            echo "<script>alert('Data anamnesis berhasil diperbarui'); window.location='data.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data anamnesis'); window.location='edit.php?id=$id_anamnesis';</script>";
        }
    }
}
