<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email extends CI_Controller {

	public function index()
	{
		$config['protocol'] = 'sendmail';
		$config['charset'] = 'utf-8';
		$config['mailpath'] = '/usr/sbin/sendmail';
		$config['smtp_port'] =25;
		$config['priority'] =1;
		$config['wordwrap'] = TRUE;

		
		$this->load->library('email',$config);

		$this->email->from('noreply@sdshangtuah3jkt.sch.id', 'Your Name');
		$this->email->to('andoyoandoyo@gmail.com');
		$this->email->cc('javawebmedia@gmail.com');
		$this->email->bcc('contact@javawebmedia.com');

		$this->email->subject('Email Test');
		$this->email->message('Testing the email class.');

		$this->email->send();
	}

	// Kirim email
	public function kirim()
	{
		$this->load->library('email');
		
		$this->email->from('javawebmedia@gmail.com', 'Name');
		$this->email->to('andoyoandoyo@gmail.com');
		
		$this->email->subject('subject');
		$this->email->message('message');
		
		$this->email->send();
		
		echo $this->email->print_debugger();
	}

}

/* End of file Email.php */
/* Location: ./application/controllers/Email.php */