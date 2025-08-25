<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    protected $table = 'products';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all products
public function get_all_products() {
        $this->db->select('p.*, b.brand_name, c.name as category_name');
        $this->db->from('products p');
        $this->db->join('brands b', 'b.id = p.brand_id', 'left');
        $this->db->join('product_categories c', 'c.id = p.category_id', 'left'); // updated column
        $this->db->order_by('p.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }


    
// Get single product by ID
public function get_product($id) {
        $this->db->select('p.*, b.brand_name, c.name as category_name');
        $this->db->from('products p');
        $this->db->join('brands b', 'b.id = p.brand_id', 'left');
        $this->db->join('product_categories c', 'c.id = p.category_id', 'left'); // updated column
        $this->db->where('p.id', $id);
        $query = $this->db->get();
        return $query->row();
    }



    // Insert new product
    public function insert_product($data) {
        return $this->db->insert($this->table, $data);
    }

    // Update existing product
    public function update_product($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // Delete product
    public function delete_product($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function get_filtered_products($category_id = null, $brand_id = null)
   {
     $this->db->select('p.*, b.brand_name, c.name as category_name'); 
     $this->db->from('products p');
     $this->db->join('brands b', 'p.brand_id = b.id', 'left');
     $this->db->join('product_categories c', 'p.category_id = c.id', 'left'); 

      if (!empty($category_id)) {
        $this->db->where('p.category_id', $category_id);
      }
      if (!empty($brand_id)) {
        $this->db->where('p.brand_id', $brand_id);
      }

      return $this->db->get()->result();
   }


}
