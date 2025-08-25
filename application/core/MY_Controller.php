<?php

class MY_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function layout($view, $data = array(), $return_type = false) {

         return $this->load->view('Content/app', ['content' => $this->load->view($view, $data, true)], $return_type);

    }

}