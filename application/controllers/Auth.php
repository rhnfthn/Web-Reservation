<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    public function login() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $user = $this->User_model->get_by_username($username);
            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata(['user_id' => $user->id, 'role' => $user->role, 'username' => $user->username]);
                if ($user->role == 'admin') {
                    redirect('admin');
                } else {
                    redirect('booking');
                }
            } else {
                $data['error'] = 'Username atau password salah';
            }
        }
        $this->load->view('auth/login', isset($data) ? $data : NULL);
    }

    public function register() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            $this->User_model->register($username, $password);
            redirect('auth/login');
        }
        $this->load->view('auth/register');
    }

    public function register_admin() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            $this->User_model->register_admin($username, $password);
            redirect('auth/login');
        }
        $this->load->view('auth/register_admin');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
} 