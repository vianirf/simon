<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rw_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('rw.*,
			kelurahan.nama_kelurahan');
		$this->db->from('rw');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = rw.id_kelurahan','LEFT');
		$this->db->group_by('rw.id_kelurahan');
		$this->db->order_by('rw','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_rw() {
		$this->db->select('rw.*,
			kelurahan.nama_kelurahan');
		$this->db->from('rw');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = rw.id_kelurahan','LEFT');
		$this->db->order_by('id_kelurahan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing rwperkelurahan
	public function bykelurahan($id_kelurahan) {
		$this->db->select('rw.*,kelurahan.nama_kelurahan,kelurahan.id_kelurahan');
		$this->db->from('rw');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = rw.id_kelurahan','INNER');
		$this->db->where('rw.id_kelurahan',$id_kelurahan);
		$this->db->order_by('rw.rw_id','ASC');
		$query = $this->db->get();
		return $query->result();
	}


	// Check
	public function check($id_kelurahan,$rw)
	{
		$this->db->select('*');
		$this->db->from('rw');
		$this->db->where('id_kelurahan', $id_kelurahan);
		$this->db->where('rw', $rw);
		$query = $this->db->get();
		return $query->row();
	}

	// Check
	public function detail($id_rw)
	{
		$this->db->select('*');
		$this->db->from('rw');
		$this->db->where('id_rw', $id_rw);
		$query = $this->db->get();
		return $query->row();
	}

	public function tambah($data)
	{
		$this->db->insert('rw', $data);
	}

	public function nambah($data)
	{
		$this->db->insert('profil_rwku', $data);
	}

	// Edit
	public function edit($data)
	{
		$this->db->where('id_rw', $data['id_rw']);
		$this->db->update('rw', $data);
	}

	// Delete
	public function delete($data)
	{
		$this->db->where('id_rw', $data['id_rw']);
		$this->db->delete('rw', $data);
	}
}

/* End of file Rw_model.php */
/* Location: ./application/models/Rw_model.php */