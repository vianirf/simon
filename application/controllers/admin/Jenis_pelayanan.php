<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_pelayanan extends CI_Controller {


    // Load model
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Jenis_pelayanan_model');
    }

    public function index()
    {
        $brosur = $this->Brosur_model->listing();

        $data = array(
            'title'     => 'Brosur Pelayanan UKM',
            'brosur'    => $brosur,
            'isi'       =>'admin/brosur/list'
        );
        $this->load->view('admin/layout/wrapper', $data, FALSE);
    }

    public function listjenis($id_pelayanan)
    {
        $id_pelayanan = $this->uri->segment(3);
        $jenis = $this->Jenis_pelayanan_model->bypelayanan();

        $valid = $this->form_validation;

        $valid->set_rules('tahun','tahun','required',
            array('required' => '%s harus diisi'));

        if($valid->run()) {
            $config['upload_path']      = './assets/upload/image/';
            $config['allowed_types']    = 'gif|jpg|png|jpeg';
            $config['max_size']         = '2400'; // KB
            $config['max_width']        = '3000'; // Pixel
            $config['max_height']       = '3000'; //Pixel
            
            $this->load->library('upload', $config);
            
            if ( ! $this->upload->do_upload('brosur')){

        // End validasi

                $data = array(  'title'     => 'Tambah Brosur',
                    'jenis'  => $jenis,
                    'error'     => $this->upload->display_errors(),
                    'isi'       => 'admin/jenis_pelayanan/list'
                );
                $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Masuk database
            }else{
                $upload_data                = array('uploads' =>$this->upload->data());
            // Image Editor
                $config['image_library']    = 'gd2';
                $config['source_image']     = './assets/upload/image/'.$upload_data['uploads']['file_name']; 
                $config['new_image']        = './assets/upload/image/thumbs/';
                $config['create_thumb']     = TRUE;
                $config['quality']          = "100%";
                $config['maintain_ratio']   = TRUE;
            $config['width']            = 360; // Pixel
            $config['height']           = 360; // Pixel
            $config['x_axis']           = 0;
            $config['y_axis']           = 0;
            $config['thumb_marker']     = '';
            $this->load->library('image_lib', $config);
            $this->image_lib->resize();

            $i = $this->input;
            'id_pelayanan'   => $id_pelayanan,
            'gambar'        => $upload_data['uploads']['file_name'],
            'tahun'  => $i->post('tahun')
        );
$this->Jenis_pelayanan_model->tambah($data);
$this->session->set_flashdata('sukses', 'Data telah ditambah');
redirect(base_url('admin/Jenis_pelayanan/.'$id_pelayanan),'refresh');
}}
        // End masuk database
$data = array(  'title'     => 'Tambah Berita',
    'jenis'  => $jenis,
    'isi'       => 'admin/jenis_pelayanan/list'
);
$this->load->view('admin/layout/wrapper', $data, FALSE);

}


public function tambah()
{

    $brosur = $this->Brosur_model->listing();

    $config['upload_path']      = './assets/upload/image/';
    $config['allowed_types']    = 'gif|jpg|png|jpeg';
            $config['max_size']         = '2400'; // KB
            $config['max_width']        = '3000'; // Pixel
            $config['max_height']       = '3000'; //Pixel
            
            $this->load->library('upload', $config);
            
            if ( ! $this->upload->do_upload('brosur')){

        // End validasi

                $data = array(  'title'     => 'Tambah Brosur',
                    'brosur'  => $brosur,
                    'error'     => $this->upload->display_errors(),
                    'isi'       => 'admin/brosur/tambah'
                );
                $this->load->view('admin/layout/wrapper', $data, FALSE);
        // Masuk database
            }else{
                $upload_data                = array('uploads' =>$this->upload->data());
            // Image Editor
                $config['image_library']    = 'gd2';
                $config['source_image']     = './assets/upload/image/'.$upload_data['uploads']['file_name']; 
                $config['new_image']        = './assets/upload/image/thumbs/';
                $config['create_thumb']     = TRUE;
                $config['quality']          = "100%";
                $config['maintain_ratio']   = TRUE;
                $config['width']            = 360; // Pixel
                $config['height']           = 360; // Pixel
                $config['x_axis']           = 0;
                $config['y_axis']           = 0;
                $config['thumb_marker']     = '';
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $i = $this->input;
                $data = array(  'id_user'       => $this->session->userdata('id_user'),
                    'id_pelayanan'   => $i->post('id_pelayanan'),
                    'gambar'        => $upload_data['uploads']['file_name'],
                    'tanggal_post'  => date('Y-m-d H:i:s')
                );
                $this->'Brosur_model'->tambah($data);
                $this->session->set_flashdata('sukses', 'Data telah ditambah');
                redirect(base_url('admin/berita'),'refresh');
            }
        // End masuk database
            $data = array(  'title'     => 'Tambah Berita',
                'kategori'  => $kategori,
                'isi'       => 'admin/berita/tambah'
            );
            $this->load->view('admin/layout/wrapper', $data, FALSE);
        }
    }

}


/* End of file Berita.php */
/* Location: ./application/controllers/admin/Berita.php */