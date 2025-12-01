<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head nk-block-head-sm">
            <div class="nk-block-between g-3">
                <div class="nk-block-head-content">
                    <h4 class="nk-block-title">Data Pasien</h4>
                    <div class="nk-block-des text-soft">
                        <p>Berikut adalah daftar seluruh pasien terdaftar dalam sistem.</p>
                    </div>
                </div>
                <div class="nk-block-head-content">
                    <ul class="nk-block-tools g-3">
                        <li><a href="add.php" class="btn btn-primary"><em
                                    class="icon ni ni-plus"></em><span>Tambah Pasien</span></a></li>
                        <li><a href="" class="btn btn-light btn-icon"><em class="icon ni ni-reload"></em></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card card-bordered">
            <div class="card-inner">
                <table class="datatable-init table-responsive table-bordered nowrap table"
                    data-export-title="Export" id="pasien">
                    <thead>
                        <tr>
                            <th>Nomor Identitas</th>
                            <th>Nama Pasien</th>
                            <th>Jenis Kelamin</th>
                            <th>No. Telepon</th>
                            <th class="text-center"><em class="icon ni ni-setting"></em></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include_once "../_config/conn.php";
                        $query = mysqli_query($con, "SELECT * FROM tb_pasien");
                        while ($data = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><?= $data['nomor_identitas']; ?></td>
                                <td><?= $data['nama_pasien']; ?></td>
                                <td><?= $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                                <td><?= $data['no_telp']; ?></td>
                                <td class="text-nowrap text-center">
                                    <a href="edit.php?id=<?= $data['id_pasien']; ?>" class="btn btn-warning btn-xs rounded-pill">
                                        <em class="icon ni ni-edit"></em>
                                    </a>
                                    <a href="../rekammedis/data.php?id=<?= $data['id_pasien']; ?>"
                                        class="btn btn-secondary btn-xs rounded-pill">
                                        <em class="icon ni ni-eye me-1"></em>Rekam Medis
                                    </a>
                                    <a href="del.php?id=<?= $data['id_pasien']; ?>"
                                        onclick="return confirm('Yakin menghapus data?');" class="btn btn-danger btn-xs rounded-pill">
                                        <em class="icon ni ni-trash"></em>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>


<?php include_once('../partials/_footer.php'); ?>