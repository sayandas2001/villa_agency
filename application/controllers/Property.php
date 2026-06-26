<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Property extends CI_Controller{

     function __construct(){
       parent::__construct();  
       $this->load->model(array('home_model'));
       $this->load->helper('url');  
    }
    function index(){
        
        $data['property_types'] = $this->home_model->property_lists(); 
        $data['all_spaces']     = $this->home_model->get_property_spaces();

        //echo "<pre>"; print_r(($data['allproperty'])); die;
        $this->load->view('front/properties',$data);
    }

    function details($id)
    {
        $data['space'] = $this->home_model->get_propertyspace_details($id);
        //echo "<pre>"; print_r(($data['space'])); die;
        $this->load->view('front/property_details', $data);
    }

}

?>