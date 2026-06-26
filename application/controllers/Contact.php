<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Contact extends CI_Controller{

     function __construct(){
       parent::__construct();  
       $this->load->model(array('home_model'));
       $this->load->helper('url');
       $this->load->library('email');
  
    }
    function index(){
        $data['contactInfo'] = $this->home_model->GetContactDetails();
        $this->load->view('front/contact',$data);
    }

    public function send(){
       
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

        $result = $this->home_model->send($post_data);

        // MAILTRAP SMTP CONFIG
        $config = array(
            'protocol'     => 'smtp',
            'smtp_host'    => 'sandbox.smtp.mailtrap.io',
            'smtp_port'    => 25, 465, 587 or 2525,
            'smtp_user'    => '22c42e7eb3e0d2',
            'smtp_pass'    => '67e328bc9df272',
            'smtp_timeout' => 30,
            'mailtype'     => 'html',
            'charset'      => 'utf-8',
            'newline'      => "\r\n",
            'crlf'         => "\r\n",
            'wordwrap'     => TRUE
        );
            
        // initialize email

        $this->email->initialize($config);
        $this->email->from($email, $name);
        $this->email->to('sayanmsd2001@gmail.com');
        $this->email->subject($subject);
        $this->email->message($message);
        $this->email->send();

        // Flash message
        if($result > 0){
            $this->session->set_flashdata('success', 'Your message was sent successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }

        // Correct redirect
        redirect('contact');
    }


}

?>