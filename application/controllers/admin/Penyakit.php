<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penyakit extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	//Do your magic here
		$this->load->model('penyakit_model');
	}

	public function index()
	{
		$penyakit = $this->penyakit_model->listing();
		
		$data = array(	
			'title'		=> 'Jenis Penyakit',
			'penyakit'	=> $penyakit,
			'isi'		=> 'admin/penyakit/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function tambah()
	{
		$penyakit = $this->penyakit_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_penyakit','Nama Penyakit','required|is_unique[penyakit.nama_penyakit]',
			array(	'required'	=> 'Nama Penyakit harus diisi',
				'is_unique' => 'Nama Penyakit sudah ada,buat nama penyakit yang baru'));


		if($valid->run()) {
			$config['upload_path']   = './assets/upload/image/';
			$config['allowed_types'] = 'png';
      		$config['max_size']      = '12000'; // KB  
      		$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('icon')) {
		// End validasi

      			$data = array(	
      				'title'				=> 'Tambah Penyakit',
      				'penyakit'			=> $penyakit,
      				'error'    			=> $this->upload->display_errors(),
      				'isi'				=> 'admin/penyakit/tambah');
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
	        $config['width']       			= 360; // Pixel
	        $config['height']       		= 360; // Pixel
	        $config['x_axis']       		= 0;
	        $config['y_axis']       		= 0;
	        $config['thumb_marker']   		= '';
	        $this->load->library('image_lib', $config);
	        $this->image_lib->resize();

	        $i 		= $this->input;

	        $data = array(	
	        	'nama_penyakit'	=> $i->post('nama_penyakit'),
	        	'icon'			=> $upload_data['uploads']['file_name']
	        );
	        $this->penyakit_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/penyakit'),'refresh');
	    }}
		// End masuk database
	    $data = array(	
	    	'title'		=> 'Tambah Penyakit',
	    	'penyakit'	=> $penyakit,
	    	'isi'		=> 'admin/penyakit/tambah');
	    $this->load->view('admin/layout/wrapper', $data, FALSE);
	}


	// Edit galeri
	public function edit($id_penyakit)	{
		
		$penyakit 	= $this->penyakit_model->detail($id_penyakit); 

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_penyakit','Nama Penyakit','required',
			array(	'required'	=> 'Nama Penyakit diisi'));

		if($valid->run()) {

			if(!empty($_FILES['icon']['name'])) {

				$config['upload_path']   = './assets/upload/image/';
				$config['allowed_types'] = 'png';
      			$config['max_size']      = '12000'; // KB  
      			$this->load->library('upload', $config);
      			if(! $this->upload->do_upload('icon')) {
		// End validasi

      				$data = array(	
      					'title'		=> 'Edit Penyakit',
      					'penyakit'	=> $penyakit,
      					'error' 	=> $this->upload->display_errors(),
      					'isi'		=> 'admin/penyakit/edit');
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
	        	'id_penyakit'		=> $id_penyakit,
	        	'nama_penyakit'		=> $i->post('nama_penyakit'),
	        	'icon'				=> $upload_data['uploads']['file_name']
	        );
	        $this->penyakit_model->edit($data);
	        $this->session->set_flashdata('sukses', 'Data telah diedit');
	        redirect(base_url('admin/penyakit'),'refresh');
	    }}else{
	    	$i 		= $this->input;

	    	$data = array(	
	    		'id_penyakit'	=> $id_penyakit,
	    		'nama_penyakit'	=> $i->post('nama_penyakit')
	    	);
	    	$this->penyakit_model->edit($data);
	    	$this->session->set_flashdata('sukses', 'Data telah diedit');
	    	redirect(base_url('admin/penyakit'),'refresh');
	    }}
		// End masuk database
	    $data = array(	'title'	=> 'Edit Penyakit',
	    	'penyakit'	=> $penyakit,
	    	'isi'				=> 'admin/penyakit/edit');
	    $this->load->view('admin/layout/wrapper', $data, FALSE);		
	}


	// Delete
	public function delete($id_penyakit) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();
		$penyakit = $this->penyakit_model->detail($id_penyakit);
		// Proses hapus gambar
		if($penyakit->icon != "") {
			unlink('./assets/upload/image/'.$penyakit->icon);
			unlink('./assets/upload/image/thumbs/'.$penyakit->icon);
		}
		// End hapus gambar
		$data = array('id_penyakit'	=> $id_penyakit);
		$this->penyakit_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/penyakit'),'refresh');
	}

}

/* End of file Jenis_fasilitas.php */
/* Location: ./application/controllers/admin/Jenis_fasilitas.php */