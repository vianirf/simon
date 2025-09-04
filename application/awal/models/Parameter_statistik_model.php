<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parameter_statistik_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('parameter_statistik');
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kategori_statistik_top($id_kategori_statistik) {
		$this->db->select('*');
		$this->db->from('parameter_statistik');
		$this->db->where('id_kategori_statistik',$id_kategori_statistik);
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read data
	public function kategori_statistik($id_kategori_statistik) {
		$this->db->select('*');
		$this->db->from('parameter_statistik');
		$this->db->where('id_kategori_statistik',$id_kategori_statistik);
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function statistik_home($id_statistik) {
		$this->db->select('SUM(nilai) AS nilai_total');
		$this->db->from('parameter_statistik');
		$this->db->where('id_statistik',$id_statistik);
		$this->db->order_by('urutan','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_parameter_statistik) {
		$this->db->select('*');
		$this->db->from('parameter_statistik');
		$this->db->where('id_parameter_statistik',$id_parameter_statistik);
		$this->db->order_by('id_parameter_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('parameter_statistik',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_parameter_statistik',$data['id_parameter_statistik']);
		$this->db->update('parameter_statistik',$data);
	}

	// Edit
	public function edit2($data2) {
		$this->db->where('id_parameter_statistik',$data2['id_parameter_statistik']);
		$this->db->update('parameter_statistik',$data2);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_parameter_statistik',$data['id_parameter_statistik']);
		$this->db->delete('parameter_statistik',$data);
	}

	// Delete
	public function delete_data($data) {
		$this->db->where('id_statistik',$data['id_statistik']);
		$this->db->delete('parameter_statistik',$data);
	}
}

/* End of file Parameter_statistik_model.php */
/* Location: ./application/models/Parameter_statistik_model.php */