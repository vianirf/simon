<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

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
		$this->load->model('lihat_model');
		$this->load->model('kabupaten_model');
		$this->load->model('kecamatan_model');
		$this->load->model('kelurahan_model');
		$this->load->model('rw_model');
	}

	// Halaman utama
	public function index()
	{
		$site 			= $this->konfigurasi_model->home();
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kecamatan'				=> $kecamatan,
						'isi'					=> 'beranda/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Koordinat
	public function koordinat($id_kecamatan)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 					= $this->konfigurasi_model->home();
		$kecamatan 				= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahanku			= $this->kelurahan_model->kecamatan($id_kecamatan);

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";
		$i=1;
		foreach($kelurahanku as $kelurahanku) {
			$kelurahan 	= $kelurahanku->nama_kelurahan;
			$data 		= $kelurahanku->json_data;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 

			$nilai      = $i*10;
			
					echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","density":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
					echo "\r\n";
			
			$i++;
		}
		echo ']};';
	}

	// Koordinat
	public function koordinat_kelurahan($id_kelurahan)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 					= $this->konfigurasi_model->home();
		$kelurahan 				= $this->kelurahan_model->detail($id_kelurahan);
		$rwku			= $this->rw_model->bykelurahan($id_kelurahan);

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";
		$i=1;
		foreach($rwku as $rwku) {
			$kelurahan 	= $rwku->rw;
			$data 		= $rwku->koordinat;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 

			$nilai      = $i*10;
			
					echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","density":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
					echo "\r\n";
			
			$i++;
		}
		echo ']};';
	}


	//kelurahan
	public function kelurahan($id_kelurahan)
	{
		$kelurahan = $this->kelurahan_model->detail($id_kelurahan);
		$site = $this->konfigurasi_model->home();

		$data = array(	'title'					=> 'Kelurahan'.$kelurahan->nama_kelurahan,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kelurahan'				=> $kelurahan,
						'isi'					=> 'beranda/kelurahan'
			);
		$this->load->view('layout/wrapper', $data);

	}

}

/* End of file Beranda.php */
/* Location: ./application/controllers/Beranda.php */