<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller{

    function __construct(){
       parent::__construct();  
        $this->load->model(array('home_model'));
        $this->load->helper('url'); 
        $this->load->library('email');
 
    }
    
    public function index()
    {       
        $data['allbanner'] = $this->home_model->banner_listing();
        $data['feature_details'] = $this->home_model->GetFeatureContents();
        $data['allfeature'] = $this->home_model->feature_listing();
        $data['allproperty'] = $this->home_model->property_listing(); 
        $data['allspace'] = $this->home_model->get_all_spaces();
        $data['contactInfo'] = $this->home_model->GetContactDetails();
        //echo "<pre>"; print_r($data['allspace']); die;
        $this->load->view('front/home',$data);
    }

    public function addcontact() 
    {
        $name    = $this->input->post('name');
        $email   = $this->input->post('email');
        $subject = $this->input->post('subject'); 
        $message = $this->input->post('message');

        // save to DB
        $post_data = array(
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message
        );

        $result = $this->home_model->addcontact($post_data);

        // Load Email Library
        $this->load->library('email');

        // MAILTRAP SMTP CONFIG (Plain + Simple)
        $config = array(
            'protocol'     => 'smtp',
            'smtp_host'    => 'sandbox.smtp.mailtrap.io',
            'smtp_port'    => 2525, 
            'smtp_user'    => '22c42e7eb3e0d2',
            'smtp_pass'    => '67e328bc9df272',
            'smtp_crypto'  => 'tls',
            'mailtype'     => 'html',  
            'charset'      => 'utf-8',
            'newline'      => "\r\n",
            'crlf'         => "\r\n",
            'wordwrap'     => TRUE
        );

        $this->email->initialize($config);

        // Email (Plain only)
        $this->email->from($email, $name);  
        $this->email->to('sayanmsd2001@gmail.com');
        $this->email->subject($subject);
        $this->email->message($message);  

        $this->email->send();

        // Flash message
        if ($result > 0) {
            $this->session->set_flashdata('success', 'Your message was sent successfully.');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong.');
        }

        redirect('home');
    }

}

?>
