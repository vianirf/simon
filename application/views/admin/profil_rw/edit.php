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
echo form_open_multipart(base_url('admin/profil_rw/edit/'.$profilrw->id_profil_rw));
?>

<div class="col-md-4">

	<div class="form-group">
		<label>Kelurahan</label>
		<select name="id_kelurahan" class="form-control" id="id_kelurahan"  onchange="showUser(this.value)">
			<option value="">-Pilih-</option>

			<?php foreach($kelurahan as $kelurahan) { ?>
				<option value="<?php echo $kelurahan->id_kelurahan ?>" 

					<?php if($profilrw->id_kelurahan==$kelurahan->id_kelurahan) {echo "selected"; }?>>
					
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

					<?php if($profilrw->id_rw==$rw->id_rw) 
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
		<label>Ketua RW</label>
		<input type="text" name="ketua_rw" class="form-control" placeholder="ketua_rw" required="required" value="<?php echo $profilrw->ketua_rw; ?>">
	</div>

	<div class="form-group">
		<label>kontak</label>
		<input type="text" name="kontak" class="form-control" placeholder="kontak" required="required" value="<?php echo  $profilrw->kontak; ?>">
	</div>

	<div class="form-group">
		<label>Batas Wilayah</label>
		<textarea name="batas_wilayah" class="form-control" placeholder="utara...selatan...dst"><?php echo $profilrw->batas_wilayah ?></textarea>
	</div>

	

	

</div>

<div class="col-md-4">

	<div class="form-group">
		<label>Luas Wilayah</label>
		<input type="text" name="luas_wilayah" class="form-control" placeholder="Luas Wilayah...Ha" required="required" value="<?php echo $profilrw->luas_wilayah; ?>">
	</div>
	

	<div class="form-group">
		<label>jumlah jiwa</label>
		<input type="number" name="data_dasar_penduduk" class="form-control" placeholder="data_dasar_penduduk" required="required" value="<?php echo  $profilrw->data_dasar_penduduk; ?>">
	</div>

	<div class="form-group">
		<label>jumlah kk</label>
		<input type="number" name="jumlah_kk" class="form-control" placeholder="jumlah KK" required="required" value="<?php echo  $profilrw->jumlah_kk; ?>">
	</div>

	<div class="form-group">
		<label>Penduduk Laki-laki</label>
		<input type="number" name="penduduk_laki" class="form-control" placeholder="...jiwa" required="required" value="<?php echo $profilrw->penduduk_laki; ?>">
	</div>

	<div class="form-group">
		<label>Penduduk Perempuan</label>
		<input type="number" name="penduduk_perempuan" class="form-control" placeholder="...jiwa" required="required" value="<?php echo $profilrw->penduduk_perempuan; ?>">
	</div>

</div>

<div class="col-md-4">

	<div class="form-group">
		<label>Petugas Pajero</label>
		<select name="id_petugas" class="form-control select2">
			<option selected="selected">Pilih petugas</option><?php foreach ($petugas as $key => $value):?>
				<option value="<?php echo $value->id_petugas ?>"<?php if($profilrw->id_petugas==$value->id_petugas) {echo "selected"; }?>><?php echo $value->nama ?>
				</option>
			 <?php endforeach ?>
		</select>
	</div>

	
	<div class="form-group">
		<label>Data Tahun</label>
		<input type="text" name="data_tahun" class="form-control" placeholder="data tahun berapa" required="required" value="<?php echo  $profilrw->data_tahun; ?>">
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
