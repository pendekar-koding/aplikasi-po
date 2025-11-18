<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko_model extends CI_Model {

    public function login($username, $password) {
        $this->db->where('username', $username);
        $this->db->where('password', $password);
        return $this->db->get('toko')->row_array();
    }

    public function count_toko() {
        $this->db->where('role', 'toko');
        return $this->db->count_all_results('toko');
    }

    public function register($data) {
        return $this->db->insert('toko', $data);
    }

    public function get_all_toko() {
        $this->db->where('role', 'toko');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('toko')->result_array();
    }

    public function toggle_status($toko_id) {
        $toko = $this->db->get_where('toko', array('id' => $toko_id))->row_array();
        $new_status = ($toko['status'] == 'buka') ? 'tutup' : 'buka';
        
        $this->db->where('id', $toko_id);
        return $this->db->update('toko', array('status' => $new_status));
    }

    public function get_status($toko_id) {
        $this->db->select('status');
        $this->db->where('id', $toko_id);
        $result = $this->db->get('toko')->row_array();
        return $result ? $result['status'] : null;
    }
    
    public function get_all_users() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('toko')->result_array();
    }
    
    public function create_user($data) {
        return $this->db->insert('toko', $data);
    }
    
    public function update_password($user_id, $password) {
        $this->db->where('id', $user_id);
        $this->db->update('toko', array('password' => $password));
    }
    
    public function delete_user($user_id) {
        $this->db->where('id', $user_id);
        $this->db->delete('toko');
    }
}