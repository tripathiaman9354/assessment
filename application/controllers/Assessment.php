<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assessment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Sidebar_model');

        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function qone() {
        $this->show_page('Question 1');
    }

    public function qtwo() {
        $this->show_page('Question 2');
    }

    public function qthree() {
        $this->show_page('Question 3');
    }

    private function show_page($title) {
        $data['user'] = $this->User_model->get_by_id($this->session->userdata('user_id'));
        $data['menu'] = $this->Sidebar_model->get_menu();
        $data['title'] = $title;

        $this->load->view('page', $data);
    }
}