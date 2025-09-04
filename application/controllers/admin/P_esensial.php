<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class P_esensial extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('rw_model');
		$this->load->model('kelurahan_model');
		$this->load->model('m_esensial_model');
		$this->load->model('p_esensial_model');
	}


	// Main page user
	public function index()	{
		$data = array(	
			'title'		=> 'Data Program Esensial',
			'p_esensial'	=> $this->p_esensial_model->listing(),
			'isi'		=> 'admin/p_esensial/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function tambah()	
	{

		$kelurahan 	= $this->kelurahan_model->listing();
		$rw 		= $this->rw_model->list_rw();
		$m_esensial = $this->m_esensial_model->listing();


		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('informasi','Informasi','required',
			array(	'required'		=> 'Informasi harus diisi'));

		$valid->set_rules('id_esensial','Kegiatan esensial','required',
			array(	'required'		=> 'Kegiatan esensial harus diisi'));

		if($valid->run()) {
			if(!empty($_FILES['foto']['name'])) {
				$config['upload_path']   = './assets/upload/image/';
				$config['allowed_types'] = 'png|jpg|jpeg';
      		$config['max_size']      = '12000'; // KB  
      		$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('foto')) {
		// End validasi

      			$data = array(	'title'		=> 'Tambah Petugas Pajero',
      				'kelurahan'	=> $kelurahan,
      				'rw'		=> $rw,
      				'm_esensial'=> $m_esensial,
      				'error'    	=> $this->upload->display_errors(),
      				'isi'		=> 'admin/p_esensial/tambah');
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
	        		'id_kelurahan'	=> $i->post('id_kelurahan'),
	        		'id_rw'			=> $i->post('id_rw'),
	        		'id_esensial'	=> $i->post('id_esensial'),
	        		'informasi'		=> $i->post('informasi'),
	        		'author'		=> $i->post('author'),
	        		'tanggal'		=> $i->post('tanggal'),
	        		'foto'			=> $upload_data['uploads']['file_name']
	        	);
			// print_r($data);die();
	        	$this->p_esensial_model->tambah($data);
	        	$this->session->set_flashdata('sukses', 'Data telah ditambah');
	        	redirect(base_url('admin/p_esensial'),'refresh');
	        }}
	        else{

	        	$i 	= $this->input;
	        	$data = array(	
	        		'id_kelurahan'	=> $i->post('id_kelurahan'),
	        		'id_rw'			=> $i->post('id_rw'),
	        		'id_esensial'	=> $i->post('id_esensial'),
	        		'informasi'		=> $i->post('informasi'),
	        		'author'		=> $i->post('author'),
	        		'tanggal'		=> $i->post('tanggal')
	        	);
	        	$this->p_esensial_model->tambah($data);
	        	$this->session->set_flashdata('sukses', 'Data telah ditambah');
	        	redirect(base_url('admin/p_esensial'),'refresh');
	        }}
			// End proses masuk database
	        $data = array(	
	        	'title'		=> 'Tambah Petugas',
	        	'kelurahan'	=> $kelurahan,
	        	'rw'		=> $rw,
	        	'm_esensial'=> $m_esensial,
	        	'isi'		=> 'admin/p_esensial/tambah');
	        $this->load->view('admin/layout/wrapper',$data);
		// End proses masuk database
	    }



	// Edit data
	    public function edit($id_kegiatan) {

	    	$kelurahan 	= $this->kelurahan_model->listing();
	    	$rw 		= $this->rw_model->list_rw();
	    	$petugas 	= $this->petugas_model->listing();
	    	$jenis 		= $this->jenis_kegiatan_model->listing();
	    	$kegiatan 	= $this->kegiatan_model->detail($id_kegiatan);

		// Validasi
	    	$valid = $this->form_validation;

	    	$valid->set_rules('id_petugas','Nama Petugas','required',
	    		array(	'required'		=> 'Nama Petugas harus diisi'));

	    	$valid->set_rules('id_jenis_keg','Jenis Kegiatan','required',
	    		array(	'required'		=> 'Jenis Kegiatan harus diisi'));

	    	if($valid->run()) {
	    		if(!empty($_FILES['foto']['name'])) {

	    			$config['upload_path'] 		= './assets/upload/image/';
	    			$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
					$config['max_size']			= '2000'; // KB	 atau 2MB		
					$this->load->library('upload', $config);
					if(! $this->upload->do_upload('foto'))  {
		// End validasi

						$data = array(	
							'title'		=> 'Edit Kegiatan ',
							'kegiatan'	=> $kegiatan,
							'kelurahan'	=> $kelurahan,
							'rw'		=> $rw,
							'petugas'	=> $petugas,
							'jenis'		=> $jenis,
							'error'		=> $this->upload->display_errors(),
							'isi'		=> 'admin/kegiatan/edit');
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
	        			if($kegiatan->foto != "") {
	        				unlink('./assets/upload/image/'.$kegiatan->foto);
	        				unlink('./assets/upload/image/thumbs/'.$kegiatan->foto);
	        			}

	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_kegiatan'			=> $id_kegiatan,
	        				'id_kelurahan'			=> $i->post('id_kelurahan'),
	        				'id_rw'					=> $i->post('id_rw'),
	        				'id_jenis_keg'			=> $i->post('id_jenis_keg'),
	        				'id_petugas'			=> $i->post('id_petugas'),
	        				'lokasi'				=> $i->post('lokasi'),
	        				'tanggal'				=> $i->post('tanggal'),
	        				'keterangan'			=> $i->post('keterangan'),
	        				'foto'					=> $upload_data['uploads']['file_name'],
	        				'id_user'				=> $this->session->userdata('id_user')
	        			);
	        			// print_r($data);die();
	        			$this->kegiatan_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data telah diedit');
	        			redirect(base_url('admin/profil_rw'),'refresh');
	        		}}else{

	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_kegiatan'			=> $id_kegiatan,
	        				'id_kelurahan'			=> $i->post('id_kelurahan'),
	        				'id_rw'					=> $i->post('id_rw'),
	        				'id_jenis_keg'			=> $i->post('id_jenis_keg'),
	        				'id_petugas'			=> $i->post('id_petugas'),
	        				'lokasi'				=> $i->post('lokasi'),
	        				'tanggal'				=> $i->post('tanggal'),
	        				'keterangan'			=> $i->post('keterangan'),
	        				'id_user'				=> $this->session->userdata('id_user')
	        			);
	        			// print_r($data);die();
	        			$this->kegiatan_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data telah diedit');
	        			redirect(base_url('admin/kegiatan'),'refresh');
	        		}}
	        		$data = array(	'title'		=> 'Edit kegiatan ',
	        			'kegiatan'	=> $kegiatan,
	        			'kelurahan'	=> $kelurahan,
	        			'rw'		=> $rw,
	        			'petugas'	=> $petugas,
	        			'jenis'		=> $jenis,
	        			'isi'		=> 'admin/kegiatan/edit');
	        		$this->load->view('admin/layout/wrapper', $data, FALSE);
					// End proses masuk database
	        	}

				// Delete user
	        	public function delete($id_kegiatan) {
				// Proteksi proses delete harus login
	        		$this->simple_login->cek_login();

	        		$data = array('id_kegiatan'	=> $id_kegiatan);
	        		$this->kegiatan_model->delete($data);
	        		$this->session->set_flashdata('sukses', 'Data telah dihapus');
	        		redirect(base_url('admin/kegiatan'),'refresh');
	        	}


	        }

	        /* End of file kegiatan.php */
/* Location: ./application/controllers/admin/kegiatan.php */