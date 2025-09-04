<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
if($this->session->flashdata('warning')) {
  echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
}

// Form open
echo form_open_multipart(base_url('admin/kegiatan/tambah'));
?>
<div class="col-md-6">

  <div class="form-group">
    <label>Jenis Kegiatan</label>
    <select name="id_jenis_keg" class="form-control" id="id_jenis_keg">
      <option value="">-Pilih-</option>

      <?php foreach($jenis as $jenis) { ?>
        <option value="<?php echo $jenis->id_jenis_keg ?>" 

          <?php if(isset($_POST->id_jenis_keg) && $_POST->id_jenis_keg==$jenis->id_jenis_keg) 
          { 
            echo "selected"; 
          } ?>
          >
          <?php echo $jenis->nama_kegiatan ?>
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
    <label>Nama Pajero</label>
    <select name="id_petugas" class="form-control select2" style="width: 100%;">
      <option selected="selected">Pilih petugas</option>
      <?php foreach ($petugas as $key => $value):?>
        <option value="<?php echo $value->id_petugas ?>"><?php echo $value->nama ?></option>
      <?php endforeach ?>
    </select>
  </div>
</div>

<div class="col-md-6">


  <div class="form-group">
    <label>Lokasi</label>
    <input type="input" name="lokasi" class="form-control" placeholder="lokasi" required="required" value="<?php echo set_value('lokasi'); ?>">
  </div>


  <div class="form-group">
    <label>Upload Foto Kegiatan</label>
    <input type="file" name="foto" class="form-control" required="required" placeholder="Upload foto">
  </div>


  <div class="form-group">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" placeholder="tanggal" required="required" value="<?php echo  set_value('tanggal'); ?>">
  </div>

  <div class="form-group">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control"><?php echo set_value('keterangan') ?></textarea>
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

