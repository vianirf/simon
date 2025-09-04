<p class="pull-right">
	<a href="<?php echo base_url() ?>" class="btn btn-success"><i class="fa fa-backward"></i> Kembali</a>
</p>
<div class="clearfix"></div>
<h1 class="text-center"><?php echo strtoupper($title) ?></h1>
<hr>

<div id="map" style="min-height: 1000px;"></div>

<!-- <script type="text/javascript" src="http://localhost/pajero/assets/riset/leaflet/us-states.js"></script> -->


<script type="text/javascript" src="<?php echo base_url('beranda/koordinat_kelurahan/'.$kelurahan->id_kelurahan.'/'.$tahun.'/'.$bulan) ?>"></script>



<script type="text/javascript">

// tampilan map peta
var map = L.map('map').setView([<?php echo number_format($kelurahan->latitude,'6') ?>, <?php echo number_format($kelurahan->longitude,'6') ?>], 15);

L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
  maxZoom: 18,
  attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
  '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
  'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
  id: 'mapbox.light'
}).addTo(map);

  //end tampilan map peta


    //menampilkan PIN penyakit perkelurahan

    var LeafIcon = L.Icon.extend({
      options: {
        shadowUrl: 'leaf-shadow.png',
      iconSize:     [35, 40], // size of the icon
      shadowSize:   [50, 64], // size of the shadow
      iconAnchor:   [5, 60], // point of the icon which will correspond to marker's location
      shadowAnchor: [4, 62],  // the same for the shadow
      popupAnchor:  [-3, -76] // point from which the popup should open relative to the iconAnchor
    }
  });

    <?php foreach($icon_penyakit as $icon_penyakit) { ?>
      var <?php echo str_replace(' ','',$icon_penyakit->nama_penyakit) ?> = new LeafIcon({iconUrl: '<?php echo base_url('assets/upload/image/thumbs/'.$icon_penyakit->icon) ?>'});
    <?php } ?>
  // var redIcon = new LeafIcon({iconUrl: 'leaf-red.png'});
  // var  orangeIcon = new LeafIcon({iconUrl: 'leaf-orange.png'});

  <?php foreach($penyakit as $penyakit) { ?>
    L.marker([<?php echo number_format($penyakit->latitude,'6') ?>, <?php echo number_format($penyakit->longitude,'6') ?>], {icon: <?php echo str_replace(' ','',$penyakit->nama_penyakit) ?> }).addTo(map).bindPopup("jumlah penyakit <?php echo $penyakit->nama_penyakit ?> ada <?php echo $penyakit->jumlah ?> kasus,<br>Lokasi: RW <?php echo $penyakit->rw ?>");
  <?php } ?>


	// control that shows state info on hover
	var info = L.control();

	info.onAdd = function (map) {
		this._div = L.DomUtil.create('div', 'info');
		this.update();
		return this._div;
	};

	info.update = function (props) {
		this._div.innerHTML = '<h4><?php echo $kelurahan->nama_kelurahan ?></h4>' +  (props ?
			'<b>' + props.name + '</b><br /> NILAI IKS: ' + props.density + ' '
			: 'ARAHKAN KURSOR PADA KELURAHAN');
	};

	info.addTo(map);


	// get color depending on population density value
	function getColor(d) {
		return 	d >= 0.8  ? '#00cc00' :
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

	// State link
  function stateLink(e) {
    console.log(e.target.feature.properties.name);
    var urlLink;
    switch (e.target.feature.properties.name) {
      <?php foreach($rw as $rw) { ?>
        case 'RW <?php echo $rw->rw ?>': 
        urlLink = '<?php echo base_url("beranda/rw/".$rw->id_rw.'/'.$id_kelurahan.'/'.$tahun.'/'.$bulan) ?>';
        break;
      <?php } ?>
    };
    window.open(urlLink, '_self');
  }

  function onEachFeature(feature, layer) {
    layer.on({
     mouseover: highlightFeature,
     mouseout: resetHighlight,
     click: stateLink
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

            <hr>
            <h2 class="text-center">GRAFIK IKS KELURAHAN <?php echo $iks_kelurahan->nama_kelurahan ?> PERIODE 
             <?php 
             $tanggal = $iks_kelurahan->tahun.'-'.$iks_kelurahan->bulan.'-01'; 
             echo strtoupper($this->website->bulan($tanggal));
             ?>

           </h2>
           <hr>
           <div id="chartdiv" style="width: 100%; height: 700px;"></div>