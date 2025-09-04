<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Puskesmas_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('puskesmas.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('puskesmas');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = puskesmas.id_provinsi','LEFT');
		$this->db->group_by('puskesmas.id_puskesmas');
		$this->db->order_by('id_puskesmas','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function aktif() {
		$this->db->select('puskesmas.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('puskesmas');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = puskesmas.id_provinsi','LEFT');
		$this->db->group_by('puskesmas.id_puskesmas');
		$this->db->where('puskesmas.aktif',1);
		$this->db->order_by('id_puskesmas','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Total
	public function total()
	{
		$this->db->select('COUNT(*) AS total');
		$this->db->from('puskesmas');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function provinsi($slug_provinsi) {
		$this->db->select('*');
		$this->db->from('puskesmas');
		$this->db->where('puskesmas.slug_provinsi',$slug_provinsi);
		$this->db->order_by('id_puskesmas','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function detail_provinsi($slug_provinsi) {
		$this->db->select('puskesmas.*,COUNT(id_puskesmas) AS total');
		$this->db->from('puskesmas');
		$this->db->where('puskesmas.slug_provinsi',$slug_provinsi);
		$this->db->order_by('id_puskesmas','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function provinsi_all() {
		$this->db->select('puskesmas.*, count(puskesmas.id_puskesmas) AS jumlah');
		$this->db->from('puskesmas');
		$this->db->group_by('puskesmas.slug_provinsi');
		$this->db->order_by('id_puskesmas','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_kecamatan) {
		$this->db->select('puskesmas.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('puskesmas');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = puskesmas.id_provinsi','LEFT');
		$this->db->group_by('puskesmas.id_puskesmas');
		$this->db->order_by('id_puskesmas','ASC');
		$this->db->where('id_puskesmas',$id_kecamatan);
		$query = $this->db->get();
		return $query->row();
	}

	// Check
	public function check($kode_puskesmas)
	{
		$this->db->select('*');
		$this->db->from('puskesmas');
		$this->db->where('kode_puskesmas', $kode_puskesmas);
		$query = $this->db->get();
		return $query->row();
	}

	// Check
	public function puskesmas($id_kecamatan)
	{
		$this->db->select('*');
		$this->db->from('puskesmas');
		$this->db->where('id_kecamatan', $id_kecamatan);
		$query = $this->db->get();
		return $query->result();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('puskesmas',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_puskesmas',$data['id_puskesmas']);
		$this->db->update('puskesmas',$data);
	}

	// Edit
	public function edit_kode_puskesmas($data) {
		$this->db->where('kode_puskesmas',$data['kode_puskesmas']);
		$this->db->update('puskesmas',$data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_puskesmas',$data['id_puskesmas']);
		$this->db->delete('puskesmas',$data);
	}
}

/* End of file Puskesmas_model.php */
/* Location: ./application/models/Puskesmas_model.php */