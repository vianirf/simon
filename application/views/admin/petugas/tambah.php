<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
if($this->session->flashdata('warning')) {
  echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
}

// Form open
echo form_open_multipart(base_url('admin/petugas/tambah'));
?>
<div class="col-md-4">

  <div class="form-group">
    <label>Jabatan</label>
    <select name="id_jabatan" class="form-control" id="id_jabatan"  onchange="showUser(this.value)">
      <option value="">-Pilih-</option>

      <?php foreach($jabatan as $jabatan) { ?>
        <option value="<?php echo $jabatan->id_jabatan ?>" 

          <?php if(isset($_POST->id_jabatan) && $_POST->id_jabatan==$jabatan->id_jabatan) 
          { 
            echo "selected"; 
          } ?>
          >
          <?php echo $jabatan->nama_jabatan ?>
        </option>
      <?php } ?>
    </select>
  </div>


  <div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" placeholder="nama" required="required" value="<?php echo  set_value('nama'); ?>">
  </div>

   <div class="form-group">
      <label>NIP</label>
      <input type="number" name="nip" class="form-control" placeholder="NIP" required="required" value="<?php echo set_value('nip'); ?>">
    </div>


  <div class="form-group">
    <div class="form-group">
      <label>Upload Foto</label>
      <input type="file" name="foto" class="form-control" required="required" placeholder="Upload foto">
    </div>

   
    <div class="form-group">
      <label>kontak</label>
      <input type="text" name="kontak" class="form-control" placeholder="kontak" required="required" value="<?php echo  set_value('kontak'); ?>">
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
