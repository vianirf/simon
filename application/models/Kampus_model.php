<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kampus_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('kampus');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function aktif() {
		$this->db->select('*');
		$this->db->from('kampus');
		$this->db->where('aktif', 1);
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_kampus) {
		$this->db->select('*');
		$this->db->from('kampus');
		$this->db->where('id_kampus',$id_kampus);
		$this->db->order_by('id_kampus','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('kampus',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kampus',$data['id_kampus']);
		$this->db->update('kampus',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kampus',$data['id_kampus']);
		$this->db->delete('kampus',$data);
	}
}

/* End of file Kampus_model.php */
/* Location: ./application/models/Kampus_model.php */