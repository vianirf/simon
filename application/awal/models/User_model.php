<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('users');
		$this->db->order_by('id_user','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function asesor() {
		$this->db->select('users.*,
								profil_asesor.gelar_depan,
								profil_asesor.gelar_belakang');
		$this->db->from('users');
		$this->db->join('profil_asesor','profil_asesor.id_user = users.id_user','LEFT');
		$this->db->where('akses_level','Asesor');
		$this->db->order_by('id_user','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_user) {
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('id_user',$id_user);
		$this->db->order_by('id_user','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function profil_asesor($id_user) {
		$this->db->select('*');
		$this->db->from('profil_asesor');
		$this->db->where('id_user',$id_user);
		$this->db->order_by('id_user','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('users',$data);
	}

	// Tambah
	public function tambah_asesor($data) {
		$this->db->insert('profil_asesor',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_user',$data['id_user']);
		$this->db->update('users',$data);
	}

	// Edit
	public function edit_asesor($data) {
		$this->db->where('id_user',$data['id_user']);
		$this->db->update('profil_asesor',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_user',$data['id_user']);
		$this->db->delete('users',$data);
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */