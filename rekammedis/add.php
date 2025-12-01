<?php include_once('../partials/_header.php'); ?>

<div class="nk-block nk-block-lg">
  <div class="nk-block-head">
    <div class="nk-block-head-content">
      <h4 class="nk-block-title">Tambah Rekam Medis</h4>
      <div class="nk-block-des">
        <p>Isi form di bawah untuk menambahkan data rekam medis.</p>
      </div>
    </div>
  </div>

  <div class="card card-bordered">
    <div class="card-inner">
      <form action="proses.php" method="post">
        <div class="row g-4">

          <div class="col-md-6">
            <div class="form-group">
              <label for="tgl" class="form-label">Tanggal Periksa</label>
              <input type="date" name="tgl" id="tgl" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="poli" class="form-label">Poli</label>
              <select name="poli" id="poli" class="form-select" required>
                <option value="">- Pilih -</option>
                <?php
                $sql_poli = mysqli_query($con, "SELECT * FROM tb_poliklinik ORDER BY nama_poli ASC") or die(mysqli_error($con));
                while ($data_poli = mysqli_fetch_array($sql_poli)) {
                  echo '<option value="' . $data_poli['id_poli'] . '">' . $data_poli['nama_poli'] . '</option>';
                } ?>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="pasien" class="form-label">Nama Pasien</label>
              <select name="pasien" id="pasien" class="form-select" required>
                <option value="">- Pilih -</option>
                <?php
                $sql_pasien = mysqli_query($con, "SELECT * FROM tb_pasien") or die(mysqli_error($con));
                while ($data_pasien = mysqli_fetch_array($sql_pasien)) {
                  echo '<option value="' . $data_pasien['id_pasien'] . '">' . $data_pasien['nama_pasien'] . '</option>';
                } ?>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="dokter" class="form-label">Nama Dokter</label>
              <select name="dokter" id="dokter" class="form-select" required>
                <option value="">- Pilih -</option>
                <?php
                $sql_dokter = mysqli_query($con, "SELECT * FROM tb_dokter") or die(mysqli_error($con));
                while ($data_dokter = mysqli_fetch_array($sql_dokter)) {
                  echo '<option value="' . $data_dokter['id_dokter'] . '">' . $data_dokter['nama_dokter'] . '</option>';
                } ?>
              </select>
            </div>
          </div>

          <div class="col-12">
            <div class="form-group">
              <label for="keluhan" class="form-label">Keluhan</label>
              <textarea name="keluhan" id="keluhan" class="form-control" rows="3" required></textarea>
            </div>
          </div>

          <!-- Hidden fields yang tidak ditampilkan tapi tetap dikirim dengan nilai kosong -->
          <input type="hidden" name="diagnosis" value="">
          <input type="hidden" name="tindakan" value="">
          <input type="hidden" name="id_jenis_terapi" value="">
          <input type="hidden" name="jadwal" value="">

          <div class="col-12">
            <div class="form-group mt-3">
              <button type="reset" class="btn btn-light">Reset</button>
              <button type="submit" name="add" class="btn btn-primary">
                <em class="icon ni ni-save"></em><span>Simpan</span>
              </button>
            </div>
          </div>

        </div>
      </form>

      <script>
        CKEDITOR.replace('keluhan');
      </script>
    </div>
  </div>
</div>

<?php include_once('../partials/_footer.php'); ?>