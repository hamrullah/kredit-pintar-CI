<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class M_role extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getData($num, $offset)
    {
        $query = $this->db->get("ms_role", $num, $offset);
        return $query->result();
    }

    public function getDataByName($limit, $offset, $name)
    {
        $this->db->select('*');
        $this->db->from('ms_role');
        $this->db->like('role', $name);
        $this->db->limit($limit, $offset);

        return $this->db->get()->result();
    }

    public function postAdd($data)
    {
        $this->db->insert('ms_role', $data);
        return TRUE;
    }

    function getEditData($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('ms_role');
        return $query->row();
    }

    function postUpdate($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('ms_role', $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }
}
