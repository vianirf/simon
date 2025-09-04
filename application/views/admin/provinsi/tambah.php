<button class="btn btn-primary" data-toggle="modal" data-target="#Tambah">
    <i class="fa fa-plus"></i> Tambah
</button>
<div class="modal fade" id="Tambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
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
echo form_open(base_url('admin/provinsi'));
?>
<div class="col-md-6">
<div class="form-group">
<label>Nama Provinsi</label>
<input type="text" name="nama_provinsi" class="form-control" placeholder="Nama Provinsi" value="<?php echo set_value('nama_provinsi') ?>" required>
</div>

<div class="form-group">
<label>Kode Provinsi</label>
<input type="number" name="id_provinsi" class="form-control" placeholder="Kode Provinsi" value="<?php echo set_value('id_provinsi') ?>" required>
</div>

<div class="form-group">
<label>Latitude</label>
<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo set_value('latitude') ?>">
</div>

<div class="form-group">
<label>Longitude</label>
<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo set_value('longitude') ?>">
</div>

<div class="form-group">
<label>Keterangan</label>
<input type="text" name="keterangan" class="form-control" placeholder="Keterangan" value="<?php echo set_value('keterangan') ?>">
</div>
</div>

<div class="col-md-6">
<div class="alert alert-info">
	<div class="form-group">
	<label>Kode Highmap</label>
	<input type="text" name="kode_highmap" class="form-control" placeholder="Kode Highmap" value="<?php echo set_value('kode_highmap') ?>">
	</div>

	<div class="form-group">
	<label>Name Highmap</label>
	<input type="text" name="name_highmap" class="form-control" placeholder="Name Highmap" value="<?php echo set_value('name_highmap') ?>">
	</div>

	<div class="form-group">
	<label>Number Highmap</label>
	<input type="text" name="nomor_highmap" class="form-control" placeholder="nomor_highmap" value="<?php echo set_value('nomor_highmap') ?>">
	</div>
</div>

<div class="form-group">
<label>Kode Unik</label>
<input type="text" name="kode_provinsi" class="form-control" placeholder="Kode Unik" value="<?php echo set_value('kode_provinsi') ?>">
</div>


<div class="form-group">
<label>Aktif/Non Aktif</label>
<select name="aktif" class="form-control">
	<option value="1">Aktif</option>
	<option value="2">Non Aktif</option>
</select>
</div>
</div>

<div class="col-md-12">
<div class="form-group text-center">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
<button type="button" class="btn btn-default btn-lg" data-dismiss="modal">Close</button>
</div>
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
