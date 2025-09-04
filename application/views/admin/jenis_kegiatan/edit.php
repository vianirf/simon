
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
echo form_open_multipart(base_url('admin/jenis_kegiatan/edit/'.$kegiatan->id_jenis_keg));
?>

<div class="col-md-6">

	<div class="form-group form-group-lg">
		<label>nama kegiatan</label>
		<input type="text" name="nama_kegiatan" class="form-control" placeholder="kegiatan" value="<?php echo $kegiatan->nama_kegiatan ?>">
	</div>

	<div class="form-group form-group-lg">
		<label>keterangan</label>
		<input type="text" name="keterangan" class="form-control" placeholder="" value="<?php echo $kegiatan->keterangan ?>">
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