<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function get_totals($from, $to) {
        $this->db->select('user_id, servicename, SUM(transamt) as total');
        $this->db->where('req_dt >=', $from . ' 00:00:00');
        $this->db->where('req_dt <=', $to . ' 23:59:59');
        $this->db->where('status', 'SUCCESS');
        $this->db->group_by(array('user_id', 'servicename'));
        return $this->db->get('assdt_service_consumption_table')->result();
    }
}