
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo $title ?></title>
	<link rel="stylesheet" href="<?php echo base_url('assets/css/css-print.css') ?>">
	<script src="<?php echo base_url() ?>assets/charts/amcharts/plugins/export/export.min.js"></script>
	<link rel="stylesheet" href='<?php echo base_url() ?>assets/charts/amcharts/plugins/export/export.css' type='text/css' media='all'/>
	<script src="<?php echo base_url() ?>assets/charts/amcharts/amcharts.js" type="text/javascript"></script>
	<?php if(isset($_GET['type'])  && $_GET['type']=="bar")  { ?>
	<script src="<?php echo base_url() ?>assets/charts/amcharts/serial.js"></script>
	<?php }elseif(isset($_GET['type'])  && $_GET['type']=="simple")  { ?>
	<script src="<?php echo base_url() ?>assets/charts/amcharts/serial.js"></script>
	<?php }else{ ?>
	<script src="<?php echo base_url() ?>assets/charts/amcharts/pie.js" type="text/javascript"></script>

	<?php } ?>
</head>
<body>
<page size="A4" layout="portrait">
<div class="cetak">
	
	<h1><?php echo $title ?><br>
	<?php echo $site->namaweb ?>
	</h1>

	 <?php 
    $id_statistik   = $statistik->id_statistik;
    $data_statistik = $this->data_statistik_model->statistik($id_statistik);

   if(isset($_GET['type'])  && $_GET['type']=="bar") {
        include('read_bar.php');
    }elseif(isset($_GET['type'])  && $_GET['type']=="simple") {
        include('read_simple.php');

    }else{
    ?>

    <script>
            var chart;
            var legend;

            var chartData<?php echo $id_statistik ?> = [
                <?php foreach($data_statistik as $data) { ?>
                {
                    "data<?php echo $id_statistik ?>": "<?php echo $data->judul ?>",
                    "value<?php echo $id_statistik ?>": <?php echo $data->nilai ?>
                },
              <?php } ?>
            ];

            AmCharts.ready(function () {
                // PIE CHART
                chart = new AmCharts.AmPieChart();
                chart.dataProvider = chartData<?php echo $id_statistik ?>;
                chart.titleField = "data<?php echo $id_statistik ?>";
                chart.valueField = "value<?php echo $id_statistik ?>";
                chart.outlineColor = "#FFFFFF";
                chart.outlineAlpha = 0.8;
                chart.outlineThickness = 2;
                chart.balloonText = "[[title]]<br><span style='font-size:14px'><b>[[value]]</b> ([[percents]]%)</span>";
                // this makes the chart 3D
                chart.depth3D = 15;
                chart.angle = 30;
                // WRITE
                chart.write("chartdiv<?php echo $id_statistik ?>");

            });


        </script>
		

	<table class="printer" width="100%">
    <thead class="bordered-darkorange">
    <tr>
        <th>#</th>
        <th>Judul Heading</th>
        <th>Nilai Data</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    $i=1; foreach($data_statistik as $data_statistik) { 
    ?>
    <tr class="odd gradeX">
        <td><?php echo $i ?></td>
        <td><?php echo $data_statistik->judul ?></td>
        <td><?php echo $data_statistik->nilai ?></td>
    </tr>
    <?php $i++; } ?>

    </tbody>
    </table>

    <div id="chartdiv<?php echo $id_statistik ?>" style="width: 100%; height: 400px;"></div>
    <?php } ?>

</div>
</page>
</body>
</html>