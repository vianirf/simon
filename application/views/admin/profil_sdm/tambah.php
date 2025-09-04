  <?php
// Validasi error
  echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
  if($this->session->flashdata('warning')) {
  	echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
  }

// Form buka 
  echo form_open(base_url('admin/profil_rw/tambah_sdm/'.$profil_rw->id_profil_rw));
  ?>
  <div class="col-md-6">

  	<div class="form-group">
  		<label>Kelurahan</label>
  		<input type="text" name="id_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo $profil_rw->nama_kelurahan ?>" readonly>
  	</div>


  	<div class="form-group">
  		<label>RW</label>
  		<input type="number" name="id_rw" class="form-control" placeholder="nama rw.." value="<?php echo $profil_rw->rw ?>" readonly>
  	</div>


  	<div class="form-group">
  		<label>Jenis SDM</label>
  		<select name="id_jenis_sdm" class="form-control" id="id_jenis_sdm"  onchange="showUser(this.value)">
  			<option value="0">-Pilih/Tidak ada-</option>

  			<?php foreach($jenis_sdm as $jenis_sdm) { ?>
  				<option value="<?php echo $jenis_sdm->id_jenis_sdm ?>" 

  					<?php if(isset($_POST->id_jenis_sdm) && $_POST->id_jenis_sdm==$jenis_sdm->id_jenis_sdm) 
  					{ 
  						echo "selected"; 
  					} ?>
  					>
  					<?php echo $jenis_sdm->jenis_sdm ?>
  				</option>
  			<?php } ?>
  		</select>
  	</div>

  	<div class="form-group">
  		<label>Jenis Fasilitas</label>
  		<select name="id_fasilitas" class="form-control" id="id_fasilitas"  onchange="showUser(this.value)">
  			<option value="0">-Pilih/Tidak ada-</option>

  			<?php foreach($fasilitas as $fasilitas) { ?>
  				<option value="<?php echo $fasilitas->id_fasilitas ?>" 

  					<?php if(isset($_POST->id_fasilitas) && $_POST->id_fasilitas==$fasilitas->id_fasilitas) 
  					{ 
  						echo "selected"; 
  					} ?>
  					>
  					<?php echo $fasilitas->nama_fasilitas ?>
  				</option>
  			<?php } ?>
  		</select>
  	</div>

  	<div class="form-group">
  		<label>wilayah rt</label>
  		<input type="number" name="RT" class="form-control" placeholder="misal: 6" value="<?php echo set_value('RT') ?>">
  	</div>
  </div>

  <div class="col-md-6">

  	<div class="form-group">
  		<label>nama</label>
  		<input type="text" name="nama" class="form-control" placeholder="nama sdm.." value="<?php echo set_value('nama') ?>">
  	</div>


  	<div class="form-group">
  		<label>Kontak</label>
  		<input type="number" name="kontak" class="form-control" placeholder="Nomor HP" value="<?php echo set_value('kontak') ?>">
  	</div>

      <div class="form-group">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="0">-Pilih-</option>
          <option value="Aktif">Aktif</option>
          <option value="Tidak Aktif">Tidak Aktif</option>
      </select>
    </div>

  	<div class="form-group">
  		<input type="submit" name="submit" class="btn btn-success btn-md" value="Simpan Data">
  		<input type="reset" name="reset" class="btn btn-default btn-md" value="Reset">
  	</div>
  </div>
  <div class="clearfix"></div>

  <?php
// Form close 
  echo form_close();
  ?>

  