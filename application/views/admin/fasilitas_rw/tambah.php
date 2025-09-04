<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Notifikasi
if($this->session->flashdata('warning')) {
	echo '<div class="alert alert-warning">';
	echo $this->session->flashdata('warning');
	echo '</div>';
}

// Form open
echo form_open(base_url('admin/fasilitas/tambah'));
?>

<div class="col-md-4">

	<div class="form-group">
		<label>Nama Fasilitas</label>
		<input type="text" name="nama_fasilitas" class="form-control" placeholder="Nama fasilitas" required="required" value="<?php echo set_value('nama_fasilitas'); ?>">
	</div>

	<div class="form-group">
		<label>Jenis Fasilitas</label>
		<select name="id_jenis_fasilitas" class="form-control" id="id_jenis_fasilitas" required="required" onchange="showUser(this.value)">
			<option value="">-Pilih-</option>

			<?php foreach($jenis as $jenis) { ?>
				<option value="<?php echo $jenis->id_jenis_fasilitas ?>" 

					<?php if(isset($_POST->id_jenis_fasilitas) && $_POST->id_jenis_fasilitas==$jenis->id_jenis_fasilitas) 
					{ 
						echo "selected"; 
					} ?>
					>
					<?php echo $jenis->jenis ?>
				</option>
			<?php } ?>
		</select>
	</div>
	
	<div class="form-group">
		<label>Latitude</label>
		<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo set_value('latitude') ?>">
	</div>

	<div class="form-group">
		<label>Longitude</label>
		<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo set_value('longitude') ?>">
	</div>

</div>

<div class="col-md-8">

	<div class="form-group">
		<label>Alamat</label>
		<textarea name="alamat" class="form-control" placeholder="alamat"><?php echo set_value('alamat') ?></textarea>
	</div>

	<div class="form-group">
		<label>Kelurahan</label>
		<select name="id_kelurahan" class="form-control" id="id_kelurahan" required="required" onchange="showUser(this.value)">
			<option value="">-Pilih-</option>

			<?php foreach($kelurahan as $kelurahan) { ?>
				<option value="<?php echo $kelurahan->id_kelurahan ?>" 

					<?php if(isset($_POST->id_kelurahan) && $_POST->id_kelurahan==$kelurahan->id_kelurahan) 
					{ 
						echo "selected"; 
					} ?>
					>
					<?php echo $kelurahan->nama_kelurahan ?>
				</option>
			<?php } ?>
		</select>
	</div>



	<div class="form-group">
		<label>RW</label>
		<select name="id_rw" class="form-control" id="id_rw" required="required">
			<option value="">-Pilih RW-</option>

			<?php foreach($rw as $rw) { ?>
				<option value="<?php echo $rw->id_rw ?>" class="<?php echo $rw->id_kelurahan ?>" 

					<?php if(isset($_POST->id_rw) && $_POST->id_rw==$rw->id_rw) 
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
		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
		<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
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
