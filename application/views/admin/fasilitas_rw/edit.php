
<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Error upload
if(isset($error)) {
	echo '<div class="alert alert-warning">';
	echo $error;
	echo '</div>';
}

// Form open
echo form_open(base_url('admin/fasilitas/edit/'.$jenis->id_fasilitas));
?>

<div class="col-md-4">

	<div class="form-group form-group-lg">
		<label>Nama Fasilitas</label>
		<input type="text" name="nama_fasilitas" class="form-control" placeholder="nama fasilitas" value="<?php echo $jenis->nama_fasilitas ?>">
	</div>

	<div class="form-group">
		<label> Jenis Fasilitas</label>
		<select name="id_jenis_fasilitas" class="form-control" id="id_jenis_fasilitas" >
			<option value="">-Pilih-</option>
			<?php foreach($fasilitas as $fasilitas) { ?>
				<option value="<?php echo $fasilitas->id_jenis_fasilitas ?>" 

					<?php if($jenis->id_jenis_fasilitas==$fasilitas->id_jenis_fasilitas) {echo "selected"; }?>>
					
					<?php echo $fasilitas->jenis ?>
				</option>
			<?php } ?>
			
		</select>
	</div>

	<div class="form-group">
		<label>Latitude</label>
		<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo $jenis->latitude ?>">
	</div>

	<div class="form-group">
		<label>Longitude</label>
		<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo $jenis->longitude ?>">
	</div>

</div>

<div class="col-md-8">

	<div class="form-group">
		<label>Alamat</label>
		<textarea name="alamat" class="form-control" placeholder="alamat"><?php echo $jenis->alamat?></textarea>
	</div>

	<div class="form-group">
		<label>Kelurahan</label>
		<select name="id_kelurahan" class="form-control" id="id_kelurahan"  onchange="showUser(this.value)">
			<option value="">-Pilih-</option>

			<?php foreach($kelurahan as $kelurahan) { ?>
				<option value="<?php echo $kelurahan->id_kelurahan ?>" 

					<?php if($jenis->id_kelurahan==$kelurahan->id_kelurahan) {echo "selected"; }?>>
					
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

					<?php if($jenis->id_rw==$rw->id_rw) 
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
		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Ubah Data">
		<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
	</div>

</div>

<?php
// Form close
echo form_close();
?>

<script>
	$("#id_rw").chained("#id_kelurahan");
</script>

<script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>