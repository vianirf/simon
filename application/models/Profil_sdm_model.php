<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_sdm_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	// public function listing() {
	// 	$this->db->select('profil_sdm_rw.*,rw.rw,kelurahan.nama_kelurahan,jenis_sdm_rw.jenis_sdm,fasilitas.nama_fasilitas');
	// 	$this->db->from('profil_sdm_rw');
	// 	$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
	// 	$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
	// 	$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
	// 	$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
	// 	$this->db->join('fasilitas', 'fasilitas.id_fasilitas = profil_sdm_rw.id_fasilitas', 'left');
	// 	$this->db->order_by('id_profil_sdm','DESC');
	// 	$query = $this->db->get();
	// 	return $query->result();
	// }


	// Listing data
	public function listing() {
		$this->db->select('profil_sdm_rw.*,rw.rw,kelurahan.nama_kelurahan,jenis_sdm_rw.jenis_sdm,fasilitas.nama_fasilitas');
		$this->db->from('profil_sdm_rw');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
		$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
		$this->db->join('fasilitas', 'fasilitas.id_fasilitas = profil_sdm_rw.id_fasilitas', 'left');
		$this->db->order_by('id_profil_sdm','DESC');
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

	public function detail($id_profil_sdm) 
	{
		$this->db->select('profil_sdm_rw.*,rw.rw,kelurahan.nama_kelurahan,jenis_sdm_rw.jenis_sdm,fasilitas.nama_fasilitas');
		$this->db->from('profil_sdm_rw');
		
		$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
		$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
			$this->db->join('fasilitas', 'fasilitas.id_fasilitas = profil_sdm_rw.id_fasilitas', 'left');
		$this->db->where('id_profil_sdm',$id_profil_sdm);
		$this->db->order_by('id_profil_sdm','asc');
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
		$this->db->insert('profil_sdm_rw',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_profil_sdm',$data['id_profil_sdm']);
		$this->db->update('profil_sdm_rw',$data);
	}


	// Delete
	public function delete($data) {
		$this->db->where('id_profil_sdm',$data['id_profil_sdm']);
		$this->db->delete('profil_sdm_rw',$data);
	}


	public function byid_profil_rw($id_profil_rw)
	{
		
		$this->db->select('profil_sdm_rw.*,kelurahan.nama_kelurahan,rw.rw,jenis_sdm_rw.jenis_sdm,fasilitas.nama_fasilitas,profile_rw.id_profil_rw');
		$this->db->from('profil_sdm_rw');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan','left');
		$this->db->join('rw','rw.id_rw = profil_sdm_rw.id_rw','left');
		$this->db->join('profile_rw','profile_rw.id_profil_rw = profil_sdm_rw.id_profil_rw','left');
		$this->db->join('jenis_sdm_rw','jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm','left');
		$this->db->join('fasilitas','fasilitas.id_fasilitas = profil_sdm_rw.id_fasilitas','left');
		$this->db->where('profil_sdm_rw.id_profil_rw',$id_profil_rw);
		$this->db->order_by('profil_sdm_rw.id_jenis_sdm','ASC');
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