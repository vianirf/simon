<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_rw extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('rw_model');
		$this->load->model('kelurahan_model');
		$this->load->model('profilrw_model');
		$this->load->model('profil_sdm_model');
		$this->load->model('user_model');
		$this->load->model('provinsi_model');
		$this->load->model('kampus_model');
		$this->load->model('fasilitas_model');
		$this->load->model('jenis_sdm_rw_model');
		$this->load->model('data_penyakit_model');
		$this->load->model('penyakit_model');
		$this->load->model('petugas_model');
	}

	// Main page user
	public function index()	{
		$data = array(	'title'		=> 'Data Profil RW',
			'rw'		=> $this->profilrw_model->listing(),
			'isi'		=> 'admin/profil_rw/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	public function tambah()	
	{

		$kelurahan 	= $this->kelurahan_model->listing();
		$rw 		= $this->rw_model->list_rw();
		$petugas 	= $this->petugas_model->listing();

		if (isset($_POST['submit'])) {
			$id_kelurahan = $this->input->post('id_kelurahan');
			$id_rw 		  = $this->input->post('id_rw');
			$tahun 		  = $this->input->post('data_tahun');
			$check 		  = $this->profilrw_model->check($id_kelurahan,$id_rw,$tahun);
			// Kalau sama batalkan
			if($check) {
				$this->session->set_flashdata('warning', 'Data sudah ada.');
				redirect(base_url('admin/profil_rw/tambah/'),'refresh');
			}

		}


		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('ketua_rw','Ketua RW','required',
			array(	'required'		=> 'Ketua RW harus diisi'));

		$valid->set_rules('jumlah_kk','Jumlah KK','required',
			array(	'required'		=> 'Jumlah KK harus diisi'));

		$valid->set_rules('data_dasar_penduduk','Jumlah Jiwa','required',
			array(	'required'		=> 'Jumlah Jiwa harus diisi'));

		$valid->set_rules('kontak','Kontak','required',
			array(	'required'		=> 'Password harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	'title'		=> 'Tambah Profil RW',
				'kelurahan'	=> $kelurahan,
				'rw'		=> $rw,
				'petugas'	=> $petugas,
				'isi'		=> 'admin/profil_rw/tambah');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_kelurahan'			=> $i->post('id_kelurahan'),
				'id_rw'					=> $i->post('id_rw'),
				'id_petugas'			=> $i->post('id_petugas'),
				'data_dasar_penduduk'	=> $i->post('data_dasar_penduduk'),
				'jumlah_kk'				=> $i->post('jumlah_kk'),
				'batas_wilayah'			=> $i->post('batas_wilayah'),
				'ketua_rw'				=> $i->post('ketua_rw'),
				'kontak'				=> $i->post('kontak'),
				'luas_wilayah'			=> $i->post('luas_wilayah'),
				'penduduk_laki'			=> $i->post('penduduk_laki'),
				'penduduk_perempuan'	=> $i->post('penduduk_perempuan'),
				'batas_wilayah'			=> $i->post('batas_wilayah'),
				'data_tahun'			=> $i->post('data_tahun'),
				'id_user'				=> $this->session->userdata('id_user')
			);


			// print_r($data);die();
			$this->profilrw_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/profil_rw'),'refresh');
		}
		// End proses masuk database
	}



	// Edit data
	public function edit($id_profil_rw) {

		$kelurahan 	= $this->kelurahan_model->listing();
		$rw 		= $this->rw_model->list_rw();
		$petugas 	= $this->petugas_model->listing();
		$profilrw 	= $this->profilrw_model->detail($id_profil_rw);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('ketua_rw','Ketua RW','required',
			array(	'required'		=> 'Ketua RW harus diisi'));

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

						$data = array(	'title'		=> 'Edit profile RW '.$profilrw->rw,
							'profilrw'	=> $profilrw,
							'kelurahan'	=> $kelurahan,
							'rw'		=> $rw,
							'error'		=> $this->upload->display_errors(),
							'isi'		=> 'admin/profil_rw/edit');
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
	        			if($profilrw->foto != "") {
	        				unlink('./assets/upload/image/'.$profilrw->foto);
	        				unlink('./assets/upload/image/thumbs/'.$profilrw->foto);
	        			}

	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_profil_rw'			=> $id_profil_rw,
	        				'id_kelurahan'			=> $i->post('id_kelurahan'),
	        				'id_rw'					=> $i->post('id_rw'),
	        				'jumlah_kk'				=> $i->post('jumlah_kk'),
	        				'data_dasar_penduduk'	=> $i->post('data_dasar_penduduk'),
	        				'batas_wilayah'			=> $i->post('batas_wilayah'),
	        				'luas_wilayah'			=> $i->post('luas_wilayah'),
	        				'penduduk_laki'			=> $i->post('penduduk_laki'),
	        				'penduduk_perempuan'	=> $i->post('penduduk_perempuan'),
	        				'ketua_rw'				=> $i->post('ketua_rw'),
	        				'kontak'				=> $i->post('kontak'),
	        				'id_petugas'			=> $i->post('id_petugas'),
	        				'data_tahun'			=> $i->post('data_tahun'),
	        				'batas_wilayah'			=> $i->post('batas_wilayah'),
	        				'foto'					=> $upload_data['uploads']['file_name'],
	        				'id_user'				=> $this->session->userdata('id_user')
	        			);
	        			$this->profilrw_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data telah diedit');
	        			redirect(base_url('admin/profil_rw'),'refresh');
	        		}}else{

	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_profil_rw'			=> $id_profil_rw,
	        				'id_kelurahan'			=> $i->post('id_kelurahan'),
	        				'id_rw'					=> $i->post('id_rw'),
	        				'jumlah_kk'				=> $i->post('jumlah_kk'),
	        				'data_dasar_penduduk'	=> $i->post('data_dasar_penduduk'),
	        				'batas_wilayah'			=> $i->post('batas_wilayah'),
	        				'luas_wilayah'			=> $i->post('luas_wilayah'),
	        				'penduduk_laki'			=> $i->post('penduduk_laki'),
	        				'penduduk_perempuan'	=> $i->post('penduduk_perempuan'),
	        				'ketua_rw'				=> $i->post('ketua_rw'),
	        				'kontak'				=> $i->post('kontak'),
	        				'id_petugas'			=> $i->post('id_petugas'),
	        				'data_tahun'			=> $i->post('data_tahun'),
	        				'batas_wilayah'			=> $i->post('batas_wilayah'),
	        				'id_user'				=> $this->session->userdata('id_user')
	        			);
	        			$this->profilrw_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data telah diedit');
	        			redirect(base_url('admin/profil_rw'),'refresh');
	        		}}
	        		$data = array(	'title'		=> 'Edit profile RW '.$profilrw->rw,
	        			'profilrw'	=> $profilrw,
	        			'kelurahan'	=> $kelurahan,
	        			'rw'		=> $rw,
	        			'petugas'	=> $petugas,
	        			'isi'		=> 'admin/profil_rw/edit');
	        		$this->load->view('admin/layout/wrapper', $data, FALSE);
					// End proses masuk database
	        	}

				// Delete user
	        	public function delete($id_profil_rw) {
				// Proteksi proses delete harus login
	        		$this->simple_login->cek_login();

	        		$data = array('id_profil_rw'	=> $id_profil_rw);
	        		$this->profilrw_model->delete($data);
	        		$this->session->set_flashdata('sukses', 'Data telah dihapus');
	        		redirect(base_url('admin/profil_rw'),'refresh');
	        	}


	        	public function list_sdm($id_profil_rw)
	        	{
	        		$sdm		= $this->profil_sdm_model->byid_profil_rw($id_profil_rw);
	        		$profil_rw	= $this->profilrw_model->detail($id_profil_rw);

	        		$data = array(	
	        			'title'			=> 'Data SDM RW  '.$profil_rw->rw.' '.$profil_rw->nama_kelurahan,
	        			'sdm'			=> $sdm,
	        			'profil_rw'		=> $profil_rw,
	        			'isi'			=> 'admin/profil_sdm/list');
	        		$this->load->view('admin/layout/wrapper',$data);
	        	}

	        	public function list_penyakit($id_profil_rw)
	        	{
	        		$penyakit		= $this->data_penyakit_model->byid_profil_rw($id_profil_rw);
	        		$profil_rw		= $this->profilrw_model->detail($id_profil_rw);

	        		$data = array(	
	        			'title'			=> 'Data penyakit RW  '.$profil_rw->rw.' '.$profil_rw->nama_kelurahan,
	        			'penyakit'		=> $penyakit,
	        			'profil_rw'		=> $profil_rw,
	        			'isi'			=> 'admin/data_penyakit/list');
	        		$this->load->view('admin/layout/wrapper',$data);
	        	}

	        	public function tambah_sdm($id_profil_rw)
	        	{
	        		$id_profil_rw 		= $this->uri->segment(4);
	        		$profil_rw			= $this->profilrw_model->detail($id_profil_rw);
	        		$id_rw 				= $profil_rw->id_rw;
	        		$id_kelurahan		= $profil_rw->id_kelurahan;
	        		$fasilitas 	  		= $this->fasilitas_model->by_rw_kelurahan($id_rw,$id_kelurahan);
	        		$jenis_sdm 	  		= $this->jenis_sdm_rw_model->listing();

		// Validasi
	        		$valid = $this->form_validation;

	        		$valid->set_rules('nama','Nama','required',
	        			array(	'required'		=> 'Nama harus diisi'));

	        		$valid->set_rules('status','Status','required',
	        			array(	'required'		=> 'Status harus dipilih'));

	        		if($valid->run()===FALSE) {
		// End validasi

	        			$data = array(	
	        				'title'		=> 'Tambah Data SDM',
	        				'profil_rw'	=> $profil_rw,
	        				'fasilitas'	=> $fasilitas,
	        				'jenis_sdm'	=> $jenis_sdm,
	        				'isi'		=> 'admin/profil_sdm/tambah');
	        			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
	        		}else{
	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_profil_rw'		=> $id_profil_rw,
	        				'id_kelurahan'		=> $id_kelurahan,
	        				'id_rw'				=> $id_rw,
	        				'id_fasilitas'		=> $i->post('id_fasilitas'),
	        				'status'			=> $i->post('status'),
	        				'nama'				=> $i->post('nama'),
	        				'kontak'			=> $i->post('kontak'),
	        				'id_jenis_sdm'		=> $i->post('id_jenis_sdm'),
	        				'RT'				=> $i->post('RT')
	        			);
			// print_r($data);die();
	        			$this->profil_sdm_model->tambah($data);
	        			$this->session->set_flashdata('sukses', 'Data berhasil ditambah');
	        			redirect(base_url('admin/profil_rw/list_sdm/'.$profil_rw->id_profil_rw),'refresh');
	        		}
	        	}

	        	public function tambah_penyakit($id_profil_rw)
	        	{
	        		$id_profil_rw 		= $this->uri->segment(4);
	        		$profil_rw			= $this->profilrw_model->detail($id_profil_rw);
	        		$id_rw 				= $profil_rw->id_rw;
	        		$id_kelurahan		= $profil_rw->id_kelurahan;
	        		$penyakit 	  		= $this->penyakit_model->listing();

		// Validasi
	        		$valid = $this->form_validation;

	        		$valid->set_rules('jumlah','Jumlah','required',
	        			array(	'required'		=> 'Jumlah harus diisi'));

	        		$valid->set_rules('tahun','Tahun','required',
	        			array(	'required'		=> 'Status harus diisi'));

	        		$valid->set_rules('id_penyakit','Penyakit','required',
	        			array(	'required'		=> 'Penyakit harus dipilih'));


	        		if($valid->run()===FALSE) {
		// End validasi

	        			$data = array(	
	        				'title'		=> 'Tambah Data Penyakit',
	        				'profil_rw'	=> $profil_rw,
	        				'penyakit'	=> $penyakit,
	        				'isi'		=> 'admin/data_penyakit/tambah');
	        			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
	        		}else{
	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_profil_rw'		=> $id_profil_rw,
	        				'id_kelurahan'		=> $id_kelurahan,
	        				'id_rw'				=> $id_rw,
	        				'id_penyakit'		=> $i->post('id_penyakit'),
	        				'jumlah'			=> $i->post('jumlah'),
	        				'tahun'				=> $i->post('tahun'),
	        				'longitude'			=> $i->post('longitude'),
	        				'latitude'			=> $i->post('latitude')
	        			);
			// print_r($data);die();
	        			$this->data_penyakit_model->tambah($data);
	        			$this->session->set_flashdata('sukses', 'Data berhasil ditambah');
	        			redirect(base_url('admin/profil_rw/list_penyakit/'.$profil_rw->id_profil_rw),'refresh');
	        		}
	        	}


	        	public function edit_sdm($id_profil_sdm)
	        	{
	        		$sdm 			= $this->profil_sdm_model->detail($id_profil_sdm);
	        		$id_profil_rw 	= $sdm->id_profil_rw;
	        		$id_rw 			= $sdm->id_rw;
	        		$id_kelurahan 	= $sdm->id_kelurahan;
	        		$profil_rw 		= $this->profilrw_model->detail($id_profil_rw);
	        		$fasilitas 	  	= $this->fasilitas_model->by_rw_kelurahan($id_rw,$id_kelurahan);
	        		$jenis_sdm 	  	= $this->jenis_sdm_rw_model->listing();

		// Validasi
	        		$valid = $this->form_validation;

	        		$valid->set_rules('nama','Nama','required',
	        			array(	'required'		=> 'Nama harus diisi'));

	        		$valid->set_rules('status','Status','required',
	        			array(	'required'		=> 'Status harus dipilih'));

	        		if($valid->run()===FALSE) {
		// End validasi

	        			$data = array(	
	        				'title'		=> 'Ubah Data SDM',
	        				'profil_rw'	=> $profil_rw,
	        				'sdm'		=> $sdm,
	        				'fasilitas'		=> $fasilitas,
	        				'jenis_sdm'		=> $jenis_sdm,
	        				'isi'		=> 'admin/profil_sdm/edit');
	        			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
	        		}else{
	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_profil_sdm'		=> $id_profil_sdm,
	        				'id_profil_rw'		=> $id_profil_rw,
	        				'id_kelurahan'		=> $id_kelurahan,
	        				'id_rw'				=> $id_rw,
	        				'id_fasilitas'		=> $i->post('id_fasilitas'),
	        				'status'			=> $i->post('status'),
	        				'nama'				=> $i->post('nama'),
	        				'kontak'			=> $i->post('kontak'),
	        				'id_jenis_sdm'		=> $i->post('id_jenis_sdm'),
	        				'RT'				=> $i->post('RT')
	        			);
			// print_r($data);die();
	        			$this->profil_sdm_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data berhasil diubah');
	        			redirect(base_url('admin/profil_rw/list_sdm/'.$profil_rw->id_profil_rw),'refresh');
	        		}
	        	}


	        	public function edit_penyakit($id_data_penyakit)
	        	{
	        		$penyakit 			= $this->data_penyakit_model->detail($id_data_penyakit);
	        		$id_profil_rw 		= $penyakit->id_profil_rw;
	        		$id_rw 				= $penyakit->id_rw;
	        		$id_kelurahan 		= $penyakit->id_kelurahan;
	        		$profil_rw 			= $this->profilrw_model->detail($id_profil_rw);
	        		$jenis_penyakit 	= $this->penyakit_model->listing();

		// Validasi
	        		$valid = $this->form_validation;

	        		$valid->set_rules('id_penyakit','Jenis Penyakit','required',
	        			array(	'required'		=> 'Jenis Penyakit harus diisi'));

	        		$valid->set_rules('jumlah','Jumlah Kasus','required',
	        			array(	'required'		=> 'Jumlah Kasus harus dipilih'));

	        		$valid->set_rules('tahun','Tahun','required',
	        			array('required' => 'Tahun harus diisi'));

	        		if($valid->run()===FALSE) {
		// End validasi

	        			$data = array(	
	        				'title'				=> 'Ubah Data Kasus',
	        				'profil_rw'			=> $profil_rw,
	        				'penyakit'			=> $penyakit,
	        				'jenis_penyakit'	=> $jenis_penyakit,
	        				'isi'				=> 'admin/data_penyakit/edit');
	        			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
	        		}else{
	        			$i 	= $this->input;
	        			$data = array(	
	        				'id_data_penyakit'	=> $id_data_penyakit,
	        				'id_profil_rw'		=> $id_profil_rw,
	        				'id_kelurahan'		=> $id_kelurahan,
	        				'id_rw'				=> $id_rw,
	        				'id_penyakit'		=> $i->post('id_penyakit'),
	        				'tahun'				=> $i->post('tahun'),
	        				'jumlah'			=> $i->post('jumlah'),
	        				'longitude'			=> $i->post('longitude'),
	        				'latitude'			=> $i->post('latitude')
	        			);
			// print_r($data);die();
	        			$this->data_penyakit_model->edit($data);
	        			$this->session->set_flashdata('sukses', 'Data berhasil diubah');
	        			redirect(base_url('admin/profil_rw/list_penyakit/'.$profil_rw->id_profil_rw),'refresh');
	        		}
	        	}

	// Delete
	        	public function delete_sdm($id_profil_sdm,$id_profil_rw)
	        	{
		// $id_profil_rw 		= $this->uri->segment(4);
	        		$sdm		= $this->profil_sdm_model->byid_profil_rw($id_profil_rw);

	        		$data = array(	'id_profil_sdm'	=> $id_profil_sdm);
	        		$this->profil_sdm_model->delete($data);
	        		$this->session->set_flashdata('sukses', 'Data telah dihapus');
	        		redirect(base_url('admin/profil_rw/list_sdm/'.$id_profil_rw),'refresh');
	        	}


	        	public function delete_penyakit($id_data_penyakit,$id_profil_rw)
	        	{
		// $id_profil_rw 		= $this->uri->segment(4);
	        		$data_penyakit		= $this->data_penyakit_model->byid_profil_rw($id_profil_rw);

	        		$data = array(	'id_data_penyakit'	=> $id_data_penyakit);
	        		$this->data_penyakit_model->delete($data);
	        		$this->session->set_flashdata('sukses', 'Data telah dihapus');
	        		redirect(base_url('admin/profil_rw/list_penyakit/'.$id_profil_rw),'refresh');
	        	}
	        }

	        /* End of file User.php */
/* Location: ./application/controllers/admin/User.php */