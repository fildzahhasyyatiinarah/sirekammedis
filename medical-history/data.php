<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Data Riwayat Medis</h4>
            </div>
        </div>
        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <form method="get" class="form-validate is-alter">
                    <div class="form-control-wrap">
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control" placeholder="Cari ID/Nama/Tanggal..."
                                value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary btn-dim">Cari</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php
        require_once "../_config/config.php";

        $no = 1;
        $keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($con, $_GET['keyword']) : '';
        $where = "";

        if ($keyword != '') {
            $where = "WHERE tb_pasien.id_pasien LIKE '%$keyword%' 
            OR tb_pasien.nama_pasien LIKE '%$keyword%' 
            OR tb_rekammedis.tgl_periksa LIKE '%$keyword%'";

            $query = "SELECT * FROM tb_rekammedis
            INNER JOIN diagnosis ON tb_rekammedis.id_diagnosis = diagnosis.id_diagnosis
            INNER JOIN tb_pasien ON tb_rekammedis.id_pasien = tb_pasien.id_pasien
            INNER JOIN tb_dokter ON tb_rekammedis.id_dokter = tb_dokter.id_dokter
            $where
            ORDER BY tgl_periksa DESC";

            $sql_rm = mysqli_query($con, $query) or die(mysqli_error($con));
            ?>
            <!-- Tabel Riwayat Medis -->
            <div class="card card-bordered card-preview">
                <div class="card-inner">
                    <table class="datatable-init table-responsive table-bordered nowrap table" id="riwayatmedis">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Periksa</th>
                                <th>Nama Pasien</th>
                                <th>Keluhan</th>
                                <th>Diagnosa</th>
                                <th>Nama Dokter</th>
                                <th>Obat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($sql_rm) > 0) {
                                while ($data = mysqli_fetch_array($sql_rm)) { ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= tgl_indo($data['tgl_periksa']); ?></td>
                                        <td><?= $data['nama_pasien'] ?></td>
                                        <td><?= $data['keluhan'] ?></td>
                                        <td><?= $data['nama_diagnosis'] ?></td>
                                        <td><?= $data['nama_dokter'] ?></td>
                                        <td>
                                            <?php
                                            $sql_obat = mysqli_query($con, "SELECT * FROM tb_rm_obat 
                                        JOIN tb_obat ON tb_rm_obat.id_obat = tb_obat.id_obat 
                                        WHERE id_rm = '$data[id_rm]'") or die(mysqli_error($con));
                                            while ($data_obat = mysqli_fetch_array($sql_obat)) {
                                                echo $data_obat['nama_obat'] . "<br>";
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>