<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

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
		$this->load->model('iks_model');
		$this->load->model('fasilitas_model');
		$this->load->model('profil_sdm_model');
		$this->load->model('kegiatan_model');
		$this->load->model('iks_kecamatan_model');
	}

	// Index
	public function index()
	{
		$site 			= $this->konfigurasi_model->home();
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahan 		= $this->kelurahan_model->kecamatan($id_kecamatan);
		$iks_kecamatan 	= $this->iks_kelurahan_model->terbaru_top();
		// Data IKS
		$tahun 			= $iks_kecamatan->tahun;
		$bulan 			= $iks_kecamatan->bulan;
		$kecamatanku	= $this->iks_kelurahan_model->terbaru($tahun,$bulan);
		// End data IKS
		$list_bulan 	= $this->iks_kecamatan_model->list_bulan();
		$list_tahun 	= $this->iks_kelurahan_model->list_tahun();
		// Tahunan
		$tahunan 		= $this->iks_kecamatan_model->tahun();

		// Proses form
		if(isset($_POST['tahun']))
		{
			$periode = strip_tags($this->input->post('tahun')).'/'.strip_tags($this->input->post('bulan'));
			redirect(base_url('beranda/periode/'.$periode),'refresh');
		}
		// End proses form

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
			'deskripsi'				=> $site->tentang,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'kecamatan'				=> $kecamatan,
			'kelurahan'				=> $kelurahan,
			'kecamatanku'			=> $kecamatanku,
			'iks_kecamatan'			=> $iks_kecamatan,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'tahunan'				=> $tahunan,
			'isi'					=> 'beranda/kecamatan'
		);
		$this->load->view('layout/wrapper', $data);
	}

	// Halaman utama
	public function kecamatan()
	{
		$site 			= $this->konfigurasi_model->home();
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahan 		= $this->kelurahan_model->kecamatan($id_kecamatan);
		$iks_kelurahan 	= $this->iks_kelurahan_model->terbaru_top();
		// Data IKS
		$tahun 			= $iks_kelurahan->tahun;
		$bulan 			= $iks_kelurahan->bulan;
		$kelurahanku	= $this->iks_kelurahan_model->terbaru($tahun,$bulan);
		// End data IKS
		$list_bulan 	= $this->iks_kelurahan_model->list_bulan();
		$list_tahun 	= $this->iks_kelurahan_model->list_tahun();
		// Tahunan
		$tahunan 		= $this->iks_kelurahan_model->tahun();

		// Proses form
		if(isset($_POST['tahun']))
		{
			$periode = strip_tags($this->input->post('tahun')).'/'.strip_tags($this->input->post('bulan'));
			redirect(base_url('beranda/periode/'.$periode),'refresh');
		}
		// End proses form

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
			'deskripsi'				=> $site->tentang,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'kecamatan'				=> $kecamatan,
			'kelurahan'				=> $kelurahan,
			'kelurahanku'			=> $kelurahanku,
			'iks_kelurahan'			=> $iks_kelurahan,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'tahunan'				=> $tahunan,
			'isi'					=> 'beranda/list'
		);
		$this->load->view('layout/wrapper', $data);
	}

	// Halaman utama
	public function tahun($tahun)
	{
		$site 			= $this->konfigurasi_model->home();
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahan 		= $this->kelurahan_model->kecamatan($id_kecamatan);
		$iks_kelurahan 	= $this->iks_kelurahan_model->terbaru_top();
		// Data IKS
		$tahun 			= $iks_kelurahan->tahun;
		$bulan 			= $iks_kelurahan->bulan;
		$kelurahanku	= $this->iks_kelurahan_model->tahun_detail($tahun);
		// End data IKS
		$list_bulan 	= $this->iks_kelurahan_model->list_bulan();
		$list_tahun 	= $this->iks_kelurahan_model->list_tahun();
		// Tahunan
		$tahunan 		= $this->iks_kelurahan_model->tahun();

		// Proses form
		if(isset($_POST['tahun']))
		{
			$periode = strip_tags($this->input->post('tahun')).'/'.strip_tags($this->input->post('bulan'));
			redirect(base_url('beranda/periode/'.$periode),'refresh');
		}
		// End proses form

		$data = array(	'title'		=> strtoupper('IKS TAHUN '.$tahun),
			'deskripsi'				=> $site->tentang,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'kecamatan'				=> $kecamatan,
			'kelurahan'				=> $kelurahan,
			'kelurahanku'			=> $kelurahanku,
			'iks_kelurahan'			=> $iks_kelurahan,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'tahunan'				=> $tahunan,
			'tahun'					=> $tahun,
			'isi'					=> 'beranda/tahunan'
		);
		$this->load->view('layout/wrapper', $data);
	}

	// Periode
	public function periode($tahun,$bulan)
	{
		$site 			= $this->konfigurasi_model->home();
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahan 		= $this->kelurahan_model->kecamatan($id_kecamatan);
		$iks_kecamatan 	= $this->iks_kelurahan_model->periode($tahun,$bulan);
		// Data IKS
		$kecamatanku	= $this->iks_kelurahan_model->terbaru($tahun,$bulan);
		// End data IKS
		$list_bulan 	= $this->iks_kecamatan_model->list_bulan();
		$list_tahun 	= $this->iks_kecamatan_model->list_tahun();
		// Tahunan
		$tahunan 		= $this->iks_kecamatan_model->tahun();

		// Proses form
		if(isset($_POST['tahun']))
		{
			$periode = strip_tags($this->input->post('tahun')).'/'.strip_tags($this->input->post('bulan'));
			redirect(base_url('beranda/periode/'.$periode),'refresh');
		}
		// End proses form

		$data = array(	'title'		=> 'Data IKS Periode '.$this->website->romawi($bulan).' tahun '.$tahun,
			'deskripsi'				=> $site->tentang,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'kecamatan'				=> $kecamatan,
			'kelurahan'				=> $kelurahan,
			'kecamatanku'			=> $kecamatanku,
			'iks_kecamatan'			=> $iks_kecamatan,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'tahunan'				=> $tahunan,
			'isi'					=> 'beranda/kecamatan'
		);
		$this->load->view('layout/wrapper', $data);
	}



	// Grafik kecamatan
	public function kelurahan_periode($id_kecamatan,$tahun,$bulan)
	{
		$site 			= $this->konfigurasi_model->home();
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahan 		= $this->kelurahan_model->kecamatan($id_kecamatan);
		$iks_kelurahan 	= $this->iks_kelurahan_model->periode_kelurahan($id_kecamatan,$tahun,$bulan);
		// Data IKS
		$tahun 			= $iks_kelurahan->tahun;
		$bulan 			= $iks_kelurahan->bulan;
		$kelurahanku	= $this->iks_kelurahan_model->terbaru_kelurahan($id_kecamatan,$tahun,$bulan);
		// End data IKS
		$list_bulan 	= $this->iks_kelurahan_model->list_bulan();
		$list_tahun 	= $this->iks_kelurahan_model->list_tahun();
		// Tahunan
		$tahunan 		= $this->iks_kelurahan_model->tahun();
		$iks 			= $this->iks_kecamatan_model->kecamatan_periode_detail($id_kecamatan,$tahun,$bulan);

		// Proses form
		if(isset($_POST['tahun']))
		{
			$periode = strip_tags($this->input->post('tahun')).'/'.strip_tags($this->input->post('bulan'));
			redirect(base_url('beranda/periode/'.$periode),'refresh');
		}
		// End proses form

		$data = array(	'title'					=> $site->namaweb.' - '.$site->tagline,
			'deskripsi'				=> $site->tentang,
			'keywords'				=> $site->keywords,
			'site'					=> $site,
			'kecamatan'				=> $kecamatan,
			'kelurahan'				=> $kelurahan,
			'iks'					=> $iks,
			'kelurahanku'			=> $kelurahanku,
			'iks_kelurahan'			=> $iks_kelurahan,
			'list_tahun'			=> $list_tahun,
			'list_bulan' 			=> $list_bulan,
			'tahunan'				=> $tahunan,
			'isi'					=> 'beranda/list'
		);
		$this->load->view('layout/wrapper', $data);
	}



	// detail Kelurahan
	public function kelurahan($id_kelurahan,$tahun,$bulan)
	{
		$kelurahan 	= $this->kelurahan_model->detail($id_kelurahan);
		$site 		= $this->konfigurasi_model->home();
		$rw 		= $this->rw_model->bykelurahan($id_kelurahan);
		// print_r($rw);die();
		// data iks
		$id_kecamatan 	= 3172010;
		$kecamatan 		= $this->kecamatan_model->detail($id_kecamatan);
		$iks_kelurahan 	= $this->iks_kelurahan_model->periode_rw($id_kelurahan,$tahun,$bulan);
		// Data IKS
		$kelurahanku	= $this->iks_kelurahan_model->terbaru_kelurahan($id_kelurahan,$tahun,$bulan);
		// End data IKS
		$list_bulan 	= $this->iks_kelurahan_model->list_bulan();
		$list_tahun 	= $this->iks_kelurahan_model->list_tahun();
		// Tahunan
		$tahunan 		= $this->iks_kelurahan_model->tahun();
		// Periode
		$periode 		= $this->website->romawi($bulan). ' TAHUN '.$tahun;
		//iks
		$iks 			= $this->iks_model->kelurahan_periode_detail($id_kelurahan,$tahun,$bulan);
		$penyakit 		= $this->iks_model->penyakit_kelurahan($id_kelurahan,$tahun);
		$icon_penyakit	= $this->iks_model->ikon_penyakit();

		$data = array(	'title'			=> 'Data IKS Kelurahan '.$kelurahan->nama_kelurahan.' Periode '.$periode,
			'deskripsi'		=> $site->tentang,
			'keywords'		=> $site->keywords,
			'site'			=> $site,
			'kelurahan'		=> $kelurahan,
			'rw'			=> $rw,
			'kelurahanku'	=> $kelurahanku,
			'iks_kelurahan'	=> $iks_kelurahan,
			'list_tahun'	=> $list_tahun,
			'list_bulan' 	=> $list_bulan,
			'tahunan'		=> $tahunan,
			'tahun'			=> $tahun,
			'bulan'			=> $bulan,
			'iks'			=> $iks,
			'penyakit'		=> $penyakit,
			'icon_penyakit'	=> $icon_penyakit,
			'id_kelurahan'	=> $id_kelurahan,
			'isi'			=> 'beranda/kelurahan'
		);
		$this->load->view('layout/wrapper', $data);
	}


	// detail RW
	public function rw($id_rw,$id_kelurahan,$tahun,$bulan)
	{
		$rw 			= $this->rw_model->detail($id_rw);
		$id_kelurahan 	= $rw->id_kelurahan;
		$id_rw 			= $rw->id_rw;
		$kelurahan 		= $this->kelurahan_model->detail($id_kelurahan);
		$site 			= $this->konfigurasi_model->home();
		$periode 		= $this->website->romawi($bulan).' TAHUN '.$tahun;
		$iks 			= $this->iks_model->rw_periode_detail($rw->rw,$id_kelurahan,$tahun,$bulan);
		$penyakit 		= $this->iks_model->penyakit_periode_detail($id_rw,$id_kelurahan,$tahun);
		$icon_penyakit	= $this->iks_model->ikon_penyakit();
		$kegiatan		= $this->kegiatan_model->kegiatan_rw($id_rw,$id_kelurahan);
		// print_r($penyakit);die();

		//menampilkan profile
		$profil 	= $this->profilrw_model->tampil($id_rw,$id_kelurahan,$tahun);

		$fasilitas = $this->fasilitas_model->detailnya($id_rw,$id_kelurahan);
		$sdm = $this->profil_sdm_model->detailnya($id_rw,$id_kelurahan);

		

		$data = array(	
			'title'			=> 'Profil dan Data IKS RW '.$rw->rw.' Kelurahan '.$kelurahan->nama_kelurahan.' Periode '.$periode,
			'deskripsi'		=> $site->tentang,
			'keywords'		=> $site->keywords,
			'site'			=> $site,
			'kelurahan'		=> $kelurahan,
			'profil'		=> $profil,
			'rw'			=> $rw,
			'id_kelurahan'	=> $id_kelurahan,
			'bulan'			=> $bulan,
			'fasilitas'		=> $fasilitas,
			'sdm'			=> $sdm,
			'tahun'			=> $tahun,
			'iks'			=> $iks,
			'penyakit'		=> $penyakit,
			'kegiatan'		=> $kegiatan,
			'icon_penyakit'		=> $icon_penyakit,
			'isi'			=> 'beranda/rw'
		);
		// print_r($data);
		$this->load->view('layout/wrapper', $data);
	}


	// Koordinat
	public function koordinat_kecamatan($id_kecamatan,$tahun,$bulan)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 					= $this->konfigurasi_model->home();
		$kecamatan 				= $this->kecamatan_model->detail($id_kecamatan);
		$kecamatanku 			= $this->iks_kecamatan_model->terbaru($tahun,$bulan);

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";
			$data 		= $kecamatanku->json_data;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 
			$nilai      = $kecamatanku->iks_kecamatan;
			
			echo '{"type":"Feature","id":"1","properties":{"name":"'.$kecamatanku->nama_kecamatan.'","iks":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
			echo "\r\n";
			
		echo ']};';
	}


	// Koordinat
	public function koordinat($id_kecamatan,$tahun,$bulan)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 					= $this->konfigurasi_model->home();
		$kecamatan 				= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahanku			= $this->iks_kelurahan_model->terbaru_kelurahan($id_kecamatan,$tahun,$bulan);
		// print_r($kelurahanku);

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";

		$i=1;
		foreach($kelurahanku as $kelurahanku) {
			$kelurahan 	= $kelurahanku->nama_kelurahan;
			$data 		= $kelurahanku->json_data;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 
			$nilai      = $kelurahanku->iks_kelurahan;
			
			echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","iks":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
			echo "\r\n";
			
			$i++;
		}
		echo ']};';
	}

	// Koordinat kelurahan
	public function koordinat_kelurahan($id_kelurahan,$tahun,$bulan)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 		= $this->konfigurasi_model->home();
		$kelurahan 	= $this->kelurahan_model->detail($id_kelurahan);
		$rwku 		= $this->rw_model->bykelurahan($id_kelurahan);

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";
		$i=1;
		foreach($rwku as $rwku) {
			$rw 		= $rwku->rw;
			$data 		= $rwku->koordinat;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 
			$nilainya 	= $this->iks_model->rw_periode($id_kelurahan,$rw,$tahun,$bulan);
			
			if ($nilainya) {
				$nilai      = $nilainya->iks;

				echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"RW '.$rw.'","density":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
				echo "\r\n";
			}else{

				
			}
			
			
			$i++;
		}
		echo ']};';
	}



	



	// Koordinat
	public function koordinat_tahun($tahun)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$id_kecamatan 			= 3172010;
		$site 					= $this->konfigurasi_model->home();
		$kecamatan 				= $this->kecamatan_model->detail($id_kecamatan);
		$kelurahanku			= $this->iks_kelurahan_model->tahun_detail($tahun);
		// print_r($kelurahanku);

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";

		$i=1;
		foreach($kelurahanku as $kelurahanku) {
			$kelurahan 	= $kelurahanku->nama_kelurahan;
			$data 		= $kelurahanku->json_data;
			$hasil 		= strstr($data, '[[[');
			$akhir 		= strstr($hasil, ']]]', true); 

			$id_kelurahan	= $kelurahanku->id_kelurahan;
			$nilainya		= $this->iks_kelurahan_model->iks_tahun($tahun,$id_kelurahan);
			$jumlah			= $this->iks_kelurahan_model->iks_tahun_detail($tahun,$id_kelurahan);
			$nilai      	= $nilainya->total_iks/$jumlah->total;
			
			echo '{"type":"Feature","id":"'.$i.'","properties":{"name":"'.$kelurahan.'","iks":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
			echo "\r\n";
			
			$i++;
		}
		echo ']};';
	}

	

	// Koordinat kelurahan
	public function koordinat_rw($id_rw,$id_kelurahan,$tahun,$bulan)
	{
		header("Content-Type: text/javascript; charset=UTF-8");
		$site 			= $this->konfigurasi_model->home();
		$rwku 			= $this->rw_model->detail($id_rw);
		$rw 			= $rwku->rw;
		$id_kelurahan 	= $rwku->id_kelurahan;
		$kelurahan 		= $this->kelurahan_model->detail($id_kelurahan);
		$iks 			= $this->iks_model->rw_periode_detail($rw,$id_kelurahan,$tahun,$bulan);
		

		echo 'var statesData = {"type":"FeatureCollection","features":[';
		echo "\r\n";

		$rw 		= $rwku->rw;
		$data 		= $rwku->koordinat;
		$hasil 		= strstr($data, '[[[');
		$akhir 		= strstr($hasil, ']]]', true); 

		$nilai      = $iks->iks;

		echo '{"type":"Feature","id":"'.$rwku->id_rw.'","properties":{"name":"RW '.$rw.'","density":'.$nilai.'},"geometry":{"type":"Polygon","coordinates":'.$akhir.']]]}},';
		echo "\r\n";
		echo ']};';
	}

	public function baca_pegawai()
	{
		$url = 'http://localhost/sipegku/api_pegawai';
		$data_pegawai = file_get_contents($url);
		$pegawai = json_decode($data_pegawai); 

		foreach ($pegawai as $pegawai) {
			echo $pegawai->nip.' '.$pegawai->nama_lengkap.'<hr>';
		}
	}


	public function detail_fasilitas($id_rw,$id_kelurahan,$id_jenis_fasilitas)
	{

		$fasilitas = $this->fasilitas_model->tampil($id_rw,$id_kelurahan,$id_jenis_fasilitas);

		$data = array(
			'title' => 'Data fasilitas ',
			'fasilitas'	=> $fasilitas,
			'isi'		=> 'detail_list/list');
		$this->load->view('layout/wrapper', $data);
	}


	public function detail_sdm($id_rw,$id_kelurahan,$id_jenis_sdm)
	{

		$sdm = $this->profil_sdm_model->tampil($id_rw,$id_kelurahan,$id_jenis_sdm);

		$data = array(
			'title' => 'Data SDM ',
			'sdm'	=> $sdm,
			'isi'		=> 'detail_list/list_sdm');
		$this->load->view('layout/wrapper', $data);
	}

	public function detail_kegiatan($id_rw,$id_kelurahan,$id_jenis_keg)
	{

		$kegiatan = $this->kegiatan_model->tampil($id_rw,$id_kelurahan,$id_jenis_keg);
		$tampil_rw = $this->kegiatan_model->tampil_rw($id_rw,$id_kelurahan,$id_jenis_keg);

		$data = array(
			'title' 	=> 'Foto kegiatan RW '.$tampil_rw->rw,
			'kegiatan'	=> $kegiatan,
			'isi'		=> 'detail_list/list_kegiatan');
		$this->load->view('layout/wrapper', $data);
	}


}

/* End of file Beranda.php */
/* Location: ./application/controllers/Beranda.php */