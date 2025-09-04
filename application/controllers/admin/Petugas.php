<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('jabatan_model');
		$this->load->model('petugas_model');
	
	}

	// Main page user
	public function index()	{
		$data = array(	
			'title'		=> 'Data Petugas Pajero',
			'petugas'	=> $this->petugas_model->listing(),
			'isi'		=> 'admin/petugas/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}


	// Tambah user/admin
	public function tambah()	
	{

		$jabatan 	= $this->jabatan_model->listing();
	
		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama','Nama','required',
			array(	'required'		=> 'Nama harus diisi'));

		$valid->set_rules('nip','NIP','required',
			array(	'required'		=> 'NIP harus diisi'));


		if($valid->run()) {
			if(!empty($_FILES['foto']['name'])) {
				$config['upload_path']   = './assets/upload/image/';
				$config['allowed_types'] = 'png|jpg|jpeg';
      		$config['max_size']      = '12000'; // KB  
      		$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('foto')) {
		// End validasi

      			$data = array(	'title'		=> 'Tambah Petugas Pajero',
      				'jabatan'	=> $jabatan,
      				'error'    	=> $this->upload->display_errors(),
      				'isi'		=> 'admin/petugas/tambah');
      			$this->load->view('admin/layout/wrapper', $data);
		// Proses masuk ke database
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
	        	$config['thumb_marker']   		= '';
	        	$this->load->library('image_lib', $config);
	        	$this->image_lib->resize();

	        	$i 	= $this->input;
	        	$data = array(	
	        		'id_jabatan'	=> $i->post('id_jabatan'),
	        		'nip'			=> $i->post('nip'),
	        		'nama'			=> $i->post('nama'),
	        		'kontak'		=> $i->post('kontak'),
	        		'foto'			=> $upload_data['uploads']['file_name'],
	        		'id_user'		=> $this->session->userdata('id_user')
	        	);
			// print_r($data);die();
	        	$this->petugas_model->tambah($data);
	        	$this->session->set_flashdata('sukses', 'Data telah ditambah');
	        	redirect(base_url('admin/petugas'),'refresh');
	        }}
	        else{

	        	$i 	= $this->input;
	        	$data = array(	
	        		'id_jabatan'	=> $i->post('id_jabatan'),
	        		'nip'			=> $i->post('nip'),
	        		'nama'			=> $i->post('nama'),
	        		'kontak'		=> $i->post('kontak'),
	        		'id_user'		=> $this->session->userdata('id_user')
	        	);

	        	$this->petugas_model->tambah($data);
	        	$this->session->set_flashdata('sukses', 'Data telah ditambah');
	        	redirect(base_url('admin/petugas'),'refresh');
	        }}
			// End proses masuk database
	        $data = array(	
	        	'title'		=> 'Tambah Petugas',
	        	'jabatan'	=> $jabatan,
	        	'isi'		=> 'admin/petugas/tambah');
	        $this->load->view('admin/layout/wrapper',$data);
	    }



	// Edit data
	    public function edit($id_petugas) {

	    	$petugas 		= $this->petugas_model->detail($id_petugas);
	    	$jabatan 		= $this->jabatan_model->listing();

		// Validasi
	    	$valid = $this->form_validation;

	    	$valid->set_rules('nama','Nama','required',
	    		array(	'required'		=> 'Nama harus diisi'));

	    	$valid->set_rules('kontak','Kontak','required',
	    		array(	'required'		=> 'Password harus diisi'));

	    	if($valid->run()) {
	    		if(!empty($_FILES['foto']['name'])) {

	    			$config['upload_path'] 		= './assets/upload/image/';
	    			$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
					$config['max_size']			= '2000'; // KB	 atau 2MB		
					$this->load->library('upload', $config);
					if(! $this->upload->do_upload('foto'))  {
		// End validasi

						$data = array(	
							'title'		=> 'Edit petugas '.$petugas->nama,
							'petugas'	=> $petugas,
							'jabatan'	=> $jabatan,
							'error'		=> $this->upload->display_errors(),
							'isi'		=> 'admin/petugas/edit');
						$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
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
	        			if($petugas->foto != "") {
	        				unlink('./assets/upload/image/'.$petugas->foto);
	        				unlink('./assets/upload/image/thumbs/'.$petugas->foto);
	        			}

	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_petugas'			=> $id_petugas,
	        				'nama'					=> $i->post('nama'),
	        				'kontak'				=> $i->post('kontak'),
	        				'nip'					=> $i->post('nip'),
	        				'id_jabatan'			=> $i->post('id_jabatan'),
	        				'foto'					=> $upload_data['uploads']['file_name'],
	        				'id_user'				=> $this->session->userdata('id_user')
	        			);
	        			$this->petugas_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data telah diedit');
	        			redirect(base_url('admin/profil_rw'),'refresh');
	        		}}else{

	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_petugas'			=> $id_petugas,
	        				'nama'					=> $i->post('nama'),
	        				'kontak'				=> $i->post('kontak'),
	        				'nip'					=> $i->post('nip'),
	        				'id_jabatan'			=> $i->post('id_jabatan'),
	        				'id_user'				=> $this->session->userdata('id_user')
	        			);
	        			$this->petugas_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data telah diedit');
	        			redirect(base_url('admin/petugas'),'refresh');
	        		}}
	        		$data = array(	'title'		=> 'Edit Petugas '.$petugas->nama,
	        			'petugas'	=> $petugas,
	        			'jabatan'	=> $jabatan,
	        			'isi'		=> 'admin/petugas/edit');
	        		$this->load->view('admin/layout/wrapper', $data, FALSE);
					// End proses masuk database
	        	}

				// Delete user
	        	public function delete($id_petugas) {
				// Proteksi proses delete harus login
	        		$this->simple_login->cek_login();

	        		$data = array('id_petugas'	=> $id_petugas);
	        		$this->petugas_model->delete($data);
	        		$this->session->set_flashdata('sukses', 'Data telah dihapus');
	        		redirect(base_url('admin/petugas'),'refresh');
	        	}


	        
	        }

	        /* End of file User.php */
/* Location: ./application/controllers/admin/User.php */