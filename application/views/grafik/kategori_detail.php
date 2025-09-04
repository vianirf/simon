<?php

?>

<div class="row">
<div class="col-md-12 text-center">
  <h4><?php echo strtoupper($kategori_statistik->nama_kategori_statistik) ?>
  <br>
  PROVINSI <em><strong><?php echo strtoupper($provinsi_detail->nama_provinsi) ?></strong></em> TAHUN <em><strong><?php echo $this->uri->segment(5) ?></strong></em> SUMBDER DATA <em><strong><?php echo strtoupper(str_replace('-',' ',$this->uri->segment(6))) ?></strong></em>
  <br>
    <?php echo strtoupper($statistik->judul_statistik) ?></h4>
    <hr>
</div>
<div class="col-md-4">
  

<div id="container" style="width:98%; min-height: 600px;"></div>
    <script>
        // Prepare demo data
// Data is joined to map using value of 'hc-key' property by default.
// See API docs for 'joinBy' for more info on linking data and map.
var data = [
  ['id-3700', 0],
  ['id-ac', 1],
  ['id-ki', 2],
  ['id-jt', 3],
  ['id-be', 4],
  ['id-bt', 5],
  ['id-kb', 6],
  ['id-bb', 7],
  ['id-ba', 8],
  ['id-ji', 9],
  ['id-ks', 10],
  ['id-nt', 11],
  ['id-se', 12],
  ['id-kr', 13],
  ['id-ib', 14],
  ['id-su', 15],
  ['id-ri', 16],
  ['id-sw', 17],
  ['id-la', 18],
  ['id-sb', 19],
  ['id-ma', 20],
  ['id-nb', 21],
  ['id-sg', 22],
  ['id-st', 23],
  ['id-pa', 24],
  ['id-jr', 25],
  ['id-1024', 26],
  ['id-jk', 27],
  ['id-go', 28],
  ['id-yo', 29],
  ['id-kt', 30],
  ['id-sl', 31],
  ['id-sr', 32],
  ['id-ja', 33],
  ['id-ku', 34] // new region, Kalimantan Utara
];

// Create the chart
Highcharts.mapChart('container', {
  chart: {
    map: 'countries/id/id-all'
  },
  title: {
    text: '<?php echo strtoupper($provinsi_detail->nama_provinsi); ?>'
  },
  subtitle: {
    text: 'Source map: <a href="http://code.highcharts.com/mapdata/countries/id/id-all.js">Indonesia</a>'
  },
  mapNavigation: {
    enabled: true,
    buttonOptions: {
      verticalAlign: 'bottom'
    }
  },
  colorAxis: {
    min: 0
  },
  series: [{
    data: data,
    name: 'Random data',
    states: {
      hover: {
        color: '#BADA55'
      }
    },
    dataLabels: {
      enabled: true,
      format: '{point.name}'
    }
  }]
});

    </script>
</div>


<div class="col-md-8">
  <script>
            var chart;
            var legend;

            var chartData = [
            <?php 
            foreach($parameter_statistik_detail as $parameter_statistik_detail) { 
              $id_statistik             = $statistik->id_statistik;
              $id_kategori_statistik    = $kategori_statistik->id_kategori_statistik;
              $id_provinsi              = $provinsi_detail->nama_provinsi;
              $id_parameter_statistik   = $parameter_statistik_detail->id_parameter_statistik;
              $tahun                    = $this->uri->segment(5);
              $sumber_data              = str_replace('-',' ',$this->uri->segment(6));
              $nilai_data = $this->data_statistik_model->parameter_statistik_nilai_sumber($id_statistik,$id_kategori_statistik,$id_provinsi,$id_parameter_statistik,$tahun,$sumber_data);
            ?>
            // <?php echo $id_statistik ?>

                {
                    "country": "<?php echo $parameter_statistik_detail->nama_parameter_statistik ?>",
                    "value": <?php if($nilai_data) { echo $nilai_data->nilai; }else{ echo 0;} ?>

                },
            <?php } ?>
            ];

            AmCharts.ready(function () {
                // PIE CHART
                chart = new AmCharts.AmPieChart();
                chart.dataProvider = chartData;
                chart.titleField = "country";
                chart.valueField = "value";
                chart.outlineColor = "#FFFFFF";
                chart.outlineAlpha = 0.8;
                chart.outlineThickness = 2;
                chart.balloonText = "[[title]]<br><span style='font-size:14px'><b>[[value]]</b> ([[percents]]%)</span>";
                // this makes the chart 3D
                chart.depth3D = 15;
                chart.angle = 30;

                // WRITE
                chart.write("chartdiv");
            });
        </script>
  <div id="chartdiv" style="width: 100%; height: 500px;"></div>
</div>
</div>
       