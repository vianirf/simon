<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik extends CI_Controller {

	// Load database
	public function __construct()
	{
		parent::__construct();
		$this->load->model('statistik_model');
		$this->load->model('kategori_model');
		$this->load->model('data_statistik_model');
		$this->load->model('kategori_statistik_model');
		$this->load->library('m_pdf');
	}

	// Main page
	public function index()	{
		$site 	= $this->konfigurasi_model->listing();
		
		// Statistik dan paginasi
		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/index/';
		$config['total_rows'] 		= count($this->statistik_model->total());
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 3;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/';
		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(3)) ? ($this->uri->segment(3) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->statistik($config['per_page'], $page);

		$data = array(	'title'		=> 'Statistik - '.$site->namaweb,
						'deskripsi'	=> 'Statistik - '.$site->namaweb,
						'keywords'	=> 'Statistik - '.$site->namaweb,
						'pagin' 	=> $this->pagination->create_links(),
						'statistik'	=> $statistik,
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Category
	public function tahun()	{
		$tahun 					= $this->uri->segment(3);
		$id_kategori_statistik 	= $this->uri->segment(4);
		$kategori 				= $this->kategori_statistik_model->detail($id_kategori_statistik);
		$site 					= $this->konfigurasi_model->listing();
		$data_kategori 			= $this->statistik_model->all_tahun($tahun,$id_kategori_statistik);
		if(count($tahun) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/tahun/'.$tahun.'/'.$id_kategori_statistik.'/index/';
		$config['total_rows'] 		= count($data_kategori);
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 6;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/tahun/'.$tahun.'/'.$id_kategori_statistik.'/';

		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(6)) ? ($this->uri->segment(6) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->tahun($tahun,$id_kategori_statistik,$config['per_page'], $page);

		$data = array(	'title'		=> 'Statistik: '.$kategori->nama_kategori_statistik.' tahun '.$tahun,
						'deskripsi'	=> 'Statistik: '.$kategori->nama_kategori_statistik.' tahun '.$tahun,
						'keywords'	=> 'Statistik: '.$kategori->nama_kategori_statistik.' tahun '.$tahun,
						'statistik'	=> $statistik,
						'pagin' 	=> $this->pagination->create_links(),
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Category
	public function rekap()	{
		$site 			= $this->konfigurasi_model->listing();
		$data_kategori 	= $this->statistik_model->all_rekap();
		if(count($data_kategori) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/rekap/index/';
		$config['total_rows'] 		= count($data_kategori);
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 4;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/rekap/';

		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(4)) ? ($this->uri->segment(4) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->rekap($config['per_page'], $page);

		$data = array(	'title'		=> 'Rekap Statistik',
						'deskripsi'	=> 'Rekap Statistik',
						'keywords'	=> 'Rekap Statistik',
						'statistik'	=> $statistik,
						'pagin' 	=> $this->pagination->create_links(),
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Category
	public function kategori($slug_kategori)	{
		$site 			= $this->konfigurasi_model->listing();
		$kategori 		= $this->kategori_statistik_model->read($slug_kategori);

		if(count(array($kategori)) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		$id_kategori_statistik	= $kategori->id_kategori_statistik;
		$slug_kategori_statistik= $kategori->slug_kategori_statistik;
		
		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/kategori/'.$slug_kategori_statistik.'/index/';
		$config['total_rows'] 		= count($this->statistik_model->all_kategori($id_kategori_statistik));
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 5;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/kategori/'.$slug_kategori.'/';
		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(5)) ? ($this->uri->segment(5) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->kategori($id_kategori_statistik,$config['per_page'], $page);

		$data = array(	'title'		=> 'Kategori statistik: '.$kategori->nama_kategori_statistik,
						'deskripsi'	=> 'Kategori statistik: '.$kategori->nama_kategori_statistik,
						'keywords'	=> 'Kategori statistik: '.$kategori->nama_kategori_statistik,
						'statistik'	=> $statistik,
						'pagin' 	=> $this->pagination->create_links(),
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Category
	public function rekap_tahun()	{
		$tahun 			= $this->uri->segment(3);
		$site 			= $this->konfigurasi_model->listing();
		$total 			= $this->statistik_model->rekap_all_tahun($tahun);

		if(count($total) < 1) {
			redirect(base_url('oops'),'refresh');
		}
		
		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/rekap_tahun/'.$tahun.'/index/';
		$config['total_rows'] 		= count($total);
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 5;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/rekap_tahun/'.$tahun.'/';
		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(5)) ? ($this->uri->segment(5) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->rekap_tahun($tahun,$config['per_page'], $page);

		$data = array(	'title'		=> 'Statistik Tahun '.$tahun,
						'deskripsi'	=> 'Statistik Tahun '.$tahun,
						'keywords'	=> 'Statistik Tahun '.$tahun,
						'statistik'	=> $statistik,
						'pagin' 	=> $this->pagination->create_links(),
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Category
	public function rekap_bulan()	{
		$tahun 			= $this->uri->segment(3);
		$bulan 			= $this->uri->segment(4);
		$site 			= $this->konfigurasi_model->listing();
		$total 			= $this->statistik_model->rekap_all_bulan($tahun,$bulan);

		if(count($total) < 1) {
			redirect(base_url('oops'),'refresh');
		}
		
		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/rekap_bulan/'.$tahun.'/'.$bulan.'/index/';
		$config['total_rows'] 		= count($total);
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 6;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/rekap_bulan/'.$tahun.'/'.$bulan.'/';
		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(6)) ? ($this->uri->segment(6) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->rekap_bulan($tahun,$bulan,$config['per_page'], $page);

		$data = array(	'title'		=> 'Statistik Tahun '.$tahun.' bulan '.$bulan,
						'deskripsi'	=> 'Statistik Tahun '.$tahun.' bulan '.$bulan,
						'keywords'	=> 'Statistik Tahun '.$tahun.' bulan '.$bulan,
						'statistik'	=> $statistik,
						'pagin' 	=> $this->pagination->create_links(),
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Category
	public function bulan()	{
		$site 					= $this->konfigurasi_model->listing();	
		$tahun 					= $this->uri->segment(3);
		$bulan 					= $this->uri->segment(4);
		$id_kategori_statistik 	= $this->uri->segment(5);
		$kategori 				= $this->kategori_statistik_model->detail($id_kategori_statistik);	
		// Statistik dan paginasi
		$this->load->library('pagination');
		$config['base_url'] 		= base_url().'statistik/bulan/'.$tahun.'/'.$bulan.'/'.$id_kategori_statistik.'/index/';
		$config['total_rows'] 		= count($this->statistik_model->all_bulan($tahun,$bulan,$id_kategori_statistik));
		$config['use_page_numbers'] = TRUE;
		$config['num_links'] 		= 5;
		$config['uri_segment'] 		= 7;
		$config['full_tag_open'] 	= '<ul class="pagination">';
        $config['full_tag_close'] 	= '</ul>';
        $config['first_link'] 		= '&laquo; Awal';
        $config['first_tag_open'] 	= '<li class="prev page">';
        $config['first_tag_close'] 	= '</li>';

        $config['last_link'] 		= 'Akhir &raquo;';
        $config['last_tag_open'] 	= '<li class="next page">';
        $config['last_tag_close'] 	= '</li>';

        $config['next_link'] 		= 'Selanjutnya &rarr;';
        $config['next_tag_open'] 	= '<li class="next page">';
        $config['next_tag_close'] 	= '</li>';

        $config['prev_link'] 		= '&larr; Sebelumnya';
        $config['prev_tag_open'] 	= '<li class="prev page">';
        $config['prev_tag_close'] 	= '</li>';

        $config['cur_tag_open'] 	= '<li class="active"><a href="">';
        $config['cur_tag_close'] 	= '</a></li>';

        $config['num_tag_open'] 	= '<li class="page">';
        $config['num_tag_close'] 	= '</li>';
		$config['per_page'] 		= 12;
		$config['first_url'] 		= base_url().'statistik/bulan/'.$tahun.'/'.$bulan.'/'.$id_kategori_statistik;
		$this->pagination->initialize($config); 
		$page 		= ($this->uri->segment(7)) ? ($this->uri->segment(7) - 1) * $config['per_page'] : 0;
		$statistik 	= $this->statistik_model->bulan($tahun,$bulan,$id_kategori_statistik,$config['per_page'], $page);

		$data = array(	'title'		=> 'Statistik: '.$kategori->nama_kategori_statistik.
										' Tahun '.$tahun.' bulan '.$bulan,
						'deskripsi'	=> 'Statistik: '.$kategori->nama_kategori_statistik.
										' Tahun '.$tahun.' bulan '.$bulan,
						'keywords'	=> 'Statistik: '.$kategori->nama_kategori_statistik.
										' Tahun '.$tahun.' bulan '.$bulan,
						'statistik'	=> $statistik,
						'pagin' 	=> $this->pagination->create_links(),
						'site'		=> $site,
						'isi'		=> 'statistik/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Download
	public function unduh($slug_statistik)
	{
		$site 		= $this->konfigurasi_model->listing();
		$statistik 	= $this->statistik_model->read($slug_statistik);

		if(count($statistik) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		$listing 	= $this->statistik_model->listing_read();
		$kategori 	= $this->nav_model->nav_statistik();

		// Update hit
		if($statistik) {
			$newhits = $statistik->hits + 1;
			$hit = array(	'id_statistik'	=> $statistik->id_statistik,
							'hits'		=> $newhits);
			$this->statistik_model->update_hit($hit);
		}
		//  End update hit

		$data = array(	'title'		=> $statistik->judul_statistik,
						'deskripsi'	=> $statistik->judul_statistik,
						'keywords'	=> $statistik->judul_statistik,
						'statistik'	=> $statistik,
						'listing'	=> $listing,
						'kategori'	=> $kategori,
						'site'		=> $site);

		$html = $this->load->view('statistik/cetak',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
 	 
		//this the the PDF filename that user will get to download
		$pdfFilePath = 'statistik-'.$statistik->slug_statistik.'-'.date('Y-m-d').'.pdf';
 
	
		//actually, you can pass mPDF parameter on this load() function
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		//offer it to user via browser download! (The PDF won't be saved on your server HDD)
		$pdf->Output($pdfFilePath, "D");
		// $pdf->Output();
	}

	// Excel
	function excel($slug_statistik)
	{
		$site 		= $this->konfigurasi_model->listing();
		$statistik 	= $this->statistik_model->read($slug_statistik);

		if(count($statistik) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		$listing 	= $this->statistik_model->listing_read();
		$kategori 	= $this->nav_model->nav_statistik();

		$id_statistik = $statistik->id_statistik;

        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');
        $delimiter 	= ",";
        $newline 	= "\r\n";
        $filename 	= $slug_statistik.".csv";
        $query 		= "SELECT judul AS KETERANGAN, nilai AS NILAI FROM data_statistik WHERE id_statistik = '$id_statistik'";
        $result 	= $this->db->query($query);
        $data 		= $this->dbutil->csv_from_result($result, $delimiter, $newline);
        force_download($filename, $data);
	}

	// Download
	public function cetak($slug_statistik)
	{
		$site 		= $this->konfigurasi_model->listing();
		$statistik 	= $this->statistik_model->read($slug_statistik);

		if(count($statistik) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		$listing 	= $this->statistik_model->listing_read();
		$kategori 	= $this->nav_model->nav_statistik();

		// Update hit
		if($statistik) {
			$newhits = $statistik->hits + 1;
			$hit = array(	'id_statistik'	=> $statistik->id_statistik,
							'hits'		=> $newhits);
			$this->statistik_model->update_hit($hit);
		}
		//  End update hit

		$data = array(	'title'		=> $statistik->judul_statistik,
						'deskripsi'	=> $statistik->judul_statistik,
						'keywords'	=> $statistik->judul_statistik,
						'statistik'	=> $statistik,
						'listing'	=> $listing,
						'kategori'	=> $kategori,
						'site'		=> $site
					);
		$this->load->view('statistik/cetak', $data, FALSE);
	}


	// Read statistik detail
	public function read($slug_statistik)	{
		$site 		= $this->konfigurasi_model->listing();
		$statistik 	= $this->statistik_model->read($slug_statistik);

		if(count($statistik) < 1) {
			redirect(base_url('oops'),'refresh');
		}

		$listing 	= $this->statistik_model->listing_read();
		$kategori 	= $this->nav_model->nav_statistik();

		// Update hit
		if($statistik) {
			$newhits = $statistik->hits + 1;
			$hit = array(	'id_statistik'	=> $statistik->id_statistik,
							'hits'		=> $newhits);
			$this->statistik_model->update_hit($hit);
		}
		//  End update hit

		$data = array(	'title'		=> $statistik->judul_statistik,
						'deskripsi'	=> $statistik->judul_statistik,
						'keywords'	=> $statistik->judul_statistik,
						'statistik'	=> $statistik,
						'listing'	=> $listing,
						'kategori'	=> $kategori,
						'site'		=> $site,
						'isi'		=> 'statistik/read');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

}

/* End of file Statistik.php */
/* Location: ./application/controllers/Statistik.php */