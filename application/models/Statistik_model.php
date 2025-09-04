<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function home() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing kategori_statistik
	public function beranda() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> 'Publish',
								'statistik.tampil_depan'		=> 'Ya'));
		$this->db->order_by('tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing kategori_statistik
	public function kategori_statistik_admin($id_kategori_statistik) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.id_kategori_statistik'	=> $id_kategori_statistik));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function status_admin($status_statistik) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> $status_statistik));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function jenis_admin($jenis_statistik) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.jenis_statistik'	=> $jenis_statistik));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function author_admin($id_user) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.id_user'	=> $id_user));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function kategori($id_kategori_statistik,$limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'statistik.status_statistik'	=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function all_kategori($id_kategori_statistik) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'statistik.status_statistik'	=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function rekap($limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.jenis_tampilan'	=> 'Tabel',
								'statistik.status_statistik'=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function all_rekap() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.jenis_tampilan'	=> 'Tabel',
								'statistik.status_statistik'=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function bulan($tahun,$bulan,$id_kategori_statistik,$limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.tahun'					=> $tahun,
								'statistik.bulan'					=> $bulan,
								'statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'statistik.status_statistik'		=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori_statistik
	public function all_bulan($tahun,$bulan,$id_kategori_statistik) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.tahun'					=> $tahun,
								'statistik.bulan'					=> $bulan,
								'statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'statistik.status_statistik'		=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing statistik
	public function statistik($limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing statistik
	public function tahun($tahun,$id_kategori_statistik,$limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'		=> 'Publish',
								'statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'statistik.tahun'					=> $tahun));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing statistik
	public function all_tahun($tahun,$id_kategori_statistik) {
		$this->db->select('*');
		$this->db->from('statistik');
		$this->db->where(array(	'statistik.status_statistik'		=> 'Publish',
								'statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'statistik.tahun'					=> $tahun));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing total
	public function total() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing read
	public function listing_read() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> 'Publish'));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit(10);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing profil
	public function listing_profil() {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'	=> 'Publish',
								'statistik.jenis_statistik'	=> 'Profil'));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit(20);
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_statistik) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		$this->db->where('slug_statistik',$slug_statistik);
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing statistik
	public function rekap_tahun($tahun,$limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'		=> 'Publish',
								'statistik.tahun'					=> $tahun));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing statistik
	public function rekap_all_tahun($tahun) {
		$this->db->select('*');
		$this->db->from('statistik');
		$this->db->where(array(	'statistik.status_statistik'		=> 'Publish',
								'statistik.tahun'					=> $tahun));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing statistik
	public function rekap_bulan($tahun,$bulan,$limit,$start) {
		$this->db->select('statistik.*, users.nama');
		$this->db->from('statistik');
		// Join dg 2 tabel
		
		$this->db->join('users','users.id_user = statistik.id_user','LEFT');
		// End join
		$this->db->where(array(	'statistik.status_statistik'		=> 'Publish',
								'statistik.bulan'					=> $bulan,
								'statistik.tahun'					=> $tahun));
		$this->db->order_by('id_statistik','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing statistik
	public function rekap_all_bulan($tahun,$bulan) {
		$this->db->select('*');
		$this->db->from('statistik');
		$this->db->where(array(	'statistik.status_statistik'		=> 'Publish',
								'statistik.bulan'					=> $bulan,
								'statistik.tahun'					=> $tahun));
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_statistik) {
		$this->db->select('*');
		$this->db->from('statistik');
		$this->db->where('id_statistik',$id_statistik);
		$this->db->order_by('id_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('statistik',$data);
	}

	// Edit hit
	public function update_hit($hit) {
		$this->db->where('id_statistik',$hit['id_statistik']);
		$this->db->update('statistik',$hit);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_statistik',$data['id_statistik']);
		$this->db->update('statistik',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_statistik',$data['id_statistik']);
		$this->db->delete('statistik',$data);
	}
}

/* End of file Statistik_model.php */
/* Location: ./application/models/Statistik_model.php */