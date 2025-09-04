<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_pengaduan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('kategori_pengaduan');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_kategori_pengaduan) {
		$this->db->select('*');
		$this->db->from('kategori_pengaduan');
		$this->db->where('slug_kategori_pengaduan',$slug_kategori_pengaduan);
		$this->db->order_by('id_kategori_pengaduan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_kategori_pengaduan) {
		$this->db->select('*');
		$this->db->from('kategori_pengaduan');
		$this->db->where('id_kategori_pengaduan',$id_kategori_pengaduan);
		$this->db->order_by('id_kategori_pengaduan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('kategori_pengaduan',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kategori_pengaduan',$data['id_kategori_pengaduan']);
		$this->db->update('kategori_pengaduan',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kategori_pengaduan',$data['id_kategori_pengaduan']);
		$this->db->delete('kategori_pengaduan',$data);
	}
}

/* End of file Kategori_pengaduan_model.php */
/* Location: ./application/models/Kategori_pengaduan_model.php */