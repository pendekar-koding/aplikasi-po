<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Toko_model');
        
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('toko/login');
        }
    }

    public function toko() {
        if ($this->input->post()) {
            $data = array(
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => md5($this->input->post('password')),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'role' => 'toko'
            );
            
            if ($this->Toko_model->register($data)) {
                $this->session->set_flashdata('success', 'Toko berhasil didaftarkan');
            } else {
                $this->session->set_flashdata('error', 'Username sudah digunakan');
            }
            redirect('register/toko');
        }
        
        $data['toko_list'] = $this->Toko_model->get_all_toko();
        $this->load->view('admin/register_toko', $data);
    }
}