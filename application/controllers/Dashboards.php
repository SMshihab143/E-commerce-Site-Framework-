<?php

class Dashboards extends MY_Controller {


    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $this->load->database();

        $data['new_orders'] = 340;
        $data['new_bonus'] = 66;
        $data['new_users'] = $this->db->count_all('users');
        $data['new_visitors']=38;


        $this->layout('Dashboards/dashboard', $data);
    
        
    }
     

}

