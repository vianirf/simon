
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kategori_statistik/edit/'.$kategori_statistik->id_kategori_statistik));
?>

<div class="form-group">
<select name="id_blok_data" class="form-control">
	<?php foreach($blok_data as $blok_data) { ?>
	<option value="<?php echo $blok_data->id_blok_data ?>" <?php if($blok_data->id_blok_data==$kategori_statistik->id_blok_data) { echo "selected"; } ?>>
		<?php echo $blok_data->nama_blok_data ?>
	</option>
	<?php } ?>
</select>
</div>

<div class="form-group">
<input type="text" name="nama_kategori_statistik" class="form-control" placeholder="Nama kategori statistik" value="<?php echo $kategori_statistik->nama_kategori_statistik ?>" required>
</div>

<div class="form-group">
<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $kategori_statistik->keterangan ?></textarea>
</div>

<div class="form-group">
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $kategori_statistik->urutan ?>" required>
</div>



<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

