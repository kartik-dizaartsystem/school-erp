<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subject_model extends CI_Model {

    public function get_all() {
        return $this->db->get('subjects')->result_array();
    }

    public function get($id) {
        return $this->db->get_where('subjects', ['id' => $id])->row_array();
    }
}