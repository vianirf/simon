  <?php
// Validasi error
  echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
  if($this->session->flashdata('warning')) {
    echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
  }

// Form buka 
  echo form_open(base_url('admin/kelurahan/edit_rw/'.$rw->id_rw));
  ?>

  <div class="form-group">
  	<label>Kelurahan</label>
  	<input type="text" name="id_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo $kelurahan->nama_kelurahan ?>" readonly>
  </div>

  <div class="form-group">
  	<label>RW</label>
  	<input type="number" name="rw" class="form-control" placeholder="nama rw.." value="<?php echo $rw->rw ?>" required>
  </div>

  <div class="form-group">
    <label>RW ID(EIS)</label>
    <input type="number" name="rw_id" class="form-control" placeholder="versi EIS" value="<?php echo $rw->rw_id ?>" required>
  </div>

  <div class="form-group">
  	<label>Latitude</label>
  	<input type="text" name="latitude" class="form-control" placeholder="Latitude" value="<?php echo $rw->latitude ?>">
  </div>

  <div class="form-group">
  	<label>Longitude</label>
  	<input type="text" name="longitude" class="form-control" placeholder="Longitude" value="<?php echo $rw->longitude ?>">
  </div>

  <div class="form-group">
  	<label>Keterangan</label>
  	<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $rw->keterangan ?></textarea>
  </div>

  <div class="form-group">
  	<label>Data Koordinat</label>
  	<textarea name="koordinat" class="form-control" placeholder="Data Koordinat"><?php echo $rw->koordinat ?></textarea>
  </div>

  <div class="form-group text-center">
  	<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
  </div>
  <div class="clearfix"></div>

  <?php
// Form close 
  echo form_close();
  ?>

  