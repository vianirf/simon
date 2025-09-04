<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('kontak');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_kontak) {
		$this->db->select('*');
		$this->db->from('kontak');
		$this->db->where('slug_kontak',$slug_kontak);
		$this->db->order_by('id_kontak','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_kontak) {
		$this->db->select('*');
		$this->db->from('kontak');
		$this->db->where('id_kontak',$id_kontak);
		$this->db->order_by('id_kontak','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('kontak',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kontak',$data['id_kontak']);
		$this->db->update('kontak',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kontak',$data['id_kontak']);
		$this->db->delete('kontak',$data);
	}
}

/* End of file Kontak_model.php */
/* Location: ./application/models/Kontak_model.php */