<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_penyakit_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}



	// Listing data
	public function listing() {
		$this->db->select('data_penyakit.*,rw.rw,kelurahan.nama_kelurahan,penyakit.nama_penyakit');
		$this->db->from('data_penyakit');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = data_penyakit.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = data_penyakit.id_rw', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = data_penyakit.id_penyakit', 'left');
		$this->db->order_by('data_penyakit.id_kelurahan','asc');
		$this->db->order_by('rw.rw','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function pencarian($id_kelurahan,$id_rw,$id_penyakit)
	{
		$this->db->select('data_penyakit.*,rw.rw,kelurahan.nama_kelurahan,penyakit.nama_penyakit');
		$this->db->from('data_penyakit');
		$this->db->join('rw', 'rw.id_rw = data_penyakit.id_rw', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = data_penyakit.id_penyakit', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = data_penyakit.id_kelurahan', 'left');
		
		if ($id_kelurahan == 'Semua') {
				
		}else{
			$this->db->where('data_penyakit.id_kelurahan', $id_kelurahan);
		}

		if ($id_rw == 'Semua') {
				
		}else{
			$this->db->where('data_penyakit.id_rw', $id_rw);
		}

		if ($id_penyakit == 'Semua'){
			
		}else{
			$this->db->where('data_penyakit.id_penyakit', $id_penyakit);
		}

		$this->db->group_by(array('data_penyakit.id_kelurahan', 'data_penyakit.id_rw', 'data_penyakit.id_penyakit'));
		$this->db->order_by('kelurahan.nama_kelurahan', 'ASC');
		$this->db->order_by('data_penyakit.id_rw', 'ASC');
		$query = $this->db->get();
		return $query->result();

	}

	// Detail data
	public function detailnya($id_rw,$id_kelurahan) {
		$this->db->select('count(profil_sdm_rw.id_jenis_sdm) AS total,jenis_sdm_rw.jenis_sdm,rw.rw,kelurahan.nama_kelurahan,profil_sdm_rw.id_rw,profil_sdm_rw.id_kelurahan,profil_sdm_rw.id_jenis_sdm');
		$this->db->from('profil_sdm_rw');
		$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
		$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
		$this->db->where(array(
			'profil_sdm_rw.id_rw'=> $id_rw,
			'profil_sdm_rw.id_kelurahan'=>$id_kelurahan
			));
		$this->db->group_by('profil_sdm_rw.id_jenis_sdm','asc');
		$this->db->order_by('id_profil_sdm','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function detail($id_data_penyakit) 
	{
		$this->db->select('data_penyakit.*,rw.rw,kelurahan.nama_kelurahan,penyakit.nama_penyakit');
		$this->db->from('data_penyakit');
		$this->db->join('rw', 'rw.id_rw = data_penyakit.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = data_penyakit.id_kelurahan', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = data_penyakit.id_penyakit', 'left');
		$this->db->where('id_data_penyakit',$id_data_penyakit);
		$this->db->order_by('id_data_penyakit','asc');
		$query = $this->db->get();
		return $query->row();
	}



	// Detail data
	public function tampil($id_rw,$id_kelurahan,$id_jenis_sdm) {
		$this->db->select('profil_sdm_rw.*,jenis_sdm_rw.jenis_sdm,rw.rw,kelurahan.nama_kelurahan,fasilitas.nama_fasilitas');
		$this->db->from('profil_sdm_rw');
		$this->db->join('jenis_sdm_rw', 'jenis_sdm_rw.id_jenis_sdm = profil_sdm_rw.id_jenis_sdm', 'left');
		$this->db->join('rw', 'rw.id_rw = profil_sdm_rw.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = profil_sdm_rw.id_kelurahan', 'left');
		$this->db->join('fasilitas', 'fasilitas.id_fasilitas = profil_sdm_rw.id_fasilitas', 'left');
		$this->db->where(array(
			'profil_sdm_rw.id_rw'=> $id_rw,
			'profil_sdm_rw.id_kelurahan'=>$id_kelurahan,
			'profil_sdm_rw.id_jenis_sdm'=>$id_jenis_sdm
			));
		// $this->db->group_by('fasilitas.id_jenis_fasilitas','asc');
		$this->db->order_by('id_jenis_sdm','asc');
		$query = $this->db->get();
		return $query->result();
	}
	

	// Tambah
	public function tambah($data) {
		$this->db->insert('data_penyakit',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_data_penyakit',$data['id_data_penyakit']);
		$this->db->update('data_penyakit',$data);
	}


	// Delete
	public function delete($data) {
		$this->db->where('id_data_penyakit',$data['id_data_penyakit']);
		$this->db->delete('data_penyakit',$data);
	}


	public function byid_profil_rw($id_profil_rw)
	{
		
		$this->db->select('data_penyakit.*,kelurahan.nama_kelurahan,rw.rw,penyakit.nama_penyakit,profile_rw.id_profil_rw');
		$this->db->from('data_penyakit');
		$this->db->join('kelurahan','kelurahan.id_kelurahan = data_penyakit.id_kelurahan','left');
		$this->db->join('rw','rw.id_rw = data_penyakit.id_rw','left');
		$this->db->join('profile_rw','profile_rw.id_profil_rw = data_penyakit.id_profil_rw','left');
		$this->db->join('penyakit','penyakit.id_penyakit = data_penyakit.id_penyakit','left');
		$this->db->where('data_penyakit.id_profil_rw',$id_profil_rw);
		$this->db->order_by('data_penyakit.id_data_penyakit','ASC');
		$query = $this->db->get();
		return $query->result();

	}

	// Data terbaru
	public function check_data($id_kelurahan,$id_rw,$id_penyakit,$tahun,$longitude,$latitude)
	{
		$this->db->select('data_penyakit.*,
						kelurahan.nama_kelurahan,
						rw.rw,penyakit.nama_penyakit');	
		$this->db->from('data_penyakit');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = data_penyakit.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = data_penyakit.id_rw', 'left');
		$this->db->join('penyakit', 'penyakit.id_penyakit = data_penyakit.id_penyakit', 'left');
		$this->db->where(array( 'data_penyakit.id_kelurahan'	=> $id_kelurahan,
								'data_penyakit.id_rw'			=> $id_rw,
								'data_penyakit.id_penyakit'		=> $id_penyakit,
								'data_penyakit.longitude'		=> $longitude,
								'data_penyakit.latitude'		=> $latitude,
								'data_penyakit.tahun'			=> $tahun
							));
		$this->db->order_by('data_penyakit.id_data_penyakit','DESC');
		$query = $this->db->get();
		return $query->row();
	}


}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */