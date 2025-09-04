
    
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/menu/edit/'.$menu->id_menu));
?>

<div class="form-group">
<labe>Nama menu (Mis: Home)</labe>
<input type="text" name="nama_menu" class="form-control" placeholder="Nama menu" value="<?php echo $menu->nama_menu ?>" required>
</div>

<div class="form-group">
<labe>Link</labe>
<input type="url" name="link" class="form-control" placeholder="<?php echo base_url() ?>" value="<?php echo $menu->link ?>" required>
</div>

<div class="form-group">
<label>Nomor Urut Menu</label>
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $menu->urutan ?>" required>
</div>

<div class="form-group">
<label>Target menu saat dibuka</label>
<select name="target" class="form-control">
	<option value="">Target menu</option>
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

