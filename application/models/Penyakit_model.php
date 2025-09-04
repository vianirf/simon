<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penyakit_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('penyakit');
		$this->db->order_by('id_penyakit','asc');
		$query = $this->db->get();
		return $query->result();
	}

	

	// Detail data
	public function detail($id_penyakit) {
		$this->db->select('*');
		$this->db->from('penyakit');
		$this->db->where('id_penyakit',$id_penyakit);
		$this->db->order_by('id_penyakit','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('penyakit',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_penyakit',$data['id_penyakit']);
		$this->db->update('penyakit',$data);
	}

	
	// Delete
	public function delete($data) {
		$this->db->where('id_penyakit',$data['id_penyakit']);
		$this->db->delete('penyakit',$data);
	}
}

/* End of file Galeri_model.php */
/* Location: ./application/models/Galeri_model.php */