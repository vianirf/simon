<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kontak_model');
		$this->log_user->add_log();
	}

	// Halaman utama
	public function index()	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kontak','Nama kontak','required|is_unique[kontak.nama_kontak]',
			array(	'required'		=> 'Nama kontak harus diisi',
					'is_unique'		=> 'Nama kontak sudah ada. Buat Nama kontak baru!'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Kontak',
						'kontak'	=> $this->kontak_model->listing(),
						'isi'		=> 'admin/kontak/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kontak'),'dash',TRUE);

			$data = array(	'id_user'		=> $this->session->userdata('user_id'),
							'slug_kontak'	=> $slug,
							'nama_kontak'	=> $i->post('nama_kontak'),
							'telepon'		=> $i->post('telepon'),
							'email'			=> $i->post('email'),
							'alamat'		=> $i->post('alamat'),
							'google_map'	=> $i->post('google_map'),
							'keterangan'	=> $i->post('keterangan'),
							'urutan'		=> $i->post('urutan')
						);
			$this->kontak_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/kontak'),'refresh');
		}
		// End proses masuk database
	}

	// Edit kontak
	public function edit($id_kontak)	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kontak','Nama kontak','required',
			array(	'required'		=> 'Nama kontak harus diisi'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Kontak',
						'kontak'	=> $this->kontak_model->detail($id_kontak),
						'isi'		=> 'admin/kontak/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kontak'),'dash',TRUE);

			$data = array(	'id_kontak'		=> $id_kontak,
							'id_user'		=> $this->session->userdata('user_id'),
							'slug_kontak'	=> $slug,
							'nama_kontak'	=> $i->post('nama_kontak'),
							'telepon'		=> $i->post('telepon'),
							'email'			=> $i->post('email'),
							'alamat'		=> $i->post('alamat'),
							'google_map'	=> $i->post('google_map'),
							'keterangan'	=> $i->post('keterangan'),
							'urutan'		=> $i->post('urutan')
						);
			$this->kontak_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/kontak'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_kontak) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_kontak'	=> $id_kontak);
		$this->kontak_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kontak'),'refresh');
	}
}

/* End of file Kontak.php */
/* Location: ./application/controllers/admin/Kontak.php */