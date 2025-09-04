<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_sdm_rw extends CI_Controller {


    // Load model
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Jenis_sdm_rw_model');
    }

    public function index()
    {
        $jenis_sdm       = $this->Jenis_sdm_rw_model->listing();

        // Validasi
        $valid = $this->form_validation;

        $valid->set_rules('jenis_sdm','Jenis SDM','required|is_unique[jenis_sdm_rw.jenis_sdm]',
            array(  'required'      => 'Jenis SDM harus diisi',
                    'is_unique'     => 'Jenis SDM Sudah ada,buat nama yang baru'));

        if($valid->run()===FALSE) {
        // End validasi

            $data = array(  
                'title'     => 'Data Jenis SDM',
                'jenis_sdm'  => $jenis_sdm,
                'isi'       => 'admin/jenis_sdm_rw/list');
            $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Proses masuk ke database
        }else{
            $i  = $this->input;

            $data = array( 
                'jenis_sdm'     => $i->post('jenis_sdm')
            );
            $this->Jenis_sdm_rw_model->tambah($data);
            $this->session->set_flashdata('sukses', 'Data telah ditambah');
            redirect(base_url('admin/jenis_sdm_rw'),'refresh');
        }

        
    }

    public function edit($id_jenis_sdm)
    {

        // Validasi
        $valid = $this->form_validation;

        $valid->set_rules('jenis_sdm','Jenis SDM','required',
            array(  'required'      => 'Jenis SDM harus diisi'));


        if($valid->run()===FALSE) {
        // End validasi

            $data = array(  'title'     => 'Edit Data SDM',
                'jenis_sdm'  => $this->Jenis_sdm_rw_model->detail($id_jenis_sdm),
                'isi'       => 'admin/jenis_sdm_rw/edit');
            $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Proses masuk ke database
        }else{
            $i  = $this->input;

            $data = array(  'id_jenis_sdm'   => $id_jenis_sdm,
                'jenis_sdm' => $i->post('jenis_sdm')
            );
            $this->Jenis_sdm_rw_model->edit($data);
            $this->session->set_flashdata('sukses', 'Data telah diedit');
            redirect(base_url('admin/jenis_sdm_rw'),'refresh');
        }
        // End proses masuk database
    }


   // Delete
    public function delete($id_jenis_sdm) {
        // Proteksi proses delete harus login
        $this->simple_login->cek_login();
        $jenis_sdm = $this->Jenis_sdm_rw_model->detail($id_jenis_sdm);

        // End hapus gambar
        $data = array('id_jenis_sdm'  => $id_jenis_sdm);
        $this->Jenis_sdm_rw_model->delete($data);
        $this->session->set_flashdata('sukses', 'Data telah dihapus');
        redirect(base_url('admin/jenis_sdm_rw'),'refresh');
    }
}


/* End of file Berita.php */
/* Location: ./application/controllers/admin/Berita.php */