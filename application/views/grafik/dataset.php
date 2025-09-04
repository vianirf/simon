 <hr>
<div class="table-responsive">
<table class="table table-bordered" id="example1">
<thead>
<tr>
    <th>NO</th>
    <th>PROVINSI</th>
    <th class="text-center">SUMBER</th>
    <th class="text-center">TAHUN</th>
    <?php foreach($parameter_statistik as $parameter_statistik) { ?>
    	<th class="text-center"><?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?></th>
    <?php } ?>
</tr>
</thead>
<tbody>
<?php $i=1; foreach($data_statistik as $data_statistik) { 
$parameter_statistik2 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
	?>
<tr class="odd gradeX">
    <td class="text-center"><?php echo $i ?></td>
    <td><?php echo $data_statistik->provinsi ?></td>
    <td class="text-center"><?php echo $data_statistik->sumber_data ?></td>
    <td class="text-center"><?php echo $data_statistik->tahun ?></td>
    <?php foreach($parameter_statistik2 as $parameter_statistik2) { 
    	$id_kategori_statistik 	= $parameter_statistik2->id_kategori_statistik;
    	$id_parameter_statistik = $parameter_statistik2->id_parameter_statistik;
    	$tahun 					= $data_statistik->tahun;
    	$sumber_data 			= $data_statistik->sumber_data;
    	$provinsi 				= $data_statistik->provinsi;
    	$id_statistik 			= $data_statistik->id_statistik;

    	$datanya = $this->data_statistik_model->isi($id_statistik,$id_kategori_statistik,$id_parameter_statistik,$provinsi,$sumber_data,$tahun);
    ?>
    	<td class="text-center"><?php echo $datanya->nilai ?></td>
    <?php } ?>
</tr>
<?php $i++; } ?>

</tbody>
</table>
</div>