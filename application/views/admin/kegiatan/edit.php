<?php
// Validasi error
echo validation_errors('<div class="alert alert-info">','</div>');

// Notifikasi
if($this->session->flashdata('sukses')) {
	echo '<div class="alert alert-info">';
	echo $this->session->flashdata('sukses');
	echo '</div>';
}

// Form open
echo form_open_multipart(base_url('admin/kegiatan/edit/'.$kegiatan->id_kegiatan));
?>

<div class="col-md-6">

	<div class="form-group">
		<label>Jenis Kegiatan</label>
		<select name="id_jenis_keg" class="form-control" id="id_jenis_keg">
			<option value="">-Pilih-</option><?php foreach($jenis as $jenis) { ?>
				<option value="<?php echo $jenis->id_jenis_keg ?>"<?php if($kegiatan->id_jenis_keg==$jenis->id_jenis_keg) {echo "selected"; }?>><?php echo $jenis->nama_kegiatan ?>
			</option>
		<?php } ?>
	</select>
</div>

<div class="form-group">
	<label>Kelurahan</label>
	<select name="id_kelurahan" class="form-control" id="id_kelurahan"  onchange="showUser(this.value)">
		<option value="">-Pilih-</option>

		<?php foreach($kelurahan as $kelurahan) { ?>
			<option value="<?php echo $kelurahan->id_kelurahan ?>" 

				<?php if($kegiatan->id_kelurahan==$kelurahan->id_kelurahan) {echo "selected"; }?>>

				<?php echo $kelurahan->nama_kelurahan ?>
			</option>
		<?php } ?>
	</select>
</div>

<div class="form-group">
	<label>RW</label>
	<select name="id_rw" class="form-control" id="id_rw">
		<option value="">-Pilih RW-</option>

		<?php foreach($rw as $rw) { ?>
			<option value="<?php echo $rw->id_rw ?>" class="<?php echo $rw->id_kelurahan ?>" 

				<?php if($kegiatan->id_rw==$rw->id_rw) 
				{ 
					echo "selected"; 
				} ?>
				>
				<?php echo $rw->rw ?>

			</option>
		<?php } ?>

	</select>
</div>

<div class="form-group">
	<label>Nama Pajero</label>
	<select name="id_petugas" class="form-control select2">
		<option selected="selected">Pilih petugas</option><?php foreach ($petugas as $key => $value):?>
		<option value="<?php echo $value->id_petugas ?>"<?php if($kegiatan->id_petugas==$value->id_petugas) {echo "selected"; }?>><?php echo $value->nama ?>
	</option>
<?php endforeach ?>
</select>
</div>



</div>

<div class="col-md-6">

	<div class="form-group">
		<label>Lokasi</label>
		<input type="text" name="lokasi" class="form-control" placeholder="lokasi" required="required" value="<?php echo $kegiatan->lokasi; ?>">
	</div>

	<div class="form-group">
		<label> upload kegiatan</label>
		<input type="file" name="foto" class="form-control" value="<?php echo $kegiatan->foto; ?>">
	</div>

	<div class="form-group">
		<label>Tanggal Kegiatan</label>
		<input type="date" name="tanggal" class="form-control" value="<?php echo $kegiatan->tanggal; ?>">
	</div>

	<div class="form-group">
		<label>Keterangan</label>
		<textarea name="keterangan" class="form-control" placeholder="isi keterangannya"><?php echo $kegiatan->keterangan ?></textarea>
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

<script>
	$("#id_rw").chained("#id_kelurahan");
</script>

<script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>
