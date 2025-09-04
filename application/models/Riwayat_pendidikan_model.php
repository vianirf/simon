<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_pendidikan_model extends CI_Model {

	// Listing 
	public function listing() {
		$this->db->select('riwayat_pendidikan.*, member.nama_lengkap, member.gelar_depan, member.gelar_belakang');
		$this->db->from('riwayat_pendidikan');
		$this->db->join('member','member.id_member = riwayat_pendidikan.id_member','INNER');
		$this->db->order_by('id_riwayat_pendidikan','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Listing permember
	public function member($id_member) {
		$this->db->select('riwayat_pendidikan.*, member.nama');
		$this->db->from('riwayat_pendidikan');
		$this->db->join('member','member.id_member = riwayat_pendidikan.id_member','INNER');
		$this->db->where('riwayat_pendidikan.id_member',$id_member);
		$this->db->order_by('id_riwayat_pendidikan','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Listing permember informal
	public function member_informal($id_member) {
		$this->db->select('riwayat_pendidikan.*, member.nama_lengkap, member.gelar_depan, member.gelar_belakang');
		$this->db->from('riwayat_pendidikan');
		$this->db->join('member','member.id_member = riwayat_pendidikan.id_member','INNER');
		$this->db->where('riwayat_pendidikan.id_member',$id_member);
		$this->db->where('riwayat_pendidikan.jenis <> ','Formal');
		$this->db->order_by('id_riwayat_pendidikan','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Detail
	public function detail($id_riwayat_pendidikan) {
		$query = $this->db->get_where('riwayat_pendidikan',array('id_riwayat_pendidikan' => $id_riwayat_pendidikan));
		return $query->row_array();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('riwayat_pendidikan',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_riwayat_pendidikan',$data['id_riwayat_pendidikan']);
		$this->db->update('riwayat_pendidikan',$data);
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_riwayat_pendidikan',$data['id_riwayat_pendidikan']);
		$this->db->delete('riwayat_pendidikan',$data);
	}

}

/* End of file Riwayat_pendidikan_model.php */
/* Location: ./application/models/Riwayat_pendidikan_model.php */