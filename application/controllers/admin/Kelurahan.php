<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelurahan extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kecamatan_model');
		$this->load->model('kelurahan_model');
		$this->load->model('provinsi_model');
		$this->load->model('kabupaten_model');
		$this->load->model('rw_model');
	}

	// Halaman utama
	public function index()	{
		$id_provinsi = 31;
		$id_kecamatan = 3172010;
		$kelurahan 	= $this->kelurahan_model->kecamatan($id_kecamatan);
		$provinsi 	= $this->provinsi_model->provinsi($id_provinsi);
		$kabupaten 	= $this->kabupaten_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kelurahan','Nama kelurahan','required|is_unique[kelurahan.nama_kelurahan]',
			array(	'required'		=> 'Nama kelurahan harus diisi',
				'is_unique'		=> 'Nama kelurahan sudah ada. Buat Nama kelurahan baru!'));

		$valid->set_rules('id_kelurahan','Kode Kelurahan','required',
			array(	'required'		=> 'Kode Kelurahan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	'title'		=> 'Data Kelurahan ('.count($kelurahan).')',
				'kelurahan'	=> $kelurahan,
				'provinsi'	=> $provinsi,
				'kabupaten'	=> $kabupaten,
				'isi'		=> 'admin/kelurahan/list');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kelurahan'),'dash',TRUE);

			$data = array(	'id_kelurahan'		=> $i->post('id_kelurahan'),
				'id_kecamatan'		=> $i->post('id_kecamatan'),
				'kelurahan_id'		=> $i->post('kelurahan_id'),
				'nama_kelurahan'	=> $i->post('nama_kelurahan'),
				'aktif'				=> $i->post('aktif')
			);
			$this->kelurahan_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/kelurahan'),'refresh');
		}
		// End proses masuk database
	}

	public function listrw($id_kelurahan)
	{
		$rw		= $this->rw_model->bykelurahan($id_kelurahan);

		$kelurahan	= $this->kelurahan_model->detail($id_kelurahan);

		$data = array(	'title'			=> 'Data RW kelurahan '.$kelurahan->nama_kelurahan,
			'rw'		=> $rw,
			'kelurahan'		=> $kelurahan,
			'isi'		=> 'admin/rw/list');
		$this->load->view('admin/layout/wrapper',$data);
	}

	// Tambah RW
	public function tambah_rw($id_kelurahan)
	{
		$id_kelurahan = $this->uri->segment(4);
		$kelurahan = $this->kelurahan_model->detail($id_kelurahan);

		if(isset($_POST['submit'])) {
			$rw 	= $this->input->post('rw');
			$check 	= $this->rw_model->check($id_kelurahan,$rw);
			// Kalau ada rwnya batalkan
			if($check) {
				$this->session->set_flashdata('warning', 'Data RW  sudah ada.');
				redirect(base_url('admin/kelurahan/tambah_rw/'.$id_kelurahan),'refresh');
			}
		}

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('rw','Nama RW','required',
			array(	'required'		=> 'Nama RW harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	'title'		=> 'Tambah Data RW',
				'kelurahan'	=> $kelurahan,
				'isi'		=> 'admin/rw/tambah');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_kelurahan'		=> $id_kelurahan,
				// 'kelurahan_id'		=> $i->post('kelurahan_id'),
				'rw'		=> $i->post('rw'),
				'rw_id'		=> $i->post('rw_id'),
				'id_user'	=> $this->session->userdata('id_user'),
				'latitude'	=> $i->post('latitude'),
				'longitude'	=> $i->post('longitude'),
				'keterangan'=> $i->post('keterangan'),
				'koordinat'	=> $i->post('koordinat')
			);
			// print_r($data);die();
			$this->rw_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data berhasil ditambah');
			redirect(base_url('admin/kelurahan/listrw/'.$kelurahan->id_kelurahan),'refresh');
		}
		// End proses masuk database
	}


	// Edit RW
	public function edit_rw($id_rw)
	{
		$rw 			= $this->rw_model->detail($id_rw);
		$id_kelurahan 	= $rw->id_kelurahan;
		$kelurahan 		= $this->kelurahan_model->detail($id_kelurahan);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('rw','Nama RW','required',
			array(	'required'		=> 'Nama RW harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	'title'		=> 'Edit Data RW',
							'kelurahan'	=> $kelurahan,
							'rw'		=> $rw,
							'isi'		=> 'admin/rw/edit_rw');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	
				'id_rw'			=> $id_rw,
				'id_kelurahan'		=> $id_kelurahan,
				'rw'		=> $i->post('rw'),
				'rw_id'		=> $i->post('rw_id'),
				'id_user'	=> $this->session->userdata('id_user'),
				'latitude'	=> $i->post('latitude'),
				'longitude'	=> $i->post('longitude'),
				'keterangan'=> $i->post('keterangan'),
				'koordinat'	=> $i->post('koordinat')
			);
			// print_r($data);
			$this->rw_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data berhasil ditambah');
			redirect(base_url('admin/kelurahan/listrw/'.$kelurahan->id_kelurahan),'refresh');
		}
		// End proses masuk database
	}



	// Edit kelurahan
	public function edit($id_kelurahan)	{
		$provinsi 	= $this->provinsi_model->listing();
		$kelurahan 	= $this->kelurahan_model->detail($id_kelurahan);
		$kabupaten 	= $this->kabupaten_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kelurahan','Nama kelurahan','required',
			array(	'required'		=> 'Nama kelurahan harus diisi'));

		$valid->set_rules('id_kelurahan','Kode Kelurahan','required',
			array(	'required'		=> 'Kode Kelurahan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

			$data = array(	'title'		=> 'Edit Data Kelurahan',
				'kelurahan'	=> $kelurahan,
				'provinsi'	=> $provinsi,
				'kabupaten'	=> $kabupaten,
				'isi'		=> 'admin/kelurahan/edit');
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kelurahan'),'dash',TRUE);

			$data = array(	'id_kelurahan'		=> $id_kelurahan,
				'kelurahan_id'	=> $i->post('kelurahan_id'),
				'nama_kelurahan'	=> $i->post('nama_kelurahan'),
				'latitude'			=> $i->post('latitude'),
				'longitude'			=> $i->post('longitude'),
				'keterangan'		=> $i->post('keterangan'),
				'json_data'			=> $i->post('json_data')
			);
			// print_r($data);
			$this->kelurahan_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/kelurahan'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_kelurahan) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_kelurahan'	=> $id_kelurahan);
		$this->kelurahan_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kelurahan'),'refresh');
	}

	// Koordinat kelurahan
	public function koordinat()	{
		$id_provinsi 	= 31;
		$id_kecamatan 	= 3172010;
		$kelurahan 		= $this->kelurahan_model->kecamatan($id_kecamatan);

		foreach($kelurahan as $kelurahan) {
			$id_kecamatan = $kelurahan->id_kecamatan;
			$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
			$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);

			$id_kabupaten 	= $kecamatan->id_kabupaten;
			$kabupaten 		= $this->kabupaten_model->detail($id_kabupaten);

			$id_provinsi 	= $kabupaten->id_provinsi;
			$provinsi 		= $this->provinsi_model->detail($id_provinsi);

			$context = stream_context_create(
				array(
					"http" => array(
						"header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
					)
				)
			);
			$nama_kelurahan	= str_replace(' ', '+', $kelurahan->nama_kelurahan);
			$nama_kecamatan	= str_replace(' ', '+', $kecamatan->nama_kecamatan);
			$nama_kabupaten	= str_replace(' ', '+', $kabupaten->nama_kabupaten);
			// Kode pencarian
			$kode_pencarian = strtolower($nama_kelurahan.'+'.$nama_kecamatan.'+'.$nama_kabupaten);

			$json_data 	= file_get_contents("https://nominatim.openstreetmap.org/search.php?q=$kode_pencarian&polygon_geojson=1&format=json", false, $context);
			$data = array(	'id_kelurahan'		=> $kelurahan->id_kelurahan,
				'json_data'			=> $json_data
			);
			$this->kelurahan_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
		}
		redirect(base_url('admin/kelurahan'),'refresh');
	}

	// Koordinat kelurahan
	public function koordinat_rw($id_kelurahan)	{
		$rw 			= $this->rw_model->bykelurahan($id_kelurahan);
		$kelurahan  	= $this->kelurahan_model->detail($id_kelurahan);

		$id_kecamatan 	= $kelurahan->id_kecamatan;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);

		$id_kabupaten 	= $kecamatan->id_kabupaten;
		$kabupaten 		= $this->kabupaten_model->detail($id_kabupaten);

		$id_provinsi 	= $kabupaten->id_provinsi;
		$provinsi 		= $this->provinsi_model->detail($id_provinsi);

		foreach($rw as $rw) {

			$context = stream_context_create(
				array(
					"http" => array(
						"header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
					)
				)
			);
			$nama_rw 		= 'rw+'.str_replace(' ', '+', $rw->rw);
			$nama_kelurahan	= str_replace(' ', '+', $kelurahan->nama_kelurahan);
			$nama_kecamatan	= str_replace(' ', '+', $kecamatan->nama_kecamatan);
			$nama_kabupaten	= str_replace(' ', '+', $kabupaten->nama_kabupaten);
			// Kode pencarian
			$kode_pencarian = strtolower($nama_rw.'+'.$nama_kelurahan.'+'.$nama_kecamatan.'+'.$nama_kabupaten);
			// echo $kode_pencarian.'<hr>';
			// rw+01+pekayon+pasar+rebo+jakarta+timur
			$koordinat 		= file_get_contents("https://nominatim.openstreetmap.org/search.php?q=$kode_pencarian&polygon_geojson=1&format=json", false, $context);

			$data = array(	'id_rw'		=> $rw->id_rw,
							'koordinat'	=> $koordinat
			);
			$this->rw_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
		}
		redirect(base_url('admin/kelurahan/listrw/'.$id_kelurahan),'refresh');
	}

	// Proses
	public function proses($id_kelurahan)
	{
		$kelurahan = $this->kelurahan_model->detail($id_kelurahan);

		if(isset($_POST['hapus'])) {
			$inp 		= $this->input;
			$id_rwnya	= $inp->post('id_rw');

   			for($i=0; $i < sizeof($id_rwnya);$i++) {
				$data = array(	'id_rw'	=> $id_rwnya[$i]);
   				$this->rw_model->delete($data);
   			}

   			$this->session->set_flashdata('sukses', 'Data telah dihapus');
   			redirect(base_url('admin/kelurahan/listrw/'.$id_kelurahan),'refresh');
   		// PROSES SETTING DRAFT
   		}
	}

	// Delete
	public function delete_rw($id_rw,$id_kelurahan)
	{
		$data = array(	'id_rw'	=> $id_rw);
   		$this->rw_model->delete($data);
   		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kelurahan/listrw/'.$id_kelurahan),'refresh');
	}
}

/* End of file Kelurahan.php */
/* Location: ./application/controllers/admin/Kelurahan.php */