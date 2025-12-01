<?php include_once('../partials/_header.php'); ?>

<div class="container-fluid">
  <div class="nk-content-inner">
    <div class="nk-content-body">
      <div class="nk-block-head">
        <div class="nk-block-head-content">
          <h3 class="nk-block-title page-title">Edit Data Pasien</h3>
          <div class="nk-block-des text-soft">
            <p>Form untuk memperbarui informasi pasien yang sudah ada di sistem.</p>
          </div>
        </div>
      </div><!-- .nk-block-head -->

      <div class="nk-block">
        <div class="card card-bordered">
          <div class="card-inner">

            <?php
            $id = @$_GET['id'];
            $sql_pasien = mysqli_query($con, "SELECT * FROM tb_pasien WHERE id_pasien='$id'") or die(mysqli_error($con));
            $data = mysqli_fetch_array($sql_pasien);
            ?>

            <form action="proses.php" method="post">
              <input type="hidden" name="id" value="<?= $data['id_pasien'] ?>">

              <div class="form-group">
                <label class="form-label" for="identitas">Nomor Identitas</label>
                <div class="form-control-wrap">
                  <input type="number" name="identitas" id="identitas" class="form-control" value="<?= $data['nomor_identitas'] ?>" required autofocus>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="nama">Nama Pasien</label>
                <div class="form-control-wrap">
                  <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama_pasien'] ?>" required>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label d-block">Jenis Kelamin</label>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" class="custom-control-input" id="jkL" name="jk" value="L" <?= $data['jenis_kelamin'] == 'L' ? 'checked' : '' ?>>
                  <label class="custom-control-label" for="jkL">Laki-laki</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" class="custom-control-input" id="jkP" name="jk" value="P" <?= $data['jenis_kelamin'] == 'P' ? 'checked' : '' ?>>
                  <label class="custom-control-label" for="jkP">Perempuan</label>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="alamat">Alamat</label>
                <div class="form-control-wrap">
                  <textarea name="alamat" id="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="telp">No. Telepon</label>
                <div class="form-control-wrap">
                  <input type="number" name="telp" id="telp" class="form-control" value="<?= $data['no_telp'] ?>" required>
                </div>
              </div>

              <div class="form-group d-flex justify-content-between align-items-center">
                <a href="data.php" class="btn btn-outline-warning">
                  <em class="icon ni ni-arrow-left"></em>
                  <span>Kembali</span>
                </a>
                <button type="submit" name="edit" class="btn btn-primary">
                  <em class="icon ni ni-save-fill"></em>
                  <span>Simpan Perubahan</span>
                </button>
              </div>
            </form>

          </div>
        </div>
      </div><!-- .nk-block -->

    </div>
  </div>
</div>

<?php include_once('../partials/_footer.php'); ?>
