<?php
include_once('../partials/_header.php');

$id = @$_GET['id'];
$tindakan_icd_q = mysqli_query($con, "SELECT id_tindakan FROM tb_tindakan_icd WHERE id_rm = '$id'") or die(mysqli_error($con));
$tindakan_icd_data = mysqli_fetch_assoc($tindakan_icd_q);
// Ambil jadwal terapi untuk dokter yang bersangkutan
// Ambil semua jadwal terapi
$sql_jadwal = mysqli_query($con, "SELECT jadwal FROM tb_rekammedis") or die(mysqli_error($con));
$jadwal = $data['jadwal'] ?? ''; // Cek apakah ada nilai jadwal
$jadwal_value = ($jadwal) ? date('Y-m-d\TH:i', strtotime($jadwal)) : ''; // Jika kosong, biarkan kosong
?>

<div class="nk-block nk-block-lg">
	<div class="nk-block-head">
		<div class="nk-block-head-content">
			<div class="nk-block-between g-3">
				<div class="nk-block-head-content">
					<h4 class="nk-block-title">Edit Rekam Medis</h4>
					<div class="nk-block-des text-soft">
						<p>Edit Data Rekam Medis</p>
					</div>


				</div>
				<!-- <div class="nk-block-head-content">
					<ul class="nk-block-tools g-3">
						<?php
						$id = @$_GET['id'];
						if ($_SESSION['user']['role_id'] == '2'): ?>
							<?php if ($tindakan_icd_data): ?>
								<a href="../tindakan-icd/edit.php?id=<?= $tindakan_icd_data['id_tindakan'] ?>&id_rm=<?= $id ?>"
									class="btn btn-warning me-1">
									<em class="icon ni ni-edit me-1"></em>Edit Tindakan ICD
								</a>
							<?php else: ?>
								<a href="../tindakan-icd/add.php?id_rm=<?= $id ?>" class="btn btn-success me-1">
									<em class="icon ni ni-plus me-1"></em> Tambah Tindakan ICD
								</a>
							<?php endif; ?>

							<a href="../terapi/add.php?id_rm=<?= $id ?>" class="btn btn-primary">
								<em class="icon ni ni-focus me-1"></em> Atur Terapi
							</a>
						<?php endif; ?>

					</ul>
				</div> -->
			</div>
		</div>
	</div>

	<div class="card card-bordered">
		<div class="card-inner">
			<!-- Tampilkan Semua Jadwal Terapi -->
			<?php
			$sql_rekammedis = mysqli_query($con, "SELECT * FROM tb_rekammedis 
      LEFT JOIN tb_poliklinik ON tb_rekammedis.id_poli = tb_poliklinik.id_poli 
      LEFT JOIN tb_pasien ON tb_rekammedis.id_pasien = tb_pasien.id_pasien 
      LEFT JOIN tb_dokter ON tb_rekammedis.id_dokter = tb_dokter.id_dokter 
      LEFT JOIN tb_jenis_terapi ON tb_rekammedis.id_terapi = tb_jenis_terapi.id_jenis_terapi 
      LEFT JOIN tb_tindakan ON tb_rekammedis.id_tindakan = tb_tindakan.id_tindakan 
      LEFT JOIN diagnosis ON tb_rekammedis.id_diagnosis = diagnosis.id_diagnosis 
      WHERE id_rm ='$id'") or die(mysqli_error($con));

			$data = mysqli_fetch_array($sql_rekammedis);
			?>
			<form action="proses.php" method="post">
				<input type="hidden" name="id" value="<?= $data['id_rm'] ?>">

				<?php if ($_SESSION['user']['role_id'] == '3'): ?>
					<div class="row g-4">
						<div class="col-md-6">
							<div class="form-group">
								<label for="tgl" class="form-label">Tanggal Periksa</label>
								<input type="date" name="tgl" id="tgl" class="form-control"
									value="<?= $data['tgl_periksa'] ?>" required>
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
										$select = ($data['id_poli'] == $data_poli['id_poli']) ? 'selected' : '';
										echo '<option ' . $select . ' value="' . $data_poli['id_poli'] . '">' . $data_poli['nama_poli'] . '</option>';
									} ?>
								</select>
							</div>
						</div>

						<div class="col-12">
							<div class="form-group">
								<label for="keluhan" class="form-label">Keluhan</label>
								<textarea name="keluhan" id="keluhan" class="form-control" rows="3"
									required><?= $data['keluhan'] ?></textarea>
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
										$select = ($data['id_pasien'] == $data_pasien['id_pasien']) ? 'selected' : '';
										echo '<option ' . $select . ' value="' . $data_pasien['id_pasien'] . '">' . $data_pasien['nama_pasien'] . '</option>';
									}
									?>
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
										$select = ($data['id_dokter'] == $data_dokter['id_dokter']) ? 'selected' : '';
										echo '<option ' . $select . ' value="' . $data_dokter['id_dokter'] . '">' . $data_dokter['nama_dokter'] . '</option>';
									} ?>
								</select>
							</div>
						</div>

						<!-- Diagnosis, terapi, dan tindakan ICD hanya bisa dilihat -->
						<div class="col-md-12">
							<label class="form-label">Diagnosis</label>
							<input type="text" class="form-control" value="<?= $data['nama_diagnosis'] ?? '-' ?>" disabled>
						</div>

						<div class="col-md-12">
							<label class="form-label">Terapi</label>
							<input type="text" class="form-control" value="<?= $data['jenis_terapi'] ?? '-' ?>" disabled>
						</div>

						<div class="col-md-12">
							<label class="form-label">Tindakan ICD</label>
							<input type="text" class="form-control" value="<?= $data['nama_tindakan'] ?? '-' ?>" disabled>
						</div>

						<div class="form-group">
							<!-- Tambahkan Obat (Opsional) -->
							<label for="id_obat" class="form-label">Obat</label>

							<?php
							$rm_id = $data['id_rm'];

							// Ambil data obat yang sudah dipakai untuk rekam medis ini
							$obat_data = mysqli_query($con, "SELECT id_obat FROM tb_rm_obat WHERE id_rm = '$rm_id'") or die(mysqli_error($con));
							$used_obat_ids = [];
							while ($row = mysqli_fetch_assoc($obat_data)) {
								$used_obat_ids[] = $row['id_obat'];
							}

							// Cek role user
							$is_staf_medis = ($_SESSION['user']['role_id'] == '3');
							?>

							<select name="obat[]" id="id_obat" class="form-select" multiple <?= $is_staf_medis ? 'disabled' : '' ?>>
								<?php
								$sql_obat = mysqli_query($con, "SELECT * FROM tb_obat ORDER BY nama_obat ASC") or die(mysqli_error($con));
								while ($o = mysqli_fetch_array($sql_obat)) {
									$selected = in_array($o['id_obat'], $used_obat_ids) ? "selected" : "";
									echo '<option value="' . $o['id_obat'] . '" ' . $selected . '>' . $o['nama_obat'] . ' (Stok: ' . $o['stok'] . ')</option>';
								}
								?>
							</select>
						</div>



						<!-- <div class="col-md-12">
							<div class="form-group">
								<label for="tindakan">Jenis Tindakan</label>
								<select name="tindakan" id="tindakan" class="form-select" required>
									<option value="">- Pilih -</option>
									<?php
									$sql_tindakan = mysqli_query($con, "SELECT * FROM tb_tindakan") or die(mysqli_error($con));
									while ($data_tindakan = mysqli_fetch_array($sql_tindakan)) {
										$select = ($data['id_tindakan'] == $data_tindakan['id_tindakan']) ? 'selected' : '';
										echo '<option ' . $select . ' value="' . $data_tindakan['id_tindakan'] . '">' . $data_tindakan['nama_tindakan'] . '</option>';
									} ?>
								</select>
							</div>
						</div> -->


					</div>

				<?php else: ?>
					<input type="hidden" name="tgl" value="<?= $data['tgl_periksa'] ?>">
					<input type="hidden" name="poli" value="<?= $data['id_poli'] ?>">
					<input type="hidden" name="pasien" value="<?= $data['id_pasien'] ?>">
					<input type="hidden" name="keluhan" value="<?= htmlspecialchars($data['keluhan']) ?>">
					<input type="hidden" name="dokter" value="<?= $data['id_dokter'] ?>">

					<!-- Role dokter hanya bisa edit diagnosis -->
					<?php if ($_SESSION['user']['role_id'] == '2'): ?>
						<div class="col-md-12">
							<div class="form-group">
								<label for="diagnosis" class="form-label">Nama Diagnosis</label>
								<select name="diagnosis" id="diagnosis" class="form-select" required>
									<option value="">- Pilih -</option>
									<?php
									$sql_diag = mysqli_query($con, "SELECT * FROM diagnosis") or die(mysqli_error($con));
									while ($data_diag = mysqli_fetch_array($sql_diag)) {
										$select = ($data['id_diagnosis'] == $data_diag['id_diagnosis']) ? 'selected' : '';
										echo '<option ' . $select . ' value="' . $data_diag['id_diagnosis'] . '">' . $data_diag['nama_diagnosis'] . '</option>';
									} ?>
								</select>
							</div>
						</div>

						<div class="form-group mt-3">
							<label for="tindakan" class="form-label">Tindakan ICD</label>
							<select name="tindakan" id="tindakan" class="form-select" required>
								<option value="">- Pilih Tindakan ICD-</option>
								<?php
								$sql_tindakan = mysqli_query($con, "SELECT * FROM tb_tindakan") or die(mysqli_error($con));
								while ($data_tindakan = mysqli_fetch_array($sql_tindakan)) {
									$select = ($data['id_tindakan'] == $data_tindakan['id_tindakan']) ? 'selected' : '';
									echo '<option ' . $select . ' value="' . $data_tindakan['id_tindakan'] . '">' . $data_tindakan['nama_tindakan'] . '</option>';
								} ?>
							</select>
						</div>

						<div class="form-group">
							<label for="id_jenis_terapi" class="form-label">Jenis Terapi</label>
							<select name="id_jenis_terapi" id="id_jenis_terapi" class="form-select" required>
								<option value="">- Pilih Jenis Terapi -</option>
								<?php
								$sql_terapi = mysqli_query($con, "SELECT * FROM tb_jenis_terapi") or die(mysqli_error($con));
								while ($terapi = mysqli_fetch_array($sql_terapi)) {
									$select = ($data['id_jenis_terapi'] == $terapi['id_jenis_terapi']) ? 'selected' : '';
									echo '<option ' . $select . ' value="' . $terapi['id_jenis_terapi'] . '">' . $terapi['jenis_terapi'] . '</option>';
								} ?>
							</select>
						</div>

						<div class="form-group">
							<label for="jadwal" class="form-label">Tanggal dan Waktu Terapi</label>
							<div class="form-control-wrap">
								<input type="datetime-local" name="jadwal" id="jadwal" class="form-control"
									value="<?= date('Y-m-d\TH:i', strtotime($data['jadwal'])) ?>" required>
							</div>
							<button type="button" class="btn btn-info mt-1" data-bs-toggle="modal"
								data-bs-target="#rekamMedisModal">
								<em class="icon ni ni-calendar me-1"></em>Lihat Jadwal
							</button>

							<!-- Modal untuk menampilkan seluruh data rekam medis -->
							<div class="modal fade" id="rekamMedisModal" tabindex="-1" aria-labelledby="rekamMedisModalLabel"
								aria-hidden="true">
								<div class="modal-dialog modal-lg">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="rekamMedisModalLabel">Daftar Rekam Medis</h5>
											<button type="button" class="btn-close" data-bs-dismiss="modal"
												aria-label="Close"></button>
										</div>
										<div class="modal-body">
											<table class="table table-striped">
												<thead>
													<tr>
														<th>ID Dokter</th>
														<th>Jadwal</th>
													</tr>
												</thead>
												<tbody>
													<?php
													// Ambil seluruh data rekam medis
													$sql_rekammedis = mysqli_query($con, "
													SELECT rm.*, d.nama_dokter 
													FROM tb_rekammedis rm 
													JOIN tb_dokter d ON rm.id_dokter = d.id_dokter
													WHERE rm.jadwal IS NOT NULL AND rm.jadwal != '1970-01-01 00:00:00'
												") or die(mysqli_error($con));

													while ($row = mysqli_fetch_assoc($sql_rekammedis)): ?>
														<tr>
															<td><?= htmlspecialchars(string: $row['nama_dokter']) ?></td>
															<td><?= date('Y-m-d H:i', strtotime($row['jadwal'])) ?></td>

														</tr>
													<?php endwhile; ?>
												</tbody>
											</table>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary"
												data-bs-dismiss="modal">Tutup</button>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Tombol untuk membuka modal -->




						<div class="form-group">
							<!-- Tambahkan Obat (Opsional) -->
							<label for="id_obat" class="form-label">Obat</label>

							<?php
							$rm_id = $data['id_rm'];
							$obat_data = mysqli_query($con, "SELECT * FROM tb_rm_obat WHERE id_rm = '$rm_id' LIMIT 1") or die(mysqli_error($con));
							$obat_used = mysqli_fetch_assoc($obat_data);
							?>
							<select name="obat[]" id="id_obat" class="form-select" multiple>
								<?php
								$sql_obat = mysqli_query($con, "SELECT * FROM tb_obat ORDER BY nama_obat ASC") or die(mysqli_error($con));

								// Ambil semua ID obat yang sudah digunakan untuk id_rm ini
								$obat_data = mysqli_query($con, "SELECT id_obat FROM tb_rm_obat WHERE id_rm = '$rm_id'") or die(mysqli_error($con));
								$used_obat_ids = [];
								while ($row = mysqli_fetch_assoc($obat_data)) {
									$used_obat_ids[] = $row['id_obat'];
								}

								// Tampilkan opsi obat
								while ($o = mysqli_fetch_array($sql_obat)) {
									$selected = in_array($o['id_obat'], $used_obat_ids) ? "selected" : "";
									echo '<option value="' . $o['id_obat'] . '" ' . $selected . '>' . $o['nama_obat'] . ' (Stok: ' . $o['stok'] . ')</option>';
								}
								?>
							</select>
							<small class="text-muted">Tekan Ctrl (Windows) / Cmd (Mac) untuk memilih lebih dari satu.</small>
						</div>
					<?php else: ?>
						<input type="hidden" name="diagnosis" value="<?= $data['id_diagnosis'] ?>">
						<input type="hidden" name="tindakan" value="<?= $data['id_tindakan'] ?>">
						<input type="hidden" name="id_jenis_terapi" value="<?= $data['id_jenis_terapi'] ?>">
					<?php endif; ?>
				<?php endif; ?>

				<div class="form-group text-end mt-3">
					<a href="<?= base_url('rekammedis'); ?>" class="btn btn-light me-1"><em
							class="icon ni ni-arrow-left me-1"></em>Kembali</a>
					<button type="submit" name="edit" class="btn btn-primary">
						<em class="icon ni ni-save"></em><span>Simpan</span>
					</button>
				</div>
			</form>
		</div>
	</div>
</div>


<?php include_once('../partials/_footer.php'); ?>