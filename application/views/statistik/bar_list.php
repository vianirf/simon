<?php 

$warna = array("FF0F00","FF6600","FF9E01","FCD202","F8FF01","B0DE09","04D215","0D8ECF","0D52D1","2A0CD0","8A0CCF","CD0D74");
?>
<script>
var chart;

var chartData<?php echo $id_statistik ?> = [
    <?php foreach($data_statistik as $data) { ?>
    {
        "country<?php echo $id_statistik ?>": "<?php echo $data->judul ?>",
        "visits<?php echo $id_statistik ?>": <?php echo $data->nilai ?>,
        "color<?php echo $id_statistik ?>": "#<?php echo $warna[array_rand($warna)]; ?>"
    },
     <?php } ?>
   
];


AmCharts.ready(function () {
    // SERIAL CHART
    chart = new AmCharts.AmSerialChart();
    chart.dataProvider = chartData<?php echo $id_statistik ?>;
    chart.categoryField = "country<?php echo $id_statistik ?>";
    chart.startDuration = 1;
    chart.depth3D = 50;
    chart.angle = 30;
    chart.marginRight = -45;

    // AXES
    // category
    var categoryAxis = chart.categoryAxis;
    categoryAxis.gridAlpha = 0;
    categoryAxis.axisAlpha = 0;
    categoryAxis.gridPosition = "start";

    // value
    var valueAxis = new AmCharts.ValueAxis();
    valueAxis.axisAlpha = 0;
    valueAxis.gridAlpha = 0;
    chart.addValueAxis(valueAxis);

    // GRAPH
    var graph = new AmCharts.AmGraph();
    graph.valueField = "visits<?php echo $id_statistik ?>";
    graph.colorField = "color<?php echo $id_statistik ?>";
    graph.balloonText = "<b>[[category]]: [[value]]</b>";
    graph.type = "column";
    graph.lineAlpha = 0.5;
    graph.lineColor = "#FFFFFF";
    graph.topRadius = 1;
    graph.fillAlphas = 0.9;
    chart.addGraph(graph);

    // CURSOR
    var chartCursor = new AmCharts.ChartCursor();
    chartCursor.cursorAlpha = 0;
    chartCursor.zoomable = false;
    chartCursor.categoryBalloonEnabled = false;
    chartCursor.valueLineEnabled = true;
    chartCursor.valueLineBalloonEnabled = true;
    chartCursor.valueLineAlpha = 1;
    chart.addChartCursor(chartCursor);

    chart.creditsPosition = "top-right";

    // WRITE
    chart.write("chartdiv<?php echo $id_statistik ?>");
});
</script>

<article class="col-md-6">
    <div class="panel panel-success">
        <div class="panel-heading">
            <h2 style="font-size: 18px; margin: 0;"><?php echo $statistik->judul_statistik ?></h2>
        </div>

        <div class="panel-body isi">

            <style>
                #chartdiv<?php echo $id_statistik ?> a {
                    display: none !important;
                    font-size: 0;
                     font-size: 0;
                    color: transparent;
                }
            </style>

            <div class="link_grafik" id="chartdiv<?php echo $id_statistik ?>" style="width: 100%; min-height: 300px;"></div>
            <hr>
            <p class="text-center"><a href="<?php echo base_url('statistik/read/'.$statistik->slug_statistik) ?>" class="btn btn-primary"><i class="fa fa-search"></i> Lihat detail...</a></p>
        </div>

        <div class="panel-footer isi">
            Update: <?php echo date('d M Y',strtotime($statistik->tanggal_publish)) ?>, hits: <?php echo $statistik->hits ?> views
        </div>
    </div>

</article>