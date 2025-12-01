<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Edit Data Akun</h4>
                <div class="nk-block-des">
                    <p>Silakan ubah data akun sesuai kebutuhan.</p>
                </div>
            </div>
        </div>

        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <?php
                $id = @$_GET['id'];
                $sql_akun = mysqli_query($con, "SELECT * FROM tb_user WHERE id_user='$id'") or die(mysqli_error($con));
                $data = mysqli_fetch_array($sql_akun);

                // Ambil data roles dari tabel roles
                $roles_query = mysqli_query($con, "SELECT * FROM tb_hak_akses") or die(mysqli_error($con));
                ?>
                <form action="proses.php" method="post" class="form-validate is-alter">
                    <input type="hidden" name="id" value="<?= $data['id_user'] ?>">

                    <div class="form-group">
                        <label class="form-label" for="nama">Nama Akun</label>
                        <div class="form-control-wrap">
                            <input type="text" name="nama" id="nama" value="<?= $data['nama_user'] ?>" class="form-control" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <div class="form-control-wrap">
                            <input type="text" name="username" id="username" value="<?= $data['username'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="role_id">Hak akses</label>
                        <div class="form-control-wrap">
                            <select name="role_id" id="role_id" class="form-control" required>
                                <option value="">-- Pilih Hak Akses --</option>
                                <?php while ($role = mysqli_fetch_array($roles_query)): ?>
                                    <option value="<?= $role['id'] ?>" <?= $data['role_id'] == $role['id'] ? 'selected' : '' ?>>
                                        <?= $role['nama_hak_akses'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group text-end">
                        <a href="data.php" class="btn btn-outline-secondary me-2">Batal</a>
                        <input type="submit" name="edit" value="Simpan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>
