<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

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

	// Main page
	public function index()
	{
		$site 				= $this->konfigurasi_model->home();
		$statistik          = $this->statistik_model->home();
		$id_statistik       = $statistik->id_statistik;
		$kategori_statistik = $this->kategori_statistik_model->statistik_home($id_statistik);
		$provinsi 			= $this->provinsi_model->listing();
		$data_terakhir 		= $this->lihat_model->data_terakhir($id_statistik);

		// Redirect
		if(isset($_POST['submit'])) {
			$id_parameter_statistik 	= $this->input->post('id_parameter_statistik');
			$kabupaten 					= $this->input->post('kabupaten');
			$slug_statistik 			= $this->input->post('slug_statistik');
			$kecamatan					= $this->input->post('kecamatan');
			redirect(base_url('lihat/detail/'.$slug_statistik.'/'.$id_parameter_statistik.'/'.$kabupaten.'/'.$kecamatan),'refresh');
		}
		// End Redirect

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'statistik'				=> $statistik,
						'provinsi'				=> $provinsi,
						'id_statistik'			=> $id_statistik,
						'id_parameter_statistik'=> $data_terakhir->id_parameter_statistik,
						'id_kategori_statistik'	=> $kategori_statistik->id_kategori_statistik,
						'data_terakhir'			=> $data_terakhir,
						'isi'					=> 'home/list'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Main page
	public function dua()
	{
		$site 				= $this->konfigurasi_model->home();
		$kategori_statistik = $this->kategori_statistik_model->listing();

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'isi'					=> 'home/dua'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Main page
	public function tiga()
	{
		$site 				= $this->konfigurasi_model->home();
		$kategori_statistik = $this->kategori_statistik_model->listing();

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'				=> $site->tentang,
						'keywords'				=> $site->keywords,
						'site'					=> $site,
						'kategori_statistik'	=> $kategori_statistik,
						'isi'					=> 'home/tiga'
			);
		$this->load->view('layout/wrapper', $data);
	}

	// Oops
	public function oops()
	{
		$site 			= $this->konfigurasi_model->home();

		$data = array(	'title'				=> $site->namaweb.' - '.$site->tagline,
						'deskripsi'			=> $site->deskripsi,
						'keywords'			=> $site->keywords,
						'site'				=> $site,
						'isi'				=> 'home/oops'
			);
		$this->load->view('layout/wrapper', $data);
	}
}

/* End of file Home.php */
/* Location: ./application/controllers/Home.php */