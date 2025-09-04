<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}


	// Listing data
	public function listing() {
		$this->db->select('profil_rw.*,
			rw.nama_rw,kelurahan.nama_kelurahan');
		$this->db->from('profil_rw');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = profil_rw.id_kelurahan','LEFT');
		$this->db->join('rw','rw.id_rw = profil_rw.id_rw','LEFT');
		$this->db->order_by('id_profil_rw','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	
}

/* End of file Rw_model.php */
/* Location: ./application/models/Rw_model.php */