<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grafik extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('konfigurasi_model');
		$this->load->model('berita_model');
		$this->load->model('galeri_model');
		$this->load->model('statistik_model');
		$this->load->model('kategori_statistik_model');
		$this->load->model('data_statistik_model');
		$this->load->model('parameter_statistik_model');
		$this->load->model('provinsi_model');
		$this->load->model('grafik_model');
	}

	// All
	public function index()
	{
		$site 				= $this->konfigurasi_model->home();
		$kategori_statistik = $this->kategori_statistik_model->listing();

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'isi'					=> 'grafik/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Detail
	// All
	public function detail($slug_statistik,$slug_kategori_statistik,$id_parameter_statistik,$tahun,$sumber_data,$kode_highmap='')
	{
		// Data dasar
		$site 						= $this->konfigurasi_model->home();
		$kategori_statistik 		= $this->kategori_statistik_model->read($slug_kategori_statistik);
		$statistik 					= $this->statistik_model->read($slug_statistik);
		$parameter_statistik_detail = $this->parameter_statistik_model->detail($id_parameter_statistik);
		$provinsi 					= $this->provinsi_model->listing();
		// End data dasar

		// DATA DASAR
		$id_kategori_statistik 		= $kategori_statistik->id_kategori_statistik;
		$id_statistik 				= $statistik->id_statistik;
		// END DATA DASAR
		if($kode_highmap) {
			$provinsi_detail		= $this->provinsi_model->read($kode_highmap);
			$area_title				= ' DI '.$provinsi_detail->nama_provinsi.' ';
			$title 					= $kategori_statistik->nama_kategori_statistik.' PADA TAHUN '.$tahun.' SUMBER DATA '.$sumber_data;
		}else{
			$provinsi_detail		= '';
			$area_title				= '';
			$title 					= $kategori_statistik->nama_kategori_statistik.' - '.$parameter_statistik_detail->nama_parameter_statistik.' PADA TAHUN '.$tahun.' SUMBER DATA '.$sumber_data;
		}

		$data = array(	'title'					=> strtoupper($title.$area_title),
						'deskripsi'				=> strtoupper($kategori_statistik->nama_kategori_statistik.' - '.$parameter_statistik_detail->nama_parameter_statistik.$area_title),
						'keywords'				=> strtoupper($kategori_statistik->nama_kategori_statistik.' - '.$parameter_statistik_detail->nama_parameter_statistik.$area_title),
						'site'					=> $site,
						'provinsi'				=> $provinsi,
						'provinsi_detail'		=> $provinsi_detail,
						'statistik'				=> $statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'sumber_data'			=> $sumber_data,
						'id_statistik'			=> $id_statistik,
						'id_kategori_statistik'	=> $id_kategori_statistik,
						'id_parameter_statistik'=> $id_parameter_statistik,
						'sumber_data'			=> $sumber_data,
						'tahun'					=> $tahun,
						'area_title'			=> $area_title,
						'kode_highmap'			=> $kode_highmap,
						'isi'					=> 'grafik/detail_view'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Read all
	public function read($slug_statistik,$slug_kategori_statistik,$kode_highmap)
	{
		// Data dasar
		$site 					= $this->konfigurasi_model->home();
		$kategori_statistik 	= $this->kategori_statistik_model->read($slug_kategori_statistik);
		$statistik 				= $this->statistik_model->read($slug_statistik);
		$provinsi_detail		= $this->provinsi_model->read($kode_highmap);
		$provinsi 				= $this->provinsi_model->listing();
		// End data dasar

		// DATA DASAR
		$id_kategori_statistik 	= $kategori_statistik->id_kategori_statistik;
		$id_statistik 			= $statistik->id_statistik;
		// END DATA DASAR
		
		// Kelompok/grouping
		$sumber_data 			= $this->grafik_model->sumber($id_statistik,$id_kategori_statistik,$kode_highmap);
		// End Kelompok/grouping

		$data = array(	'title'					=> strtoupper($kategori_statistik->nama_kategori_statistik.' DI '.$provinsi_detail->nama_provinsi),
						'deskripsi'				=> strtoupper($kategori_statistik->nama_kategori_statistik.' DI '.$provinsi_detail->nama_provinsi),
						'keywords'				=> strtoupper($kategori_statistik->nama_kategori_statistik.' DI '.$provinsi_detail->nama_provinsi),
						'site'					=> $site,
						'provinsi'				=> $provinsi,
						'provinsi_detail'		=> $provinsi_detail,
						'statistik'				=> $statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'sumber_data'			=> $sumber_data,
						'id_statistik'			=> $id_statistik,
						'id_kategori_statistik'	=> $id_kategori_statistik,
						'kode_highmap'			=> $kode_highmap,
						'isi'					=> 'grafik/read'
			);
		$this->load->view('layout/wrapper', $data);
	}


	// All
	public function kategori($slug_statistik,$slug_kategori_statistik,$tahun='',$id_parameter_statistik='',$kode_provinsi='')
	{
		// Data dasar
		$site 					= $this->konfigurasi_model->home();
		$kategori_statistik 	= $this->kategori_statistik_model->read($slug_kategori_statistik);
		$statistik 				= $this->statistik_model->read($slug_statistik);
		$provinsi 				= $this->provinsi_model->listing();
		// End data dasar
		// DATA DASAR
		$id_kategori_statistik 	= $kategori_statistik->id_kategori_statistik;
		$id_statistik 			= $statistik->id_statistik;
		// END DATA DASAR

		$data = array(	'title'					=> strtoupper($kategori_statistik->nama_kategori_statistik),
						'deskripsi'				=> strtoupper($kategori_statistik->nama_kategori_statistik),
						'keywords'				=> strtoupper($kategori_statistik->nama_kategori_statistik),
						'site'					=> $site,
						'provinsi'				=> $provinsi,
						'statistik'				=> $statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'id_statistik'			=> $id_statistik,
						'id_kategori_statistik'	=> $id_kategori_statistik,
						'isi'					=> 'home/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Tes json
	public function jsonku()
	{
		header("Content-type: application/json; charset=utf-8");
		$provinsi = $this->provinsi_model->listing();
		// echo json_encode($provinsi);
		echo '[';
		foreach($provinsi as $provinsi) {
			echo '{';
			echo '"hc-key": "'.$provinsi->kode_highmap.'",';
			echo '"name": "'.$provinsi->name_highmap.'",';
			echo '"value": '.$provinsi->nomor_highmap.',';
			echo '"code": "'.$provinsi->name_highmap.'"';
			echo '},';
		}
		echo ']';
	}

}

/* End of file Grafik.php */
/* Location: ./application/controllers/Grafik.php */