<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Export extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('toko/login');
        }
    }

    public function excel() {
        $pesanan = $this->Produk_model->get_all_pesanan_detail();
        
        $filename = 'laporan_pesanan_'.date('Y-m-d').'.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        
        $output = fopen('php://output', 'w');
        
        // Header CSV
        fputcsv($output, array(
            'ID Pesanan',
            'Nama Customer', 
            'No HP',
            'Toko',
            'Produk',
            'Varian',
            'Jumlah',
            'Harga',
            'Total',
            'Status',
            'Tanggal'
        ));
        
        // Data CSV
        foreach ($pesanan as $p) {
            fputcsv($output, array(
                str_pad($p['pesanan_id'], 6, '0', STR_PAD_LEFT),
                $p['nama_customer'],
                $p['no_hp'],
                $p['toko_nama'],
                $p['produk_nama'],
                $p['varian_nama'],
                $p['jumlah'],
                $p['harga'],
                $p['total_harga'],
                ucfirst($p['status']),
                date('d/m/Y H:i', strtotime($p['tanggal_pesan']))
            ));
        }
        
        fclose($output);
    }
}