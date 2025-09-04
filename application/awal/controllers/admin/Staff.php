<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends CI_Controller {
	
	// Load database
	public function __construct(){
		parent::__construct();
		$this->load->model('staff_model');
		$this->load->model('kategori_staff_model');
		$this->log_user->add_log();
	}

	// Index
	public function index() {
		$staff	= $this->staff_model->listing();
		
		$data = array(	'title'	=> 'Pegawai dan Staff',
						'staff'	=> $staff,
						'isi'	=> 'admin/staff/list');
		$this->load->view('admin/layout/wrapper',$data);
	}
		
	// Tambah
	public function tambah() {
		$kategori = $this->kategori_staff_model->listing();

		// Validasi
		$v = $this->form_validation;
		$v->set_rules('nama','Staff name','required');
		
		if($v->run()) {
			
			$config['upload_path'] 		= './assets/filemanager/userfiles/image/';
			$config['allowed_types'] 	= 'gif|jpg|png|svg';
			$config['max_size']			= '12000'; // KB	
			$this->load->library('upload', $config);
			if(! $this->upload->do_upload('gambar')) {
		
		$data = array(	'title'		=> 'Tambah Pegawai dan Staff',
						'kategori'	=> $kategori,
						'error'		=> $this->upload->display_errors(),
						'isi'		=> 'admin/staff/tambah');
		$this->load->view('admin/layout/wrapper', $data);
		// Masuk database
		}else{
				$upload_data				= array('uploads' =>$this->upload->data());
				// Image Editor
				$config['image_library']	= 'gd2';
				$config['source_image'] 	= './assets/filemanager/userfiles/image/'.$upload_data['uploads']['file_name']; 
				$config['new_image'] 		= './assets/filemanager/userfiles/image/thumbs/';
				$config['create_thumb'] 	= TRUE;
				$config['maintain_ratio'] 	= FALSE;
				 $config['quality']       	= "100%";
				$config['width'] 			= 300; // Pixel
				$config['height'] 			= 300; // Pixel
				$config['x_axis'] 			= 0;
				$config['y_axis'] 			= 0;
				$config['thumb_marker'] 	= '';
				$this->load->library('image_lib', $config);
				$this->image_lib->resize();
				
			$i = $this->input;
			$data = array(	'id_kategori_staff'	=> $i->post('id_kategori_staff'),
							'ukuran'		=> $i->post('ukuran'),
							'status_tutor'	=> $i->post('status_tutor'),
							'nama'			=> $i->post('nama'),
							'jabatan'		=> $i->post('jabatan'),
							'education'		=> $i->post('education'),
							'expertise'		=> $i->post('expertise'),
							'email'			=> $i->post('email'),
							'isi'			=> $i->post('isi'),
							'gambar'		=> $upload_data['uploads']['file_name'],
							'id_user'		=> $this->session->userdata('user_id'),
							'status_staff'	=> $i->post('status_staff'),
							'keywords'		=> $i->post('keywords'),
							'urutan'		=> $i->post('urutan')
							);
			$this->staff_model->tambah($data);
			$this->session->set_flashdata('sukses','Staff added successfully');
			redirect(base_url('admin/staff'));
		}}
		// End masuk database
		$data = array(	'title'		=> 'Tambah Pegawai dan Staff',
						'kategori'	=> $kategori,
						'isi'		=> 'admin/staff/tambah');
		$this->load->view('admin/layout/wrapper', $data);
	}
	
	// Edit
	public function edit($id_staff) {
		$kategori = $this->kategori_staff_model->listing();
		// Dari database
		$staff		= $this->staff_model->detail($id_staff);
		// Validasi
		$v = $this->form_validation;
		$v->set_rules('nama','Staff name','required');
		
		if($v->run()) {
			if(!empty($_FILES['gambar']['name'])) {
			$config['upload_path'] 		= './assets/filemanager/userfiles/image/';
			$config['allowed_types'] 	= 'gif|jpg|png|svg';
			$config['max_size']			= '12000'; // KB	
			$this->load->library('upload', $config);
			if(! $this->upload->do_upload('gambar')) {
		
		$data = array(	'title'		=> 'Edit Pegawai dan Staff',
						'staff'		=> $staff,
						'kategori'	=> $kategori,
						'error'		=> $this->upload->display_errors(),
						'isi'		=> 'admin/staff/edit');
		$this->load->view('admin/layout/wrapper', $data);
		// Masuk database
		}else{
				$upload_data				= array('uploads' =>$this->upload->data());
				// Image Editor
				$config['image_library']	= 'gd2';
				$config['source_image'] 	= './assets/filemanager/userfiles/image/'.$upload_data['uploads']['file_name']; 
				$config['new_image'] 		= './assets/filemanager/userfiles/image/thumbs/';
				$config['create_thumb'] 	= TRUE;
				$config['maintain_ratio'] 	= FALSE;
				 $config['quality']       	= "100%";
				$config['width'] 			= 300; // Pixel
				$config['height'] 			= 300; // Pixel
				$config['x_axis'] 			= 0;
				$config['y_axis'] 			= 0;
				$config['thumb_marker'] 	= '';
				$this->load->library('image_lib', $config);
				$this->image_lib->resize();
				
			$i = $this->input;
			// Hapus gambar lama
			unlink('./assets/filemanager/userfiles/image/'.$staff->gambar);
			unlink('./assets/filemanager/userfiles/image/thumbs/'.$staff->gambar);
			// End hapus gambar lama
			$data = array(	'id_staff'			=> $staff->id_staff,
							'id_kategori_staff'	=> $i->post('id_kategori_staff'),
							'status_tutor'		=> $i->post('status_tutor'),
							'ukuran'			=> $i->post('ukuran'),
							'nama'				=> $i->post('nama'),
							'jabatan'			=> $i->post('jabatan'),
							'education'			=> $i->post('education'),
							'expertise'			=> $i->post('expertise'),
							'email'				=> $i->post('email'),
							'isi'				=> $i->post('isi'),
							'gambar'			=> $upload_data['uploads']['file_name'],
							'id_user'			=> $this->session->userdata('user_id'),
							'status_staff'		=> $i->post('status_staff'),
							'keywords'			=> $i->post('keywords'),
							'urutan'			=> $i->post('urutan')
							);
			$this->staff_model->edit($data);
			$this->session->set_flashdata('sukses','Staff data updated and photo replaced');
			redirect(base_url('admin/staff'));
		}}else{
			$i = $this->input;
			$data = array(	'id_staff'			=> $staff->id_staff,
							'id_kategori_staff'	=> $i->post('id_kategori_staff'),
							'status_tutor'		=> $i->post('status_tutor'),
							'ukuran'			=> $i->post('ukuran'),
							'nama'				=> $i->post('nama'),
							'jabatan'			=> $i->post('jabatan'),
							'education'			=> $i->post('education'),
							'expertise'			=> $i->post('expertise'),
							'email'				=> $i->post('email'),
							'isi'				=> $i->post('isi'),
							'id_user'			=> $this->session->userdata('user_id'),
							'status_staff'		=> $i->post('status_staff'),
							'keywords'			=> $i->post('keywords'),
							'urutan'			=> $i->post('urutan')
							);
			$this->staff_model->edit($data);
			$this->session->set_flashdata('sukses','Staff data updated successfully');
			redirect(base_url('admin/staff'));			
		}}
		// End masuk database
		$data = array(	'title'		=> 'Edit Pegawai dan Staff',
						'staff'		=> $staff,
						'kategori'	=> $kategori,
						'isi'		=> 'admin/staff/edit');
		$this->load->view('admin/layout/wrapper', $data);
	}
	
	// Delete
	public function delete($id_staff) {
		$this->simple_login->cek_login();
		$staff		= $this->staff_model->detail($id_staff);
		// Hapus gambar lama
		unlink('./assets/filemanager/userfiles/image/'.$staff->gambar);
		unlink('./assets/filemanager/userfiles/image/thumbs/'.$staff->gambar);
		// End hapus gambar lama
		$data = array('id_staff'	=> $id_staff);
		$this->staff_model->delete($data);		
		$this->session->set_flashdata('sukses','Staff deleted successfully');
		redirect(base_url('admin/staff'));

	}
}