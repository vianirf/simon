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
echo form_open(base_url('admin/kelurahan'));
?>

<div class="form-group">
<label>Provinsi</label><br>
<select name="id_provinsi" class="form-control select2" style="width:100%;" id="id_provinsi">
	<?php foreach($provinsi as $provinsi) { ?>
	<option value="<?php echo $provinsi->id_provinsi ?>">
		<?php echo $provinsi->id_provinsi ?> - <?php echo $provinsi->nama_provinsi ?>
	</option>
	<?php } ?>
</select>
</div>

<div class="form-group">
<label>kelurahan</label><br>
<select name="id_kelurahan" class="form-control select2" style="width:100%;" id="id_kelurahan">
	<?php foreach($kelurahan as $kelurahan) { ?>
	<option value="<?php echo $kelurahan->id_kelurahan ?>" class="<?php echo $kelurahan->id_provinsi ?>">
		<?php echo $kelurahan->id_kelurahan ?> - <?php echo $kelurahan->nama_kelurahan ?>
	</option>
	<?php } ?>
</select>
</div>

<div class="form-group">
<label>Nama kelurahan</label>
<input type="text" name="nama_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo set_value('nama_kelurahan') ?>" required>
</div>

<div class="form-group">
<label>Kode kelurahan</label>
<input type="number" name="id_kelurahan" class="form-control" placeholder="Kode kelurahan" value="<?php echo set_value('id_kelurahan') ?>" required>
</div>

<div class="form-group">
<label>Aktif/Non Aktif</label>
<select name="aktif" class="form-control">
	<option value="1">Aktif</option>
	<option value="2">Non Aktif</option>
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

<script>
$("#id_kelurahan").chained("#id_kelurahan");
</script>

