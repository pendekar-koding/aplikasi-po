<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->model('Toko_model');
        $this->load->model('Settings_model');
        
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('toko/login');
        }
    }

    public function dashboard() {
        $data['total_toko'] = $this->Toko_model->count_toko();
        $data['total_produk'] = $this->Produk_model->count_all_produk();
        
        $data['total_pesanan'] = $this->Produk_model->count_all_pesanan();
        $data['pesanan'] = $this->Produk_model->get_all_pesanan();
        $data['po_status'] = $this->Settings_model->get_setting('po_status');
        $data['admin_whatsapp'] = $this->Settings_model->get_setting('admin_whatsapp');
        
        $this->load->view('admin/dashboard', $data);
    }

    public function export_excel() {
        $this->load->library('excel');
        
        $pesanan = $this->Produk_model->get_all_pesanan_detail();
        
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        
        // Header
        $objPHPExcel->getActiveSheet()->setCellValue('A1', 'ID Pesanan');
        $objPHPExcel->getActiveSheet()->setCellValue('B1', 'Nama Customer');
        $objPHPExcel->getActiveSheet()->setCellValue('C1', 'No HP');
        $objPHPExcel->getActiveSheet()->setCellValue('D1', 'Toko');
        $objPHPExcel->getActiveSheet()->setCellValue('E1', 'Produk');
        $objPHPExcel->getActiveSheet()->setCellValue('F1', 'Varian');
        $objPHPExcel->getActiveSheet()->setCellValue('G1', 'Jumlah');
        $objPHPExcel->getActiveSheet()->setCellValue('H1', 'Harga');
        $objPHPExcel->getActiveSheet()->setCellValue('I1', 'Total');
        $objPHPExcel->getActiveSheet()->setCellValue('J1', 'Status');
        $objPHPExcel->getActiveSheet()->setCellValue('K1', 'Tanggal');
        
        // Data
        $row = 2;
        foreach ($pesanan as $p) {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row, str_pad($p['pesanan_id'], 6, '0', STR_PAD_LEFT));
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row, $p['nama_customer']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row, $p['no_hp']);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row, $p['toko_nama']);
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row, $p['produk_nama']);
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row, $p['varian_nama']);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $p['jumlah']);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row, $p['harga']);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row, $p['total_harga']);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row, ucfirst($p['status']));
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row, date('d/m/Y H:i', strtotime($p['tanggal_pesan'])));
            $row++;
        }
        
        $filename = 'laporan_pesanan_'.date('Y-m-d').'.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
    }

    public function toggle_po() {
        $current_status = $this->Settings_model->get_setting('po_status');
        $new_status = ($current_status == 'open') ? 'closed' : 'open';
        
        $this->Settings_model->update_setting('po_status', $new_status);
        
        $message = ($new_status == 'open') ? 'Pre-Order dibuka kembali' : 'Pre-Order ditutup';
        $this->session->set_flashdata('success', $message);
        
        redirect('admin/dashboard');
    }
    
    public function delete_all_orders() {
        $affected = $this->Produk_model->soft_delete_all_pesanan();
        $this->session->set_flashdata('success', 'Berhasil menghapus ' . $affected . ' pesanan');
        redirect('admin/dashboard');
    }
    
    public function catalog() {
        $data['catalog'] = $this->get_current_catalog();
        $this->load->view('admin/catalog', $data);
    }
    
    public function upload_catalog() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $upload_path = FCPATH . 'uploads/catalog/';
            
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 5120;
            $config['file_name'] = 'catalog_' . time();
            
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('catalog_file')) {
                $upload_data = $this->upload->data();
                
                $old_catalog = $this->get_current_catalog();
                if ($old_catalog) {
                    @unlink($upload_path . $old_catalog['filename']);
                    $this->db->delete('catalog', array('id' => $old_catalog['id']));
                }
                
                $catalog_data = array(
                    'filename' => $upload_data['file_name'],
                    'original_name' => $upload_data['orig_name'],
                    'file_type' => $upload_data['file_type'],
                    'file_size' => $upload_data['file_size']
                );
                
                $this->db->insert('catalog', $catalog_data);
                $this->session->set_flashdata('success', 'Katalog berhasil diupload');
            } else {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
            }
        }
        redirect('admin/catalog');
    }
    
    private function get_current_catalog() {
        $this->db->order_by('uploaded_at', 'DESC');
        $this->db->limit(1);
        return $this->db->get('catalog')->row_array();
    }
    
    public function set_contact() {
        if ($this->input->post()) {
            $whatsapp = $this->input->post('admin_whatsapp');
            $this->Settings_model->update_setting('admin_whatsapp', $whatsapp);
            
            $this->session->set_flashdata('success', 'Kontak WhatsApp berhasil diupdate');
        }
        redirect('admin/dashboard');
    }
    
    public function confirm_payment($pesanan_id) {
        $this->db->where('id', $pesanan_id);
        $this->db->update('pesanan', array('status' => 'dibayar'));
        
        $this->session->set_flashdata('success', 'Pembayaran pesanan #' . str_pad($pesanan_id, 6, '0', STR_PAD_LEFT) . ' berhasil dikonfirmasi');
        redirect('admin/dashboard');
    }
    
    public function detail_pesanan($pesanan_id) {
        $data['pesanan'] = $this->Produk_model->get_pesanan_by_id($pesanan_id);
        $data['detail_items'] = $this->Produk_model->get_detail_pesanan_full($pesanan_id);
        $this->load->view('admin/detail_pesanan', $data);
    }
    
    public function users() {
        $data['users'] = $this->Toko_model->get_all_users();
        $this->load->view('admin/users', $data);
    }
    
    public function create_user() {
        if ($this->input->post()) {
            $data = array(
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => md5($this->input->post('password')),
                'role' => $this->input->post('role'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon')
            );
            
            if ($this->Toko_model->create_user($data)) {
                $this->session->set_flashdata('success', 'User berhasil dibuat');
            } else {
                $this->session->set_flashdata('error', 'Username sudah digunakan');
            }
            redirect('admin/users');
        }
        $this->load->view('admin/create_user');
    }
    
    public function reset_password($user_id) {
        if ($this->input->post()) {
            $new_password = $this->input->post('new_password');
            $this->Toko_model->update_password($user_id, md5($new_password));
            $this->session->set_flashdata('success', 'Password berhasil direset');
            redirect('admin/users');
        }
    }
    
    public function delete_user($user_id) {
        // Delete products and variants first
        $this->db->query("DELETE v FROM varian v INNER JOIN produk p ON v.produk_id = p.id WHERE p.toko_id = ?", array($user_id));
        $this->db->delete('produk', array('toko_id' => $user_id));
        
        // Delete user/toko
        $this->Toko_model->delete_user($user_id);
        $this->session->set_flashdata('success', 'Toko dan semua produknya berhasil dihapus');
        redirect('admin/users');
    }
    
    public function toggle_toko_status($user_id) {
        $this->Toko_model->toggle_status($user_id);
        $this->session->set_flashdata('success', 'Status toko berhasil diubah');
        redirect('admin/users');
    }
    
    public function settings() {
        if ($this->input->post()) {
            $admin_whatsapp = $this->input->post('admin_whatsapp');
            $donasi_per_unit = $this->input->post('donasi_per_unit');
            
            $this->Settings_model->update_setting('admin_whatsapp', $admin_whatsapp);
            $this->Settings_model->update_setting('donasi_per_unit', $donasi_per_unit);
            
            $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan');
            redirect('admin/settings');
        }
        
        $data['admin_whatsapp'] = $this->Settings_model->get_setting('admin_whatsapp');
        $data['donasi_per_unit'] = $this->Settings_model->get_setting('donasi_per_unit');
        $this->load->view('admin/settings', $data);
    }
    

}