<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
	<div class="nk-block nk-block-lg">
		<div class="nk-block-head">
			<div class="nk-block-head-content">
				<h4 class="nk-block-title">Poliklinik</h4>
				<div class="nk-block-des">
					<p>Data Poliklinik</p>
				</div>

				<div class="card card-bordered card-preview mt-2">
					<div class="card-inner">
						<div class="nk-block nk-block-lg">
							<div class="nk-block-head">
								<div class="pull-right">
									<a href="generate.php" class="btn btn-primary mb-3">
										<em class="ni ni-plus me-1"></em> Tambah Poli
									</a>

									<form method="post" name="proses">

										<table
											class="datatable-init-export table-responsive table-bordered nowrap table">
											<thead>
												<tr>
													<th>No.</th>
													<th>Nama Poli</th>
													<th>Lokasi</th>
													<th>
														<center>
															<input type="checkbox" id="select_all" value="">
														</center>
													</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												$sql_poli = mysqli_query($con, "SELECT * FROM tb_poliklinik ORDER BY nama_poli ASC") or die(mysqli_error($con));
												if (mysqli_num_rows($sql_poli) > 0) {
													while ($data = mysqli_fetch_array($sql_poli)) { ?>
														<tr>
															<td><?= $no++; ?>.</td>
															<td><?= $data['nama_poli']; ?></td>
															<td><?= $data['lokasi']; ?></td>
															<td align="center">
																<input type="checkbox" name="checked[]" class="check"
																	value="<?= $data['id_poli']; ?>">
															</td>
														</tr>
														<?php
													}
												} else {
													echo "<tr><td colspan=\"4\" align=\"center\">Data tidak ditemukan</td></tr>";
												}
												?>
											</tbody>
										</table>
								</div>
							</div>
						</div>

						<div class="nk-block nk-block-lg">
							<div class="d-flex justify-content-start">
								<button class="btn btn-warning me-1" onclick="edit()">
									<em class="icon ni ni-edit"></em>
								</button>
								<button class="btn btn-danger" onclick="hapus()">
									<em class="icon ni ni-trash"></em>
								</button>
							</div>
						</div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<script>
			$(document).ready(function () {
				$('#select_all').on('click', function () {
					if (this.checked) {
						$('.check').each(function () {
							this.checked = true;
						})
					}
					else {
						$('.check').each(function () {
							this.checked = false;
						})
					}
				});
				$('.check').on('click', function () {
					if ($('.check:checked').length == $('.check').length) {
						$('#select_all').prop('checked', true)
					}
					else {
						$('#select_all').prop('checked', false)
					}
				})
			})

			function edit() {
				document.proses.action = 'edit.php';
				document.proses.submit();
			}

			function hapus() {
				var conf = confirm('Yakin akan menghapus data?');
				if (conf) {
					document.proses.action = 'del.php';
					document.proses.submit();
				}
			}
		</script>

		<?php include_once('../partials/_footer.php'); ?>