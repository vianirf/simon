<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Oops extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('konfigurasi_model');
	}

	public function index()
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
/* Location: ./application/controllers/Oops.php */