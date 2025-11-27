<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Export extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->model('Toko_model');
        
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('toko/login');
        }
    }

    public function by_order() {
        $pesanan = $this->Produk_model->get_all_pesanan_detail();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Per Pesanan');
        
        // Header styling
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        
        // Headers
        $headers = ['ID Pesanan', 'Nama Customer', 'No HP', 'Catatan', 'Metode Bayar', 'Toko', 'Produk', 'Varian', 'Jumlah', 'Harga', 'Total', 'Status', 'Tanggal'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);
        
        // Data
        $row = 2;
        foreach ($pesanan as $p) {
            $sheet->setCellValue('A'.$row, str_pad($p['pesanan_id'], 6, '0', STR_PAD_LEFT));
            $sheet->setCellValue('B'.$row, $p['nama_customer']);
            $sheet->setCellValue('C'.$row, $p['no_hp']);
            $sheet->setCellValue('D'.$row, $p['catatan'] ?: '-');
            $sheet->setCellValue('E'.$row, $p['metode_pembayaran'] ?: '-');
            $sheet->setCellValue('F'.$row, $p['toko_nama']);
            $sheet->setCellValue('G'.$row, $p['produk_nama']);
            $sheet->setCellValue('H'.$row, $p['varian_nama']);
            $sheet->setCellValue('I'.$row, $p['jumlah']);
            $sheet->setCellValue('J'.$row, 'Rp ' . number_format($p['harga'], 0, ',', '.'));
            $sheet->setCellValue('K'.$row, 'Rp ' . number_format($p['total_harga'], 0, ',', '.'));
            $sheet->setCellValue('L'.$row, ucfirst($p['status']));
            $sheet->setCellValue('M'.$row, date('d/m/Y H:i', strtotime($p['tanggal_pesan'])));
            $row++;
        }
        
        // Auto-size columns
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $filename = 'laporan_per_pesanan_' . date('Y-m-d') . '.xlsx';
        $this->output_excel($spreadsheet, $filename);
    }

    public function by_store() {
        $data = $this->get_summary_by_store();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Per Toko');
        
        // Header styling
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '70AD47']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        
        // Headers
        $headers = ['Toko', 'Total Pesanan', 'Total Item', 'Total Pendapatan', 'Produk Terlaris'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:E1')->applyFromArray($headerStyle);
        
        // Data
        $row = 2;
        foreach ($data as $d) {
            $sheet->setCellValue('A'.$row, $d['toko_nama']);
            $sheet->setCellValue('B'.$row, $d['total_pesanan']);
            $sheet->setCellValue('C'.$row, $d['total_item']);
            $sheet->setCellValue('D'.$row, 'Rp ' . number_format($d['total_pendapatan'], 0, ',', '.'));
            $sheet->setCellValue('E'.$row, $d['produk_terlaris']);
            $row++;
        }
        
        // Auto-size columns
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $filename = 'laporan_per_toko_' . date('Y-m-d') . '.xlsx';
        $this->output_excel($spreadsheet, $filename);
    }

    public function by_store_detail() {
        $stores = $this->get_stores_with_orders();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Detail Per Toko');
        
        // Header styling
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E74C3C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        
        $storeHeaderStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '34495E']]
        ];
        
        // Headers
        $headers = ['ID Pesanan', 'Customer', 'No HP', 'Catatan', 'Metode Bayar', 'Produk', 'Varian', 'Jumlah', 'Harga', 'Total', 'Status', 'Tanggal'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);
        
        $row = 2;
        foreach ($stores as $store) {
            // Store header
            $sheet->setCellValue('A'.$row, 'TOKO: ' . strtoupper($store['nama']));
            $sheet->mergeCells('A'.$row.':L'.$row);
            $sheet->getStyle('A'.$row.':L'.$row)->applyFromArray($storeHeaderStyle);
            $row++;
            
            // Store orders
            $orders = $this->get_store_orders_detail($store['id']);
            foreach ($orders as $order) {
                $sheet->setCellValue('A'.$row, str_pad($order['pesanan_id'], 6, '0', STR_PAD_LEFT));
                $sheet->setCellValue('B'.$row, $order['nama_customer']);
                $sheet->setCellValue('C'.$row, $order['no_hp']);
                $sheet->setCellValue('D'.$row, $order['catatan'] ?: '-');
                $sheet->setCellValue('E'.$row, $order['metode_pembayaran'] ?: '-');
                $sheet->setCellValue('F'.$row, $order['produk_nama']);
                $sheet->setCellValue('G'.$row, $order['varian_nama']);
                $sheet->setCellValue('H'.$row, $order['jumlah']);
                $sheet->setCellValue('I'.$row, 'Rp ' . number_format($order['harga'], 0, ',', '.'));
                $sheet->setCellValue('J'.$row, 'Rp ' . number_format($order['jumlah'] * $order['harga'], 0, ',', '.'));
                $sheet->setCellValue('K'.$row, ucfirst($order['status']));
                $sheet->setCellValue('L'.$row, date('d/m/Y H:i', strtotime($order['tanggal_pesan'])));
                $row++;
            }
            $row++; // Empty row between stores
        }
        
        // Auto-size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $filename = 'detail_per_toko_' . date('Y-m-d') . '.xlsx';
        $this->output_excel($spreadsheet, $filename);
    }

    private function get_pesanan_by_batch_detail($batch_date) {
        $this->db->select('ps.id as pesanan_id, ps.nama_customer, ps.no_hp, ps.metode_pembayaran, ps.total_harga, ps.status, ps.created_at as tanggal_pesan, t.nama as toko_nama, p.nama as produk_nama, v.nama as varian_nama, dp.jumlah, dp.harga, dp.catatan');
        $this->db->from('pesanan ps');
        $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->where('ps.batch_date', $batch_date);
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    private function get_summary_by_store() {
        $this->db->select('t.nama as toko_nama, COUNT(DISTINCT ps.id) as total_pesanan, SUM(dp.jumlah) as total_item, SUM(dp.jumlah * dp.harga) as total_pendapatan');
        $this->db->from('toko t');
        $this->db->join('produk p', 't.id = p.toko_id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->join('detail_pesanan dp', 'v.id = dp.varian_id');
        $this->db->join('pesanan ps', 'dp.pesanan_id = ps.id');
        $this->db->where('ps.deleted', FALSE);
        $this->db->group_by('t.id');
        $summary = $this->db->get()->result_array();
        
        foreach ($summary as &$s) {
            $s['produk_terlaris'] = $this->get_top_product_by_store($s['toko_nama']);
        }
        
        return $summary;
    }

    private function get_summary_by_store_batch($batch_date) {
        $this->db->select('t.nama as toko_nama, COUNT(DISTINCT ps.id) as total_pesanan, SUM(dp.jumlah) as total_item, SUM(dp.jumlah * dp.harga) as total_pendapatan');
        $this->db->from('toko t');
        $this->db->join('produk p', 't.id = p.toko_id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->join('detail_pesanan dp', 'v.id = dp.varian_id');
        $this->db->join('pesanan ps', 'dp.pesanan_id = ps.id');
        $this->db->where('ps.batch_date', $batch_date);
        $this->db->group_by('t.id');
        $summary = $this->db->get()->result_array();
        
        foreach ($summary as &$s) {
            $s['produk_terlaris'] = $this->get_top_product_by_store_batch($s['toko_nama'], $batch_date);
        }
        
        return $summary;
    }

    private function get_top_product_by_store($toko_nama) {
        $this->db->select('p.nama, SUM(dp.jumlah) as total_terjual');
        $this->db->from('produk p');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->join('detail_pesanan dp', 'v.id = dp.varian_id');
        $this->db->join('pesanan ps', 'dp.pesanan_id = ps.id');
        $this->db->where('t.nama', $toko_nama);
        $this->db->where('ps.deleted', FALSE);
        $this->db->group_by('p.id');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row_array();
        return $result ? $result['nama'] . ' (' . $result['total_terjual'] . ')' : '-';
    }

    private function get_top_product_by_store_batch($toko_nama, $batch_date) {
        $this->db->select('p.nama, SUM(dp.jumlah) as total_terjual');
        $this->db->from('produk p');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->join('detail_pesanan dp', 'v.id = dp.varian_id');
        $this->db->join('pesanan ps', 'dp.pesanan_id = ps.id');
        $this->db->where('t.nama', $toko_nama);
        $this->db->where('ps.batch_date', $batch_date);
        $this->db->group_by('p.id');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row_array();
        return $result ? $result['nama'] . ' (' . $result['total_terjual'] . ')' : '-';
    }

    private function get_stores_with_orders() {
        $this->db->select('t.id, t.nama');
        $this->db->from('toko t');
        $this->db->join('produk p', 't.id = p.toko_id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->join('detail_pesanan dp', 'v.id = dp.varian_id');
        $this->db->join('pesanan ps', 'dp.pesanan_id = ps.id');
        $this->db->where('ps.deleted', FALSE);
        $this->db->group_by('t.id');
        $this->db->order_by('t.nama');
        return $this->db->get()->result_array();
    }

    private function get_store_orders_detail($toko_id) {
        $this->db->select('ps.id as pesanan_id, ps.nama_customer, ps.no_hp, ps.metode_pembayaran, ps.status, ps.created_at as tanggal_pesan, p.nama as produk_nama, v.nama as varian_nama, dp.jumlah, dp.harga, dp.catatan');
        $this->db->from('pesanan ps');
        $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->where('p.toko_id', $toko_id);
        $this->db->where('ps.deleted', FALSE);
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    private function output_excel($spreadsheet, $filename) {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }
}