<?php
class Registrations extends MY_Controller {
    
     public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
        $this->load->library('session');
         $this->load->model('User_model');
         $this->load->library('form_validation');
    }

    //for registration form
    public function registration()
    {
        $data = []; 
        $this->layout('Registration/registration_form', $data);
    }





    //insert registration record into database
    public function register()
   {
            $this->load->model('User_model');
            $this->load->library('form_validation');

            $this->form_validation->set_rules('name', 'Name', 'required');

            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_gmail_check|is_unique[users.email]',
                array(
                     'required'    => 'Email is mandatory.',
                     'valid_email' => 'Please enter a valid email address.',
                     
                     ));

            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]',
                   array(
                          'required'   => 'Password cannot be empty.',
                          'min_length' => 'Password must be at least 6 characters long.'
                        ));
              

                    
                   if ($this->form_validation->run() == FALSE) {
                        
                        $this->layout('Registration/registration_form'); 
                       } else {
                        
                           $name     = $this->input->post('name');
                           $email    = $this->input->post('email');
                           $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

                          // Save to database 
                               $data = [
                                  'name'     => $name,
                                  'email'    => $email,
                                  'password' => $password
                                    ];

                                  $this->db->insert('users', $data); 
                                  redirect('Logins/general');
        
                              }
  }  



  // email pattern check function
                      public function gmail_check($email) {
                          if (preg_match('/^[a-z0-9._%+-]+@gmail\.com$/', $email))
                             {
                                  return TRUE;
                             } 
                        else {
                                $this->form_validation->set_message('gmail_check', 'The {field} must be a valid Gmail address (example@gmail.com).');
                                 return FALSE;
                             }
                            }
}