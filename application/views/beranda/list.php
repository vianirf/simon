<!-- <?php echo form_open(base_url('beranda')); ?>
<div class="row">
	
	<div class="col-sm-12 text-center">
		<?php foreach($tahunan as $tahunan) { ?>
			<a href="<?php echo base_url('beranda/tahun/'.$tahunan->tahun) ?>" class="btn btn-primary">
				<i class="fa fa-calendar"></i> IKS Tahun <?php echo $tahunan->tahun ?>
			</a>
		<?php } ?>
		<hr>
	</div>


	<div class="col-sm-4">
		<select name="bulan" class="form-control form-control-sm" required="required">
			<option value="">PILIH BULAN</option>
			<?php foreach($list_bulan as $list_bulan) { ?>
				<option value="<?php echo $list_bulan->bulan ?>" <?php if($this->uri->segment(2)=="periode"  && $this->uri->segment(4)==$list_bulan->bulan) { echo "selected"; } ?>>
					<?php 
					echo strtoupper($this->website->romawi($list_bulan->bulan));
					?>
				</option>
			<?php } ?>		
		</select>
	</div>


	<div class="col-sm-4">
		<select name="tahun" class="form-control form-control-sm" required="required">

			<option value="">PILIH TAHUN</option>
			<?php foreach($list_tahun as $list_tahun) { ?>
				<option value="<?php echo $list_tahun->tahun ?>" <?php if($this->uri->segment(2)=="periode"  && $this->uri->segment(3)==$list_tahun->tahun) { echo "selected"; } ?>>
					<?php 
					echo $list_tahun->tahun;
					?>
				</option>
			<?php } ?>
			
		</select>
	</div>
	
	<div class="col-md-4">
		<button type="submit" class="btn btn-success btn-lg" name="submit">
			<i class="fa fa-search"></i> Lihat Data
		</button>
	</div>
</div>
<hr>
<?php echo form_close(); ?> -->

<h1 class="text-center">
	<?php if($this->uri->segment(2)=="periode") { echo strtoupper($title); }else{ ?>

		DATA GIS PENYAKIT DI WILAYAH KECAMATAN PASAR REBO PERIODE 
		<?php 
		$tanggal = $iks_kelurahan->tahun.'-'.$iks_kelurahan->bulan.'-01'; 
		echo strtoupper($this->website->bulan($tanggal));
	}
	?>
</h1>
<hr>

<?php if($kelurahanku) { ?>

	<div id="map" style="min-height: 1000px;"></div>

	<!-- <script type="text/javascript" src="http://localhost/pajero/assets/riset/leaflet/us-states.js"></script> -->
	<!-- 	map peta -->
	<script type="text/javascript" src="<?php echo base_url('beranda/koordinat/3172010/'.$iks_kelurahan->tahun.'/'.$iks_kelurahan->bulan) ?>"></script>

	<script type="text/javascript">

		var map = L.map('map').setView([<?php echo number_format($kecamatan->latitude,'4') ?>, <?php echo number_format($kecamatan->longitude,'4') ?>], 14);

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
		this._div.innerHTML = '<h4>INDEKS KELUARGA SEHAT</h4>' +  (props ?
			'<b>' + props.name + ' </b><br />NILAI IKS: ' + props.iks + ' '
			: 'ARAHKAN KURSOR PADA KELURAHAN');
	};

	info.addTo(map);


	// get color depending on population density value
	function getColor(iks) {
		return 	iks >= 0.8   ? '#00cc00' :
		iks >= 0.5   ? '#ffff00' :
		'#ff0000';
	}

	function style(feature) {
		return {
			weight: 2,
			opacity: 1,
			color: 'white',
			dashArray: '3',
			fillOpacity: 0.7,
			fillColor: getColor(feature.properties.iks)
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
			<?php foreach($kelurahan as $kelurahan) { ?>
				case '<?php echo $kelurahan->nama_kelurahan ?>': 
				urlLink = '<?php echo base_url("beranda/kelurahan/".$kelurahan->id_kelurahan."/".$iks_kelurahan->tahun."/".$iks_kelurahan->bulan) ?>';
				break;
			<?php } ?>
		};
		window.open(urlLink, '_self');
	}

	//feature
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

	map.attributionControl.addAttribution('DATA GIS PENYAKIT DI <br>WILAYAH KECAMATAN PASAR REBO');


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
            <h2 class="text-center">INFOGRAFIS IKS PASAR REBO PERIODE 
             <?php 
             $tanggal = $iks_kelurahan->tahun.'-'.$iks_kelurahan->bulan.'-01'; 
             echo strtoupper($this->website->bulan($tanggal));
             ?>

           </h2>
           <hr>
           <div id="chartdiv" style="width: 100%; height: 700px;"></div>

    <?php }else{ ?>
    	<p class="alert alert-info text-center">
    		Mohon maaf data tidak tersedia untuk periode tersebut
    	</p>
    <?php } ?>
