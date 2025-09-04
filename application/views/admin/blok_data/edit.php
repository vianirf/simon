  <?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/blok_data/edit/'.$blok_data->id_blok_data));
?>

<div class="form-group">
<input type="text" name="nama_blok_data" class="form-control" placeholder="Nama Blok Data" value="<?php echo $blok_data->nama_blok_data ?>" required>
</div>

<div class="form-group">
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $blok_data->urutan ?>" required>
</div>

<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

