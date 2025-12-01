<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
	<div class="nk-block nk-block-lg">
		<div class="nk-block-head">
			<div class="nk-block-head-content">
				<h4 class="nk-block-title">Dokter</h4>
				<div class="nk-block-des">
					<p>Silahkan Edit Data Dokter</p>
				</div>
			</div>
		</div>
		<div class="card card-bordered card-preview">
			<div class="card-inner">
				<?php
				$id = @$_GET['id'];
				$sql_dokter = mysqli_query($con, "SELECT * FROM tb_dokter WHERE id_dokter='$id'") or die(mysqli_error($con));
				$data = mysqli_fetch_array($sql_dokter);
				?>
				<form action="proses.php" method="post" class="form-validate is-alter">
					<div class="form-group">
						<label class="form-label" for="nama">Nama Dokter</label>
						<div class="form-control-wrap">
							<input type="hidden" name="id" value="<?= $data['id_dokter'] ?>">
							<input type="text" class="form-control" id="nama" name="nama"
								value="<?= $data['nama_dokter'] ?>" required autofocus>
						</div>
					</div>
					<div class="form-group">
						<label class="form-label" for="spesialis">Spesialis</label>
						<div class="form-control-wrap">
							<input type="text" class="form-control" id="spesialis" name="spesialis"
								value="<?= $data['spesialis'] ?>" required>
						</div>
					</div>
					<div class="form-group">
						<label class="form-label" for="alamat">Alamat</label>
						<div class="form-control-wrap">
							<textarea class="form-control" id="alamat" name="alamat"
								required><?= $data['alamat'] ?></textarea>
						</div>
					</div>
					<div class="form-group">
						<label class="form-label" for="telp">No. Telepon</label>
						<div class="form-control-wrap">
							<input type="number" class="form-control" id="telp" name="telp"
								value="<?= $data['no_telp'] ?>" required>
						</div>
					</div>
					<div class="form-group text-end">
						<a href="data.php" class="btn btn-warning"><em class="ni ni-chevron-left me-1"></em>
							Kembali</a>
						<input type="submit" name="edit" value="Simpan" class="btn btn-primary">
					</div>
				</form>
			</div>
		</div>
	</div>
</div>



<?php include_once('../partials/_footer.php'); ?>