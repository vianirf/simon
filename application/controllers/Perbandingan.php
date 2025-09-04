<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perbandingan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('blok_data_model');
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

	// All
	public function index()
	{
		$site 				= $this->konfigurasi_model->home();
		$id_provinsi 		= 31;
		$statistik          = $this->statistik_model->home();
		$id_statistik       = $statistik->id_statistik;
		$kategori_statistik = $this->kategori_statistik_model->statistik_home($id_statistik);
		$provinsi 			= $this->provinsi_model->listing();
		$prov_detail 		= $this->provinsi_model->detail($id_provinsi);
		$data_terakhir 		= $this->lihat_model->data_terakhir($id_statistik);

		$data = array(	'title'					=> 'Perbandingan Data',
						'deskripsi'				=> 'Buat Perbandingan Data',
						'keywords'				=> 'Buat Perbandingan Data',
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'statistik'				=> $statistik,
						'provinsi'				=> $provinsi,
						'id_statistik'			=> $id_statistik,
						'prov_detail'			=> $prov_detail,
						'id_parameter_statistik'=> $data_terakhir->id_parameter_statistik,
						'id_kategori_statistik'	=> $kategori_statistik->id_kategori_statistik,
						'data_terakhir'			=> $data_terakhir,
						'isi'					=> 'perbandingan/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Add
	public function add()
	{
		$site 				= $this->konfigurasi_model->home();
		$statistik          = $this->statistik_model->home();
		$id_statistik       = $statistik->id_statistik;
		$kategori_statistik = $this->kategori_statistik_model->statistik_home($id_statistik);
		$id_parameter_statistik	= $this->input->post('id_parameter_statistik');
		$parameter_statistik 	= $this->parameter_statistik_model->detail($id_parameter_statistik);
		// Create permanen session
		$data_session = array(
			'id_parameter_statistik'	=> $this->input->post('id_parameter_statistik'),
			'id_provinsi'				=> 31,
			'id_statistik'				=> $id_statistik,
			'id_kategori_statistik'		=> $parameter_statistik->id_kategori_statistik
		);
		
		$this->session->set_userdata($data_session);
		// End permanen session

		$data = array(
			        'id'      		=> rand(1,1000),
			        'qty'     		=> 1,
			        'price'			=> 1,
			        'kabupaten'   	=> $this->input->post('kabupaten'),
			        'name'   		=> $this->input->post('kecamatan')
				);
		$this->cart->insert($data);
		// print_r($data);
		$this->session->set_flashdata('sukses', 'Data perbandingan telah ditambahkan');
		redirect(base_url('perbandingan#hasil'),'refresh');
	}

	// Hasil
	public function hasil()
	{
		$site 				= $this->konfigurasi_model->home();
		$id_statistik       = $this->session->userdata('id_statistik');
		$statistik 			= $this->statistik_model->detail($id_statistik);
		$kategori_statistik = $this->kategori_statistik_model->statistik_home($id_statistik);
		$provinsi 			= $this->provinsi_model->listing();
		$data_terakhir 		= $this->lihat_model->data_terakhir($id_statistik);

		$data = array(	'title'					=> 'Perbandingan Data',
						'deskripsi'				=> 'Buat Perbandingan Data',
						'keywords'				=> 'Buat Perbandingan Data',
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'statistik'				=> $statistik,
						'provinsi'				=> $provinsi,
						'id_statistik'			=> $id_statistik,
						'id_parameter_statistik'=> $data_terakhir->id_parameter_statistik,
						'id_kategori_statistik'	=> $kategori_statistik->id_kategori_statistik,
						'data_terakhir'			=> $data_terakhir,
						'isi'					=> 'perbandingan/hasil'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Koordinat
	public function koordinat()
	{
		// DATA
		$id_statistik 			= $this->session->userdata('id_statistik');
		$id_kategori_statistik 	= $this->session->userdata('id_kategori_statistik');
		$id_parameter_statistik = $this->session->userdata('id_parameter_statistik');
		// end data
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 					= $this->konfigurasi_model->home();
		$statistik          	= $this->statistik_model->detail($id_statistik);
		$id_statistik       	= $statistik->id_statistik;
		$kategori_statistik 	= $this->kategori_statistik_model->statistik_home($id_statistik);
		$parameter_statistik 	= $this->parameter_statistik_model->detail($id_parameter_statistik);


		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";
		// DATA
		foreach ($this->cart->contents() as $kecamatan) {
			$kabupatenku 			= $kecamatan['kabupaten'];
	    	$kecamatanku 			= $kecamatan['name']; 
	    	$id_statistik2			= $this->session->userdata('id_statistik');
	    	$id_kategori_statistik 	= $this->session->userdata('id_kategori_statistik');
	    	$id_parameter_statistik = $this->session->userdata('id_parameter_statistik');
	    	$all_camat 				= $this->lihat_model->data_terakhir_kecamatan($id_statistik2,$id_parameter_statistik,$kabupatenku,$kecamatanku);
	    	$kecamatannya 			= $all_camat->kecamatan;
	    	$kabupatennya 			= $all_camat->kabupaten;

	    	$id_statistik2			= $this->session->userdata('id_statistik');
	    	$id_kategori_statistik 	= $this->session->userdata('id_kategori_statistik');
	    	$id_parameter_statistik = $this->session->userdata('id_parameter_statistik');
	    	$kelurahanku 			= $this->lihat_model->data_terakhir_kelurahan_koordinat($id_statistik2,$id_parameter_statistik,$kabupatennya,$kecamatannya);
			// END DATA
			
			$i=1;
			foreach($kelurahanku as $kelurahanku) {
				$kelurahan 	= $kelurahanku->nama_kelurahan;
				$data 		= $kelurahanku->json_data;
				$hasil 		= strstr($data, '[[[');
				$akhir 		= strstr($hasil, ']]]', true); 
						echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","density":'.$kelurahanku->nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
						echo "\r\n";
				
				$i++;
			}
			// End kelurahanku
		}
		// End session content
		echo ']};';
	}

	// Hapus
	public function hapus()
	{
		$this->session->unset_userdata('id_statistik');
		$this->session->unset_userdata('id_provinsi');
		$this->session->unset_userdata('id_kategori_statistik');
		$this->session->unset_userdata('id_parameter_statistik');
		$this->cart->destroy();
		$this->session->set_flashdata('sukses', 'Data Perbandingan telah dibersihkan');
		redirect(base_url('perbandingan'),'refresh');
	}
}

/* End of file Perbandingan.php */
/* Location: ./application/controllers/Perbandingan.php */