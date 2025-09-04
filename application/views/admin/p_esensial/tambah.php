<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
if($this->session->flashdata('warning')) {
  echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
}

// Form open
echo form_open_multipart(base_url('admin/p_esensial/tambah'));
?>
<div class="col-md-6">

  <div class="form-group">
    <label>Master Kegiatan Esensial</label>
    <select name="id_jenis_keg" class="form-control" id="id_jenis_keg">
      <option value="">-Pilih-</option>

      <?php foreach($m_esensial as $m_esensial) { ?>
        <option value="<?php echo $m_esensial->id_esensial ?>" 

          <?php if(isset($_POST->id_esensial) && $_POST->id_esensial==$m_esensial->id_m_esensial_keg) 
          { 
            echo "selected"; 
          } ?>
          >
          <?php echo $m_esensial->nama_esensial ?>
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
    <select name="id_rw" class="form-control" id="id_rw">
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
    <label>Petugas</label>
    <input type="input" name="author" class="form-control" placeholder="author" required="required" value="<?php echo set_value('author'); ?>">
  </div>
</div>

<div class="col-md-6">


  <div class="form-group">
    <label>Informasi</label>
    <textarea name="informasi" class="form-control"><?php echo set_value('informasi'); ?></textarea>


    <div class="form-group">
      <label>Upload Foto Kegiatan</label>
      <input type="file" name="foto" class="form-control" required="required" placeholder="Upload foto">
    </div>


    <div class="form-group">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" placeholder="tanggal" required="required" value="<?php echo  set_value('tanggal'); ?>">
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

