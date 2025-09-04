<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require('./excel/vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class Statistik extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('statistik_model');
		$this->load->model('kategori_statistik_model');
		$this->load->model('data_statistik_model');
		$this->load->model('parameter_statistik_model');
		$this->load->model('provinsi_model');
		$this->load->model('kabupaten_model');
		$this->load->model('kecamatan_model');
		// $this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
		// $this->log_user->add_log();
	}

	// Halaman statistik
	public function index()	{
		$statistik = $this->statistik_model->listing();
		$data = array(	'title'			=> 'Statistik ('.count($statistik).')',
						'statistik'		=> $statistik,
						'isi'			=> 'admin/statistik/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Halaman statistik
	public function data_statistik($id_kategori_statistik,$id_statistik)	{
		$statistik 				= $this->statistik_model->detail($id_statistik);
		$kategori_statistik 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
		$parameter_statistik 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
		$data_statistik 		= $this->data_statistik_model->kategori_statistik_group($id_statistik,$id_kategori_statistik);
		$data_statistik_all 	= $this->data_statistik_model->kategori_statistik_all($id_statistik,$id_kategori_statistik);

		$data = array(	'title'					=> 'Data Statistik: '.$kategori_statistik->nama_kategori_statistik,
						'statistik'				=> $statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'data_statistik'		=> $data_statistik,
						'id_kategori_statistik'	=> $id_kategori_statistik,
						'parameter_statistik'	=> $parameter_statistik,
						'data_statistik_all'	=> $data_statistik_all,
						'isi'					=> 'admin/statistik/data_statistik');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Halaman statistik
	public function kategori_statistik($id_statistik,$id_kategori_statistik)	{
		$statistik 				= $this->statistik_model->detail($id_statistik);
		$kategori_statistik 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
		$parameter_statistik 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
		$data_statistik 		= $this->data_statistik_model->kategori_statistik_group($id_statistik,$id_kategori_statistik);
		$data_statistik_all 	= $this->data_statistik_model->kategori_statistik_all($id_statistik,$id_kategori_statistik);

		$data = array(	'title'					=> 'Statistik ('.count($statistik).')',
						'statistik'				=> $statistik,
						'kategori_statistik'	=> $kategori_statistik,
						'data_statistik'		=> $data_statistik,
						'id_kategori_statistik'	=> $id_kategori_statistik,
						'data_statistik_all'	=> $data_statistik_all,
						'parameter_statistik'	=> $parameter_statistik
					);
		$this->load->view('admin/statistik/data_parameter', $data, FALSE);		
	}

	// Jenis statistik
	public function jenis_statistik($jenis_statistik)	{
		$statistik = $this->statistik_model->jenis_admin($jenis_statistik);
		$data = array(	'title'			=> 'Jenis statistik: '.$jenis_statistik.' ('.count($statistik).')',
						'statistik'		=> $statistik,
						'isi'			=> 'admin/statistik/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Status statistik
	public function status_statistik($status_statistik)	{
		$statistik = $this->statistik_model->status_admin($status_statistik);
		$data = array(	'title'			=> 'Status statistik: '.$status_statistik.' ('.count($statistik).')',
						'statistik'		=> $statistik,
						'isi'			=> 'admin/statistik/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Author statistik
	public function author($id_user)	{
		$statistik 	= $this->statistik_model->author_admin($id_user);
		$user 		= $this->user_model->detail($id_user);

		$data = array(	'title'			=> 'Penulis statistik: '.$user->nama.' ('.count($statistik).')',
						'statistik'		=> $statistik,
						'isi'			=> 'admin/statistik/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Tambah statistik
	public function tambah()	{
		$this->session->set_userdata('upload_image_file_manager',true);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('judul_statistik','Judul','required|is_unique[statistik.judul_statistik]',
			array(	'required'	=> 'Judul harus diisi',
					'is_unique'	=> 'Mohon maaf, judul ini: <strong>'.
									$this->input->post('judul_statistik').
									'</strong> sudah ada. Buat judul yang baru!'));

		if($valid->run()) {
			if(!empty($_FILES['gambar']['name'])) {
			$config['upload_path']   = './assets/filemanager/userfiles/image/';
      		$config['allowed_types'] = 'gif|jpg|png|svg|jpeg';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('gambar')) {
		// End validasi

		$data = array(	'title'					=> 'Tambah Statistik',
						'error'    				=> $this->upload->display_errors(),
						'isi'					=> 'admin/statistik/tambah');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$upload_data        		= array('uploads' =>$this->upload->data());
	        // Image Editor
	        $config['image_library']  	= 'gd2';
	        $config['source_image']   	= './assets/filemanager/userfiles/image/'.$upload_data['uploads']['file_name']; 
	        $config['new_image']     	= './assets/filemanager/userfiles/image/thumbs/';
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

	        $i 		= $this->input;
	        $slug 	= url_title($i->post('judul_statistik'),'dash',TRUE);

	        $data = array(	'id_user'				=> $this->session->userdata('id_user'),
	        				'jenis_tampilan'		=> $i->post('jenis_tampilan'),
	        				'tampil_depan'			=> $i->post('tampil_depan'),
	        				'slug_statistik'		=> $slug,
	        				'judul_statistik'		=> $i->post('judul_statistik'),
	        				'periode'				=> $i->post('periode'),
	        				'tahun'					=> $i->post('tahun'),
	        				'keterangan'			=> $i->post('keterangan'),
	        				'status_statistik'		=> $i->post('status_statistik'),
	        				'gambar'				=> $upload_data['uploads']['file_name'],
	        				'keywords'				=> $i->post('keywords'),
	        				'tanggal_publish'		=> $i->post('tanggal_publish').' '.$i->post('jam_publish'),
	        				'tanggal_post'			=> date('Y-m-d H:i:s'),
	        				);
	        $this->statistik_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/statistik/data/'.$slug),'refresh');
		}}else{
			$i 		= $this->input;
	        $slug 	= url_title($i->post('judul_statistik'),'dash',TRUE);

	        $data = array(	'id_user'				=> $this->session->userdata('id_user'),
	        				'jenis_tampilan'		=> $i->post('jenis_tampilan'),
	        				'tampil_depan'			=> $i->post('tampil_depan'),
	        				'slug_statistik'		=> $slug,
	        				'judul_statistik'		=> $i->post('judul_statistik'),
	        				'periode'				=> $i->post('periode'),
	        				'tahun'					=> $i->post('tahun'),
	        				'keterangan'			=> $i->post('keterangan'),
	        				'status_statistik'		=> $i->post('status_statistik'),
	        				// 'gambar'				=> $upload_data['uploads']['file_name'],
	        				'keywords'				=> $i->post('keywords'),
	        				'tanggal_publish'		=> $i->post('tanggal_publish').' '.$i->post('jam_publish'),
	        				'tanggal_post'			=> date('Y-m-d H:i:s'),
	        				);
	        $this->statistik_model->tambah($data);
	        $this->session->set_flashdata('sukses', 'Data telah ditambah');
	        redirect(base_url('admin/statistik/data/'.$slug),'refresh');
		}}
		// End masuk database
		$data = array(	'title'			=> 'Tambah Statistik',
						'isi'			=> 'admin/statistik/tambah');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Edit statistik
	public function edit($id_statistik)	{
		$this->session->set_userdata('upload_image_file_manager',true);
		$statistik 				= $this->statistik_model->detail($id_statistik); 

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('judul_statistik','Judul','required',
			array(	'required'	=> 'Judul harus diisi'));


		if($valid->run()) {

			if(!empty($_FILES['gambar']['name'])) {

			$config['upload_path']   = './assets/filemanager/userfiles/image/';
      		$config['allowed_types'] = 'gif|jpg|png|svg|jpeg';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('gambar')) {
		// End validasi

		$data = array(	'title'					=> 'Edit Statistik',
						'statistik'				=> $statistik,
						'error'    				=> $this->upload->display_errors(),
						'isi'					=> 'admin/statistik/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		// Masuk database
		}else{
			$upload_data        		= array('uploads' =>$this->upload->data());
	        // Image Editor
	        $config['image_library']  	= 'gd2';
	        $config['source_image']   	= './assets/filemanager/userfiles/image/'.$upload_data['uploads']['file_name']; 
	        $config['new_image']     	= './assets/filemanager/userfiles/image/thumbs/';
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

	        //Hapus gambar
	        if($statistik->gambar != "") {
	        	unlink('./assets/filemanager/userfiles/image/'.$statistik->gambar);
				unlink('./assets/filemanager/userfiles/image/thumbs/'.$statistik->gambar);
	        }
	        // End hapus

	        $i 		= $this->input;
	        $slug 	= url_title($i->post('judul_statistik'),'dash',TRUE);

	        $data = array(	'id_statistik'			=> $id_statistik,
	        				'id_user'				=> $this->session->userdata('id_user'),
	        				'jenis_tampilan'		=> $i->post('jenis_tampilan'),
	        				'tampil_depan'			=> $i->post('tampil_depan'),
	        				'slug_statistik'		=> $slug,
	        				'judul_statistik'		=> $i->post('judul_statistik'),
	        				'periode'				=> $i->post('periode'),
	        				'tahun'					=> $i->post('tahun'),
	        				'keterangan'			=> $i->post('keterangan'),
	        				'status_statistik'		=> $i->post('status_statistik'),
	        				'gambar'				=> $upload_data['uploads']['file_name'],
	        				'keywords'				=> $i->post('keywords'),
	        				'tanggal_publish'		=> $i->post('tanggal_publish').' '.$i->post('jam_publish'),	        				
	        			);
	        $this->statistik_model->edit($data);
	        $this->session->set_flashdata('sukses', 'Data telah diedit');
	        redirect(base_url('admin/statistik'),'refresh');
		}}else{
			$i 		= $this->input;
	        $slug 	= url_title($i->post('judul_statistik'),'dash',TRUE);

	        $data = array(	'id_statistik'			=> $id_statistik,
	        				'id_user'				=> $this->session->userdata('id_user'),
	        				'jenis_tampilan'		=> $i->post('jenis_tampilan'),
	        				'tampil_depan'			=> $i->post('tampil_depan'),
	        				'slug_statistik'		=> $slug,
	        				'judul_statistik'		=> $i->post('judul_statistik'),
	        				'periode'				=> $i->post('periode'),
	        				'tahun'					=> $i->post('tahun'),
	        				'keterangan'			=> $i->post('keterangan'),
	        				'status_statistik'		=> $i->post('status_statistik'),
	        				// 'gambar'				=> $upload_data['uploads']['file_name'],
	        				'keywords'				=> $i->post('keywords'),
	        				'tanggal_publish'		=> $i->post('tanggal_publish').' '.$i->post('jam_publish'),	 
	        				);
	        $this->statistik_model->edit($data);
	        $this->session->set_flashdata('sukses', 'Data telah diedit');
	        redirect(base_url('admin/statistik'),'refresh');
		}}
		// End masuk database
		$data = array(	'title'					=> 'Edit Statistik',
						'statistik'				=> $statistik,
						'isi'					=> 'admin/statistik/edit');
		$this->load->view('admin/layout/wrapper', $data, FALSE);		
	}

	// Data
	public function import($slug_statistik) {
		$statistik 			= $this->statistik_model->read($slug_statistik);
		$id_statistik 		= $statistik->id_statistik;
		$kategori_statistik = $this->kategori_statistik_model->listing();
		$id_provinsi 		= '31';
		$prov 				= $this->provinsi_model->detail($id_provinsi);
		$kab 				= $this->kabupaten_model->provinsi($id_provinsi);
		$kec 				= $this->kecamatan_model->provinsi($id_provinsi);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('id_statistik','Data Statistik','required',
			array(	'required'	=> '%s harus diisi'));

		if($valid->run()) {
			$config['upload_path']   = './assets/upload/file/';
      		$config['allowed_types'] = 'csv|xls|xlsx';
      		$config['max_size']      = '12000'; // KB  
			$this->load->library('upload', $config);
      		if(! $this->upload->do_upload('file_excel')) {
		// End validasi

		$data = array(	'title'				=> 'Import data statistik: '.$statistik->judul_statistik,
						'statistik'			=> $statistik,
						'kategori_statistik'=> $kategori_statistik,
						'prov'				=> $prov,
						'kab'				=> $kab,
						'kec'				=> $kec,
						'error'				=> $this->upload->display_errors(),
						'isi'				=> 'admin/statistik/import');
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
				$id_kategori_statistik 	= $this->input->post('id_kategori_statistik');
				$parameter_statistik 	= $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);

			    $cellIterator 	= $row->getCellIterator();
			    $hasil 		  	= $cellIterator->setIterateOnlyExistingCells(FALSE); 

			    $cells = [];
			    foreach ($cellIterator as $cell) {
			        $cells[] = $cell->getValue();
			    }
			    $rows[] = $cells;

			    // EXTRAK DATA AREA
			    $provinsi 		= $rows[$i][0];
			    $kabupaten 		= strtoupper($rows[$i][1]);
			    $kecamatan 		= strtoupper($rows[$i][2]);
			    $kelurahan 		= strtoupper($rows[$i][3]);
			    $tahun 			= $rows[$i][4];
			    $sumber_data 	= $rows[$i][5];
			    $kolom 			= 6;
			    foreach($parameter_statistik as $parameter_statistik) {
			    	$id_parameter_statistik 	= $parameter_statistik->id_parameter_statistik;
				    $nilai						= $rows[$i][$kolom];
				    if($nilai=="") {
				    	$nilainya = 0;
				    }else{
				    	$nilainya = $nilai;
				    }
				    // Get id
				    $id_kategori_statistik 		= $this->input->post('id_kategori_statistik');
				    $kategori_statistik_detail 	= $this->kategori_statistik_model->detail($id_kategori_statistik);
				    $id_blok_data 				= $kategori_statistik_detail->id_blok_data;
				    // end get id
				    $data = array(	'id_user'					=> $this->session->userdata('id_user'),
									'id_statistik'				=> $id_statistik,
									'id_kategori_statistik'		=> $this->input->post('id_kategori_statistik'),
									'id_blok_data'				=> $id_blok_data,
									'id_parameter_statistik'	=> $id_parameter_statistik,
									'provinsi'					=> $provinsi,
									'kabupaten'					=> $kabupaten,
									'kecamatan'					=> $kecamatan,
									'kelurahan'					=> $kelurahan,
									'sumber_data'				=> $sumber_data,
									'tahun'						=> $tahun,
									'nilai'						=> $nilainya,
				    			);
						if($i > 2) {
							$check = $this->data_statistik_model->check($provinsi,$kabupaten,$kecamatan,$kelurahan,$tahun,$sumber_data,$nilainya,$id_kategori_statistik,$id_statistik,$id_parameter_statistik);
							if($check) {
								
							}else{
								$this->data_statistik_model->tambah($data);
							}
						}
				$kolom++;
				}
			$i++;
			}
			unlink('./assets/upload/file/'.$file_excel);
	        $this->session->set_flashdata('sukses', 'Data telah diimport');
	        redirect(base_url('admin/statistik/data_statistik/'.$id_kategori_statistik.'/'.$id_statistik),'refresh');
		}}
		// End masuk database
		$data = array(	'title'				=> 'Import data statistik: '.$statistik->judul_statistik,
						'statistik'			=> $statistik,
						'kategori_statistik'=> $kategori_statistik,
						'prov'				=> $prov,
						'kab'				=> $kab,
						'kec'				=> $kec,
						'isi'				=> 'admin/statistik/import');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Data
	public function data($slug_statistik) {
		$statistik 			= $this->statistik_model->read($slug_statistik);
		$id_statistik 		= $statistik->id_statistik;
		$kategori_statistik	= $this->data_statistik_model->kategori_statistik($id_statistik);

		$data = array(	'title'				=> 'Kelola data statistik: '.$statistik->judul_statistik,
						'kategori_statistik'=> $kategori_statistik,
						'statistik'			=> $statistik,
						'isi'				=> 'admin/statistik/data_list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Edit all data
	public function edit_all_data($id_statistik) {
		$data_statistik 	= $this->data_statistik_model->statistik($id_statistik);
		$statistik 			= $this->statistik_model->detail($id_statistik);
		$slug_statistik 	= $statistik->slug_statistik;

		$i=1;
		foreach($data_statistik as $data_statistik) {
			$judul 		= $this->input->post('judul_'.$i);
			$nilai 		= $this->input->post('nilai_'.$i);
			$keterangan = $this->input->post('keterangan_'.$i);
			$urutan 	= $this->input->post('urutan_'.$i);

			$data = array(	'id_data_statistik'			=> $data_statistik->id_data_statistik,
							'id_statistik'				=> $id_statistik,
							'judul'						=> $judul,
							'nilai'						=> $nilai,
							'keterangan'				=> $keterangan,
							'urutan'					=> $urutan
						);
			// echo $nilai;
			$this->data_statistik_model->edit($data);
		$i++; 
		}
		$this->session->set_flashdata('sukses', 'Data telah diupdate');
		redirect(base_url('admin/statistik/data/'.$slug_statistik),'refresh');
	}

	// Edit Data
	public function edit_data($id_data_statistik) {
		$data_statistik 	= $this->data_statistik_model->detail($id_data_statistik);
		$id_statistik 		= $data_statistik->id_statistik;
		$statistik 			= $this->statistik_model->detail($id_statistik);
		$slug_statistik 	= $statistik->slug_statistik;

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('judul','Judul','required',
			array(	'required'		=> 'Judul harus diisi'));

		$valid->set_rules('nilai','Nilai','required',
			array(	'required'		=> 'Nilai harus diisi'));

		if($valid->run()===FALSE) {
		// End validasi
			$this->session->set_flashdata('sukses', 'Isi data dengan benar');
			redirect(base_url('admin/statistik/data/'.$slug_statistik),'refresh');
		// Proses masuk ke database
		}else{
			$i 	= $this->input;
			$data = array(	'id_data_statistik'			=> $id_data_statistik,
							'id_statistik'				=> $id_statistik,
							'judul'						=> $i->post('judul'),
							'nilai'						=> $i->post('nilai'),
							'keterangan'				=> $i->post('keterangan'),
							'urutan'					=> $i->post('urutan')
						);
			$this->data_statistik_model->edit($data);
			$this->session->set_flashdata('sukses', 'Data telah diupdate');
			redirect(base_url('admin/statistik/data/'.$slug_statistik),'refresh');
		}
		// End proses masuk database
	}

	// Delete data
	public function delete_data($id_data_statistik) {
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();

		$data_statistik 	= $this->data_statistik_model->detail($id_data_statistik);
		$id_statistik 		= $data_statistik->id_statistik;
		$statistik 			= $this->statistik_model->detail($id_statistik);
		$slug_statistik 	= $statistik->slug_statistik;

		$data = array('id_data_statistik'	=> $id_data_statistik);
		$this->data_statistik_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data telah dihapus');
		redirect(base_url('admin/statistik/data/'.$slug_statistik),'refresh');
	}

	// Delete all
	public function delete_all($id_statistik,$id_kategori_statistik)
	{
		$data = array(	'id_statistik'			=> $id_statistik,
						'id_kategori_statistik'	=> $id_kategori_statistik);
		$this->data_statistik_model->delete_all($data);
	    $this->session->set_flashdata('sukses', 'Data telah dihapus');
	    redirect(base_url('admin/statistik/data_statistik/'.$id_kategori_statistik.'/'.$id_statistik),'refresh');
	}


	// Delete
	public function delete($id_statistik) 
	{
		// Proteksi proses delete harus login
		$this->simple_login->cek_login();
		$statistik = $this->statistik_model->detail($id_statistik);
		// Proses hapus gambar
		if($statistik->gambar != "") {
			unlink('./assets/filemanager/userfiles/image/'.$statistik->gambar);
			unlink('./assets/filemanager/userfiles/image/thumbs/'.$statistik->gambar);
		}
		// End hapus gambar
		$data = array('id_statistik'	=> $id_statistik);
		$this->statistik_model->delete($data);
		$this->data_statistik_model->delete_data($data);
	    $this->session->set_flashdata('sukses', 'Data telah dihapus');
	    redirect(base_url('admin/statistik'),'refresh');
	}
}

/* End of file Statistik.php */
/* Location: ./application/controllers/admin/Statistik.php */