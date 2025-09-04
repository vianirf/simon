<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_user
{
	protected $CI;

	public function __construct()
	{
        $this->CI =& get_instance();
        $this->CI->load->model('kunjungan_model');
        $this->CI->load->model('user_model');
        $this->CI->load->model('member_model');
	
		date_default_timezone_set('Asia/Jakarta');
		if($this->CI->uri->segment(1)=="admin")
		{
			$url_log	= str_replace('index.php/','',current_url());
			if($this->CI->session->userdata('id_user') != "") {
				$id_user		= $this->CI->session->userdata('id_user');
				$id_log 		= $id_user;
				$user_log 		= $this->CI->user_model->detail($id_user);
				$username_log 	= $user_log->username;
				$akses_level_log= $user_log->akses_level;
				$jenis 			= 'Administrator';
			}elseif($this->CI->session->userdata('id_member') != "") {
				$id_member		= $this->CI->session->userdata('id_member');
				$id_log 		= $id_member;
				$user_log 		= $this->CI->member_model->detail($id_member);
				$akses_level_log= $user_log->akses_level;
				$username_log 	= $user_log->username;
				$jenis 			= 'Member';
			}else{
				$id_log			= 0;
				$username_log 	= '-';
				$akses_level_log= '-';
				$jenis 			= '-';
			}
			$data_log = array(	'ip_address'	=> $this->CI->input->ip_address(),
								'id_user'		=> $id_log,
								'username'		=> $username_log,
								'akses_level'	=> $akses_level_log,
								'url'			=> $url_log,
								'jenis'			=> $jenis
							);
			$this->CI->kunjungan_model->data_log($data_log);
		}elseif($this->CI->uri->segment(1)=="login") {
			$url_log	= str_replace('index.php/','',current_url());

			if($this->CI->session->userdata('id_user') != "") {
				$id_user		= $this->CI->session->userdata('id_user');
				$id_log 		= $id_user;
				$user_log 		= $this->CI->user_model->detail($id_user);
				$akses_level_log= $user_log->akses_level;
				$username_log 	= $user_log->username;
				$jenis 			= 'Administrator';
			}else{
				$id_log			= 0;
				$username_log 	= '-';
				$akses_level_log= '-';
				$jenis 			= 'Administrator';
			}
			$data_log = array(	'ip_address'	=> $this->CI->input->ip_address(),
								'id_user'		=> $id_log,
								'url'			=> $url_log,
								'jenis'			=> $jenis
							);
			$this->CI->kunjungan_model->data_log($data_log);
		}
	}

}

/* End of file Log_user.php */
/* Location: ./application/libraries/Log_user.php */
