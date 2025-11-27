<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Toko_model');
        $this->load->model('Produk_model');
        $this->load->model('Settings_model');
    }

    public function login() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = md5($this->input->post('password'));
            
            $toko = $this->Toko_model->login($username, $password);
            
            if ($toko) {
                $this->session->set_userdata(array(
                    'toko_id' => $toko['id'],
                    'toko_nama' => $toko['nama'],
                    'role' => $toko['role'],
                    'logged_in' => true
                ));
                
                if ($toko['role'] == 'admin') {
                    redirect('admin/dashboard');
                } else {
                    redirect('toko/dashboard');
                }
            } else {
                $data['error'] = 'Username atau password salah';
            }
        }
        
        $this->load->view('toko/login', $data ?? array());
    }

    public function dashboard() {
        if (!$this->session->userdata('logged_in')) {
            redirect('toko/login');
        }
        
        $toko_id = $this->session->userdata('toko_id');
        $data['produk'] = $this->Produk_model->get_by_toko($toko_id);
        
        $data['pesanan'] = $this->Produk_model->get_pesanan_by_toko($toko_id);
        $data['toko_status'] = $this->Toko_model->get_status($toko_id);
        
        $this->load->view('toko/dashboard', $data);
    }

    public function tambah_produk() {
        if (!$this->session->userdata('logged_in')) {
            redirect('toko/login');
        }
        
        if ($this->input->post()) {
            $produk_data = array(
                'toko_id' => $this->session->userdata('toko_id'),
                'nama' => $this->input->post('nama'),
                'deskripsi' => $this->input->post('deskripsi')
            );
            
            $produk_id = $this->Produk_model->insert_produk($produk_data);
            
            $varian_nama = $this->input->post('varian_nama');
            $varian_harga = $this->input->post('varian_harga');
            $varian_stok = $this->input->post('varian_stok');
            
            foreach ($varian_nama as $key => $nama) {
                if (!empty($nama)) {
                    $varian_data = array(
                        'produk_id' => $produk_id,
                        'nama' => $nama,
                        'harga' => $varian_harga[$key],
                        'stok' => $varian_stok[$key]
                    );
                    $this->Produk_model->insert_varian($varian_data);
                }
            }
            
            redirect('toko/dashboard');
        }
        
        $this->load->view('toko/tambah_produk');
    }

    public function logout() {
        $this->session->unset_userdata(array('toko_id', 'toko_nama', 'logged_in'));
        redirect('toko/login');
    }

    public function toggle_status() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'toko') {
            redirect('toko/login');
        }
        
        $toko_id = $this->session->userdata('toko_id');
        $this->Toko_model->toggle_status($toko_id);
        
        $new_status = $this->Toko_model->get_status($toko_id);
        $message = ($new_status == 'buka') ? 'Toko dibuka kembali' : 'Toko ditutup sementara';
        $this->session->set_flashdata('success', $message);
        
        redirect('toko/dashboard');
    }
    
    public function update_catatan() {
        if ($this->input->post()) {
            $detail_id = $this->input->post('detail_id');
            $catatan = $this->input->post('catatan');
            
            $this->db->where('id', $detail_id);
            $this->db->update('detail_pesanan', array('catatan' => $catatan));
            
            echo json_encode(array('status' => 'success'));
        }
    }
    
    public function pesanan() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'toko') {
            redirect('toko/login');
        }
        
        $toko_id = $this->session->userdata('toko_id');
        $data['pesanan'] = $this->get_pesanan_detail_by_toko($toko_id);
        $this->load->view('toko/pesanan', $data);
    }
    
    private function get_pesanan_detail_by_toko($toko_id) {
        $this->db->select('ps.id as pesanan_id, ps.nama_customer, ps.no_hp, ps.metode_pembayaran, ps.total_harga, ps.status, ps.created_at as tanggal_pesan, t.nama as toko_nama, p.nama as produk_nama, v.nama as varian_nama, dp.jumlah, dp.harga, dp.catatan');
        $this->db->from('pesanan ps');
        $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->where('p.toko_id', $toko_id);
        $this->db->where('ps.deleted', FALSE);
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }
    

}