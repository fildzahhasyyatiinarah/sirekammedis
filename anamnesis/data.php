<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
	<div class="nk-block nk-block-lg">
		<div class="nk-block-head">
			<div class="nk-block-head-content">
				<h4 class="nk-block-title">Data Anamnesis</h4>
			</div>
		</div>
		<div class="card card-bordered card-preview">
			<div class="card-inner">
				<?php if ($_SESSION['user']['role_id'] == '3'): ?>

					<?php if (isset($_GET['id']) && !empty($_GET['id'])): ?>
						<li>
							<a href="../anamnesis/add.php?id_pasien=<?= $_GET['id'] ?>" class="btn btn-success">
								<em class="icon ni ni-edit"></em><span>Anamnesis</span>
							</a>
						</li>
					<?php endif; ?>
				<?php endif; ?>
				<form method="post" name="proses">
					<table class="datatable-init table-bordered table nowrap table" data-export-title="Export"
						id="anamnesis">
						<thead>
							<tr class="table-light">
								<th class="text-center">
									<input type="checkbox" id="select_all">
								</th>
								<th class="text-center">No.</th>
								<th class="text-center">Nama Pasien</th>
								<th class="text-center">Keluhan Utama</th>
								<th class="text-center">Riwayat Penyakit Sekarang</th>
								<th class="text-center">Alergi</th>
								<th class="text-center">Riwayat Penyakit Dahulu</th>
								<th class="text-center no-export"><em class="icon ni ni-setting"></em></th>
							</tr>
						</thead>
						<tbody>
							<?php
							require_once "../_config/config.php";
							$no = 1;
							$sql_poli = mysqli_query($con, "
                                    SELECT a.*, p.nama_pasien 
                                    FROM tb_anamnesis a 
                                    JOIN tb_pasien p ON a.id_pasien = p.id_pasien
                                ") or die(mysqli_error($con));
							while ($data = mysqli_fetch_array($sql_poli)) { ?>
								<tr>
									<td class="text-center">
										<input type="checkbox" name="checked[]" class="check"
											value="<?= $data['id_anamnesis']; ?>">
									</td>
									<td class="text-center"><?= $no++; ?>.</td>
									<td><?= $data['nama_pasien']; ?></td>
									<td><?= $data['keluhan_utama']; ?></td>
									<td><?= $data['riwayat_penyakit_sekarang']; ?></td>
									<td><?= $data['alergi']; ?></td>
									<td><?= $data['riwayat_penyakit_dahulu']; ?></td>
									<td class="text-center">
										<a href="edit.php?id=<?= $data['id_anamnesis']; ?>"
											class="btn btn-warning btn-xs rounded-pill">
											<em class="icon ni ni-edit"></em>
										</a>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</form>
				<div class="mt-3">
					<button class="btn btn-danger btn-sm" onclick="hapus()">
						<em class="ni ni-trash me-1"></em> Hapus
					</button>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(function () {
		$('#select_all').on('click', function () {
			$('.check').prop('checked', this.checked);
		});

		$('.check').on('click', function () {
			$('#select_all').prop('checked', $('.check:checked').length === $('.check').length);
		});
	});

	function hapus() {
		var conf = confirm('Yakin akan menghapus data?');
		if (conf) {
			document.proses.action = 'del.php';
			document.proses.submit();
		}
	};
</script>

<?php include_once('../partials/_footer.php'); ?>