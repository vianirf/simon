<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_login {
	
	// SET SUPER GLOBAL
	var $CI = NULL;
	public function __construct() {
		$this->CI =& get_instance();
	}
	
	// Login
	public function login($username, $password)
	{
		// Query untuk pencocokan data
		$checking = $this->CI->db->get_where('member', 
							array(	'username' => $username, 
									'password' => sha1($password)));
										
		// Jika ada hasilnya
		if($checking->num_rows() == 1)
		{
			$query 	= $this->CI->db->query('SELECT * FROM member WHERE username = "'.$username.'" AND password = "'.sha1($password).'"');

			$member = $query->row();
			$id 	= $member->id_member;
			$nama	= $member->nama;
			$level	= $member->akses_level;
			$status	= $member->status_akun;

			if($status != "Active")
			{
				$this->CI->session->set_flashdata('warning', 'Maaf, akun Anda belum di aktivasi/ telah di nonaktifkan. Untuk aktivasi akun, silahkan periksa kotak masuk/ folder spam yang terdapat pada akun email Anda.');
				redirect(base_url('member/login'),'refresh');
			}

			$this->CI->session->set_userdata('id_member', $id);
			$this->CI->session->set_userdata('nama_member', $nama);
			$this->CI->session->set_userdata('username_member', $username);
			$this->CI->session->set_userdata('status_akun', $status);
			$this->CI->session->set_userdata('akses_level_member', $level);
			$this->CI->session->set_userdata('id_login', uniqid(rand()));
			
			// Redirect ke halaman member
			redirect(base_url('member/dashboard'));
		}
		else
		{
			$this->CI->session->set_flashdata('gagal', 'Oopss...! Username/ password yang Anda masukkan salah.');
			redirect(base_url('member/login'));
		}
		return false;
	}
	
	// Cek login
	public function cek_login() {
		if($this->CI->session->userdata('username_member') == '' && $this->CI->session->userdata('akses_level_member')=='')
		{
			$this->CI->session->set_flashdata('gagal', 'Oops...! Silakan login terlebih dahulu.');
			redirect(base_url('member/login'));
		}	
	}
	
	// Logout
	public function logout() {
		$this->CI->session->unset_userdata('username_member');
		$this->CI->session->unset_userdata('akses_level_member');
		$this->CI->session->unset_userdata('nama_member');
		$this->CI->session->unset_userdata('id_login_member');
		$this->CI->session->unset_userdata('id_member');
		$this->CI->session->set_flashdata('sukses',
		'Terima kasih, Anda berhasil logout');
		redirect(base_url('member/login'));
	}
	
}