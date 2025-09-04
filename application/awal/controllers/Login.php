<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	// model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('berita_model');
		$this->load->model('download_model');
		
	}

	// Halaman login
	public function index()	{

		$berita 	= $this->berita_model->home();
		$download 	= $this->download_model->home();

		// Validasi
		$username	= $this->input->post('username');
		$password 	= $this->input->post('password');

		$valid 		= $this->form_validation;
		
		$valid->set_rules('username','Username','required',
			array('required'	=> 'Username harus diisi'));

		$valid->set_rules('password','Password','required',
			array('required'	=> 'Password harus diisi'));

		if ($valid->run()) {
			$this->simple_login->login($username, $password,
			base_url('admin/dasbor'), base_url('login'));
		}
		// End validasi
		$site = $this->konfigurasi_model->listing();

		$data = array(	'title'		=> 'Login Administrator',
						'site'		=> $site,
						'berita'	=> $berita,
						'download'	=> $download
						);
		$this->load->view('admin/login/login_view', $data, FALSE);
	}

	// Read
	public function read($slug_berita) {
		$berita = $this->berita_model->read($slug_berita);
		$site 	= $this->konfigurasi_model->listing();
		$data = array(	'title'		=> $berita->judul_berita,
						'site'		=> $site,
						'berita'	=> $berita,
						);
		$this->load->view('admin/login/read', $data, FALSE);
	}

	// Berita
	public function berita() {

		$site 		= $this->konfigurasi_model->listing();
		$berita 	= $this->berita_model->all();

		$data = array(	'title'		=> 'Semua Berita',
						'berita'	=> $berita,
						'site'		=> $site,
						);
		$this->load->view('admin/login/berita', $data, FALSE);
	}

	// Unduhan
	public function unduhan() {

		$site 		= $this->konfigurasi_model->listing();
		$download 	= $this->download_model->all();

		$data = array(	'title'		=> 'Semua Unduhan',
						'download'	=> $download,
						'site'		=> $site,
						);
		$this->load->view('admin/login/download', $data, FALSE);
	}

	// Unduh
	public function unduh($id_download)
	{
		$download = $this->download_model->detail($id_download);
		// Contents of photo.jpg will be automatically read
		$data = './assets/upload/file/'.$download->gambar;
		force_download($data, NULL);
	}

	// Lupa password
	public function lupa() {
		$data = array(	'title'	=> 'Lupa password');
		$this->load->view('admin/login/lupa', $data, FALSE);
	}

	// Ganti password
	public function ganti($kode_rahasia) {
		$data = array(	'title'	=> 'Ganti password');
		$this->load->view('admin/login/reset', $data, FALSE);
	}

	// Logout
	public function logout() {
		// Fungsi logout jalan di sini
		$this->simple_login->logout();
	}

}

/* End of file Login.php */
/* Location: ./application/controllers/Login.php */