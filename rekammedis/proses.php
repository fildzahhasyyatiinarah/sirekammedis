<?php
require_once "../_config/config.php";
require "../_assets/libs/vendor/autoload.php";

use Ramsey\Uuid\Uuid;
if (isset($_POST['add'])) {
    $uuid = Uuid::uuid4()->toString();
    $tgl = trim(mysqli_real_escape_string($con, $_POST['tgl']));
    $poli = trim(mysqli_real_escape_string($con, $_POST['poli']));
    $pasien = trim(mysqli_real_escape_string($con, $_POST['pasien']));
    $keluhan = trim(mysqli_real_escape_string($con, $_POST['keluhan']));
    $dokter = trim(mysqli_real_escape_string($con, $_POST['dokter']));
    $diagnosis = isset($_POST['diagnosis']) ? trim(mysqli_real_escape_string($con, $_POST['diagnosis'])) : null; // Handle undefined key
    $tindakan = isset($_POST['tindakan']) ? trim(mysqli_real_escape_string($con, $_POST['tindakan'])) : null; // Handle undefined key
    $id_jenis_terapi = isset($_POST['id_jenis_terapi']) ? trim(mysqli_real_escape_string($con, $_POST['id_jenis_terapi'])) : null; // Handle undefined key
    $jadwal = isset($_POST['jadwal']) ? trim(mysqli_real_escape_string($con, $_POST['jadwal'])) : null; // Handle undefined key

    // Cek apakah semua nilai yang diperlukan ada
    if (is_null($diagnosis) || is_null($tindakan) || is_null($id_jenis_terapi) || is_null($jadwal)) {
        echo "<script>alert('Semua field harus diisi.'); window.history.back();</script>";
        exit;
    }

    // Cek apakah jadwal dan dokter yang sama sudah ada
    $check_jadwal = mysqli_query($con, "SELECT * FROM tb_rekammedis WHERE id_dokter = '$dokter' AND jadwal = '$jadwal'");
    if (mysqli_num_rows($check_jadwal) > 0) {
        echo "<script>alert('Ada jadwal lain yang bertabrakan dengan dokter ini. Silakan pilih jadwal lain.'); window.history.back();</script>";
        exit;
    }

    // Insert ke tb_rekammedis
    mysqli_query($con, "INSERT INTO tb_rekammedis (
        id_rm, tgl_periksa, id_poli, id_pasien, keluhan, id_dokter, id_diagnosis, id_tindakan, id_terapi, jadwal
    ) VALUES (
        '$uuid', '$tgl', '$poli', '$pasien', '$keluhan', '$dokter',
        " . ($diagnosis ? "'$diagnosis'" : "NULL") . ",
        " . ($tindakan ? "'$tindakan'" : "NULL") . ",
        " . ($id_jenis_terapi ? "'$id_jenis_terapi'" : "NULL") . ",
        " . ($jadwal ? "'$jadwal'" : "NULL") . "
    )") or die(mysqli_error($con));


    // Cek dan input obat
    if (isset($_POST['obat']) && is_array($_POST['obat'])) {
        foreach ($_POST['obat'] as $obat_id) {
            $obat_id = mysqli_real_escape_string($con, $obat_id);

            // Ambil stok obat dari tb_obat
            $stok_query = mysqli_query($con, "SELECT stok FROM tb_obat WHERE id_obat = '$obat_id'");
            $stok_data = mysqli_fetch_assoc($stok_query);

            // Cek apakah stok obat 0
            if ($stok_data['stok'] == 0) {
                echo "<script>alert('Obat dengan ID $obat_id sudah habis. Silakan pilih obat lain.'); window.history.back();</script>";
                exit;
            }

            // Jika stok obat cukup, lanjutkan penyimpanan
            mysqli_query($con, "INSERT INTO tb_rm_obat (id, id_rm, id_obat) VALUES('', '$uuid', '$obat_id')") or die(mysqli_error($con));

            // Kurangi stok obat di tb_obat
            $new_stok = $stok_data['stok'] - 1; // Mengurangi stok 1 per obat yang dipilih
            mysqli_query($con, "UPDATE tb_obat SET stok = '$new_stok' WHERE id_obat = '$obat_id'") or die(mysqli_error($con));
        }
    }

    echo "<script>alert('Data berhasil ditambahkan'); window.location='data.php';</script>";

} else if (isset($_POST['edit'])) {
    $id = $_POST['id'];

    // Ambil data diagnosis
    if (isset($_POST['diagnosis'])) {
        $diagnosis = trim(mysqli_real_escape_string($con, $_POST['diagnosis']));
        $check_diagnosis = mysqli_query($con, "SELECT id_diagnosis FROM diagnosis WHERE id_diagnosis = '$diagnosis'");
        if (mysqli_num_rows($check_diagnosis) == 0) {
            echo "<script>alert('ID Diagnosis tidak valid!'); window.history.back();</script>";
            exit;
        }
    } else {
        $get_current = mysqli_query($con, "SELECT id_diagnosis FROM tb_rekammedis WHERE id_rm = '$id'");
        $current_data = mysqli_fetch_assoc($get_current);
        $diagnosis = $current_data['id_diagnosis'];
    }

    // Ambil data tindakan
    if (isset($_POST['tindakan'])) {
        $tindakan = trim(mysqli_real_escape_string($con, $_POST['tindakan']));
        $check_tindakan = mysqli_query($con, "SELECT id_tindakan FROM tb_tindakan WHERE id_tindakan = '$tindakan'");
        if (mysqli_num_rows($check_tindakan) == 0) {
            echo "<script>alert('ID Tindakan tidak valid!'); window.history.back();</script>";
            exit;
        }
    } else {
        $get_current = mysqli_query($con, "SELECT id_tindakan FROM tb_rekammedis WHERE id_rm = '$id'");
        $current_data = mysqli_fetch_assoc($get_current);
        $tindakan = $current_data['id_tindakan'];
    }

    // Ambil data terapi
    if (isset($_POST['id_jenis_terapi'])) {
        $id_jenis_terapi = trim(mysqli_real_escape_string($con, $_POST['id_jenis_terapi']));
        $check_terapi = mysqli_query($con, "SELECT id_jenis_terapi FROM tb_jenis_terapi WHERE id_jenis_terapi = '$id_jenis_terapi'");
        if (mysqli_num_rows($check_terapi) == 0) {
            echo "<script>alert('ID Terapi tidak valid!'); window.history.back();</script>";
            exit;
        }
    } else {
        $get_current = mysqli_query($con, "SELECT id_terapi FROM tb_rekammedis WHERE id_rm = '$id'");
        $current_data = mysqli_fetch_assoc($get_current);
        $id_jenis_terapi = $current_data['id_terapi'];
    }

    // Ambil data jadwal
    if (isset($_POST['jadwal'])) {
        $jadwal = trim(mysqli_real_escape_string($con, $_POST['jadwal']));
    } else {
        $get_current = mysqli_query($con, "SELECT jadwal FROM tb_rekammedis WHERE id_rm = '$id'");
        $current_data = mysqli_fetch_assoc($get_current);
        $jadwal = $current_data['jadwal'];
    }

    // Ambil dokter dari data yang ada
    $get_current = mysqli_query($con, "SELECT id_dokter FROM tb_rekammedis WHERE id_rm = '$id'");
    $current_data = mysqli_fetch_assoc($get_current);
    $dokter = $current_data['id_dokter'];

    // Cek apakah jadwal dan dokter yang sama sudah ada
    $check_jadwal = mysqli_query($con, "SELECT * FROM tb_rekammedis WHERE id_dokter = '$dokter' AND jadwal = '$jadwal' AND id_rm != '$id'");
    if (mysqli_num_rows($check_jadwal) > 0) {
        echo "<script>alert('Ada jadwal lain yang bertabrakan dengan dokter ini. Silakan pilih jadwal lain.'); window.history.back();</script>";
        exit;
    }

    // Role based update
    if ($_SESSION['user']['role_id'] == '3') {
        // Mengambil data POST dan melakukan sanitasi
        $tgl = !empty($_POST['tgl']) ? trim(mysqli_real_escape_string($con, $_POST['tgl'])) : NULL;
        $poli = !empty($_POST['poli']) ? trim(mysqli_real_escape_string($con, $_POST['poli'])) : NULL;
        $pasien = !empty($_POST['pasien']) ? trim(mysqli_real_escape_string($con, $_POST['pasien'])) : NULL;
        $dokter = !empty($_POST['dokter']) ? trim(mysqli_real_escape_string($con, $_POST['dokter'])) : NULL;
        $keluhan = !empty($_POST['keluhan']) ? trim(mysqli_real_escape_string($con, $_POST['keluhan'])) : NULL;
        $diagnosis = !empty($_POST['diagnosis']) ? trim(mysqli_real_escape_string($con, $_POST['diagnosis'])) : NULL;
        $tindakan = !empty($_POST['tindakan']) ? trim(mysqli_real_escape_string($con, $_POST['tindakan'])) : NULL;
        $id_jenis_terapi = !empty($_POST['id_jenis_terapi']) ? trim(mysqli_real_escape_string($con, $_POST['id_jenis_terapi'])) : NULL;
        $jadwal = !empty($_POST['jadwal']) ? trim(mysqli_real_escape_string($con, $_POST['jadwal'])) : NULL;

        // Query update dengan menggunakan pendekatan kondisi
        $query = "UPDATE tb_rekammedis SET 
                    tgl_periksa = " . ($tgl ? "'$tgl'" : "NULL") . ", 
                    id_poli = " . ($poli ? "'$poli'" : "NULL") . ", 
                    id_pasien = " . ($pasien ? "'$pasien'" : "NULL") . ", 
                    keluhan = " . ($keluhan ? "'$keluhan'" : "NULL") . ", 
                    id_dokter = " . ($dokter ? "'$dokter'" : "NULL") . ", 
                    id_diagnosis = " . ($diagnosis ? "'$diagnosis'" : "NULL") . ", 
                    id_tindakan = " . ($tindakan ? "'$tindakan'" : "NULL") . ", 
                    id_terapi = " . ($id_jenis_terapi ? "'$id_jenis_terapi'" : "NULL") . ", 
                    jadwal = " . ($jadwal ? "'$jadwal'" : "NULL") . "
                  WHERE id_rm = '$id'";

        mysqli_query($con, $query) or die(mysqli_error($con));
    } else if ($_SESSION['user']['role_id'] == '2') {
        // Dokter bisa ubah diagnosis & tindakan
        mysqli_query($con, "UPDATE tb_rekammedis SET 
            id_diagnosis = '$diagnosis',
            id_tindakan = '$tindakan',
            id_terapi = '$id_jenis_terapi',
            jadwal = '$jadwal'
            WHERE id_rm = '$id'") or die(mysqli_error($con));
    } else {
        // Role lain tidak boleh ubah diagnosis / tindakan
        mysqli_query($con, "UPDATE tb_rekammedis SET 
            id_diagnosis = '$diagnosis',
            id_tindakan = '$tindakan',
            id_terapi = '$id_jenis_terapi',
            jadwal = '$jadwal'
            WHERE id_rm = '$id'") or die(mysqli_error($con));
    }

    // Update data obat
    if (isset($_POST['obat']) && is_array($_POST['obat'])) {
        // Hapus obat lama
        mysqli_query($con, "DELETE FROM tb_rm_obat WHERE id_rm = '$id'") or die(mysqli_error($con));

        foreach ($_POST['obat'] as $obat_item) {
            $obat_item = mysqli_real_escape_string($con, $obat_item);

            // Ambil stok obat dari tb_obat
            $stok_query = mysqli_query($con, "SELECT stok FROM tb_obat WHERE id_obat = '$obat_item'");
            $stok_data = mysqli_fetch_assoc($stok_query);

            // Cek apakah stok obat 0
            if ($stok_data['stok'] == 0) {
                echo "<script>alert('Obat dengan ID $obat_item sudah habis. Silakan pilih obat lain.'); window.history.back();</script>";
                exit;
            }

            // Jika stok obat cukup, lanjutkan penyimpanan
            mysqli_query($con, "INSERT INTO tb_rm_obat (id_rm, id_obat) VALUES('$id', '$obat_item')") or die(mysqli_error($con));

            // Kurangi stok obat di tb_obat
            $new_stok = $stok_data['stok'] - 1;
            mysqli_query($con, "UPDATE tb_obat SET stok = '$new_stok' WHERE id_obat = '$obat_item'") or die(mysqli_error($con));
        }
    }

    echo "<script>alert('Data berhasil diperbarui'); window.location='data.php';</script>";
}
?>