<?php
class Dashboard extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('masuk') != TRUE) {
            $url = base_url('administrator');
            redirect($url);
        };
        $this->load->model('m_data_master');
    }
    function index()
    {
        if ($this->session->userdata('akses') == '1') {
            $x['titles'] = 'Dashboard | Sistem Informasi Data Barang ';
            $x['minimum'] = $this->m_data_master->get_all_barang_batas_minimum();
            $this->load->view('admin/v_dashboard', $x);
        }elseif ($this->session->userdata('akses') == '2') {
           $x['titles'] = 'Dashboard | Sistem Informasi Data Barang ';
            $x['minimum'] = $this->m_data_master->get_all_barang_batas_minimum();
            $this->load->view('user/v_dashboard', $x);
        }
         else {
            redirect('administrator');
        }
    }

    function user()
    {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');

        if ($tgl_awal && $tgl_akhir) {
            $data['data'] = $this->m_barang_masuk->filter_data($tgl_awal, $tgl_akhir);
        } else {
            $data['data'] = $this->m_barang_masuk->get_all_barang_masuk();
        }

        $this->load->view('admin/user', $data);
    }
    function tentang()
    {
        $x['titles'] = 'tentang | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_tentang', $x);
    }
    function mailbox()
    {
        $x['titles'] = 'MailBox | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_mailbox', $x);
    }
    function u_mailbox()
    {
        $x['titles'] = 'MailBox | Sistem Informasi Data Barang ';
        $this->load->view('user/v_mailbox', $x);
    }
    
}
