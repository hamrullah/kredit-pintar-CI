<?php if (!defined('BASEPATH')) exit('No direct script access allowed');



class M_boroco extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }


    public function getTotalKomisiModel($id)
    {
        $sql = 'select id ,name, sum(komisi) as komisi
                    	from ms_mlm mm 
                    		where id = '.$id.' or upline_id = '.$id;
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getDataMlm()
    {
         $sql = 'select id ,name
                    	from ms_mlm_2';
        $query = $this->db->query($sql);
        return $query->result();
    }

     public function getDataMlmById($id)
    {
         $sql = 'select id ,name,komisi
                    	from ms_mlm where id ='.$id;
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function viewTreeModel($id)
    {
         $sql = 'SELECT id,name,komisi  from ms_mlm  
                    	where upline_id = '.$id;
        $query = $this->db->query($sql);
        return $query->result();
    }

    function getData($num, $offset)
    {
        $sql = 'select tt.id,
                            	tt.user_id,
                            	mu.name,
                            	tt.trx_code,
                            	tt.nominal_pinjaman ,
                            	tt.lama_tenor,
                            	tt.bunga_tenor,
                            	tt.grand_total_pinjaman,
                            	tt.status 
                            	from trx_tenor tt 
                            		left join ms_user mu on tt.user_id = mu.id
		limit ? offset '.$offset;
        $query = $this->db->query($sql,[$num]);
        return $query->result();
    }


     public function getDataMlmById2($id)
    {
         $sql = 'select id ,name,komisi,email,phone
                    	from ms_mlm_2 where id ='.$id;
        $query = $this->db->query($sql);
        return $query->row();
    }

    function postUpdateUser($datas, $id)
	{
		$this->db->set($datas);
		$this->db->where('id', $id);
		$this->db->update('ms_mlm_2');
		return $this->db->affected_rows();
	}

    
}
