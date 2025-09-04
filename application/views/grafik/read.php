<?php $this->load->view('home/form_cari') ?>
<style type="text/css" media="screen">
	#container {
		height: 500px; 
    min-width: 310px; 
    max-width: 2000px;
    width: 100%; 
    margin: 0 auto; 
    padding: 0;
	}
</style>
<div id="container"></div>
	<script>
		// Prepare demo data
// Data is joined to map using value of 'hc-key' property by default.
// See API docs for 'joinBy' for more info on linking data and map.
var data = [
  ['id-3700', 0],
  <?php foreach($provinsi as $provinsi) { ?>
  ['<?php echo $provinsi->kode_highmap ?>', <?php if($provinsi->kode_highmap==$provinsi_detail->kode_highmap) { echo 120; }else{ echo $provinsi->id_provinsi; } ?>],
  <?php } ?>
];

// Create the chart
Highcharts.mapChart('container', {
  chart: {
    map: 'countries/id/id-all',
  },
  title: {
    text: '<?php echo strtoupper($kategori_statistik->nama_kategori_statistik) ?><br><?php echo strtoupper($statistik->judul_statistik) ?>'
  },
  subtitle: {
    text: 'Source map: <a href="http://code.highcharts.com/mapdata/countries/id/id-all.js">Indonesia</a>'
  },
   plotOptions: {
            series: {
            	cursor: 'pointer',
                point: {
                    events: {
                        click: function () {
                            location.href = '<?php echo base_url('grafik/read/'.$statistik->slug_statistik.'/'.$kategori_statistik->slug_kategori_statistik) ?>/' + this.properties['hc-key']+'#grafik';
                        }
                    }
                }
            }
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
    name: 'Kode Provinsi',
    states: {
      hover: {
        color: '#900'
      }
    },
    dataLabels: {
      enabled: true,
      format: '{point.name}'
    }
  }]
});

	</script>
<hr>
<?php include('read_pie.php') ?>