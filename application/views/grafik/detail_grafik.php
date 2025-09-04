<?php 
$parameter  = $this->parameter_statistik_model->detail($id_parameter_statistik);
$nomor      = $parameter->id_parameter_statistik;

    $id_parameter_statistik = $parameter->id_parameter_statistik;
    // if($nomor==1) {
// PROVINSI
$data_provinsi          = $this->data_statistik_model->kategori_statistik_provinsi($id_statistik,$id_kategori_statistik);
?>
<h2 class="alert alert-info text-center"><?php echo strtoupper($parameter->nama_parameter_statistik.$area_title.'<br> PADA TAHUN '.$tahun.' SUMBER DATA '.$sumber_data) ?></h2>
<script>
    var chart;

    var chartData<?php echo $nomor ?> = [
    <?php 
    foreach($data_provinsi as $data_provinsi) { 
        $kode_highmap   = $data_provinsi->kode_highmap;
        ?>
        {
            "country": "<?php echo $data_provinsi->nama_provinsi ?>",
            <?php 
                $nilai      = $this->grafik_model->nilai_parameter($id_statistik,$id_kategori_statistik,$sumber_data,$kode_highmap,$tahun,$id_parameter_statistik);
            ?>
            "<?php echo $sumber_data.$tahun; ?>": <?php echo $nilai->nilai ?>,
        },
     <?php } ?>   
    ];


    AmCharts.ready(function () {
        // SERIAL CHART
        chart = new AmCharts.AmSerialChart();
        chart.dataProvider = chartData<?php echo $nomor ?>;
        chart.categoryField = "country";
        chart.color = "#900";
        chart.fontSize = 12;
        chart.autoGridCount = false;
        chart.GridCount = 34;
        chart.startDuration = 1;
        chart.plotAreaFillAlphas = 0.2;
        // the following two lines makes chart 3D
        chart.angle = 15;
        chart.depth3D = 100;



        // AXES
        // category
        var categoryAxis = chart.categoryAxis;
        categoryAxis.gridAlpha = 0.2;
        categoryAxis.labelRotation = 90;
        categoryAxis.minHorizontalGap = 0;
        categoryAxis.gridPosition = "start";
        categoryAxis.gridColor = "#000";
        categoryAxis.axisColor = "#900";
        categoryAxis.axisAlpha = 0.5;
        categoryAxis.dashLength = 5;

        // value
        var valueAxis = new AmCharts.ValueAxis();
        valueAxis.stackType = "3d"; // This line makes chart 3D stacked (columns are placed one behind another)
        valueAxis.gridAlpha = 0.2;
        valueAxis.gridColor = "#000";
        valueAxis.axisColor = "#000";
        valueAxis.axisAlpha = 0.5;
        valueAxis.dashLength = 5;
        valueAxis.title = "<?php echo $parameter->nama_parameter_statistik ?>";
        valueAxis.titleColor = "#000";
        valueAxis.unit = "%";
        chart.addValueAxis(valueAxis);

        // GRAPHS

        // first graph
        var graph<?php echo $sumber_data.$tahun; ?> = new AmCharts.AmGraph();
        graph<?php echo $sumber_data.$tahun; ?>.export = "<?php echo $sumber_data.' '.$tahun ?>";
        graph<?php echo $sumber_data.$tahun; ?>.title = "<?php echo $sumber_data.' '.$tahun ?>";
        graph<?php echo $sumber_data.$tahun; ?>.valueField = "<?php echo $sumber_data.$tahun; ?>";
        graph<?php echo $sumber_data.$tahun; ?>.type = "column";
        graph<?php echo $sumber_data.$tahun; ?>.lineAlpha = 0;
        graph<?php echo $sumber_data.$tahun; ?>.labelText  = '[[value]]';
        graph<?php echo $sumber_data.$tahun; ?>.labelPosition = 'inside';
        graph<?php echo $sumber_data.$tahun; ?>.lineColor = "#00cc00";
        graph<?php echo $sumber_data.$tahun; ?>.fillAlphas = 1;
        graph<?php echo $sumber_data.$tahun; ?>.balloonText = "<?php echo $parameter->nama_parameter_statistik.' di '; ?> [[category]] (<?php echo $tahun ?>): <b>[[value]]</b>";
        chart.addGraph(graph<?php echo $sumber_data.$tahun; ?>);
        
        chart.write("chartdiv<?php echo $nomor ?>");
    });
</script>
<div id="chartdiv<?php echo $nomor ?>" style="width: 100%; height: 600px;"></div>

