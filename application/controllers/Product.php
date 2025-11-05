<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'form_validation'));

        if (!$this->session->userdata('user_id')) {
            // User not logged in, redirect to login page
            redirect('login');
        }
    }

    public function index()
    {
        // $this->data['products']             = $this->Product_model->get_all_products();
        $this->data["subview"]              = "product/index";
        $this->load->view('_layout', $this->data);
    }

    public function create() {
        $this->data['categories'] = $this->Product_model->get_categories();
        $this->data['subview'] = 'product_create';
        $this->load->view('_layout', $this->data);
    }

    public function save()
    {
        $this->form_validation->set_rules('product_code', 'Product Code', 'required');
        $this->form_validation->set_rules('product_name', 'Product Name', 'required');

        if ($this->form_validation->run() == FALSE) 
        {
            $response = [
                'status'  => false,
                'message' => validation_errors()
            ];
        } 
        else 
        {
            // Handle file upload
            $config['upload_path']   = './uploads/products/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;

            $this->load->library('upload', $config);

            $data = $this->input->post();

            // Single product image
            if (!empty($_FILES['product_image']['name'])) {
                if ($this->upload->do_upload('product_image')) {
                    $uploadData = $this->upload->data();
                    $data['product_image'] = $uploadData['file_name'];
                } else {
                    $response = [
                        'status'  => false,
                        'message' => $this->upload->display_errors()
                    ];
                    echo json_encode($response);
                    return;
                }
            }

            // Save to DB
            $this->Product_model->insert_product($data);

            $response = [
                'status'  => true,
                'message' => 'Product saved successfully!',
                'data'    => $data
            ];
        }

        echo json_encode($response);
    }

    

    public function get_products()
    {
        // Get POST data
        $offset  = $this->input->post('offset') ?: 0;
        $length  = $this->input->post('length') ?: 10;
        $keyword = $this->input->post('keyword');

        // Prepare params for model
        $params = [
            'offset'  => $offset,
            'length'  => $length,
            'keyword' => $keyword
        ];

        // Get products
        $products       = $this->Product_model->get_products_listing($params);
        $total_products = $this->Product_model->get_products(); // all products

        $data = [];

        if (!empty($products)) {
            foreach ($products as $product) {
                $row = (array) $product; // convert object to array
                $row['date']        = date('d-M-Y', strtotime($product->created_at));
                $row['manufacture_date'] = date('D M Y', strtotime($product->manufacture_date));
                $row['expiry_date'] = date('D M Y', strtotime($product->expiry_date));
                $data[] = $row;
            }
        }

        $response = [
            'status'         => !empty($data),
            'products'       => $data,
            'counts'         => [], // You can fill this if needed
            'total_counts'   => count($total_products),
            'listing_counts' => count($products),
            'offset'         => $offset,
            'length'         => $length
        ];

        echo json_encode($response);
        exit;
    }


    public function generate_xml($product_id = null) {
        $this->load->model('Product_model');
    
        if($product_id){
            $products = $this->Product_model->get_product_by_id($product_id);
        } else {
            $products = $this->Product_model->get_all_products();
        }
    
        $xml = new SimpleXMLElement('<?xml version="1.0"?><products></products>');
    
        foreach($products as $product){
            $p = $xml->addChild('product');
            $p->addChild('code', $product->product_code);
            $p->addChild('name', $product->product_name);
            $p->addChild('category', $product->category);
            $p->addChild('sub_category', $product->sub_category);
            $p->addChild('origin', $product->origin);
            $p->addChild('manufacture_date', $product->manufacture_date);
            $p->addChild('expiry_date', $product->expiry_date);
            $p->addChild('price', $product->price);
        }
    
        $file_dir = './uploads/xml/';
        if (!is_dir($file_dir)) {
            mkdir($file_dir, 0755, true); // create folder if it doesn't exist
        }
        
        $file_name = $file_dir . 'products_' . time() . '.xml';
        $xml->asXML($file_name);
    
        echo json_encode([
            'status' => true,
            'message' => 'XML generated successfully!',
            'file' => base_url($file_name)
        ]);
    }
    
}
