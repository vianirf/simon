
<style type="text/css" media="screen">
    .amcharts-chart-div a {
        color: white !important;
    }
</style>
<?php 
$nomor =1;
foreach($sumber_data as $sumber_data) { 
    if($sumber_data->total >0) {
    $sumber         = $sumber_data->sumber_data;
    $data_tahun     = $this->grafik_model->tahun($id_statistik,$id_kategori_statistik,$sumber,$kode_highmap);
?>
<h3 class="alert alert-success text-center"><?php echo $title ?><br>SUMBER DATA: <?php echo strtoupper($sumber_data->sumber_data) ?></h3>

<?php 
foreach($data_tahun as $data_tahun) { 
    $tahun          = $data_tahun->tahun;
    $sumber         = $sumber_data->sumber_data;
    $kode_highmap   = $kode_highmap;
    $nilai          = $this->grafik_model->nilai($id_statistik,$id_kategori_statistik,$sumber,$kode_highmap,$tahun); 
    $dataset        = $this->grafik_model->nilai($id_statistik,$id_kategori_statistik,$sumber,$kode_highmap,$tahun); 
    // NILAI TOTAL
    $total          = $this->grafik_model->total_tahun($id_statistik,$id_kategori_statistik,$sumber,$kode_highmap,$tahun) ;
    
?>


<script>
var chart;

var chartData<?php echo $nomor.'_'.$data_tahun->tahun ?> = [
    <?php foreach($nilai as $nilai) { ?>
    {
        "country": "<?php echo $nilai->nama_parameter_statistik ?>",
        "visits": <?php echo $nilai->nilai ?>
    },
    <?php } ?>
];


AmCharts.ready(function () {
    // PIE CHART
    chart = new AmCharts.AmPieChart();

    // title of the chart
    chart.addTitle("<?php echo strtoupper($kategori_statistik->nama_kategori_statistik.' TAHUN '.$data_tahun->tahun.' SUMBER DATA '.$sumber_data->sumber_data) ?>", 14);

    chart.dataProvider = chartData<?php echo $nomor.'_'.$data_tahun->tahun ?>;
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
    chart.write("chartdiv<?php echo $nomor.'_'.$data_tahun->tahun ?>");
});
</script>
<div id="grafik"></div>
<div class="row" >
    <div class="col-md-8">
      <?php if($total->total > 0) { ?>
        <div id="chartdiv<?php echo $nomor.'_'.$data_tahun->tahun ?>" style="width:100%; height:400px;"></div>
     <?php }else{ ?>
      
      <?php } ?>
    </div>
    <div class="col-md-4">
      <?php if($total->total > 0) { ?>
        <small>
       <table class="table table-bordered text-sm-left">
           <thead>
               <tr>
                   <th>NO</th>
                   <th>KETERANGAN</th>
                   <th>NILAI (%)</th>
               </tr>
           </thead>
           <tbody>
            <?php $nodata=1; foreach($dataset as $dataset) { ?>
               <tr>
                   <td><?php echo $nodata ?></td>
                   <td><?php echo $dataset->nama_parameter_statistik ?></td>
                   <td><?php echo $dataset->nilai ?></td>
               </tr>
            <?php $nodata++; } ?>
           </tbody>
       </table>
       </small>
     <?php }else{ ?>
      
      <?php } ?>
      
    </div>
    
</div>
<hr>
<?php 
}
// End data tahun
}$nomor++; }
// End sumber data
?>