<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iks_kecamatan_model extends CI_Model {
	
	public function __construct() {
		$this->load->database();
	}
	
	// Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->order_by('id_iks_kecamatan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing
	public function check($tahun,$bulan) {
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->where('tahun', $tahun);
		$this->db->where('bulan', $bulan);
		$query = $this->db->get();
		return $query->row();
	}


	// Data terbaru
	public function terbaru_kecamatan($id_kecamatan,$tahun,$bulan)
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->where(array(	'tahun'							=> $tahun,
								'bulan'							=> $bulan,
								'iks_kecamatan.id_kecamatan'	=> $id_kecamatan
							));
		$this->db->order_by('iks_kecamatan.tanggal','DESC');
		$query = $this->db->get();
		return $query->result();
	}


// Listing
	public function kecamatan_periode_detail($id_kecamatan,$tahun,$bulan)
	{
		$this->db->select('iks_kecamatan.*,
						kelurahan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->where(array( 'iks_kecamatan.id_kecamatan'	=> $id_kecamatan,
								'iks_kecamatan.tahun'			=> $tahun,
								'iks_kecamatan.bulan'			=> $bulan
							));
		$this->db->order_by('iks_kecamatan.id_iks_kecamatan', 'ASC');
		$query = $this->db->get();
		return $query->row();
	}


	// Tahun
	public function tahun()
	{
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->group_by('tahun');
		$this->db->order_by('tahun', 'DESC');
		$this->db->limit(10);
		$query = $this->db->get();
		return $query->result();
	}


	
	// Data terbaru
	public function list_bulan()
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->group_by(array('iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Data terbaru
	public function list_tahun()
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->group_by('iks_kecamatan.tahun');
		$this->db->order_by('iks_kecamatan.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}


	public function list_tahun_terakhir()
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_satu()
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_dua()
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_tiga()
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}


	public function pencarian_tahun($tahun)
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');
		$this->db->where('tahun',$tahun);	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function pencarian_tahun_satu($tahun)
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');
		$this->db->where('tahun',$tahun);	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function pencarian_tahun_dua($tahun)
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');
		$this->db->where('tahun',$tahun);	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function pencarian_tahun_tiga($tahun)
	{
		$this->db->select('*');	
		$this->db->from('iks_kecamatan');
		$this->db->where('tahun',$tahun);	
		$this->db->group_by(array('iks_kecamatan.tahun',
			'iks_kecamatan.bulan'));
		$this->db->order_by('iks_kecamatan.tanggal','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// // Listing
	// public function terbaru() {
	// 	$this->db->select('*');
	// 	$this->db->from('iks_kecamatan');	
	// 	$this->db->group_by('id_iks_kecamatan','DESC');
	// 	$query = $this->db->get();
	// 	return $query->row();
	// }


	// Data terbaru
	public function periode($tahun,$bulan)
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->where(array( 'tahun'	=> $tahun,
								'bulan'	=> $bulan
							));
		$this->db->group_by('iks_kecamatan.tanggal');
		$this->db->order_by('iks_kecamatan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	// Data terbaru
	public function periode_kecamatan($id_kecamatan,$tahun,$bulan)
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->where(array( 'tahun'							=> $tahun,
								'bulan'							=> $bulan,
								'iks_kecamatan.id_kecamatan'	=> $id_kecamatan
							));
		$this->db->group_by('iks_kecamatan.tanggal');
		$this->db->order_by('iks_kecamatan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	public function terbaru($tahun,$bulan)
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->where(array(	'tahun'		=> $tahun,
								'bulan'		=> $bulan));
		$this->db->order_by('iks_kecamatan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Data terbaru atau terkini
	public function terbaru_top()
	{
		$this->db->select('iks_kecamatan.*,
						kecamatan.json_data,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kecamatan');	
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kecamatan.id_kecamatan', 'left');
		$this->db->group_by('iks_kecamatan.tanggal');
		$this->db->order_by('iks_kecamatan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	
	// Detail
	public function detail($id_iks_kecamatan) {
		$this->db->select('*');
		$this->db->from('iks_kecamatan');
		$this->db->where('id_iks_kecamatan',$id_iks_kecamatan);
		$this->db->order_by('id_iks_kecamatan','DESC');
		$query = $this->db->get();
		return $query->row();
	}
	
	// Tambah
	public function tambah($data) {
		$this->db->insert('iks_kecamatan',$data);
	}

	// Edit
	public function edit2($data) {
		$this->db->where(array('tahun'	=> $data['tahun'],
								'bulan'	=> $data['bulan']));
		$this->db->update('iks_kecamatan',$data);
	}
	
	// Edit
	public function edit($data) {
		$this->db->where('id_iks_kecamatan',$data['id_iks_kecamatan']);
		$this->db->update('iks_kecamatan',$data);
	}
	
	// Delete
	public function delete($data) {
		$this->db->where('id_iks_kecamatan',$data['id_iks_kecamatan']);
		$this->db->delete('iks_kecamatan',$data);
	}
	
}