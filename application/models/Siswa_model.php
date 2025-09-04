<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa_model extends CI_Model {
	
	public function __construct() {
		$this->load->database();
	}
	
	// Listing
	public function listing() {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Tahun
	public function tahun($tahun) {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where('siswa.tahun',$tahun);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Tahun
	public function diterima_tahun($tahun) {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where(array(	'siswa.tahun'			=> $tahun,
								'siswa.status_siswa'	=> 'Diterima'));
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Gelombang
	public function gelombang($id_gelombang) {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where('siswa.id_gelombang',$id_gelombang);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing
	public function akhir() {
		$this->db->select('*');
		$this->db->from('siswa');
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing
	public function akhir_total() {
		$this->db->select('*');
		$this->db->from('siswa');
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Pending
	public function pending() {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where('status_siswa','Pending');
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Listing nama
	public function nama() {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->order_by('nama','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Semua siswa
	public function home() {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where(array('status_siswa'=>'Yes','status_testimoni' => 'Yes'));
		$this->db->where('gambar <>',NULL);
		$this->db->limit(12);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Semua siswa
	public function semua_siswa($limit,$start) {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where('status_siswa','Yes');
		$this->db->where('gambar <> ','');
		$this->db->limit($limit, $start);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// Listing
	public function total_siswa() {
		$this->db->select('*');
		$this->db->from('siswa');
		$this->db->where('status_siswa','Yes');
		$this->db->where('gambar <> ','');
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->num_rows();
	}
	
	// Get daftar
	public function daftar($email,$password_hint) {
		$this->db->select('*');
		$this->db->from('siswa');
		$this->db->where(array(	'email'			=> $email,
								'password_hint'	=> $password_hint));
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Get change
	public function change($password,$id_siswa) {
		$this->db->select('*');
		$this->db->from('siswa');
		$this->db->where(array(	'id_siswa'	=> $id_siswa,
								'password'	=> $password));
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Detail
	public function detail($id_siswa) {
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran,
						provinsi.nama AS nama_provinsi, kabupaten.nama AS nama_kabupaten,
						kecamatan.nama AS nama_kecamatan');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->join('provinsi','provinsi.id_prov= siswa.id_prov','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kab= siswa.id_kab','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kec= siswa.id_kec','LEFT');
		$this->db->where('id_siswa',$id_siswa);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Detail
	public function email($email) {
		$this->db->select('*');
		$this->db->from('siswa');
		$this->db->where('email',$email);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('siswa',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_siswa',$data['id_siswa']);
		$this->db->update('siswa',$data);
	}
	
	// Check delete
	public function check($id_siswa) {
		$query = $this->db->get_where('produk',array('id_siswa' => $id_siswa));
		return $query->num_rows();
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_siswa',$data['id_siswa']);
		$this->db->delete('siswa',$data);
	}
}