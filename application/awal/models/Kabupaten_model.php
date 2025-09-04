<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kabupaten_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('kabupaten.*,
						provinsi.nama_provinsi');
		$this->db->from('kabupaten');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->order_by('id_kabupaten','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Aktif
	public function aktif() {
		$this->db->select('kabupaten.*,
						provinsi.nama_provinsi');
		$this->db->from('kabupaten');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->where('kabupaten.aktif',1);
		$this->db->order_by('id_kabupaten','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data provinsi
	public function provinsi($id_provinsi) {
		$this->db->select('kabupaten.*,
						provinsi.nama_provinsi');
		$this->db->from('kabupaten');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->where('kabupaten.id_provinsi',$id_provinsi);
		$this->db->order_by('id_kabupaten','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function nama_kabupaten($nama_kabupaten) {
		$this->db->select('*');
		$this->db->from('kabupaten');
		$this->db->like('nama_kabupaten',$nama_kabupaten);
		$this->db->order_by('id_kabupaten','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_kabupaten) {
		$this->db->select('*');
		$this->db->from('kabupaten');
		$this->db->where('id_kabupaten',$id_kabupaten);
		$this->db->order_by('id_kabupaten','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('kabupaten',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kabupaten',$data['id_kabupaten']);
		$this->db->update('kabupaten',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kabupaten',$data['id_kabupaten']);
		$this->db->delete('kabupaten',$data);
	}
}

/* End of file Kabupaten_model.php */
/* Location: ./application/models/Kabupaten_model.php */