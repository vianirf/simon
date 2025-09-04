<div class="row">
<div class="col-md-7">
<div class="panel panel-success">
<div class="panel-heading">
<strong>Siswa yang DITERIMA di <?php echo $site->namaweb ?></strong>
</div>        
              
<div class="panel-body"> 

<?php foreach($gelombang2 as $gelombang2) { ?>
<p class="form-inline">
<a href="<?php echo base_url('admin/laporan/detail/'.$gelombang2->tahun) ?>" class="btn btn-success" target="_blank">
<i class="fa fa-print"></i> Cetak PSB Tahun <?php echo $gelombang2->tahun ?>
</a>

<a href="<?php echo base_url('admin/laporan/msexcel/'.$gelombang2->tahun) ?>" class="btn btn-success" target="_blank">
<i class="fa fa-file-excel-o"></i> Format Excel Tahun <?php echo $gelombang2->tahun ?>
</a>

</p>
<hr>
<?php } ?>

</div>
</div>
</div>

<div class="col-md-5">
<div class="panel panel-success">
<div class="panel-heading">
<strong>Opsi Laporan</strong>
</div>        
              
<div class="panel-body"> 

<?php 
// Validation errors
echo validation_errors('<p class="alert alert-warning">','</p>');
?>

<form action="<?php echo base_url('admin/laporan') ?>" method="post">
	<div class="form-group">
		<select name="tahun" class="form-control" id="tahun">
			<option value="">Tahun---</option>
			<?php foreach($tahun as $tahun) { ?>
				<option value="<?php echo $tahun->tahun ?>">
				<?php echo $tahun->tahun ?> - <?php echo $tahun->tahun_ajaran ?>
				</option>
			<?php } ?>
		</select>
	</div>

	<div class="form-group">
		<select name="id_gelombang" class="form-control" id="id_gelombang">
			<option value="">Pilih Gelombang</option>
			<option value="semua" class="<?php foreach($tahun2 as $tahun2) { echo $tahun2->tahun.' '; } ?>">Semua Gelombang</option>
			<?php foreach($gelombang as $gelombang) { ?>
				<option value="<?php echo $gelombang->id_gelombang ?>" class="<?php echo $gelombang->tahun ?>">
				<?php echo $gelombang->judul ?>
				</option>
			<?php } ?>
		</select>
	</div>

	<div class="form-group">
		<select name="status_siswa" class="form-control">
			<option value="">Pilih Status Siswa</option>
			<option value="semua">Semua status---</option>
			<option value="Pending">Pending</option>
			<option value="Diterima">Diterima</option>
			<option value="Tidak Diterima">Tidak Diterima</option>
		</select>
	</div>

	<div class="form-group">
		<button type="submit" name="submit" class="btn btn-success">
		<i class="fa fa-print"></i> Buat Laporan</button>
		<button type="reset" name="reset" class="btn btn-primary">
		<i class="fa fa-print"></i> Reset</button>
	</div>
</form>

<script>
$("#id_gelombang").chained("#tahun");
</script>
</div>
</div>
</div>
</div>

