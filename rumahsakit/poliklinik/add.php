<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Data Poliklinik</h4>
                <div class="nk-block-des">
                    <p>Masukkan beberapa data poliklinik sekaligus.</p>
                </div>
            </div>
            <div class="mt-3 d-flex justify-content-end gap-2">
                <a href="data.php" class="btn btn-info btn-sm"><em class="icon ni ni-list"></em> Data</a>
                <a href="generate.php" class="btn btn-info btn-sm"><em class="icon ni ni-plus"></em> Tambah Data Lagi</a>
            </div>
        </div>

        <div class="card card-bordered">
            <div class="card-inner">
                <form action="proses.php" method="post">
                    <input type="hidden" name="total" value="<?= @$_POST['count_add']; ?>">

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Poliklinik</th>
                                    <th>Lokasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 1; $i <= $_POST['count_add']; $i++) { ?>
                                    <tr>
                                        <td><?= $i; ?></td>
                                        <td>
                                            <input type="text" name="nama-<?= $i; ?>" class="form-control" required>
                                        </td>
                                        <td>
                                            <input type="text" name="lokasi-<?= $i; ?>" class="form-control" required>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" name="add" class="btn btn-success"><em class="icon ni ni-save"></em> Simpan Semua</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>
