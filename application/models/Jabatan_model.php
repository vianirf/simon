<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here

		$this->load->database();
	}


	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('m_jabatan');
		$this->db->order_by('id_jabatan','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	

	public function detail($id_jabatan)
	{
		$query = $this->db->get_where('m_jabatan',array('id_jabatan'=>$id_jabatan));
		return $query->row();
	}

	public function tambah($data)
	{
		$this->db->insert('m_jabatan',$data);
	}

	public function edit($data)
	{
		$this->db->where('id_jabatan', $data['id_jabatan']);
		$this->db->update('m_jabatan', $data);
	}

	public function delete($data)
	{
		$this->db->where('id_jabatan', $data['id_jabatan']);
		$this->db->delete('m_jabatan', $data);
	}


	

}

/* End of file Brosur_model.php */
/* Location: ./application/models/Brosur_model.php */