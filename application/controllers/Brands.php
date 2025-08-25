<?php

class Brands extends MY_Controller {

  


    public function __construct() {
        parent::__construct();
         $this->load->library('form_validation','session');
        $this->load->database();
        $this->load->model('Brand_model');
    }

    public function create() {
        
     $this->layout('Brand/brand_form');
           
    }


    public function store() {
        // Form Validation Rules
        $this->form_validation->set_rules('brand_name', 'Brand Name', 'required');
        $this->form_validation->set_rules('brand_code', 'Brand Code', 'required|is_unique[brands.brand_code]');
        $this->form_validation->set_rules('email', 'Official Email Address', 'required|valid_email|is_unique[brands.email]');
        $this->form_validation->set_rules('address', 'Address', 'required');
        $this->form_validation->set_rules('telephone', 'Telephone','required');
        $this->form_validation->set_rules('phone', 'Phone','required');
        $this->form_validation->set_rules('established_at', 'Established At', 'required|numeric|greater_than[1800]|less_than[2025]');

        if ($this->form_validation->run() == FALSE) {
            $this->layout('Brand/brand_form'); // reload with errors
        } else {
            // Insert into database
            $data = array(
                'brand_name'     => $this->input->post('brand_name'),
                'brand_code'     => $this->input->post('brand_code'),
                'email'          => $this->input->post('email'),
                'address'        => $this->input->post('address'),
                'country_code'   => $this->input->post('country_code'),
                'phone'          => $this->input->post('phone'),
                'telephone'      => $this->input->post('telephone'),
                'established_at' => $this->input->post('established_at'),
                'status        ' => $this->input->post('status'),
            );

            $this->db->insert('brands', $data);

            $this->session->set_flashdata('success', 'Brand registered successfully!');
            redirect('Brands/index');
        }
    }

    public function index() {
        // Fetch all brands
        $data['brands'] = $this->Brand_model->get_all_brands();

        // Load view with data
        $this->layout('Brand/brand_list', $data);
    }

    public function view($id)
  {
    $this->load->model('Brand_model');
    $brand = $this->Brand_model->getBrandById($id);

    if (!$brand) {
        show_404(); // if no record found
    }

    $data['brand'] = $brand; 
    $this->layout('brand/brand_view', $data);
  }


    // Edit brand
    public function edit($id)
{
    $brand = $this->Brand_model->getBrandById($id);
    if (!$brand) {
        $this->session->set_flashdata('error', 'Brand not found.');
        redirect('Brands/index');
    }
    $data['brand'] = $brand; 
    $this->layout('Brand/brand_edit', $data);
}

    // Update brand
    public function update($id) {
        // Validation rules
         $this->form_validation->set_rules('brand_name', 'Brand Name', 'required');
        // $this->form_validation->set_rules('brand_code', 'Brand Code', 'required|is_unique[brands.brand_code]');
        // $this->form_validation->set_rules('email', 'Official Email Address', 'required|valid_email|is_unique[brands.email]');
        $this->form_validation->set_rules('address', 'Address', 'required');
        $this->form_validation->set_rules('telephone', 'Telephone', 'required');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('established_at', 'Established At', 'required|numeric|greater_than[1800]|less_than[2025]');
        $this->form_validation->set_rules('country_code', 'Country Code', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['brand'] = $this->Brand_model->getBrandById($id);
            $this->layout('Brand/brand_edit', $data);
        } else {
            $updateData = array(
                'brand_name'     => $this->input->post('brand_name'),
                'brand_code'     => $this->input->post('brand_code'),
                'email'          => $this->input->post('email'),
                'status'         => $this->input->post('status'),
                'address'        => $this->input->post('address'),
                'phone'          => $this->input->post('phone'),
                'country_code'   => $this->input->post('country_code'),
                'telephone'      => $this->input->post('telephone'),
                'established_at' => $this->input->post('established_at'),
                'updated_at'     => date('Y-m-d H:i:s'), 
                
            );

            $this->Brand_model->updateBrand($id, $updateData);
            $this->session->set_flashdata('success', 'Brand updated successfully!');
            redirect('Brands/index');
        }
    }

    // Delete brand
    public function delete($id) {
        $this->Brand_model->deleteBrand($id);
        $this->session->set_flashdata('success', 'Brand deleted successfully!');
        redirect('Brands/index');
    }


     
}
     



