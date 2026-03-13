<?php
require FCPATH . 'vendor/autoload.php';
class Transaksi extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('masuk') != TRUE) {
			$url = base_url('administrator');
			redirect($url);
		};
		$this->load->model('m_transaksi');
		$this->load->model('m_data_master');
		$this->load->model('m_pengguna');
		$this->load->library('upload');
	}
	//Barang Masuk//
	function barang_masuk()
	{
		$tgl_awal  = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');

		if ($tgl_awal && $tgl_akhir) {
			$x['titles'] = 'Data Barang Masuk | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->filter_data_masuk($tgl_awal, $tgl_akhir);
		} else {
			$x['titles'] = 'Data Barang | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->get_all_barang_masuk();
		}

		$this->load->view('admin/v_barang_masuk', $x);
	}
	function u_barang_masuk()
	{
		$tgl_awal  = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');

		if ($tgl_awal && $tgl_akhir) {
			$x['titles'] = 'Data Barang Masuk | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->filter_data_masuk($tgl_awal, $tgl_akhir);
		} else {
			$x['titles'] = 'Data Barang | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->get_all_barang_masuk();
		}

		$this->load->view('user/v_barang_masuk', $x);
	}
	public function cetak_barang_masuk()
	{
		$x['data'] = $this->m_transaksi->get_all_barang_masuk();
		$html = $this->load->view('admin/v_cetak_barang_masuk', $x, true);
		$mpdf = new \Mpdf\Mpdf([
			'format' => 'legal',
			'margin_top' => 15,
			'margin_right' => 14,
			'margin_left' => 15,
			'margin_bottom' => 13,
		]);
		$mpdf->SetTitle('My Title');
		$mpdf->WriteHTML($html);
		$file_name = 'Barang Masuk.pdf';
		$mpdf->Output($file_name, 'D');
	}
	function filter_data_masuk()
	{
		$tgl_awal  = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');

		if ($tgl_awal && $tgl_akhir) {
			$data['data'] = $this->m_transaksi->filter_data_masuk($tgl_awal, $tgl_akhir);
		} else {
			$data['data'] = $this->m_transaksi->get_all_barang_masuk();
		}
		$data['titles'] = 'Data Barang | Sistem Informasi Data Barang ';
		$this->load->view('admin/v_barang_masuk', $data);
	}

	function add_barang_masuk()
	{
		$x['titles'] = 'Tambah Data Barang Masuk | Sistem Informasi Data Barang ';
		$x['barang'] = $this->m_data_master->get_all_barang();
		$x['supplier'] = $this->m_data_master->get_all_supplier();
		$x['code'] = $this->m_transaksi->TransaksiCode();
		$this->load->view('admin/v_barang_masuk_add', $x);
	}
	public function save_barang_masuk()
	{
		$kodetransaksi = strip_tags($this->input->post('transaksi'));
		$barang = strip_tags($this->input->post('barang'));
		$supplier = strip_tags($this->input->post('supplier'));
		$jumlah = strip_tags($this->input->post('jumlah'));
		$tanggal = strip_tags($this->input->post('tanggal'));
		$this->m_transaksi->save_barang_masuk($kodetransaksi, $barang, $supplier, $jumlah, $tanggal);
		echo $this->session->set_flashdata('msg', 'success');
		redirect('admin/transaksi/barang_masuk');
	}

	function delete_barang_masuk()
	{
		$kode = strip_tags($this->input->post('kode'));
		$barang = strip_tags($this->input->post('barang'));
		$jumlah = strip_tags($this->input->post('jumlah'));
		$this->m_transaksi->delete_barang_masuk($kode, $barang, $jumlah);
		echo $this->session->set_flashdata('msg', 'success-hapus');
		redirect('admin/transaksi/barang_masuk');
	}


	//Barang Keluar//
	function barang_keluar()
	{
		$tgl_awal  = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');

		if ($tgl_awal && $tgl_akhir) {
			$x['titles'] = 'Data Barang Keluar | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->filter_data_keluar($tgl_awal, $tgl_akhir);
		} else {
			$x['titles'] = 'Data Barang Keluar | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->get_all_barang_keluar();
		}

		$this->load->view('admin/v_barang_keluar', $x);
	}
	function u_barang_keluar()
	{
		$tgl_awal  = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');

		if ($tgl_awal && $tgl_akhir) {
			$x['titles'] = 'Data Barang Keluar | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->filter_data_keluar($tgl_awal, $tgl_akhir);
		} else {
			$x['titles'] = 'Data Barang Keluar | Sistem Informasi Data Barang ';
			$x['data'] = $this->m_transaksi->get_all_barang_keluar();
		}

		$this->load->view('user/v_barang_keluar', $x);
	}
	public function cetak_barang_keluar()
	{
		$x['data'] = $this->m_transaksi->get_all_barang_keluar();
		$html = $this->load->view('admin/v_cetak_barang_keluar', $x, true);
		$mpdf = new \Mpdf\Mpdf([
			'format' => 'legal',
			'margin_top' => 15,
			'margin_right' => 14,
			'margin_left' => 15,
			'margin_bottom' => 13,
		]);
		$mpdf->SetTitle('My Title');
		$mpdf->WriteHTML($html);
		$file_name = 'Barang Keluar.pdf';
		$mpdf->Output($file_name, 'D');
	}
	function filter_data_keluar()
	{
		$tgl_awal  = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');
		$data['data'] = $this->m_transaksi->filter_data_keluar($tgl_awal, $tgl_akhir);
		$data['titles'] = 'Data Barang Keluar | Sistem Informasi Data Barang ';
		$this->load->view('admin/v_barang_keluar', $data);
	}
	function barang_keluar_add()
	{
		$x['titles'] = 'Tambah Data Barang Keluar | Sistem Informasi Data Barang ';
		$x['barang'] = $this->m_data_master->get_all_barang();
		$x['supplier'] = $this->m_data_master->get_all_supplier();
		$x['code'] = $this->m_transaksi->TransaksiCode_keluar();
		$this->load->view('admin/v_barang_keluar_add', $x);
	}
	public function save_barang_keluar()
	{
		$kodetransaksi = strip_tags($this->input->post('transaksi'));
		$barang = strip_tags($this->input->post('barang'));
		$jumlah = strip_tags($this->input->post('jumlah'));
		$tanggal = strip_tags($this->input->post('tanggal'));
		$this->m_transaksi->save_barang_keluar($kodetransaksi, $barang, $jumlah, $tanggal);
		echo $this->session->set_flashdata('msg', 'success');
		redirect('admin/transaksi/barang_keluar');
	}

	function delete_barang_keluar()
	{
		$kode = strip_tags($this->input->post('kode'));
		$barang = strip_tags($this->input->post('barang'));
		$jumlah = strip_tags($this->input->post('jumlah'));
		$this->m_transaksi->delete_barang_keluar($kode, $barang, $jumlah);
		echo $this->session->set_flashdata('msg', 'success-hapus');
		redirect('admin/transaksi/barang_keluar');
	}
}
