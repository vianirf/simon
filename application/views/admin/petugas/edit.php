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
echo form_open_multipart(base_url('admin/petugas/edit/'.$petugas->id_petugas));
?>

<div class="col-md-4">

	<div class="form-group">
		<label>Jabatan</label>
		<select name="id_jabatan" class="form-control" id="id_jabatan">
			<option value="">-Pilih-</option><?php foreach($jabatan as $jabatan) { ?>
				<option value="<?php echo $jabatan->id_jabatan ?>"<?php if($petugas->id_jabatan==$jabatan->id_jabatan) {echo "selected"; }?>><?php echo $jabatan->nama_jabatan ?>
			</option>
		<?php } ?>
	</select>
</div>

<div class="form-group">
	<label>Nama</label>
	<input type="text" name="nama" class="form-control" placeholder="nama" required="required" value="<?php echo $petugas->nama; ?>">
</div>


<div class="form-group">
	<label>Upload Foto</label>
	<input type="file" name="foto" class="form-control" placeholder="foto" value="<?php echo $petugas->foto; ?>">
</div>

<div class="form-group">
	<label>nip</label>
	<input type="text" name="nip" class="form-control" placeholder="nip" required="required" value="<?php echo  $petugas->nip; ?>">
</div>

<div class="form-group">
	<label>kontak</label>
	<input type="text" name="kontak" class="form-control" placeholder="kontak" required="required" value="<?php echo  $petugas->kontak; ?>">
</div>

<div class="form-group">
	<input type="submit" name="submit" class="btn btn-success btn-md" value="Ubah">
	<input type="reset" name="reset" class="btn btn-default btn-md" value="Reset">
</div>

</div>

<?php
// Close form
echo form_close();
?>
