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
?>
<?php if($this->session->userdata('id_blok_data') != "") { ?>
<p class="alert alert-warning">
	<i class="fa fa-warning"></i> Klik tombol <strong><em>Hapus Data Perbandingan</em></strong> untuk membuat perbandingan Baru
</p>
<?php } ?>
<?php 
// Validasi error
echo validation_errors('<div class="alert alert-warning  alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>','</div>');

// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>';
  echo $this->session->flashdata('sukses');
  echo '</div>';
} 

// Form open
echo form_open(base_url('perbandingan/add'),'class="alert alert-info form-horizontal"');
?>

<table class="table">
<tbody>
<tr>
	<td width="25%">PARAMETER/VARIABEL DATA</td>
	<td>
		<select name="id_parameter_statistik" class="form-control form-control-lg" required>
			<!-- <option value="">Pilih Parameter</option> -->
			<?php foreach($parameter_statistik_option as $parameter_statistik_option) { if($this->session->userdata('id_parameter_statistik') && $this->session->userdata('id_parameter_statistik')==$parameter_statistik_option->id_parameter_statistik) { ?>
	        	<option value="<?php echo $parameter_statistik_option->id_parameter_statistik ?>"><?php echo strtoupper($parameter_statistik_option->nama_parameter_statistik) ?></option>
	        <?php }elseif($this->session->userdata('id_parameter_statistik') =="") { ?>
	        	<option value="<?php echo $parameter_statistik_option->id_parameter_statistik ?>"><?php echo strtoupper($parameter_statistik_option->nama_parameter_statistik) ?></option>
	        <?php }} ?>
		</select>
	</td>
</tr>
<tr>
	<td>KABUPATEN</td>
	<td>
		<select name="kabupaten" class="form-control form-control-lg" id="kabupaten" required>
			<option value="">KABUPATEN/KOTA</option>
			<?php foreach($kabupaten as $kabupaten) { ?>
	        <option value="<?php echo str_replace(' ','-',$kabupaten->kabupaten) ?>" class="<?php echo $kabupaten->kabupaten ?>"><?php echo $kabupaten->kabupaten ?></option>
	        <?php } ?>
		</select>
	</td>
</tr>
<tr>
	<td>KECAMATAN</td>
	<td>
		<select name="kecamatan" class="form-control form-control-lg" id="kecamatan" required>
			<option value="">KECAMATAN</option>
			<?php foreach($kecamatan as $kecamatan) { ?>
	        <option value="<?php echo str_replace(' ','-',$kecamatan->kecamatan) ?>" class="<?php echo str_replace(' ','-',$kecamatan->kabupaten) ?>"><?php echo $kecamatan->kecamatan ?></option>
	        <?php } ?>
		</select>
	</td>
</tr>
<tr>
	<td></td>
	<td>
			<button class="btn btn-primary btn-lg" type="submit" name="submit">
				<i class="fa fa-search"></i> Buat Perbandingan
			</button>
			<?php if($this->session->userdata('id_parameter_statistik') != "") { ?>
			<a href="<?php echo base_url('perbandingan/hapus') ?>" class="btn btn-danger btn-lg">
				<i class="fa fa-trash-o"></i> Hapus Data Perbandingan
			</a>
			<?php } ?>
			<a href="<?php echo base_url() ?>" class="btn btn-success btn-lg">
				<i class="fa fa-home"></i> Kembali ke Beranda
			</a>
</td>
</tr>
</tbody>
</table>

<?php echo form_close(); ?>

<script>
	$("#kecamatan").chained("#kabupaten");
</script>

<?php if($this->session->userdata('id_parameter_statistik')) { ?>

<?php include('hasil.php') ?>

<?php } ?>


