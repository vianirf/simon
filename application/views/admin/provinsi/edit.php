  <?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
echo form_open(base_url('admin/provinsi/edit/'.$provinsi->id_provinsi));
?>
<div class="col-md-6">
<div class="form-group">
<label>Nama Provinsi</label>
<input type="text" name="nama_provinsi" class="form-control" placeholder="Nama Provinsi" value="<?php echo $provinsi->nama_provinsi ?>" required>
</div>

<div class="form-group">
<label>Kode Provinsi</label>
<input type="number" name="id_provinsi" class="form-control" placeholder="Kode Provinsi" value="<?php echo $provinsi->id_provinsi ?>" required>
</div>

<div class="form-group">
<label>Latitude</label>
<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo $provinsi->latitude ?>">
</div>

<div class="form-group">
<label>Longitude</label>
<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo $provinsi->longitude ?>">
</div>

<div class="form-group">
<label>Keterangan</label>
<input type="text" name="keterangan" class="form-control" placeholder="Keterangan" value="<?php echo $provinsi->keterangan ?>">
</div>

<div class="form-group">
<label>Kode Unik</label>
<input type="text" name="kode_provinsi" class="form-control" placeholder="Kode Unik" value="<?php echo $provinsi->kode_provinsi ?>">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Aktif/Non Aktif</label>
<select name="aktif" class="form-control">
	<option value="1">Aktif</option>
	<option value="2" <?php if($provinsi->aktif==0) { echo "selected"; } ?>>Non Aktif</option>
</select>
</div>

<div class="alert alert-info">
	<div class="form-group">
	<label>Kode Highmap</label>
	<input type="text" name="kode_highmap" class="form-control" placeholder="Kode Highmap" value="<?php echo $provinsi->kode_highmap ?>">
	</div>

	<div class="form-group">
	<label>Name Highmap</label>
	<input type="text" name="name_highmap" class="form-control" placeholder="Name Highmap" value="<?php echo $provinsi->name_highmap ?>">
	</div>

	<div class="form-group">
	<label>Number Highmap</label>
	<input type="text" name="nomor_highmap" class="form-control" placeholder="nomor_highmap" value="<?php echo $provinsi->nomor_highmap ?>">
	</div>
</div>

<div class="form-group text-left">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
</div>
</div>
<div class="clearfix"></div>

<?php
// Form close 
echo form_close();
?>

