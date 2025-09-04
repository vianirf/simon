<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelurahan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('kelurahan.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kelurahan');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kelurahan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->group_by('kelurahan.id_kelurahan');
		$this->db->order_by('id_kelurahan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function aktif() {
		$this->db->select('kelurahan.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kelurahan');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kelurahan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->group_by('kelurahan.id_kelurahan');
		$this->db->where('kelurahan.aktif',1);
		$this->db->order_by('nama_kelurahan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data provinsi
	public function provinsi($id_provinsi) {
		$this->db->select('kelurahan.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kelurahan');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kelurahan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->group_by('kelurahan.id_kelurahan');
		$this->db->where('kabupaten.id_provinsi',$id_provinsi);
		$this->db->order_by('id_kelurahan','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data provinsi
	public function kecamatan($id_kecamatan) {
		$this->db->select('kelurahan.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('kelurahan');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kelurahan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = kabupaten.id_provinsi','LEFT');
		$this->db->group_by('kelurahan.id_kelurahan');
		$this->db->where('kelurahan.id_kecamatan',$id_kecamatan);
		$this->db->order_by('id_kelurahan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing kelurahan per kecamatan
	public function bykecamatan($id_kecamatan) {
		$this->db->select('kelurahan.*,kecamatan.nama_kecamatan,kecamatan.id_kecamatan');
		$this->db->from('kelurahan');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kelurahan.id_kecamatan','INNER');
		$this->db->where('kelurahan.id_kecamatan',$id_kecamatan);
		$this->db->order_by('kelurahan.kelurahan_id','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_kelurahan) {
		$this->db->select('*');
		$this->db->from('kelurahan');
		$this->db->where('id_kelurahan',$id_kelurahan);
		$this->db->order_by('id_kelurahan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function kelurahan_id($kelurahan_id) {
		$this->db->select('*');
		$this->db->from('kelurahan');
		$this->db->where('kelurahan_id',$kelurahan_id);
		$this->db->order_by('id_kelurahan','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	// Detail data
	public function nama($nama_kelurahan) {
		$this->db->select('*');
		$this->db->from('kelurahan');
		$this->db->where('nama_kelurahan',strtoupper($nama_kelurahan));
		$this->db->order_by('id_kelurahan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// De

	// Tambah
	public function tambah($data) {
		$this->db->insert('kelurahan',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_kelurahan',$data['id_kelurahan']);
		$this->db->update('kelurahan',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_kelurahan',$data['id_kelurahan']);
		$this->db->delete('kelurahan',$data);
	}
}

/* End of file Kelurahan_model.php */
/* Location: ./application/models/Kelurahan_model.php */