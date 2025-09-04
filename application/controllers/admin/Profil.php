<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library(array('ion_auth','form_validation'));
		$this->load->helper(array('url','language'));

		$this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));

		$this->lang->load('auth');
		$this->load->model('users_model');
		$this->log_user->add_log();
	}

	public function index()
	{
		$id 	= $this->session->userdata('user_id');
		$user 	= $this->users_model->detail($id);

		// Validasi
		$valid = $this->form_validation;

		$valid->set_rules('full_name','Nama lengkap','required',
		array(	'required'		=> '%s harus diisi'));

		$valid->set_rules('first_name','Nama alias','required',
		array(	'required'		=> '%s harus diisi'));
		
		$valid->set_rules('email','Email','required',
		array(	'required'		=> '%s harus diisi'));

		$valid->set_rules('company','Nama perusahaan','required',
		array(	'required'		=> '%s harus diisi'));
		
		if($valid->run() === FALSE) {
		// Validasi
		
		$data = array(	'title'	=> 'Perbarui Profil',
						'user'	=> $user,
						'isi'	=> 'admin/profil/list');

		$this->load->view('admin/layout/wrapper', $data);
		// Masuk database
		}else{
			$i = $this->input;
			$data = array(	'id'			=> $id,
							'full_name'		=> $i->post('full_name'),
							'first_name'	=> $i->post('first_name'),
							'email'			=> $i->post('email'),
							'company'		=> $i->post('company'),
							'phone'			=> $i->post('phone'),
							'ip_address'	=> $this->input->ip_address(),
							);
			
			$this->users_model->edit($data);						
			$this->session->set_flashdata('sukses','Data telah diperbarui');
			redirect(base_url('admin/profil'));
		}
		// End masuk database
	}

	// change password
	public function change_password()
	{
		$this->form_validation->set_rules('old', $this->lang->line('change_password_validation_old_password_label'), 'required');
		$this->form_validation->set_rules('new', $this->lang->line('change_password_validation_new_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|max_length[' . $this->config->item('max_password_length', 'ion_auth') . ']|matches[new_confirm]');
		$this->form_validation->set_rules('new_confirm', $this->lang->line('change_password_validation_new_password_confirm_label'), 'required');

		if (!$this->ion_auth->logged_in())
		{
			redirect(base_url('login'), 'refresh');
		}

		$user = $this->ion_auth->user()->row();

		if ($this->form_validation->run() == false)
		{
			// display the form
			// set the flash data error message if there is one
			$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

			$this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
			$this->data['old_password'] = array(
				'name' 			=> 'old',
				'id'   			=> 'old',
				'type' 			=> 'password',
				'placeholder'	=> 'Password lama',
				'class'			=> 'form-control'
			);
			$this->data['new_password'] = array(
				'name'    => 'new',
				'id'      => 'new',
				'type'    => 'password',
				'placeholder'	=> 'Password baru',
				'class'	=> 'form-control',
				'pattern' => '^.{'.$this->data['min_password_length'].'}.*$',
			);
			$this->data['new_password_confirm'] = array(
				'name'    => 'new_confirm',
				'id'      => 'new_confirm',
				'type'    => 'password',
				'placeholder'	=> 'Konfirmasi password',
				'class'	=> 'form-control',
				'pattern' => '^.{'.$this->data['min_password_length'].'}.*$',
			);
			$this->data['user_id'] = array(
				'name'  => 'user_id',
				'id'    => 'user_id',
				'type'  => 'hidden',
				'value' => $user->id,
			);

			$this->data['title'] 	= 'Perbarui Profil';
			$this->data['isi'] 		= 'admin/profil/change_password';

			// render
			$this->load->view('admin/profil/change_password', $this->data);
		}
		else
		{
			$identity = $this->session->userdata('identity');

			$change = $this->ion_auth->change_password($identity, $this->input->post('old'), $this->input->post('new'));

			if ($change)
			{
				//if the password was successfully changed
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				$this->logout();
			}
			else
			{
				$this->session->set_flashdata('message', $this->ion_auth->errors());
				redirect(base_url('admin/profil/change_password'), 'refresh');
			}
		}
	}

	public function _get_csrf_nonce()
	{
		$this->load->helper('string');
		$key   = random_string('alnum', 8);
		$value = random_string('alnum', 20);
		$this->session->set_flashdata('csrfkey', $key);
		$this->session->set_flashdata('csrfvalue', $value);

		return array($key => $value);
	}

	public function _valid_csrf_nonce()
	{
		$csrfkey = $this->input->post($this->session->flashdata('csrfkey'));
		if ($csrfkey && $csrfkey == $this->session->flashdata('csrfvalue'))
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function _render_page($view, $data=null, $returnhtml=false)//I think this makes more sense
	{

		$this->viewdata = (empty($data)) ? $this->data: $data;

		$view_html = $this->load->view($view, $this->viewdata, $returnhtml);

		if ($returnhtml) return $view_html;//This will return html on 3rd argument being true
	}

	// log the user out
	public function logout()
	{
		$this->data['title'] = "Logout";

		// log the user out
		$logout = $this->ion_auth->logout();

		// redirect them to the login page
		$this->session->set_flashdata('message', $this->ion_auth->messages());
		redirect(base_url('login'), 'refresh');
	}

}

/* End of file Profile.php */
/* Location: ./application/controllers/admin/Profile.php */