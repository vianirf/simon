<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_bidang_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('kategori_bidang');
		$this->db->order_by('id_kategori_bidang','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_kategori_bidang) {
		$this->db->select('*');
		$this->db->from('kategori_bidang');
		$this->db->where('id_kategori_bidang',$id_kategori_bidang);
		$this->db->order_by('id_kategori_bidang','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function read($slug_kategori_bidang) {
		$this->db->select('*');
		$this->db->from('kategori_bidang');
		$this->db->where('slug_kategori_bidang',$slug_kategori_bidang);
		$this->db->order_by('id_kategori_bidang','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('kategori_bidang',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kategori_bidang',$data['id_kategori_bidang']);
		$this->db->update('kategori_bidang',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kategori_bidang',$data['id_kategori_bidang']);
		$this->db->delete('kategori_bidang',$data);
	}
}

/* End of file Kategori_bidang_model.php */
/* Location: ./application/models/Kategori_bidang_model.php */