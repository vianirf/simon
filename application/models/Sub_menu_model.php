<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sub_menu_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('sub_menu.*, menu.nama_menu, menu.link AS link_menu');
		$this->db->from('sub_menu');
		$this->db->join('menu','menu.id_menu = sub_menu.id_menu','LEFT');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data menu
	public function menu($id_menu) {
		$this->db->select('sub_menu.*, menu.nama_menu, menu.link AS link_menu');
		$this->db->from('sub_menu');
		$this->db->join('menu','menu.id_menu = sub_menu.id_menu','LEFT');
		$this->db->where('sub_menu.id_menu',$id_menu);
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function read($slug_sub_menu) {
		$this->db->select('*');
		$this->db->from('sub_menu');
		$this->db->where('slug_sub_menu',$slug_sub_menu);
		$this->db->order_by('id_sub_menu','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_sub_menu) {
		$this->db->select('*');
		$this->db->from('sub_menu');
		$this->db->where('id_sub_menu',$id_sub_menu);
		$this->db->order_by('id_sub_menu','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('sub_menu',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_sub_menu',$data['id_sub_menu']);
		$this->db->update('sub_menu',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_sub_menu',$data['id_sub_menu']);
		$this->db->delete('sub_menu',$data);
	}

	// Delete
	public function delete_menu($data) {
		$this->db->where('id_menu',$data['id_menu']);
		$this->db->delete('sub_menu',$data);
	}
}

/* End of file Sub_sub_menu_model.php */
/* Location: ./application/models/Sub_sub_menu_model.php */