<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kota064_model extends CI_Model
{
    private $_table = "kota2422500064";

    public function get_all()
    {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return $this->db->insert_id();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_kota064', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_kota064', $id);
        $this->db->update($this->_table, $data);
        return ($this->db->error()['code'] == 0);
    }

    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_kota064' => $id));
        return ($this->db->error()['code'] == 0);
    }
}