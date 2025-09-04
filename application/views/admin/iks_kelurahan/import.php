<?php
// Validasi error
echo validation_errors('<div class="alert alert-success">','</div>');

// Notifikasi
if($this->session->flashdata('sukses')) {
	echo '<div class="alert alert-success">';
	echo $this->session->flashdata('sukses');
	echo '</div>';
}

// Form open
echo form_open_multipart(base_url('admin/iks_kelurahan/import'));
?>


<div class="col-md-6">

	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
				<label>Periode Tahun</label>
				<input type="number" name="tahun" class="form-control" placeholder="Tahun" value="<?php echo set_value('tahun') ?>" required>
			</div>
		</div>

		<div class="col-md-6">
			<div class="form-group">
				<label>Periode Bulan</label>
				<select name="bulan" class="form-control select2" required="required">
					<option value="">Pilih Bulan</option>
					<option value="01">Januari</option>
					<option value="02">Februari</option>
					<option value="03">Maret</option>
					<option value="04">April</option>
					<option value="05">Mei</option>
					<option value="06">Juni</option>
					<option value="07">Juli</option>
					<option value="08">Agustus</option>
					<option value="09">September</option>
					<option value="10">Oktober</option>
					<option value="11">November</option>
					<option value="12">Desember</option>
				</select>
			</div>
		</div>
	</div>

	<div class="form-group">
		<label>Upload File Excel</label>
		<input type="file" name="gambar" class="form-control" placeholder="Upload file excel" required="required">
	</div>

	<div class="form-group btn-group">
		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
		<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
	</div>

</div>

<div class="col-md-6">
	<br>
	<div class="alert alert-warning text-center">
		<p><i class="fa fa-warning fa-2x"></i></p>
		<h3>PERINGATAN</h3>
		<p>Pastikan Template Excel yang akan Anda import sudah sesuai dengan standar. <a href="template-iks_kelurahan.xlsx"><i class="fa fa-download"></i> Unduh Template IKS Kelurahan Format Excel</a></p>
	</div>
</div>

<?php
// Close form
echo form_close();
?>

<script>
	$("#id_rw").chained("#id_kelurahan");
</script>

<script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>
