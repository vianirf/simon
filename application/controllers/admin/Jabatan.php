<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan extends CI_Controller {


    // Load model
    public function __construct()
    {
        parent::__construct();
        $this->load->model('jabatan_model');
    }

    public function index()
    {
        $jabatan       = $this->jabatan_model->listing();

        // Validasi
        $valid = $this->form_validation;

        $valid->set_rules('nama_jabatan','Nama jabatan','required|is_unique[m_jabatan.nama_jabatan]',
            array(  'required'      => 'Nama Jabatan harus diisi',
                    'is_unique'     => 'Nama Jabatan Sudah ada,buat nama yang baru'));

        if($valid->run()===FALSE) {
        // End validasi

            $data = array(  
                'title'     => 'Data Jabatan',
                'jabatan'   => $jabatan,
                'isi'       => 'admin/jabatan/list');
            $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Proses masuk ke database
        }else{
            $i  = $this->input;

            $data = array( 
                'nama_jabatan'     => $i->post('nama_jabatan')
            );
            // print_r($data);die();
            $this->jabatan_model->tambah($data);
            $this->session->set_flashdata('sukses', 'Data telah ditambah');
            redirect(base_url('admin/jabatan'),'refresh');
        }

        
    }

    public function edit($id_jabatan)
    {

        // Validasi
        $valid = $this->form_validation;

        $valid->set_rules('nama_jabatan','nama jabatan','required',
            array(  'required'      => 'nama jabatan harus diisi'));


        if($valid->run()===FALSE) {
        // End validasi

            $data = array(  
                'title'     => 'Edit Jabatan',
                'jabatan'   => $this->jabatan_model->detail($id_jabatan),
                'isi'       => 'admin/jabatan/edit');
            $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Proses masuk ke database
        }else{
            $i  = $this->input;

            $data = array(  'id_jabatan'   => $id_jabatan,
                'nama_jabatan' => $i->post('nama_jabatan')
            );
            $this->jabatan_model->edit($data);
            $this->session->set_flashdata('sukses', 'Data telah diedit');
            redirect(base_url('admin/jabatan'),'refresh');
        }
        // End proses masuk database
    }


   // Delete
    public function delete($id_jabatan) {
        // Proteksi proses delete harus login
        $this->simple_login->cek_login();
        $jabatan = $this->jabatan_model->detail($id_jabatan);

        // End hapus gambar
        $data = array('id_jabatan'  => $id_jabatan);
        $this->jabatan_model->delete($data);
        $this->session->set_flashdata('sukses', 'Data telah dihapus');
        redirect(base_url('admin/jabatan_rw'),'refresh');
    }
}


/* End of file Berita.php */
/* Location: ./application/controllers/admin/Berita.php */