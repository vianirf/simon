<?php
// Site
$site_info = $this->konfigurasi_model->home();
// echo $this->session->userdata('akses_level_member');
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<base href="./">
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<!--[if IE]> <meta http-equiv="X-UA-Compatible" content="IE=edge"> <![endif]-->
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title><?php echo $title; ?></title>
	<meta name="description" content="<?php echo strip_tags($site_info->tentang).', '.$title ?>">
	<meta name="keywords" content="<?php echo $site_info->keywords.', '.$title  ?>">
	<meta name="author" content="<?php echo $site_info->namaweb ?>">
	<!-- Select2 -->
	<link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bower_components/select2/dist/css/select2.min.css">
	<!-- Favicon and Apple Icons -->
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/upload/image/'.$site_info->icon); ?>">
	<!-- Icons-->
	<link href="<?php echo base_url() ?>assets/core-ui/node_modules/@coreui/icons/css/coreui-icons.min.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/core-ui/node_modules/flag-icon-css/css/flag-icon.min.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/core-ui/node_modules/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/core-ui/node_modules/simple-line-icons/css/simple-line-icons.css" rel="stylesheet">
	<!-- <link href="<?php echo base_url() ?>assets/core-ui/node_modules/bootstrap/scss/_carousel.scss" rel="stylesheet"> -->


	<!-- owlcarousel -->
	<link rel="stylesheet" href="<?php echo base_url() ?>assets/carousel/dist/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="<?php echo base_url() ?>assets/carousel/dist/carousel/owl.theme.default.min.css">

	<link rel="stylesheet" href="<?php echo base_url() ?>assets/carousel/dist/assets/animate.css">


	<!-- //fancybox -->
	<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/source/jquery.fancybox.css?v=2.1.5" media="screen" /> -->




	<!-- Main styles for this application-->
	<link href="<?php echo base_url() ?>assets/core-ui/src/css/style.css" rel="stylesheet">
	<link href="<?php echo base_url() ?>assets/core-ui/src/vendors/pace-progress/vendors/pace-progress/css/pace.min.css" rel="stylesheet">


	<!-- jQuery 3 -->
	<script src="<?php echo base_url() ?>assets/jquery-ui/external/jquery/jquery.js"></script>
	<!-- JQUERY UI -->
	<link rel="stylesheet" href="<?php echo base_url('assets/jquery-ui/jquery-ui.min.css') ?>">
	<script src="<?php echo base_url('assets/jquery-ui/jquery-ui.min.js') ?>" type="text/javascript"></script>
	<!-- jquery chained -->
	<script src="<?php echo base_url('assets/js/jquery.chained.min.js') ?>"></script>

	<!-- DataTables -->
	<link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">



	<!-- AMMAP -->
	<link rel="stylesheet" href="<?php echo base_url() ?>assets/ammap/ammap/ammap.css" type="text/css">
	<script src="<?php echo base_url() ?>assets/ammap/ammap/ammap.js" type="text/javascript"></script>
	<!-- check ammap/maps/js/ folder to see all available countries -->
	<!-- map file should be included after ammap.js -->
	<script src="<?php echo base_url() ?>assets/ammap/ammap/maps/js/indonesiaLow.js" type="text/javascript"></script>

	<!-- HIGMAP -->
	<script src="https://code.highcharts.com/maps/highmaps.js"></script>
	<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
	<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>
	<script src="<?php echo base_url() ?>assets/highmaps/id-map.js"></script>

	<!-- AMCHART -->
	<script src="<?php echo base_url() ?>assets/amcharts/amcharts/amcharts.js" type="text/javascript"></script>
	<script src="<?php echo base_url() ?>assets/amcharts/amcharts/pie.js" type="text/javascript"></script>
	<script src="<?php echo base_url() ?>assets/amcharts/amcharts/serial.js" type="text/javascript"></script>
	<script src="<?php echo base_url() ?>assets/amcharts/amcharts/plugins/export/export.js" type="text/javascript"></script>


	<!-- chart js -->
	<script src="<?php echo base_url() ?>assets/chart.js/dist/Chart.bundle.js"></script>
	<script src="<?php echo base_url() ?>assets/chart.js/samples/utils.js"></script>

	<!-- materialize js -->
<!-- <script src="<?php echo base_url() ?>assets/css/materialize/js/materialize.js" type="text/javascript"></script>
	<script src="<?php echo base_url() ?>assets/css/materialize/js/materialize.min.js" type="text/javascript"></script> -->


	<link  type="text/css" href="<?php echo base_url() ?>assets/amcharts/amcharts/plugins/export/export.css" rel="stylesheet">
	<?php echo $site_info->metatext ?>
	<!-- js leaflet map -->
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.4.0/dist/leaflet.css" integrity="sha512-puBpdR0798OZvTTbP4A8Ix/l+A4dHDD0DGqYW6RQ+9jxkRFclaxxQb/SJAWZfWAkuyeQUytO7+7N4QKrDh+drA==" crossorigin=""/>
	<script src="https://unpkg.com/leaflet@1.4.0/dist/leaflet.js" integrity="sha512-QVftwZFqvtRNi0ZyCtsznlKSWOStnDORoefr1enyq5mVL4tmKB3S/EnC3rRJcxCPavG10IcrVGSmPh6Qw5lwrg==" crossorigin=""></script>
	<style>
		#map { 
			width: 100%; 
			height: 500px; 
		}
		.info { 
			padding: 6px 8px; 
			font: 14px/16px Arial, Helvetica, sans-serif; background: white; 
			background: rgba(255,255,255,0.8); 
			box-shadow: 0 0 15px rgba(0,0,0,0.2); 
			border-radius: 5px; 
		} 
		.info h4 { 
			margin: 0 0 5px; 
			color: #777; 
		}
		.legend { 
			text-align: left; 
			line-height: 18px; 
			color: #555; 
		} 
		.legend i { 
			width: 18px; 
			height: 18px; 
			float: left; 
			margin-right: 8px; 
			opacity: 0.7; 
		}
	</style>
</head>

<body class="app header-fixed sidebar-fixed aside-menu-fixed sidebar-lg-show">
