<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kecamatan extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kecamatan_model');
		$this->load->model('provinsi_model');
		$this->load->model('kabupaten_model');
	}

	// Halaman utama
	public function index()	{
		$id_provinsi 	= 31;
		$kecamatan 	= $this->kecamatan_model->kabupaten(3172);
		$provinsi 	= $this->provinsi_model->provinsi($id_provinsi);
		$kabupaten 	= $this->kabupaten_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kecamatan','Nama kecamatan','required|is_unique[kecamatan.nama_kecamatan]',
			array(	'required'		=> 'Nama kecamatan harus diisi',
					'is_unique'		=> 'Nama kecamatan sudah ada. Buat Nama kecamatan baru!'));

		$valid->set_rules('id_kecamatan','Kode Kecamatan','required',
			array(	'required'		=> 'Kode Kecamatan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Data Kecamatan ('.count($kecamatan).')',
						'kecamatan'	=> $kecamatan,
						'provinsi'	=> $provinsi,
						'kabupaten'	=> $kabupaten,
						'isi'		=> 'admin/kecamatan/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kecamatan'),'dash',TRUE);

			$data = array(	'id_kecamatan'		=> $i->post('id_kecamatan'),
							'id_kabupaten'		=> $i->post('id_kabupaten'),
							'nama_kecamatan'	=> $i->post('nama_kecamatan'),
							'aktif'				=> $i->post('aktif')
						);
			$this->kecamatan_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/kecamatan'),'refresh');
		}
		// End proses masuk database
	}

	// Koordinat kabupaten
	public function koordinat()	{
		$id_provinsi 	= 31;
		$kabupaten 		= $this->kabupaten_model->detail(3172);
		$kecamatan 		= $this->kecamatan_model->kabupaten(3172);

		foreach($kecamatan as $kecamatan) {

			$context = stream_context_create(
			    array(
			        "http" => array(
			            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
			        )
			    )
			);
			$kec 		= str_replace(' ', '+', $kecamatan->nama_kecamatan).'+'.str_replace(' ', '+', $kabupaten->nama_kabupaten);
			$json_data 	= file_get_contents("https://nominatim.openstreetmap.org/search.php?q=$kec&polygon_geojson=1&format=json", false, $context);
			$data = array(	'id_kecamatan'	=> $kecamatan->id_kecamatan,
							'json_data'		=> $json_data
						);
			$this->kecamatan_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
		}
		redirect(base_url('admin/kecamatan'),'refresh');
	}

	// Edit kecamatan
	public function edit($id_kecamatan)	{
		$provinsi 	= $this->provinsi_model->listing();
		$kecamatan 	= $this->kecamatan_model->detail($id_kecamatan);
		$kabupaten 	= $this->kabupaten_model->listing();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kecamatan','Nama kecamatan','required',
			array(	'required'		=> 'Nama kecamatan harus diisi'));

		$valid->set_rules('id_kecamatan','Kode Kecamatan','required',
			array(	'required'		=> 'Kode Kecamatan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Data Kecamatan',
						'kecamatan'	=> $kecamatan,
						'provinsi'	=> $provinsi,
						'kabupaten'	=> $kabupaten,
						'isi'		=> 'admin/kecamatan/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kecamatan'),'dash',TRUE);

			$data = array(	'id_kecamatan'		=> $id_kecamatan,
							'nama_kecamatan'	=> $i->post('nama_kecamatan'),
							'latitude'			=> $i->post('latitude'),
							'longitude'			=> $i->post('longitude'),
							'keterangan'		=> $i->post('keterangan')
						);
			$this->kecamatan_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/kecamatan'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete($id_kecamatan) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_kecamatan'	=> $id_kecamatan);
		$this->kecamatan_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kecamatan'),'refresh');
	}
}

/* End of file Kecamatan.php */
/* Location: ./application/controllers/admin/Kecamatan.php */