<?php
include_once('../partials/_header.php');
require_once "../_config/config.php";

// Proses pencarian pasien
$pasien_ditemukan = false;
if (isset($_POST['search_pasien'])) {
    $id_pasien = mysqli_real_escape_string($con, $_POST['id_pasien']);
    $query_pasien = mysqli_query($con, "SELECT * FROM tb_pasien WHERE id_pasien = '$id_pasien'");
    if (mysqli_num_rows($query_pasien) > 0) {
        $pasien = mysqli_fetch_assoc($query_pasien);
        $pasien_ditemukan = true;
    }
}

// Proses menyimpan data kunjungan
if (isset($_POST['simpan_kunjungan'])) {
    $id_pasien = mysqli_real_escape_string($con, $_POST['id_pasien']);
    $tgl_kunjungan = mysqli_real_escape_string($con, $_POST['tgl_kunjungan']);
    $diagnosa = mysqli_real_escape_string($con, $_POST['diagnosa']);
    $tindakan = mysqli_real_escape_string($con, $_POST['tindakan']);

    if ($id_pasien != '' && $tgl_kunjungan != '') {
        $sql_kunjungan = mysqli_query($con, "INSERT INTO tb_kunjungan (id_pasien, tgl_kunjungan, diagnosa, tindakan) 
                                            VALUES ('$id_pasien', '$tgl_kunjungan', '$diagnosa', '$tindakan')");
        if ($sql_kunjungan) {
            echo "<script>alert('Data kunjungan berhasil disimpan!'); window.location='data.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data kunjungan!');</script>";
        }
    }
}
?>

<div class="container-fluid">
    <div class="nk-content-inner">
        <div class="nk-content-body">
            <div class="nk-block-head nk-block-head-sm">
                <div class="nk-block-between">
                    <div class="nk-block-head-content">
                        <h3 class="nk-block-title page-title">Riwayat Kunjungan</h3>
                        <div class="nk-block-des text-soft">
                            <p>Data riwayat kunjungan pasien</p>
                        </div>
                    </div>
                </div>
            </div><!-- .nk-block-head -->

            <div class="nk-block">

                <!-- Form Pencarian Pasien -->
                <form method="post" class="mb-5">
                    <div class="form-control-wrap">
                        <div class="input-group">
                            <input type="text" name="id_pasien" class="form-control" placeholder="Masukkan ID Pasien..."
                                required>
                            <div class="input-group-append">
                                <button type="submit" name="search_pasien"
                                    class="btn btn-outline-primary btn-dim">Cari</button>
                            </div>
                        </div>
                </form>

                <?php if ($pasien_ditemukan): ?>

                    <div class="card card-bordered mt-4">
                        <div class="card-inner">
                            <div class="nk-block-head-content mb-3">
                                <h4 class="nk-block-title">Data Pasien</h4>
                            </div>
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">ID Pasien</label>
                                        <input type="text" class="form-control" value="<?= $pasien['id_pasien'] ?>"
                                            readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Nama Pasien</label>
                                        <input type="text" class="form-control" value="<?= $pasien['nama_pasien'] ?>"
                                            readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Jenis Kelamin</label>
                                        <input type="text" class="form-control"
                                            value="<?= $pasien['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>"
                                            readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">No. Telp</label>
                                        <input type="text" class="form-control" value="<?= $pasien['no_telp'] ?>" readonly>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" rows="3" readonly><?= $pasien['alamat'] ?></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>



                    <!-- Riwayat Kunjungan -->
                    <div class="card card-bordered mt-4">
                        <div class="card-inner">
                            <div class="nk-block-head-content mb-3">
                                <h4 class="nk-block-title">Riwayat Kunjungan</h4>
                            </div>
                            <?php
                            $query_kunjungan = mysqli_query($con, "SELECT * FROM tb_kunjungan WHERE id_pasien = '{$pasien['id_pasien']}' ORDER BY tgl_kunjungan DESC");
                            if (mysqli_num_rows($query_kunjungan) > 0):
                                ?>
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Diagnosa</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        while ($row = mysqli_fetch_assoc($query_kunjungan)): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $row['tgl_kunjungan'] ?></td>
                                                <td><?= $row['diagnosa'] ?></td>
                                                <td><?= $row['tindakan'] ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>Belum ada riwayat kunjungan.</p>
                            <?php endif; ?>
                        </div>
                    </div>


                    <!-- Tombol Tambah Kunjungan -->
                    <button type="button" class="btn btn-success mt-3" onclick="toggleForm()">+ Tambah Kunjungan</button>

                    <!-- Form Kunjungan (Awalnya disembunyikan) -->
                    <div class="card card-bordered mt-4" id="formKunjungan" style="display: none;">
                        <div class="card-inner">
                            <div class="nk-block-head-content mb-3">
                                <h4 class="nk-block-title">Form Tambah Kunjungan</h4>
                            </div>
                            <form method="post">
                                <input type="hidden" name="id_pasien" value="<?= $pasien['id_pasien'] ?>">
                                <div class="row g-3 align-center">
                                    <div class="col-lg-5">
                                        <div class="form-group">
                                            <label class="form-label" for="tgl_kunjungan">Tanggal Kunjungan</label>
                                            <span class="form-note">Pilih tanggal kunjungan pasien.</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="form-group">
                                            <div class="form-control-wrap">
                                                <input type="date" name="tgl_kunjungan" id="tgl_kunjungan"
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 align-center">
                                    <div class="col-lg-5">
                                        <div class="form-group">
                                            <label class="form-label" for="diagnosa">Diagnosa</label>
                                            <span class="form-note">Masukkan diagnosa pasien.</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="form-group">
                                            <div class="form-control-wrap">
                                                <textarea name="diagnosa" id="diagnosa" class="form-control"
                                                    rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 align-center">
                                    <div class="col-lg-5">
                                        <div class="form-group">
                                            <label class="form-label" for="tindakan">Tindakan</label>
                                            <span class="form-note">Masukkan tindakan yang diberikan.</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="form-group">
                                            <div class="form-control-wrap">
                                                <textarea name="tindakan" id="tindakan" class="form-control"
                                                    rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-lg-7 offset-lg-5">
                                        <div class="form-group mt-2">
                                            <button type="submit" name="simpan_kunjungan"
                                                class="btn btn-lg btn-primary">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                <?php elseif (isset($_POST['search_pasien'])): ?>
                    <!-- Jika tidak ditemukan -->
                    <div class="alert alert-warning mt-3">Pasien tidak ditemukan. Silakan input data pasien baru terlebih
                        dahulu.</div>
                    <a href="../pasien/add.php" class="btn btn-info">Input Data Pasien Baru</a>

                <?php endif; ?>
            </div><!-- .card-inner -->
        </div><!-- .card -->
    </div><!-- .nk-block -->


</div><!-- .nk-content-body -->
</div><!-- .nk-content-inner -->
</div><!-- .container-fluid -->

<script>
    function toggleForm() {
        const form = document.getElementById('formKunjungan');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>

<?php include_once('../partials/_footer.php'); ?>