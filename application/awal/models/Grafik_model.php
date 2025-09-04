<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grafik_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Read kategori
	public function kategori_statistik($id_statistik) {
		$this->db->select('data_statistik.*,
							kategori_statistik.nama_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('kategori_statistik', 'kategori_statistik.id_kategori_statistik = data_statistik.id_kategori_statistik', 'left');
		$this->db->group_by(array("data_statistik.id_kategori_statistik"));
		$this->db->order_by('kategori_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read kategori
	public function parameter_statistik_all($id_statistik) {
		$this->db->select('data_statistik.id_data_statistik,
							parameter_statistik.id_parameter_statistik,
							parameter_statistik.nama_parameter_statistik,
							parameter_statistik.id_kategori_statistik');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->group_by(array("parameter_statistik.id_parameter_statistik"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function sumber_tahun_all($id_statistik) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->group_by(array("data_statistik.sumber_data","data_statistik.tahun","data_statistik.id_kategori_statistik"));
		$this->db->order_by('data_statistik.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function sumber($id_statistik,$id_kategori_statistik,$kode_highmap) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'provinsi.kode_highmap'					=> $kode_highmap
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.sumber_data"));
		$this->db->order_by('data_statistik.sumber_data','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function sumber_tahun_saja($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*,SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.sumber_data","data_statistik.tahun"));
		$this->db->order_by('data_statistik.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function sumber_tahun($id_statistik,$id_kategori_statistik,$kelurahan) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.kode_highmap,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'data_statistik.kelurahan'					=> $kelurahan
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.sumber_data","data_statistik.tahun"));
		$this->db->order_by('data_statistik.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function tahun($id_statistik,$id_kategori_statistik,$sumber_data,$kode_highmap) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'provinsi.kode_highmap'					=> $kode_highmap,
								'data_statistik.sumber_data'			=> $sumber_data
								));
		// $this->db->where('SUM(data_statistik.nilai) >', 0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.tahun"));
		$this->db->order_by('data_statistik.tahun','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function total_tahun($id_statistik,$id_kategori_statistik,$sumber_data,$kode_highmap,$tahun) {
		$this->db->select('SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'provinsi.kode_highmap'					=> $kode_highmap,
								'data_statistik.sumber_data'			=> $sumber_data,
								'data_statistik.tahun'					=> $tahun
								));
		// $this->db->where('SUM(data_statistik.nilai) >', 0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.tahun"));
		$this->db->order_by('data_statistik.tahun','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read data
	public function nilai($id_statistik,$id_kategori_statistik,$sumber_data,$kode_highmap,$tahun) {
		$this->db->select('data_statistik.*, 
							parameter_statistik.nama_parameter_statistik,
							provinsi.kode_highmap,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'provinsi.kode_highmap'					=> $kode_highmap,
								'data_statistik.sumber_data'			=> $sumber_data,
								'data_statistik.tahun'					=> $tahun
								));
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		// $this->db->group_by'data_statistik.id_data_statistik');
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function nilai_parameter($id_statistik,$id_kategori_statistik,$sumber_data,$kelurahan,$tahun,$id_parameter_statistik) {
		$this->db->select('data_statistik.*, 
							parameter_statistik.nama_parameter_statistik,
							provinsi.kode_highmap,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik,
								'data_statistik.kelurahan'					=> $kelurahan,
								'data_statistik.sumber_data'			=> $sumber_data,
								'data_statistik.tahun'					=> $tahun,
								'data_statistik.id_parameter_statistik'	=> $id_parameter_statistik
								));
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		// $this->db->group_by'data_statistik.id_data_statistik');
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Read data
	public function parameter_statistik($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.id_parameter_statistik"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function tahun_all($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.tahun","data_statistik.sumber_data"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kabupaten($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.kabupaten"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function kecamatan($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, SUM(data_statistik.nilai) AS total,
							parameter_statistik.nama_parameter_statistik,
							provinsi.nama_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'data_statistik.id_kategori_statistik'	=> $id_kategori_statistik,
								'data_statistik.id_statistik'			=> $id_statistik
								));
		// $this->db->where('data_statistik.nilai >',0);
		$this->db->join('parameter_statistik', 'parameter_statistik.id_parameter_statistik = data_statistik.id_parameter_statistik', 'left');
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.kecamatan"));
		$this->db->order_by('parameter_statistik.urutan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Read data
	public function provinsi($id_statistik,$id_kategori_statistik) {
		$this->db->select('data_statistik.*, 
							provinsi.nama_provinsi,
							TRIM(provinsi.nama_provinsi) AS kode_provinsi,
							provinsi.id_provinsi');
		$this->db->from('data_statistik');
		$this->db->where(array(	'id_kategori_statistik'	=> $id_kategori_statistik,
								'id_statistik'			=> $id_statistik));
		$this->db->join('provinsi', 'TRIM(provinsi.nama_provinsi) = TRIM(data_statistik.provinsi)', 'left');
		$this->db->group_by(array("data_statistik.provinsi"));
		$this->db->order_by('provinsi.id_provinsi','ASC');
		$query = $this->db->get();
		return $query->result();
	}
}

/* End of file Grafik_model.php */
/* Location: ./application/models/Grafik_model.php */