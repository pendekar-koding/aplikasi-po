<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    public function get_all_with_toko() {
        $this->db->select('p.*, t.nama as toko_nama, MIN(v.harga) as harga_terendah');
        $this->db->from('produk p');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->where('p.status', 'aktif');
        $this->db->where('t.status', 'buka');
        $this->db->group_by('p.id');
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id) {
        $this->db->select('p.*, t.nama as toko_nama');
        $this->db->from('produk p');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->where('p.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_varian($produk_id) {
        $this->db->where('produk_id', $produk_id);
        return $this->db->get('varian')->result_array();
    }

    public function get_varian_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('varian')->row_array();
    }

    public function get_by_toko($toko_id) {
        $this->db->where('toko_id', $toko_id);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('produk')->result_array();
    }

    public function insert_produk($data) {
        $this->db->insert('produk', $data);
        return $this->db->insert_id();
    }

    public function insert_varian($data) {
        return $this->db->insert('varian', $data);
    }

    public function insert_pesanan($data) {
        $this->db->insert('pesanan', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_pesanan($data) {
        return $this->db->insert('detail_pesanan', $data);
    }

    public function get_pesanan_by_toko($toko_id) {
        $this->db->select('ps.*, ps.created_at as tanggal_pesan');
        $this->db->from('pesanan ps');
        $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->where('p.toko_id', $toko_id);
        $this->db->where('ps.deleted', FALSE);
        $this->db->group_by('ps.id');
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function count_all_produk() {
        return $this->db->count_all('produk');
    }

    public function count_all_pesanan() {
        return $this->db->count_all('pesanan');
    }
    
    public function soft_delete_all_pesanan() {
        $this->db->update('pesanan', array('deleted' => TRUE));
        return $this->db->affected_rows();
    }

    public function get_all_pesanan() {
        $this->db->select('ps.*');
        $this->db->from('pesanan ps');
        $this->db->where('ps.deleted', FALSE);
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_all_pesanan_detail() {
        $this->db->select('ps.id as pesanan_id, ps.nama_customer, ps.no_hp, ps.metode_pembayaran, ps.total_harga, ps.status, ps.created_at as tanggal_pesan, t.nama as toko_nama, p.nama as produk_nama, v.nama as varian_nama, dp.jumlah, dp.harga, dp.catatan');
        $this->db->from('pesanan ps');
        $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->where('ps.deleted', FALSE);
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }
    
    public function search_produk_toko($keyword) {
        $this->db->select('p.*, t.nama as toko_nama, MIN(v.harga) as harga_terendah');
        $this->db->from('produk p');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->join('varian v', 'p.id = v.produk_id');
        $this->db->where('p.status', 'aktif');
        $this->db->where('t.status', 'buka');
        $this->db->group_start();
        $this->db->like('p.nama', $keyword);
        $this->db->or_like('t.nama', $keyword);
        $this->db->group_end();
        $this->db->group_by('p.id');
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result_array();
    }
    
    public function get_toko_by_id($toko_id) {
        $this->db->where('id', $toko_id);
        return $this->db->get('toko')->row_array();
    }
    
    public function get_pesanan_by_batch($batch_date, $toko_id = null) {
        $this->db->select('ps.*');
        $this->db->from('pesanan ps');
        $this->db->where('ps.batch_date', $batch_date);
        if ($toko_id) {
            $this->db->join('detail_pesanan dp', 'ps.id = dp.pesanan_id');
            $this->db->join('varian v', 'dp.varian_id = v.id');
            $this->db->join('produk p', 'v.produk_id = p.id');
            $this->db->where('p.toko_id', $toko_id);
            $this->db->group_by('ps.id');
        }
        $this->db->order_by('ps.created_at', 'DESC');
        return $this->db->get()->result_array();
    }
    
    public function get_detail_pesanan_by_pesanan_toko($pesanan_id, $toko_id) {
        $this->db->select('dp.*, v.nama as varian_nama, p.nama as produk_nama');
        $this->db->from('detail_pesanan dp');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->where('dp.pesanan_id', $pesanan_id);
        $this->db->where('p.toko_id', $toko_id);
        return $this->db->get()->result_array();
    }
    
    public function get_pesanan_by_id($pesanan_id) {
        $this->db->where('id', $pesanan_id);
        return $this->db->get('pesanan')->row_array();
    }
    
    public function get_detail_pesanan_full($pesanan_id) {
        $this->db->select('dp.*, v.nama as varian_nama, p.nama as produk_nama, t.nama as toko_nama');
        $this->db->from('detail_pesanan dp');
        $this->db->join('varian v', 'dp.varian_id = v.id');
        $this->db->join('produk p', 'v.produk_id = p.id');
        $this->db->join('toko t', 'p.toko_id = t.id');
        $this->db->where('dp.pesanan_id', $pesanan_id);
        return $this->db->get()->result_array();
    }
}