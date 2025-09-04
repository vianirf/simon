<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('menu');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_menu) {
		$this->db->select('*');
		$this->db->from('menu');
		$this->db->where('slug_menu',$slug_menu);
		$this->db->order_by('id_menu','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_menu) {
		$this->db->select('*');
		$this->db->from('menu');
		$this->db->where('id_menu',$id_menu);
		$this->db->order_by('id_menu','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('menu',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_menu',$data['id_menu']);
		$this->db->update('menu',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_menu',$data['id_menu']);
		$this->db->delete('menu',$data);
	}
}

/* End of file Menu_model.php */
/* Location: ./application/models/Menu_model.php */