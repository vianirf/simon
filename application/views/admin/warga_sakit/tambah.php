  <?php
// Validasi error
  echo validation_errors('<div class="alert alert-warning">','</div>');

  // Warning
  if($this->session->flashdata('warning')) {
  	echo '<p class="alert alert-warning">'.$this->session->flashdata('warning').'</p>';
  }

// Form buka 
  echo form_open(base_url('admin/warga_sakit/tambah/'));
  ?>
  <div class="col-md-6">

    <div class="form-group">
      <label>Kelurahan</label>
      <select name="id_kelurahan" class="form-control" id="id_kelurahan" onchange="showUser(this.value)">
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
      <label>Jenis Penyakit</label>
      <select name="id_penyakit" class="form-control" id="id_penyakit"  onchange="showUser(this.value)">
       <option value="">-Pilih/Tidak ada-</option>

       <?php foreach($penyakit as $penyakit) { ?>
        <option value="<?php echo $penyakit->id_penyakit ?>" 

         <?php if(isset($_POST->id_penyakit) && $_POST->id_penyakit==$penyakit->id_penyakit) 
         { 
          echo "selected"; 
        } ?>
        >
        <?php echo $penyakit->nama_penyakit ?>
      </option>
    <?php } ?>
  </select>
</div>



<div class="form-group">
  <label>Nama Warga</label>
  <input type="text" name="nama" class="form-control" placeholder="" value="<?php echo set_value('nama') ?>">
</div>
</div>

<div class="col-md-6">

 <div class="form-group">
  <label>tanggal lahir</label>
  <input type="date" name="tgl_lahir" class="form-control" placeholder="" value="<?php echo set_value('tgl_lahir') ?>">
</div>


<div class="form-group">
  <label>Alamat</label>
  <input type="text" name="alamat" class="form-control" placeholder="alamat" value="<?php echo set_value('alamat') ?>">
</div>

<div class="form-group">
  <label>Diagnosa</label>
  <input type="text" name="diagnosa" class="form-control" placeholder="diagnosa" value="<?php echo set_value('diagnosa') ?>">
</div>


<div class="form-group">
  <label>Diagnosa</label>
  <input type="text" name="diagnosa" class="form-control" placeholder="diagnosa" value="<?php echo set_value('diagnosa') ?>">
</div>

<div class="form-group">
  <label>Status</label>
  <select name="status" class="form-control">
    <option value="0">-Pilih-</option>
    <option value="sembuh">Sembuh</option>
    <option value="sakit">Sakit</option>
  </select>
</div>


<div class="form-group">
  <label>Tahun</label>
  <input type="number" name="tahun" class="form-control" placeholder="tahun kasus" value="<?php echo set_value('tahun') ?>">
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

<script>
  $("#id_rw").chained("#id_kelurahan");
</script>

<script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>


