<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi_model extends CI_Model {

	// Listing 
	public function listing() {
		$this->db->select('rekomendasi.*, member.nama_lengkap, member.gelar_depan, member.gelar_belakang');
		$this->db->from('rekomendasi');
		$this->db->join('member','member.id_member = rekomendasi.id_member','INNER');
		$this->db->order_by('id_rekomendasi','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Listing permember
	public function member($id_member) {
		$this->db->select('rekomendasi.*, member.nama');
		$this->db->from('rekomendasi');
		$this->db->join('member','member.id_member = rekomendasi.id_member','INNER');
		$this->db->where('rekomendasi.id_member',$id_member);
		$this->db->order_by('id_rekomendasi','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Listing permember informal
	public function member_informal($id_member) {
		$this->db->select('rekomendasi.*, member.nama_lengkap, member.gelar_depan, member.gelar_belakang');
		$this->db->from('rekomendasi');
		$this->db->join('member','member.id_member = rekomendasi.id_member','INNER');
		$this->db->where('rekomendasi.id_member',$id_member);
		$this->db->where('rekomendasi.jenis <> ','Formal');
		$this->db->order_by('id_rekomendasi','DESC');
		$query = $this->db->get();
		return $query->result_array();
	}
	
	// Detail
	public function detail($id_rekomendasi) {
		$query = $this->db->get_where('rekomendasi',array('id_rekomendasi' => $id_rekomendasi));
		return $query->row_array();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('rekomendasi',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_rekomendasi',$data['id_rekomendasi']);
		$this->db->update('rekomendasi',$data);
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_rekomendasi',$data['id_rekomendasi']);
		$this->db->delete('rekomendasi',$data);
	}

}

/* End of file Rekomendasi_model.php */
/* Location: ./application/models/Rekomendasi_model.php */