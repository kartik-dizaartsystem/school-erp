<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grade_model extends CI_Model {

    public function get_all() {
        return $this->db->get('grades')->result_array();
    }

    public function get($id) {
        return $this->db->get_where('grades', ['id' => $id])->row_array();
    }
}