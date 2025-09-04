<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_kegiatan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('jenis_kegiatan');
		$this->db->order_by('id_jenis_keg','asc');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data
	public function detail($id_jenis_keg) {
		$this->db->select('*');
		$this->db->from('jenis_kegiatan');
		$this->db->where('id_jenis_keg',$id_jenis_keg);
		$this->db->order_by('id_jenis_keg','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('jenis_kegiatan',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_jenis_keg',$data['id_jenis_keg']);
		$this->db->update('jenis_kegiatan',$data);
	}

	
	// Delete
	public function delete($data) {
		$this->db->where('id_jenis_keg',$data['id_jenis_keg']);
		$this->db->delete('jenis_kegiatan',$data);
	}
}

/* End of file Galeri_model.php */
/* Location: ./application/models/Galeri_model.php */