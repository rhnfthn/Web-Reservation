<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Booking_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        if (!$this->session->userdata('user_id') || $this->session->userdata('role') != 'user') {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['bookings'] = $this->Booking_model->get_by_user($this->session->userdata('user_id'));
        $this->load->view('booking/index', $data);
    }

    public function add() {
        if ($this->input->post()) {
            $this->Booking_model->add([
                'user_id' => $this->session->userdata('user_id'),
                'tanggal_booking' => $this->input->post('tanggal_booking'),
                'keterangan' => $this->input->post('keterangan'),
                'status' => 'pending'
            ]);
            redirect('booking');
        }
        $this->load->view('booking/add');
    }

    public function cancel($id) {
        $booking = $this->Booking_model->get($id);
        if ($booking && $booking->user_id == $this->session->userdata('user_id') && $booking->status == 'pending') {
            $this->Booking_model->update($id, ['status' => 'cancelled']);
        }
        redirect('booking');
    }
} 