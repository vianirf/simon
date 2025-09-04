
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Error upload
if(isset($error)) {
	echo '<div class="alert alert-warning">';
	echo $error;
	echo '</div>';
}

// Form open
echo form_open_multipart(base_url('admin/penyakit/tambah'));
?>

<div class="col-md-8">

	<div class="form-group form-group-lg">
		<label>Nama Penyakit</label>
		<input type="text" name="nama_penyakit" class="form-control" placeholder="isi nama penyakit " value="<?php echo set_value('nama_penyakit') ?>">
	</div>

	<div class="form-group">
		<label>Upload icon</label>
		<input type="file" name="icon" class="form-control" required="required" placeholder="Upload icon">
	</div>
</div>


<div class="col-md-12">

	<div class="form-group">
		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
		<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
	</div>

</div>

<?php
// Form close
echo form_close();
?>