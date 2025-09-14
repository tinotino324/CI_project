<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // -------------------- INSERT NEW USER --------------------
    public function insert_user($data) {
        if ($this->db->insert('users', $data)) {
            return $this->db->insert_id(); // return newly created user ID
        }
        return false;
    }

    // -------------------- GET USER BY EMAIL --------------------
    public function get_user_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    // -------------------- GET USER BY ID --------------------
    public function get_user($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    // -------------------- SAVE OTP --------------------
    public function save_otp($user_id, $otp) {
        $data = [
            'otp_code'   => $otp,
            'otp_expiry' => date('Y-m-d H:i:s', strtotime('+5 minutes'))
        ];
        $this->db->where('id', $user_id);
        return $this->db->update('users', $data);
    }

    // -------------------- CLEAR OTP --------------------
    public function clear_otp($user_id) {
        $data = [
            'otp_code' => null,
            'otp_expiry' => null
        ];
        $this->db->where('id', $user_id);
        return $this->db->update('users', $data);
    }

    // -------------------- OPTIONAL: UPDATE EMAIL SETTINGS --------------------
    public function update_email_settings($settings) {
        $this->db->where('id', 1); // assuming single row for settings
        return $this->db->update('email_settings', $settings);
    }

    public function get_email_settings() {
        return $this->db->get('email_settings')->row();
    }
}
