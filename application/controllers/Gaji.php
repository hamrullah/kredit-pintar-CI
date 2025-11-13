<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Gaji extends CI_Controller
{
    public function __construct()

    {
        parent::__construct();
        $this->load->model('M_karyawan');
        $this->load->model('M_gaji');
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
        $data['title'] = 'Data Gaji';
        $data['content'] = 'gaji/index';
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
        $value['data'] = $this->M_gaji->getData($rowperpage, $rowno);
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

   

    public function getAdd()
    {
        
      $tahun = date('Y');
      
        // $kabupaten = $this->M_bast_mtg->getKabupaten();
        // $data['list_kabupaten'] = $kabupaten;
        $data['queue_no'] = $this->input->get('queue_no');
        $data['content'] = 'gaji/add';
        $this->load->view('template/index', $data);
    }

    public function getDataPegawai()
    {
        $tahun = date('Y');
        $bulan = $this->input->post('bulan');
        $data['data'] = $this->M_gaji->getDataGajiPegawai($bulan,$tahun);
        echo json_encode($data);
    }

    public function getDetailPegawai()
    {
        $id = $this->input->post('karyawan_id');
        $data['data'] = $this->M_gaji->getDetailPegawai($id);
        echo json_encode($data);
    }

    public function getStatus()
    {
        $data['data'] = $this->M_karyawan->getStatusModel();
        echo json_encode($data);
    }

    

    public function add_data()

    {
        // $this->form_validation->set_rules('nip', 'nip', 'required');
        // $this->form_validation->set_rules('name_karyawan', 'name_karyawan', 'required');
        // $this->form_validation->set_rules('nik', 'nik', 'required|callback_kabupaten');
        // $this->form_validation->set_rules('phone', 'phone', 'required|callback_kecamatan');

        // if ($this->form_validation->run() == FALSE) {
        //     $data['content'] = 'karyawan/add';
        //     $this->load->view('template/index', $data);
        // } else {
            $karyawan_id = $this->input->post('karyawan_id');
            $gaji_pokok = $this->input->post('gaji_pokok');
            $tpp_prestasi = $this->input->post('tpp_prestasi');
            $tpp_beban_kerja = $this->input->post('tpp_beban_kerja');
            $tpp_lain = $this->input->post('tpp_lain');
            $potongan_bank = $this->input->post('potongan_bank');
            $potongan_arisan = $this->input->post('potongan_arisan');
            $potongan_koperasi = $this->input->post('potongan_koperasi');
            $potongan_lain = $this->input->post('potongan_lain');
            $bruto = $this->input->post('bruto');
            $netto = $this->input->post('netto');
            $bulan = $this->input->post('bulan');
            $tanggal = date('Y-m-d');
            $tahun = date('Y');
            //$code = $this->checkQty($post_qty, $post_queue_id, $post_kabupaten, $post_kecamatan, $post_kelurahan);
          //  $cekCode = $this->M_bast_mtg->checkSisaTarget($post_provinsi, $post_kabupaten, $post_kecamatan, $post_kelurahan, $post_type_send, $post_qty);

             $code = $this->M_gaji->checkGajiPerBulan($karyawan_id,$bulan,$tahun);
            if ($code != null) {
                $alert = '<div class="alert alert-danger alert-mg-b alert-success-style4 alert-st-bg3">
                                            <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                                <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                            </button>
                                            <i class="fa fa-times edu-danger-error admin-check-pro admin-check-pro-clr3" aria-hidden="true"></i>
                                            <p><strong>Danger!</strong> Gaji udah di input</p>
                                     </div>';

                $this->session->set_flashdata('notice', $alert);
                $res['code'] = 202;
                    $res['msg'] = 'success';
                    echo json_encode($res,202);
            } else {

                $data = array(
                    'karyawan_id'      => $karyawan_id,
                    'kode_gaji' => 'GJ'.date('his'),
                    'gaji_pokok'      => $gaji_pokok,
                    'tpp_prestasi'     => $tpp_prestasi,
                    'tpp_beban_kerja'     => $tpp_beban_kerja,
                    'tpp_objektif'     => $tpp_lain,
                    'potongan_bank'     => $potongan_bank,
                    'potongan_arisan'        => $potongan_arisan,
                    'potongan_koperasi' => $potongan_koperasi,
                    'potongan_lainnya' => $potongan_lain,
                    'periode' => $bulan,
                    'date_gaji' => $tanggal,
                    'status' => 1,
                    'created_by'   => $this->session->userdata('userid'),
                    'created_date'  => date('Y-m-d H:i:s'),
                    'total_bruto' => $bruto,
                    'total_netto' => $netto
                );
                $save = $this->M_gaji->add($data);

                if ($save > 0) {
                    $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                    <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Success!</strong> Input Gaji berhasil.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    $res['code'] = 200;
                    $res['msg'] = 'success';
                    echo json_encode($res,200);
                }else{
                    $alert = '<div class="alert alert-danger alert-danger-style1 alert-st-bg">
                                    <button type="button" class="close danger-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-times-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Gagal!</strong> Input gaji gagal Karena Koneksi Server Anda Terputus.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    $res['code'] = 201;
                    $res['msg'] = 'failed';
                    echo json_encode($res,201);
                }
                
           }
        //}
    }

    public function getEdit()
    {
        
        $tahun = date('Y');
      
        // $kabupaten = $this->M_bast_mtg->getKabupaten();
        // $data['list_kabupaten'] = $kabupaten;
        $data['queue_no'] = $this->input->get('queue_no');
        $data['content'] = 'gaji/edit';
        $this->load->view('template/index', $data);
    }

    public function getDataById()
    {
        $decode = $this->input->get('id');
        $id = decodedata(str_replace(' ', '+', $decode));

        $data['data'] = $this->M_gaji->getDataByIdModel($id);
        echo json_encode($data);   
    }

    public function edit_data()

    {
            $decode = $this->input->post('id');
            $id = decodedata(str_replace(' ', '+', $decode));
            
            $gaji_pokok = $this->input->post('gaji_pokok');
            $tpp_prestasi = $this->input->post('tpp_prestasi');
            $tpp_beban_kerja = $this->input->post('tpp_beban_kerja');
            $tpp_lain = $this->input->post('tpp_lain');
            $potongan_bank = $this->input->post('potongan_bank');
            $potongan_arisan = $this->input->post('potongan_arisan');
            $potongan_koperasi = $this->input->post('potongan_koperasi');
            $potongan_lain = $this->input->post('potongan_lain');
            $bruto = $this->input->post('bruto');
            $netto = $this->input->post('netto');
            $bulan = $this->input->post('bulan');
            $tanggal = date('Y-m-d');
            $tahun = date('Y');
           

                $data = array(
                    'tpp_prestasi'     => $tpp_prestasi,
                    'tpp_beban_kerja'     => $tpp_beban_kerja,
                    'tpp_objektif'     => $tpp_lain,
                    'potongan_bank'     => $potongan_bank,
                    'potongan_arisan'        => $potongan_arisan,
                    'potongan_koperasi' => $potongan_koperasi,
                    'potongan_lainnya' => $potongan_lain,
                    'updated_by'   => $this->session->userdata('userid'),
                    'updated_date'  => date('Y-m-d H:i:s'),
                    'total_bruto' => $bruto,
                    'total_netto' => $netto
                );
                $save = $this->M_gaji->update($id,$data);

                if ($save > 0) {
                    $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                    <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Success!</strong> Input Gaji berhasil.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    $res['code'] = 200;
                    $res['msg'] = 'success';
                    echo json_encode($res,200);
                }else{
                    $alert = '<div class="alert alert-danger alert-danger-style1 alert-st-bg">
                                    <button type="button" class="close danger-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-times-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Gagal!</strong> Input gaji gagal Karena Koneksi Server Anda Terputus.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    $res['code'] = 201;
                    $res['msg'] = 'failed';
                    echo json_encode($res,201);
                }
                
    }

    public function konfirmasi_data()

    {
            $decode = $this->input->post('id');
            $id = decodedata(str_replace(' ', '+', $decode));
           

                $data = array(
                    'status' => 2,
                    'updated_by'   => $this->session->userdata('userid'),
                    'updated_date'  => date('Y-m-d H:i:s')
                );
                $save = $this->M_gaji->update($id,$data);

                if ($save > 0) {
                    $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                    <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Success!</strong> Konfirmasi Gaji berhasil.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Gaji');
                }else{
                    $alert = '<div class="alert alert-danger alert-danger-style1 alert-st-bg">
                                    <button type="button" class="close danger-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-times-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Gagal!</strong> Konfirmasi gagal Karena Koneksi Server Anda Terputus.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Gaji');
                }
                
    }

    public function delete_data()

    {
            $decode = $this->input->post('id_del');
            $id = decodedata(str_replace(' ', '+', $decode));
           

                $data = array(
                    'status' => 0,
                    'updated_by'   => $this->session->userdata('userid'),
                    'updated_date'  => date('Y-m-d H:i:s')
                );
                $save = $this->M_gaji->update($id,$data);

                if ($save > 0) {
                    $alert = '<div class="alert alert-success alert-success-style1 alert-st-bg">
                                    <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-checked-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Success!</strong> Konfirmasi Gaji berhasil.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Gaji');
                }else{
                    $alert = '<div class="alert alert-danger alert-danger-style1 alert-st-bg">
                                    <button type="button" class="close danger-op" data-dismiss="alert" aria-label="Close">
                                            <span class="icon-sc-cl" aria-hidden="true">&times;</span>
                                        </button>
                                    <i class="fa fa-check edu-times-pro admin-check-pro admin-check-pro-clr" aria-hidden="true"></i>
                                    <p><strong>Gagal!</strong> Konfirmasi gagal Karena Koneksi Server Anda Terputus.</p>
                                </div>';
                    $this->session->set_flashdata('notice', $alert);
                    redirect('Gaji');
                }
                
    }


    public function slipGaji()
    {
        $decode = $this->input->get('id');
        $id = decodedata(str_replace(' ', '+', $decode));
        $data['data'] = $this->M_gaji->getDataByIdModel($id);
        
        $this->load->view('gaji/slipgaji', $data);
    }

   
}
