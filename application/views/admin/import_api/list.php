<div class="alert alert-warning text-center">
	<p><i class="fa fa-warning fa-3x"></i></p>
	<br>
	<h4>PERHATIAN</h4>
	<p>Data yang diimport dari <strong>EIS</strong> adalah data terbaru pada hari ini tanggal <?php echo date('d-m-Y') ?>.</p>
	<p>Data pada bulan yang sama otomatis akan ter-update, jika bulan berbeda dan belum tersimpan di database, maka akan ditambahkan sebagai data baru.</p>

	<h4>Yakin ingin mengimport data dari EIS?</h4>
</div>
<hr>
<p class="text-center">
	<div class="btn-group text-center">
		<a href="<?php echo base_url('admin/import_api/import') ?>" class="btn btn-success btn-lg">
			<i class="fa fa-download"></i> Ya, Import data IKS dari EIS
		</a>
		<a href="<?php echo base_url('admin/iks') ?>" class="btn btn-info btn-lg">
			<i class="fa fa-backward"></i> Tidak, Kembali
		</a>
	</div>
</p>