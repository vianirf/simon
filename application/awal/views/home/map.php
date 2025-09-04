<?php
$nama_kabupaten 		= $data_terakhir->kabupaten;
$koordinat_kabupaten	= $this->kabupaten_model->nama_kabupaten($nama_kabupaten);
$latitude 				= number_format($koordinat_kabupaten->latitude,'2');
$longitude 				= number_format($koordinat_kabupaten->longitude,'2');
// KECAMATAN
$nama_kecamatan 		= $data_terakhir->kecamatan;
$koordinat_kecamatan 	= $this->kecamatan_model->nama_kecamatan($nama_kecamatan);
$latitude_kecamatan 	= number_format($koordinat_kecamatan->latitude,'2');
$longitude_kecamatan 	= number_format($koordinat_kecamatan->longitude,'2');
?>
<hr>
<div id='map'></div>

<!-- <script type="text/javascript" src="<?php echo base_url() ?>assets/riset/leaflet/us-states.js"></script> -->
<script type="text/javascript" src="<?php echo base_url('lihat/koordinat/'.$statistik->slug_statistik.'/'.$data_terakhir->id_parameter_statistik.'/'.str_replace(' ','-',$data_terakhir->kabupaten).'/'.str_replace(' ','-',$data_terakhir->kecamatan)) ?>"></script>

<script type="text/javascript">

	var map = L.map('map').setView([<?php echo $latitude_kecamatan ?>, <?php echo $longitude_kecamatan ?>], 14);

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
		this._div.innerHTML = '<h4><?php echo strtoupper($parameter->nama_parameter_statistik) ?></h4>' +  (props ?
			'<b>' + props.name + '</b><br />' + props.density + ' % / mi<sup>2</sup>'
			: 'ARAHKAN KURSOR PADA KELURAHAN');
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

	map.attributionControl.addAttribution('<?php echo strtoupper($parameter->nama_parameter_statistik) ?> <br>KABUPATEN/KOTA <?php echo $data_terakhir->kabupaten ?> KECAMATAN <?php echo $data_terakhir->kecamatan ?>');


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