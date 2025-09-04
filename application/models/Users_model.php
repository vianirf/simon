<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('users.*,groups.description,users_groups.id AS id_users_group');
		$this->db->from('users');
		$this->db->join('users_groups','users_groups.user_id = users.id','LEFT');
		$this->db->join('groups','groups.id = users_groups.group_id','LEFT');
		$this->db->group_by('users.id');
		$this->db->order_by('id','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id) {
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('id',$id);
		$this->db->order_by('id','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail_log($id_log) {
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('id',$id_log);
		$this->db->order_by('id','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function username($username) {
		$this->db->select('users.*,groups.description,users_groups.id AS id_users_group');
		$this->db->from('users');
		$this->db->join('users_groups','users_groups.user_id = users.id');
		$this->db->join('groups','groups.id = users_groups.group_id');
		$this->db->where('username',$username);
		$this->db->or_where('email',$username);
		$this->db->order_by('users.id','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function check($password) {
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('password',$password);
		$this->db->order_by('id','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('users',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id',$data['id']);
		$this->db->update('users',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id',$data['id']);
		$this->db->delete('users',$data);
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */