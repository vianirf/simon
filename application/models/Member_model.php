<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('member.*,
						puskesmas.nama_puskesmas,
						puskesmas.kode_puskesmas,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('member');
		$this->db->join('puskesmas','puskesmas.id_puskesmas = member.id_puskesmas','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->group_by('member.id_member');
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function gelombang($id_gelombang) {
		$this->db->select('member.*,
						puskesmas.nama_puskesmas,
						puskesmas.kode_puskesmas,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi,
						kampus.nama_kampus');
		$this->db->from('member');
		$this->db->join('puskesmas','puskesmas.id_puskesmas = member.id_puskesmas','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = member.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = member.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->join('kampus','kampus.id_kampus = member.id_kampus','LEFT');
		$this->db->group_by('member.id_member');
		$this->db->where('member.id_gelombang',$id_gelombang);
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function gelombang_provinsi($id_gelombang,$id_provinsi) {
		$this->db->select('member.*,
						puskesmas.nama_puskesmas,
						puskesmas.kode_puskesmas,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('member');
		$this->db->join('puskesmas','puskesmas.id_puskesmas = member.id_puskesmas','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = member.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = member.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->group_by('member.id_member');
		$this->db->where('member.id_gelombang',$id_gelombang);
		$this->db->where('member.id_provinsi',$id_provinsi);
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function provinsi_all($id_gelombang) {
		$this->db->select('member.*,
						puskesmas.nama_puskesmas,
						puskesmas.kode_puskesmas,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('member');
		$this->db->join('puskesmas','puskesmas.id_puskesmas = member.id_puskesmas','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->group_by('member.id_provinsi');
		$this->db->where('member.id_gelombang',$id_gelombang);
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function gelombang_total($id_gelombang) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where('member.id_gelombang',$id_gelombang);
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function gelombang_provinsi_total($id_gelombang,$id_provinsi) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'	=> $id_gelombang,
								'id_provinsi'	=> $id_provinsi));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data approval provinsi
	public function provinsi_approval($id_gelombang) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'approval_provinsi'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data approval kampus
	public function kampus_approval($id_gelombang) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'approval_kampus'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data approval pusat
	public function pusat_approval($id_gelombang) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'approval_pusat'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}


	// Listing data approval pusat
	public function sk_approval($id_gelombang) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'approval_sk'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function gelombang_provinsi_approval($id_gelombang,$id_provinsi) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'id_provinsi'		=> $id_provinsi,
								'approval_provinsi'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function gelombang_kampus_approval($id_gelombang,$id_provinsi) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'id_provinsi'		=> $id_provinsi,
								'approval_kampus'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function gelombang_pusat_approval($id_gelombang,$id_provinsi) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'id_provinsi'		=> $id_provinsi,
								'approval_pusat'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function gelombang_sk_approval($id_gelombang,$id_provinsi) {
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$this->db->where(array(	'id_gelombang'		=> $id_gelombang,
								'id_provinsi'		=> $id_provinsi,
								'approval_sk'	=> 'Diterima'));
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function aktif() {
		$this->db->select('member.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('member');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->group_by('member.id_member');
		$this->db->where('member.aktif',1);
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Total
	public function total()
	{
		$this->db->select('COUNT(*) AS total');
		$this->db->from('member');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing data
	public function provinsi($id_provinsi) {
		$this->db->select('member.*,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('member');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = member.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->group_by('member.id_member');
		$this->db->where('member.id_provinsi',$id_provinsi);
		$this->db->order_by('id_member','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_member) {
		$this->db->select('member.*,
						kampus.nama_kampus,
						agama.nama_agama,
						puskesmas.nama_puskesmas,
						puskesmas.kode_puskesmas,
						kecamatan.nama_kecamatan,
						kabupaten.nama_kabupaten,
						provinsi.nama_provinsi');
		$this->db->from('member');
		$this->db->join('kampus','kampus.id_kampus = member.id_kampus','LEFT');
		$this->db->join('puskesmas','puskesmas.id_puskesmas = member.id_puskesmas','LEFT');
		$this->db->join('kecamatan','kecamatan.id_kecamatan = kecamatan.id_kecamatan','LEFT');
		$this->db->join('kabupaten','kabupaten.id_kabupaten = kecamatan.id_kabupaten','LEFT');
		$this->db->join('provinsi','provinsi.id_provinsi = member.id_provinsi','LEFT');
		$this->db->join('agama','agama.id_agama = member.id_agama','LEFT');
		$this->db->group_by('member.id_member');
		$this->db->order_by('id_member','ASC');
		$this->db->where('id_member',$id_member);
		$query = $this->db->get();
		return $query->row();
	}

	// Email
	public function email($email)
	{
		$this->db->select('*');
		$this->db->from('member');
		$this->db->where('email', $email);
		$query = $this->db->get();
		return $query->row();
	}

	// Email
	public function change($password,$id_member)
	{
		$this->db->select('*');
		$this->db->from('member');
		$this->db->where('password', $password);
		$this->db->where('id_member', $id_member);
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('member',$data);
	}

	// Edit
	public function edit($data='', $id='') {
		$this->db->where('id_member', $id);
		$this->db->update('member', $data);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_member',$data['id_member']);
		$this->db->delete('member',$data);
	}
}

/* End of file Member_model.php */
/* Location: ./application/models/Member_model.php */