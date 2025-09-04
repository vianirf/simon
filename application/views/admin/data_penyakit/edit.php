  <?php
// Validasi error
  echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
  if($this->session->flashdata('warning')) {
    echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
  }

// Form buka 
  echo form_open(base_url('admin/data_penyakit/edit_penyakit/'.$penyakit->id_data_penyakit));
  ?>

  <div class="col-md-6">

    <div class="form-group">
      <label>Kelurahan</label>
      <input type="text" name="id_kelurahan" class="form-control" placeholder="Nama kelurahan" value="<?php echo $penyakit->nama_kelurahan ?>" readonly>
    </div>


    <div class="form-group">
      <label>RW</label>
      <input type="number" name="id_rw" class="form-control" placeholder="nama rw.." value="<?php echo $penyakit->rw ?>" readonly>
    </div>

    <div class="form-group">
      <label>Jenis Penyakit</label>
      <select name="id_penyakit" class="form-control" id="id_penyakit"  onchange="showUser(this.value)">
        <option value="0">-Pilih/Tidak ada-</option>

        <?php foreach($jenis_penyakit as $jenis_penyakit) { ?>
          <option value="<?php echo $jenis_penyakit->id_penyakit ?>" 

            <?php if($penyakit->id_penyakit==$jenis_penyakit->id_penyakit) {echo "selected"; }?>>

            <?php echo $jenis_penyakit->nama_penyakit ?>
          </option>
        <?php } ?>
      </select>
    </div>

  </div>

  <div class="col-md-6">

   <div class="form-group">
    <label>Longitude</label>
    <input type="text" name="longitude" class="form-control" placeholder="  " value="<?php echo $penyakit->longitude ?>">
  </div>

  <div class="form-group">
    <label>Latitude</label>
    <input type="text" name="latitude" class="form-control" placeholder="  " value="<?php echo $penyakit->latitude ?>">
  </div>
  <div class="form-group">
    <label>jumlah kasus</label>
    <input type="text" name="jumlah" class="form-control" placeholder="jumlah kasus" value="<?php echo $penyakit->jumlah ?>">
  </div>


  <div class="form-group">
    <label>data tahun</label>
    <input type="number" name="tahun" class="form-control" placeholder="" value="<?php echo $penyakit->tahun ?>">
  </div>



  <div class="form-group">
    <input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
  </div>
  <div class="clearfix"></div>

  <?php
// Form close 
  echo form_close();
  ?>

