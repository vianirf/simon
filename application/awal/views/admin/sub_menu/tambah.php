<button class="btn btn-primary" data-toggle="modal" data-target="#Tambah">
    <i class="fa fa-plus"></i> Tambah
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
echo form_open(base_url('admin/sub_menu'));
?>

<div class="form-group">
<label>Menu Utama</label>
<select name="id_menu" class="form-control">
	<?php foreach($menu as $menu) { ?>
	<option value="<?php echo $menu->id_menu ?>"><?php echo $menu->nama_menu ?></option>
	<?php } ?>
</select>
</div>

<div class="form-group">
<labe>Nama sub_menu (Mis: Home)</labe>
<input type="text" name="nama_sub_menu" class="form-control" placeholder="Nama sub_menu" value="<?php echo set_value('nama_sub_menu') ?>" required>
</div>

<div class="form-group">
<labe>Link</labe>
<input type="url" name="link" class="form-control" placeholder="<?php echo base_url() ?>" value="<?php echo set_value('link') ?>" required>
</div>

<div class="form-group">
<label>Nomor Urut Menu</label>
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo set_value('urutan') ?>" required>
</div>

<div class="form-group">
<label>Target sub_menu saat dibuka</label>
<select name="target" class="form-control">
	<option value="">Target sub_menu</option>
	<option value="_blank">Blank (Membuka Tab Baru)</option>
</select>
</div>

<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    
    

</div>
</div>
</div>
</div>
