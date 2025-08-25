<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends CI_Model {

  public function insert_brands($data)
{
  
    return $this->db->insert('brands', $data);
}
// show brand list
        public function get_all_brands() {
        $query = $this->db->get('brands');
        return $query->result(); 
    }
//single brand
     public function getBrandById($id) {
        return $this->db->get_where('brands', array('id' => $id))->row();
    }

    // Update brand
      public function updateBrand($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('brands', $data);
    }

     // Delete brand
    public function deleteBrand($id) {
        $this->db->where('id', $id);
        return $this->db->delete('brands');
    }

  

}
