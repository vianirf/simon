<p class="text-right">
	<a href="<?php echo base_url('admin/statistik') ?>" class="btn btn-success btn-sm">
	<i class="fa fa-backward"></i> Kembali</a>
	<a href="<?php echo base_url('admin/statistik/import/'.$statistik->slug_statistik) ?>" class="btn btn-info btn-sm">
	<i class="fa fa-file-excel-o"></i> Import Data</a>
	<?php include('delete_data.php') ?>
</p><hr>

<table class="table table-bordered">
	<thead>
		<tr>
			<th width="25%">Judul Data</th>
			<th>: <?php echo $statistik->judul_statistik ?></th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>Blok Data</td>
			<td>: <?php echo $kategori_statistik->nama_blok_data ?></td>
		</tr>
		<tr>
			<td>Kategori Data</td>
			<td>: <?php echo $kategori_statistik->nama_kategori_statistik ?></td>
		</tr>
		<tr>
			<td>Jumlah Data</td>
			<td>: <?php if($data_statistik_all) { echo number_format(count($data_statistik_all)).' data'; }else{ echo 'Belum ada data'; } ?></td>
		</tr>
	</tbody>
</table>
<br>
<?php include('data_parameter.php') ?>