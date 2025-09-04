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
echo form_open_multipart(base_url('admin/iks/import'));
?>


<div class="col-md-6">

	<div class="form-group">
		<label>Kelurahan</label>
		<select name="id_kelurahan" class="form-control" id="id_kelurahan"  onchange="showUser(this.value)" required="required">
			<option value="">-Pilih-</option>

			<?php foreach($kelurahan as $kelurahan) { ?>
				<option value="<?php echo $kelurahan->id_kelurahan ?>" 

					<?php if(isset($_POST->id_kelurahan) && $_POST->id_kelurahan==$kelurahan->id_kelurahan) 
					{ 
						echo "selected"; 
					} ?>
					>
					<?php echo $kelurahan->nama_kelurahan ?>
				</option>
			<?php } ?>
		</select>
	</div>

<!-- 

	<div class="form-group">
		<label>RW</label>
		<select name="id_rw" class="form-control select2" id="id_rw"  required="required">
			<option value="">-Pilih RW-</option>

			<?php foreach($rw as $rw) { ?>
				<option value="<?php echo $rw->id_rw ?>" class="<?php echo $rw->id_kelurahan ?>" 

					<?php if(isset($_POST->id_rw) && $_POST->id_rw==$rw->id_rw) 
					{ 
						echo "selected"; 
					} ?>
					>
					<?php echo $rw->rw ?>

				</option>
			<?php } ?>

		</select>
	</div> -->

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
		<p>Pastikan Template Excel yang akan Anda import sudah sesuai dengan standar. <a href="template-iks.xlsx"><i class="fa fa-download"></i> Unduh Template IKS Format Excel</a></p>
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
