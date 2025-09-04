<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_kegiatan extends CI_Controller {


    // Load model
    public function __construct()
    {
        parent::__construct();
        $this->load->model('jenis_kegiatan_model');
    }

    public function index()
    {
        $jenis_keg = $this->jenis_kegiatan_model->listing();

        $valid = $this->form_validation;

        $valid->set_rules('nama_kegiatan','Nama Kegiatan','required',
            array('required'=>'Nama Kegiatan harus diisi'));

        if ($valid->run()===FALSE) {

           $data = array(
            'title'        => 'Jenis Kegiatan Pajero',
            'jenis_keg'    => $jenis_keg,
            'isi'          =>'admin/jenis_kegiatan/list');
           $this->load->view('admin/layout/wrapper', $data, FALSE);
       }else{
        $i  = $this->input;

        $data = array(  
            'nama_kegiatan' => $i->post('nama_kegiatan'),
            'keterangan'      => $i->post('keterangan')
        );
        $this->jenis_kegiatan_model->tambah($data);
        $this->session->set_flashdata('sukses', 'Data telah ditambah');
        redirect(base_url('admin/jenis_kegiatan'),'refresh');
    }
}

public function edit($id_jenis_keg)
{

        // Validasi
    $valid = $this->form_validation;

    $valid->set_rules('nama_kegiatan','nama kegiatan','required',
        array(  'required'      => 'nama kegiatan harus diisi'));


    if($valid->run()===FALSE) {
        // End validasi

        $data = array(  
            'title'     => 'Edit Jenis Kegiatan',
            'kegiatan'   => $this->jenis_kegiatan_model->detail($id_jenis_keg),
            'isi'       => 'admin/jenis_kegiatan/edit');
        $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Proses masuk ke database
    }else{
        $i  = $this->input;

        $data = array(  'id_jenis_keg'   => $id_jenis_keg,
            'nama_kegiatan' => $i->post('nama_kegiatan'),
            'keterangan' => $i->post('keterangan')
        );
        $this->jenis_kegiatan_model->edit($data);
        $this->session->set_flashdata('sukses', 'Data telah diedit');
        redirect(base_url('admin/jenis_kegiatan'),'refresh');
    }
        // End proses masuk database
}

}