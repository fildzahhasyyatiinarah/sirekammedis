<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Jenis Terapi Baru</h4>
                <div class="nk-block-des">
                    <p>Silahkan isi data jenis terapi baru dengan lengkap.</p>
                </div>
            </div>
        </div>
        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <form action="proses.php" method="POST" class="form-validate is-alter">
                    <div class="form-group">
                        <label class="form-label" for="jenis_terapi">Nama Jenis Terapi</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="jenis_terapi" name="jenis_terapi"
                                placeholder="Masukkan nama jenis terapi" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="deskripsi_terapi">Deskripsi Jenis Terapi</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="deskripsi_terapi" name="deskripsi_terapi"
                                placeholder="Contoh: Jenis Terapi Umum" required>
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


