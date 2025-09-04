<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_penyakit extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('rw_model');
		$this->load->model('kelurahan_model');
		$this->load->model('profilrw_model');
		$this->load->model('profil_sdm_model');
		$this->load->model('user_model');
		$this->load->model('provinsi_model');
		$this->load->model('kampus_model');
		$this->load->model('fasilitas_model');
		$this->load->model('jenis_sdm_rw_model');
		$this->load->model('data_penyakit_model');
		$this->load->model('penyakit_model');
		$this->load->model('petugas_model');
	}

	// Main page user
	public function index()	{
		$jenis 				= $this->penyakit_model->listing();
		$rw 				= $this->rw_model->list_rw();
		$kelurahan 			= $this->kelurahan_model->listing();
		$kelurahan_dua 		= $this->kelurahan_model->listing();

		$data = array(	'title'		=> 'Data Masalah Kesehatan',
			'penyakit'		=> $this->data_penyakit_model->listing(),
			'jenis'			=> $jenis,
			'kelurahan'		=> $kelurahan,
			'kelurahan_dua'	=> $kelurahan_dua,
			'rw'			=> $rw,
			'penyakit'		=> $this->data_penyakit_model->listing(),
			'isi'		=> 'admin/data_penyakit/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}


	public function pencarian()
	{
		$id_kelurahan 		= $this->input->get('id_kelurahan');
		$id_rw				= $this->input->get('id_rw');
		$id_penyakit 		= $this->input->get('id_penyakit');

		$jenis 				= $this->penyakit_model->listing();
		$rw 				= $this->rw_model->list_rw();
		$kelurahan 			= $this->kelurahan_model->listing();
		$kelurahan_dua 		= $this->kelurahan_model->listing();
		$penyakit 			= $this->data_penyakit_model->pencarian($id_kelurahan,$id_rw,$id_penyakit);


		$data = array(
			'title' 		=> 'Data Masalah kesehatan',
			'jenis' 		=> $jenis,
			'penyakit' 		=> $penyakit,
			'rw' 			=> $rw,
			'kelurahan' 	=> $kelurahan,
			'kelurahan_dua' => $kelurahan_dua,
			'isi' 			=> 'admin/data_penyakit/pencarian');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	

	public function tambah_penyakit()
	{
		$rw 		= $this->rw_model->list_rw();
		$kelurahan 	= $this->kelurahan_model->listing();
		$penyakit 	= $this->penyakit_model->listing();

		if (isset($_POST['submit'])) {
			$id_rw		 	= $this->input->post('id_rw');
			$id_kelurahan 	= $this->input->post('id_kelurahan');
			$id_penyakit 	= $this->input->post('id_penyakit');
			$longitude 		= $this->input->post('longitude');
			$latitude 		= $this->input->post('latitude');
			$tahun 			= $this->input->post('tahun');
			$check			= $this->data_penyakit_model->check_data($id_kelurahan,$id_rw,$id_penyakit,$tahun,$longitude,$latitude);

			if ($check) {
				$this->session->set_flashdata('warning', 'Data sudah ada, harap masukkan data berbeda.');
				redirect(base_url('admin/data_penyakit/tambah_penyakit/'),'refresh');
			}

		}

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('jumlah','Jumlah','required',
			array(	'required'		=> 'Jumlah harus diisi'));

		$valid->set_rules('tahun','Tahun','required',
			array(	'required'		=> 'Status harus diisi'));

		$valid->set_rules('id_penyakit','Jenis Penyakit','required',
			array(	'required'		=> 'Jenis Penyakit harus dipilih'));




		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	
				'title'		=> 'Tambah Data Masalah Kesehatan',
				'kelurahan'	=> $kelurahan,
				'rw'		=> $rw,
				'penyakit'	=> $penyakit,
				'isi'		=> 'admin/data_penyakit/tambah');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_kelurahan'		=> $i->post('id_kelurahan'),
				'id_rw'				=> $i->post('id_rw'),
				'id_penyakit'		=> $i->post('id_penyakit'),
				'jumlah'			=> $i->post('jumlah'),
				'tahun'				=> $i->post('tahun'),
				'longitude'			=> $i->post('longitude'),
				'latitude'			=> $i->post('latitude')
			);
			// print_r($data);die();
			$this->data_penyakit_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data berhasil ditambah');
			redirect(base_url('admin/data_penyakit/'),'refresh');
		}
	}


	


	public function edit_penyakit($id_data_penyakit)
	{
		$penyakit 			= $this->data_penyakit_model->detail($id_data_penyakit);
		$id_rw 				= $penyakit->id_rw;
		$id_kelurahan 		= $penyakit->id_kelurahan;
		$jenis_penyakit 	= $this->penyakit_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('id_penyakit','Jenis Penyakit','required',
			array(	'required'		=> 'Jenis Penyakit harus diisi'));

		$valid->set_rules('jumlah','Jumlah Kasus','required',
			array(	'required'		=> 'Jumlah Kasus harus dipilih'));

		$valid->set_rules('tahun','Tahun','required',
			array('required' => 'Tahun harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	
				'title'				=> 'Ubah Data Kasus',
				'penyakit'			=> $penyakit,
				'jenis_penyakit'	=> $jenis_penyakit,
				'isi'				=> 'admin/data_penyakit/edit');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_data_penyakit'	=> $id_data_penyakit,
				'id_kelurahan'		=> $id_kelurahan,
				'id_rw'				=> $id_rw,
				'id_penyakit'		=> $i->post('id_penyakit'),
				'tahun'				=> $i->post('tahun'),
				'jumlah'			=> $i->post('jumlah'),
				'longitude'			=> $i->post('longitude'),
				'latitude'			=> $i->post('latitude')
			);
			// print_r($data);die();
			$this->data_penyakit_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data berhasil diubah');
			redirect(base_url('admin/data_penyakit/'),'refresh');
		}
	}



	public function delete($id_data_penyakit)
	{
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_data_penyakit'	=> $id_data_penyakit);
		$this->data_penyakit_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/data_penyakit'),'refresh');
	}
}

/* End of file User.php */
/* Location: ./application/controllers/admin/User.php */