<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iks extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('konfigurasi_model');
		$this->load->model('berita_model');
		$this->load->model('galeri_model');
		$this->load->model('statistik_model');
		$this->load->model('kategori_statistik_model');
		$this->load->model('data_statistik_model');
		$this->load->model('parameter_statistik_model');
		$this->load->model('provinsi_model');
		$this->load->model('grafik_model');
		$this->load->model('lihat_model');
		$this->load->model('kabupaten_model');
		$this->load->model('kecamatan_model');
		$this->load->model('kelurahan_model');
		$this->load->model('rw_model');
		$this->load->model('iks_kelurahan_model');
		$this->load->model('iks_kecamatan_model');
		$this->load->model('iks_model');
		$this->load->model('fasilitas_model');
		$this->load->model('profil_sdm_model');
		$this->load->model('kegiatan_model');
	}

	// Iks
	public function index()
	{
		$site 			= $this->konfigurasi_model->home();
		$list_bulan 	= $this->iks_kelurahan_model->list_bulan();
		$list_tahun 	= $this->iks_kecamatan_model->list_tahun();
		$kecamatan 		= $this->iks_kecamatan_model->list_tahun_terakhir();
		$kecamatan_satu = $this->iks_kecamatan_model->list_tahun_terakhir_satu();
		$kecamatan_dua 	= $this->iks_kecamatan_model->list_tahun_terakhir_dua();
		$tabel_grafik 	= $this->iks_kecamatan_model->list_tahun_terakhir_tiga();
		$rw_list 		= $this->rw_model->list_rw();
		$kelurahan 		= $this->kelurahan_model->listing();
		$kelurahan_dua 	= $this->kelurahan_model->listing();
		$kecamatan_list = $this->kecamatan_model->listing();

		

		$data = array(	'title'					=> 'MONITORING CAPAIAN IKS '.$site->namaweb.' - '.$site->tagline,
			'deskripsi'				=> $site->tentang,
			'kecamatan'				=> $kecamatan,
			'kecamatan_satu'		=> $kecamatan_satu,
			'kecamatan_dua'			=> $kecamatan_dua,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'rw_list' 				=> $rw_list,
			'kelurahan' 			=> $kelurahan,
			'kelurahan_dua' 		=> $kelurahan_dua,
			'tabel_grafik' 			=> $tabel_grafik,
			'kecamatan_list' 		=> $kecamatan_list,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'isi'					=> 'iks/list'
		);
		$this->load->view('layout/wrapper', $data);
	}

	public function statistik()
	{
		$id_kelurahan = $this->input->get('id_kelurahan');
		$id_rw = $this->input->get('id_rw');
		$tahun = $this->input->get('tahun');

		$site 			= $this->konfigurasi_model->home();
		$list_bulan 	= $this->iks_kelurahan_model->list_bulan();
		$list_tahun 	= $this->iks_kecamatan_model->list_tahun();
		
		$detail_kelurahan = $this->kelurahan_model->detail($id_kelurahan);
		$detail_rw 		= $this->rw_model->detail($id_rw);

		// Proses kelurahan
		if(isset($_GET['id_kelurahan']) && $_GET['id_kelurahan']=="Semua") 
		{ 
			$kecamatan 		= $this->iks_kecamatan_model->pencarian_tahun($tahun);
			$kecamatan_satu = $this->iks_kecamatan_model->pencarian_tahun_satu($tahun);
			$kecamatan_dua 	= $this->iks_kecamatan_model->pencarian_tahun_dua($tahun);
			$tabel_grafik 	= $this->iks_kecamatan_model->pencarian_tahun_tiga($tahun);	
		}elseif(isset($_GET['id_rw']) && $_GET['id_rw']=="Semua") {
			$kecamatan 		= $this->iks_kelurahan_model->cari($id_kelurahan,$tahun);
			$kecamatan_satu = $this->iks_kelurahan_model->list_tahun_terakhir_satu($id_kelurahan,$tahun);
			$kecamatan_dua 	= $this->iks_kelurahan_model->list_tahun_terakhir_dua($id_kelurahan,$tahun);
			$tabel_grafik 	= $this->iks_kelurahan_model->list_tahun_terakhir_tiga($id_kelurahan,$tahun);
		}else{
			$kecamatan 		= $this->iks_model->cari($id_kelurahan,$id_rw,$tahun);
			$kecamatan_satu = $this->iks_model->list_tahun_terakhir_satu($id_kelurahan,$id_rw,$tahun);
			$kecamatan_dua 	= $this->iks_model->list_tahun_terakhir_dua($id_kelurahan,$id_rw,$tahun);
			$tabel_grafik 	= $this->iks_model->list_tahun_terakhir_tiga($id_kelurahan,$id_rw,$tahun);
		}
		
		$rw_list 		= $this->rw_model->list_rw();
		$kelurahan 		= $this->kelurahan_model->listing();
		$kelurahan_dua 	= $this->kelurahan_model->listing();
		$kecamatan_list = $this->kecamatan_model->listing();



		$data = array(	'title'					=> 'MONITORING CAPAIAN IKS '.$site->namaweb.' - '.$site->tagline,
			'deskripsi'				=> $site->tentang,
			'kecamatan'				=> $kecamatan,
			'kecamatan_satu'		=> $kecamatan_satu,
			'kecamatan_dua'			=> $kecamatan_dua,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'rw_list' 				=> $rw_list,
			'id_kelurahan' 			=> $id_kelurahan,
			'id_rw' 				=> $id_rw,
			'tahun' 				=> $tahun,
			'detail_kelurahan' 		=> $detail_kelurahan,
			'detail_rw' 			=> $detail_rw,
			'kelurahan' 			=> $kelurahan,
			'kelurahan_dua' 		=> $kelurahan_dua,
			'tabel_grafik' 			=> $tabel_grafik,
			'kecamatan_list' 		=> $kecamatan_list,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'isi'					=> 'iks/statistik'
		);
		$this->load->view('layout/wrapper', $data);
	}


}

/* End of file Iks.php */
/* Location: ./application/controllers/Iks.php */