<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library(['form_validation','session','upload']);
        $this->load->model(['Product_model','Brand_model','Category_model']);
    }

    // Show all products
    public function index() {
         $category_id = $this->input->get('category_id');
         $brand_id = $this->input->get('brand_id');
        $data['products'] = $this->Product_model->get_all_products();
        $data['categories'] = $this->Category_model->getAllCategories();
        $data['brands'] = $this->Brand_model->get_all_brands();
        $data['products'] = $this->Product_model->get_filtered_products($category_id, $brand_id);
        $this->layout('Products/product_list', $data);
    }

    // Show create form
    public function create() {
        

        $data['brands'] = $this->Brand_model->get_all_brands();
        $data['categories'] = $this->Category_model->getAllCategories();
        $this->layout('Products/products_form', $data);
    }

    // Store new product
public function store() {
    $this->form_validation->set_rules('product_name', 'Product Name', 'required');
    $this->form_validation->set_rules('product_code', 'Product Model', 'required');
    $this->form_validation->set_rules('brand_id', 'Brand', 'required');
    $this->form_validation->set_rules('category_id', 'Category', 'required');
    $this->form_validation->set_rules('price', 'Price', 'required|numeric');

    if ($this->form_validation->run() == FALSE) {
        $this->create(); 
    } else {
        $sizes = $this->input->post('sizes') ? json_encode($this->input->post('sizes')) : '';
        $colors = $this->input->post('colors') ? json_encode($this->input->post('colors')) : '';

        $data = [
            'product_name'       => $this->input->post('product_name'),
            'product_code'      => $this->input->post('product_code'),
            'brand_id'           => $this->input->post('brand_id'),
            'category_id'        => $this->input->post('category_id'),
            'description'        => $this->input->post('description'),
            'price'              => $this->input->post('price'),
            'sizes'              => $sizes,
            'colors'             => $colors,
            'status'             => $this->input->post('status'),
            'created_at'         => date('Y-m-d H:i:s')
        ];

        // Handle file upload
        if (!empty($_FILES['product_image']['name'])) {
            $config['upload_path']   = './uploads/products/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('product_image')) {
                $uploadData = $this->upload->data();
                $data['product_image'] = $uploadData['file_name'];
            } else {
                // Debug if upload fails
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Products/create');
            }
        }

        $this->product_code->insert_product($data);
        $this->session->set_flashdata('success', 'Product added successfully!');
        redirect('Products');
    }
}
    // View single product
    public function view($id) {
    $this->db->select('p.*, b.brand_name, c.name as category_name');
    $this->db->from('products p');
    $this->db->join('brands b', 'b.id = p.brand_id', 'left');
    $this->db->join('product_categories c', 'c.id = p.category_id', 'left');
    $this->db->where('p.id', $id);
    $query = $this->db->get();

    $data['product'] = $query->row(); // single product

    if (!$data['product']) {
        show_404(); 
    }

    $this->layout('Products/product_view', $data);
}


    // Show edit form
    public function edit($id) {
        $data['product'] = $this->product_code->get_product($id);
        if (!$data['product']) {
            $this->session->set_flashdata('error', 'Product not found.');
            redirect('Products');
        }
        $data['brands'] = $this->Brand_model->get_all_brands();
        $data['categories'] = $this->Category_model->getAllCategories();
        $this->layout('Products/product_edit', $data);
    }

    // Update product
public function update($id) {
    $this->form_validation->set_rules('product_name', 'Product Name', 'required');
    $this->form_validation->set_rules('product_code', 'Product Model', 'required');
    $this->form_validation->set_rules('brand_id', 'Brand', 'required');
    $this->form_validation->set_rules('category_id', 'Category', 'required');
    $this->form_validation->set_rules('price', 'Price', 'required|numeric');

    if ($this->form_validation->run() == FALSE) {
        $this->edit($id);
    } else {
        $sizes = $this->input->post('sizes') ? json_encode($this->input->post('sizes')) : '';
        $colors = $this->input->post('colors') ? json_encode($this->input->post('colors')) : '';

        $updateData = [
            'product_name'       => $this->input->post('product_name'),
            'product_code'      => $this->input->post('product_code'),
            'brand_id'           => $this->input->post('brand_id'),
            'category_id'        => $this->input->post('category_id'),
            'description'        => $this->input->post('description'),
            'price'              => $this->input->post('price'),
            'sizes'              => $sizes,
            'colors'             => $colors,
            'status'             => $this->input->post('status'),
            'updated_at'         => date('Y-m-d H:i:s')
        ];

        // Handle image update
        if (!empty($_FILES['product_image']['name'])) {
            $config['upload_path']   = './uploads/products/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('product_image')) {
                $uploadData = $this->upload->data();
                $updateData['product_image'] = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Products/edit/'.$id);
            }
        }

        $this->product_code->update_product($id, $updateData);
        $this->session->set_flashdata('success', 'Product updated successfully!');
        redirect('Products/index');
    }
}
    // Delete product
    public function delete($id) {
        $this->product_code->delete_product($id);
        $this->session->set_flashdata('success', 'Product deleted successfully!');
        redirect('Products');
    }
}
