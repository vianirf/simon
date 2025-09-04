<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Counter_member_model extends CI_Model {
	
	public function __construct() {
		$this->load->database();
	}
	
	// Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('counter_member');
		$this->db->order_by('id_counter_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Listing
	public function gelombang($id_gelombang) {
		$this->db->select('*');
		$this->db->from('counter_member');
		$this->db->order_by('id_counter_member','DESC');
		$this->db->where('id_gelombang', $id_gelombang);
		$query = $this->db->get();
		return $query->row();
	}
		
	// Detail
	public function detail($id_counter_member) {
		$this->db->select('*');
		$this->db->from('counter_member');
		$this->db->where('id_counter_member',$id_counter_member);
		$this->db->order_by('id_counter_member','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('counter_member',$data);
	}

	// Tambah
	public function tambah_gelombang($data2) {
		$this->db->insert('counter_member',$data2);
	}
	
	
	// Edit
	public function edit($data) {
		$this->db->where('id_counter_member',$data['id_counter_member']);
		$this->db->update('counter_member',$data);
	}
	
	// Check update
	public function edit_gelombang($data2) {
		$this->db->where('id_gelombang',$data2['id_gelombang']);
		$this->db->update('counter_member',$data2);
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_counter_member',$data['id_counter_member']);
		$this->db->delete('counter_member',$data);
	}
}