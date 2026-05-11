<?php

class Dash_model extends CI_Model {

    public function getEmployees()
    {
        return $this->db->get('employees')->result();
    }

    public function insertEmployee($data)
    {
        return $this->db->insert('employees', $data);
    }

    public function deleteEmployee($id)
    {
        return $this->db->delete('employees', array('id' => $id));
    }

    public function editEmployee($id)
    {
        return $this->db->get_where('employees', array('id' => $id))->row();
    }

    public function updateEmployee($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('employees', $data);
    }
}