<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    public function get_by_username($username) {
        return $this->db->get_where('users', ['username' => $username])->row();
    }
    public function register($username, $password) {
        $this->db->insert('users', [
            'username' => $username,
            'password' => $password,
            'role' => 'user'
        ]);
    }
    public function register_admin($username, $password) {
        $this->db->insert('users', [
            'username' => $username,
            'password' => $password,
            'role' => 'admin'
        ]);
    }
} 