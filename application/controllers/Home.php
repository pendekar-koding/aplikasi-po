<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->model('Settings_model');
    }

    public function index() {
        $data['po_status'] = $this->Settings_model->get_setting('po_status');
        $data['donasi_per_unit'] = $this->Settings_model->get_setting('donasi_per_unit');
        
        $search = $this->input->get('search');
        if ($search) {
            $data['produk'] = $this->Produk_model->search_produk_toko($search);
        } else {
            $data['produk'] = $this->Produk_model->get_all_with_toko();
        }
        
        $this->load->view('home', $data);
    }

    public function detail($id) {
        $data['produk'] = $this->Produk_model->get_by_id($id);
        $data['varian'] = $this->Produk_model->get_varian($id);
        $data['donasi_per_unit'] = $this->Settings_model->get_setting('donasi_per_unit');
        $this->load->view('detail_produk', $data);
    }

    public function pesan() {
        if ($this->input->post()) {
            $pesanan_data = array(
                'nama_customer' => $this->input->post('nama'),
                'no_hp' => $this->input->post('no_hp'),
                'total_harga' => $this->input->post('total_harga')
            );
            
            $pesanan_id = $this->Produk_model->insert_pesanan($pesanan_data);
            
            $varian_ids = $this->input->post('varian_id');
            $jumlah = $this->input->post('jumlah');
            
            foreach ($varian_ids as $key => $varian_id) {
                if ($jumlah[$key] > 0) {
                    $varian = $this->Produk_model->get_varian_by_id($varian_id);
                    $detail_data = array(
                        'pesanan_id' => $pesanan_id,
                        'varian_id' => $varian_id,
                        'jumlah' => $jumlah[$key],
                        'harga' => $varian['harga']
                    );
                    $this->Produk_model->insert_detail_pesanan($detail_data);
                }
            }
            
            $data['success'] = true;
            $data['pesanan_id'] = $pesanan_id;
            $this->load->view('konfirmasi_pesanan', $data);
        }
    }

    public function closed() {
        $this->load->view('po_closed');
    }
    
    public function toko($toko_id) {
        $data['toko'] = $this->Produk_model->get_toko_by_id($toko_id);
        $data['produk'] = $this->Produk_model->get_by_toko($toko_id);
        $this->load->view('toko_detail', $data);
    }
    
    public function download_catalog() {
        $this->db->order_by('uploaded_at', 'DESC');
        $this->db->limit(1);
        $catalog = $this->db->get('catalog')->row_array();
        
        if ($catalog) {
            $file_path = FCPATH . 'uploads/catalog/' . $catalog['filename'];
            if (file_exists($file_path)) {
                $this->load->helper('download');
                force_download($catalog['original_name'], file_get_contents($file_path));
            } else {
                $this->session->set_flashdata('error', 'File katalog tidak ditemukan');
                redirect('/');
            }
        } else {
            $this->session->set_flashdata('error', 'Belum ada katalog yang tersedia');
            redirect('/');
        }
    }
}