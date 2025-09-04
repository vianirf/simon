<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_statistik_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('kategori_statistik.*,blok_data.nama_blok_data');
		$this->db->from('kategori_statistik');
		$this->db->join('blok_data', 'blok_data.id_blok_data = kategori_statistik.id_blok_data', 'left');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function aktif($id_statistik,$id_blok_data) {
		$this->db->select('kategori_statistik.*,
							data_statistik.id_data_statistik,
							data_statistik.id_statistik,
							blok_data.nama_blok_data,
							statistik.slug_statistik');
		$this->db->from('kategori_statistik');
		$this->db->join('data_statistik', 'data_statistik.id_kategori_statistik = kategori_statistik.id_kategori_statistik');
		$this->db->join('statistik', 'statistik.id_statistik = data_statistik.id_statistik');
		$this->db->join('blok_data', 'blok_data.id_blok_data = kategori_statistik.id_blok_data', 'left');
		$this->db->where(array( 'data_statistik.id_statistik'		=> $id_statistik,
								'kategori_statistik.id_blok_data'	=> $id_blok_data));
		$this->db->group_by('data_statistik.id_kategori_statistik');
		$this->db->order_by('kategori_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function statistik_home($id_statistik) {
		$this->db->select('kategori_statistik.*,
							statistik.judul_statistik,
							data_statistik.id_data_statistik,
							data_statistik.id_statistik,
							blok_data.nama_blok_data,
							statistik.slug_statistik');
		$this->db->from('kategori_statistik');
		$this->db->join('data_statistik', 'data_statistik.id_kategori_statistik = kategori_statistik.id_kategori_statistik');
		$this->db->join('statistik', 'statistik.id_statistik = data_statistik.id_statistik');
		$this->db->join('blok_data', 'blok_data.id_blok_data = kategori_statistik.id_blok_data');
		$this->db->where(array( 'data_statistik.id_statistik'		=> $id_statistik));
		$this->db->group_by('data_statistik.id_kategori_statistik');
		$this->db->order_by('kategori_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function statistik($id_statistik) {
		$this->db->select('kategori_statistik.*,
							statistik.judul_statistik,
							data_statistik.id_data_statistik,
							data_statistik.id_statistik,
							blok_data.nama_blok_data,
							statistik.slug_statistik');
		$this->db->from('kategori_statistik');
		$this->db->join('data_statistik', 'data_statistik.id_kategori_statistik = kategori_statistik.id_kategori_statistik');
		$this->db->join('statistik', 'statistik.id_statistik = data_statistik.id_statistik');
		$this->db->join('blok_data', 'blok_data.id_blok_data = kategori_statistik.id_blok_data');
		$this->db->where(array( 'data_statistik.id_statistik'		=> $id_statistik));
		$this->db->group_by('data_statistik.id_kategori_statistik');
		$this->db->order_by('kategori_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_kategori_statistik) {
		$this->db->select('*');
		$this->db->from('kategori_statistik');
		$this->db->where('slug_kategori_statistik',$slug_kategori_statistik);
		$this->db->order_by('id_kategori_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_kategori_statistik) {
		$this->db->select('kategori_statistik.*,blok_data.nama_blok_data');
		$this->db->from('kategori_statistik');
		$this->db->join('blok_data', 'blok_data.id_blok_data = kategori_statistik.id_blok_data', 'left');
		$this->db->where('kategori_statistik.id_kategori_statistik',$id_kategori_statistik);
		$this->db->order_by('id_kategori_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('kategori_statistik',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kategori_statistik',$data['id_kategori_statistik']);
		$this->db->update('kategori_statistik',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kategori_statistik',$data['id_kategori_statistik']);
		$this->db->delete('kategori_statistik',$data);
	}
}

/* End of file Kategori_statistik_model.php */
/* Location: ./application/models/Kategori_statistik_model.php */