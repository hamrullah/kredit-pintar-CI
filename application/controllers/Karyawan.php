<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Karyawan extends CI_Controller
{
    public function __construct()

    {
        parent::__construct();
        $this->load->model('M_karyawan');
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
        $data['title'] = 'Data Pegawai';
        $data['content'] = 'karyawan/index';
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
        $jml = $this->db->get('ms_karyawan');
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
        $value['data'] = $this->M_karyawan->getData($rowperpage, $rowno);
        $data_record = array();
        if (count($value['data']) > 0) {
            for ($i = 0; $i < count($value['data']); $i++) {
                $item[$i]['id']  = encodedata($value['data'][$i]->id);
                $item[$i]['nik']  = $value['data'][$i]->nik;
                $item[$i]['name_karyawan']  = $value['data'][$i]->name_karyawan;
                $item[$i]['phone']  = $value['data'][$i]->phone;
                $item[$i]['address']  = $value['data'][$i]->address;
                $item[$i]['nip']  = $value['data'][$i]->nip;
                $item[$i]['gaji_pokok']  = $value['data'][$i]->gaji_pokok;
                $item[$i]['jabatan']  = $value['data'][$i]->jabatan;
                $item[$i]['status_name']  = $value['data'][$i]->status_name;
                $data_record = $item;
            }
        }
        $data['pagination'] = $this->pagination->create_links();
        $data['result'] = $data_record;
        $data['row'] = $rowno;
        $data['role'] = $this->session->userdata('role');
        $data['url'] = base_url() . 'Karyawan/getIndex/';
        $data['params'] = '';
        echo json_encode($data);
    }

  

    public function getAdd()
    {
        // $kabupaten = $this->M_bast_mtg->getKabupaten();
        // $data['list_kabupaten'] = $kabupaten;
        $data['queue_no'] = $this->input->get('queue_no');
        $data['content'] = 'karyawan/add';
        $this->load->view('template/index', $data);
    }

    public function getJabatan()
    {
        $data['data'] = $this->M_karyawan->getJabatanModel();
        echo json_encode($data);
    }

    public function getStatus()
    {
        $data['data'] = $this->M_karyawan->getStatusModel();
        echo json_encode($data);
    }

    

    public function add_data()

    {
        $this->form_validation->set_rules('nip', 'nip', 'required');
        $this->form_validation->set_rules('name_karyawan', 'name_karyawan', 'required');
        $this->form_validation->set_rules('nik', 'nik', 'required|callback_kabupaten');
        $this->form_validation->set_rules('phone', 'phone', 'required|callback_kecamatan');

            // if ($this->form_validation->run() == FALSE) {
            //     $data['content'] = 'karyawan/add';
            //     $this->load->view('template/index', $data);
            // } else {
            $nip = $this->input->post('nip');
            $name_karyawan = $this->input->post('name_karyawan');
            $nik = $this->input->post('nik');
            $phone = $this->input->post('phone');
            $alamat = $this->input->post('alamat');
            $jabatan = $this->input->post('jabatan');
            $status = $this->input->post('status_id');
            $gaji_pokok = $this->input->post('gaji_pokok');
            //$code = $this->checkQty($post_qty, $post_queue_id, $post_kabupaten, $post_kecamatan, $post_kelurahan);
          //  $cekCode = $this->M_bast_mtg->checkSisaTarget($post_provinsi, $post_kabupaten, $post_kecamatan, $post_kelurahan, $post_type_send, $post_qty);

             $code = $this->M_karyawan->cekNipModel($nip);
            if ($code != null) {
                $alert = '<div class="alert alert-danger alert-mg-b alert-success-style4 alert-st-bg3">
                                            <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                                <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                            </button>
                                            <i class="fa fa-times edu-danger-error admin-check-pro admin-check-pro-clr3" aria-hidden="true"></i>
                                            <p><strong>Danger!</strong> NIP sudah terdaftar</p>
                                     </div>';

                $this->session->set_flashdata('notice', $alert);
                redirect('Karyawan');
            } else {

                $data = array(
                    'name_karyawan'      => $name_karyawan,
                    'nik' => $nik,
                    'phone'      => $phone,
                    'address'     => $alamat,
                    'nip'     => $nip,
                    'status'     => 1,
                    'jabatan_id'     => $jabatan,
                    'status_id'        => $status,
                    'gaji_pokok' => $gaji_pokok,
                    'created_by'   => $this->session->userdata('userid'),
                    'created_date'  => date('Y-m-d H:i:s')
                );
                $save = $this->M_karyawan->add($data);

                if ($save > 0) {
                    $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                    <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Success!</strong> Tambah Bast berhasil.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Karyawan');
                }else{
                    $alert = '<div class="alert alert-danger alert-danger-style1 alert-st-bg">
                                    <button type="button" class="close danger-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-times-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Gagal!</strong> Tambah Bast Gagal Karena Koneksi Server Anda Terputus.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Karyawan');
                }
                
            }
      //  }
    }

    public function PostEdit()

    {
        $this->form_validation->set_rules('nip', 'nip', 'required');
        $this->form_validation->set_rules('name_karyawan', 'name_karyawan', 'required');
        $this->form_validation->set_rules('nik', 'nik', 'required|callback_kabupaten');
        $this->form_validation->set_rules('phone', 'phone', 'required|callback_kecamatan');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = 'karyawan/edit';
            $this->load->view('template/index', $data);
        } else {
            $id = $this->input->post('id');
            $nip = $this->input->post('nip');
            $name_karyawan = $this->input->post('name_karyawan');
            $nik = $this->input->post('nik');
            $phone = $this->input->post('phone');
            $alamat = $this->input->post('alamat');
            $jabatan = $this->input->post('jabatan');
            $status = $this->input->post('status_id');
            $gaji_pokok = $this->input->post('gaji_pokok');
            //$code = $this->checkQty($post_qty, $post_queue_id, $post_kabupaten, $post_kecamatan, $post_kelurahan);
          //  $cekCode = $this->M_bast_mtg->checkSisaTarget($post_provinsi, $post_kabupaten, $post_kecamatan, $post_kelurahan, $post_type_send, $post_qty);

             $code = 200;
            if ($code != 200) {
                $alert = '<div class="alert alert-danger alert-mg-b alert-success-style4 alert-st-bg3">
                                            <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                                <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                            </button>
                                            <i class="fa fa-times edu-danger-error admin-check-pro admin-check-pro-clr3" aria-hidden="true"></i>
                                            <p><strong>Danger!</strong> NIP sudah terdaftar</p>
                                     </div>';

                $this->session->set_flashdata('notice', $alert);
                redirect('Karyawan');
            } else {

                $data = array(
                    'name_karyawan'      => $name_karyawan,
                    'nik' => $nik,
                    'phone'      => $phone,
                    'address'     => $alamat,
                    'nip'     => $nip,
                    'status'     => 1,
                    'jabatan_id'     => $jabatan,
                    'status_id'        => $status,
                    'gaji_pokok' => $gaji_pokok,
                    'updated_by'   => $this->session->userdata('userid'),
                    'updated_date'  => date('Y-m-d H:i:s')
                );
                $save = $this->M_karyawan->edit($data,$id);

                if ($save > 0) {
                    $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                    <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Success!</strong> Tambah Pegawai berhasil.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Karyawan');
                }else{
                    $alert = '<div class="alert alert-danger alert-danger-style1 alert-st-bg">
                                    <button type="button" class="close danger-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-times-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Gagal!</strong> Tambah Pegawai Gagal Karena Koneksi Server Anda Terputus.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Karyawan');
                }
                
            }
        }
    }

    public function getEdit()
    {
        // $kabupaten = $this->M_bast_mtg->getKabupaten();
        // $data['list_kabupaten'] = $kabupaten;
        $data['queue_no'] = $this->input->get('queue_no');
        $data['content'] = 'karyawan/edit';
        $this->load->view('template/index', $data);
    }

    public function getDataById()
    {
        $decode = $this->input->get('id');
        $id = decodedata(str_replace(' ', '+', $decode));

        $data['data'] = $this->M_karyawan->getDataByIdModel($id);
        echo json_encode($data);   
    }

    
}
