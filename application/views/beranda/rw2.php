<h1 class="text-center">
	<?php if($this->uri->segment(2)=="rw") { echo strtoupper($title); }else{ ?>

   DATA GIS PENYAKIT DI WILAYAH KECAMATAN PASAR REBO PERIODE  
   <?php 
   $tanggal = $iks_kelurahan->tahun.'-'.$iks_kelurahan->bulan.'-01'; 
   echo strtoupper($this->website->bulan($tanggal));
 }
 ?>
</h1>
<hr>


<div id="map" style="min-height: 1000px;"></div>

<!-- <script type="text/javascript" src="http://localhost/pajero/assets/riset/leaflet/us-states.js"></script> -->
<script type="text/javascript" src="<?php echo base_url('beranda/koordinat_rw/'.$rw->id_rw.'/'.$id_kelurahan.'/'.$tahun.'/'.$bulan) ?>"></script>

<script type="text/javascript">

	var map = L.map('map').setView([<?php echo number_format($rw->latitude,'6') ?>, <?php echo number_format($rw->longitude,'6') ?>], 16);

	L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
		maxZoom: 18,
		attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
   '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
   'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
   id: 'mapbox.light'
 }).addTo(map);


//menampilkan PIN penyakit
  
var penyakit = L.icon({

    iconUrl: '<?php echo base_url('assets/upload/image/thumbs/'.$penyakit->icon) ?>',
    shadowUrl: 'leaf-shadow.png',

    iconSize:     [55, 60], // size of the icon
    shadowSize:   [50, 64], // size of the shadow
    iconAnchor:   [22, 94], // point of the icon which will correspond to marker's location
    shadowAnchor: [4, 62],  // the same for the shadow
    popupAnchor:  [-3, -76] // point from which the popup should open relative to the iconAnchor
});


L.marker([<?php echo number_format($penyakit->latitude,'6') ?>, <?php echo number_format($penyakit->longitude,'6') ?>], {icon: penyakit}).addTo(map).bindPopup("jumlah penyakit <?php echo $penyakit->nama_penyakit ?> ada <?php echo $penyakit->jumlah ?> kasus");





	// control that shows state info on hover
	var info = L.control();

	info.onAdd = function (map) {
		this._div = L.DomUtil.create('div', 'info');
		this.update();
		return this._div;
	};

	info.update = function (props) {
		this._div.innerHTML = '<h4><?php echo $kelurahan->nama_kelurahan ?></h4>' +  (props ?
			'<b>' + props.name + '</b><br />' + 'NILAI IKS ' + props.density  
			: 'ARAHKAN KURSOR PADA KELURAHAN');
	};

	info.addTo(map);


	// get color depending on population density value
	function getColor(d) {
		return 	d >= 0.8   ? '#00cc00' :
    d >= 0.5   ? '#ffff00' :
    '#ff0000';
  }

  function style(feature) {
    return {
     weight: 2,
     opacity: 1,
     color: 'white',
     dashArray: '3',
     fillOpacity: 0.7,
     fillColor: getColor(feature.properties.density)
   };
 }

 function highlightFeature(e) {
  var layer = e.target;

  layer.setStyle({
   weight: 5,
   color: '#666',
   dashArray: '',
   fillOpacity: 0.7
 });

  if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
   layer.bringToFront();
 }

 info.update(layer.feature.properties);
}

var geojson;

function resetHighlight(e) {
  geojson.resetStyle(e.target);
  info.update();
}

function zoomToFeature(e) {
  map.fitBounds(e.target.getBounds());
}


function onEachFeature(feature, layer) {
  layer.on({
   mouseover: highlightFeature,
   mouseout: resetHighlight,
   click: zoomToFeature
 });
}

geojson = L.geoJson(statesData, {
  style: style,
  onEachFeature: onEachFeature
}).addTo(map);

map.attributionControl.addAttribution('DATA GIS PENYAKIT DI <br>WILAYAH PASAR REBO');


var legend = L.control({position: 'bottomright'});

legend.onAdd = function (map) {

  var div = L.DomUtil.create('div', 'info legend'),
  grades = [0.3, 0.5, 0.8],
  labels = [],
  from, to;

  for (var i = 0; i < grades.length; i++) {
   from = grades[i];
   to = grades[i + 1];

   labels.push(
    '<i style="background:' + getColor(from + 0) + '"></i> ' +
    from + (to ? '&ndash;' + to : '+'));
 }

 div.innerHTML = labels.join('<br>');
 return div;
};

legend.addTo(map);

</script>      


<!-- GRAFIK IKS RW -->
<script>
  var chart;

  var chartData = [

  {
    "country": "Keluarga mengikuti program Keluarga Berencana (KB)",
    "visits": <?php echo $iks->kb; ?>,
    "color": "#900"
  },

  {
    "country": "Ibu melakukan persalinan di fasilitas kesehatan",
    "visits": <?php echo $iks->persalinan; ?>,
    "color": "#900"
  },

  {
    "country": "Bayi mendapat imunisasi dasar lengkap",
    "visits": <?php echo $iks->imunisasi; ?>,
    "color": "#900"
  },

  {
    "country": "Bayi mendapat air susu ibu (ASI) eksklusif",
    "visits": <?php echo $iks->asi; ?>,
    "color": "#900"
  },

  {
    "country": "Balita mendapatkan pematauan pertumbuhan",
    "visits": <?php echo $iks->pertumbuhan; ?>,
    "color": "#900"
  },

  {
    "country": "Penderita tuberkulosis paru mendapatkan pengobatan sesuai standar",
    "visits": <?php echo $iks->tb; ?>,
    "color": "#900"
  },

  {
    "country": "Penderita hipertensi melakukan pengobatan secara teratur",
    "visits": <?php echo $iks->hipertensi; ?>,
    "color": "#900"
  },

  {
    "country": "Penderita gangguan jiwa mendapatkan pengobatan dan tidak ditelantarkan",
    "visits": <?php echo $iks->gangguan_jiwa; ?>,
    "color": "#900"
  },

  {
    "country": "Anggota keluarga tidak ada yang merokok",
    "visits": <?php echo $iks->merokok; ?>,
    "color": "#900"
  },

  {
    "country": "Keluarga sudah menjadi anggota Jaminan Kesehatan Nasional (JKN)",
    "visits": <?php echo $iks->jkn; ?>,
    "color": "#900"
  },

  {
    "country": "Keluarga mempunyai akses sarana air bersih",
    "visits": <?php echo $iks->air_bersih; ?>,
    "color": "#900"
  },

  {
    "country": "Keluarga mempunyai akses atau menggunakan jamban sehat",
    "visits": <?php echo $iks->jamban; ?>,
    "color": "#900"
  },

  ];


  AmCharts.ready(function () {
                // SERIAL CHART
                chart = new AmCharts.AmSerialChart();
                chart.dataProvider = chartData;
                chart.categoryField = "country";
                chart.startDuration = 1;
                chart.depth3D = 50;
                chart.angle = 30;
                chart.marginRight = -45;

                // AXES
                // category
                var categoryAxis = chart.categoryAxis;
                categoryAxis.gridAlpha = 0;
                categoryAxis.axisAlpha = 0;
                categoryAxis.labelRotation = 45;
                categoryAxis.gridPosition = "start";

                // value
                var valueAxis = new AmCharts.ValueAxis();
                valueAxis.axisAlpha = 0;
                valueAxis.gridAlpha = 0;
                chart.addValueAxis(valueAxis);

                // GRAPH
                var graph = new AmCharts.AmGraph();
                graph.valueField = "visits";
                graph.colorField = "color";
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
                chart.write("chartdiv");
              });
            </script>

            <br>
            <hr>
            <h2 class="text-center">Data Profil Wilayah RW <?php echo $rw->rw.' Kelurahan '.$kelurahan->nama_kelurahan ?></h2>
            <hr>
            <table class="table table-responsive-sm table-bordered table-striped table-sm" id="example1">
              <thead>
                <tr>
                  <th class="text-center" style="background: #20a8d8;">Ketua RW/Kontak</th>
                  <th class="text-center" style="background: #20a8d8;">Petugas/Kontak</th>
                  <th class="text-center" style="background: #20a8d8;">Jumlah Penduduk</th>
                  <th class="text-center" style="background: #20a8d8;">Jumlah KK</th>
                  <th class="text-center" style="background: #20a8d8;">Luas Wilayah</th>
                  <th class="text-center" style="background: #20a8d8;">Batas Wilayah</th>
                </tr>
              </thead>
              <tbody>
                <?php $i=1; foreach($profil as $profil) { ?>
                  <tr>
                    <td class="text-center"><?php echo $profil->ketua_rw ?><br>Contact : <?php echo $profil->kontak ?></td>
                    <td class="text-center"><?php echo $profil->nama_pajero ?><br>Contact : <?php echo $profil->kontak_pajero ?></td>
                    <td class="text-center"><strong><?php echo $profil->data_dasar_penduduk ?> Jiwa</strong></td>
                    <td class="text-center"><strong><?php echo $profil->jumlah_kk ?> KK</strong><br>Laki-laki: <?php echo $profil->penduduk_laki ?> jiwa<br>Perempuan: <?php echo $profil->penduduk_perempuan ?> Jiwa</td>
                    <td class="text-center"><?php echo $profil->luas_wilayah ?> Ha</td>
                    <td class="text-center"><?php echo $profil->batas_wilayah ?></td>

                  </tr>
                  <?php $i++; } ?>
                </tbody>
              </table>

              <br>
              <hr>
              <h2 class="text-center">Data Sarana Dan Prasarana Wilayah RW <?php echo $rw->rw.' Kelurahan '.$kelurahan->nama_kelurahan ?></h2>
              <hr>

              <div class="row">
                <div class="col-md-12">
                  <div class="card">

                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="row">
                            <?php foreach ($fasilitas as $fasilitas) { ?>
                              <div class="col-sm-3">
                                <div class="callout callout-info">
                                 <a href="<?php echo base_url('beranda/detail_fasilitas/'.$fasilitas->id_rw.'/'.$fasilitas->id_kelurahan.'/'.$fasilitas->id_jenis_fasilitas) ?>">
                                  <small class="text-muted">
                                   <?php echo $fasilitas->jenis ?></small>
                                 </a>
                                 <br>
                                 <strong class="h4"><?php echo $fasilitas->total ?></strong>
                                 <div class="chart-wrapper">
                                  <canvas id="sparkline-chart-1" width="100" height="30"></canvas>
                                </div>
                              </div>
                            </div>  
                          <?php } ?>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>


            <br>
            <hr>
            <h2 class="text-center">Data SDM Wilayah RW <?php echo $rw->rw.' Kelurahan '.$kelurahan->nama_kelurahan ?></h2>
            <hr>

            <div class="row">
              <div class="col-md-12">
                <div class="card">

                  <div class="card-body">
                    <div class="row">
                      <div class="col-sm-12">
                        <div class="row">
                          <?php foreach ($sdm as $sdm) { ?>
                            <div class="col-sm-3">
                              <div class="callout callout-info">
                                <a href="<?php echo base_url('beranda/detail_sdm/'.$sdm->id_rw.'/'.$sdm->id_kelurahan.'/'.$sdm->id_jenis_sdm) ?>">
                                <small class="text-muted">
                                  <?php echo $sdm->jenis_sdm ?></small>
                                </a>
                                <br>
                                <strong class="h4"><?php echo $sdm->total ?></strong>
                                <div class="chart-wrapper">
                                  <canvas id="sparkline-chart-1" width="100" height="30"></canvas>
                                </div>
                              </div>
                            </div>  
                          <?php } ?>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>


                <!-- <table class="table table-responsive-sm table-bordered table-striped table-sm" id="example1">
                  <thead>
                    <tr>
                      <th class="text-center" style="background: #20a8d8;">Posyandu Balita</th>
                      <th class="text-center" style="background: #20a8d8;">Posyandu Lansia</th>
                      <th class="text-center" style="background: #20a8d8;">Posbindu</th>
                      <th class="text-center" style="background: #20a8d8;">Sarana Ibadah</th>
                      <th class="text-center" style="background: #20a8d8;">Sarana Pendidika</th>
                      <th class="text-center" style="background: #20a8d8;">Sarana Kesehatan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="text-center">
                        <?php $i=1; foreach($ponbal as $ponbal) { ?>
                          <?php echo $ponbal->nama_fasilitas ?><br>
                          <?php $i++; } ?>
                        </td>

                        <td class="text-center">
                          <?php $i=1; foreach($poslansia as $poslansia) { ?>
                            <?php echo $poslansia->nama_fasilitas ?>

                            <?php $i++; } ?>
                          </td>

                          <td class="text-center">
                            <?php $i=1; foreach($posbindu as $posbindu) { ?>
                              <?php echo $posbindu->nama_fasilitas ?>
                              <?php $i++; } ?>
                            </td>

                            <td class="text-center">
                              <?php $i=1; foreach($ibadah as $ibadah) { ?>
                                <?php echo $ibadah->nama_fasilitas ?>
                                <?php $i++; } ?>
                              </td>

                              <td class="text-center">
                                <?php $i=1; foreach($pendidikan as $pendidikan) { ?>
                                  <?php echo $pendidikan->nama_fasilitas ?> Ha
                                  <?php $i++; } ?>
                                </td>

                                <?php $i=1; foreach($kesehatan as $kesehatan) { ?>
                                  <td class="text-center"><?php echo $kesehatan->nama_fasilitas ?></td>
                                  <?php $i++; } ?>

                                </tr>
                              </tbody>
                            </table> -->


                            <hr>
                            <h2 class="text-center"><?php echo strtoupper($title) ?></h2>
                            <hr>
                            <div id="chartdiv" style="width: 100%; height: 700px;"></div>