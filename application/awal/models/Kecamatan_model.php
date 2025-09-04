<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kecamatan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('kecamatan.*,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kecamatan');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->group_by('kecamatan.id_kecamatan');
		$this->db->order_by('id_kecamatan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function aktif() {
		$this->db->select('kecamatan.*,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kecamatan');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->group_by('kecamatan.id_kecamatan');
		$this->db->where('kecamatan.aktif',1);
		$this->db->order_by('nama_kecamatan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function kabupaten($id_kabupaten) {
		$this->db->select('kecamatan.*,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kecamatan');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->where('kecamatan.id_kabupaten', $id_kabupaten);
		$this->db->order_by('nama_kecamatan','ASC');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data provinsi
	public function provinsi($id_provinsi) {
		$this->db->select('kecamatan.*,
						kabupaten.nama_kabupaten,
						provinsi.id_provinsi,
						provinsi.nama_provinsi');
		$this->db->from('kecamatan');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = SUBSTR(kecamatan.id_kecamatan,1,2)','LEFT');
		$this->db->group_by('kecamatan.id_kecamatan');
		$this->db->where('kabupaten.id_provinsi',$id_provinsi);
		$this->db->order_by('id_kecamatan','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function nama_kecamatan($nama_kecamatan) {
		$this->db->select('*');
		$this->db->from('kecamatan');
		$this->db->like('nama_kecamatan',$nama_kecamatan);
		$this->db->order_by('id_kecamatan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_kecamatan) {
		$this->db->select('*');
		$this->db->from('kecamatan');
		$this->db->where('id_kecamatan',$id_kecamatan);
		$this->db->order_by('id_kecamatan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// De

	// Tambah
	public function tambah($data) {
		$this->db->insert('kecamatan',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kecamatan',$data['id_kecamatan']);
		$this->db->update('kecamatan',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kecamatan',$data['id_kecamatan']);
		$this->db->delete('kecamatan',$data);
	}
}

/* End of file Kecamatan_model.php */
/* Location: ./application/models/Kecamatan_model.php */