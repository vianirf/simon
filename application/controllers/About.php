<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {

	// Main page about
	public function index()	{
		$data = array(	'title'		=> 'About Us - Ekonomi Syariah',
						'isi'		=> 'about/list');
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Kirim email
	public function kirim_email()
	{
		$this->load->library('email');
		
		$this->email->from('email@email.com', 'Name');
		$this->email->to('someone@example.com');
		$this->email->cc('another@example.com');
		$this->email->bcc('and@another.com');
		
		$this->email->subject('subject');
		$this->email->message('message');
		
		$this->email->send();
		
		echo $this->email->print_debugger();
	}

}

/* End of file About.php */
/* Location: ./application/controllers/About.php */