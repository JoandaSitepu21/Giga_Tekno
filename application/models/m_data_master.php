<?php
class M_data_master extends CI_Model{
	public function __construct(){
		parent::__construct();
	}
    ///Kategori Start//
    public function get_all_kategori()
    {
            $this->db->select('*');
            $this->db->from('tbl_kategori');
            $this->db->order_by('kategori_id', 'DESC');
            $query = $this->db->get();
            return $query->result();
    }
    public function save_kategori($data)
    {
        return $this->db->insert('tbl_kategori', $data);
    }

   
    public function update_kategori($id, $data)
    {
        $this->db->where('kategori_id' , $id);
        return $this->db->update('tbl_kategori', $data);
    }

    public function delete_kategori($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->delete('tbl_kategori');
    }
    ///Kategori End//

    ///Sub Kategori Start//
	
    public function get_all_subkategori()
    {
            $this->db->select('*');
            $this->db->from('tbl_subkategori');
            $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_subkategori.subkategori_kategori_id');
            $this->db->order_by('subkategori_kategori_id', 'DESC');
            $query = $this->db->get();
            return $query->result();
    }
    public function save_subkategori($data)
    {
        return $this->db->insert('tbl_subkategori', $data);
    }


    public function update_subkategori($id, $data)
    {
        $this->db->where('subkategori_id' , $id);
        return $this->db->update('tbl_subkategori', $data);
    }

    public function delete_subkategori($id)
    {
        $this->db->where('subkategori_id', $id);
        return $this->db->delete('tbl_subkategori');
    }
    ///Sub Kategori End//

    ///Satuan Start//
    public function get_all_satuan()
    {
            $this->db->select('*');
            $this->db->from('tbl_satuan');
            $this->db->order_by('satuan_id', 'DESC');
            $query = $this->db->get();
            return $query->result();
    }
    public function simpan_satuan($data)
    {
        return $this->db->insert('tbl_satuan', $data);
    }

    public function update_satuan($id, $data)
    {
        $this->db->where('satuan_id', $id);
        return $this->db->update('tbl_satuan', $data);
    }

    public function delete_satuan($id)
    {
        $this->db->where('satuan_id', $id);
        return $this->db->delete('tbl_satuan');
    }
    ///Satuan End//

    ///Supplier Start//
    public function get_all_supplier()
    {
            $this->db->select('*');
            $this->db->from('tbl_supplier');
            $this->db->order_by('supplier_id', 'DESC');
            $query = $this->db->get();
            return $query->result();
    }
    public function save_supplier($data)
    {
        return $this->db->insert('tbl_supplier', $data);
    }

    public function get_supplier_ById($id)
    {
        return $this->db->get_where('tbl_supplier', ['supplier_id' => $id])->row();
    }

    public function update_supplier($id, $data)
    {
        $this->db->where('supplier_id', $id);
        return $this->db->update('tbl_supplier', $data);
    }

    public function delete_supplier($id)
    {
        $this->db->where('supplier_id', $id);
        return $this->db->delete('tbl_supplier');
    }
    ///Supplier End//

	///Barang Strat//
	public function CreateCode(){
	    $this->db->select('RIGHT(tbl_barang.barang_kode,3) as barang_kode', FALSE);
	    $this->db->order_by('barang_kode','DESC');    
	    $this->db->limit(1);    
	    $query = $this->db->get('tbl_barang');
	        if($query->num_rows() <> 0){      
	             $data = $query->row();
	             $kode = intval($data->barang_kode) + 1; 
	        }
	        else{      
	             $kode = 1;  
	        }
	    $batas = str_pad($kode, 3, "0", STR_PAD_LEFT);    
	    $kodetampil = "BRG".$batas;
	    return $kodetampil;  
	}
	
	public function get_all_barang()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_barang.barang_kategori');
        $this->db->join('tbl_subkategori', 'tbl_subkategori.subkategori_id = tbl_barang.barang_subkategori');
        $this->db->join('tbl_satuan', 'tbl_satuan.satuan_id = tbl_barang.barang_satuan');
        $this->db->order_by('barang_id');
        $query = $this->db->get();
        return $query->result();
    }

    public function barang_view1()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_barang.barang_kategori');
        $this->db->join('tbl_subkategori', 'tbl_subkategori.subkategori_id = tbl_barang.barang_subkategori');
        $this->db->join('tbl_satuan', 'tbl_satuan.satuan_id = tbl_barang.barang_satuan');
        $this->db->order_by('barang_kode');
        return $this->db->get()->result();
    }
	public function get_all_barang_batas_minimum()
    {
        $this->db->where('barang_jumlah <= 10');
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_kategori', 'tbl_kategori.kategori_id = tbl_barang.barang_kategori');
        $this->db->join('tbl_subkategori', 'tbl_subkategori.subkategori_id = tbl_barang.barang_subkategori');
        $this->db->join('tbl_satuan', 'tbl_satuan.satuan_id = tbl_barang.barang_satuan');
        return $this->db->get()->result();
    }
    public function save_barang($data){
        $this->db->insert('tbl_barang', $data);
    }
	
    public function update_barang($id, $data){
        $this->db->where('barang_id', $id);
        $this->db->update('tbl_barang', $data);
    }


    public function get_barang_ById($id){
        $hsl=$this->db->query("SELECT * FROM tbl_barang JOIN tbl_kategori ON kategori_id=barang_kategori JOIN tbl_subkategori ON subkategori_id=barang_subkategori JOIN tbl_satuan ON satuan_id=barang_satuan WHERE barang_id='$id'");
        return $hsl;
    }
    
    public function get_barang_view($id)
    {
        return $this->db->get_where('tbl_barang', ['barang_id' => $id])->row();
    }
     public function delete_barang($id){
        $this->db->delete('tbl_barang', ['barang_id'=>$id]);
    }


	function get_all_jumlah_barang(){
		$hsl=$this->db->query("SELECT * FROM tbl_databarang JOIN tbl_barang  ON databarang_barang_id=barang_id  ORDER BY databarang_id ");
		return $hsl;
	}

	function simpan_stok_awal($barang,$stok,$tanggal){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("INSERT INTO tbl_databarang(databarang_barang_id,databarang_jumlah,databarang_tanggal,databarang_author) VALUES ('$barang','$stok','$tanggal','$author')");
		return $hsl;
	}
}
