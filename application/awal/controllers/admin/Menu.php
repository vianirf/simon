<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('menu_model');
		$this->load->model('sub_menu_model');
		$this->log_user->add_log();
		// Proteksi hanya bisa diakses oleh Admin
		$this->simple_login->cek_login();
	}

	// Halaman utama
	public function index()	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_menu','Nama menu','required|is_unique[menu.nama_menu]',
			array(	'required'		=> 'Nama menu harus diisi',
					'is_unique'		=> 'Nama menu sudah ada. Buat Nama menu baru!'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Menu ',
						'menu'	=> $this->menu_model->listing(),
						'isi'		=> 'admin/menu/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	'nama_menu'	=> $i->post('nama_menu'),
							'link'		=> $i->post('link'),
							'urutan'	=> $i->post('urutan'),
							'target'	=> $i->post('target')
						);
			$this->menu_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/menu'),'refresh');
		}
		// End proses masuk database
	}

	// Halaman utama
	public function detail($id_menu)	{
		$menu = $this->menu_model->detail($id_menu);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_sub_menu','Nama sub_menu','required|is_unique[sub_menu.nama_sub_menu]',
			array(	'required'		=> 'Nama sub_menu harus diisi',
					'is_unique'		=> 'Nama sub_menu sudah ada. Buat Nama sub_menu baru!'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Sub menu: '.$menu->nama_menu,
						'sub_menu'	=> $this->sub_menu_model->menu($id_menu),
						'menu'		=> $menu,
						'isi'		=> 'admin/menu/list_sub_menu');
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
			redirect(base_url('admin/menu/detail/'.$id_menu),'refresh');
		}
		// End proses masuk database
	}

	// Edit menu
	public function edit($id_menu)	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_menu','Nama menu','required',
			array(	'required'		=> 'Nama menu harus diisi'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Menu ',
						'menu'	=> $this->menu_model->detail($id_menu),
						'isi'		=> 'admin/menu/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_menu'),'dash',TRUE);

			$data = array(	'id_menu'	=> $id_menu,
							'nama_menu'	=> $i->post('nama_menu'),
							'link'		=> $i->post('link'),
							'urutan'	=> $i->post('urutan'),
							'target'	=> $i->post('target')
						);
			$this->menu_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/menu'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_menu) {
		// Proteksi hanya bisa diakses oleh Admin
		$this->simple_login->cek_login();

		$data = array('id_menu'	=> $id_menu);
		$this->menu_model->delete($data);
		$this->sub_menu_model->delete_menu($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/menu'),'refresh');
	}
}

/* End of file Menu.php */
/* Location: ./application/controllers/admin/Menu.php */