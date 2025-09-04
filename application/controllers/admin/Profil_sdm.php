<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_sdm extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
		$this->load->model('jenis_sdm_rw_model');
		$this->load->model('profil_sdm_model');

	}

	public function index()
	{
		$profil = $this->profil_sdm_model->listing();

		$data = array(
			'title' 	=> 'Data Profil_sdm',
			'profil' 	=> $profil,
			'isi' 		=> 'admin/profil_sdm/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function tambah()
	{
		$rw 		= $this->rw_model->list_rw();
		$kelurahan 	= $this->kelurahan_model->listing();
		$jenis 		= $this->jenis_profil_sdm_model->listing();
		$fasilitas 	= $this->fasilitas_model->listing();

		$valid = $this->form_validation;

		$valid->set_rules('nama','Nama','required',array('required'=>'harap pilih Nama'));

		$valid->set_rules('id_fasilitas','Nama Fasilitas','required',array('required'=>'Nama Fasilitas Harus diisi '));

		if ($valid->run()===FALSE) {
			
			$data = array(
				'title' 	=> 'tambah profil sdm',
				'rw' 		=> $rw,
				'jenis' 	=> $jenis,
				'kelurahan'	=> $kelurahan,
				'fasilitas'	=> $fasilitas,
				'isi' 		=> 'admin/profil_sdm/tambah');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_kelurahan'			=> $i->post('id_kelurahan'),
				'id_rw'					=> $i->post('id_rw'),
				'id_fasilitas'			=> $i->post('id_fasilitas'),
				'nama'					=> $i->post('nama'),
				'kontak'				=> $i->post('kontak'),
				'keterangan'			=> $i->post('keterangan')
			);
			// print_r($data);
			$this->profil_sdm_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/profil_sdm'),'refresh');
		}
	}

	
		// Edit fasilitas
	public function edit($id_fasilitas)	{
		
		$fasilitas 	= $this->jenis_profil_sdm_model->listing();
		$kelurahan 	= $this->kelurahan_model->listing();
		$rw 		= $this->rw_model->list_rw(); 
		$jenis 		= $this->profil_sdm_model->detail($id_fasilitas); 

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_fasilitas','Nama Profil_sdm','required',
			array(	'required'	=> 'Nama Profil_sdm harus diisi'));

		if($valid->run()===FALSE) {

			$data = array(	
				'title'				=> 'Edit Profil_sdm',
				'jenis'				=> $jenis,
				'kelurahan'			=> $kelurahan,
				'rw'				=> $rw,
				'fasilitas'			=> $fasilitas,
				'isi'				=> 'admin/fasilitas_rw/edit');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$i 		= $this->input;

			$data = array(	
				'id_fasilitas'			=> $id_fasilitas,
				'id_jenis_fasilitas'	=> $i->post('id_jenis_fasilitas'),
				'id_rw'					=> $i->post('id_rw'),
				'id_kelurahan'			=> $i->post('id_kelurahan'),
				'nama_fasilitas'		=> $i->post('nama_fasilitas'),
				'latitude'				=> $i->post('latitude'),
				'longitude'				=> $i->post('longitude'),
				'alamat'				=> $i->post('alamat')
			);
			$this->profil_sdm_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/fasilitas'),'refresh');
		}
		// End masuk database
		$data = array(	'title'	=> 'Edit fasilitas',
			'jenis'				=> $jenis,
			'isi'				=> 'admin/fasilitas_rw/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}


	public function hapus($id_fasilitas)
	{
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_fasilitas'	=> $id_fasilitas);
		$this->profil_sdm_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/fasilitas'),'refresh');
	}



}

/* End of file Profil_sdm.php */
/* Location: ./application/controllers/admin/Profil_sdm.php */