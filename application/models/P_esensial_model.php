<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class P_esensial_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('p_esensial.*,m_esensial.nama_esensial,kelurahan.nama_kelurahan,rw.rw');
		$this->db->from('p_esensial');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = p_esensial.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = p_esensial.id_rw', 'left');
		$this->db->join('m_esensial', 'm_esensial.id_esensial = p_esensial.id_esensial', 'left');
		$this->db->order_by('id_data_esensial','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_p_esensial) {
		$this->db->select('p_esensial.*,kelurahan.nama_kelurahan,rw.rw,petugas.nama,jenis_p_esensial.nama_p_esensial');
		$this->db->from('p_esensial');
		$this->db->join('petugas', 'petugas.id_data_esensial = p_esensial.id_data_esensial', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = p_esensial.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = p_esensial.id_rw', 'left');
		$this->db->join('jenis_p_esensial', 'jenis_p_esensial.id_jenis_keg = p_esensial.id_jenis_keg', 'left');
		$this->db->where('id_p_esensial',$id_p_esensial);
		$this->db->order_by('id_p_esensial','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// List p_esensial beranda
	public function p_esensial_rw($id_rw,$id_kelurahan)
	{
		$this->db->select('count(p_esensial.id_jenis_keg) AS total,jenis_p_esensial.nama_p_esensial,rw.rw,kelurahan.nama_kelurahan,p_esensial.id_rw,p_esensial.id_kelurahan,p_esensial.id_jenis_keg');
		$this->db->from('p_esensial');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = p_esensial.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = p_esensial.id_rw', 'left');
		$this->db->join('jenis_p_esensial', 'jenis_p_esensial.id_jenis_keg = p_esensial.id_jenis_keg', 'left');
		$this->db->where(array(
			'p_esensial.id_rw'=> $id_rw,
			'p_esensial.id_kelurahan'=>$id_kelurahan
		));
		$this->db->group_by('p_esensial.id_jenis_keg','asc');
		$this->db->order_by('id_p_esensial','asc');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data
	public function tampil($id_rw,$id_kelurahan,$id_jenis_keg) {
		$this->db->select('p_esensial.*,jenis_p_esensial.nama_p_esensial,rw.rw,kelurahan.nama_kelurahan,petugas.nama');
		$this->db->from('p_esensial');
		$this->db->join('jenis_p_esensial', 'jenis_p_esensial.id_jenis_keg = p_esensial.id_jenis_keg', 'left');
		$this->db->join('rw', 'rw.id_rw = p_esensial.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = p_esensial.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_data_esensial = p_esensial.id_data_esensial', 'left');
		$this->db->where(array('p_esensial.id_rw'=> $id_rw,
			'p_esensial.id_kelurahan'=>$id_kelurahan,
			'p_esensial.id_jenis_keg'=>$id_jenis_keg
		));
		$this->db->order_by('id_jenis_keg','asc');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data
	public function tampil_rw($id_rw,$id_kelurahan,$id_jenis_keg) {
		$this->db->select('p_esensial.*,jenis_p_esensial.nama_p_esensial,rw.rw,kelurahan.nama_kelurahan,petugas.nama');
		$this->db->from('p_esensial');
		$this->db->join('jenis_p_esensial', 'jenis_p_esensial.id_jenis_keg = p_esensial.id_jenis_keg', 'left');
		$this->db->join('rw', 'rw.id_rw = p_esensial.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = p_esensial.id_kelurahan', 'left');
		$this->db->join('petugas', 'petugas.id_data_esensial = p_esensial.id_data_esensial', 'left');
		$this->db->where(array('p_esensial.id_rw'=> $id_rw,
			'p_esensial.id_kelurahan'=>$id_kelurahan,
			'p_esensial.id_jenis_keg'=>$id_jenis_keg
		));
		$this->db->order_by('id_jenis_keg','asc');
		$query = $this->db->get();
		return $query->row();
	}


	// Tambah
	public function tambah($data) {
		$this->db->insert('p_esensial',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_p_esensial',$data['id_p_esensial']);
		$this->db->update('p_esensial',$data);
	}



	// Delete
	public function delete($data) {
		$this->db->where('id_p_esensial',$data['id_p_esensial']);
		$this->db->delete('p_esensial',$data);
	}

}

/* End of file P_esensial_model.php */
/* Location: ./application/models/P_esensial_model.php */