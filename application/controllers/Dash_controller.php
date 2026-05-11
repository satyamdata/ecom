<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dash_controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Dash_model');
    }

    public function index()
    {
        $data['employees'] = $this->Dash_model->getEmployees();

        $this->load->view('dash_view', $data);
    }

    public function addEmployee()
    {
        $data = array(
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'department' => $this->input->post('department'),
            'salary' => $this->input->post('salary')
        );

        $this->Dash_model->insertEmployee($data);

        redirect('Dash_controller');
    }

    public function deleteEmployee($id)
    {
        $this->Dash_model->deleteEmployee($id);

        redirect('Dash_controller');
    }

    // Show edit form
    public function editEmployee($id)
    {
        $data['employee'] = $this->Dash_model->editEmployee($id);

        $this->load->view('edit_view', $data);
    }

    // Update employee
    public function updateEmployee()
    {
        $id = $this->input->post('id');

        $data = array(
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'department' => $this->input->post('department'),
            'salary' => $this->input->post('salary')
        );

        $this->db->where('id', $id);
        $this->db->update('employees', $data);

        redirect('Dash_controller');
    }
}