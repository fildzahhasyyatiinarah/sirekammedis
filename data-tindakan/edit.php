<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-md mx-auto">
	<div class="nk-block nk-block-lg">
		<div class="nk-block-head">
			<div class="nk-block-head-content">
				<h4 class="nk-block-title">Edit Tindakan</h4>
				<div class="nk-block-des">
					<p>Silahkan Edit Data Tindakan</p>
				</div>
			</div>
		</div>
		<div class="card card-bordered card-preview">
			<div class="card-inner">
				<?php
				$id = @$_GET['id'];
				$sql_diagnosis = mysqli_query($con, "SELECT * FROM tb_tindakan WHERE id_tindakan='$id'") or die(mysqli_error($con));
				$data = mysqli_fetch_array($sql_diagnosis);
				?>
				<form action="proses.php" method="post" class="form-validate is-alter">
					<div class="form-group">
						<label class="form-label" for="nama_tindakan">Nama Tindakan</label>
						<div class="form-control-wrap">
							<input type="hidden" name="id_tindakan" value="<?= $data['id_tindakan'] ?>">
							<input type="text" class="form-control" id="nama_tindakan" name="nama_tindakan"
								value="<?= $data['nama_tindakan'] ?>" required autofocus>
						</div>
					</div>
					<div class="form-group">
						<label class="form-label" for="deskripsi_tindakan">Deskripsi Tindakan</label>
						<div class="form-control-wrap">
							<textarea class="form-control" id="deskripsi_tindakan" name="deskripsi_tindakan" required><?= $data['deskripsi_tindakan'] ?></textarea>
						</div>
					</div>
					<div class="form-group text-end">
						<a href="data.php" class="btn btn-warning"><em class="icon ni ni-chevron-left me-1"></em>Kembali</a>
						<input type="submit" name="edit" value="Simpan" class="btn btn-primary">
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php include_once('../partials/_footer.php'); ?>
