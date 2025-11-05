<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_list extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'form_validation'));

    }

    public function product_list()
    {
        $this->data['products']             = $this->Product_model->get_all_products();
        $this->load->view('product/product_list',$this->data);
    }

    public function product_list_view() 
    {
        $file_name      = $this->input->get('file');
        $all_products   = $this->Product_model->get_all_products();
        $products       = array();

        if (!empty($all_products)) 
        {
            foreach ($all_products as $all_product) 
            {
                $products[$all_product->product_name] = $all_product;
            }
        }

        $data['product']    = !empty($products) ? (isset($products[$file_name]) ? $products[$file_name] : $all_products[0]) : [];
        $data['products']   = $all_products;
        $data['file_name']  = $file_name;
        // Load view
        $this->load->view('product/multiple_product', $data);
    }
    
}
