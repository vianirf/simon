<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agama_model extends CI_Model {

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('agama');
		$this->db->order_by('id_agama','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_agama) {
		$this->db->select('*');
		$this->db->from('agama');
		$this->db->where('id_agama',$id_agama);
		$this->db->order_by('id_agama','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('agama',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_agama',$data['id_agama']);
		$this->db->update('agama',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_agama',$data['id_agama']);
		$this->db->delete('agama',$data);
	}

}

/* End of file Agama_model.php */
/* Location: ./application/models/Agama_model.php */