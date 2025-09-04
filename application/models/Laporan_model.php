<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

	//load db
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function tahun($tahun)
	{
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		//$this->db->where('siswa.id_gelombang',$id_gelombang);
		$this->db->where(array(
						'siswa.status_siswa' => 'Diterima',
						'siswa.tahun' 		 =>	$tahun
						));
		$this->db->order_by('nama','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function pilih_gelombang_saja($id_gelombang , $year)
	{
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		//$this->db->where('siswa.id_gelombang',$id_gelombang);
		$this->db->where(array(
						'siswa.id_gelombang' => $id_gelombang,
						'siswa.tahun' 		 =>	$year
						));
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	public function pilih_gelombang_dan_siswa($id_gelombang , $status , $year)
	{
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		//$this->db->where('siswa.id_gelombang',$id_gelombang);
		//$this->db->where('status_siswa',$status_siswa);
		$this->db->where(array(
						'siswa.id_gelombang' => $id_gelombang,
						'status_siswa'		 =>	$status,
						'siswa.tahun'		 =>	$year
						));
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	public function pilih_status_saja($status ,$year)
	{	
		$this->db->select('siswa.*,gelombang.judul,gelombang.tanggal_buka,gelombang.tanggal_tutup,
						gelombang.tanggal_pengumuman,gelombang.tahun,gelombang.tahun_ajaran');
		$this->db->from('siswa');
		$this->db->join('gelombang','gelombang.id_gelombang= siswa.id_gelombang','LEFT');
		$this->db->where(array(
						'status_siswa'  => $status,
						'siswa.tahun' 	=>	$year
						));
		//$this->db->where('status_siswa',$status_siswa);
		$this->db->order_by('id_siswa','DESC');
		$query = $this->db->get();
		return $query->result();
	}
}

/* End of file Laporan_model.php */
/* Location: ./application/models/Laporan_model.php */
