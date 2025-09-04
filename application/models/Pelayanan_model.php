<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayanan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('pelayanan');
		$this->db->order_by('id_pelayanan','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('pelayanan',$data);
	}

	public function detail($id_pelayanan)
	{
		$query = $this->db->get_where('pelayanan',array('id_pelayanan'=>$id_pelayanan));
		return $query->row();
	}

	public function edit($data)
	{
		$this->db->where('id_pelayanan', $data['id_pelayanan']);
		$this->db->update('pelayanan',$data);

	}

	public function delete($data)
	{
		$this->db->where('id_pelayanan', $data['id_pelayanan']);
		$this->db->delete('pelayanan',$data);
	}

	
}

/* End of file Berita_model.php */
/* Location: ./application/models/Berita_model.php */