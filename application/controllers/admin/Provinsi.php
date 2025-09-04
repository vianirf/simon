<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Provinsi extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('provinsi_model');
	}

	// Halaman utama
	public function index()	{
		$id_provinsi 	= 31;
		$provinsi 		= $this->provinsi_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_provinsi','Nama provinsi','required|is_unique[provinsi.nama_provinsi]',
			array(	'required'		=> 'Nama provinsi harus diisi',
					'is_unique'		=> 'Nama provinsi sudah ada. Buat Nama provinsi baru!'));

		$valid->set_rules('id_provinsi','Kode Provinsi','required',
			array(	'required'		=> 'Kode Provinsi harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Data Provinsi ('.count($provinsi).')',
						'provinsi'	=> $provinsi,
						'isi'		=> 'admin/provinsi/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_provinsi'),'dash',TRUE);

			$data = array(	'id_provinsi'	=> $i->post('id_provinsi'),
							'nama_provinsi'	=> $i->post('nama_provinsi'),
							'latitude'		=> $i->post('latitude'),
							'longitude'		=> $i->post('longitude'),
							'keterangan'	=> $i->post('keterangan'),
							'kode_provinsi'	=> $i->post('kode_provinsi'),
							'kode_highmap'	=> $i->post('kode_highmap'),
							'name_highmap'	=> $i->post('name_highmap'),
							'nomor_highmap'	=> $i->post('nomor_highmap'),
							'aktif'			=> $i->post('aktif')
						);
			$this->provinsi_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/provinsi'),'refresh');
		}
		// End proses masuk database
	}

	// Koordinat kabupaten
	public function koordinat()	{
		// $id_provinsi 	= 31;
		$provinsi 		= $this->provinsi_model->listing();

		foreach($provinsi as $provinsi) {

			$context = stream_context_create(
			    array(
			        "http" => array(
			            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
			        )
			    )
			);
			$kec 		= str_replace(' ', '+', $provinsi->nama_provinsi);
			$json_data 	= file_get_contents("https://nominatim.openstreetmap.org/search.php?q=$kec&polygon_geojson=1&format=json", false, $context);
			$data = array(	'id_provinsi'	=> $provinsi->id_provinsi,
							'json_data'		=> $json_data
						);
			$this->provinsi_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
		}
		redirect(base_url('admin/provinsi'),'refresh');
	}

	// Edit provinsi
	public function edit($id_provinsi)	{

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_provinsi','Nama provinsi','required',
			array(	'required'		=> 'Nama provinsi harus diisi'));

		$valid->set_rules('id_provinsi','Kode Provinsi','required',
			array(	'required'		=> 'Kode Provinsi harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Data Provinsi',
						'provinsi'	=> $this->provinsi_model->detail($id_provinsi),
						'isi'		=> 'admin/provinsi/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_provinsi'),'dash',TRUE);

			$data = array(	'id_provinsi'	=> $id_provinsi,
							'nama_provinsi'	=> $i->post('nama_provinsi'),
							'latitude'		=> $i->post('latitude'),
							'longitude'		=> $i->post('longitude'),
							'keterangan'	=> $i->post('keterangan'),
							'kode_provinsi'	=> $i->post('kode_provinsi'),
							'kode_highmap'	=> $i->post('kode_highmap'),
							'name_highmap'	=> $i->post('name_highmap'),
							'nomor_highmap'	=> $i->post('nomor_highmap'),
							'aktif'			=> $i->post('aktif')
						);
			$this->provinsi_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/provinsi'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_provinsi) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_provinsi'	=> $id_provinsi);
		$this->provinsi_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/provinsi'),'refresh');
	}
}

/* End of file Provinsi.php */
/* Location: ./application/controllers/admin/Provinsi.php */