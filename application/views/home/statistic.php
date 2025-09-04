<script src="<?php echo base_url() ?>assets/charts/amcharts/amcharts.js" type="text/javascript"></script>
<script src="<?php echo base_url() ?>assets/charts/amcharts/serial.js"></script>


<div class="bg-lightgrayv2 pt60 pb10-xs bg-statistik">

    <div class="container">
        <h2 class="title-underblock light text-center mb50" style="color: #fff;"><?php echo $statistik->judul_statistik ?></h2>
        <div class="row">

            <?php 
             $id_statistik   = $statistik->id_statistik;
    $data_statistik = $this->data_statistik_model->statistik($id_statistik);
     ?>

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
    },
     <?php } ?>
   
];


AmCharts.ready(function () {
    // SERIAL CHART
    chart = new AmCharts.AmSerialChart();
    chart.dataProvider = chartData<?php echo $id_statistik ?>;
    chart.categoryField = "country<?php echo $id_statistik ?>";
    chart.startDuration = 1;

    // AXES
    // category
    var categoryAxis = chart.categoryAxis;
    categoryAxis.labelRotation = 90;
    categoryAxis.gridPosition = "start";

    // value
    // in case you don't want to change default settings of value axis,
    // you don't need to create it, as one value axis is created automatically.

    // GRAPH
    var graph = new AmCharts.AmGraph();
    graph.valueField = "visits<?php echo $id_statistik ?>";
    graph.balloonText = "[[category]]: <b>[[value]]</b>";
    graph.type = "column";
    graph.lineAlpha = 0;
    graph.fillAlphas = 0.8;
    chart.addGraph(graph);

    // CURSOR
    var chartCursor = new AmCharts.ChartCursor();
    chartCursor.cursorAlpha = 0;
    chartCursor.zoomable = false;
    chartCursor.categoryBalloonEnabled = false;
    chart.addChartCursor(chartCursor);

    chart.creditsPosition = "top-right";

    // WRITE
    chart.write("chartdiv<?php echo $id_statistik ?>");
});
</script>



            <div class="link_grafik" id="chartdiv<?php echo $id_statistik ?>" style="width: 100%; min-height: 300px;"></div>
            
            

        
        
    <div class="mb50"></div>

    <div class="text-center">
        <a href="<?php echo base_url('statistik') ?>" class="btn btn-dark btn-border no-radius min-width-md">Statistik lainnya</a>
    </div>
    <div class="mb50"></div>
        </div><!-- End .row -->
    </div><!-- End .container -->
    <div class="mb50"></div>
</div>