<?php if (!defined('BASEPATH')) exit('No direct script access allowed');



class M_karyawan extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function getData($num, $offset)
    {
        $sql = 'SELECT mk.id,mk.nik,mk.name_karyawan ,mk.phone,mk.address ,
        mk.nip ,mk.gaji_pokok,cj.jabatan ,cs.status_name  
        from ms_karyawan mk 
                left join c_jabatan cj on mk.jabatan_id = cj.id 
                left join c_status cs on mk.status_id = cs.id 
                where mk.status != 0
                limit ? offset '.$offset;
        $query = $this->db->query($sql,[$num]);
        return $query->result();
    }
    function getJabatanModel()
    {
        $this->db->where('status',1);
        $query = $this->db->get('c_jabatan');
        return $query->result();
    }

    function getStatusModel()
    {
        $this->db->where('status',1);
        $query = $this->db->get('c_status');
        return $query->result();
    }  

    function add($data)
    {
        $this->db->insert('ms_karyawan', $data);
        return $this->db->insert_id();
    }

    function cekNipModel($nip)
    {
        $this->db->where('nip',$nip);
        $query = $this->db->get('ms_karyawan');
        return $query->result();
    }

    function getDataByIdModel($id)
    {
        $sql = 'SELECT mk.id,mk.nik,mk.name_karyawan ,mk.phone,mk.address ,
        mk.nip ,mk.gaji_pokok,cj.jabatan ,cs.status_name ,mk.jabatan_id,mk.status_id 
        from ms_karyawan mk 
                left join c_jabatan cj on mk.jabatan_id = cj.id 
                left join c_status cs on mk.status_id = cs.id 
                where mk.id = ?';
        $query = $this->db->query($sql,[$id]);
        return $query->row();
    }

    function edit($data, $id)
    {
      $this->db->set($data);
  
      $this->db->where('id', $id);
      $this->db->update('ms_karyawan');
      return ($this->db->affected_rows() != 1) ? false : true;
    }
}
