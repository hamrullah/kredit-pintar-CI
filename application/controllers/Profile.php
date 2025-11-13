<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('M_profile');
		$this->load->library('session');
		$this->load->helper('encodedata');
		$this->load->helper('decodedata');
        $this->load->helper('access');
        $this->load->helper('access_action'); 
	}

	public function index() {
		$id = decodedata(str_replace(' ', '+', $this->session->userdata('userid')));
		$cek = $this->M_profile->getDataProfile($id);
		if (count($cek) > 0) {
			$data['profile'] = $cek;
			$data['content'] = 'profile/data';
            $this->load->view('template/index', $data);
		}else{
			$data['content'] = '404/404';
            $this->load->view('template/index', $data);
		}
	}

    function update_profile(){
		$id = decodedata(str_replace(' ', '+', $this->session->userdata('userid')));
		$cek = $this->M_profile->getDataProfile($id);
		if (count($cek) > 0) {
			$alert = "";
			$data = ["password" => encodedata($this->input->post('password'))];
			$update = $this->M_profile->edit_profile($data, $id);

				if ($update != null) {
					$alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success | </strong> Data profile berhasil diubah.
                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                        </div>';
				}else{
					$alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Failed | </strong> Data profile gagal diubah.
                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                        </div>';
				}
			$this->session->set_flashdata('notice', $alert);
            redirect('Profile');
		}else{
			$data['content'] = '404/404';
			$this->load->view('template/index', $data);
		}
	}

}