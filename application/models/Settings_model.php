<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {

    public function get_setting($key) {
        $this->db->where('setting_key', $key);
        $result = $this->db->get('settings')->row_array();
        return $result ? $result['setting_value'] : null;
    }

    public function update_setting($key, $value) {
        $this->db->where('setting_key', $key);
        return $this->db->update('settings', array('setting_value' => $value));
    }
}