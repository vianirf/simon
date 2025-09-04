<?php 
if($id_parameter_statistik) {
    $parameter  = $this->data_statistik_model->parameter_statistik_group_all($id_statistik,$id_parameter_statistik);
}else{
    $parameter  = $this->data_statistik_model->parameter_statistik_group($id_statistik,$id_kategori_statistik);
}
$kab        = $this->grafik_model->kabupaten($id_statistik,$id_kategori_statistik);
$kec        = $this->grafik_model->kecamatan($id_statistik,$id_kategori_statistik);

// Loop foreach
$nomor =1;
foreach($parameter as $parameter) {
    if($nomor==1) {
    $id_parameter_statistik = $parameter->id_parameter_statistik;
    // if($nomor==1) {
// PROVINSI
$data_provinsi          = $this->data_statistik_model->kategori_statistik_provinsi($id_statistik,$id_kategori_statistik,$data_terakhir->provinsi,$data_terakhir->kabupaten,$data_terakhir->kecamatan);
?>
<h2 class="alert alert-info text-center"><?php echo strtoupper($parameter->nama_parameter_statistik) ?> <br>KABUPATEN/KOTA <?php echo $data_terakhir->kabupaten ?> KECAMATAN <?php echo $data_terakhir->kecamatan ?></h2>
<script>
    var chart;

    var chartData<?php echo $nomor ?> = [
    <?php 
    $sumberdatatahun    = $this->grafik_model->sumber_tahun_saja($id_statistik,$id_kategori_statistik);
    foreach($data_provinsi as $data_provinsi) { 
        $kelurahan      = $data_provinsi->kelurahan;
        $sumber_tahun   = $this->grafik_model->sumber_tahun($id_statistik,$id_kategori_statistik,$kelurahan);
        ?>
        {
            "country": "<?php echo $data_provinsi->kelurahan ?>",
            <?php foreach($sumber_tahun as $sumber_tahun) { 
                $sumber_data    = $sumber_tahun->sumber_data;
                $tahun          = $sumber_tahun->tahun;
                $nilai          = $this->grafik_model->nilai_parameter($id_statistik,$id_kategori_statistik,$sumber_data,$kelurahan,$tahun,$id_parameter_statistik);
                if($sumber_tahun->total>0) {
            ?>
            "<?php echo str_replace(' ','',$sumber_tahun->sumber_data).$sumber_tahun->tahun; ?>": <?php echo $nilai->nilai ?>,
            <?php }} ?>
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
        valueAxis.title = "<?php echo strtoupper($parameter->nama_parameter_statistik) ?>";
        valueAxis.titleColor = "#000";
        valueAxis.unit = "%";
        chart.addValueAxis(valueAxis);

        // GRAPHS
        <?php 
        $color_array    = array('#ff3333', '#ff33cc', '#00e64d','#cc3300','#0040ff','#cc3300','#00cccc','#cc0099');
        $size_of_array  = sizeof($color_array);
        foreach($sumberdatatahun as $sumberdatatahun) { 
            if($sumberdatatahun->total >0) {
            $n = rand(0,$size_of_array-1);
            ?>

        // first graph
        var graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?> = new AmCharts.AmGraph();
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.title = "<?php echo $sumberdatatahun->tahun ?>";
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.valueField = "<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>";
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.type = "column";
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.lineAlpha = 0;
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.lineColor = "<?php echo $color_array[$n%8] ?>";
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.fillAlphas = 1;
        graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>.balloonText = "<?php echo $parameter->nama_parameter_statistik.' di '; ?> [[category]] (<?php echo $sumberdatatahun->tahun ?>): <b>[[value]]</b>";
        chart.addGraph(graph<?php echo str_replace(' ','',$sumberdatatahun->sumber_data).$sumberdatatahun->tahun; ?>);
        <?php }} ?>
        

        chart.write("chartdiv<?php echo $nomor ?>");
    });
</script>
<div id="chartdiv<?php echo $nomor ?>" style="width: 100%; height: 600px;"></div>

<?php  } $nomor++; } ?>