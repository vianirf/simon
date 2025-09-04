<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import_api extends CI_Controller {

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
		$this->load->model('iks_kelurahan_model');
		$this->load->model('iks_kecamatan_model');
	}

	// Import IKS
	public function index()
	{
		$data = array(	'title'		=> 'Import data IKS',
			'isi'		=> 'admin/import_api/list'
		);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Import
	public function import()
	{
		// Setting periode
		$tahun 	= date('Y');
		$bulan 	= date('m');

		$data_iks 	= file_get_contents(base_url('api/kelurahan/empat'));
		// echo $data_iks['i1'];
		$iks 		= json_decode($data_iks,true);
		$iks_hasil 	= $iks['response'];
		// print_r($iks_hasil[0]);
		foreach($iks_hasil as $iks_hasil)
		{
			$data = array(	'id_user'		=> 1,
				'tahun'			=> date('Y'),
				'id_kecamatan'	=> 3172010,
				'bulan'			=> date('m'),
				'tanggal'		=> date('Y-m-d'),
				'kb'			=> $iks_hasil['i1'],
				'persalinan'	=> $iks_hasil['i2'],
				'imunisasi'		=> $iks_hasil['i3'],
				'asi'			=> $iks_hasil['i4'],
				'pertumbuhan'	=> $iks_hasil['i5'],
				'tb'			=> $iks_hasil['i6'],
				'hipertensi'	=> $iks_hasil['i7'],
				'gangguan_jiwa'	=> $iks_hasil['i8'],
				'merokok'		=> $iks_hasil['i9'],
				'jkn'			=> $iks_hasil['i10'],
				'air_bersih'	=> $iks_hasil['i11'],
				'jamban'		=> $iks_hasil['i12'],
				'iks_kecamatan'	=> $iks_hasil['iks']
			);
			// print_r($data);
			$check = $this->iks_kecamatan_model->check($tahun,$bulan);
			// print_r($check);
			if($check)
			{
				$this->iks_kecamatan_model->edit2($data);
			}else{
				$this->iks_kecamatan_model->tambah($data);
			}
			// Ambil data kelurahan
			$data_kelurahan = file_get_contents(base_url('api/kelurahan/dua'));
			// echo $data_iks['i1'];
			$kelurahan 		= json_decode($data_kelurahan,true);
			$kelurahan_hasil= $kelurahan['response'];
			// Loop data kelurahan
			foreach($kelurahan_hasil as $kelurahan_hasil) {
				$kelurahan_id 	= $kelurahan_hasil['kelurahan_id'];
				$kelurahannya 	= $this->kelurahan_model->kelurahan_id($kelurahan_id);
				$id_kelurahan 	= $kelurahannya->id_kelurahan;
				if($kelurahannya) {
					$id_kelurahan 	= $kelurahannya->id_kelurahan;
					$id_kecamatan 	= $kelurahannya->id_kecamatan;
					$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
					$id_kabupaten 	= $kecamatan->id_kabupaten;
					$kabupaten 		= $this->kabupaten_model->detail($id_kabupaten);
					$id_provinsi 	= $kabupaten->id_provinsi;
				}
				// Proses ambil data iks kelurahan
				$data_iks_kelurahan 	= file_get_contents(base_url('api/kelurahan/lima/'.$kelurahan_id));
				$iks_kelurahan 			= json_decode($data_iks_kelurahan,true);
				$iks_hasil_kelurahan 	= $iks_kelurahan['response'];
				// End proses ambil
				// Proses masukin ke database
				foreach($iks_hasil_kelurahan as $iks_hasil_kelurahan)
				{
					$data = array(	'id_user'		=> $this->session->userdata('id_user'),
						'id_provinsi'	=> $id_provinsi,
						'id_kabupaten'	=> $id_kabupaten,
						'id_kecamatan'	=> $id_kecamatan,
						'id_kelurahan'	=> $id_kelurahan,
						'tahun'			=> $tahun,
						'bulan'			=> $bulan,
						'tanggal'		=> $tahun.'-'.$bulan.'-01',
						'kb'			=> $iks_hasil_kelurahan['i1'],
						'persalinan'	=> $iks_hasil_kelurahan['i2'],
						'imunisasi'		=> $iks_hasil_kelurahan['i3'],
						'asi'			=> $iks_hasil_kelurahan['i4'],
						'pertumbuhan'	=> $iks_hasil_kelurahan['i5'],
						'tb'			=> $iks_hasil_kelurahan['i6'],
						'hipertensi'	=> $iks_hasil_kelurahan['i7'],
						'gangguan_jiwa'	=> $iks_hasil_kelurahan['i8'],
						'merokok'		=> $iks_hasil_kelurahan['i9'],
						'jkn'			=> $iks_hasil_kelurahan['i10'],
						'air_bersih'	=> $iks_hasil_kelurahan['i11'],
						'jamban'		=> $iks_hasil_kelurahan['i12'],
						'iks_kelurahan'	=> $iks_hasil_kelurahan['iks']
					);
					$check_iks_kelurahan = $this->iks_kelurahan_model->check_iks($id_kelurahan,$tahun,$bulan);
					if($check_iks_kelurahan)
					{
						$this->iks_kelurahan_model->edit2($data);
					}else{
						$this->iks_kelurahan_model->tambah($data);
					}
				}
				// End proses masuk database
				// Ambil rw
				$data_rw 		= file_get_contents(base_url('api/kelurahan/tiga/'.$kelurahan_id));
				$rw 			= json_decode($data_rw,true);
				$rw_hasil		= $rw['response'];
				// Cetak uji coba output
				echo $kelurahan_hasil['kelurahan_id'].' '.$kelurahan_hasil['kelurahan'].'<br>';
				// $this->session->set_flashdata('sukses', 'Data berhasil sinkronisasi');
				// redirect(base_url('admin/iks'),'refresh');
				// Loop rw
				foreach($rw_hasil as $rw_hasil) {
					// Cetak uji coba output
					// echo '- '.$rw_hasil['rw'].'<br>';
					if(strlen($rw_hasil['rw']) < 2) 
					{
						$rwdb = '0'.$rw_hasil['rw'];
					}else{
						$rwdb = $rw_hasil['rw'];
					}
					// Proses ambil data iks rw
					$data_iks_rw 	= file_get_contents(base_url('api/kelurahan/enam/'.$kelurahan_id.'/'.$rw_hasil['rw']));
					$iks_rw 		= json_decode($data_iks_rw,true);
					$iks_hasil_rw 	= $iks_rw['response'];
					// End proses ambil
					// Proses masukin ke database
					foreach($iks_hasil_rw as $iks_hasil_rw)
					{
						$data = array(	'id_user'		=> $this->session->userdata('id_user'),
							'id_provinsi'	=> $id_provinsi,
							'id_kabupaten'	=> $id_kabupaten,
							'id_kecamatan'	=> $id_kecamatan,
							'id_kelurahan'	=> $id_kelurahan,
							'rw'			=> $rwdb,
							'tahun'			=> $tahun,
							'bulan'			=> $bulan,
							'tanggal'		=> $tahun.'-'.$bulan.'-01',
							'kb'			=> $iks_hasil_rw['i1'],
							'persalinan'	=> $iks_hasil_rw['i2'],
							'imunisasi'		=> $iks_hasil_rw['i3'],
							'asi'			=> $iks_hasil_rw['i4'],
							'pertumbuhan'	=> $iks_hasil_rw['i5'],
							'tb'			=> $iks_hasil_rw['i6'],
							'hipertensi'	=> $iks_hasil_rw['i7'],
							'gangguan_jiwa'	=> $iks_hasil_rw['i8'],
							'merokok'		=> $iks_hasil_rw['i9'],
							'jkn'			=> $iks_hasil_rw['i10'],
							'air_bersih'	=> $iks_hasil_rw['i11'],
							'jamban'		=> $iks_hasil_rw['i12'],
							'iks'			=> $iks_hasil_rw['iks']
						);
						// print_r($data);
						$check_iks_rw = $this->iks_model->rw_periode_detail($rwdb,$id_kelurahan,$tahun,$bulan);
						if($check_iks_rw)
						{
							$this->iks_model->edit2($data);
						}else{
							$this->iks_model->tambah($data);
						}
					}
				}
			}			
		}
		redirect(base_url('admin/iks'),'refresh');

	}
}

/* End of file Import_api.php */
/* Location: ./application/controllers/admin/Import_api.php */