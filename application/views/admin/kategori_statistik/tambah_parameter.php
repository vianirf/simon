<button class="btn btn-success btn-lg" data-toggle="modal" data-target="#Tambah">
    <i class="fa fa-plus"></i> Tambah Parameter
</button>
<a href="<?php echo base_url('admin/kategori_statistik') ?>" class="btn btn-info btn-lg"><i class="fa fa-backward"></i> Kembali</a>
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
echo form_open(base_url('admin/kategori_statistik/parameter/'.$kategori_statistik->id_kategori_statistik));
?>

<div class="form-group">
	<label>Nomor urut tampil</label>
	<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php if(isset($_POST['urutan'])) { echo set_value('urutan'); }elseif($parameter_statistik) { echo count($parameter_statistik)+1; }else{ echo 1; } ?>">
</div>

<div class="form-group">
	<label>Nama Parameter</label>
	<input type="text" name="nama_parameter_statistik" class="form-control" placeholder="Nama parameter statistik" value="<?php echo set_value('nama_parameter_statistik') ?>" required>
</div>

<div class="form-group">
	<label>Keterangan</label>
	<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo set_value('keterangan') ?></textarea>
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
