<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_fasilitas extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	//Do your magic here
		$this->load->model('jenis_fasilitas_model');
	}

	public function index()
	{
		$jenis = $this->jenis_fasilitas_model->listing();
		$data = array(	
			'title'		=> 'Jenis Fasilitas',
			'jenis'		=> $jenis,
			'isi'		=> 'admin/jenis_fasilitas/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function tambah()
	{
		$jenis = $this->jenis_fasilitas_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('jenis','Jenis Fasilitas','required|is_unique[jenis_fasilitas.jenis]',
			array(	'required'	=> 'Jenis Fasilitas harus diisi',
				'is_unique' => 'Nama Jenis Fasilitas sudah ada,buat nama jenis yang baru'));


		if($valid->run()) {
			$config['upload_path']   = './assets/upload/image/';
			$config['allowed_types'] = 'png';
      		$config['max_size']      = '12000'; // KB  
      		$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('icon')) {
		// End validasi

      			$data = array(	
      				'title'				=> 'Tambah Jenis Fasilitas',
      				'jenis'				=> $jenis,
      				'error'    			=> $this->upload->display_errors(),
      				'isi'				=> 'admin/jenis_fasilitas/tambah');
      			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
      		}else{
      			$upload_data        		= array('uploads' =>$this->upload->data());
	        // Image Editor
      			$config['image_library']  	= 'gd2';
      			$config['source_image']   	= './assets/upload/image/'.$upload_data['uploads']['file_name']; 
      			$config['new_image']     	= './assets/upload/image/thumbs/';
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

	        $data = array(	
	        	'jenis'		=> $i->post('jenis'),
	        	'icon'		=> $upload_data['uploads']['file_name']
	        );
	        $this->jenis_fasilitas_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/jenis_fasilitas'),'refresh');
	    }}
		// End masuk database
	    $data = array(	
	    	'title'		=> 'Tambah Jenis Fasilitas',
	    	'jenis'		=> $jenis,
	    	'isi'		=> 'admin/jenis_fasilitas/tambah');
	    $this->load->view('admin/layout/wrapper', $data, FALSE);
	}


	// Edit galeri
	public function edit($id_jenis_fasilitas)	{
		
		$jenis 	= $this->jenis_fasilitas_model->detail($id_jenis_fasilitas); 

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('jenis','Jenis Fasilitas','required',
			array(	'required'	=> 'Jenis Fasilitas diisi'));

		if($valid->run()) {

			if(!empty($_FILES['icon']['name'])) {

				$config['upload_path']   = './assets/upload/image/';
				$config['allowed_types'] = 'png';
      			$config['max_size']      = '12000'; // KB  
      			$this->load->library('upload', $config);
      			if(! $this->upload->do_upload('icon')) {
		// End validasi

      				$data = array(	'title'				=> 'Edit Jenis Fasilitas',
      					'jenis'	=> $jenis,
      					'error'    			=> $this->upload->display_errors(),
      					'isi'				=> 'admin/jenis_fasilitas/edit');
      				$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
      			}else{
      				$upload_data        		= array('uploads' =>$this->upload->data());
	        // Image Editor
      				$config['image_library']  	= 'gd2';
      				$config['source_image']   	= './assets/upload/image/'.$upload_data['uploads']['file_name']; 
      				$config['new_image']     	= './assets/upload/image/thumbs/';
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
	        if($jenis->icon != "") {
	        	unlink('./assets/upload/image/'.$jenis->icon);
	        	unlink('./assets/upload/image/thumbs/'.$jenis->icon);
	        }
			// End hapus gambar

	        $i 		= $this->input;

	        $data = array(	
	        	'id_jenis_fasilitas'=> $id_jenis_fasilitas,
	        	'jenis'				=> $i->post('jenis'),
	        	'icon'				=> $upload_data['uploads']['file_name']
	        );
	        $this->jenis_fasilitas_model->edit($data);
	        $this->session->set_flashdata('sukses', 'Data telah diedit');
	        redirect(base_url('admin/jenis_fasilitas'),'refresh');
	    }}else{
	    	$i 		= $this->input;

	    	$data = array(	
	    		'id_jenis_fasilitas'	=> $id_jenis_fasilitas,
	    		'jenis'					=> $i->post('jenis')
	    	);
	    	$this->jenis_fasilitas_model->edit($data);
	    	$this->session->set_flashdata('sukses', 'Data telah diedit');
	    	redirect(base_url('admin/jenis_fasilitas'),'refresh');
	    }}
		// End masuk database
	    $data = array(	'title'	=> 'Edit Galeri',
	    	'jenis'	=> $jenis,
	    	'isi'				=> 'admin/jenis_fasilitas/edit');
	    $this->load->view('admin/layout/wrapper', $data, FALSE);		
	}


	// Delete
	public function delete($id_jenis_fasilitas) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();
		$jenis = $this->jenis_fasilitas_model->detail($id_jenis_fasilitas);
		// Proses hapus gambar
		if($jenis->icon != "") {
			unlink('./assets/upload/image/'.$jenis->icon);
			unlink('./assets/upload/image/thumbs/'.$jenis->icon);
		}
		// End hapus gambar
		$data = array('id_jenis_fasilitas'	=> $id_jenis_fasilitas);
		$this->jenis_fasilitas_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/jenis_fasilitas'),'refresh');
	}

}

/* End of file Jenis_fasilitas.php */
/* Location: ./application/controllers/admin/Jenis_fasilitas.php */