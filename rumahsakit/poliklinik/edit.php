<?php
$chk = $_POST['checked'];
if (!isset($chk)) {
    echo "<script>alert('Tidak ada data yang dipilih'); window.location='data.php';</script>";
} else {
    include_once('../partials/_header.php'); ?>

    <div class="components-preview wide-xl mx-auto">
        <div class="nk-block nk-block-lg">
            <div class="nk-block-head">
                <div class="nk-block-head-content">
                    <h4 class="nk-block-title">Edit Data Poliklinik</h4>
                    <div class="nk-block-des">
                        <p>Edit beberapa data poliklinik sekaligus</p>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <a href="data.php" class="btn btn-warning btn-sm"><em class="icon ni ni-chevron-left"></em> Kembali</a>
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
                                    <?php
                                    $no = 1;
                                    foreach ($chk as $id) {
                                        $sql_poli = mysqli_query($con, "SELECT * FROM tb_poliklinik WHERE id_poli='$id'") or die(mysqli_error($con));
                                        while ($data = mysqli_fetch_array($sql_poli)) { ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td>
                                                    <input type="hidden" name="id[]" value="<?= $data['id_poli']; ?>">
                                                    <input type="text" name="nama[]" value="<?= $data['nama_poli'] ?>" class="form-control" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="lokasi[]" value="<?= $data['lokasi'] ?>" class="form-control" required>
                                                </td>
                                            </tr>
                                        <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" name="edit" class="btn btn-success">Simpan Semua</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('../partials/_footer.php');
} ?>
