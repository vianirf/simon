  <?php
// Validasi error
  echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
  if($this->session->flashdata('warning')) {
    echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
  }

// Form buka 
  echo form_open(base_url('admin/kelurahan/tambah_rw/'.$kelurahan->id_kelurahan));
  ?>

  <div class="form-group">
  	<label>Kelurahan</label>
  	<input type="text" name="id_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo $kelurahan->nama_kelurahan ?>" readonly>
  </div>

  <div class="form-group">
  	<label>RW</label>
  	<input type="number" name="rw" class="form-control" placeholder="nama rw.." value="<?php echo set_value('rw') ?>" required>
  </div>

  <div class="form-group">
    <label>RW ID(EIS)</label>
    <input type="number" name="rw_id" class="form-control" placeholder="nama rw di eis.." value="<?php echo set_value('rw_id') ?>" required>
  </div>


  <div class="form-group">
  	<label>Latitude</label>
  	<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo set_value('latitude') ?>">
  </div>

  <div class="form-group">
  	<label>Longitude</label>
  	<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo set_value('longitude') ?>">
  </div>

  <div class="form-group">
  	<label>Keterangan</label>
  	<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo set_value('keterangan') ?></textarea>
  </div>

  <div class="form-group">
  	<label>Data Koordinat</label>
  	<textarea name="koordinat" class="form-control" placeholder="Data Koordinat"><?php echo set_value('koordinat') ?></textarea>
  </div>

  <div class="form-group text-center">
  	<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
  </div>
  <div class="clearfix"></div>

  <?php
// Form close 
  echo form_close();
  ?>

  