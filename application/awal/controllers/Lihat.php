<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lihat extends CI_Controller {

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
	}

	// Main Page
	public function index()
	{
		redirect(base_url(),'refresh');
	}

	// Detail
	public function detail($slug_statistik,$id_parameter_statistik,$kabupatenku,$kecamatanku)
	{
		$site 				= $this->konfigurasi_model->home();
		$statistik          = $this->statistik_model->read($slug_statistik);
		$id_statistik       = $statistik->id_statistik;
		$kategori_statistik = $this->kategori_statistik_model->statistik_home($id_statistik);
		$provinsi 			= $this->provinsi_model->listing();
		if($kabupatenku !="") {
			$data_terakhir 		= $this->lihat_model->data_terakhir_lihat($id_statistik,$id_parameter_statistik,$kabupatenku,$kecamatanku);
		}else{
			$data_terakhir 		= $this->lihat_model->data_terakhir($id_statistik);
		}
		// print_r($data_terakhir);

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'statistik'				=> $statistik,
						'provinsi'				=> $provinsi,
						'id_statistik'			=> $id_statistik,
						'id_parameter_statistik'	=> $id_parameter_statistik,
						'kabupatenku'				=> $kabupatenku,
						'kecamatanku'				=> $kecamatanku,
						'id_kategori_statistik'	=> $kategori_statistik->id_kategori_statistik,
						'data_terakhir'			=> $data_terakhir,
						'isi'					=> 'home/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Detail
	public function read($slug_statistik,$id_parameter_statistik)
	{
		$site 				= $this->konfigurasi_model->home();
		$statistik          = $this->statistik_model->read($slug_statistik);
		$id_statistik       = $statistik->id_statistik;
		$kategori_statistik = $this->kategori_statistik_model->statistik_home($id_statistik);
		$provinsi 			= $this->provinsi_model->listing();
		$data_terakhir 		= $this->lihat_model->data_terakhir_read($id_statistik,$id_parameter_statistik);
		$kabupatenku 		= str_replace(' ', '-', $data_terakhir->kabupaten);
		$kecamatanku 		= str_replace(' ', '-', $data_terakhir->kecamatan);
		
		// print_r($data_terakhir);

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'statistik'				=> $statistik,
						'provinsi'				=> $provinsi,
						'id_statistik'			=> $id_statistik,
						'id_parameter_statistik'	=> $id_parameter_statistik,
						'kabupatenku'				=> $kabupatenku,
						'kecamatanku'				=> $kecamatanku,
						'id_kategori_statistik'	=> $kategori_statistik->id_kategori_statistik,
						'data_terakhir'			=> $data_terakhir,
						'isi'					=> 'home/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Koordinat
	public function koordinat($slug_statistik,$id_parameter_statistik,$kabupatenku,$kecamatanku)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 					= $this->konfigurasi_model->home();
		$statistik          	= $this->statistik_model->read($slug_statistik);
		$id_statistik       	= $statistik->id_statistik;
		$kategori_statistik 	= $this->kategori_statistik_model->statistik_home($id_statistik);
		$provinsi 				= $this->provinsi_model->listing();
		$nama_kecamatan 		= str_replace('-',' ',$kecamatanku);
		$kecamatan 				= $this->kecamatan_model->nama_kecamatan($nama_kecamatan);
		$id_kecamatan 			= $kecamatan->id_kecamatan;
		$kelurahanku			= $this->kelurahan_model->kecamatan($id_kecamatan);

		if($kabupatenku !="") {
			$data_terakhir 		= $this->lihat_model->data_terakhir_lihat($id_statistik,$id_parameter_statistik,$kabupatenku,$kecamatanku);
		}else{
			$data_terakhir 		= $this->lihat_model->data_terakhir($id_statistik);
		}
		$id_kategori_statistik 	= $data_terakhir->id_kategori_statistik;
		$tahun 					= $data_terakhir->tahun;
		$sumber_data 			= $data_terakhir->sumber_data;

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";
		$i=1;
		foreach($kelurahanku as $kelurahanku) {
			$kelurahan 	= $kelurahanku->nama_kelurahan;
			$data 		= $kelurahanku->json_data;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 

			$nilai      = $this->grafik_model->nilai_parameter($id_statistik,$id_kategori_statistik,$sumber_data,$kelurahan,$tahun,$id_parameter_statistik);
			if($kelurahan == $nama_kecamatan) {
				// if($nilai) {
				// 	echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","density":'.$nilai->nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
				// 	echo "\r\n";
				// }else{

				// }
			}else{
				if($nilai) {
					echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","density":'.$nilai->nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
					echo "\r\n";
				}else{

				}
			}
			
			$i++;
		}
		echo ']};';
	}

	// Json
	public function jsonku()
	{
		header("Content-Type: application/json; charset=UTF-8");

		$context = stream_context_create(
		    array(
		        "http" => array(
		            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
		        )
		    )
		);

		$datanya = file_get_contents("https://nominatim.openstreetmap.org/search.php?q=JAKARTA+UTARA&polygon_geojson=1&format=json", false, $context);
		// $hasil = json_decode($datanya);
		echo $datanya;
	}

	// Get value
	public function nilai()
	{
		header("Content-Type: application/json; charset=UTF-8");
		$id_provinsi 	= 31;
		$provinsi 		= $this->provinsi_model->detail($id_provinsi);
		$data 			= $provinsi->json_data;
		$hasil 			= strstr($data, '[[[');
		$akhir 			= strstr($hasil, ']]]', true); 
		echo $akhir.']]]';
	}

	// Get value
	public function hasil()
	{
		$url 		= base_url('lihat/nilai'); // path to your JSON file
		$data 		= file_get_contents($url); // put the contents of the file into a variable
		$berita 	= json_decode($data); // decode the JSON feed
		echo $data->place_id;
	}

	
}

/* End of file Lihat.php */
/* Location: ./application/controllers/Lihat.php */