<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayanan extends CI_Controller {

	// Load model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('pelayanan_model');
		$this->load->model('jenis_pelayanan_model');
	}

	// Main page berita
	public function index()
	{
		$pelayanan = $this->pelayanan_model->listing();

		$data = array(	'title'		=> 'Data pelayanan ',
			'pelayanan'	=> $pelayanan,
			'isi'		=> 'admin/pelayanan/list'
		);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Tambah berita
	public function tambah()
	{
		
		$pelayanan = $this->pelayanan_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('judul_pelayanan','Judul Pelayanan','required',
			array(	'required'		=> '%s harus diisi'));

		
		if($valid->run()) {
			$config['upload_path'] 		= './assets/upload/image/';
			$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
			$config['max_size']  		= '4000'; // KB
			$config['max_width']  		= '8000'; // Pixel
			$config['max_height']  		= '8000'; //Pixel
			
			$this->load->library('upload', $config);
			
			if ( ! $this->upload->do_upload('gambar')){
				
		// End validasi

				$data = array(	'title'		=> 'Tambah pelayanan',
					'pelayanan'	=> $pelayanan,
					'error'		=> $this->upload->display_errors(),
					'isi'		=> 'admin/pelayanan/tambah'
				);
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

	        $i = $this->input;
	        $data = array(	
	        	'judul_pelayanan'	=> $i->post('judul_pelayanan'),
	        	'isi_pelayanan'		=> $i->post('isi_pelayanan'),
	        	'gambar'			=> $upload_data['uploads']['file_name']
	        );
	        $this->pelayanan_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/pelayanan'),'refresh');
	    }}
		// End masuk database
	    $data = array(	'title'		=> 'Tambah pelayanan',
	    	'pelayanan'	=> $pelayanan,
	    	'isi'		=> 'admin/pelayanan/tambah'
	    );
	    $this->load->view('admin/layout/wrapper', $data, FALSE);
	}



	public function add($id_pelayanan){

		$pelayanan = $this->pelayanan_model->detail($id_pelayanan);
		$jenis = $this->jenis_pelayanan_model->pelayanan($id_pelayanan);

		//validasi
		$valid = $this->form_validation;

		$valid->set_rules('tahun','Tahun','required',
			array('required' => 'Tahun harus diisi'));

		if($valid->run()){
			$config['upload_path'] 		= './assets/upload/image/';
			$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
			$config['max_size']  		= '4000'; // KB
			$config['max_width']  		= '3000'; // Pixel
			$config['max_height']  		= '3000'; //Pixel
			
			$this->load->library('upload', $config);
			
			if ( ! $this->upload->do_upload('gambar')){


				$data = array(	
					'title'		=> 'Tambah brosur '.$pelayanan->judul_pelayanan,
					'pelayanan'	=> $pelayanan,
					'jenis'		=> $jenis,
					'error'		=> $this->upload->display_errors(),
					'isi'		=> 'admin/pelayanan/list_jenis'
				);
				$this->load->view('admin/layout/wrapper', $data);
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

	        $i = $this->input;
	        $data = array(
	        	'id_pelayanan'		=> $id_pelayanan,
	        	'tahun'				=> $i->post('tahun'),
	        	'nama'				=> $i->post('nama'),
	        	'status'			=> $i->post('status'),
	        	'gambar'			=> $upload_data['uploads']['file_name']
	        );
	        // print_r($data);die();
	        $this->jenis_pelayanan_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/pelayanan/add/'.$id_pelayanan));
	    }}

		// End masuk database
	    $data = array(	'title'		=> 'Tambah brosur '.$pelayanan->judul_pelayanan,
	    	'pelayanan'	=> $pelayanan,
	    	'jenis'		=> $jenis,
	    	'isi'		=> 'admin/pelayanan/list_jenis'
	    );
	    $this->load->view('admin/layout/wrapper', $data);
	}


	public function edit_brosur($id_jenis)
	{
		$jenis 			= $this->jenis_pelayanan_model->detail($id_jenis);
		$id_pelayanan 	= $jenis->id_pelayanan;
		$pelayanan 		= $this->pelayanan_model->detail($id_pelayanan);

		//validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama','Nama','required',
			array('required'=> 'Nama tidak boleh kosong'));

		if($valid->run()) {

			if(!empty($_FILES['gambar']['name'])) {

				$config['upload_path'] 		= './assets/upload/image/';
				$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
				$config['max_size']  		= '3000'; // KB
				$config['max_width']  		= '3000'; // Pixel
				$config['max_height']  		= '3000'; //Pixel

				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('gambar')){

		// End validasi

					$data = array(	
						'title'		=> 'Edit brosur',
						'jenis'		=> $jenis,
						'pelayanan'	=> $pelayanan,
						'error'		=> $this->upload->display_errors(),
						'isi'		=> 'admin/pelayanan/edit_brosur'
					);
					$this->load->view('admin/layout/wrapper', $data);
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

	        	$i = $this->input;
	        	$data = array(	
	        		'id_pelayanan'	=> $id_pelayanan,
	        		'id_jenis'		=> $id_jenis,
	        		'nama'			=> $i->post('nama'),
	        		'tahun'			=> $i->post('tahun'),
	        		'gambar'		=> $upload_data['uploads']['file_name']
	        	);
	        	// print_r($data);die();
	        	$this->jenis_pelayanan_model->edit($data);
	        	$this->session->set_flashdata('sukses', 'Data berhasil diedit');
	        	redirect(base_url('admin/pelayanan/add/'.$id_pelayanan),'refresh');
	        }}else{
	        	$i = $this->input;
	        	$data = array(	
	        		'id_pelayanan'	=> $id_pelayanan,
	        		'id_jenis'		=> $id_jenis,
	        		'nama'			=> $i->post('nama'),
	        		'tahun'			=> $i->post('tahun')
	        	);
	        	$this->jenis_pelayanan_model->edit($data);
	        	$this->session->set_flashdata('sukses', 'Data berhasil diedit');
	        	redirect(base_url('admin/pelayanan/add/'.$id_pelayanan),'refresh');
	        }}
		// End masuk database
	        $data = array(	'title'		=> 'Edit Brosur',
	        	'jenis'		=> $jenis,
	        	'pelayanan'	=> $pelayanan,
	        	'isi'		=> 'admin/pelayanan/edit_brosur'
	        );
	        $this->load->view('admin/layout/wrapper', $data);
	    }


	// Delete pelayanan
	    public function delete_brosur($id_jenis)
	    {
		// PROTEKSI DELETE
	    	$this->simple_login->check_login();

		// Hapus gambar juga
	    	$jenis = $this->jenis_pelayanan_model->detail($id_jenis);

	    	if($jenis->gambar != "") {
	    		unlink('./assets/upload/image/'.$jenis->gambar);
	    		unlink('./assets/upload/image/thumbs/'.$jenis->gambar);
	    	}
		// End hapus

	    	$data = array(	'id_jenis'		=> $id_jenis);
	    	$this->jenis_pelayanan_model->delete($data);
	    	$this->session->set_flashdata('sukses', 'Data telah dihapus');
	    	redirect('admin/pelayanan','refresh');
	    }

	    public function delete($id_pelayanan)
	    {
	    	$this->simple_login->check_login();

	    	$data = array('id_pelayanan' => $id_pelayanan);
	    	$this->pelayanan_model->delete($data);
	    	$this->session->set_flashdata('sukses', 'Data berhasil dihapus');
	    	redirect(base_url('admin/pelayanan'),'refresh');


	    }
	}

	/* End of file Berita.php */
/* Location: ./application/controllers/admin/Berita.php */