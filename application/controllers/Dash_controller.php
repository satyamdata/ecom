<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dash_controller extends CI_Controller {

    public function index()
    {
        $this->load->model('Dash_model');
        $data['employees'] = $this->Dash_model->getEmployees();
        $this->load->view('dash_view', $data);
    }
}