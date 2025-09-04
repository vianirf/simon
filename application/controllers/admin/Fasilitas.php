<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
		$this->load->model('rw_model');
		$this->load->model('kelurahan_model');
		$this->load->model('fasilitas_model');
		$this->load->model('jenis_fasilitas_model');

	}

	public function index()
	{
		$fasilitas = $this->fasilitas_model->listing();
		$jenis 		= $this->jenis_fasilitas_model->listing();
		$rw 		= $this->rw_model->list_rw();
		$kelurahan 	= $this->kelurahan_model->listing();
		$kelurahan_dua 	= $this->kelurahan_model->listing();

		$data = array(
			'title' => 'Data Fasilitas',
			'fasilitas' => $fasilitas,
			'jenis' => $jenis,
			'rw' => $rw,
			'kelurahan' => $kelurahan,
			'kelurahan_dua' => $kelurahan_dua,
			'isi' => 'admin/fasilitas_rw/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function pencarian()
	{
		$id_kelurahan = $this->input->get('id_kelurahan');
		$id_rw = $this->input->get('id_rw');
		$id_jenis_fasilitas = $this->input->get('id_jenis_fasilitas');

		$jenis 		= $this->jenis_fasilitas_model->listing();
		$rw 		= $this->rw_model->list_rw();
		$kelurahan 	= $this->kelurahan_model->listing();
		$kelurahan_dua 	= $this->kelurahan_model->listing();
		$fasilitas 	= $this->fasilitas_model->pencarian($id_kelurahan,$id_rw,$id_jenis_fasilitas);

		

		$data = array(
			'title' 	=> 'Data Fasilitas',
			'fasilitas' => $fasilitas,
			'jenis' 	=> $jenis,
			'rw' 		=> $rw,
			'jenis' 	=> $jenis,
			'kelurahan' => $kelurahan,
			'kelurahan_dua' => $kelurahan_dua,
			'isi' 		=> 'admin/fasilitas_rw/pencarian');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function tambah()
	{
		$rw 		= $this->rw_model->list_rw();
		$kelurahan 	= $this->kelurahan_model->listing();
		$jenis 		= $this->jenis_fasilitas_model->listing();


		if (isset($_POST['submit'])) {
			$id_rw		 			= $this->input->post('id_rw');
			$id_kelurahan 			= $this->input->post('id_kelurahan');
			$id_jenis_fasilitas 	= $this->input->post('id_jenis_fasilitas');
			$longitude 				= $this->input->post('longitude');
			$latitude 				= $this->input->post('latitude');
			$nama_fasilitas 		= $this->input->post('nama_fasilitas');
			$check					= $this->fasilitas_model->check_data($id_kelurahan,$id_rw,$id_jenis_fasilitas,$longitude,$latitude,$nama_fasilitas);

			if ($check) {
				$this->session->set_flashdata('warning', 'Data sudah ada, harap masukkan data berbeda.');
				redirect(base_url('admin/fasilitas/tambah/'),'refresh');
			}

		}


		$valid = $this->form_validation;

		$valid->set_rules('id_jenis_fasilitas','jenis fasilitas','required',array('required'=>'harap pilih jenis fasilitas'));

		$valid->set_rules('nama_fasilitas','Nama Fasilitas','required',array('required'=>'Nama Fasilitas Harus diisi '));

		if ($valid->run()===FALSE) {
			
			$data = array(
				'title' 	=> 'tambah fasilitas',
				'rw' 		=> $rw,
				'jenis' 	=> $jenis,
				'kelurahan'	=> $kelurahan,
				'isi' 		=> 'admin/fasilitas_rw/tambah');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_kelurahan'			=> $i->post('id_kelurahan'),
				'id_rw'					=> $i->post('id_rw'),
				'id_jenis_fasilitas'	=> $i->post('id_jenis_fasilitas'),
				'nama_fasilitas'		=> $i->post('nama_fasilitas'),
				'latitude'				=> $i->post('latitude'),
				'longitude'				=> $i->post('longitude'),
				'alamat'				=> $i->post('alamat'),
				'id_user'				=> $this->session->userdata('id_user')
			);
			// print_r($data);
			$this->fasilitas_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/fasilitas'),'refresh');
		}
	}

	
		// Edit fasilitas
	public function edit($id_fasilitas)	{
		
		$fasilitas 	= $this->jenis_fasilitas_model->listing();
		$kelurahan 	= $this->kelurahan_model->listing();
		$rw 		= $this->rw_model->list_rw(); 
		$jenis 		= $this->fasilitas_model->detail($id_fasilitas); 

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_fasilitas','Nama Fasilitas','required',
			array(	'required'	=> 'Nama Fasilitas harus diisi'));

		if($valid->run()===FALSE) {

			$data = array(	
				'title'				=> 'Edit Fasilitas',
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
			$this->fasilitas_model->edit($data);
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
		$this->fasilitas_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/fasilitas'),'refresh');
	}

	



}

/* End of file Fasilitas.php */
/* Location: ./application/controllers/admin/Fasilitas.php */