  <?php
// Validasi error
  echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
  if($this->session->flashdata('warning')) {
  	echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
  }

// Form buka 
  echo form_open(base_url('admin/profil_rw/edit_sdm/'.$sdm->id_profil_sdm));
  ?>

  <div class="col-md-6">

  	<div class="form-group">
  		<label>Kelurahan</label>
  		<input type="text" name="id_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo $sdm->nama_kelurahan ?>" readonly>
  	</div>


  	<div class="form-group">
  		<label>RW</label>
  		<input type="number" name="id_rw" class="form-control" placeholder="nama rw.." value="<?php echo $sdm->rw ?>" readonly>
  	</div>

  	<div class="form-group">
  		<label>Jenis SDM</label>
  		<select name="id_jenis_sdm" class="form-control" id="id_jenis_sdm"  onchange="showUser(this.value)">
  			<option value="0">-Pilih/Tidak ada-</option>

  			<?php foreach($jenis_sdm as $jenis_sdm) { ?>
  				<option value="<?php echo $jenis_sdm->id_jenis_sdm ?>" 

  					<?php if($sdm->id_jenis_sdm==$jenis_sdm->id_jenis_sdm) {echo "selected"; }?>>

  					<?php echo $jenis_sdm->jenis_sdm ?>
  				</option>
  			<?php } ?>
  		</select>
  	</div>

  	<div class="form-group">
  		<label> Jenis Fasilitas</label>
  		<select name="id_fasilitas" class="form-control" id="id_fasilitas" >
  			<option value="">-Pilih-</option>
  			<?php foreach($fasilitas as $fasilitas) { ?>
  				<option value="<?php echo $fasilitas->id_fasilitas ?>" 

  					<?php if($sdm->id_fasilitas==$fasilitas->id_fasilitas) {echo "selected"; }?>>

  					<?php echo $fasilitas->nama_fasilitas ?>
  				</option>
  			<?php } ?>

  		</select>
  	</div>

  	<div class="form-group">
  		<label>wilayah rt</label>
  		<input type="number" name="RT" class="form-control" placeholder="misal: 6" value="<?php echo $sdm->RT ?>">
  	</div>
  </div>

  <div class="col-md-6">

  	<div class="form-group">
  		<label>nama</label>
  		<input type="text" name="nama" class="form-control" placeholder="nama sdm.." value="<?php echo $sdm->nama ?>">
  	</div>


  	<div class="form-group">
  		<label>Kontak</label>
  		<input type="number" name="kontak" class="form-control" placeholder="Nomor HP" value="<?php echo $sdm->kontak ?>">
  	</div>

  	<div class="form-group">
  		<label>Status</label>
  		<select name="status" class="form-control">
  			<option value="0" <?php if($sdm->status=="0") { echo "selected"; } ?>>-Pilih-</option>
  			<option value="Aktif" <?php if($sdm->status=="Aktif") { echo "selected"; } ?>>Aktif</option>
  			<option value="Perempuan" <?php if($sdm->status=="Tidak Aktif") { echo "selected"; } ?>>Tidak Aktif</option>
  		</select>
  	</div>


  	<div class="form-group">
  		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
  	</div>
  	<div class="clearfix"></div>

  	<?php
// Form close 
  	echo form_close();
  	?>

