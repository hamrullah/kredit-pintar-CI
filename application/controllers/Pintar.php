<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pintar extends CI_Controller
{

    public function __construct()

    {
        parent::__construct();
        $this->load->model('M_users');
        $this->load->model('M_boroco');
        $this->load->helper('cookie');
        $this->load->helper('decodedata');
        $this->load->helper('encodedata');
        $this->load->library('session');
        $this->load->helper('captcha');
        $this->load->library('form_validation');
        $this->load->library(array('form_validation', 'session'));
        $this->load->helper(array('form', 'url'));
        $this->load->helper('access');
        is_logged_in();
    }

    public function index($offset = 0)
    {
        $data['title'] = 'SOAL 1';
        $data['content'] = 'users/index';
        $this->load->view('template/index', $data);
    }


    public function getDataKomisi()
    {
        $userId = $this->input->get('user_id');
        $total = $this->M_boroco->getTotalKomisiModel($userId);
        $res['total_komisi'] = $total->komisi;
        echo json_encode($res);
        exit;
    }

    public function getDataMlm()
    {
        $data = $this->M_boroco->getData();

        echo json_encode($data);
        exit;
    }


    public function soal2()
    {
        $id = $this->input->get('user_id');
        $data = $this->M_boroco->getDataMlmById($id);

        $viewTree = $this->M_boroco->viewTreeModel($data->id);
        echo '<ul>';
            echo '<li>'.$data->name. '( Rp.'. number_format($data->komisi).')';

        for ($i=0; $i < count($viewTree); $i++) { 
                $dtNew = $this->M_boroco->viewTreeModel($viewTree[$i]->id);
            echo '<li>'.$viewTree[$i]->name. '(Rp.'.number_format($viewTree[$i]->komisi).')';
                echo '<ul>';
                for ($j=0; $j < count($dtNew); $j++) { 
                    echo '<li>'.$dtNew[$j]->name. '(Rp.'.number_format($dtNew[$j]->komisi).')';
                }
                echo '</ul>';
                echo '</li>';
        }



    }

    public function getIndex($rowno = 0)
    {
        $cek_pro = $this->session->userdata('provinsi');

        $provinsi = NULL;
        if ($cek_pro != NULL) {
            $provinsi = $cek_pro;
        }

        $rowperpage = 10;
        if ($rowno != 0) {
            $rowno = ($rowno - 1) * $rowperpage;
        }

        
        $jml = $this->db->get('trx_tenor');

        $config['use_page_numbers']     = TRUE;
        $config['total_rows']           = $jml->num_rows();
        $config['per_page']             = $rowperpage;
        $config['first_link']           = 'First';
        $config['last_link']            = 'Last';
        $config['next_link']            = 'Next';
        $config['prev_link']            = 'Prev';
        $config['full_tag_open']        = "<ul class='pagination text-center justify-content-center'>";
        $config['full_tag_close']       = "</ul>";
        $config['num_tag_open']         = '<li>';
        $config['num_tag_close']        = '</li>';
        $config['cur_tag_open']         = "<li class='disabled'><li class='active'><a href='#'>";
        $config['cur_tag_close']        = "<span class='sr-only'></span></a></li>";
        $config['next_tag_open']        = "<li>";
        $config['next_tagl_close']      = "</li>";
        $config['prev_tag_open']        = "<li>";
        $config['prev_tagl_close']      = "</li>";
        $config['first_tag_open']       = "<li>";
        $config['first_tagl_close']     = "</li>";
        $config['last_tag_open']        = "<li>";
        $config['last_tagl_close']      = "</li>";

        $this->pagination->initialize($config);
        $value['data'] = $this->M_boroco->getData($rowperpage, $rowno, $provinsi);
        $data_record = array();
        if (count($value['data']) > 0) {
            for ($i = 0; $i < count($value['data']); $i++) {
                $item[$i]['id']  = encodedata($value['data'][$i]->id);
                $item[$i]['name']           = $value['data'][$i]->name;
                $item[$i]['trx_code']           = $value['data'][$i]->trx_code;
                $item[$i]['nominal_pinjaman']           = $value['data'][$i]->nominal_pinjaman;
                $item[$i]['lama_tenor']         = $value['data'][$i]->lama_tenor;
                 $item[$i]['bunga_tenor']         = $value['data'][$i]->bunga_tenor;
                 $item[$i]['grand_total_pinjaman']         = $value['data'][$i]->grand_total_pinjaman;
                 $item[$i]['status']         = $value['data'][$i]->status;
                $data_record = $item;
            }
        }

        $data['pagination'] = $this->pagination->create_links();
        $data['result'] = $data_record;
        $data['row'] = $rowno;
        $data['role'] = $this->session->userdata('role');
        $data['url'] = base_url() . 'Pintar/getIndex/';
        $data['params'] = '';
        echo json_encode($data);
    }

    public function addUsers()
    {
        $mlm = $this->M_boroco->getDataMlm();
        $data['mlm'] = $mlm;
        $data['content'] = 'users/add';
        $this->load->view('template/index', $data);
    }

    function addData()
    {
    
            $data = array(
                'name'          => $this->input->post('username'),
                'email'          => $this->input->post('email'),
                'phone'      => $this->input->post('phone'),
                'upline_id'      => $this->input->post('reseller'),
                'komisi'  => $this->input->post('komisi'),
                'created_at'  => date('Y-m-d H:i:s')
            );
            $this->db->insert('ms_mlm_2', $data);
            $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                        <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                                <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                            </button>
                                        <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                        <p><strong>Success!</strong> Add data succeed.</p>
                                    </div>';
            $this->session->set_flashdata('notice', $alert);

        
        redirect('Boroco');
    }

    public function getEdit()
    {
        $decode = $this->input->get('id');
        $id = decodedata(str_replace(' ', '+', $decode));
        $data['data'] = $this->M_boroco->getDataMlmById2($id);
        $data['content'] = 'users/edit';
        $this->load->view('template/index', $data);
    }


    function updateData()
    {
        $datas = array(
            'name'          => $this->input->post('username'),
            'email'      => $this->input->post('email'),
            'phone'   => $this->input->post('phone')
        );
       
        $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                        <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                        </button>
                        <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                    <p><strong>Success!</strong> Update data succeed.</p>
                </div>';
        $this->session->set_flashdata('notice', $alert);
        $this->M_boroco->postUpdateUser($datas, $this->input->post('id'));

       

        redirect('Boroco');
    }

    
}
