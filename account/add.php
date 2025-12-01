<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Data Akun</h4>
                <div class="nk-block-des">
                    <p>Silakan isi data akun baru dengan lengkap.</p>
                </div>
            </div>
        </div>

        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <form action="proses.php" method="post" class="form-validate is-alter">
                    <div class="form-group">
                        <label class="form-label" for="nama">Nama Akun</label>
                        <div class="form-control-wrap">
                            <input type="text" name="nama" id="nama" class="form-control" required autofocus>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <div class="form-control-wrap">
                            <input type="text" name="username" id="username" class="form-control" required
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="form-control-wrap">
                            <input type="password" name="password" id="password" class="form-control" required
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="konfirmasi">Konfirmasi Password</label>
                        <div class="form-control-wrap">
                            <input type="password" name="konfirmasi" id="konfirmasi" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="role_id">Atur Hak Akses</label>
                        <div class="form-control-wrap">
                            <select name="role_id" id="role_id" class="form-control" required>
                                <option value="">-- Pilih Hak Akses --</option>
                                <?php
                                // Query untuk mendapatkan hak akses dari tabel roles
                                $sql_roles = mysqli_query($con, "SELECT * FROM tb_hak_akses") or die(mysqli_error($con));
                                while ($role = mysqli_fetch_array($sql_roles)) {
                                    echo "<option value='{$role['id']}'>{$role['nama_hak_akses']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group text-end">
                        <a href="data.php" class="btn btn-outline-secondary me-2">Kembali</a>
                        <input type="submit" name="add" value="Simpan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>