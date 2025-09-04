

<?php 
$this->load->view('home/form_cari');
?>
<span id="grafik"></span>
<?php
// map

if($kode_highmap) {
	include('detail_map_provinsi.php');
	include('detail_grafik_provinsi.php');
}else{
	include('detail_map.php');
	include('detail_grafik.php');
}
?>