<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('petugas.*,m_jabatan.nama_jabatan');
		$this->db->from('petugas');
		$this->db->join('m_jabatan', 'm_jabatan.id_jabatan = petugas.id_jabatan', 'left');
		$this->db->order_by('id_petugas','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_petugas) {
		$this->db->select('petugas.*,m_jabatan.nama_jabatan');
		$this->db->from('petugas');
		$this->db->join('m_jabatan', 'm_jabatan.id_jabatan = petugas.id_jabatan', 'left');
		$this->db->where('id_petugas',$id_petugas);
		$this->db->order_by('id_petugas','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	// Detail data
	public function tampil($id_rw,$id_kelurahan,$tahun) {
		$this->db->select('petugas.*,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('petugas');
		$this->db->join('rw', 'rw.id_rw = petugas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = petugas.id_kelurahan', 'left');
		$this->db->where(array(
			'petugas.id_kelurahan'	=> $id_kelurahan,
			'petugas.id_rw'			=> $id_rw,
			'petugas.data_tahun' 	=> $tahun));
		$this->db->order_by('id_profil_rw','DESC');
		$query = $this->db->get();
		return $query->result();
	}


	// Tambah
	public function tambah($data) {
		$this->db->insert('petugas',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_petugas',$data['id_petugas']);
		$this->db->update('petugas',$data);
	}

	// Check
	public function check($id_kelurahan,$id_rw,$tahun)
	{
		$this->db->select('*');
		$this->db->from('petugas');
		$this->db->where('id_kelurahan', $id_kelurahan);
		$this->db->where('id_rw', $id_rw);
		$this->db->where('data_tahun', $tahun);
		$query = $this->db->get();
		return $query->row();
	}


	// Delete
	public function delete($data) {
		$this->db->where('id_petugas',$data['id_petugas']);
		$this->db->delete('petugas',$data);
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */