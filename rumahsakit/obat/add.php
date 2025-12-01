<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Obat</h4>
                <div class="nk-block-des">
                    <p>Tambah Data Obat</p>
                </div>
            </div>
        </div>

        <div class="nk-block nk-block-lg">
            <div class="card card-bordered">
                <div class="card-inner">
                    <form action="proses.php" method="post">
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Obat</label>
                            <input type="text" name="nama" id="nama" class="form-control" required="" autofocus="">
                        </div>

                        <div class="form-group">
                            <label for="ket" class="form-label">Keterangan</label>
                            <textarea name="ket" id="ket" class="form-control" required=""></textarea>
                        </div>

                        <div class="form-group">
                            <label for="stok" class="form-label">Stok Obat</label>
                            <input type="number" name="stok" id="stok" class="form-control" required="" min="0">
                        </div>

                        <div class="form-group">
                            <input type="submit" name="add" value="Simpan" class="btn btn-success">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>
