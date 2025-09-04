<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Map extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('provinsi_model');
	}

	// Map Indonesia
	public function index()
	{
		$data = array(	'title'		=> 'Map');
		$this->load->view('map/list', $data, FALSE);	
	}

	// Data lokasi
	public function lokasi()
	{
		header("Content-type: text/xml");
		$provinsi = $this->provinsi_model->listing();
		echo '<markers>';
		foreach($provinsi as $provinsi) {
			echo '<marker id="'.$provinsi->id_provinsi.'" name="'.$provinsi->nama_provinsi.'" address="'.$provinsi->nama_provinsi.'" lat="'.$provinsi->latitude.'" lng="'.$provinsi->longitude.'" type="restaurant"/>';
		}
		echo '</markers>';
	}

}

/* End of file Map.php */
/* Location: ./application/controllers/Map.php */