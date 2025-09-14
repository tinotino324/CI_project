<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mycontroller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); // Load URL helper
        $this->load->model('Product_model');

        $this->load->library(array('session', 'form_validation', 'email'));

        if (!$this->session->userdata('user_id')) {
            // User not logged in, redirect to login page
            redirect('login');
        }
    }

    public function index()
    {
        // echo "<pre>";print_r($this->session->all_userdata());die;
        $all_product = $this->Product_model->get_all_products();
        $this->data['total_products']     = !empty($all_product) ? count($all_product) : 0;
        $this->data["subview"]            = "dashboard"; // view file name without .php
        $this->load->view('_layout', $this->data);
    }

}
