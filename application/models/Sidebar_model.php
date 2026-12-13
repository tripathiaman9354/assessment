<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sidebar_model extends CI_Model {

    public function get_tabs($parent_id) {
        $this->db->where('parent_id', $parent_id);
        $this->db->where('is_active', 1);
        $this->db->order_by('tab_order', 'ASC');
        return $this->db->get('assdt_sidebar')->result();
    }

    public function get_menu() {
        $tabs = $this->get_tabs(0);

        foreach ($tabs as $tab) {
            $tab->sub_tabs = $this->get_tabs($tab->sidebar_id);
        }

        return $tabs;
    }
}