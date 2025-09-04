<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {

	// Main page contact
	public function index()	{
		$data = array(	'title'		=> 'Contact - Ekonomi Syariah',
						'isi'		=> 'contact/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

}

/* End of file Contact.php */
/* Location: ./application/controllers/Contact.php */