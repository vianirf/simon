<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kegiatan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('kegiatan.*,petugas.nama,jenis_kegiatan.nama_kegiatan,kelurahan.nama_kelurahan,rw.rw');
		$this->db->from('kegiatan');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = kegiatan.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = kegiatan.id_rw', 'left');
		$this->db->join('petugas', 'petugas.id_petugas = kegiatan.id_petugas', 'left');
		$this->db->join('jenis_kegiatan', 'jenis_kegiatan.id_jenis_keg = kegiatan.id_jenis_keg', 'left');
		$this->db->order_by('id_petugas','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_kegiatan) {
		$this->db->select('kegiatan.*,kelurahan.nama_kelurahan,rw.rw,petugas.nama,jenis_kegiatan.nama_kegiatan');
		$this->db->from('kegiatan');
		$this->db->join('petugas', 'petugas.id_petugas = kegiatan.id_petugas', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = kegiatan.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = kegiatan.id_rw', 'left');
		$this->db->join('jenis_kegiatan', 'jenis_kegiatan.id_jenis_keg = kegiatan.id_jenis_keg', 'left');
		$this->db->where('id_kegiatan',$id_kegiatan);
		$this->db->order_by('id_kegiatan','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// List kegiatan beranda
	public function kegiatan_rw($id_rw,$id_kelurahan)
	{
	$this->db->select('count(kegiatan.id_jenis_keg) AS total,jenis_kegiatan.nama_kegiatan,rw.rw,kelurahan.nama_kelurahan,kegiatan.id_rw,kegiatan.id_kelurahan,kegiatan.id_jenis_keg');
		$this->db->from('kegiatan');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = kegiatan.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = kegiatan.id_rw', 'left');
		$this->db->join('jenis_kegiatan', 'jenis_kegiatan.id_jenis_keg = kegiatan.id_jenis_keg', 'left');
		$this->db->where(array(
			'kegiatan.id_rw'=> $id_rw,
			'kegiatan.id_kelurahan'=>$id_kelurahan
			));
		$this->db->group_by('kegiatan.id_jenis_keg','asc');
		$this->db->order_by('id_kegiatan','asc');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data
	public function tampil($id_rw,$id_kelurahan,$id_jenis_keg) {
		$this->db->select('kegiatan.*,jenis_kegiatan.nama_kegiatan,rw.rw,kelurahan.nama_kelurahan,petugas.nama');
		$this->db->from('kegiatan');
		$this->db->join('jenis_kegiatan', 'jenis_kegiatan.id_jenis_keg = kegiatan.id_jenis_keg', 'left');
		$this->db->join('rw', 'rw.id_rw = kegiatan.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = kegiatan.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_petugas = kegiatan.id_petugas', 'left');
		$this->db->where(array('kegiatan.id_rw'=> $id_rw,
			'kegiatan.id_kelurahan'=>$id_kelurahan,
			'kegiatan.id_jenis_keg'=>$id_jenis_keg
			));
		$this->db->order_by('id_jenis_keg','asc');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data
	public function tampil_rw($id_rw,$id_kelurahan,$id_jenis_keg) {
		$this->db->select('kegiatan.*,jenis_kegiatan.nama_kegiatan,rw.rw,kelurahan.nama_kelurahan,petugas.nama');
		$this->db->from('kegiatan');
		$this->db->join('jenis_kegiatan', 'jenis_kegiatan.id_jenis_keg = kegiatan.id_jenis_keg', 'left');
		$this->db->join('rw', 'rw.id_rw = kegiatan.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = kegiatan.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_petugas = kegiatan.id_petugas', 'left');
		$this->db->where(array('kegiatan.id_rw'=> $id_rw,
			'kegiatan.id_kelurahan'=>$id_kelurahan,
			'kegiatan.id_jenis_keg'=>$id_jenis_keg
			));
		$this->db->order_by('id_jenis_keg','asc');
		$query = $this->db->get();
		return $query->row();
	}


	// Tambah
	public function tambah($data) {
		$this->db->insert('kegiatan',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_kegiatan',$data['id_kegiatan']);
		$this->db->update('kegiatan',$data);
	}



	// Delete
	public function delete($data) {
		$this->db->where('id_kegiatan',$data['id_kegiatan']);
		$this->db->delete('kegiatan',$data);
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */