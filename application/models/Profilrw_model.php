<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profilrw_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('profile_rw.*,rw.rw,kelurahan.nama_kelurahan,petugas.nama,petugas.kontak,petugas.foto');
		$this->db->from('profile_rw');
		$this->db->join('rw', 'rw.id_rw = profile_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profile_rw.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_petugas = profile_rw.id_petugas', 'left');
		$this->db->order_by('kelurahan.nama_kelurahan','ASC');
		$this->db->order_by('rw.rw','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_profil_rw) {
		$this->db->select('profile_rw.*,rw.rw,kelurahan.nama_kelurahan,petugas.nama');
		$this->db->from('profile_rw');
		$this->db->join('rw', 'rw.id_rw = profile_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profile_rw.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_petugas = profile_rw.id_petugas', 'left');
		$this->db->where('id_profil_rw',$id_profil_rw);
		$this->db->order_by('id_profil_rw','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	// Detail data
	public function tampil($id_rw,$id_kelurahan,$tahun) {
		$this->db->select('profile_rw.*,rw.rw,kelurahan.nama_kelurahan,petugas.nama,petugas.foto,petugas.kontak');
		$this->db->from('profile_rw');
		$this->db->join('rw', 'rw.id_rw = profile_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profile_rw.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_petugas = profile_rw.id_petugas', 'left');
		$this->db->where(array(
			'profile_rw.id_kelurahan'	=> $id_kelurahan,
			'profile_rw.id_rw'			=> $id_rw,
			'profile_rw.data_tahun' 	=> $tahun));
		$this->db->order_by('id_profil_rw','DESC');
		$query = $this->db->get();
		return $query->result();
	}


	// Tambah
	public function tambah($data) {
		$this->db->insert('profile_rw',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_profil_rw',$data['id_profil_rw']);
		$this->db->update('profile_rw',$data);
	}

	// Check
	public function check($id_kelurahan,$id_rw,$tahun)
	{
		$this->db->select('*');
		$this->db->from('profile_rw');
		$this->db->where('id_kelurahan', $id_kelurahan);
		$this->db->where('id_rw', $id_rw);
		$this->db->where('data_tahun', $tahun);
		$query = $this->db->get();
		return $query->row();
	}



	// Delete
	public function delete($data) {
		$this->db->where('id_profil_rw',$data['id_profil_rw']);
		$this->db->delete('profile_rw',$data);
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */