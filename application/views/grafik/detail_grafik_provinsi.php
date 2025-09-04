<?php 
$parameter  = $this->parameter_statistik_model->detail($id_parameter_statistik);
$nomor      = $parameter->id_parameter_statistik;

    $id_parameter_statistik = $parameter->id_parameter_statistik;
    // if($nomor==1) {
// PROVINSI
$data_provinsi          = $this->data_statistik_model->kategori_statistik_provinsi($id_statistik,$id_kategori_statistik);

 $nilai          = $this->grafik_model->nilai($id_statistik,$id_kategori_statistik,$sumber_data,$kode_highmap,$tahun); 
?>
<style type="text/css" media="screen">
	.chartdiv {
			width: 100%;
			height: 600px;
		}
</style>
<h2 class="alert alert-info text-center"><?php echo strtoupper($kategori_statistik->nama_kategori_statistik.$area_title.'<br> PADA TAHUN '.$tahun.' SUMBER DATA '.$sumber_data) ?></h2>

<script type="text/javascript">
	var chart = AmCharts.makeChart( "chartdiv", {
		"type": "pie",
		"titles": [ {
			"text": "<?php echo strtoupper($kategori_statistik->nama_kategori_statistik.' PADA TAHUN '.$tahun.' SUMBER DATA '.$sumber_data) ?>",
			"size": 16
		} ],
		"dataProvider": [ 
		 <?php foreach($nilai as $nilai) { ?>
		{
			"country": "<?php echo $nilai->nama_parameter_statistik ?>",
			"visits": <?php echo $nilai->nilai ?>
		}, 
		<?php } ?>
		 ],
		"valueField": "visits",
		"titleField": "country",
		"startEffect": "elastic",
		"startDuration": 2,
		"labelRadius": 15,
		"innerRadius": "30%",
		"depth3D": 30,
		"balloonText": "[[title]]<br><span style='font-size:14px'><b>[[value]]</b> ([[percents]]%)</span>",
		"angle": 15,
		"legend": {
			"position": "right"
		},
		"export": {
			"enabled": true,
			"menu": [ {
				"class": "export-main",
				"menu": [ {
					"label": "Download",
					"menu": [ "PNG", "JPG", "CSV" ]
				}, {
					"label": "Annotate",
					"action": "draw",
					"menu": [ {
						"class": "export-drawing",
						"menu": [ "PNG", "JPG", "CANCEL" ]
					} ]
				} ]
			} ]
		}
	} );
</script>
<div class="chartdiv" id="chartdiv"></div>