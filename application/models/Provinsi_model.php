<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Provinsi_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('provinsi');
		$this->db->order_by('id_provinsi','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function provinsi($id_provinsi) {
		$this->db->select('*');
		$this->db->from('provinsi');
		$this->db->where('id_provinsi',$id_provinsi);
		$this->db->order_by('id_provinsi','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function kelurahan($id_provinsi) {
		$this->db->select('*');
		$this->db->from('kelurahan');
		$this->db->where('SUBSTR(kelurahan.id_kelurahan,1,2) ', $id_provinsi);
		$this->db->order_by('kelurahan.nama_kelurahan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Test
	public function test($id_provinsi)
	{
		$this->db->select('*');
		$this->db->from('kelurahan');
		$this->db->where('SUBSTR(kelurahan.id_kelurahan,1,2) ', $id_provinsi);
		$this->db->group_by('kelurahan.id_kelurahan');
		$this->db->order_by('kelurahan.nama_kelurahan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function aktif() {
		$this->db->select('*');
		$this->db->from('provinsi');
		$this->db->where('aktif',1);
		$this->db->order_by('id_provinsi','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function read($kode_highmap) {
		$this->db->select('*');
		$this->db->from('provinsi');
		$this->db->where('kode_highmap',$kode_highmap);
		$this->db->order_by('id_provinsi','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_provinsi) {
		$this->db->select('*');
		$this->db->from('provinsi');
		$this->db->where('id_provinsi',$id_provinsi);
		$this->db->order_by('id_provinsi','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('provinsi',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_provinsi',$data['id_provinsi']);
		$this->db->update('provinsi',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_provinsi',$data['id_provinsi']);
		$this->db->delete('provinsi',$data);
	}
}

/* End of file Provinsi_model.php */
/* Location: ./application/models/Provinsi_model.php */