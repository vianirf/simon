<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iks_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	// Listing
	public function listing()
	{
		$this->db->select('iks.*,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks.id_kecamatan', 'left');
		// $this->db->group_by(array('iks.id_kelurahan','iks.rw','iks.tahun','iks.bulan'));
		$this->db->order_by('iks.id_iks', 'ASC');
		$query = $this->db->get();
		return $query->result();
	}




	// Listing
	public function kelurahan_periode($id_kelurahan,$tahun,$bulan)
	{
		$this->db->select('iks.*,
						rw.koordinat,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks.id_kecamatan', 'left');
		$this->db->join('rw', 'rw.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->where(array( 'iks.id_kelurahan'	=> $id_kelurahan,
								'iks.tahun'			=> $tahun,
								'iks.bulan'			=> $bulan
							));
		$this->db->group_by(array('iks.id_kelurahan','iks.rw','iks.tahun','iks.bulan'));
		$this->db->order_by('iks.rw', 'ASC');
		$query = $this->db->get();
		return $query->result();
	}



	

	// Listing
	public function kelurahan_periode_detail($id_kelurahan,$tahun,$bulan)
	{
		$this->db->select('iks_kelurahan.*,
						rw.koordinat,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks_kelurahan');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks_kelurahan.id_kecamatan', 'left');
		$this->db->join('rw', 'rw.id_kelurahan = iks_kelurahan.id_kelurahan', 'left');
		$this->db->where(array( 'iks_kelurahan.id_kelurahan'	=> $id_kelurahan,
								'iks_kelurahan.tahun'			=> $tahun,
								'iks_kelurahan.bulan'			=> $bulan
							));
		$this->db->order_by('iks_kelurahan.rw', 'ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Listing
	public function rw_periode_detail($rw,$id_kelurahan,$tahun,$bulan)
	{
		$this->db->select('iks.*,
						rw.koordinat,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks.id_kecamatan', 'left');
		$this->db->join('rw', 'rw.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->where(array( 'iks.id_kelurahan'	=> $id_kelurahan,
								'iks.tahun'			=> $tahun,
								'iks.bulan'			=> $bulan,
								'iks.rw'			=> $rw
							));
		$this->db->order_by('iks.rw', 'ASC');
		$query = $this->db->get();
		if($query) {
			return $query->row();
		}else{
			return false;
		}
		
	}

	// Listing penyakit rw
	public function penyakit_periode_detail($rw,$id_kelurahan,$tahun)
	{
		$this->db->select('data_penyakit.*,
						rw.rw,
						kelurahan.nama_kelurahan,
						penyakit.nama_penyakit,penyakit.icon');	
		$this->db->from('data_penyakit');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = data_penyakit.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = data_penyakit.id_rw', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = data_penyakit.id_penyakit', 'left');
		$this->db->where(array( 'data_penyakit.id_rw'			=> $rw,
								'data_penyakit.id_kelurahan'	=> $id_kelurahan,
								'data_penyakit.tahun'			=> $tahun
							));
		$this->db->order_by('data_penyakit.id_penyakit', 'ASC');
		$query = $this->db->get();
		if($query) {
			return $query->result();
		}else{
			return false;
		}
		
	}

	// Data terbaru
	public function cari($id_kelurahan,$id_rw,$tahun)
	{
		$this->db->select('iks.*,
						kelurahan.nama_kelurahan');	
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.rw = iks.rw', 'left');
		$this->db->where(array( 'iks.tahun'			=> $tahun,
								'rw.id_rw'			=> $id_rw,
								'iks.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks.bulan','ASC');
		$this->db->order_by('iks.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_satu($id_kelurahan,$id_rw,$tahun)
	{
		$this->db->select('iks.*,kelurahan.nama_kelurahan,rw.rw');	
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.rw = iks.rw', 'left');
		$this->db->where(array( 'iks.tahun'			=> $tahun,
								'rw.id_rw'			=> $id_rw,
								'iks.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks.bulan','ASC');
		$this->db->order_by('iks.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	public function list_tahun_terakhir_dua($id_kelurahan,$id_rw,$tahun)
	{
		$this->db->select('iks.*,kelurahan.nama_kelurahan,rw.rw');
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.rw = iks.rw', 'left');
		$this->db->where(array( 'iks.tahun'			=> $tahun,
								'rw.id_rw'				=> $id_rw,
								'iks.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks.bulan','ASC');
		$this->db->order_by('iks.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}


	public function list_tahun_terakhir_tiga($id_kelurahan,$id_rw,$tahun)
	{
		$this->db->select('iks.*,kelurahan.nama_kelurahan,rw.rw');
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.rw = iks.rw', 'left');
		$this->db->where(array( 'iks.tahun'			=> $tahun,
								'rw.id_rw'				=> $id_rw,
								'iks.id_kelurahan'	=> $id_kelurahan
							));
		$this->db->group_by('iks.bulan','ASC');
		$this->db->order_by('iks.bulan','ASC');
		$query = $this->db->get();
		return $query->result();
	}




	// Listing penyakit kelurahan
	public function penyakit_kelurahan($id_kelurahan,$tahun)
	{
		$this->db->select('data_penyakit.*,
						kelurahan.nama_kelurahan,
						rw.rw,
						penyakit.nama_penyakit,penyakit.icon');	
		$this->db->from('data_penyakit');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = data_penyakit.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = data_penyakit.id_rw', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = data_penyakit.id_penyakit', 'left');
		$this->db->where(array( 
								'data_penyakit.id_kelurahan'	=> $id_kelurahan,
								'data_penyakit.tahun'			=> $tahun
							));
		$this->db->order_by('data_penyakit.id_penyakit', 'ASC');
		$query = $this->db->get();
		if($query) {
			return $query->result();
		}else{
			return false;
		}
		
	}


	// icon penyakit
	public function ikon_penyakit()
	{
		$this->db->select('*');
		$this->db->from('penyakit');
		$this->db->order_by('id_penyakit', 'desc');
		$query = $this->db->get();
		if($query) {
			return $query->result();
		}else{
			return false;
		}
	}

	// Rw
	// Listing
	public function rw_periode($id_kelurahan,$rw,$tahun,$bulan)
	{
		$this->db->select('iks.*,
						rw.koordinat,
						kelurahan.nama_kelurahan,
						kecamatan.nama_kecamatan');	
		$this->db->from('iks');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = iks.id_kecamatan', 'left');
		$this->db->join('rw', 'rw.id_kelurahan = iks.id_kelurahan', 'left');
		$this->db->where(array( 'iks.id_kelurahan'	=> $id_kelurahan,
								'iks.tahun'			=> $tahun,
								'iks.bulan'			=> $bulan,
								'iks.rw'			=> $rw
							));
		$this->db->order_by('iks.rw', 'ASC');
		$query = $this->db->get();
		return $query->row();
	}


	// Tambah
	public function tambah($data)
	{
		$this->db->insert('iks', $data);
	}

	// Edit
	public function edit($data)
	{
		$this->db->where('id_iks', $data['id_iks']);
		$this->db->update('iks', $data);
	}

	// Edit
	public function edit2($data)
	{
		$this->db->where(array( 'iks.id_kelurahan'	=> $data['id_kelurahan'],
								'iks.tahun'			=> $data['tahun'],
								'iks.bulan'			=> $data['bulan'],
								'iks.rw'			=> $data['rw']
							));
		$this->db->update('iks', $data);
	}


	// Delete
	public function delete($data)
	{
		$this->db->where('id_iks', $data['id_iks']);
		$this->db->delete('iks', $data);
	}


	
}

/* End of file Iks_model.php */
/* Location: ./application/models/Iks_model.php */