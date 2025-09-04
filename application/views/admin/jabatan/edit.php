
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
echo form_open_multipart(base_url('admin/jabatan/edit/'.$jabatan->id_jabatan));
?>

<div class="col-md-6">

	<div class="form-group form-group-lg">
		<label>nama jabatan</label>
		<input type="text" name="nama_jabatan" class="form-control" placeholder="jabatan" value="<?php echo $jabatan->nama_jabatan ?>">
	</div>


	<div class="form-group">
		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
		<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
	</div>

</div>

<?php
// Form close
echo form_close();
?>