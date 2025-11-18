<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->model('Settings_model');
        
        // Cek status PO
        if ($this->Settings_model->get_setting('po_status') == 'closed') {
            redirect('home/closed');
        }
    }

    public function add() {
        $varian_id = $this->input->post('varian_id');
        $jumlah = $this->input->post('jumlah');
        
        if ($varian_id && $jumlah > 0) {
            $varian = $this->Produk_model->get_varian_by_id($varian_id);
            $produk = $this->Produk_model->get_by_id($varian['produk_id']);
            $donasi = $this->Settings_model->get_setting('donasi_per_unit');
            
            $cart = $this->session->userdata('cart') ?: array();
            
            $harga_final = $varian['harga'] + $donasi;
            $item = array(
                'varian_id' => $varian_id,
                'produk_nama' => $produk['nama'],
                'toko_nama' => $produk['toko_nama'],
                'toko_id' => $produk['toko_id'],
                'varian_nama' => $varian['nama'],
                'harga' => $harga_final,
                'harga_toko' => $varian['harga'],
                'donasi' => $donasi,
                'jumlah' => $jumlah,
                'subtotal' => $harga_final * $jumlah,
                'catatan' => ''
            );
            
            $cart[] = $item;
            $this->session->set_userdata('cart', $cart);
        }
        
        redirect('cart/view');
    }

    public function view() {
        $data['cart'] = $this->session->userdata('cart') ?: array();
        $data['total'] = array_sum(array_column($data['cart'], 'subtotal'));
        $this->load->view('cart', $data);
    }

    public function remove($index) {
        $cart = $this->session->userdata('cart') ?: array();
        unset($cart[$index]);
        $this->session->set_userdata('cart', array_values($cart));
        redirect('cart/view');
    }

    public function clear() {
        $this->session->unset_userdata('cart');
        redirect('cart/view');
    }

    public function checkout() {
        $cart = $this->session->userdata('cart');
        if (empty($cart)) {
            redirect('cart/view');
        }
        
        if ($this->input->post()) {
            $current_batch = $this->Settings_model->get_setting('current_batch_date');
            $pesanan_data = array(
                'nama_customer' => $this->input->post('nama'),
                'no_hp' => $this->input->post('no_hp'),
                'total_harga' => array_sum(array_column($cart, 'subtotal')),
                'batch_date' => $current_batch ?: NULL
            );
            
            $pesanan_id = $this->Produk_model->insert_pesanan($pesanan_data);
            
            foreach ($cart as $item) {
                $detail_data = array(
                    'pesanan_id' => $pesanan_id,
                    'varian_id' => $item['varian_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                    'catatan' => $item['catatan'] ?? ''
                );
                $this->Produk_model->insert_detail_pesanan($detail_data);
            }
            
            $this->session->unset_userdata('cart');
            redirect('cart/payment/'.$pesanan_id);
        }
        
        $data['cart'] = $cart;
        $data['total'] = array_sum(array_column($cart, 'subtotal'));
        $this->load->view('checkout', $data);
    }

    public function payment($pesanan_id) {
        $data['pesanan_id'] = $pesanan_id;
        $data['batch_date'] = $this->Settings_model->get_setting('current_batch_date');
        $data['admin_whatsapp'] = $this->Settings_model->get_setting('admin_whatsapp');
        $data['donasi_per_unit'] = $this->Settings_model->get_setting('donasi_per_unit');
        $data['pesanan_detail'] = $this->get_pesanan_detail($pesanan_id);
        $this->load->view('payment', $data);
    }
    
    private function get_pesanan_detail($pesanan_id) {
        $this->db->select('ps.*, dp.jumlah, dp.harga, dp.catatan, v.nama as varian_nama, p.nama as produk_nama, t.nama as toko_nama');
        $this->db->from('pesanan ps');
        $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->where('ps.id', $pesanan_id);
        return $this->db->get()->result_array();
    }
    
    public function count() {
        $cart = $this->session->userdata('cart') ?: array();
        $count = array_sum(array_column($cart, 'jumlah'));
        
        header('Content-Type: application/json');
        echo json_encode(array('count' => $count));
    }
    
    public function update_note() {
        if ($this->input->post()) {
            $index = $this->input->post('index');
            $catatan = $this->input->post('catatan');
            
            $cart = $this->session->userdata('cart') ?: array();
            if (isset($cart[$index])) {
                $cart[$index]['catatan'] = $catatan;
                $this->session->set_userdata('cart', $cart);
            }
            
            echo json_encode(array('status' => 'success'));
        }
    }
}