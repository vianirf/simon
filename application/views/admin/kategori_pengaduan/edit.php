
    
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kategori_pengaduan/edit/'.$kategori_pengaduan->id_kategori_pengaduan));
?>

<div class="form-group">
<labe>Nama kategori_pengaduan (Mis: Home)</labe>
<input type="text" name="nama_kategori_pengaduan" class="form-control" placeholder="Nama kategori_pengaduan" value="<?php echo $kategori_pengaduan->nama_kategori_pengaduan ?>" required>
</div>

<div class="form-group">
<label>Nomor Urut Menu</label>
<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $kategori_pengaduan->urutan ?>" required>
</div>

<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

