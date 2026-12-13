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
        $this->load->model('Report_model');

        $from = $this->input->get('from');
        $to = $this->input->get('to');

        if ($from == '') {
            $from = '2020-07-01';
            $to = '2020-09-24';
        }

        $rows = $this->Report_model->get_totals($from, $to);

        $services = array();
        $report = array();

        foreach ($rows as $row) {
            if (!in_array($row->servicename, $services)) {
                $services[] = $row->servicename;
            }
            $report[$row->user_id][$row->servicename] = $row->total;
        }
        $data['user'] = $this->User_model->get_by_id($this->session->userdata('user_id'));
        $data['menu'] = $this->Sidebar_model->get_menu();
        $data['from'] = $from;
        $data['to'] = $to;
        $data['services'] = $services;
        $data['report'] = $report;

        $this->load->view('report', $data);
      }

    private function show_page($title) {
        $data['user'] = $this->User_model->get_by_id($this->session->userdata('user_id'));
        $data['menu'] = $this->Sidebar_model->get_menu();
        $data['title'] = $title;

        $this->load->view('page', $data);
    }
}