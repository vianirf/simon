<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blok_data extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('blok_data_model');
	}

	// Halaman utama
	public function index()	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_blok_data','Nama blok_data','required|is_unique[blok_data.nama_blok_data]',
			array(	'required'		=> 'Nama blok_data harus diisi',
					'is_unique'		=> 'Nama blok_data sudah ada. Buat Nama blok_data baru!'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Blok Data',
						'blok_data'	=> $this->blok_data_model->listing(),
						'isi'		=> 'admin/blok_data/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_blok_data'),'dash',TRUE);

			$data = array(	'nama_blok_data'	=> $i->post('nama_blok_data'),
							'slug_blok_data'	=> $slug,
							'urutan'		=> $i->post('urutan'),
						);
			$this->blok_data_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/blok_data'),'refresh');
		}
		// End proses masuk database
	}

	// Edit blok_data
	public function edit($id_blok_data)	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_blok_data','Nama blok_data','required',
			array(	'required'		=> 'Nama blok_data harus diisi'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Blok Data',
						'blok_data'	=> $this->blok_data_model->detail($id_blok_data),
						'isi'		=> 'admin/blok_data/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_blok_data'),'dash',TRUE);

			$data = array(	'id_blok_data'	=> $id_blok_data,
							'nama_blok_data'	=> $i->post('nama_blok_data'),
							'slug_blok_data'	=> $slug,
							'urutan'		=> $i->post('urutan'),
						);
			$this->blok_data_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/blok_data'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_blok_data) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_blok_data'	=> $id_blok_data);
		$this->blok_data_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/blok_data'),'refresh');
	}
}

/* End of file Blok_data.php */
/* Location: ./application/controllers/admin/Blok_data.php */