
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kategori_statistik/edit_parameter/'.$parameter_statistik->id_parameter_statistik));
?>

<div class="form-group">
	<label>Nomor urut tampil</label>
	<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $parameter_statistik->urutan ?>">
</div>

<div class="form-group">
	<label>Nama Parameter</label>
	<input type="text" name="nama_parameter_statistik" class="form-control" placeholder="Nama parameter statistik" value="<?php echo $parameter_statistik->nama_parameter_statistik ?>" required>
</div>



<div class="form-group">
	<label>Keterangan</label>
	<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $parameter_statistik->keterangan ?></textarea>
</div>


<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>
