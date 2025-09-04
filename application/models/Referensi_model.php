<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Referensi_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing
	public function listing_agama()
	{
		$this->db->select('*');
		$this->db->from('agama');
		$this->db->order_by('id_agama','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing
	public function listing_provinsi()
	{
		$this->db->select('*');
		$this->db->from('provinsi');
		$this->db->order_by('id_provinsi','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing
	public function listing_kabupaten()
	{
		$this->db->select('kabupaten.*,
						provinsi.nama_provinsi');
		$this->db->from('kabupaten');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->order_by('id_kabupaten','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing
	public function listing_kecamatan()
	{
		$this->db->select('kecamatan.*, 
							kabupaten.nama AS nama_kabupaten, 
							provinsi.nama AS nama_provinsi');
		$this->db->from('kecamatan');
		// join
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi');
		// end join
		$this->db->order_by('id_kecamatan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

}

/* End of file Referensi_model.php */
/* Location: ./application/models/Referensi_model.php */