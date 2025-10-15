<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends CI_Model {
    public function get_by_user($user_id) {
        return $this->db->get_where('bookings', ['user_id' => $user_id])->result();
    }
    public function add($data) {
        $this->db->insert('bookings', $data);
    }
    public function get($id) {
        return $this->db->get_where('bookings', ['id' => $id])->row();
    }
    public function update($id, $data) {
        $this->db->where('id', $id)->update('bookings', $data);
    }
    public function get_all() {
        return $this->db->get('bookings')->result();
    }
    public function delete($id) {
        $this->db->delete('bookings', ['id' => $id]);
    }
} 