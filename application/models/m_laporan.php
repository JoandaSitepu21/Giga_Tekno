<?php
class M_laporan extends CI_Model{
    
   
	public function get_all_stok()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_barang.barang_kategori');
        $this->db->join('tbl_subkategori', 'tbl_subkategori.subkategori_id = tbl_barang.barang_subkategori');
        $this->db->join('tbl_satuan', 'tbl_satuan.satuan_id = tbl_barang.barang_satuan');
        $this->db->order_by('barang_kode');
        return $this->db->get()->result();
    }
    public function get_all_data_barang()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_barang.barang_kategori');
        $this->db->join('tbl_subkategori', 'tbl_subkategori.subkategori_id = tbl_barang.barang_subkategori');
        $this->db->join('tbl_satuan', 'tbl_satuan.satuan_id = tbl_barang.barang_satuan');
        $this->db->order_by('barang_kode');
        return $this->db->get()->result();
    }
    
    public function getFilter($filter = null)
    {
        if ($filter == 'minimum') {
            $this->db->where('barang_jumlah <= 10');
        } elseif ($filter == 'habis') {
            $this->db->where('barang_jumlah', 0);
        } elseif ($filter == 'aman') {
            $this->db->where('barang_jumlah > 10');
        }
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_barang.barang_kategori');
        $this->db->join('tbl_subkategori', 'tbl_subkategori.subkategori_id = tbl_barang.barang_subkategori');
        $this->db->join('tbl_satuan', 'tbl_satuan.satuan_id = tbl_barang.barang_satuan');
        $this->db->order_by('barang_kode');
        return $this->db->get()->result();
    }

    public function filter_laporan_masuk($tgl_awal, $tgl_akhir)
    {   
        $this->db->select('*');
        $this->db->from('tbl_barang_masuk');
        $this->db->join('tbl_barang', 'tbl_barang.barang_id = tbl_barang_masuk.barangmasuk_barang_id');
        $this->db->join('tbl_supplier', 'tbl_supplier.supplier_id = tbl_barang_masuk.barangmasuk_supplier_id');
        $this->db->where('barangmasuk_tanggal >=', $tgl_awal);
        $this->db->where('barangmasuk_tanggal <=', $tgl_akhir);
        return $this->db->get()->result();
    }



    public function filter_laporan_keluar($tgl_awal, $tgl_akhir)
    {   
        $this->db->select('*');
        $this->db->from('tbl_barang_keluar');
        $this->db->join('tbl_barang', 'tbl_barang.barang_id = tbl_barang_keluar.barangkeluar_barang_id');
        $this->db->where('barangkeluar_tanggal >=', $tgl_awal);
        $this->db->where('barangkeluar_tanggal <=', $tgl_akhir);
        return $this->db->get()->result();
    }
}
