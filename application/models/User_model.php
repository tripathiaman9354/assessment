<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Get a user using email
    public function get_by_email($email) {
        $query = $this->db->get_where('assdt_users', array('email_id' => $email));
        return $query->row();
    }

    // Get a user using id
    public function get_by_id($id) {
        $query = $this->db->get_where('assdt_users', array('id' => $id));
        return $query->row();
    }

    // Save the IP address of the last login
    public function update_last_login($id, $ip) {
        $this->db->where('id', $id);
        $this->db->update('assdt_users', array('last_login_ip' => $ip));
    }
}