<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH."third_party\PHPExcel\PHPExcel.php";

class Report extends CI_Controller
{
    public function __construct()

    {
        parent::__construct();
        $this->load->model('M_karyawan');
        $this->load->model('M_report');
        $this->load->helper('cookie');
        $this->load->helper('decodedata');
        $this->load->helper('encodedata');
        $this->load->library('session');
        $this->load->library('Uuid');
        $this->load->helper('captcha');
        $this->load->library('form_validation');
        $this->load->library(array('form_validation', 'session'));
        $this->load->helper(array('form', 'url'));
        $this->load->helper('access');
        $this->load->library('Pdf');
        is_logged_in();
    }

    public function index($offset = 0)
    {
        $data['title'] = 'Report';
        $data['content'] = 'report/index';
        $this->load->view('template/index', $data);
    }

    public function getIndex($rowno = 0)
    {
        $cek_pro = $this->session->userdata('userid');

        // $provinsi = NULL;
        // if ($cek_pro != NULL) {
        //     $provinsi = $cek_pro;
        // }

        $rowperpage = 10;
        if ($rowno != 0) {
            $rowno = ($rowno - 1) * $rowperpage;
        }
        // $this->db->where('status', 1);
        // if ($cek_pro != NULL) {
        //     $this->db->like('provinsi', $provinsi);
        // }
        $this->db->where('status!=', 0);
        $jml = $this->db->get('tr_gaji');
        $config['use_page_numbers'] = TRUE;
        $config['total_rows'] = $jml->num_rows();
        $config['per_page'] = $rowperpage;
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open'] = "<ul class='pagination text-center justify-content-center'>";
        $config['full_tag_close'] = "</ul>";
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = "<li class='disabled'><li class='active'><a href='#'>";
        $config['cur_tag_close'] = "<span class='sr-only'></span></a></li>";
        $config['next_tag_open'] = "<li>";
        $config['next_tagl_close'] = "</li>";
        $config['prev_tag_open'] = "<li>";
        $config['prev_tagl_close'] = "</li>";
        $config['first_tag_open'] = "<li>";
        $config['first_tagl_close'] = "</li>";
        $config['last_tag_open'] = "<li>";
        $config['last_tagl_close'] = "</li>";
        $this->pagination->initialize($config); 
        $value['data'] = $this->M_report->getData($rowperpage, $rowno);
        $data_record = array();
        if (count($value['data']) > 0) {
            for ($i = 0; $i < count($value['data']); $i++) {
                $item[$i]['id']  = encodedata($value['data'][$i]->id);
                $item[$i]['karyawan_id']  = $value['data'][$i]->karyawan_id;
                $item[$i]['gaji_pokok']  = $value['data'][$i]->gaji_pokok;
                $item[$i]['tpp_prestasi']  = $value['data'][$i]->tpp_prestasi;
                $item[$i]['tpp_beban_kerja']  = $value['data'][$i]->tpp_beban_kerja;
                $item[$i]['tpp_objektif']  = $value['data'][$i]->tpp_objektif;
                $item[$i]['potongan_bank']  = $value['data'][$i]->potongan_bank;
                $item[$i]['potongan_arisan']  = $value['data'][$i]->potongan_arisan;
                $item[$i]['potongan_koperasi']  = $value['data'][$i]->potongan_koperasi;
                $item[$i]['potongan_lainnya']  = $value['data'][$i]->potongan_lainnya;
                $item[$i]['periode']  = $value['data'][$i]->periode;
                $item[$i]['date_gaji']  = $value['data'][$i]->date_gaji;
                $item[$i]['status']  = $value['data'][$i]->status;
                $item[$i]['total_bruto']  = $value['data'][$i]->total_bruto;
                $item[$i]['total_netto']  = $value['data'][$i]->total_netto;
                $item[$i]['name_karyawan']  = $value['data'][$i]->name_karyawan;
                $item[$i]['kode_gaji']  = $value['data'][$i]->kode_gaji;
                $data_record = $item;
            }
        }
        $data['pagination'] = $this->pagination->create_links();
        $data['result'] = $data_record;
        $data['row'] = $rowno;
        $data['role'] = $this->session->userdata('role');
        $data['url'] = base_url() . 'Gaji/getIndex/';
        $data['params'] = '';
        echo json_encode($data);
    }

    public function export() 
    {
        $tahun = $this->input->post('tahun');
        $bulan = $this->input->post('bulan');
        $txt_bulan = '';
        if($bulan == "01"){
            $txt_bulan = "Januari";
        }elseif ($bulan == "02") {
            $txt_bulan = "Febuari";
        }elseif ($bulan == "03") {
            $txt_bulan = "Maret";
        }elseif ($bulan == "04") {
            $txt_bulan = "April";
        }elseif ($bulan == "05") {
            $txt_bulan = "Mei";
        }elseif ($bulan == "06") {
            $txt_bulan = "Juni";
        }elseif ($bulan == "07") {
            $txt_bulan = "Juli";
        }elseif ($bulan == "08") {
            $txt_bulan = "Agustus";
        }elseif ($bulan == "09") {
            $txt_bulan = "September";
        }elseif ($bulan == "10") {
            $txt_bulan = "Oktober";
        }elseif ($bulan == "11") {
            $txt_bulan = "November";
        }elseif ($bulan == "02") {
            $txt_bulan = "Desember";
        }
        $data['bulan'] = $txt_bulan;
        $data['tahun'] = $tahun;    
        $data['data'] = $this->M_report->dataReport($bulan,$tahun);
        
        $this->load->view('report/report', $data);
 
    }
    

   

    

   
}
