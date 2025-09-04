  <?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kelurahan/edit/'.$kelurahan->id_kelurahan));
?>

<div class="form-group">
<label>Nama kelurahan</label>
<input type="text" name="nama_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo $kelurahan->nama_kelurahan ?>" required>
</div>

<div class="form-group">
<label>Kode kelurahan</label>
<input type="number" name="id_kelurahan" class="form-control" placeholder="Kode kelurahan" value="<?php echo $kelurahan->id_kelurahan ?>" required>
</div>

<div class="form-group">
<label>kelurahan id</label>
<input type="text" name="kelurahan_id" class="form-control" placeholder="Kode kelurahan" value="<?php echo $kelurahan->kelurahan_id ?>" required>
</div>

<div class="form-group">
<label>Latitude</label>
<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo $kelurahan->latitude ?>">
</div>

<div class="form-group">
<label>Longitude</label>
<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo $kelurahan->longitude ?>">
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $kelurahan->keterangan ?></textarea>
</div>

<div class="form-group">
<label>Data Koordinat</label>
<textarea name="json_data" class="form-control" placeholder="Data Koordinat"><?php echo $kelurahan->json_data ?></textarea>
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
$("#id_kelurahan").chained("#id_kelurahan");
</script>
