<?php
class Mailbox extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('masuk') != TRUE) {
            $url = base_url('administrator');
            redirect($url);
        };
        $this->load->model('m_mailbox');
        $this->load->model('m_data_master');
        $this->load->model('m_pengguna');
        $this->load->library('upload');
    }


    function index()
    {

        $x['data']=$this->m_mailbox->get_all_mailbox();
        $x['titles'] = 'MailBox | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_pesan', $x);
    }
    function u_mailbox()
    {
        $x['titles'] = 'MailBox | Sistem Informasi Data Barang ';
        $this->load->view('user/v_pesan', $x);
    }

    function tulis(){
        $x['titles'] = 'Tulis Pesan | Sistem Informasi Data Barang';
        $x['pengguna'] =$this->m_pengguna->get_all_user();
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $this->load->view('admin/v_tulis_pesan', $x);
    }
}
