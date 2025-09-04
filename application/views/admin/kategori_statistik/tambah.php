<button class="btn btn-success btn-lg" data-toggle="modal" data-target="#Tambah">
    <i class="fa fa-plus"></i> Tambah Baru
</button>
<div class="modal fade" id="Tambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    <h4 class="modal-title" id="myModalLabel">Tambah data?</h4>
</div>
<div class="modal-body">
    
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kategori_statistik'));
?>

<div class="form-group">
<select name="id_blok_data" class="form-control">
	<?php foreach($blok_data as $blok_data) { ?>
	<option value="<?php echo $blok_data->id_blok_data ?>">
		<?php echo $blok_data->nama_blok_data ?>
	</option>
	<?php } ?>
</select>
</div>

<div class="form-group">
<input type="text" name="nama_kategori_statistik" class="form-control" placeholder="Nama kategori statistik" value="<?php echo set_value('nama_kategori_statistik') ?>" required>
</div>

<div class="form-group">
<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo set_value('keterangan') ?></textarea>
</div>

<div class="form-group">
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo set_value('urutan') ?>">
</div>

<div class="form-group text-right">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
<button type="button" class="btn btn-default btn-lg" data-dismiss="modal">Close</button>
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

</div>
<div class="modal-footer">
    
    
    

</div>
</div>
</div>
</div>
