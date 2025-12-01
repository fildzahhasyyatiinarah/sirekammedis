<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Edit Obat</h4>
                <div class="nk-block-des">
                    <p>Edit Data Obat</p>
                </div>
            </div>
        </div>

        <div class="nk-block nk-block-lg">
            <div class="card card-bordered">
                <div class="card-inner">
                    <?php
                        $id = @$_GET['id'];
                        $sql_obat = mysqli_query($con, "SELECT * FROM tb_obat WHERE id_obat = '$id'") or die(mysqli_error($con));
                        $data = mysqli_fetch_array($sql_obat);
                    ?>
                    <form action="proses.php" method="post">
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Obat</label>
                            <input type="hidden" name="id" value="<?= $data['id_obat'] ?>">
                            <input type="text" name="nama" value="<?= $data['nama_obat'] ?>" class="form-control" required="" autofocus="">
                        </div>

                        <div class="form-group">
                            <label for="ket" class="form-label">Keterangan</label>
                            <textarea name="ket" id="ket" class="form-control" required=""><?= $data['ket_obat'] ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="stok" class="form-label">Stok Obat</label>
                            <input type="number" name="stok" id="stok" class="form-control" value="<?= $data['stok']; ?>" required="" min="0">
                        </div>

                        <input type="hidden" name="id" value="<?= $data['id_obat']; ?>">

                        <div class="form-group">
                            <input type="submit" name="edit" value="Simpan" class="btn btn-success">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>
