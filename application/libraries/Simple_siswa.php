<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simple_siswa {
	
	// SET SUPER GLOBAL
	var $CI = NULL;
	public function __construct() {
		$this->CI =& get_instance();
	}
	
	// Login
	public function login($username, $password)
	{
		// Query untuk pencocokan data
		$checking = $this->CI->db->get_where('member', array('username' => $username, 'password' => sha1($password)));
										
		// Jika ada hasilnya
		if($checking->num_rows() == 1)
		{
			$query 	= $this->CI->db->query('SELECT * FROM member WHERE username = "'.$username.'" AND password = "'.sha1($password).'"');

			$member = $query->row();
			$id 	= $member->member_id;
			$nama	= $member->nama;
			$level	= $member->akses_level;
			$status	= $member->status_akun;

			if($status != "Active")
			{
				$this->CI->session->set_flashdata('warning', 'Maaf, akun Anda belum di aktivasi/ telah di nonaktifkan. Untuk aktivasi akun, silahkan periksa kotak masuk/ folder spam yang terdapat pada akun username Anda.');
				redirect(base_url('member/login'),'refresh');
			}

			$this->CI->session->set_userdata('id', $id);
			$this->CI->session->set_userdata('nama', $nama);
			$this->CI->session->set_userdata('username', $username);
			$this->CI->session->set_userdata('status_akun', $status);
			$this->CI->session->set_userdata('akses_level', $level);
			$this->CI->session->set_userdata('id_login', uniqid(rand()));
			
			// Redirect ke halaman member
			redirect(base_url('member/dashboard'));
		}
		else
		{
			$this->CI->session->set_flashdata('gagal', 'Username atau password yang Anda masukkan salah.');
			redirect(base_url('masuk'));
		}
		return false;
	}
	
	// Cek login
	public function cek_login() {
		if($this->CI->session->userdata('username') == '' && $this->CI->session->userdata('akses_level')=='')
		{
			$this->CI->session->set_flashdata('gagal', 'Oops...! Silakan login dulu');
			redirect(base_url('masuk'));
		}	
	}
	
	// Logout
	public function logout($redirect) {
		$this->CI->session->unset_userdata('username');
		$this->CI->session->unset_userdata('akses_level');
		$this->CI->session->unset_userdata('nama');
		$this->CI->session->unset_userdata('id_login');
		$this->CI->session->unset_userdata('id');
		$this->CI->session->set_flashdata('sukses',
		'Terimakasih, Anda berhasil logout');
		redirect(base_url('masuk'));
	}
	
}