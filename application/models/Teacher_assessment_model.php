<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher_model extends CI_Model {

    public function get_all() {
        return $this->db->get('teachers')->result_array();
    }

    public function get($id) {
        return $this->db->get_where('teachers', ['id' => $id])->row_array();
    }
}