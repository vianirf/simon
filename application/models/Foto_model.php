<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foto_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori
	public function kategori_admin($id_kategori) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.id_kategori'	=> $id_kategori));
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori
	public function status_admin($status_foto) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.status_foto'	=> $status_foto));
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori
	public function jenis_admin($jenis_foto) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.jenis_foto'	=> $jenis_foto));
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori
	public function author_admin($id_user) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.id_user'	=> $id_user));
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kategori
	public function kategori($id_kategori) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.id_kategori'	=> $id_kategori,
								'foto.status_foto'	=> 'Publish',
								'foto.jenis_foto'	=> 'Foto'));
		$this->db->order_by('id_foto','DESC');
		$this->db->limit(20);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing foto
	public function foto($limit,$start) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.status_foto'	=> 'Publish',
								'foto.jenis_foto'	=> 'Foto'));
		$this->db->order_by('id_foto','DESC');
		$this->db->limit($limit,$start);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing total
	public function total() {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.status_foto'	=> 'Publish',
								'foto.jenis_foto'	=> 'Foto'));
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing read
	public function listing_read() {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.status_foto'	=> 'Publish',
								'foto.jenis_foto'	=> 'Foto'));
		$this->db->order_by('id_foto','DESC');
		$this->db->limit(10);
		$query = $this->db->get();
		return $query->result();
	}

	// Listing profil
	public function listing_profil() {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		// End join
		$this->db->where(array(	'foto.status_foto'	=> 'Publish',
								'foto.jenis_foto'	=> 'Profil'));
		$this->db->order_by('id_foto','DESC');
		$this->db->limit(20);
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_foto) {
		$this->db->select('foto.*, kategori.nama_kategori, users.first_name AS nama');
		$this->db->from('foto');
		// Join dg 2 tabel
		$this->db->join('kategori','kategori.id_kategori = foto.id_kategori','LEFT');
		$this->db->join('users','users.id = foto.id_user','LEFT');
		$this->db->where('slug_foto',$slug_foto);
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_foto) {
		$this->db->select('*');
		$this->db->from('foto');
		$this->db->where('id_foto',$id_foto);
		$this->db->order_by('id_foto','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('foto',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_foto',$data['id_foto']);
		$this->db->update('foto',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_foto',$data['id_foto']);
		$this->db->delete('foto',$data);
	}
}

/* End of file Foto_model.php */
/* Location: ./application/models/Foto_model.php */