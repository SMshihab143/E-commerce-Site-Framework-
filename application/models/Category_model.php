<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function insertCategory($data) {
        return $this->db->insert('product_categories', $data);
    }

    public function getAllCategories() {
        return $this->db->get('product_categories')->result();
    }

    public function getCategoryById($id) {
        return $this->db->get_where('product_categories', ['id' => $id])->row();
    }

    
    public function updateCategory($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('product_categories', $data);
    }

    public function deleteCategory($id) {
        $this->db->where('id', $id);
        return $this->db->delete('product_categories');
    }
}
