<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_esensial extends CI_Controller {


    // Load model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_esensial_model');
	}

	public function index()
	{
		$esensial = $this->m_esensial_model->listing();

		$valid = $this->form_validation;

		$valid->set_rules('nama_esensial','Nama esensial','required',
			array('required'=>'Nama esensial harus diisi'));

		if ($valid->run()===FALSE) {

			$data = array(
				'title'        => 'Jenis Program Esensial',
				'esensial'     => $esensial,
				'isi'          =>'admin/m_esensial/list');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		}else{
			$i  = $this->input;

			$data = array(  
				'nama_esensial' => $i->post('nama_esensial')
			);
			$this->m_esensial_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/m_esensial'),'refresh');
		}
	}

	public function edit($id_esensial)
	{

        // Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_esensial','nama kegiatan','required',
			array(  'required'      => 'nama esensial harus diisi'));


		if($valid->run()===FALSE) {
        // End validasi

			$data = array(  
				'title'     => 'Edit Master Esensial',
				'esensial'   => $this->m_esensial_model->detail($id_esensial),
				'isi'       => 'admin/m_esensial/edit');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
        // Proses masuk ke database
		}else{
			$i  = $this->input;

			$data = array(  'id_esensial'   => $id_esensial,
				'nama_esensial' => $i->post('nama_esensial')
			);
			$this->m_esensial_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/m_esensial'),'refresh');
		}
        // End proses masuk database
	}


	// Delete
	public function delete($id_esensial) {
        // Proteksi proses delete harus login
		$this->simple_login->cek_login();
		$esensial = $this->m_esensial_model->detail($id_esensial);

        // End hapus gambar
		$data = array('id_esensial'  => $id_esensial);
		$this->m_esensial_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/m_esensial'),'refresh');
	}

}