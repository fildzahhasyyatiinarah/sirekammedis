<?php include_once('../partials/_header.php'); ?>

<div class="container-fluid">
    <div class="nk-content-inner">
        <div class="nk-content-body">

            <div class="nk-block-head nk-block-head-sm">
                <div class="nk-block-between">
                    <div class="nk-block-head-content">
                        <h3 class="nk-block-title page-title">Rekam Medis</h3>
                        <div class="nk-block-des text-soft">
                            <p>Data rekam medis pasien yang tercatat dalam sistem.</p>
                        </div>
                    </div>
                    <div class="nk-block-head-content">
                        <div class="toggle-wrap nk-block-tools-toggle">
                            <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu">
                                <em class="icon ni ni-more-v"></em>
                            </a>
                            <div class="toggle-expand-content" data-content="pageMenu">
                                <ul class="nk-block-tools g-3">
                                    <li>
                                        <a href="" class="btn btn-white btn-dim btn-outline-light">
                                            <em class="icon ni ni-reload"></em><span>Refresh</span>
                                        </a>
                                    </li>
                                    <?php if ($_SESSION['user']['role_id'] == '3'): ?>
                                        <li>
                                            <a href="add.php" class="btn btn-primary">
                                                <em class="icon ni ni-plus"></em><span>Tambah Rekam Medis</span>
                                            </a>
                                        </li>
                                        <?php
                                        if (isset($_GET['id']) && !empty($_GET['id'])) {
                                            $id_pasien = mysqli_real_escape_string($con, $_GET['id']);
                                            $cek_anamnesis = mysqli_query($con, "SELECT * FROM tb_anamnesis WHERE id_pasien = '$id_pasien'");
                                            if (mysqli_num_rows($cek_anamnesis) == 0): ?>
                                                <li>
                                                    <a href="../anamnesis/add.php?id_pasien=<?= $id_pasien ?>"
                                                        class="btn btn-success">
                                                        <em class="icon ni ni-edit"></em><span>Tambah Anamnesis</span>
                                                    </a>
                                                </li>
                                            <?php else:
                                                $data_anamnesis = mysqli_fetch_assoc($cek_anamnesis); ?>
                                                <li>
                                                    <a href="../anamnesis/data.php" class="btn btn-info">
                                                        <em class="icon ni ni-eye"></em><span>Lihat Anamnesis</span>
                                                    </a>
                                                </li>
                                            <?php endif;
                                        }
                                        ?>

                                    <?php endif; ?>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- .nk-block-head -->

            <div class="nk-block">
                <div class="card card-bordered">
                    <div class="card-inner">
                        <form method="post" name="proses">
                            <table class="datatable-init table table-striped table-bordered" id="rekammedis">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Tanggal Periksa</th>
                                        <th>Poli</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Dokter</th>
                                        <?php if ($_SESSION['user']['role_id'] == '2'): ?>
                                            <th>Obat</th>
                                        <?php endif; ?>
                                        <th class="text-center"><em class="icon ni ni-setting"></em></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    include_once('../_config/config.php');
                                    $no = 1;

                                    $where = "";
                                    if (isset($_GET['id']) && !empty($_GET['id'])) {
                                        $where = "WHERE tb_rekammedis.id_pasien = '" . mysqli_real_escape_string($con, $_GET['id']) . "'";
                                    }

                                    $query = "SELECT * FROM tb_rekammedis 
                              INNER JOIN tb_poliklinik ON tb_rekammedis.id_poli = tb_poliklinik.id_poli 
                              INNER JOIN tb_pasien ON tb_rekammedis.id_pasien = tb_pasien.id_pasien 
                              INNER JOIN tb_dokter ON tb_rekammedis.id_dokter = tb_dokter.id_dokter 
                              $where
                              ORDER BY tgl_periksa DESC";

                                    $sql_rm = mysqli_query($con, $query) or die(mysqli_error($con));

                                    if (mysqli_num_rows($sql_rm) > 0):
                                        while ($data = mysqli_fetch_array($sql_rm)): ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= tgl_indo($data['tgl_periksa']); ?></td>
                                                <td><?= $data['nama_poli']; ?></td>
                                                <td><?= $data['nama_pasien']; ?></td>
                                                <td><?= $data['nama_dokter']; ?></td>
                                                <?php if ($_SESSION['user']['role_id'] == '2'): ?>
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
                                                <?php endif; ?>
                                                <td class="text-center text-nowrap align-middle">
                                                    <?php
                                                    $id_rm = $data['id_rm'];
                                                    $cek_icd = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_tindakan_icd WHERE id_rm = '$id_rm'");
                                                    $icd = mysqli_fetch_assoc($cek_icd);
                                                    ?>

                                                    <?php if ($_SESSION['user']['role_id'] == '2'): ?>
                                                        <a href="edit.php?id=<?= $data['id_rm'] ?>"
                                                            class="btn btn-primary btn-md rounded-pill">
                                                            <em class="icon ni ni-aperture me-1"></em>Lakukan Diagnosis
                                                        </a>
                                                        <a href="del.php?id=<?= $data['id_rm'] ?>"
                                                            class="btn btn-danger btn-md rounded-pill"
                                                            onclick="return confirm('Yakin hapus data?')">
                                                            <em class="icon ni ni-trash"></em>Hapus
                                                        </a>
                                                        <!-- <a href="edit.php?id=<?= $data['id_rm'] ?>"
                                                            class="btn btn-sm rounded-pill <?= $icd['total'] > 0 ? 'btn-success' : 'btn-danger' ?>">
                                                            <em class="icon ni ni-aperture me-1"></em>
                                                            <?= $icd['total'] > 0 ? 'Ganti Diagnosis' : 'Diagnosis Sekarang' ?>
                                                        </a> -->

                                                    <?php elseif ($_SESSION['user']['role_id'] == '3'): ?>
                                                        <a href="edit.php?id=<?= $data['id_rm'] ?>"
                                                            class="btn btn-warning btn-xs rounded-pill">
                                                            <em class="icon ni ni-edit"></em>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>

                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="<?= $_SESSION['user']['role_id'] == '2' ? '9' : '8' ?>"
                                                class="text-center">Data tidak ditemukan.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </form>
                    </div><!-- .card-inner -->
                </div><!-- .card -->
            </div><!-- .nk-block -->

        </div><!-- .nk-content-body -->
    </div><!-- .nk-content-inner -->
</div><!-- .container-fluid -->

<?php include_once('../partials/_footer.php'); ?>