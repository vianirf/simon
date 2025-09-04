<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Fasilitas import excel
require('./excel/vendor/autoload.php');
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class Iks extends CI_Controller {

	// load model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('provinsi_model');
		$this->load->model('kabupaten_model');
		$this->load->model('kecamatan_model');
		$this->load->model('kelurahan_model');
		$this->load->model('rw_model');
		$this->load->model('iks_model');
	}

	// Halaman utama IKS
	public function index()
	{
		$iks 	= $this->iks_model->listing();

		$data = array(	'title'		=> 'Data IKS',
						'iks'		=> $iks,
						'isi'		=> 'admin/iks/list'
						);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Import data IKS
	public function import()
	{
		$kelurahan 	= $this->kelurahan_model->listing();
		$rw 		= $this->rw_model->list_rw();

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('id_kelurahan','Kelurahan','required',
			array(	'required'	=> '%s harus diisi'));

		if($valid->run()) {
			$config['upload_path']   = './assets/upload/file/';
      		$config['allowed_types'] = 'csv|xls|xlsx';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('gambar')) {
		// End validasi

		$data = array(	'title'		=> 'Import Data IKS',
						'kelurahan'	=> $kelurahan,
						'rw'		=> $rw,
						'error'		=> $this->upload->display_errors(),
						'isi'		=> 'admin/iks/import'
						);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$upload_data	= array('uploads' =>$this->upload->data());
			$file_excel 	= $upload_data['uploads']['file_name'];
	        $inp 			= $this->input;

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

			    // AMBIL DATA DARI EXCEL
			    $rw 			= $rows[$i][1];
			    $kb 			= str_replace('%','',$rows[$i][2]);
			    $persalinan 	= str_replace('%','',$rows[$i][3]);
			    $imunisasi 		= str_replace('%','',$rows[$i][4]);
			    $asi 			= str_replace('%','',$rows[$i][5]);
			    $pertumbuhan 	= str_replace('%','',$rows[$i][6]);
			    $tb 			= str_replace('%','',$rows[$i][7]);
			    $hipertensi 	= str_replace('%','',$rows[$i][8]);
			    $gangguan_jiwa 	= str_replace('%','',$rows[$i][9]);
			    $merokok 		= str_replace('%','',$rows[$i][10]);
			    $jkn 			= str_replace('%','',$rows[$i][11]);
			    $air_bersih 	= str_replace('%','',$rows[$i][12]);
			    $jamban 		= str_replace('%','',$rows[$i][13]);
			    $iks 			= str_replace('%','',$rows[$i][14]);
			    // END AMBIL DATA
			    // Ambil data dari input
			    $id_kelurahan 	= $inp->post('id_kelurahan');
			    // Ambil kecamatan
			    $kelurahan 		= $this->kelurahan_model->detail($id_kelurahan);
			    $id_kecamatan 	= $kelurahan->id_kecamatan;
			    $kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
			    $id_kabupaten 	= $kecamatan->id_kabupaten;
			    $kabupaten 		= $this->kabupaten_model->detail($id_kabupaten);
			    $id_provinsi 	= $kabupaten->id_provinsi;
			    // Ambil data
			    $tahun 			= $inp->post('tahun');
			    $bulan 			= $inp->post('bulan');
			    // End ambil data
			    // Setting RW
			    if(strlen($rw) < 2) {
			    	$rwnya = '0'.$rw;
			    }else{
			    	$rwnya = $rw;
			    }
			    // End rw
			   

			    if($i>3) {
			    	// $kbnya = $kb*100;
			    	// echo $kbnya.'<br>';
			    	// Kalikan 100 nilainya
				    $kbnya 			= $kb*100;
				    $persalinannya 	= $persalinan*100;
				    $imunisasinya 	= $imunisasi*100;
				    $asinya 		= $asi*100;
				    $pertumbuhannya = $pertumbuhan*100;
				    $tbnya 			= $tb*100;
				    $hipertensinya 	= $hipertensi*100;
				    $gangguan_jiwanya = $gangguan_jiwa*100;
				    $merokoknya 	= $merokok*100;
				    $jknnya 		= $jkn*100;
				    $air_bersihnya 	= $air_bersih*100;
				    $jambannya 		= $jamban*100;
				    // End kalikan 100
			    	$data = array(	'id_user'		=> $this->session->userdata('id_user'),
			    					'id_provinsi'	=> $id_provinsi,
			    					'id_kabupaten'	=> $id_kabupaten,
			    					'id_kecamatan'	=> $id_kecamatan,
			    					'id_kelurahan'	=> $id_kelurahan,
			    					'rw'			=> $rwnya,
			    					'tahun'			=> $tahun,
			    					'bulan'			=> $bulan,
			    					'kb'			=> $kbnya,
			    					'persalinan'	=> $persalinannya,
			    					'imunisasi'		=> $imunisasinya,
			    					'asi'			=> $asinya,
			    					'pertumbuhan'	=> $pertumbuhannya,
			    					'tb'			=> $tbnya,
			    					'hipertensi'	=> $hipertensinya,
			    					'gangguan_jiwa'	=> $gangguan_jiwanya,
			    					'merokok'		=> $merokoknya,
			    					'jkn'			=> $jknnya,
			    					'air_bersih'	=> $air_bersihnya,
			    					'jamban'		=> $jambannya,
			    					'iks'			=> $iks
			    				);
			    	$this->iks_model->tambah($data);
			    }		    
			$i++;
			}
			unlink('./assets/upload/file/'.$file_excel);
	        $this->session->set_flashdata('sukses', 'Data telah diimport');
	        redirect(base_url('admin/iks'),'refresh');
		}}
		// End masuk database
		$data = array(	'title'		=> 'Import Data IKS',
						'kelurahan'	=> $kelurahan,
						'rw'		=> $rw,
						'isi'		=> 'admin/iks/import'
						);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Delete
	public function delete_iks($id_iks)
	{
		$data = array(	'id_iks'	=> $id_iks);
   		$this->iks_model->delete($data);
   		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/iks/'),'refresh');
	}

}

/* End of file Iks.php */
/* Location: ./application/controllers/admin/Iks.php */