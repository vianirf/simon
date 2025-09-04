<?php
// Validasi error
echo validation_errors('<div class="alert alert-success">','</div>');

// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}

// Form open
echo form_open(base_url('admin/user/tambah'));
?>

<div class="col-md-4">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" class="form-control" placeholder="Nama" required="required" value="<?php echo  set_value('nama'); ?>">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control" placeholder="Email" required="required" value="<?php echo  set_value('email'); ?>">
</div>

<div class="form-group">
<label>Username</label>
<input type="text" name="username" class="form-control" placeholder="Username" required="required" value="<?php echo  set_value('username'); ?>">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" class="form-control" placeholder="Password" required="required" value="<?php echo  set_value('password'); ?>">
</div>



</div>

<div class="col-md-8">

<div class="form-group">
<label>Level hak akses</label>
<select name="akses_level" class="form-control" id="akses_level">
	<option value="Admin">Admin</option>
	<option value="User">User</option>
	<option value="Provinsi">Supervisor</option>
<!-- 	<option value="Universitas">Universitas/Kampus</option>
	<option value="Blocked">Blocked</option> -->
</select>
</div>

<!-- <div class="form-group">
	<label>Referensi Provinsi/Universitas</label>
	<select name="referensi" class="form-control select2" style="width:100%;" id="referensi">
	<option value="">Pilih referensi</option>}
	<?php foreach($provinsi as $provinsi) { ?>
	<option value="<?php echo $provinsi->id_provinsi ?>" class="Provinsi">
		<?php echo $provinsi->id_provinsi ?> - <?php echo $provinsi->nama_provinsi ?>
	</option>
	<?php } ?>
	<?php foreach($kampus as $kampus) { ?>
	<option value="<?php echo $kampus->id_kampus ?>" class="Universitas">
		<?php echo $kampus->nama_kampus ?> - <?php echo $kampus->nama_fakultas ?>
	</option>
	<?php } ?>
	</select>
	</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo set_value('keterangan') ?></textarea>
</div> -->

<div class="form-group">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
</div>

</div>

<?php
// Close form
echo form_close();
?>

<script>
$("#referensi").chained("#akses_level");
</script>
