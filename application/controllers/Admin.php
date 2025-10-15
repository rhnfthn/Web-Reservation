<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Booking_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        if (!$this->session->userdata('user_id') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['bookings'] = $this->Booking_model->get_all();
        $this->load->view('admin/index', $data);
    }

    public function update_status($id) {
        if ($this->input->post('status')) {
            $this->Booking_model->update($id, ['status' => $this->input->post('status')]);
        }
        redirect('admin');
    }

    public function delete($id) {
        $this->Booking_model->delete($id);
        redirect('admin');
    }
} 