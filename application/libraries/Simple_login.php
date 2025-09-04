<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simple_login {
	
	// SET SUPER GLOBAL
	var $CI = NULL;
	public function __construct() {
		$this->CI =& get_instance();
		$this->CI->load->database();
	}
	
	// Login
	public function login($username, $password) {
		// Query untuk pencocokan data
		$query = $this->CI->db->get_where('users', array(
										'username' => $username, 
										'password' => sha1($password)
										));
										
		// Jika ada hasilnya
		if($query->num_rows() == 1) {
			$row 	= $this->CI->db->query('SELECT * FROM users WHERE username = "'.$username.'" AND password = "'.sha1($password).'"');
			$admin 		= $row->row();
			$id 		= $admin->id_user;
			$nama		= $admin->nama;
			$level		= $admin->akses_level;
			$referensi 	= $admin->referensi;
			// $_SESSION['username'] = $username;
			$this->CI->session->set_userdata('username', $username); 
			$this->CI->session->set_userdata('akses_level', $level); 
			$this->CI->session->set_userdata('referensi', $referensi);
			$this->CI->session->set_userdata('nama', $nama); 
			$this->CI->session->set_userdata('id_login', uniqid(rand()));
			$this->CI->session->set_userdata('id', $id);
			$this->CI->session->set_userdata('id_user', $id);
			// Kalau benar di redirect
			if($level=="Provinsi") {
				redirect(base_url('provinsi/dasbor'));
			}elseif($level=="Universitas") {
				redirect(base_url('kampus/dasbor'));
			}else{
				redirect(base_url('admin/dasbor'));
			}
		}else{
			$this->CI->session->set_flashdata('sukses',
			'Oopss.. Username/password salah');
			redirect(base_url('login'));
		}
		return false;
	}
	
	// Cek login
	public function cek_login() {
		if($this->CI->session->userdata('username') == '' && 
		$this->CI->session->userdata('akses_level')=='') {
			$this->CI->session->set_flashdata('sukses',
			'Oops...silakan login dulu');
			redirect(base_url('login'));
		}	
	}

	// Cek login
	public function check_login() {
		if($this->CI->session->userdata('username') == '' && 
		$this->CI->session->userdata('akses_level')=='') {
			$this->CI->session->set_flashdata('sukses',
			'Oops...silakan login dulu');
			redirect(base_url('login'));
		}	
	}

	// Cek login
	public function check_pusat() {
		if($this->CI->session->userdata('akses_level')=='Provinsi' || $this->CI->session->userdata('akses_level')=='Universitas' || $this->CI->session->userdata('akses_level')=='Users') {
			$this->CI->session->set_flashdata('sukses',
			'Oops...silakan login dulu');
			redirect(base_url('login'));
		}	
	}
	
	// Logout
	public function logout() {
		$this->CI->session->unset_userdata('username');
		$this->CI->session->unset_userdata('akses_level');
		$this->CI->session->unset_userdata('nama');
		$this->CI->session->unset_userdata('referensi');
		$this->CI->session->unset_userdata('id_login');
		$this->CI->session->unset_userdata('id');
		$this->CI->session->unset_userdata('id_user');
		$this->CI->session->set_flashdata('sukses',
		'Terimakasih, Anda berhasil logout');
		redirect(base_url('login'));
	}
	
}