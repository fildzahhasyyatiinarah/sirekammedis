<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Tindakan Baru</h4>
                <div class="nk-block-des">
                    <p>Silahkan isi data tindakan baru dengan lengkap.</p>
                </div>
            </div>
        </div>
        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <form action="proses.php" method="POST" class="form-validate is-alter">
                    <div class="form-group">
                        <label class="form-label" for="nama_tindakan">Nama Tindakan</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="nama_tindakan" name="nama_tindakan"
                                placeholder="Masukkan nama tindakan" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="deskripsi_tindakan">Deskripsi Tindakan</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="deskripsi_tindakan" name="deskripsi_tindakan"
                                placeholder="Contoh: Tindakan Umum" required>
                        </div>
                    </div>

                    <div class="form-group text-end">
                        <a href="data.php" class="btn btn-outline-secondary me-2">Kembali</a>
						<input type="submit" name="add" value="Simpan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php include_once('../partials/_footer.php'); ?>


