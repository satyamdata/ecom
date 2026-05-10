<?php
class Dash_model extends CI_Model {

    public function getEmployees()
    {
        return $this->db->get('employees')->result();
    }

}