<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iks_kelurahan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	// Listing
	public function listing()
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		// $this->db->group_by('iks_kelurahan.tanggal');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Data terbaru pencarian
	public function terbaru($tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where(array(	'tahun'		=> $tahun,
								'bulan'		=> $bulan));
		$this->db->group_by('iks_kelurahan.id_kelurahan');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->result();
	}


	// Data terbaru
	public function terbaru_kelurahan($id_kecamatan,$tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where(array(	'tahun'							=> $tahun,
								'bulan'							=> $bulan,
								'iks_kelurahan.id_kecamatan'	=> $id_kecamatan
							));
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	// Tahun
	public function tahun()
	{
		$this->db->select('*');
		$this->db->from('iks_kelurahan');
		$this->db->group_by('tahun');
		$this->db->order_by('tahun', 'DESC');
		$this->db->limit(10);
		$query = $this->db->get();
		return $query->result();
	}

	// Data terbaru
	public function terbaru_top()
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->group_by('iks_kelurahan.tanggal');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	// Data terbaru
	public function periode($tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where(array( 'tahun'	=> $tahun,
								'bulan'	=> $bulan
							));
		$this->db->group_by('iks_kelurahan.tanggal');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	// Data terbaru
	public function periode_kelurahan($id_kecamatan,$tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where(array( 'tahun'							=> $tahun,
								'bulan'							=> $bulan,
								'iks_kelurahan.id_kecamatan'	=> $id_kecamatan
							));
		$this->db->group_by('iks_kelurahan.tanggal');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}


	// Data terbaru
	public function check_iks($id_kelurahan,$tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where(array( 'tahun'							=> $tahun,
								'bulan'							=> $bulan,
								'iks_kelurahan.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks_kelurahan.tanggal');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}



	// Data terbaru
	public function periode_rw($id_kelurahan,$tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where(array( 'tahun'							=> $tahun,
								'bulan'							=> $bulan,
								'iks_kelurahan.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks_kelurahan.tanggal');
		$this->db->order_by('iks_kelurahan.tanggal','DESC');
		$query = $this->db->get();
		return $query->row();
	}

	

	// Data terbaru
	public function list_bulan()
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->group_by(array('iks_kelurahan.bulan'));
		$this->db->order_by('iks_kelurahan.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Data terbaru
	public function list_tahun()
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->group_by('iks_kelurahan.tahun');
		$this->db->order_by('iks_kelurahan.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}

// Data terbaru
	public function tahun_detail($tahun)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.json_data,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->where('iks_kelurahan.tahun', $tahun);
		$this->db->group_by('iks_kelurahan.id_kelurahan');
		$this->db->order_by('iks_kelurahan.tahun','DESC');
		$query = $this->db->get();
		return $query->result();
	}


	// Data terbaru
	public function iks_tahun($tahun,$id_kelurahan)
	{
		$this->db->select('SUM(iks_kelurahan.iks_kelurahan) AS total_iks');	
		$this->db->from('iks_kelurahan');
		$this->db->where('iks_kelurahan.tahun', $tahun);
		$this->db->group_by('iks_kelurahan.id_kelurahan',$id_kelurahan);
		$this->db->order_by('iks_kelurahan.tahun','DESC');
		$query = $this->db->get();
		return $query->row();
	}

// Data terbaru
	public function iks_tahun_detail($tahun,$id_kelurahan)
	{
		$this->db->select('COUNT(*) AS total');	
		$this->db->from('iks_kelurahan');
		$this->db->where('iks_kelurahan.tahun', $tahun);
		$this->db->where('iks_kelurahan.id_kelurahan',$id_kelurahan);
		$this->db->group_by('iks_kelurahan.tahun');
		$this->db->order_by('iks_kelurahan.tahun','DESC');
		$query = $this->db->get();
		return $query->row();
	}



	// Check
	public function check($data)
	{
		$this->db->select('COUNT(*) AS total');
		$this->db->from('iks_kelurahan');
		$this->db->where(array(	'id_kelurahan'	=> $data['id_kelurahan'],
								'tahun'			=> $data['tahun'],
								'bulan'			=> $data['bulan']
							));
		$query = $this->db->get();
		return $query->row();
	}

	// Update
	public function update_check($data)
	{
		$this->db->where(array(	'id_kelurahan'	=> $data['id_kelurahan'],
								'tahun'			=> $data['tahun'],
								'bulan'			=> $data['bulan']
							));
		$this->db->update('iks_kelurahan', $data);
	}

	// Tambah
	public function tambah($data)
	{
		$this->db->insert('iks_kelurahan', $data);
	}

	// Edit
	public function edit($data)
	{
		$this->db->where('id_iks_kelurahan', $data['id_iks_kelurahan']);
		$this->db->update('iks_kelurahan', $data);
	}

	// Edit
	public function edit2($data)
	{
		$this->db->where(array(	'id_kelurahan'	=> $data['id_kelurahan'],
								'tahun'			=> $data['tahun'],
								'bulan'			=> $data['bulan']
							));
		$this->db->update('iks_kelurahan', $data);
	}

	// Delete
	public function delete($data)
	{
		$this->db->where('id_iks_kelurahan', $data['id_iks_kelurahan']);
		$this->db->delete('iks_kelurahan', $data);
	}
	

	// Data terbaru
	public function cari($id_kelurahan,$tahun)
	{
		$this->db->select('iks_kelurahan.*,
						kelurahan.nama_kelurahan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->where(array( 'iks_kelurahan.tahun'			=> $tahun,
								'iks_kelurahan.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks_kelurahan.bulan','ASC');
		$this->db->order_by('iks_kelurahan.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_satu($id_kelurahan,$tahun)
	{
		$this->db->select('iks_kelurahan.*,kelurahan.nama_kelurahan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->where(array( 'iks_kelurahan.tahun'			=> $tahun,
								'iks_kelurahan.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks_kelurahan.bulan','ASC');
		$this->db->order_by('iks_kelurahan.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_dua($id_kelurahan,$tahun)
	{
		$this->db->select('iks_kelurahan.*,kelurahan.nama_kelurahan');
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->where(array( 'iks_kelurahan.tahun'			=> $tahun,
								'iks_kelurahan.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks_kelurahan.bulan','ASC');
		$this->db->order_by('iks_kelurahan.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_tiga($id_kelurahan,$tahun)
	{
		$this->db->select('iks_kelurahan.*,kelurahan.nama_kelurahan');
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->where(array( 'iks_kelurahan.tahun'			=> $tahun,
								'iks_kelurahan.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks_kelurahan.bulan','ASC');
		$this->db->order_by('iks_kelurahan.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}
}

/* End of file Iks_kelurahan_model.php */
/* Location: ./application/models/Iks_kelurahan_model.php */