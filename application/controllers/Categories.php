<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation','session']);
        $this->load->database();
        $this->load->model('Category_model');
    }

    public function create() {
        $this->layout('Categories/category_form');
    }

    public function store() {
        $this->form_validation->set_rules('name', 'Category Name', 'required');
        $this->form_validation->set_rules('code', 'Category Code', 'required|is_unique[product_categories.code]');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->layout('Categories/category_form');
        } else {
            $data = [
                'name'   => $this->input->post('name'),
                'code'   => $this->input->post('code'),
                'status' => $this->input->post('status'),
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $this->Category_model->insertCategory($data);
            $this->session->set_flashdata('success', 'Category added successfully!');
            redirect('Categories/index');
        }
    }

    public function index() {
        $data['product_categories'] = $this->Category_model->getAllCategories();
        $this->layout('Categories/category_list', $data);
    }

    public function view($id) {
        $category = $this->Category_model->getCategoryById($id);
        if (!$category) show_404();

        $data['product_categories'] = $category;
        $this->layout('Categories/category_view', $data);
    }

    public function edit($id) {
        $category = $this->Category_model->getCategoryById($id);
        if (!$category) {
            $this->session->set_flashdata('error', 'Category not found.');
            redirect('Categories/index');
        }
        $data['product_categories'] = $category;
        $this->layout('Categories/category_edit', $data);
    }

    public function update($id) {
        $this->form_validation->set_rules('name', 'Category Name', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['product_categories'] = $this->Category_model->getCategoryById($id);
            $this->layout('Categories/category_edit', $data);
        } else {
            $updateData = [
                'name'   => $this->input->post('name'),
                'code'   => $this->input->post('code'),
                'status' => $this->input->post('status'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $this->Category_model->updateCategory($id, $updateData);
            $this->session->set_flashdata('success', 'Category updated successfully!');
            redirect('Categories/index');
        }
    }

    public function delete($id) {
        $this->Category_model->deleteCategory($id);
        $this->session->set_flashdata('success', 'Category deleted successfully!');
        redirect('Categories/index');
    }
}
