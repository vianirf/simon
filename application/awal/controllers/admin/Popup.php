<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Popup extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('galeri_model');
		$this->load->model('kategori_galeri_model');
	}

	// Halaman galeri
	public function index()	{
		$galeri = $this->galeri_model->popup();
		$data = array(	'title'			=> 'Pop Up',
						'galeri'		=> $galeri,
						'isi'			=> 'admin/galeri/list_popup');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Tambah galeri
	public function tambah()	{
		$kategori_galeri = $this->kategori_galeri_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('judul_galeri','Judul','required',
			array(	'required'	=> 'Judul harus diisi'));

		$valid->set_rules('isi','Isi','required',
			array(	'required'	=> 'Isi galeri harus diisi'));

		if($valid->run()) {
			$config['upload_path']   = './assets/filemanager/userfiles/image/';
      		$config['allowed_types'] = 'gif|jpg|png|svg|jpeg';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('gambar')) {
		// End validasi

		$data = array(	'title'				=> 'Tambah Pop Up',
						'kategori_galeri'	=> $kategori_galeri,
						'error'    			=> $this->upload->display_errors(),
						'isi'				=> 'admin/galeri/tambah_popup');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$upload_data        		= array('uploads' =>$this->upload->data());
	        // Image Editor
	        $config['image_library']  	= 'gd2';
	        $config['source_image']   	= './assets/filemanager/userfiles/image/'.$upload_data['uploads']['file_name']; 
	        $config['new_image']     	= './assets/filemanager/userfiles/image/thumbs/';
	        $config['create_thumb']   	= TRUE;
	        $config['quality']       	= "100%";
	        $config['maintain_ratio']   = TRUE;
	        $config['width']       		= 360; // Pixel
	        $config['height']       	= 360; // Pixel
	        $config['x_axis']       	= 0;
	        $config['y_axis']       	= 0;
	        $config['thumb_marker']   	= '';
	        $this->load->library('image_lib', $config);
	        $this->image_lib->resize();

	        $i 		= $this->input;

	        if($i->post('popup_status') == 'Publish') {
	        	$data2 = array('popup_status'	=> 'Draft');
	        	$this->galeri_model->edit2($data2);
	        }

	        $data = array(	'id_user'			=> $this->session->userdata('user_id'),
	        				'judul_galeri'		=> $i->post('judul_galeri'),
	        				'jenis_galeri'		=> 'Pop up',
	        				'isi'				=> $i->post('isi'),
	        				'gambar'			=> $upload_data['uploads']['file_name'],
	        				'website'			=> $i->post('website'),
	        				'popup_status'		=> $i->post('popup_status')
	        				);
	        $this->galeri_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/popup'),'refresh');
		}}
		// End masuk database
		$data = array(	'title'				=> 'Tambah Pop Up',
						'kategori_galeri'	=> $kategori_galeri,
						'isi'				=> 'admin/galeri/tambah_popup');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}


	// Halaman galeri
	public function edit($id_galeri)	{
		
		$galeri 	= $this->galeri_model->detail($id_galeri); 

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('judul_galeri','Judul','required',
			array(	'required'	=> 'Judul harus diisi'));

		$valid->set_rules('isi','Isi','required',
			array(	'required'	=> 'Isi galeri harus diisi'));

		if($valid->run()) {

			if(!empty($_FILES['gambar']['name'])) {

			$config['upload_path']   = './assets/filemanager/userfiles/image/';
      		$config['allowed_types'] = 'gif|jpg|png|svg|jpeg';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('gambar')) {
		// End validasi

		$data = array(	'title'				=> 'Pop up setting',
						'galeri'			=> $galeri,
						'error'    			=> $this->upload->display_errors(),
						'isi'				=> 'admin/galeri/popup');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$upload_data        		= array('uploads' =>$this->upload->data());
	        // Image Editor
	        $config['image_library']  	= 'gd2';
	        $config['source_image']   	= './assets/filemanager/userfiles/image/'.$upload_data['uploads']['file_name']; 
	        $config['new_image']     	= './assets/filemanager/userfiles/image/thumbs/';
	        $config['create_thumb']   	= TRUE;
	        $config['quality']       	= "100%";
	        $config['maintain_ratio']   = TRUE;
	        $config['width']       		= 360; // Pixel
	        $config['height']       	= 360; // Pixel
	        $config['x_axis']       	= 0;
	        $config['y_axis']       	= 0;
	        $config['thumb_marker']   	= '';
	        $this->load->library('image_lib', $config);
	        $this->image_lib->resize();

	        // Proses hapus gambar
			if($galeri->gambar != "") {
				unlink('./assets/filemanager/userfiles/image/'.$galeri->gambar);
				unlink('./assets/filemanager/userfiles/image/thumbs/'.$galeri->gambar);
			}
			// End hapus gambar

	        $i 		= $this->input;

	        if($i->post('popup_status') == 'Publish') {
	        	$data2 = array('popup_status'	=> 'Draft');
	        	$this->galeri_model->edit2($data2);
	        }

	        $data = array(	'id_galeri'			=> $id_galeri,
	        				'id_user'			=> $this->session->userdata('user_id'),
	        				'judul_galeri'		=> $i->post('judul_galeri'),
	        				'isi'				=> $i->post('isi'),
	        				'gambar'			=> $upload_data['uploads']['file_name'],
	        				'website'			=> $i->post('website'),
	        				'popup_status'		=> $i->post('popup_status')
	        				);
	        $this->galeri_model->edit($data);
	        $this->session->set_flashdata('sukses', 'Data telah diedit');
	        redirect(base_url('admin/popup'),'refresh');
		}}else{
			$i 		= $this->input;

			if($i->post('popup_status') == 'Publish') {
	        	$data2 = array('popup_status'	=> 'Draft');
	        	$this->galeri_model->edit2($data2);
	        }

	        $data = array(	'id_galeri'			=> $id_galeri,
	        				'id_user'			=> $this->session->userdata('user_id'),
	        				'judul_galeri'		=> $i->post('judul_galeri'),
	        				'isi'				=> $i->post('isi'),
	        				'website'			=> $i->post('website'),
	        				'popup_status'		=> $i->post('popup_status')
	        				);
	        $this->galeri_model->edit($data);
	        $this->session->set_flashdata('sukses', 'Data telah diedit');
	        redirect(base_url('admin/popup'),'refresh');
		}}
		// End masuk database
		$data = array(	'title'				=> 'Pop up setting',
						'galeri'			=> $galeri,
						'isi'				=> 'admin/galeri/popup');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Aktifkan
	public function aktifkan($id_galeri)
	{
		$data2 = array('popup_status'	=> 'Draft');
	    $this->galeri_model->edit2($data2);
	    $data = array(	'id_galeri'		=> $id_galeri,
						'popup_status'	=> 'Publish');
	    $this->galeri_model->edit($data);
        $this->session->set_flashdata('sukses', 'Data telah diedit');
        redirect(base_url('admin/popup'),'refresh');
	}

	// Aktifkan
	public function non_aktifkan($id_galeri)
	{
	    $data = array(	'id_galeri'		=> $id_galeri,
						'popup_status'	=> 'Draft');
	    $this->galeri_model->edit($data);
        $this->session->set_flashdata('sukses', 'Data telah diedit');
        redirect(base_url('admin/popup'),'refresh');
	}

	// Delete
	public function delete_popup($id_galeri) {
		$this->simple_login->cek_login();
		$galeri = $this->galeri_model->detail($id_galeri);
		// Proses hapus gambar
		if($galeri->gambar != "") {
			unlink('./assets/filemanager/userfiles/image/'.$galeri->gambar);
			unlink('./assets/filemanager/userfiles/image/thumbs/'.$galeri->gambar);
		}
		// End hapus gambar
		$data = array('id_galeri'	=> $id_galeri);
		$this->galeri_model->delete($data);
	    $this->session->set_flashdata('sukses', 'Data telah dihapus');
	    redirect(base_url('admin/popup'),'refresh');
	}
}

/* End of file Galeri.php */
/* Location: ./application/controllers/admin/Galeri.php */