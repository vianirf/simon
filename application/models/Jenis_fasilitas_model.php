<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_fasilitas_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('jenis_fasilitas');
		$this->db->order_by('id_jenis_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}

	

	// Detail data
	public function detail($id_jenis_fasilitas) {
		$this->db->select('*');
		$this->db->from('jenis_fasilitas');
		$this->db->where('id_jenis_fasilitas',$id_jenis_fasilitas);
		$this->db->order_by('id_jenis_fasilitas','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('jenis_fasilitas',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_jenis_fasilitas',$data['id_jenis_fasilitas']);
		$this->db->update('jenis_fasilitas',$data);
	}

	
	// Delete
	public function delete($data) {
		$this->db->where('id_jenis_fasilitas',$data['id_jenis_fasilitas']);
		$this->db->delete('jenis_fasilitas',$data);
	}
}

/* End of file Galeri_model.php */
/* Location: ./application/models/Galeri_model.php */