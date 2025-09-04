<?php if(count($this->cart->contents()) > 0) { 
$id_parameter_statistik 	= $this->session->userdata('id_parameter_statistik');
$parameter_statistik 		= $this->parameter_statistik_model->detail($id_parameter_statistik);
?>
<h2 class="alert alert-info text-center">PERBANDINGAN DATA<br>
<?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?></h2>
<script>
    var chart;

    var chartData1 = [
    <?php 
    foreach ($this->cart->contents() as $kecamatan) {
    	$kabupatenku 			= $kecamatan['kabupaten'];
    	$kecamatanku 			= $kecamatan['name']; 
    	$id_statistik2			= $this->session->userdata('id_statistik');
    	$id_kategori_statistik 	= $this->session->userdata('id_kategori_statistik');
    	$id_parameter_statistik = $this->session->userdata('id_parameter_statistik');
    	// coba
    	// echo $kabupatenku.'KAB<br>';
    	// echo $kecamatanku.'KEC<br>';
    	// echo $id_statistik2.'IDSTA<br>';
    	// echo $id_kategori_statistik.'ID_KA<br>';
    	// echo $id_parameter_statistik.'ID_PA<br>'
    	// DATA
    	$all_camat 				= $this->lihat_model->data_terakhir_kecamatan($id_statistik2,$id_parameter_statistik,$kabupatenku,$kecamatanku);
    	$kecamatannya 			= $all_camat->kecamatan;
    	$kabupatennya 			= $all_camat->kabupaten;
    	// NILAI
    	$nilai 					= $this->lihat_model->data_terakhir_kelurahan($id_statistik2,$id_parameter_statistik,$kabupatennya,$kecamatannya);
    	foreach($nilai as $nilai) {
     ?>
            {
            	"country": "<?php echo $nilai->kelurahan ?>",
                "PENELITIAN2018": <?php echo $nilai->nilai ?>,
             },
            
      <?php }} ?>
    ];


    AmCharts.ready(function () {
        // SERIAL CHART
        chart = new AmCharts.AmSerialChart();
        chart.dataProvider = chartData1;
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
        valueAxis.title = "<?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?>";
        valueAxis.titleColor = "#000";
        valueAxis.unit = "%";
        chart.addValueAxis(valueAxis);

        // GRAPHS
        
        // first graph
        var graphPENELITIAN2018 = new AmCharts.AmGraph();
        graphPENELITIAN2018.title = "2018";
        graphPENELITIAN2018.valueField = "PENELITIAN2018";
        graphPENELITIAN2018.type = "column";
        graphPENELITIAN2018.lineAlpha = 0;
        graphPENELITIAN2018.lineColor = "#00e64d";
        graphPENELITIAN2018.fillAlphas = 1;
        graphPENELITIAN2018.balloonText = "<?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?> DI  [[category]] (2018): <b>[[value]]</b>";
        chart.addGraph(graphPENELITIAN2018);
                

        chart.write("chartdiv1");
    });
</script>
<div id="chartdiv1" style="width: 100%; height: 800px;"></div>

<hr>
<?php 
$latitude 	= number_format($prov_detail->latitude,'2');
$longitude 	= number_format($prov_detail->longitude,'2');
?>
<div id='map'></div>

<!-- <script type="text/javascript" src="http://localhost/dki/assets/riset/leaflet/us-states.js"></script> -->
<script type="text/javascript" src="<?php echo base_url('perbandingan/koordinat') ?>"></script>

<script type="text/javascript">

	var map = L.map('map').setView([<?php echo $latitude ?>, <?php echo $longitude ?>], 12);

	L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
		maxZoom: 18,
		attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
			'<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
			'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
		id: 'mapbox.light'
	}).addTo(map);


	// control that shows state info on hover
	var info = L.control();

	info.onAdd = function (map) {
		this._div = L.DomUtil.create('div', 'info');
		this.update();
		return this._div;
	};

	info.update = function (props) {
		this._div.innerHTML = '<h4><?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?></h4>' +  (props ?
			'<b>' + props.name + '</b><br />' + props.density + ' % / mi<sup>2</sup>'
			: 'ARAHKAN KURSOR KE KELURAHAN');
	};

	info.addTo(map);


	// get color depending on population density value
	function getColor(d) {
		return d > 70 ? '#800026' :
				d > 60  ? '#BD0026' :
				d > 50  ? '#E31A1C' :
				d > 40  ? '#FC4E2A' :
				d > 30   ? '#FD8D3C' :
				d > 20   ? '#FEB24C' :
				d > 10   ? '#FED976' :
							'#FFEDA0';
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

	map.attributionControl.addAttribution('<?php echo strtoupper($parameter_statistik->nama_parameter_statistik) ?>');


	var legend = L.control({position: 'bottomright'});

	legend.onAdd = function (map) {

		var div = L.DomUtil.create('div', 'info legend'),
			grades = [0, 10, 20, 30, 40, 50, 60, 70],
			labels = [],
			from, to;

		for (var i = 0; i < grades.length; i++) {
			from = grades[i];
			to = grades[i + 1];

			labels.push(
				'<i style="background:' + getColor(from + 1) + '"></i> ' +
				from + (to ? '&ndash;' + to : '+'));
		}

		div.innerHTML = labels.join('<br>');
		return div;
	};

	legend.addTo(map);

</script>    
<?php } ?>