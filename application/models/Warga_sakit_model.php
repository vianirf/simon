<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warga_sakit_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}



	// Listing data
	public function listing() {
		$this->db->select('warga_sakit.*,rw.rw,kelurahan.nama_kelurahan,penyakit.nama_penyakit');
		$this->db->from('warga_sakit');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = warga_sakit.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = warga_sakit.id_rw', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = warga_sakit.id_penyakit', 'left');
		$this->db->order_by('warga_sakit.id_kelurahan','asc');
		$this->db->order_by('rw.rw','asc');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detailnya($id_rw,$id_kelurahan) {
		$this->db->select('count(profil_sdm_rw.id_jenis_sdm) AS total,jenis_sdm_rw.jenis_sdm,rw.rw,kelurahan.nama_kelurahan,profil_sdm_rw.id_rw,profil_sdm_rw.id_kelurahan,profil_sdm_rw.id_jenis_sdm');
		$this->db->from('profil_sdm_rw');
		$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
		$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
		$this->db->where(array(
			'profil_sdm_rw.id_rw'=> $id_rw,
			'profil_sdm_rw.id_kelurahan'=>$id_kelurahan
			));
		$this->db->group_by('profil_sdm_rw.id_jenis_sdm','asc');
		$this->db->order_by('id_profil_sdm','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function detail($id_warga_sakit) 
	{
		$this->db->select('warga_sakit.*,rw.rw,kelurahan.nama_kelurahan,penyakit.nama_penyakit');
		$this->db->from('warga_sakit');
		$this->db->join('rw', 'rw.id_rw = warga_sakit.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = warga_sakit.id_kelurahan', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = warga_sakit.id_penyakit', 'left');
		$this->db->where('id_warga_sakit',$id_warga_sakit);
		$this->db->order_by('id_warga_sakit','asc');
		$query = $this->db->get();
		return $query->row();
	}



	// Detail data
	public function tampil($id_rw,$id_kelurahan,$id_jenis_sdm) {
		$this->db->select('profil_sdm_rw.*,jenis_sdm_rw.jenis_sdm,rw.rw,kelurahan.nama_kelurahan,fasilitas.nama_fasilitas');
		$this->db->from('profil_sdm_rw');
		$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
		$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
		$this->db->join('fasilitas', 'fasilitas.id_fasilitas = profil_sdm_rw.id_fasilitas', 'left');
		$this->db->where(array(
			'profil_sdm_rw.id_rw'=> $id_rw,
			'profil_sdm_rw.id_kelurahan'=>$id_kelurahan,
			'profil_sdm_rw.id_jenis_sdm'=>$id_jenis_sdm
			));
		// $this->db->group_by('fasilitas.id_jenis_fasilitas','asc');
		$this->db->order_by('id_jenis_sdm','asc');
		$query = $this->db->get();
		return $query->result();
	}
	

	// Tambah
	public function tambah($data) {
		$this->db->insert('warga_sakit',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_warga_sakit',$data['id_warga_sakit']);
		$this->db->update('warga_sakit',$data);
	}


	// Delete
	public function delete($data) {
		$this->db->where('id_warga_sakit',$data['id_warga_sakit']);
		$this->db->delete('warga_sakit',$data);
	}


	public function byid_profil_rw($id_profil_rw)
	{
		
		$this->db->select('warga_sakit.*,kelurahan.nama_kelurahan,rw.rw,penyakit.nama_penyakit,profile_rw.id_profil_rw');
		$this->db->from('warga_sakit');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = warga_sakit.id_kelurahan','left');
		$this->db->join('rw','rw.id_rw = warga_sakit.id_rw','left');
		$this->db->join('profile_rw','profile_rw.id_profil_rw = warga_sakit.id_profil_rw','left');
		$this->db->join('penyakit','penyakit.id_penyakit = warga_sakit.id_penyakit','left');
		$this->db->where('warga_sakit.id_profil_rw',$id_profil_rw);
		$this->db->order_by('warga_sakit.id_warga_sakit','ASC');
		$query = $this->db->get();
		return $query->result();

	}

	// public function delete($data)
	// {
	// 	$this->db->where('id_profil_sdm',$data['id_profil_sdm']);
	// 	$this->db->delete('profil_sdm_rw',$data);
	// }
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */