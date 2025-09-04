<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_pelayanan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here

		$this->load->database();
	}


	// Listing data
	public function listing() {
		$this->db->select('jenis_pelayanan.*, pelayanan.gambar');
		$this->db->from('jenis_pelayanan');
		// Join dg 2 tabel
		$this->db->join('pelayanan','pelayanan.id_pelayanan = jenis_pelayanan.id_pelayanan','LEFT');
		// End join
		$this->db->order_by('id_pelayanan','DESC');
		$query = $this->db->get();
		return $query->result();
	}

	public function bypelayanan($id_pelayanan)
	{
		$this->db->select('jenis_pelayanan.*,pelayanan.judul_pelayanan,pelayanan.id_pelayanan');
		$this->db->from('jenis_pelayanan');
		$this->db->join('pelayanan', 'pelayanan.id_pelayanan = jenis_pelayanan.id_pelayanan', 'left');
		$this->db->where(array(
			'jenis_pelayanan.id_pelayanan' => $id_pelayanan,
			'status' => 'aktif'));
		$this->db->order_by('jenis_pelayanan.id_pelayanan', 'desc');
		$query = $this->db->get();
		return $query->row();
	}

	public function pelayanan($id_pelayanan)
	{
		$this->db->select('*');
		$this->db->from('jenis_pelayanan');
		$this->db->where('id_pelayanan', $id_pelayanan);
		$this->db->order_by('id_pelayanan', 'desc');
		$query = $this->db->get();
		return $query->result();

	}

	public function detail($id_jenis)
	{
		$query = $this->db->get_where('jenis_pelayanan',array('id_jenis'=>$id_jenis));
		return $query->row();
	}

	public function tambah($data)
	{
		$this->db->insert('jenis_pelayanan',$data);
	}

	public function edit($data)
	{
		$this->db->where('id_jenis', $data['id_jenis']);
		$this->db->update('jenis_pelayanan', $data);
	}

	public function delete($data)
	{
		$this->db->where('id_jenis', $data['id_jenis']);
		$this->db->delete('jenis_pelayanan', $data);
	}


	

}

/* End of file Brosur_model.php */
/* Location: ./application/models/Brosur_model.php */