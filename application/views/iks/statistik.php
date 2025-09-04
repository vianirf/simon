<?php include ('form.php'); ?>
<div style="width:100%;">
    <canvas id="canvas"></canvas>
</div>
<br>
<br>

<?php if(isset($_GET['id_kelurahan']) && $_GET['id_kelurahan']=="Semua") { ?>

    <script>
        var MONTHS = [
        <?php foreach ($kecamatan as $kecamatan) { 
            echo $kecamatan->bulan;     
        } ?>];
        var config = {
            type: 'line',
            data: {
                labels: [<?php foreach ($kecamatan_satu as $kecamatan_satu) { ?> 
                    "<?php $tgl=$kecamatan_satu->tahun.'-'.$kecamatan_satu->bulan.'-01'; echo date('F',strtotime($tgl)) ?>",  
                    <?php  } ?>],
                    datasets: [{
                        label: "kecamatan pasar rebo",
                        backgroundColor: window.chartColors.red,
                        borderColor: window.chartColors.red,
                        data: [
                        <?php foreach ($kecamatan_dua as $kecamatan_dua) { ?>
                            <?php echo $kecamatan_dua->iks_kecamatan ?>,
                        <?php } ?>

                        ],
                        fill: false,
                    }, ]
                },
                options: {
                    responsive: true,
                    title:{
                        display:true,
                        text:'DATA GRAFIK IKS '
                    },
                    tooltips: {
                        mode: 'index',
                        intersect: false,
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    },
                    scales: {
                        xAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'BULAN'
                            }
                        }],
                        yAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'NILAI IKS'
                            }
                        }]
                    }
                }
            };

            window.onload = function() {
                var ctx = document.getElementById("canvas").getContext("2d");
                window.myLine = new Chart(ctx, config);
            };

            document.getElementById('randomizeData').addEventListener('click', function() {
                config.data.datasets.forEach(function(dataset) {
                    dataset.data = dataset.data.map(function() {
                        return randomScalingFactor();
                    });

                });

                window.myLine.update();
            });

            var colorNames = Object.keys(window.chartColors);
            document.getElementById('addDataset').addEventListener('click', function() {
                var colorName = colorNames[config.data.datasets.length % colorNames.length];
                var newColor = window.chartColors[colorName];
                var newDataset = {
                    label: 'Dataset ' + config.data.datasets.length,
                    backgroundColor: newColor,
                    borderColor: newColor,
                    data: [],
                    fill: false
                };

                for (var index = 0; index < config.data.labels.length; ++index) {
                    newDataset.data.push(randomScalingFactor());
                }

                config.data.datasets.push(newDataset);
                window.myLine.update();
            });

            document.getElementById('addData').addEventListener('click', function() {
                if (config.data.datasets.length > 0) {
                    var month = MONTHS[config.data.labels.length % MONTHS.length];
                    config.data.labels.push(month);

                    config.data.datasets.forEach(function(dataset) {
                        dataset.data.push(randomScalingFactor());
                    });

                    window.myLine.update();
                }
            });

            document.getElementById('removeDataset').addEventListener('click', function() {
                config.data.datasets.splice(0, 1);
                window.myLine.update();
            });

            document.getElementById('removeData').addEventListener('click', function() {
            config.data.labels.splice(-1, 1); // remove the label first

            config.data.datasets.forEach(function(dataset, datasetIndex) {
                dataset.data.pop();
            });

            window.myLine.update();
        });
    </script>


    <script>
        $("#id_rw").chained("#id_kelurahan");
    </script>

    <script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>

    <div class="box-body table-responsive no-padding">
      <table class="table table-responsive-sm table-hover table-outline mb-0">
        <thead class="thead-light">
          <tr>
            <th class="text-center">Bulan</th>
            <th class="text-center">Nilai IKS</th>
        </tr>
    </thead>
    <tbody>
       <?php $i=1; foreach($tabel_grafik as $tabel_grafik) { ?>
          <tr>

            <td class="text-center">
              <div><?php $tgl=$tabel_grafik->tahun.'-'.$tabel_grafik->bulan.'-01';echo strtoupper($this->website->romawi($tabel_grafik->bulan)) ?></div>
          </td>
          <td class="text-center">
           <?php echo $tabel_grafik->iks_kecamatan ?>
       </td>
   </tr>
   <?php $i++; } ?>
</tbody>
</table>
</div>


<?php }elseif(isset($_GET['id_rw']) && $_GET['id_rw']=="Semua") { ?>



    <script>
        var MONTHS = [
        <?php foreach ($kecamatan as $kecamatan) { 
            echo $kecamatan->bulan;     
        } ?>];
        var config = {
            type: 'line',
            data: {
                labels: [<?php foreach ($kecamatan_satu as $kecamatan_satu) { ?> 
                    "<?php $tgl=$kecamatan_satu->tahun.'-'.$kecamatan_satu->bulan.'-01'; echo date('F',strtotime($tgl)) ?>",  
                    <?php  } ?>],
                    datasets: [{
                        label: "<?php echo $detail_kelurahan->nama_kelurahan?>",
                        backgroundColor: window.chartColors.red,
                        borderColor: window.chartColors.red,
                        data: [
                        <?php foreach ($kecamatan_dua as $kecamatan_dua) { ?>
                            <?php echo $kecamatan_dua->iks_kelurahan ?>,
                        <?php } ?>

                        ],
                        fill: false,
                    }, ]
                },
                options: {
                    responsive: true,
                    title:{
                        display:true,
                        text:'DATA GRAFIK IKS '
                    },
                    tooltips: {
                        mode: 'index',
                        intersect: false,
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    },
                    scales: {
                        xAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'BULAN'
                            }
                        }],
                        yAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'NILAI IKS'
                            }
                        }]
                    }
                }
            };

            window.onload = function() {
                var ctx = document.getElementById("canvas").getContext("2d");
                window.myLine = new Chart(ctx, config);
            };

            document.getElementById('randomizeData').addEventListener('click', function() {
                config.data.datasets.forEach(function(dataset) {
                    dataset.data = dataset.data.map(function() {
                        return randomScalingFactor();
                    });

                });

                window.myLine.update();
            });

            var colorNames = Object.keys(window.chartColors);
            document.getElementById('addDataset').addEventListener('click', function() {
                var colorName = colorNames[config.data.datasets.length % colorNames.length];
                var newColor = window.chartColors[colorName];
                var newDataset = {
                    label: 'Dataset ' + config.data.datasets.length,
                    backgroundColor: newColor,
                    borderColor: newColor,
                    data: [],
                    fill: false
                };

                for (var index = 0; index < config.data.labels.length; ++index) {
                    newDataset.data.push(randomScalingFactor());
                }

                config.data.datasets.push(newDataset);
                window.myLine.update();
            });

            document.getElementById('addData').addEventListener('click', function() {
                if (config.data.datasets.length > 0) {
                    var month = MONTHS[config.data.labels.length % MONTHS.length];
                    config.data.labels.push(month);

                    config.data.datasets.forEach(function(dataset) {
                        dataset.data.push(randomScalingFactor());
                    });

                    window.myLine.update();
                }
            });

            document.getElementById('removeDataset').addEventListener('click', function() {
                config.data.datasets.splice(0, 1);
                window.myLine.update();
            });

            document.getElementById('removeData').addEventListener('click', function() {
            config.data.labels.splice(-1, 1); // remove the label first

            config.data.datasets.forEach(function(dataset, datasetIndex) {
                dataset.data.pop();
            });

            window.myLine.update();
        });
    </script>


    <script>
        $("#id_rw").chained("#id_kelurahan");
    </script>

    <script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>

    <div class="box-body table-responsive no-padding">
      <table class="table table-responsive-sm table-hover table-outline mb-0">
        <thead class="thead-light">
          <tr>
            <th class="text-center">Bulan</th>
            <th class="text-center">Nilai IKS</th>
        </tr>
    </thead>
    <tbody>
       <?php $i=1; foreach($tabel_grafik as $tabel_grafik) { ?>
          <tr>

            <td class="text-center">
              <div><?php $tgl=$tabel_grafik->tahun.'-'.$tabel_grafik->bulan.'-01';echo strtoupper($this->website->romawi($tabel_grafik->bulan)) ?></div>
          </td>
          <td class="text-center">
            <?php echo $tabel_grafik->iks_kelurahan ?>
       </td>
   </tr>
   <?php $i++; } ?>
</tbody>
</table>
</div>

<?php }else{ ?>



    <script>
        var MONTHS = [
        <?php foreach ($kecamatan as $kecamatan) { 
            echo $kecamatan->bulan;     
        } ?>];
        var config = {
            type: 'line',
            data: {
                labels: [<?php foreach ($kecamatan_satu as $kecamatan_satu) { ?> 
                    "<?php $tgl=$kecamatan_satu->tahun.'-'.$kecamatan_satu->bulan.'-01'; echo date('F',strtotime($tgl)) ?>",  
                    <?php  } ?>],
                    datasets: [{
                        label: "<?php echo $detail_kelurahan->nama_kelurahan.' RW '.$detail_rw->rw ?>",
                        backgroundColor: window.chartColors.red,
                        borderColor: window.chartColors.red,
                        data: [
                        <?php foreach ($kecamatan_dua as $kecamatan_dua) { ?>
                            <?php echo $kecamatan_dua->iks ?>,
                        <?php } ?>

                        ],
                        fill: false,
                    }, ]
                },
                options: {
                    responsive: true,
                    title:{
                        display:true,
                        text:'DATA GRAFIK IKS '
                    },
                    tooltips: {
                        mode: 'index',
                        intersect: false,
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    },
                    scales: {
                        xAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'BULAN'
                            }
                        }],
                        yAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'NILAI IKS'
                            }
                        }]
                    }
                }
            };

            window.onload = function() {
                var ctx = document.getElementById("canvas").getContext("2d");
                window.myLine = new Chart(ctx, config);
            };

            document.getElementById('randomizeData').addEventListener('click', function() {
                config.data.datasets.forEach(function(dataset) {
                    dataset.data = dataset.data.map(function() {
                        return randomScalingFactor();
                    });

                });

                window.myLine.update();
            });

            var colorNames = Object.keys(window.chartColors);
            document.getElementById('addDataset').addEventListener('click', function() {
                var colorName = colorNames[config.data.datasets.length % colorNames.length];
                var newColor = window.chartColors[colorName];
                var newDataset = {
                    label: 'Dataset ' + config.data.datasets.length,
                    backgroundColor: newColor,
                    borderColor: newColor,
                    data: [],
                    fill: false
                };

                for (var index = 0; index < config.data.labels.length; ++index) {
                    newDataset.data.push(randomScalingFactor());
                }

                config.data.datasets.push(newDataset);
                window.myLine.update();
            });

            document.getElementById('addData').addEventListener('click', function() {
                if (config.data.datasets.length > 0) {
                    var month = MONTHS[config.data.labels.length % MONTHS.length];
                    config.data.labels.push(month);

                    config.data.datasets.forEach(function(dataset) {
                        dataset.data.push(randomScalingFactor());
                    });

                    window.myLine.update();
                }
            });

            document.getElementById('removeDataset').addEventListener('click', function() {
                config.data.datasets.splice(0, 1);
                window.myLine.update();
            });

            document.getElementById('removeData').addEventListener('click', function() {
            config.data.labels.splice(-1, 1); // remove the label first

            config.data.datasets.forEach(function(dataset, datasetIndex) {
                dataset.data.pop();
            });

            window.myLine.update();
        });
    </script>


    <script>
        $("#id_rw").chained("#id_kelurahan");
    </script>

    <script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>

    <div class="box-body table-responsive no-padding">
      <table class="table table-responsive-sm table-hover table-outline mb-0">
        <thead class="thead-light">
          <tr>
            <th class="text-center">Bulan</th>
            <th class="text-center">Nilai IKS</th>
        </tr>
    </thead>
    <tbody>
       <?php $i=1; foreach($tabel_grafik as $tabel_grafik) { ?>
          <tr>

            <td class="text-center">
              <div><?php $tgl=$tabel_grafik->tahun.'-'.$tabel_grafik->bulan.'-01';echo strtoupper($this->website->romawi($tabel_grafik->bulan)) ?></div>
          </td>
          <td class="text-center">
           <?php echo $tabel_grafik->iks ?>
       </td>
   </tr>
   <?php $i++; } ?>
</tbody>
</table>
</div>



<?php } ?>
