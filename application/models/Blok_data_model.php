<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blok_data_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('blok_data');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_blok_data) {
		$this->db->select('*');
		$this->db->from('blok_data');
		$this->db->where('id_blok_data',$id_blok_data);
		$this->db->order_by('id_blok_data','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function read($slug_blok_data) {
		$this->db->select('*');
		$this->db->from('blok_data');
		$this->db->where('slug_blok_data',$slug_blok_data);
		$this->db->order_by('id_blok_data','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('blok_data',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_blok_data',$data['id_blok_data']);
		$this->db->update('blok_data',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_blok_data',$data['id_blok_data']);
		$this->db->delete('blok_data',$data);
	}
}

/* End of file Blok_data_model.php */
/* Location: ./application/models/Blok_data_model.php */