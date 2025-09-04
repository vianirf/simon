  <?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kecamatan/edit/'.$kecamatan->id_kecamatan));
?>


<div class="form-group">
<label>Nama Kecamatan</label>
<input type="text" name="nama_kecamatan" class="form-control" placeholder="Nama Kecamatan" value="<?php echo $kecamatan->nama_kecamatan ?>" required>
</div>

<div class="form-group">
<label>Kode Kecamatan</label>
<input type="number" name="id_kecamatan" class="form-control" placeholder="Kode Kecamatan" value="<?php echo $kecamatan->id_kecamatan ?>" required>
</div>

<div class="form-group">
<label>Latitude</label>
<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo $kecamatan->latitude ?>">
</div>

<div class="form-group">
<label>Longitude</label>
<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo $kecamatan->longitude ?>">
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $kecamatan->keterangan ?></textarea>
</div>

<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

<script>
$("#id_kabupaten").chained("#id_kecamatan");
</script>
