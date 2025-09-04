<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iks_kecamatan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('iks_kecamatan_model');
	}

	// Main page
	public function index()
	{
		
	}

	// Import
	public function import()
	{
		$data_iks 	= file_get_contents(base_url('api/kelurahan/empat'));
		// echo $data_iks['i1'];
		$iks 		= json_decode($data_iks,true);
		$iks_hasil 	= $iks['response'];
		// print_r($iks_hasil[0]);

		foreach($iks_hasil as $iks_hasil)
		{
			$data = array(	'id_user'		=> 1,
	    					'tahun'			=> date('Y'),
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
			$check = $this->iks_kecamatan_model->check(date('Y'),date('m'));
			// print_r($check);
			if($check)
			{
				$this->iks_kecamatan_model->edit2($data);
				
				
			}else{
				$this->iks_kecamatan_model->tambah($data);
			}
			
		}
	}

}

/* End of file Iks_kecamatan.php */
/* Location: ./application/controllers/admin/Iks_kecamatan.php */