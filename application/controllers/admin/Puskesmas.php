<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require('./excel/vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class Puskesmas extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kecamatan_model');
		$this->load->model('provinsi_model');
		$this->load->model('kabupaten_model');
		$this->load->model('puskesmas_model');
	}

	// Halaman utama
	public function index()	{
		$provinsi 	= $this->puskesmas_model->provinsi_all();
		$total 		= $this->puskesmas_model->total();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('id_user','User','required',
			array(	'required'	=> '%s harus diisi'));

		if($valid->run()) {
			$config['upload_path']   = './assets/upload/file/';
      		$config['allowed_types'] = 'csv|xls|xlsx';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('file_excel')) {
		// End validasi
		$data = array(	'title'		=> 'Data Puskesmas ('.$total->total.')',
						'provinsi'	=> $provinsi,
						'error'    	=> $this->upload->display_errors(),
						'isi'		=> 'admin/puskesmas/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$upload_data	= array('uploads' =>$this->upload->data());
			$file_excel 	= $upload_data['uploads']['file_name'];
	        $i 				= $this->input;

	        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
			$reader->setReadDataOnly(TRUE);
			$spreadsheet = $reader->load('./assets/upload/file/'.$file_excel);

			$worksheet = $spreadsheet->getActiveSheet();

			$i=1;
			$rows[]="";
			foreach ($worksheet->getRowIterator() as $row) {
			    $cellIterator 	= $row->getCellIterator();
			    $hasil 		  	= $cellIterator->setIterateOnlyExistingCells(FALSE); 

			    $cells = [];
			    foreach ($cellIterator as $cell) {
			        $cells[] = $cell->getValue();
			    }
			    $rows[] = $cells;

			    // EXTRAK DATA AREA
			    $urutan 			= $rows[$i][0];
			    $kode_lama 			= $rows[$i][1];
			    $kode_puskesmas 	= $rows[$i][2];
			    $nama_puskesmas		= $rows[$i][3];
			    $alamat			 	= $rows[$i][4];
				$telepon 			= $rows[$i][5];
				$kecamatan 			= strtoupper($rows[$i][6]);
				$slug_kecamatan 	= url_title($rows[$i][6],'dash',true);
				$kabupaten 			= strtoupper($rows[$i][7]);
				$slug_kabupaten 	= url_title($rows[$i][7],'dash',true);
				$provinsi 			= strtoupper($rows[$i][8]);
				$slug_provinsi 		= url_title($rows[$i][8],'dash',true);
				$jenis_puskesmas	= $rows[$i][9];
			    // END EXTRAK
			    $data = array(	'id_user'				=> $this->session->userdata('id_user'),
								'urutan'				=> $urutan,
								'kode_lama'				=> $kode_lama,
								'kode_puskesmas'		=> $kode_puskesmas,
								'nama_puskesmas'		=> $nama_puskesmas,
								'alamat'				=> $alamat,
								'telepon'				=> $telepon,
								'provinsi'				=> $provinsi,
								'slug_provinsi'			=> $slug_provinsi,
								'kabupaten'				=> $kabupaten,
								'slug_kabupaten'		=> $slug_kabupaten,
								'kecamatan'				=> $kecamatan,
								'slug_kecamatan'		=> $slug_kecamatan,
								'jenis_puskesmas'		=> $jenis_puskesmas,
								'aktif'					=> 1
			    			);
				if($i > 1) {
					$check = $this->puskesmas_model->check($kode_puskesmas);
					if(count($check) < 1) {
						$this->puskesmas_model->tambah($data);
					}else{
						$this->puskesmas_model->edit_kode_puskesmas($data);
					}
				}
			$i++;
			}
			unlink('./assets/upload/file/'.$file_excel);
	        $this->session->set_flashdata('sukses', 'Data telah diimport');
	        // redirect(base_url('admin/puskesmas'),'refresh');
		}}
		// End masuk database
		$data = array(	'title'		=> 'Data Puskesmas ('.$total->total.')',
						'provinsi'	=> $provinsi,
						'isi'		=> 'admin/puskesmas/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Halaman utama
	public function import()	{

		$data = array(	'title'		=> 'Import Data Puskesmas',
						'isi'		=> 'admin/puskesmas/import_excel');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Unggah
	public function unggah()
	{
		$config['upload_path']   = './assets/upload/file/';
        $config['allowed_types'] = '*';
        $config['overwrite'] 	 = FALSE;
        $this->load->library('upload',$config);

        if($this->upload->do_upload('userfile')){
        	$file_name 		= $this->upload->data('file_name');    
        	$token 			= $this->input->post('token_file');  
        	$upload_data    = array('uploads' =>$this->upload->data());
			$file_excel 	= $upload_data['uploads']['file_name'];
	        $i 				= $this->input;

	        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
			$reader->setReadDataOnly(TRUE);
			$spreadsheet = $reader->load('./assets/upload/file/'.$file_excel);

			$worksheet = $spreadsheet->getActiveSheet();

			$i=1;
			$rows[]="";
			foreach ($worksheet->getRowIterator() as $row) {
			    $cellIterator 	= $row->getCellIterator();
			    $hasil 		  	= $cellIterator->setIterateOnlyExistingCells(FALSE); 

			    $cells = [];
			    foreach ($cellIterator as $cell) {
			        $cells[] = $cell->getValue();
			    }
			    $rows[] = $cells;

			     // EXTRAK DATA AREA
			    $urutan 			= $rows[$i][0];
			    $kode_lama 			= $rows[$i][1];
			    $kode_puskesmas 	= $rows[$i][2];
			    $nama_puskesmas		= $rows[$i][3];
			    $alamat			 	= $rows[$i][4];
				$telepon 			= $rows[$i][5];
				$kecamatan 			= strtoupper($rows[$i][6]);
				$slug_kecamatan 	= url_title($rows[$i][6],'dash',true);
				$kabupaten 			= strtoupper($rows[$i][7]);
				$slug_kabupaten 	= url_title($rows[$i][7],'dash',true);
				$provinsi 			= strtoupper($rows[$i][8]);
				$slug_provinsi 		= url_title($rows[$i][8],'dash',true);
				$jenis_puskesmas	= $rows[$i][9];
			    // END EXTRAK
			    $data = array(	'id_user'				=> $this->session->userdata('id_user'),
								'urutan'				=> $urutan,
								'kode_lama'				=> $kode_lama,
								'kode_puskesmas'		=> $kode_puskesmas,
								'nama_puskesmas'		=> $nama_puskesmas,
								'alamat'				=> $alamat,
								'telepon'				=> $telepon,
								'provinsi'				=> $provinsi,
								'slug_provinsi'			=> $slug_provinsi,
								'kabupaten'				=> $kabupaten,
								'slug_kabupaten'		=> $slug_kabupaten,
								'kecamatan'				=> $kecamatan,
								'slug_kecamatan'		=> $slug_kecamatan,
								'jenis_puskesmas'		=> $jenis_puskesmas,
								'aktif'					=> 1
			    			);
				if($i > 1) {
					$check = $this->puskesmas_model->check($kode_puskesmas);
					if(count($check) < 1) {
						$this->puskesmas_model->tambah($data);
					}else{
						$this->puskesmas_model->edit_kode_puskesmas($data);
					}
				}
			$i++;
			}
			unlink('./assets/upload/file/'.$file_excel);
        }
	}

	// Halaman utama
	public function kelola($slug_provinsi)	{
		$puskesmas	= $this->puskesmas_model->provinsi($slug_provinsi);
		$provinsi 	= $this->puskesmas_model->detail_provinsi($slug_provinsi);

		$data = array(	'title'		=> $provinsi->provinsi.' ('.number_format($provinsi->total,'0',',','.').' Puskesmas)',
						'puskesmas'	=> $puskesmas,
						'provinsi'	=> $provinsi,
						'isi'		=> 'admin/puskesmas/list_puskesmas');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Tambah
	public function tambah($id_provinsi)
	{
		$provinsi 	= $this->provinsi_model->detail($id_provinsi);
		$kabupaten	= $this->kabupaten_model->provinsi($id_provinsi);
		$kecamatan 	= $this->kecamatan_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_puskesmas','Nama Puskesmas','required',
			array(	'required'		=> 'Nama Puskesmas harus diisi'));

		$valid->set_rules('kode_puskesmas','Kode Puskesmas','required',
			array(	'required'		=> 'Kode Puskesmas harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Tambah Data Puskesmas di Provinsi: '.$provinsi->nama_provinsi,
						'provinsi'	=> $provinsi,
						'kabupaten'	=> $kabupaten,
						'kecamatan'	=> $kecamatan,
						'isi'		=> 'admin/puskesmas/tambah');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kecamatan'),'dash',TRUE);

			$data = array(	'id_user'			=> $this->session->userdata('id_user'),
							'id_provinsi'		=> $id_provinsi,
							'id_kabupaten'		=> $i->post('id_kabupaten'),
							'id_kecamatan'		=> $i->post('id_kecamatan'),
							'kode_puskesmas'	=> $i->post('kode_puskesmas'),
							'nama_puskesmas'	=> $i->post('nama_puskesmas'),
							'telepon'			=> $i->post('telepon'),
							'email'				=> $i->post('email'),
							'alamat'			=> $i->post('alamat'),
							'keterangan'		=> $i->post('keterangan'),
							'urutan'			=> $i->post('urutan'),
							'aktif'				=> $i->post('aktif')
						);
			$this->puskesmas_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Data telah ditambah');
			redirect(base_url('admin/puskesmas/kelola/'.$id_provinsi),'refresh');
		}
		// End proses masuk database
	}

	// Edit kecamatan
	public function edit($id_puskesmas)	{
		$puskesmas 	= $this->puskesmas_model->detail($id_puskesmas);
		$id_provinsi= $puskesmas->id_provinsi;
		$provinsi 	= $this->provinsi_model->detail($id_provinsi);
		$kabupaten	= $this->kabupaten_model->provinsi($id_provinsi);
		$kecamatan 	= $this->kecamatan_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('nama_puskesmas','Nama Puskesmas','required',
			array(	'required'		=> 'Nama Puskesmas harus diisi'));

		$valid->set_rules('kode_puskesmas','Kode Puskesmas','required',
			array(	'required'		=> 'Kode Puskesmas harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi

		$data = array(	'title'		=> 'Edit Data Puskesmas: '.$puskesmas->nama_puskesmas.' di Provinsi: '.$provinsi->nama_provinsi,
						'provinsi'	=> $provinsi,
						'kabupaten'	=> $kabupaten,
						'puskesmas'	=> $puskesmas,
						'kecamatan'	=> $kecamatan,
						'isi'		=> 'admin/puskesmas/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$slug 	= url_title($i->post('nama_kecamatan'),'dash',TRUE);

			$data = array(	'id_puskesmas'		=> $id_puskesmas,
							'id_user'			=> $this->session->userdata('id_user'),
							'id_provinsi'		=> $id_provinsi,
							'id_kabupaten'		=> $i->post('id_kabupaten'),
							'id_kecamatan'		=> $i->post('id_kecamatan'),
							'kode_puskesmas'	=> $i->post('kode_puskesmas'),
							'nama_puskesmas'	=> $i->post('nama_puskesmas'),
							'telepon'			=> $i->post('telepon'),
							'email'				=> $i->post('email'),
							'alamat'			=> $i->post('alamat'),
							'keterangan'		=> $i->post('keterangan'),
							'urutan'			=> $i->post('urutan'),
							'aktif'				=> $i->post('aktif')
						);
			$this->puskesmas_model->tambah($edit);
			$this->session->set_flashdata('sukses', 'Data telah diupdate');
			redirect(base_url('admin/puskesmas/kelola/'.$id_provinsi),'refresh');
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

/* End of file Puskesmas.php */
/* Location: ./application/controllers/admin/Puskesmas.php */