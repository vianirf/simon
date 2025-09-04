<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keluarga_model extends CI_Model {

	public function __construct() {
		$this->load->database();
	}

	public function hubkel()
	{
		$this->db->select('*');
		$this->db->from('hubkel');
		$this->db->order_by('urutan', 'asc');

		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Listing 
	public function listing() {
		$this->db->select('keluarga.*, member.nama, hubkel.nama_hubkel, agama.nama_agama');
		$this->db->from('keluarga');
		$this->db->join('member','member.id_member = keluarga.id_member','INNER');
		$this->db->join('hubkel', 'hubkel.id_hubkel = keluarga.id_hubkel', 'left');
		$this->db->join('agama', 'agama.id_agama = keluarga.id_agama', 'left');
		$this->db->order_by('id_keluarga','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Listing permember
	public function member($id_member) {
		$this->db->select('keluarga.*, member.nama, hubkel.nama_hubkel, agama.nama_agama');
		$this->db->from('keluarga');
		$this->db->join('member','member.id_member = keluarga.id_member','INNER');
		$this->db->join('hubkel', 'hubkel.id_hubkel = keluarga.id_hubkel', 'left');
		$this->db->join('agama', 'agama.id_agama = keluarga.id_agama', 'left');
		$this->db->where('keluarga.id_member',$id_member);
		$this->db->order_by('id_keluarga','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Detail
	public function detail($id_keluarga) {
		$this->db->select('keluarga.*, member.nama, hubkel.nama_hubkel, agama.nama_agama');
		$this->db->from('keluarga');
		$this->db->join('member','member.id_member = keluarga.id_member','INNER');
		$this->db->join('hubkel', 'hubkel.id_hubkel = keluarga.id_hubkel', 'left');
		$this->db->join('agama', 'agama.id_agama = keluarga.id_agama', 'left');
		$this->db->where('id_keluarga', $id_keluarga);

		$query = $this->db->get();
		return $query->row_array();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('keluarga',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_keluarga',$data['id_keluarga']);
		$this->db->update('keluarga',$data);
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_keluarga',$data['id_keluarga']);
		$this->db->delete('keluarga',$data);
	}
}