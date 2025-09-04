<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kabupaten extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kabupaten_model');
		$this->load->model('provinsi_model');
	}

	// Halaman utama
	public function index()	{
		$id_provinsi 	= 31;
		$kabupaten 		= $this->kabupaten_model->provinsi($id_provinsi);
		$provinsi 		= $this->provinsi_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kabupaten','Nama kabupaten','required|is_unique[kabupaten.nama_kabupaten]',
			array(	'required'		=> 'Nama kabupaten harus diisi',
					'is_unique'		=> 'Nama kabupaten sudah ada. Buat Nama kabupaten baru!'));

		$valid->set_rules('id_kabupaten','Kode Kabupaten','required',
			array(	'required'		=> 'Kode Kabupaten harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Data Kabupaten ('.count($kabupaten).')',
						'kabupaten'	=> $kabupaten,
						'provinsi'	=> $provinsi,
						'isi'		=> 'admin/kabupaten/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kabupaten'),'dash',TRUE);

			$data = array(	'id_kabupaten'		=> $i->post('id_kabupaten'),
							'id_provinsi'		=> $i->post('id_provinsi'),
							'nama_kabupaten'	=> $i->post('nama_kabupaten'),
							'aktif'				=> $i->post('aktif')
						);
			$this->kabupaten_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/kabupaten'),'refresh');
		}
		// End proses masuk database
	}

	// Edit kabupaten
	public function edit($id_kabupaten)	{
		$provinsi 	= $this->provinsi_model->listing();
		$kabupaten 	= $this->kabupaten_model->detail($id_kabupaten);
		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kabupaten','Nama kabupaten','required',
			array(	'required'		=> 'Nama kabupaten harus diisi'));

		$valid->set_rules('id_kabupaten','Kode Kabupaten','required',
			array(	'required'		=> 'Kode Kabupaten harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Data Kabupaten',
						'kabupaten'	=> $kabupaten,
						'provinsi'	=> $provinsi,
						'isi'		=> 'admin/kabupaten/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kabupaten'),'dash',TRUE);

			$data = array(	'id_kabupaten'		=> $id_kabupaten,
							'id_provinsi'		=> $i->post('id_provinsi'),
							'nama_kabupaten'	=> $i->post('nama_kabupaten'),
							'aktif'				=> $i->post('aktif'),
							'latitude'			=> $i->post('latitude'),
							'longitude'			=> $i->post('longitude'),
							'keterangan'		=> $i->post('keterangan'),
						);
			$this->kabupaten_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/kabupaten'),'refresh');
		}
		// End proses masuk database
	}

	// Koordinat kabupaten
	public function koordinat()	{
		$id_provinsi 	= 31;
		$kabupaten 		= $this->kabupaten_model->provinsi($id_provinsi);
		$provinsi 		= $this->provinsi_model->provinsi($id_provinsi);
		foreach($kabupaten as $kabupaten) {

			$context = stream_context_create(
			    array(
			        "http" => array(
			            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
			        )
			    )
			);
			$kab 		= str_replace(' ', '+', $kabupaten->nama_kabupaten);
			$json_data 	= file_get_contents("https://nominatim.openstreetmap.org/search.php?q=$kab&polygon_geojson=1&format=json", false, $context);
			$data = array(	'id_kabupaten'		=> $kabupaten->id_kabupaten,
							'json_data'			=> $json_data
						);
			$this->kabupaten_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
		}
		redirect(base_url('admin/kabupaten'),'refresh');
	}

	// Delete user
	public function delete($id_kabupaten) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_kabupaten'	=> $id_kabupaten);
		$this->kabupaten_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kabupaten'),'refresh');
	}
}

/* End of file Kabupaten.php */
/* Location: ./application/controllers/admin/Kabupaten.php */