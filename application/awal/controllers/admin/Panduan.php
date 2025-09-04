<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panduan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('download_model');
	}

	// Main page
	public function index() {
		$site 			= $this->konfigurasi_model->listing();
		$download 		= $this->download_model->panduan();

		$data = array(	'title'		=> 'Buku Panduan Penggunaan Sistem',
						'download'	=> $download,
						'isi'		=> 'admin/panduan/list');
		$this->load->view('admin/layout/wrapper',$data);
	}

}

/* End of file Panduan.php */
/* Location: ./application/controllers/admin/Panduan.php */