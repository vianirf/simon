<div class="row">
<div class="col-md-12">
<div class="panel panel-success">
  <div class="panel-heading">Pencarian Pendaftar</div>
  <div class="panel-body">
  <?php $attribute = ' class="form-inline"'; echo form_open(base_url('provinsi/pendaftaran/cari'),$attribute); ?>
<div class="alert alert-success">
  <div class="form-group form-group-lg">
    <label>Cari data pendaftar (Nama, Nomor Identitas, Tempat lahir, Email)</label><br>
    <input type="text" name="s" class="form-control col-md-6" placeholder="Cari data" value="<?php echo set_value('s') ?>" required>
    <input type="submit" name="jamaah" class="btn btn-primary btn-lg" value="Cari data">
   
  </div>
</div>

<?php echo form_close(); ?>
  </div>

</div>

</div>
</div>

<?php if(isset($_POST['s']) && $_POST['s'] != "") { 

$this->load->view('provinsi/pendaftaran/list_kabupaten');
?>


<?php } ?>