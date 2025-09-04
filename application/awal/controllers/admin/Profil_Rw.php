<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_Rw extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
		$this->load->model('rw_model');
		$this->load->model('kelurahan_model');
		$this->load->model('profil_model');
	}

	public function index()
	{
		$profil = $this->profil_model->listing();

		$data = array('title' => 'Data Profil RW',
			'profil' => $profil,
			'isi' => 'admin/profil_rw/list');
		$this->load->view('admin/layout/wrapper', $data);
	}

}

/* End of file Profil_Rw.php */
/* Location: ./application/controllers/admin/Profil_Rw.php */