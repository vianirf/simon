<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayanan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('pelayanan_model');
		
	}

	// Halaman utama
	public function index()
	{
		
		$pelayanan = $this->pelayanan_model->listing();

		$data = array(	'title'	=> 'pelayanan warga',	
			'pelayanan' => $pelayanan,		
			'isi'		=> 'pelayanan/list'
		);
		$this->load->view('layout/wrapper', $data);
	}

	public function read($id_pelayanan)
	{
		$brosur = $this->jenis_pelayanan_model->pelayanan($id_pelayanan);

		$data = array('title' => 'Brosur ',
			'brosur'	=> $brosur,
			'isi'		=> 'pelayanan/list_brosurku');
		$this->load->view('layout/wrapper', $data);
	}

}

/* End of file pelayanan.php */
/* Location: ./application/controllers/pelayanan.php */