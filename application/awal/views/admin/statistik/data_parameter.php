<p class="alert alert-info">Template File Excel: <a href="<?php echo base_url('admin/kategori_statistik/unduh/'.$kategori_statistik->id_kategori_statistik) ?>" class="btn btn-success btn-sm">Unduh Template Data Format Excel: <?php echo $kategori_statistik->nama_kategori_statistik ?></a>
</p>

<div class="table-responsive">
<table class="table table-bordered table-hover table-striped" id="example1">
<thead class="bordered-darkorange">
<tr>
    <th style="text-align:center; vertical-align:middle;" width="2%">NO</th>
    <th style="text-align:center; vertical-align:middle;" width="15%">KELURAHAN</th>
    <!-- <th style="text-align:center; vertical-align:middle;">SUMBER</th>
    <th style="text-align:center; vertical-align:middle;">TAHUN</th> -->
    <?php foreach($parameter_statistik as $parameter_statistik) { ?>
    	<th style="text-align:center; vertical-align:middle;"><?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?></th>
    <?php } ?>
</tr>
</thead>
<tbody>
<?php $i=1; foreach($data_statistik as $data_statistik) { 
$parameter_statistik2 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
	?>
<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $data_statistik->kelurahan ?>
        <br><small>Kab. <?php echo $data_statistik->kabupaten ?><br>
            Kec. <?php echo $data_statistik->kecamatan ?></small>
    </td>
    <!-- <td style="text-align:center; vertical-align:middle;"><?php echo $data_statistik->sumber_data ?></td>
    <td style="text-align:center; vertical-align:middle;"><?php echo $data_statistik->tahun ?></td> -->
    <?php foreach($parameter_statistik2 as $parameter_statistik2) { 
    	$id_kategori_statistik 	= $parameter_statistik2->id_kategori_statistik;
    	$id_parameter_statistik = $parameter_statistik2->id_parameter_statistik;
    	$tahun 					= $data_statistik->tahun;
    	$sumber_data 			= $data_statistik->sumber_data;
    	$provinsi 				= $data_statistik->provinsi;
    	$id_statistik 			= $data_statistik->id_statistik;

    	$datanya = $this->data_statistik_model->isi($id_statistik,$id_kategori_statistik,$id_parameter_statistik,$provinsi,$sumber_data,$tahun);
    ?>
    	<td style="text-align:center; vertical-align:middle;"><?php echo $datanya->nilai ?></td>
    <?php } ?>
</tr>
<?php $i++; } ?>

</tbody>
</table>
</div>