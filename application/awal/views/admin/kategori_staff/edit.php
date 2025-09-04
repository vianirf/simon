  <?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kategori_staff/edit/'.$kategori_staff->id_kategori_staff));
?>

<div class="form-group">
<input type="text" name="nama_kategori_staff" class="form-control" placeholder="Nama kategori staff" value="<?php echo $kategori_staff->nama_kategori_staff ?>" required>
</div>

<div class="form-group">
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $kategori_staff->urutan ?>" required>
</div>

<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

