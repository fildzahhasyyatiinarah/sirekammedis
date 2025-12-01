<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Dokter Baru</h4>
                <div class="nk-block-des">
                    <p>Silahkan isi data dokter baru dengan lengkap.</p>
                </div>
            </div>
        </div>
        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <form action="proses.php" method="POST" class="form-validate is-alter">
                    <div class="form-group">
                        <label class="form-label" for="nama">Nama Dokter</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="nama" name="nama"
                                placeholder="Contoh: dr. Ahmad Zulfan" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="spesialis">Spesialis</label>
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="spesialis" name="spesialis"
                                placeholder="Contoh: Dokter Umum" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="alamat">Alamat</label>
                        <div class="form-control-wrap">
                            <textarea class="form-control" id="alamat" name="alamat"
                                placeholder="Contoh: Jl. Merdeka No. 123, Jakarta" required></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="telp">Nomor Telepon</label>
                        <div class="form-control-wrap">
                            <input type="number" class="form-control" id="telp" name="telp"
                                placeholder="Contoh: 08123456789" required>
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


