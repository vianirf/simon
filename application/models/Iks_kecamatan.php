<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iks_kecamatan_model extends CI_Model {
	
	public function __construct() {
		$this->load->database();
	}
	
	// Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing
	public function check($tahun,$bulan) {
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Detail
	public function detail($id_iks_kecamatan) {
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->where('id_iks_kecamatan',$id_iks_kecamatan);
		$this->db->order_by('id_iks_kecamatan','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('iks_kecamatan',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_iks_kecamatan',$data['id_iks_kecamatan']);
		$this->db->update('iks_kecamatan',$data);
	}
	
	// Check delete
	public function check($id_iks_kecamatan) {
		$query = $this->db->get_where('produk',array('id_iks_kecamatan' => $id_iks_kecamatan));
		return $query->num_rows();
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_iks_kecamatan',$data['id_iks_kecamatan']);
		$this->db->delete('iks_kecamatan',$data);
	}
}