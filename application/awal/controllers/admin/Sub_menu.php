<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sub_menu extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('sub_menu_model');
		$this->load->model('menu_model');
		$this->log_user->add_log();
		// Proteksi hanya bisa diakses oleh Admin
		$this->simple_login->cek_login();
	}

	// Halaman utama
	public function index()	{
		$menu = $this->menu_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_sub_menu','Nama sub_menu','required|is_unique[sub_menu.nama_sub_menu]',
			array(	'required'		=> 'Nama sub_menu harus diisi',
					'is_unique'		=> 'Nama sub_menu sudah ada. Buat Nama sub_menu baru!'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Sub menu',
						'sub_menu'	=> $this->sub_menu_model->listing(),
						'menu'		=> $menu,
						'isi'		=> 'admin/sub_menu/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	'id_menu'		=> $i->post('id_menu'),
							'nama_sub_menu'	=> $i->post('nama_sub_menu'),
							'link'			=> $i->post('link'),
							'urutan'		=> $i->post('urutan'),
							'target'		=> $i->post('target')
						);
			$this->sub_menu_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/sub_menu'),'refresh');
		}
		// End proses masuk database
	}

	// Edit sub_menu
	public function edit($id_sub_menu)	{
		$menu = $this->menu_model->listing();
		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_sub_menu','Nama sub_menu','required',
			array(	'required'		=> 'Nama sub_menu harus diisi'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Sub_menu ',
						'sub_menu'	=> $this->sub_menu_model->detail($id_sub_menu),
						'menu'		=> $menu,
						'isi'		=> 'admin/sub_menu/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_sub_menu'),'dash',TRUE);

			$data = array(	'id_sub_menu'	=> $id_sub_menu,
							'id_menu'		=> $i->post('id_menu'),
							'nama_sub_menu'	=> $i->post('nama_sub_menu'),
							'link'			=> $i->post('link'),
							'urutan'		=> $i->post('urutan'),
							'target'		=> $i->post('target')
						);
			$this->sub_menu_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/sub_menu'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_sub_menu) {
		// Proteksi hanya bisa diakses oleh Admin
		$this->simple_login->cek_login();

		$data = array('id_sub_menu'	=> $id_sub_menu);
		$this->sub_menu_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/sub_menu'),'refresh');
	}
}

/* End of file Sub_menu.php */
/* Location: ./application/controllers/admin/Sub_menu.php */