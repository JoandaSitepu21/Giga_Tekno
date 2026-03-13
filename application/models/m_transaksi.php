<?php
class M_transaksi extends CI_Model{
    

    ///barang Masuk

    public function TransaksiCode(){
	    $this->db->select('RIGHT(tbl_barang_masuk.barangmasuk_code,3) as barangmasuk_code', FALSE);
	    $this->db->order_by('barangmasuk_code','DESC');    
	    $this->db->limit(1);    
	    $query = $this->db->get('tbl_barang_masuk');
	        if($query->num_rows() <> 0){      
	             $data = $query->row();
	             $kode = intval($data->barangmasuk_code) + 1; 
	        }
	        else{      
	             $kode = 1;  
	        }
	    $batas = str_pad($kode, 5, "0", STR_PAD_LEFT);    
	    $kodetampil = "TM-".$batas;
	    return $kodetampil;  
	}
     public function get_all_barang_masuk()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang_masuk');
        $this->db->join('tbl_barang', 'tbl_barang.barang_id = tbl_barang_masuk.barangmasuk_barang_id');
        $this->db->join('tbl_supplier', 'tbl_supplier.supplier_id = tbl_barang_masuk.barangmasuk_supplier_id');
        return $this->db->get()->result();
    }
    
    public function filter_data_masuk($tgl_awal, $tgl_akhir)
    {	
    	$this->db->select('*');
        $this->db->from('tbl_barang_masuk');
        $this->db->join('tbl_barang', 'tbl_barang.barang_id = tbl_barang_masuk.barangmasuk_barang_id');
        $this->db->join('tbl_supplier', 'tbl_supplier.supplier_id = tbl_barang_masuk.barangmasuk_supplier_id');
        $this->db->where('barangmasuk_tanggal >=', $tgl_awal);
        $this->db->where('barangmasuk_tanggal <=', $tgl_akhir);
        return $this->db->get()->result();
    }
    function save_barang_masuk($kodetransaksi,$barang,$supplier,$jumlah,$tanggal){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("INSERT INTO tbl_barang_masuk(barangmasuk_code,barangmasuk_barang_id,barangmasuk_supplier_id,barangmasuk_jumlah,barangmasuk_tanggal,barangmasuk_author) VALUES ('$kodetransaksi','$barang','$supplier','$jumlah','$tanggal','$author')");
		$hsl1=$this->db->query("UPDATE tbl_barang SET barang_jumlah = (barang_jumlah +'$jumlah') WHERE barang_id='$barang'");
		return $hsl;
		return $hsl1;
	}


	function delete_barang_masuk($kode,$barang,$jumlah){
		$hsl=$this->db->query("DELETE FROM tbl_barang_masuk WHERE barangmasuk_id='$kode'");
		$hsl1=$this->db->query("UPDATE tbl_barang SET barang_jumlah = (barang_jumlah - '$jumlah') WHERE barang_id='$barang'");
		return $hsl;
		return $hsl1;
	}
	///



    ///barang Keluar

    public function TransaksiCode_keluar(){
	    $this->db->select('RIGHT(tbl_barang_keluar.barangkeluar_code,3) as barangkeluar_code', FALSE);
	    $this->db->order_by('barangkeluar_code','DESC');    
	    $this->db->limit(1);    
	    $query = $this->db->get('tbl_barang_keluar');
	        if($query->num_rows() <> 0){      
	             $data = $query->row();
	             $kode = intval($data->barangkeluar_code) + 1; 
	        }
	        else{      
	             $kode = 1;  
	        }
	    $batas = str_pad($kode, 5, "0", STR_PAD_LEFT);    
	    $kodetampil = "TK-".$batas;
	    return $kodetampil;  
	}
     public function get_all_barang_keluar()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang_keluar');
        $this->db->join('tbl_barang', 'tbl_barang.barang_id = tbl_barang_keluar.barangkeluar_barang_id');
        return $this->db->get()->result();
    }
    
    public function filter_data_keluar($tgl_awal, $tgl_akhir)
    {	
    	$this->db->select('*');
        $this->db->from('tbl_barang_keluar');
        $this->db->join('tbl_barang', 'tbl_barang.barang_id = tbl_barang_keluar.barangkeluar_barang_id');
        $this->db->where('barangkeluar_tanggal >=', $tgl_awal);
        $this->db->where('barangkeluar_tanggal <=', $tgl_akhir);
        return $this->db->get()->result();
    }
    function save_barang_keluar($kodetransaksi,$barang,$jumlah,$tanggal){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("INSERT INTO tbl_barang_keluar(barangkeluar_code,barangkeluar_barang_id,barangkeluar_jumlah,barangkeluar_tanggal,barangkeluar_author) VALUES ('$kodetransaksi','$barang','$jumlah','$tanggal','$author')");
		$hsl1=$this->db->query("UPDATE tbl_barang SET barang_jumlah = (barang_jumlah - '$jumlah') WHERE barang_id='$barang'");
		return $hsl;
		return $hsl1;
	}


	function delete_barang_keluar($kode,$barang,$jumlah){
		$hsl=$this->db->query("DELETE FROM tbl_barang_keluar WHERE barangkeluar_id='$kode'");
		$hsl1=$this->db->query("UPDATE tbl_barang SET barang_jumlah = (barang_jumlah + '$jumlah') WHERE barang_id='$barang'");
		return $hsl;
		return $hsl1;
	}
	///

    
}
