<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_sdm_rw_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here

		$this->load->database();
	}


	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('jenis_sdm_rw');
		$this->db->order_by('id_jenis_sdm','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	

	public function detail($id_jenis_sdm)
	{
		$query = $this->db->get_where('jenis_sdm_rw',array('id_jenis_sdm'=>$id_jenis_sdm));
		return $query->row();
	}

	public function tambah($data)
	{
		$this->db->insert('jenis_sdm_rw',$data);
	}

	public function edit($data)
	{
		$this->db->where('id_jenis_sdm', $data['id_jenis_sdm']);
		$this->db->update('jenis_sdm_rw', $data);
	}

	public function delete($data)
	{
		$this->db->where('id_jenis_sdm', $data['id_jenis_sdm']);
		$this->db->delete('jenis_sdm_rw', $data);
	}


	

}

/* End of file Brosur_model.php */
/* Location: ./application/models/Brosur_model.php */