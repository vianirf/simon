<?php 
//ID 
$id_kategori_statistik  		= $kategori_statistik->id_kategori_statistik;
$nomornya               		= $kategori_statistik->urutan;
$id_statistik           		= $statistik->id_statistik;
// End ID
$parameter_statistik    		= $this->data_statistik_model->parameter_statistik_group($id_statistik,$id_kategori_statistik);
$parameter_statistik_option 	= $this->grafik_model->parameter_statistik($id_statistik,$id_kategori_statistik);
$data_statistik_tahun 			= $this->grafik_model->tahun_all($id_statistik,$id_kategori_statistik);
$kabupaten 						= $this->grafik_model->kabupaten($id_statistik,$id_kategori_statistik);
$kecamatan 						= $this->grafik_model->kecamatan($id_statistik,$id_kategori_statistik);
// Form open
echo form_open(base_url('home'),'class="alert alert-info form-horizontal"');
?>
<input type="hidden" name="slug_statistik" value="<?php echo $statistik->slug_statistik; ?>">
<input type="hidden" name="slug_kategori_statistik" value="<?php echo $kategori_statistik->slug_kategori_statistik; ?>">

<div class="row">
<div class="col-md-12">
	<br>
</div>
<div class="col-md-3">
	<div class="form-group form-group-lg">
		<select name="id_parameter_statistik" class="form-control form-control-lg" required>
			<!-- <option value="">Pilih Parameter</option> -->
			<?php foreach($parameter_statistik_option as $parameter_statistik_option) { ?>
	        <option value="<?php echo $parameter_statistik_option->id_parameter_statistik ?>" <?php if($this->uri->segment(4)==$parameter_statistik_option->id_parameter_statistik) { echo "selected"; }elseif($data_terakhir->id_parameter_statistik==$parameter_statistik_option->id_parameter_statistik) { echo "selected"; } ?>><?php echo strtoupper($parameter_statistik_option->nama_parameter_statistik) ?></option>
	        <?php } ?>
		</select>
	</div>
</div>
<div class="col-md-3">
	<div class="form-group form-group-lg">
		<select name="kabupaten" class="form-control form-control-lg" id="kabupaten" required>
			<option value="">KABUPATEN/KOTA</option>
			<?php foreach($kabupaten as $kabupaten) { ?>
	        <option value="<?php echo str_replace(' ','-',$kabupaten->kabupaten) ?>" class="<?php echo $kabupaten->kabupaten ?>" <?php if($this->uri->segment(5)==str_replace(' ','-',$kabupaten->kabupaten)) { echo "selected"; }elseif($data_terakhir->kabupaten==$kabupaten->kabupaten) { echo "selected"; } ?>><?php echo $kabupaten->kabupaten ?></option>
	        <?php } ?>
		</select>
	</div>
</div>

<div class="col-md-2">
	<div class="form-group form-group-lg">
		<select name="kecamatan" class="form-control form-control-lg" id="kecamatan" required>
			<option value="">KECAMATAN</option>
			<?php foreach($kecamatan as $kecamatan) { ?>
	        <option value="<?php echo str_replace(' ','-',$kecamatan->kecamatan) ?>" class="<?php echo str_replace(' ','-',$kecamatan->kabupaten) ?>" <?php if($this->uri->segment(6)==str_replace(' ','-',$kecamatan->kecamatan)) { echo "selected"; }elseif($data_terakhir->kecamatan==$kecamatan->kecamatan) { echo "selected"; } ?>><?php echo $kecamatan->kecamatan ?></option>
	        <?php } ?>
		</select>
	</div>
</div>

<div class="col-md-4">
	<button class="btn btn-primary btn-lg" type="submit" name="submit">
	    <i class="fa fa-search"></i> Lihat
	  </button>
	 <a href="<?php echo base_url('perbandingan') ?>" class="btn btn-success btn-lg">
	 	<i class="fa fa-bar-chart"></i> Perbandingan
	 </a>
</div>
</div>

<!-- <p class="alert alert-success">
	<strong>Klik pada area peta di bawah ini</strong> untuk melihat detail data pada masing-masing Provinsi. <span class="text-danger"><a href="<?php echo str_replace('index.php','',current_url().'#grafik') ?>"> Anda juga bisa melihat grafik di bawah peta Indonesia ini.</a></span>
</p> -->
<script>
	$("#kecamatan").chained("#kabupaten");
</script>
<?php echo form_close(); ?>