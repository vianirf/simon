<?php 
// PROVINSI
$data_provinsi          = $this->data_statistik_model->kategori_statistik_provinsi($id_statistik,$id_kategori_statistik);
?>

<h3 class="alert alert-success text-center"><?php echo strtoupper($kategori_statistik->nama_kategori_statistik) ?><br><?php echo strtoupper($statistik->judul_statistik) ?></h3>
<script>
    var chart;

    var chartData<?php echo $nomornya ?> = [
    <?php foreach($data_provinsi as $data_provinsi) { 
        $parameter_statistik2   = $this->data_statistik_model->parameter_statistik_group($id_statistik,$id_kategori_statistik);
        ?>
        {
            "country": "<?php echo $data_provinsi->nama_provinsi ?>",
            <?php 
            foreach($parameter_statistik2 as $parameter_statistik2) { 
                $provinsi               = $data_provinsi->provinsi;
                $id_parameter_statistik = $parameter_statistik2->id_parameter_statistik;
                $tahun                  = $parameter_statistik2->tahun;
                $id_kategori_statistik  = $parameter_statistik2->id_kategori_statistik;
                $data_statistik = $this->data_statistik_model->parameter_statistik_nilai($id_statistik,$id_kategori_statistik,$provinsi,$id_parameter_statistik,$tahun);
            ?>
            "<?php echo strtolower(str_replace(' ','',$parameter_statistik2->nama_parameter_statistik).$parameter_statistik2->tahun.$parameter_statistik2->id_parameter_statistik.str_replace(' ','',$parameter_statistik2->sumber_data)) ?>": <?php echo $data_statistik->nilai ?>,
            <?php } ?>
        },
      <?php } ?>  
    ];


    AmCharts.ready(function () {
        // SERIAL CHART
        chart = new AmCharts.AmSerialChart();
        chart.dataProvider = chartData<?php echo $nomornya ?>;
        chart.categoryField = "country";
        chart.color = "#FFFFFF";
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
        valueAxis.title = "<?php echo strtoupper($kategori_statistik->nama_kategori_statistik) ?>";
        valueAxis.titleColor = "#000";
        valueAxis.unit = "%";
        chart.addValueAxis(valueAxis);

        // GRAPHS
        <?php 
        $color_array    = array('#ff3333', '#ff33cc', '#00e64d','#cc3300','#0040ff','#cc3300','#00cccc','#cc0099');
        $size_of_array  = sizeof($color_array);
        $nomor=1; 
        foreach($parameter_statistik as $parameter_statistik) {
            $n = rand(0,$size_of_array-1);
        ?>
        // first graph <?php echo 'Nomor '.$nomor; ?>

        var graph<?php echo $nomor ?> = new AmCharts.AmGraph();
        graph<?php echo $nomor ?>.title = "<?php echo str_replace(' ','',$parameter_statistik->nama_parameter_statistik).$parameter_statistik->tahun.$parameter_statistik->id_parameter_statistik.str_replace(' ','',$parameter_statistik->sumber_data) ?>";
        graph<?php echo $nomor ?>.valueField = "<?php echo strtolower(str_replace(' ','',$parameter_statistik->nama_parameter_statistik).$parameter_statistik->tahun.$parameter_statistik->id_parameter_statistik.str_replace(' ','',$parameter_statistik->sumber_data)) ?>";
        graph<?php echo $nomor ?>.type = "column";
        graph<?php echo $nomor ?>.lineAlpha = 0;
        graph<?php echo $nomor ?>.lineColor = "<?php echo $color_array[$n%8] ?>";
        graph<?php echo $nomor ?>.fillAlphas = 1;
        graph<?php echo $nomor ?>.balloonText = "<?php echo $parameter_statistik->nama_parameter_statistik.' Tahun '.$parameter_statistik->tahun.' Sumber Data: '.$parameter_statistik->sumber_data; ?> [[category]] (<?php echo $parameter_statistik->tahun ?>): <b>[[value]]</b>";
        chart.addGraph(graph<?php echo $nomor ?>);

        <?php $nomor++; } ?>
        

        chart.write("chartdiv<?php echo $kategori_statistik->id_kategori_statistik ?>");
    });
</script>
 <div id="chartdiv<?php echo $kategori_statistik->id_kategori_statistik ?>" style="width: 100%; height: 600px;"></div>
 <hr>
