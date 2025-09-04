<?php
defined('BASEPATH') OR exit('No direct script access allowed');


require('./excel/vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class Kategori_statistik extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kategori_statistik_model');
		$this->load->model('parameter_statistik_model');
		$this->load->model('provinsi_model');
		$this->load->model('kabupaten_model');
		$this->load->model('kecamatan_model');
		$this->load->model('blok_data_model');
	}

	// Halaman utama
	public function index()	{
		$blok_data = $this->blok_data_model->listing();
		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kategori_statistik','Nama kategori_statistik','required|is_unique[kategori_statistik.nama_kategori_statistik]',
			array(	'required'		=> 'Nama kategori statistik harus diisi',
					'is_unique'		=> 'Nama kategori statistik sudah ada. Buat Nama kategori statistik baru!'));


		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'					=> 'Kategori statistik',
						'kategori_statistik'	=> $this->kategori_statistik_model->listing(),
						'blok_data'				=> $blok_data,
						'isi'					=> 'admin/kategori_statistik/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kategori_statistik'),'dash',TRUE);

			$data = array(	'id_user'					=> $this->session->userdata('id_user'),
							'id_blok_data'				=> $i->post('id_blok_data'),
							'slug_kategori_statistik'	=> $slug,
							'nama_kategori_statistik'	=> $i->post('nama_kategori_statistik'),
							'keterangan'				=> $i->post('keterangan'),
							'urutan'					=> $i->post('urutan')
						);
			$this->kategori_statistik_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/kategori_statistik'),'refresh');
		}
		// End proses masuk database
	}

	// Main page
	public function unduh2($id_kategori_statistik)
	{
		
		$site 					= $this->konfigurasi_model->listing();
		$kategori_statistik 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
		$parameter_statistik 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
		$parameter_statistik2 	= $parameter_statistik;
		$provinsi 				= $this->provinsi_model->listing();
	}

	// Tes
	public function ok()
	{
		$id_provinsi 			= '31';
		$provinsi 				= $this->provinsi_model->kelurahan($id_provinsi);
		// print_r($provinsi);
		// echo count($provinsi);
		foreach($provinsi as $provinsi)
		{
			echo $provinsi->nama_kelurahan.'-'.$provinsi->id_kecamatan.'-'.$provinsi->nama_kecamatan.'<hr>';
		}
	}

	// Main page
	public function unduh($id_kategori_statistik)
	{
		
		$site 					= $this->konfigurasi_model->listing();
		$kategori_statistik 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
		$parameter_statistik 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
		$parameter_statistik2 	= $parameter_statistik;
		$id_provinsi 			= '31';
		$provinsi 				= $this->provinsi_model->kelurahan($id_provinsi);
		// print_r($provinsi);

		$data = array(	'title'						=> 'Kelola Gelombang: '.
														strtoupper($kategori_statistik->nama_kategori_statistik),
						'kategori_statistik'		=> $kategori_statistik,
						'site'						=> $site,
						'parameter_statistik'		=> $parameter_statistik,
						'provinsi'					=> $provinsi
					);


		// Create new Spreadsheet object
		$spreadsheet = new Spreadsheet();

		// Set document properties
		$spreadsheet->getProperties()->setCreator($this->session->userdata('username'))
		    ->setLastModifiedBy($this->session->userdata('username'))
		    ->setTitle('Office 2007 XLSX Test Document')
		    ->setSubject('Office 2007 XLSX Test Document')
		    ->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
		    ->setKeywords('office 2007 openxml php')
		    ->setCategory('Test result file');

		// Add some data
		$spreadsheet->setActiveSheetIndex(0)
		    ->setCellValue('A1', $kategori_statistik->nama_kategori_statistik)
		      ;
		

		$spreadsheet->setActiveSheetIndex(0)
		    ->setCellValue('A2', 'PROVINSI')
		    ->setCellValue('B2', 'KABUPATEN')
		    ->setCellValue('C2', 'KECAMATAN')
		    ->setCellValue('D2', 'KELURAHAN')
		    ->setCellValue('E2', 'TAHUN')
		    ->setCellValue('F2', 'SUMBER');
		    // foreach($parameter_statistik as $parameter_statistik) {
		    // 	 ->setCellValue('D2', 'SUMBER')
		    // }
		 ;


		 $huruf = 'G';
		 foreach($parameter_statistik as $parameter_statistik) {
		    $spreadsheet->setActiveSheetIndex(0)
		    ->setCellValue($huruf.'2',strtoupper($parameter_statistik->nama_parameter_statistik))
		 	;
		  $huruf++;
		  }


		// Miscellaneous glyphs, UTF-8
		$i=3; foreach($provinsi as $provinsi) {
			$id_kecamatan 	= $provinsi->id_kecamatan;
			$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
			$id_kabupaten 	= $kecamatan->id_kabupaten;
			$kabupaten 		= $this->kabupaten_model->detail($id_kabupaten);
			$id_provinsi 	= $kabupaten->id_provinsi;
			$detail_provinsi= $this->provinsi_model->detail($id_provinsi);

			$spreadsheet->setActiveSheetIndex(0)
			    ->setCellValue('A'.$i, $detail_provinsi->nama_provinsi)
			    ->setCellValue('B'.$i, $kabupaten->nama_kabupaten)
			    ->setCellValue('C'.$i, $kecamatan->nama_kecamatan)
			    ->setCellValue('D'.$i, $provinsi->nama_kelurahan)
			    ->setCellValue('E'.$i, date('Y'))
			    ->setCellValue('F'.$i, 'UNIVERSITAS INDONESIA')
			    ;
			$i++;
		}

		// Rename worksheet
		$spreadsheet->getActiveSheet()->setTitle('Report Excel '.date('d-m-Y H'));

		// Set active sheet index to the first sheet, so Excel opens this as the first sheet
		$spreadsheet->setActiveSheetIndex(0);

		// Redirect output to a client’s web browser (Xlsx)
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename=" Template Data '.$kategori_statistik->nama_kategori_statistik.'".xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');

		// If you're serving to IE over SSL, then the following may be needed
		header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
		header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header('Pragma: public'); // HTTP/1.0

		$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
		$writer->save('php://output');
		exit;
	}

	// Parameter
	public function parameter($id_kategori_statistik)
	{
		$kategori_statistik 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
		$parameter_statistik 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_parameter_statistik','Nama parameter statistik','required',
			array(	'required'		=> 'Nama kategori parameter harus diisi'));

		$valid->set_rules('urutan','Urutan parameter statistik','required',
			array(	'required'		=> 'Nama parameter statistik harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'					=> 'Parameter: '.$kategori_statistik->nama_kategori_statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'parameter_statistik'	=> $parameter_statistik,
						'isi'					=> 'admin/kategori_statistik/parameter');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	'id_kategori_statistik'		=> $id_kategori_statistik,
							'id_user'					=> $this->session->userdata('id_user'),
							'nama_parameter_statistik'	=> $i->post('nama_parameter_statistik'),
							'keterangan'				=> $i->post('keterangan'),
							'urutan'					=> $i->post('urutan')
						);
			$this->parameter_statistik_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/kategori_statistik/parameter/'.$id_kategori_statistik),'refresh');
		}
		// End proses masuk database
	}

	// Parameter
	public function edit_parameter($id_parameter_statistik)
	{
		$parameter_statistik 	= $this->parameter_statistik_model->detail($id_parameter_statistik);
		$id_kategori_statistik 	= $parameter_statistik->id_kategori_statistik;
		$kategori_statistik 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
		

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_parameter_statistik','Nama parameter statistik','required',
			array(	'required'		=> 'Nama kategori parameter harus diisi'));

		$valid->set_rules('urutan','Urutan parameter statistik','required',
			array(	'required'		=> 'Nama parameter statistik harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'					=> 'Parameter: '.$parameter_statistik->nama_parameter_statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'parameter_statistik'	=> $parameter_statistik,
						'isi'					=> 'admin/kategori_statistik/edit_parameter');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	'id_parameter_statistik'	=> $id_parameter_statistik,
							'id_kategori_statistik'		=> $id_kategori_statistik,
							'id_user'					=> $this->session->userdata('id_user'),
							'nama_parameter_statistik'	=> $i->post('nama_parameter_statistik'),
							'keterangan'				=> $i->post('keterangan'),
							'urutan'					=> $i->post('urutan')
						);
			$this->parameter_statistik_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/kategori_statistik/parameter/'.$id_kategori_statistik),'refresh');
		}
		// End proses masuk database
	}

	// Edit kategori_statistik
	public function edit($id_kategori_statistik)	{
		$blok_data = $this->blok_data_model->listing();
		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_kategori_statistik','Nama kategori_statistik','required',
			array(	'required'		=> 'Nama kategori_statistik harus diisi'));

		$valid->set_rules('urutan','Urutan','required',
			array(	'required'		=> 'Urutan harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'					=> 'Edit Kategori_statistik',
						'kategori_statistik'	=> $this->kategori_statistik_model->detail($id_kategori_statistik),
						'blok_data'				=> $blok_data,
						'isi'					=> 'admin/kategori_statistik/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kategori_statistik'),'dash',TRUE);

			$data = array(	'id_kategori_statistik'		=> $id_kategori_statistik,
							'id_user'					=> $this->session->userdata('id_user'),
							'id_blok_data'				=> $i->post('id_blok_data'),
							'slug_kategori_statistik'	=> $slug,
							'nama_kategori_statistik'	=> $i->post('nama_kategori_statistik'),
							'keterangan'				=> $i->post('keterangan'),
							'urutan'					=> $i->post('urutan')
						);
			$this->kategori_statistik_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diedit');
			redirect(base_url('admin/kategori_statistik'),'refresh');
		}
		// End proses masuk database
	}

	// Delete user
	public function delete_parameter($id_parameter_statistik,$id_kategori_statistik) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_parameter_statistik'	=> $id_parameter_statistik);
		$this->parameter_statistik_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kategori_statistik/parameter/'.$id_kategori_statistik),'refresh');
	}

	// Delete user
	public function delete($id_kategori_statistik) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data = array('id_kategori_statistik'	=> $id_kategori_statistik);
		$this->kategori_statistik_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/kategori_statistik'),'refresh');
	}
}

/* End of file Kategori_statistik.php */
/* Location: ./application/controllers/admin/Kategori_statistik.php */