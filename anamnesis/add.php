<?php
include_once('../partials/_header.php');
$id_pasien = $_GET['id_pasien'];
?>

<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Buat Anamnesis</h3>
                            <div class="nk-block-des text-soft">
                                <p>Masukkan data anamnesis pasien</p>
                            </div>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->

                <div class="nk-block">
                    <div class="card">
                        <div class="card-inner">
                            <form action="proses.php" method="post" class="form-validate">
                                <input type="hidden" name="id_pasien" value="<?= $id_pasien ?>">

                                <div class="form-group">
                                    <label class="form-label" for="keluhan_utama">Keluhan Utama</label>
                                    <div class="form-control-wrap">
                                        <textarea name="keluhan_utama" id="keluhan_utama" class="form-control"
                                            required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="riwayat_penyakit_sekarang">Riwayat Penyakit
                                        Sekarang</label>
                                    <div class="form-control-wrap">
                                        <textarea name="riwayat_penyakit_sekarang" id="riwayat_penyakit_sekarang"
                                            class="form-control" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="alergi">Alergi</label>
                                    <div class="form-control-wrap">
                                        <textarea name="alergi" id="alergi" class="form-control" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="riwayat_penyakit_dahulu">Riwayat Penyakit
                                        Dahulu/Turunan</label>
                                    <div class="form-control-wrap">
                                        <textarea name="riwayat_penyakit_dahulu" id="riwayat_penyakit_dahulu"
                                            class="form-control" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group text-end">
                                    <a href="data.php" class="btn btn-outline-secondary me-2">Kembali</a>
                                    <button type="submit" name="simpan" class="btn btn-primary">
                                        <em class="icon ni ni-save"></em><span>Simpan Anamnesis</span>
                                    </button>
                                </div>
                            </form>
                        </div><!-- .card-inner -->
                    </div><!-- .card -->
                </div><!-- .nk-block -->

            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>