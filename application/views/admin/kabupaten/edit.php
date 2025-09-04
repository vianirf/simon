  <?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/kabupaten/edit/'.$kabupaten->id_kabupaten));
?>

<div class="form-group">
<label>Provinsi</label><br>
<select name="id_provinsi" class="form-control select2" style="width:100%;">
	<?php foreach($provinsi as $provinsi) { ?>
	<option value="<?php echo $provinsi->id_provinsi ?>" <?php if($kabupaten->id_provinsi==$provinsi->id_provinsi) { echo "selected"; } ?>>
		<?php echo $provinsi->id_provinsi ?> - <?php echo $provinsi->nama_provinsi ?>
	</option>
	<?php } ?>
</select>
</div>

<div class="form-group">
<label>Nama Kabupaten</label>
<input type="text" name="nama_kabupaten" class="form-control" placeholder="Nama Kabupaten" value="<?php echo $kabupaten->nama_kabupaten ?>" required>
</div>

<div class="form-group">
<label>Kode Kabupaten</label>
<input type="number" name="id_kabupaten" class="form-control" placeholder="Kode Kabupaten" value="<?php echo $kabupaten->id_kabupaten ?>" required>
</div>

<div class="form-group">
<label>Aktif/Non Aktif</label>
<select name="aktif" class="form-control">
	<option value="1">Aktif</option>
	<option value="2" <?php if($kabupaten->aktif==0) { echo "selected"; } ?>>Non Aktif</option>
</select>
</div>

<div class="form-group">
<label>Latitude</label>
<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo $kabupaten->latitude ?>">
</div>

<div class="form-group">
<label>Longitude</label>
<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo $kabupaten->longitude ?>">
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $kabupaten->keterangan ?></textarea>
</div>

<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

