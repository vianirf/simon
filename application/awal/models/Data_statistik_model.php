<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_statistik_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->order_by('tahun','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function statistik($id_statistik) {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->where('id_statistik',$id_statistik);
		$this->db->order_by('tahun','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function statistik_blok($id_statistik) {
		$this->db->select('data_statistik.*,
							blok_data.nama_blok_data,
							blok_data.slug_blok_data,
							kategori_statistik.nama_kategori_statistik,
							kategori_statistik.slug_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->join('kategori_statistik', 'kategori_statistik.id_kategori_statistik = data_statistik.id_kategori_statistik', 'left');
		$this->db->join('blok_data', 'blok_data.id_blok_data = kategori_statistik.id_blok_data', 'left');
		$this->db->where('data_statistik.id_statistik',$id_statistik);
		$this->db->group_by('kategori_statistik.id_blok_data');
		$this->db->order_by('blok_data.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kategori_statistik($id_statistik) {
		$this->db->select('data_statistik.*, kategori_statistik.nama_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->join('kategori_statistik', 'kategori_statistik.id_kategori_statistik = data_statistik.id_kategori_statistik');
		$this->db->where('id_statistik',$id_statistik);
		$this->db->group_by('id_kategori_statistik');
		$this->db->order_by('kategori_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function parameter_statistik_group($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, 
							parameter_statistik.nama_parameter_statistik');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik));
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		// $this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.id_kategori_statistik","data_statistik.sumber_data","data_statistik.tahun","data_statistik.id_parameter_statistik"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function parameter_statistik_group_all($id_statistik,$id_parameter_statistik) {
		$this->db->select('data_statistik.*, 
							parameter_statistik.nama_parameter_statistik');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik,
								'data_statistik.id_statistik'			=> $id_statistik));
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		// $this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.id_kategori_statistik","data_statistik.sumber_data","data_statistik.tahun","data_statistik.id_parameter_statistik"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function parameter_statistik_nilai($id_statistik,$id_kategori_statistik,$provinsi,$id_parameter_statistik,$tahun) {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'data_statistik.provinsi'				=> $provinsi,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik,
								'data_statistik.tahun'					=> $tahun,
							));
		$this->db->order_by('data_statistik.id_parameter_statistik', 'ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read data
	public function parameter_statistik_nilai_sumber($id_statistik,$id_kategori_statistik,$provinsi,$id_parameter_statistik,$tahun,$sumber_data) {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'data_statistik.provinsi'				=> $provinsi,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik,
								'data_statistik.tahun'					=> $tahun,
								'data_statistik.sumber_data'			=> $sumber_data
							));
		$this->db->order_by('data_statistik.id_parameter_statistik', 'ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read data
	public function kategori_statistik_group($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'id_kategori_statistik'	=> $id_kategori_statistik,
								'id_statistik'			=> $id_statistik));
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("id_kategori_statistik","sumber_data","kelurahan","tahun"));
		$this->db->order_by('data_statistik.id_parameter_statistik','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kategori_statistik_provinsi($id_statistik,$id_kategori_statistik,$provinsi,$kabupaten,$kecamatan) {
		$this->db->select('data_statistik.*, 
							provinsi.nama_provinsi,
							provinsi.kode_highmap,
							TRIM(provinsi.nama_provinsi) AS kode_provinsi,
							provinsi.id_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'data_statistik.provinsi'				=> $provinsi,
								'data_statistik.kabupaten'				=> $kabupaten,
								'data_statistik.kecamatan'				=> $kecamatan,
							));
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("kelurahan"));
		$this->db->limit(25);
		$this->db->order_by('provinsi.id_provinsi','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kategori_statistik_all($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*');
		$this->db->from('data_statistik');
		$this->db->where(array(	'id_kategori_statistik'	=> $id_kategori_statistik,
								'id_statistik'			=> $id_statistik));
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kategori_statistik_tahun($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'id_kategori_statistik'	=> $id_kategori_statistik,
								'id_statistik'			=> $id_statistik));
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array('data_statistik.tahun','data_statistik.sumber_data'));
		$this->db->order_by('data_statistik.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kategori_statistik_sumber($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik));
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)');
		$this->db->group_by('data_statistik.sumber_data');
		$this->db->order_by('data_statistik.sumber_data','ASC');
		$query = $this->db->get();
		return $query->result();
	}


	// Read data
	public function statistik_home($id_statistik) {
		$this->db->select('SUM(nilai) AS nilai_total');
		$this->db->from('data_statistik');
		$this->db->where('id_statistik',$id_statistik);
		$this->db->order_by('tahun','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read data
	public function isi($id_statistik,$id_kategori_statistik,$id_parameter_statistik,$provinsi,$sumber_data,$tahun) {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->where(array(	'id_statistik'			=> $id_statistik,
								'id_kategori_statistik'	=> $id_kategori_statistik,
								'id_parameter_statistik'=> $id_parameter_statistik,
								'provinsi'				=> $provinsi,
								'sumber_data'			=> $sumber_data,
								'tahun'					=> $tahun
								));
		$this->db->order_by('tahun','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detail($id_data_statistik) {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->where('id_data_statistik',$id_data_statistik);
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function check($provinsi,$kabupaten,$kecamatan,$kelurahan,$tahun,$sumber_data,$nilainya,$id_kategori_statistik,$id_statistik,$id_parameter_statistik) {
		$this->db->select('');
		$this->db->from('data_statistik');
		$this->db->where(array(	'provinsi'				=> $provinsi,
								'kabupaten'				=> $kabupaten,
								'kecamatan'				=> $kecamatan,
								'kelurahan'				=> $kelurahan,
								'tahun'					=> $tahun,
								'sumber_data'			=> $sumber_data,
								'nilai'					=> $nilainya,
								'id_kategori_statistik'	=> $id_kategori_statistik,
								'id_statistik'			=> $id_statistik,
								'id_parameter_statistik'=> $id_parameter_statistik
							));
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('data_statistik',$data);
	}

	// Edit
	public function edit($data) {
		$this->db->where('id_data_statistik',$data['id_data_statistik']);
		$this->db->update('data_statistik',$data);
	}

	// Edit
	public function edit2($data2) {
		$this->db->where('id_data_statistik',$data2['id_data_statistik']);
		$this->db->update('data_statistik',$data2);
	}

	// Delete
	public function delete($data) {
		$this->db->where('id_data_statistik',$data['id_data_statistik']);
		$this->db->delete('data_statistik',$data);
	}

	// Delete
	public function delete_data($data) {
		$this->db->where('id_statistik',$data['id_statistik']);
		$this->db->delete('data_statistik',$data);
	}

	// Delete
	public function delete_all($data) {
		$this->db->where(array(	'id_statistik'			=> $data['id_statistik'],
								'id_kategori_statistik'	=> $data['id_kategori_statistik']));
		$this->db->delete('data_statistik',$data);
	}
}

/* End of file Data_statistik_model.php */
/* Location: ./application/models/Data_statistik_model.php */