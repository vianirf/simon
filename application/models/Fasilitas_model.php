<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing data
	public function listing() {
		$this->db->select('fasilitas.*,rw.rw,kelurahan.nama_kelurahan,jenis_fasilitas.jenis');
		$this->db->from('fasilitas');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->order_by('kelurahan.nama_kelurahan','ASC');
		$this->db->order_by('fasilitas.id_rw','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Listing data
	public function pencarian($id_kelurahan,$id_rw,$id_jenis_fasilitas) {
		$this->db->select('fasilitas.*,rw.rw,kelurahan.nama_kelurahan,jenis_fasilitas.jenis');
		$this->db->from('fasilitas');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		
		if ($id_kelurahan == 'Semua') {

		}else{
			$this->db->where('fasilitas.id_kelurahan', $id_kelurahan);
		}

		if ($id_rw == 'Semua') {

		}else{
			$this->db->where('fasilitas.id_rw', $id_rw);
		}		


		if ($id_jenis_fasilitas == 'Semua') {

		}else{
			$this->db->where('fasilitas.id_jenis_fasilitas', $id_jenis_fasilitas);
		}


		// end where
		$this->db->group_by(array('fasilitas.id_kelurahan', 'fasilitas.id_rw', 'fasilitas.id_jenis_fasilitas'));
		$this->db->order_by('kelurahan.nama_kelurahan','ASC');
		$this->db->order_by('fasilitas.id_rw','ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail data
	public function detail($id_fasilitas) {
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where('id_fasilitas',$id_fasilitas);
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->row();
	}

	// Detail data
	public function detailnya($id_rw,$id_kelurahan) {
		$this->db->select('count(fasilitas.id_jenis_fasilitas) AS total,fasilitas.id_rw,fasilitas.id_kelurahan,fasilitas.id_jenis_fasilitas,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_rw'=> $id_rw,
			'fasilitas.id_kelurahan'=>$id_kelurahan
			));
		$this->db->group_by('fasilitas.id_jenis_fasilitas','asc');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}


	// Detail data
	public function tampil($id_rw,$id_kelurahan,$id_jenis_fasilitas) {
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_rw'=> $id_rw,
			'fasilitas.id_kelurahan'=>$id_kelurahan,
			'fasilitas.id_jenis_fasilitas'=>$id_jenis_fasilitas
			));
		// $this->db->group_by('fasilitas.id_jenis_fasilitas','asc');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}



	// Detail data
	public function by_rw_kelurahan($id_rw,$id_kelurahan) {
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_rw'=> $id_rw,
			'fasilitas.id_kelurahan'=>$id_kelurahan
			));
		// $this->db->group_by('fasilitas.id_jenis_fasilitas','asc');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}


	

	public function balita($id_rw,$id_kelurahan)
	{
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_kelurahan'	=> $id_kelurahan,
			'fasilitas.id_rw'			=> $id_rw));
		$this->db->where('jenis_fasilitas.jenis','posyandu balita');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}


	public function lansia($id_rw,$id_kelurahan)
	{
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_kelurahan'	=> $id_kelurahan,
			'fasilitas.id_rw'			=> $id_rw));
		$this->db->where('jenis_fasilitas.jenis','posyandu lansia');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function posbindu($id_rw,$id_kelurahan)
	{
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_kelurahan'	=> $id_kelurahan,
			'fasilitas.id_rw'			=> $id_rw));
		$this->db->where('jenis_fasilitas.jenis','posbindu');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function ibadah($id_rw,$id_kelurahan)
	{
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_kelurahan'	=> $id_kelurahan,
			'fasilitas.id_rw'			=> $id_rw));
		$this->db->where('jenis_fasilitas.jenis','fasilitas ibadah');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function kesehatan($id_rw,$id_kelurahan)
	{
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_kelurahan'	=> $id_kelurahan,
			'fasilitas.id_rw'			=> $id_rw));
		$this->db->where('jenis_fasilitas.jenis','fasilitas kesehatan');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function pendidikan($id_rw,$id_kelurahan)
	{
		$this->db->select('fasilitas.*,jenis_fasilitas.jenis,rw.rw,kelurahan.nama_kelurahan');
		$this->db->from('fasilitas');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->where(array(
			'fasilitas.id_kelurahan'	=> $id_kelurahan,
			'fasilitas.id_rw'			=> $id_rw));
		$this->db->where('jenis_fasilitas.jenis','fasilitas pendidikan');
		$this->db->order_by('id_fasilitas','asc');
		$query = $this->db->get();
		return $query->result();
	}

	// Data terbaru
	public function check_data($id_kelurahan,$id_rw,$id_jenis_fasilitas,$longitude,$latitude,$nama_fasilitas)
	{
		$this->db->select('fasilitas.*,
						kelurahan.nama_kelurahan,
						rw.rw,jenis_fasilitas.jenis');	
		$this->db->from('fasilitas');	
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = fasilitas.id_kelurahan', 'left');
		$this->db->join('rw', 'rw.id_rw = fasilitas.id_rw', 'left');
		$this->db->join('jenis_fasilitas', 'jenis_fasilitas.id_jenis_fasilitas = fasilitas.id_jenis_fasilitas', 'left');
		$this->db->where(array( 'fasilitas.id_kelurahan'		=> $id_kelurahan,
								'fasilitas.id_rw'				=> $id_rw,
								'fasilitas.id_jenis_fasilitas'	=> $id_jenis_fasilitas,
								'fasilitas.longitude'			=> $longitude,
								'fasilitas.latitude'			=> $latitude,
								'fasilitas.nama_fasilitas'		=> $nama_fasilitas
							));
		$this->db->order_by('fasilitas.id_fasilitas','ASC');
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah
	public function tambah($data) {
		$this->db->insert('fasilitas',$data);
	}


	// Edit
	public function edit($data) {
		$this->db->where('id_fasilitas',$data['id_fasilitas']);
		$this->db->update('fasilitas',$data);
	}


	// Delete
	public function delete($data) {
		$this->db->where('id_fasilitas',$data['id_fasilitas']);
		$this->db->delete('fasilitas',$data);
	}
}

/* End of file User_model.php */
/* Location: ./application/models/User_model.php */