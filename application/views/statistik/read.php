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

<div id="content" role="main">
<br><br>

<div class="container">
<div class="row">

    <p class="text-right">
        <a href="<?php echo base_url('statistik/read/'.$statistik->slug_statistik) ?>" class="btn btn-primary btn-sm"><i class="fa fa-pie-chart"></i> Pie Chart (Default)</a>
        <a href="<?php echo base_url('statistik/read/'.$statistik->slug_statistik.'?type=bar') ?>" class="btn btn-success btn-sm"><i class="fa fa-bar-chart"></i> Bar Chart</a>
        <a href="<?php echo base_url('statistik/read/'.$statistik->slug_statistik.'?type=simple') ?>" class="btn btn-danger btn-sm"><i class="fa fa-line-chart"></i> Simple Bar Chart</a>
    </p>
    <hr>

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


            <div class="panel panel-success">
                <div class="panel-heading">
                    <h2><?php echo $statistik->judul_statistik ?></h2>
                </div>

            
        
                <div class="panel-body isi">

                    <p class="text-right">
                        <a href="<?php echo base_url('statistik/cetak/'.$statistik->slug_statistik) ?>" class="btn btn-default btn-xs" target="_blank"><i class="fa fa-print"></i> Cetak</a>
                        <a href="<?php echo base_url('statistik/unduh/'.$statistik->slug_statistik) ?>" class="btn btn-default btn-xs" target="_blank"><i class="fa fa-download"></i> Unduh</a>

                        <a href="<?php echo base_url('statistik/excel/'.$statistik->slug_statistik) ?>" class="btn btn-default btn-xs" target="_blank"><i class="fa fa-file-excel-o"></i> Unduh Excel</a>
                    </p>
                
                <?php if($statistik->jenis_tampilan=='Grafis') { ?>
                    <div class="col-md-5">
            
                        
                        <p><?php echo nl2br($statistik->keterangan) ?></p>

                       <table class="table table-bordered table-hover table-striped" width="100%">
                        <thead class="bordered-darkorange">
                        <tr>
                            <th>#</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $jumlah_row = count($data_statistik);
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

                    </div>

                    <div class="col-md-7">
                        <?php if(count($jumlah_row) > 15) { ?>

                            <p class="alert alert-success text-center">Grafik tidak ditampilkan karena terlalu kompleks</p>

                        <?php }else{ ?>
                        
                        <div class="link_grafik" id="chartdiv<?php echo $id_statistik ?>" style="width: 100%; height: 400px;"></div>
                        <?php } ?>
                    </div>

                    <?php }else{ ?>
                    
                    <div class="col-md-12">
            
                        
                        <p><?php echo nl2br($statistik->keterangan) ?></p>

                       <table class="table table-bordered table-hover table-striped" width="100%">
                        <thead class="bordered-darkorange">
                        <tr>
                            <th>#</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $jumlah_row = count($data_statistik);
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

                    </div>

                    <?php } ?>
                    
                </div>

                <div class="panel-footer isi">
                    Update: <?php echo date('d M Y',strtotime($statistik->tanggal_publish)) ?>, hits: <?php echo $statistik->hits ?> views
                </div>
            </div>

           

            </div>



    <?php } ?>

 
</div>

 
 </div><!-- End .row -->
</div><!-- End .container -->


</div><!-- End #content -->