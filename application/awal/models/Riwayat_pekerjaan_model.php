<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_pekerjaan_model extends CI_Model {
	
	// Listing 
	public function listing() {
		$this->db->select('riwayat_pekerjaan.*, member.nama, puskesmas.nama_puskesmas, puskesmas.kode_puskesmas, kecamatan.nama_kecamatan, kabupaten.nama_kabupaten, provinsi.nama_provinsi');
		$this->db->from('riwayat_pekerjaan');
		$this->db->join('member','member.id_member = riwayat_pekerjaan.id_member','INNER');
		$this->db->join('provinsi', 'provinsi.id_provinsi = riwayat_pekerjaan.id_provinsi', 'left');
		$this->db->join('kabupaten', 'kabupaten.id_kabupaten = riwayat_pekerjaan.id_kabupaten', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = riwayat_pekerjaan.id_kecamatan', 'left');
		$this->db->join('puskesmas', 'puskesmas.id_puskesmas = riwayat_pekerjaan.id_puskesmas', 'left');
		$this->db->order_by('id_riwayat_pekerjaan','DESC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Listing permember
	public function member($id_member) {
		$this->db->select('riwayat_pekerjaan.*, member.nama, puskesmas.nama_puskesmas, puskesmas.kode_puskesmas, kecamatan.nama_kecamatan, kabupaten.nama_kabupaten, provinsi.nama_provinsi');
		$this->db->from('riwayat_pekerjaan');
		$this->db->join('member','member.id_member = riwayat_pekerjaan.id_member','INNER');
		$this->db->join('provinsi', 'provinsi.id_provinsi = riwayat_pekerjaan.id_provinsi', 'left');
		$this->db->join('kabupaten', 'kabupaten.id_kabupaten = riwayat_pekerjaan.id_kabupaten', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = riwayat_pekerjaan.id_kecamatan', 'left');
		$this->db->join('puskesmas', 'puskesmas.id_puskesmas = riwayat_pekerjaan.id_puskesmas', 'left');
		$this->db->where('riwayat_pekerjaan.id_member',$id_member);
		$this->db->order_by('id_riwayat_pekerjaan','ASC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Detail
	public function detail($id_riwayat_pekerjaan) {
		$this->db->select('riwayat_pekerjaan.*, member.nama, puskesmas.nama_puskesmas, puskesmas.kode_puskesmas, kecamatan.nama_kecamatan, kabupaten.nama_kabupaten, provinsi.nama_provinsi');
		$this->db->from('riwayat_pekerjaan');
		$this->db->join('member','member.id_member = riwayat_pekerjaan.id_member','INNER');
		$this->db->join('provinsi', 'provinsi.id_provinsi = riwayat_pekerjaan.id_provinsi', 'left');
		$this->db->join('kabupaten', 'kabupaten.id_kabupaten = riwayat_pekerjaan.id_kabupaten', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = riwayat_pekerjaan.id_kecamatan', 'left');
		$this->db->join('puskesmas', 'puskesmas.id_puskesmas = riwayat_pekerjaan.id_puskesmas', 'left');
		$this->db->where('id_riwayat_pekerjaan', $id_riwayat_pekerjaan);
		$query = $this->db->get();
		return $query->row();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('riwayat_pekerjaan',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_riwayat_pekerjaan',$data['id_riwayat_pekerjaan']);
		$this->db->update('riwayat_pekerjaan',$data);
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_riwayat_pekerjaan',$data['id_riwayat_pekerjaan']);
		$this->db->delete('riwayat_pekerjaan',$data);
	}

}

/* End of file Riwayat_pekerjaan_model.php */
/* Location: ./application/models/Riwayat_pekerjaan_model.php */