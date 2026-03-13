<?php
require FCPATH . 'vendor/autoload.php';
class Laporan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('masuk') != TRUE) {
            $url = base_url('administrator');
            redirect($url);
        };
        $this->load->model('m_laporan');
        $this->load->model('m_pengguna');
        $this->load->library('upload');
    }
    function stok()
    {
        $x['titles'] = 'Laporan Stok | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_laporan->get_all_stok();
        $this->load->view('admin/v_stok', $x);
    }
    public function cetak_stok()
    {
        $x['data'] = $this->m_laporan->get_all_stok();
        $html = $this->load->view('admin/v_cetak_laporan_stok', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'Laporan Stok.pdf';
        $mpdf->Output($file_name, 'D');
    }
    public function search()
    {
        $this->load->model('m_laporan');

        $filter = $this->input->get('filter'); // ambil dari URL
        $data['barang'] = $this->m_laporan->getFilter($filter);
        $data['titles'] = 'Laporan Stok | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_laporan_stok', $data);
    }
    //Laporan Masuk
    function laporan_masuk()
    {
        $x['titles'] = 'Laporan Masuk | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_laporan_masuk', $x);
    }
    function filter_laporan_masuk()
    {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $x['titles'] = 'Laporan Masuk | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_laporan->filter_laporan_masuk($tgl_awal, $tgl_akhir);
        $x['tanggal1'] = $tgl_awal;
        $x['tanggal2'] = $tgl_akhir;
        $this->load->view('admin/v_laporan_data_masuk', $x);
    }
    public function cetak_laporan_masuk()
    {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $x['data'] = $this->m_laporan->filter_laporan_masuk($tgl_awal, $tgl_akhir);
        $x['tanggal1'] = $tgl_awal;
        $x['tanggal2'] = $tgl_akhir;
        $html = $this->load->view('admin/v_cetak_laporan_masuk', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'Laporan Barang Masuk.pdf';
        $mpdf->Output($file_name, 'D');
    }
    ///
    function laporan_keluar()
    {
        $x['titles'] = 'Laporan Keluar | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_laporan_keluar', $x);
    }
    function filter_laporan_keluar()
    {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $x['titles'] = 'Laporan Keluar | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_laporan->filter_laporan_keluar($tgl_awal, $tgl_akhir);
        $x['tanggal1'] = $tgl_awal;
        $x['tanggal2'] = $tgl_akhir;
        $this->load->view('admin/v_laporan_data_keluar', $x);
    }
    
    public function cetak_laporan_keluar()
    {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $x['data'] = $this->m_laporan->filter_laporan_keluar($tgl_awal, $tgl_akhir);
        $html = $this->load->view('admin/v_cetak_laporan_keluar', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'laporan_keluar.pdf';
        $mpdf->Output($file_name, 'D');
    }
    public function cetak()
    {
        $this->load->model('siswa_model');
        $data['siswa'] = $this->siswa_model->getData();
        $this->load->library('pdf');
        $this->pdf->setPaper('A4', 'potrait');
        $this->pdf->filename = "laporan-data-siswa.pdf";
        $this->pdf->load_view('laporan_siswa', $data);
    }
}
