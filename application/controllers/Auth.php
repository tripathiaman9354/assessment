<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            redirect('Dashboard.php');
        }
        $this->load->view('auth/login');
    }

    public function login_submit() {
        $response = array();

        $this->form_validation->set_rules('Email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('Password', 'Password', 'required|min_length[8]');

        if ($this->form_validation->run() == FALSE) {
            $response['status'] = false;
            $response['message'] = strip_tags(validation_errors(' ', ' '));
        } else {
            $email = $this->input->post('Email');
            $password = $this->input->post('Password');

            $user = $this->User_model->get_by_email($email);

            if (!$user) {
                $response['status'] = false;
                $response['message'] = 'Invalid email or password.';
            } else if ($user->password != md5($password)) {
                $response['status'] = false;
                $response['message'] = 'Invalid email or password.';
            } else if ($user->is_active == 'BLOCKED') {
                $response['status'] = false;
                $response['message'] = 'Your account is blocked.';
            } else {
                $this->session->set_userdata('user_id', $user->id);

                $this->User_model->update_last_login($user->id, $this->input->ip_address());

                $response['status'] = true;
                $response['redirect'] = site_url('Dashboard.php');
            }
        }

        echo json_encode($response);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}