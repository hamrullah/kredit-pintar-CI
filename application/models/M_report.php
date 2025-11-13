<?php if (!defined('BASEPATH')) exit('No direct script access allowed');



class M_report extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function getData($num, $offset)
    {
        $sql = 'SELECT tg.id ,tg.kode_gaji,tg.karyawan_id ,tg.gaji_pokok ,tg.tpp_prestasi,tg.tpp_beban_kerja,
		tg.tpp_objektif ,tg.potongan_bank ,tg.potongan_arisan,tg.potongan_koperasi,tg.potongan_lainnya ,
		tg.periode ,tg.date_gaji,tg.status,tg.total_bruto,tg.total_netto , 
	mk.name_karyawan  from tr_gaji tg 
		left join ms_karyawan mk on tg.karyawan_id = mk.id 
                where tg.status != 0
		limit ? offset '.$offset;
        $query = $this->db->query($sql,[$num]);
        return $query->result();
    }

    function getDataGajiPegawai($bulan,$tahun){
        $sql = 'SELECT a.*,b.bulan from (	
            select mk.id,mk.name_karyawan,mk.nik,mk.nip,mk.phone,mk.address,mk.gaji_pokok,cj.jabatan  from ms_karyawan mk
                        left join c_jabatan cj on mk.jabatan_id = cj.id 
                        where mk.status = 1) a
            left join	
            (select id,karyawan_id,MONTH(date_gaji) as bulan,year(date_gaji) as tahun from tr_gaji tg 
                    where periode = ? and year(date_gaji) = ?)  b on a.id = b.karyawan_id
                    where bulan is null';
        $query = $this->db->query($sql,[$bulan,$tahun]);
        return $query->result();
    }
    function getDetailPegawai($id)
    {
        $sql = 'SELECT mk.id,mk.name_karyawan,mk.nik,mk.nip,mk.phone,mk.address,mk.gaji_pokok,cj.jabatan  from ms_karyawan mk
            left join c_jabatan cj on mk.jabatan_id = cj.id 
            where mk.id = ?';
        $query = $this->db->query($sql,[$id]);
        return $query->row();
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
        $this->db->insert('tr_gaji', $data);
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
        $sql = 'SELECT tg.id ,tg.kode_gaji,tg.karyawan_id ,tg.gaji_pokok ,tg.tpp_prestasi,tg.tpp_beban_kerja,
		tg.tpp_objektif ,tg.potongan_bank ,tg.potongan_arisan,tg.potongan_koperasi,tg.potongan_lainnya ,
		tg.periode ,tg.date_gaji,tg.status,tg.total_bruto,tg.total_netto , 
	mk.name_karyawan,mk.nip,cj.jabatan,tg.periode  from tr_gaji tg 
		left join ms_karyawan mk on tg.karyawan_id = mk.id 
        left join c_jabatan cj on mk.jabatan_id = cj.id
        where tg.id = ?';
        $query = $this->db->query($sql,[$id]);
        return $query->row();
    }

    function update($id,$data)
    {
      $this->db->set($data);
  
      $this->db->where('id', $id);
      $this->db->update('tr_gaji');
      return ($this->db->affected_rows() != 1) ? false : true;
    }

    function checkGajiPerBulan($karyawan_id,$bulan,$tahun)
    {
        $sql = 'select id,karyawan_id,MONTH(date_gaji) as bulan,year(date_gaji) as tahun from tr_gaji tg 
		where month(date_gaji) = '.$bulan.' and year(date_gaji) = '.$tahun.' and karyawan_id = '.$karyawan_id;
        $query = $this->db->query($sql);
        return $query->result();
    }

    function dataReport($bulan,$tahun)
    {
        $sql = "SELECT tg.id ,tg.kode_gaji,tg.karyawan_id ,tg.gaji_pokok ,tg.tpp_prestasi,tg.tpp_beban_kerja,
                tg.tpp_objektif ,tg.potongan_bank ,tg.potongan_arisan,tg.potongan_koperasi,tg.potongan_lainnya ,
                tg.periode ,tg.date_gaji,tg.status,tg.total_bruto,tg.total_netto , 
                case 
                    when tg.periode = '01' then 'Januari'
                    when tg.periode = '02' then 'Febuari'
                    when tg.periode = '03' then 'Maret'
                    when tg.periode = '04' then 'April'
                    when tg.periode = '05' then 'Mei'
                    when tg.periode = '06' then 'juni'
                    when tg.periode = '07' then 'Juli'
                    when tg.periode = '08' then 'Agustus'
                    when tg.periode = '09' then 'September'
                    when tg.periode = '10' then 'Oktober'
                    when tg.periode = '11' then 'November'
                    when tg.periode = '12' then 'Desember'
                    else 
                        ''
                    end bulan,year(tg.date_gaji) as tahun,
                mk.name_karyawan,mk.nip  from tr_gaji tg 
            left join ms_karyawan mk on tg.karyawan_id = mk.id 
                        where tg.status = 2 
                            and tg.periode = '$bulan'
                            and year(tg.date_gaji) = $tahun";
            $query = $this->db->query($sql);
            return $query->result();

    }
}
