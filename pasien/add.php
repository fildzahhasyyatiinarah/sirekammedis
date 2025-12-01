<?php include_once('../partials/_header.php'); ?>

<div class="container-fluid">
  <div class="nk-content-inner">
    <div class="nk-content-body">
      <div class="nk-block-head">
        <div class="nk-block-head-content">
          <h3 class="nk-block-title page-title">Tambah Data Pasien</h3>
          <div class="nk-block-des text-soft">
            <p>Form untuk menambahkan informasi pasien baru ke sistem.</p>
          </div>
        </div>
      </div><!-- .nk-block-head -->

      <div class="nk-block">
        <div class="card card-bordered">
          <div class="card-inner">
            <form action="proses.php" method="post">
              <div class="form-group">
                <label class="form-label" for="identitas">Nomor Identitas</label>
                <div class="form-control-wrap">
                  <input type="number" name="identitas" id="identitas" class="form-control" required autofocus>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="nama">Nama Pasien</label>
                <div class="form-control-wrap">
                  <input type="text" name="nama" id="nama" class="form-control" required>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label d-block">Jenis Kelamin</label>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" class="custom-control-input" id="jkL" name="jk" value="L" required>
                  <label class="custom-control-label" for="jkL">Laki-laki</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" class="custom-control-input" id="jkP" name="jk" value="P">
                  <label class="custom-control-label" for="jkP">Perempuan</label>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="alamat">Alamat</label>
                <div class="form-control-wrap">
                  <textarea name="alamat" id="alamat" class="form-control" required></textarea>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="telp">No. Telepon</label>
                <div class="form-control-wrap">
                  <input type="number" name="telp" id="telp" class="form-control" required>
                </div>
              </div>

              <div class="form-group">
                <button type="submit" name="add" class="btn btn-primary">
                  <em class="icon ni ni-save-fill"></em>
                  <span>Simpan</span>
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
