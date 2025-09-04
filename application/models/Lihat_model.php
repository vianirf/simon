<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lihat_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Read kategori
	public function data_terakhir($id_statistik) {
		$this->db->select('*');
		$this->db->from('data_statistik');
		$this->db->where('id_statistik', $id_statistik);
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read kategori
	public function data_terakhir_lihat($id_statistik,$id_parameter_statistik,$kabupatenku,$kecamatanku) {
		$kabupaten = str_replace('-',' ',$kabupatenku);
		$kecamatan = str_replace('-',' ',$kecamatanku);

		$this->db->select('data_statistik.*,
							parameter_statistik.id_parameter_statistik,
							parameter_statistik.nama_parameter_statistik,
							parameter_statistik.id_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->where(array( 'id_statistik'				=> $id_statistik,
								'kabupaten'					=> $kabupaten,
								'kecamatan'					=> $kecamatan,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik
							));
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read kategori
	public function data_terakhir_kecamatan($id_statistik,$id_parameter_statistik,$kabupatenku,$kecamatanku) {
		$kabupaten = str_replace('-',' ',$kabupatenku);
		$kecamatan = str_replace('-',' ',$kecamatanku);

		$this->db->select('data_statistik.*,
							parameter_statistik.id_parameter_statistik,
							parameter_statistik.nama_parameter_statistik,
							parameter_statistik.id_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->where(array( 'id_statistik'				=> $id_statistik,
								'kabupaten'					=> $kabupaten,
								'kecamatan'					=> $kecamatan,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik
							));
		$this->db->group_by('data_statistik.kecamatan');
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read kategori
	public function data_terakhir_kelurahan($id_statistik2,$id_parameter_statistik,$kabupatennya,$kecamatannya) {

		$this->db->select('data_statistik.*,
							parameter_statistik.id_parameter_statistik,
							parameter_statistik.nama_parameter_statistik,
							parameter_statistik.id_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->where(array( 'id_statistik'				=> $id_statistik2,
								'kabupaten'					=> $kabupatennya,
								'kecamatan'					=> $kecamatannya,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik
							));
		$this->db->group_by('data_statistik.kelurahan');
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read kategori
	public function data_terakhir_kelurahan_koordinat($id_statistik2,$id_parameter_statistik,$kabupatennya,$kecamatannya) {

		$this->db->select('data_statistik.*,
							kelurahan.*');
		$this->db->from('data_statistik');
		$this->db->join('kelurahan', 'kelurahan.nama_kelurahan = data_statistik.kelurahan', 'left');
		$this->db->where(array( 'id_statistik'				=> $id_statistik2,
								'kabupaten'					=> $kabupatennya,
								'kecamatan'					=> $kecamatannya,
								'id_parameter_statistik'	=> $id_parameter_statistik
							));
		$this->db->where('SUBSTR(kelurahan.id_kelurahan,1,2)', 31);
		$this->db->group_by('data_statistik.kelurahan');
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read kategori
	public function data_terakhir_read($id_statistik,$id_parameter_statistik) {
		$this->db->select('data_statistik.*,
							parameter_statistik.id_parameter_statistik,
							parameter_statistik.nama_parameter_statistik,
							parameter_statistik.id_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->where(array( 'id_statistik'							=> $id_statistik,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik
							));
		$this->db->order_by('id_data_statistik','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	
}

/* End of file Lihat_model.php */
/* Location: ./application/models/Lihat_model.php */