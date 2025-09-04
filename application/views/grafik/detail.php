
<?php echo form_open(str_replace('index.php/','',current_url()),'class="form-horizontal alert alert-success"') ?>
<br>
<div class="form-group row">

    

    <div class="col-md-5">
      <select name="kode_provinsi" class="form-control form-control-lg" required="required">
        <option value="">PILIH PROVINSI</option>
        <?php foreach($data_statistik_provinsi as $data_statistik_provinsi) { ?>
        <option value="<?php echo $data_statistik_provinsi->id_provinsi ?>" <?php if($this->uri->segment(7)==$data_statistik_provinsi->id_provinsi) { echo "selected"; } ?>><?php echo strtoupper($data_statistik_provinsi->provinsi) ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="col-md-3">
      <select name="sumber_data" class="form-control form-control-lg" required="required" id="sumber_data">
        <option value="">SUMBER DATA</option>
        <?php foreach($parameter_statistik_option as $parameter_statistik_option) { ?>
        <option value="<?php echo $parameter_statistik_option->sumber_data ?>" <?php if(str_replace('-',' ',$this->uri->segment(6))==$parameter_statistik_option->sumber_data) { echo "selected"; } ?>><?php echo strtoupper($parameter_statistik_option->sumber_data) ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="col-md-2">
      <select name="tahun" class="form-control form-control-lg" required="required" id="tahun">
        <option value="">TAHUN</option>
        <?php foreach($data_statistik_tahun as $data_statistik_tahun) { ?>
        <option value="<?php echo $data_statistik_tahun->tahun ?>" class="<?php echo $data_statistik_tahun->sumber_data ?>" <?php if($this->uri->segment(5)==$data_statistik_tahun->tahun) { echo "selected"; } ?>><?php echo $data_statistik_tahun->tahun ?></option>
        <?php } ?>
      </select>
    </div>
    

    <div class="col-md-2">
      <button class="btn btn-block btn-primary btn-lg" type="submit" name="submit">
        <i class="fa fa-search"></i> Lihat Grafik
      </button>
    </div>
</div>
<?php echo form_close(); ?>

<hr>

<?php 
if($this->uri->segment(5) != "" && $this->uri->segment(6) != "" && $this->uri->segment(7)!="") {
  include('kategori.php');
}else{
  include('all.php');
}
?>

<script>
$("#tahun").chained("#sumber_data");
</script>
