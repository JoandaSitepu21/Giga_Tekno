<?php
require FCPATH . 'vendor/autoload.php';
class Data_master extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('masuk') != TRUE) {
            $url = base_url('administrator');
            redirect($url);
        };
        $this->load->model('m_data_master');
        $this->load->model('m_pengguna');
        $this->load->library('upload');
    }

    ///Kategori///
    function kategori()
    {
        $x['titles'] = 'Data Kategori | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_kategori();
        $this->load->view('admin/v_kategori', $x);
    }
    function u_kategori()
    {
        $x['titles'] = 'Data Kategori | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_kategori();
        $this->load->view('user/v_kategori', $x);
    }
    public function cetak_kategori()
    {
        $x['data'] = $this->m_data_master->get_all_kategori();
        $html = $this->load->view('admin/v_cetak_kategori', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'kategori.pdf';
        $mpdf->Output($file_name, 'D');
    }
    public function save_kategori()
    {
        $data = [
            'kategori_nama'  => $this->input->post('kategori'),
            'kategori_author' => $this->input->post('author')
        ];

        $this->m_data_master->save_kategori($data);
        echo $this->session->set_flashdata('msg', 'success');
        redirect('admin/data_master/kategori');
    }
    public function update_kategori($id)
    {
        $data = [
            'kategori_nama'  => $this->input->post('kategori'),
            'kategori_author' => $this->input->post('author')
        ];

        $this->m_data_master->update_kategori($id, $data);
        echo $this->session->set_flashdata('msg', 'info');
        redirect('admin/data_master/kategori');
    }
    public function delete_kategori($id)
    {
        $this->m_data_master->delete_kategori($id);
        echo $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/data_master/kategori');
    }
    ///Sub Kategori///
    public function sub_kategori()
    {
        $x['titles'] = 'Data Sub Kategori | Sistem Informasi Data Barang';
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['data'] = $this->m_data_master->get_all_subkategori();
        $this->load->view('admin/v_sub_kategori', $x);
    }
     public function u_sub_kategori()
    {
        $x['titles'] = 'Data Sub Kategori | Sistem Informasi Data Barang';
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['data'] = $this->m_data_master->get_all_subkategori();
        $this->load->view('user/v_sub_kategori', $x);
    }
    public function cetak_subkategori()
    {
        $x['data'] = $this->m_data_master->get_all_subkategori();
        $html = $this->load->view('admin/v_cetak_subkategori', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'Subkategori.pdf';
        $mpdf->Output($file_name, 'D');
    }
    public function save_subkategori()
    {
        $data = [
            'subkategori_kategori_id'  => $this->input->post('kategori'),
            'subkategori_nama'  => $this->input->post('subkategori'),
            'subkategori_author' => $this->input->post('author')

        ];
        $this->m_data_master->save_subkategori($data);
        echo $this->session->set_flashdata('msg', 'success');
        redirect('admin/data_master/sub_kategori');
    }


    public function update_subkategori($id)
    {
        $data = [
            'subkategori_kategori_id'  => $this->input->post('kategori'),
            'subkategori_nama'  => $this->input->post('subkategori'),
            'subkategori_author' => $this->input->post('author')
        ];

        $this->m_data_master->update_subkategori($id, $data);
        echo $this->session->set_flashdata('msg', 'info');
        redirect('admin/data_master/sub_kategori');
    }

    public function delete_subkategori($id)
    {
        $this->m_data_master->delete_subkategori($id);
        echo $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/data_master/sub_kategori');
    }

    ///Satuan///
    function satuan()
    {
        $x['titles'] = 'Data Satuan | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_satuan();
        $this->load->view('admin/v_satuan', $x);
    }
    function u_satuan()
    {
        $x['titles'] = 'Data Satuan | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_satuan();
        $this->load->view('user/v_satuan', $x);
    }
    public function cetak_satuan()
    {
        $x['data'] = $this->m_data_master->get_all_satuan();
        $html = $this->load->view('admin/v_cetak_satuan', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'satuan.pdf';
        $mpdf->Output($file_name, 'D');
    }
    public function simpan_satuan()
    {
        $data = [
            'satuan_nama'  => $this->input->post('satuan'),
            'satuan_author' => $this->input->post('author')
        ];

        $this->m_data_master->simpan_satuan($data);
        echo $this->session->set_flashdata('msg', 'success');
        redirect('admin/data_master/satuan');
    }


    public function update_satuan($id)
    {
        $data = [
            'satuan_nama'  => $this->input->post('satuan'),
            'satuan_author' => $this->input->post('author')
        ];

        $this->m_data_master->update_satuan($id, $data);
        echo $this->session->set_flashdata('msg', 'info');
        redirect('admin/data_master/satuan');
    }
    public function delete_satuan($id)
    {
        $this->m_data_master->delete_satuan($id);
        echo $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/data_master/satuan');
    }


    ///Supplier//
    function supplier()
    {
        $x['titles'] = 'Data Supplier | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_supplier();
        $this->load->view('admin/v_supplier', $x);
    }
    function u_supplier()
    {
        $x['titles'] = 'Data Supplier | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_supplier();
        $this->load->view('user/v_supplier', $x);
    }
    public function cetak_supplier()
    {
        $x['data'] = $this->m_data_master->get_all_supplier();
        $html = $this->load->view('admin/v_cetak_supplier', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->SetTitle('My Title');
        $mpdf->WriteHTML($html);
        $file_name = 'Supplier.pdf';
        $mpdf->Output($file_name, 'D');
    }
    public function add_supplier()
    {
        $x['titles'] = 'Tambah Data Supplier | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_supplier();
        $this->load->view('admin/v_supplier_add', $x);
    }

    public function save_supplier()
    {
        $data = [
            'supplier_nama'  => $this->input->post('nama'),
            'supplier_no_identitas'  => $this->input->post('noidentitas'),
            'supplier_alamat'  => $this->input->post('alamat'),
            'supplier_kota'  => $this->input->post('kota'),
            'supplier_kodepos'  => $this->input->post('kodepos'),
            'supplier_negara'  => $this->input->post('negara'),
            'supplier_notelp'  => $this->input->post('notelp'),
            'supplier_email'  => $this->input->post('email'),
            'supplier_nofax' => $this->input->post('nofax'),
            'supplier_NPWP' => $this->input->post('npwp'),
            'supplier_situs' => $this->input->post('situs'),
            'supplier_auhtor' => $this->input->post('author')
        ];

        $this->m_data_master->save_supplier($data);
        echo $this->session->set_flashdata('msg', 'success');
        redirect('admin/data_master/supplier');
    }

    public function edit_supplier($id)
    {
        $data['supplier'] = $this->m_data_master->get_supplier_ById($id);
        $data['titles'] = 'Edit Data Supplier | Sistem Informasi Data Barang ';
        $this->load->view('admin/v_supplier_edit', $data);
    }

    public function update_supplier($id)
    {
        $data = [
            'supplier_nama'  => $this->input->post('nama'),
            'supplier_no_identitas'  => $this->input->post('noidentitas'),
            'supplier_alamat'  => $this->input->post('alamat'),
            'supplier_kota'  => $this->input->post('kota'),
            'supplier_kodepos'  => $this->input->post('kodepos'),
            'supplier_negara'  => $this->input->post('negara'),
            'supplier_notelp'  => $this->input->post('notelp'),
            'supplier_email'  => $this->input->post('email'),
            'supplier_nofax' => $this->input->post('nofax'),
            'supplier_NPWP' => $this->input->post('npwp'),
            'supplier_situs' => $this->input->post('situs'),
            'supplier_auhtor' => $this->input->post('author')
        ];

        $this->m_data_master->update_supplier($id, $data);
        echo $this->session->set_flashdata('msg', 'info');
        redirect('admin/data_master/supplier');
    }

    public function delete_supplier($id)
    {
        $this->m_data_master->delete_supplier($id);
        echo $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/data_master/supplier');
    }

    ///Barang

    function barang()
    {
        $x['titles'] = 'Data Barang | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_barang();
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['sub_kategori'] = $this->m_data_master->get_all_subkategori();
        $this->load->view('admin/v_barang', $x);
    }
    function u_barang()
    {
        $x['titles'] = 'Data Barang | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_all_barang();
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['sub_kategori'] = $this->m_data_master->get_all_subkategori();
        $this->load->view('user/v_barang', $x);
    }
    public function cetak_barang()
    {
        $x['data'] = $this->m_data_master->get_all_barang();
        $html = $this->load->view('admin/v_cetak_barang', $x, true);
        $mpdf = new \Mpdf\Mpdf([
            'format' => 'legal',
            'margin_top' => 15,
            'margin_right' => 14,
            'margin_left' => 15,
            'margin_bottom' => 13,
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output('Barang_masuk.pdf', 'D', \Mpdf\Output\Destination::FILE);
    }
    function barang_add()
    {
        $x['titles'] = 'Tambah Data Barang | Sistem Informasi Data Barang ';
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['sub_kategori'] = $this->m_data_master->get_all_subkategori();
        $x['satuan'] = $this->m_data_master->get_all_satuan();
        $x['kodebarang'] = $this->m_data_master->CreateCode();
        $this->load->view('admin/v_barang_add', $x);
    }
    function barang_edit($id)
    {
        $x['titles'] = 'Ubah Data Barang | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_barang_ById($id);
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['sub_kategori'] = $this->m_data_master->get_all_subkategori();
        $x['kodebarang'] = $this->m_data_master->CreateCode();
        $this->load->view('admin/v_barang_edit', $x);
    }

    function barang_detail($id)
    {
        $x['titles'] = 'Ubah Data Barang | Sistem Informasi Data Barang ';
        $x['data'] = $this->m_data_master->get_barang_ById($id);
        $x['kategori'] = $this->m_data_master->get_all_kategori();
        $x['sub_kategori'] = $this->m_data_master->get_all_subkategori();
        $x['kodebarang'] = $this->m_data_master->CreateCode();
        $this->load->view('admin/v_barang_detail', $x);
    }
    // ================= SIMPAN =================
    public function save_barang()
    {

        $config['upload_path']   = './template/images/barang/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            $u = $this->upload->data();
            $foto = $u['file_name'];
        } else {
            $foto = null;
        }

        $data = [
            'barang_kode' => $this->input->post('kodebarang'),
            'barang_nama' => $this->input->post('namabarang'),
            'barang_kategori' => $this->input->post('kategori'),
            'barang_subkategori' => $this->input->post('subkategori'),
            'barang_satuan' => $this->input->post('satuan'),
            'barang_harga' => $this->input->post('harga'),
            'barang_author' => $this->input->post('author'),
            'barang_foto'      => $foto
        ];

        $this->m_data_master->save_barang($data);
        echo $this->session->set_flashdata('msg', 'success');
        redirect('admin/data_master/barang');
    }

    // ================= EDIT =================
    public function edit_barang($id)
    {
        $barang = $this->m_data_master->get_barang_view($id);

        $config['upload_path']   = './template/images/barang/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {

            // hapus lama
             if (!empty($barang->barang_foto)) {
                $file_path = './template/images/barang/'.$barang->barang_foto;
                // Check if file exists before attempting to delete
                if (file_exists($file_path)) {
                    unlink($file_path); // Delete the old file
                }
            }
            $u = $this->upload->data();
            $foto = $u['file_name'];
        } else {

            $foto = $barang->barang_foto;
        }

        $data = [
            'barang_kode' => $this->input->post('kodebarang'),
            'barang_nama' => $this->input->post('namabarang'),
            'barang_kategori' => $this->input->post('kategori'),
            'barang_subkategori' => $this->input->post('subkategori'),
            'barang_satuan' => $this->input->post('satuan'),
            'barang_harga' => $this->input->post('harga'),
            'barang_author' => $this->input->post('author'),
            'barang_foto'      => $foto
        ];

        $this->m_data_master->update_barang($id, $data);
        echo $this->session->set_flashdata('msg', 'info');
        redirect('admin/data_master/barang');
    }                      
                              

    // ================= DELETE =================
    public function delete_barang($id)
    {
        $user = $this->m_data_master->get_barang_ById($id);

        if ($user->barang_foto && file_exists('./template/images/barang/' . $user->barang_foto)) {
            unlink('./template/images/barang/' . $user->barang_foto);
        }

        $this->m_data_master->delete_barang($id);
        echo $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/data_master/barang');
    }


}
