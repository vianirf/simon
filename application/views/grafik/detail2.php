


<script>
            var chart;

            var chartData = [
            <?php foreach($provinsi as $provinsi) { 

                ?>
                {
                    "country": "<?php echo $provinsi->nama_provinsi ?>",
                    "visits": 9252
                },
            <?php } ?>
            ];


            AmCharts.ready(function () {
                // PIE CHART
                chart = new AmCharts.AmPieChart();

                // title of the chart
                chart.addTitle("<?php echo $parameter_statistik_top->nama_parameter_statistik ?>", 16);

                chart.dataProvider = chartData;
                chart.titleField = "country";
                chart.valueField = "visits";
                chart.sequencedAnimation = true;
                chart.startEffect = "elastic";
                chart.innerRadius = "30%";
                chart.startDuration = 2;
                chart.labelRadius = 15;
                chart.balloonText = "[[title]]<br><span style='font-size:14px'><b>[[value]]</b> ([[percents]]%)</span>";
                // the following two lines makes the chart 3D
                chart.depth3D = 10;
                chart.angle = 15;

                // WRITE
                chart.write("chartdiv");
            });
        </script>
    </head>


        <div id="chartdiv" style="width:100%; height:600px;"></div>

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