<?php 

// Error upload file
if(isset($error)) {
  echo '<div class="alert alert-warning">';
  echo $error;
  echo '</div>';
}

// validasi
echo validation_errors('<div class="alert alert-warning">','</div>');

// Buka form
echo form_open_multipart('admin/pelayanan/edit/'.$pelayanan->id_pelayanan);
?>

<div class="col-md-8">

	<div class="form-group form-group-lg">
		<label>Judul pelayanan</label>
		<input type="text" name="judul_pelayanan" class="form-control" placeholder="Judul pelayanan" value="<?php echo $pelayanan->judul_pelayanan ?>" required>
	</div>

</div>



<div class="col-md-4">
  <div class="form-group">
    <label>Upload gambar</label>
    <input type="file" name="gambar" class="form-control">
  </div>
</div>

<div class="col-md-12">

  <div class="form-group">
    <label>Alur Pelayanan</label>
    <input type="file" name="isi_pelayanan" class="form-control" placeholder="alur pelayanan" required="required">
  </div>

  <div class="form-group">
    <label>Upload foto</label>
    <input type="file" name="gambar" class="form-control">
  </div>

  <div class="form-group">
    <input type="submit" name="submit" class="btn btn-success btn-lg" value="ubah data">
    <input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
  </div>


</div>


<?php 
// form close
echo form_close();
?>
