<?php
class M_mailbox extends CI_Model{
    
   
	public function get_all_mailbox()
    {
        $this->db->select('*');
        $this->db->from('tbl_pesan');
        $this->db->join('tbl_pengguna', 'tbl_pengguna.pengguna_id = tbl_pesan.pesan_tujuan' AND 'tbl_pesan.pesan_pengirim');;
        $this->db->order_by('pesan_status');
        return $this->db->get()->result();
    }
    
}
