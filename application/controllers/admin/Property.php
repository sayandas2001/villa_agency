<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Property extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
         $this->load->model('property_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library("pagination");
        $this->upload_path = UPLOAD_PATH.'property/';
		$this->load->library(array('upload','form_validation'));
    }

    function index(){
        $data['allproperty'] = $this->property_model->property_listing(); 
        $this->load->view('admin/property/property_list',$data);
    }

    function add()
    {
        if (strtolower($_SERVER["REQUEST_METHOD"]) == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('property_type', 'Type', 'required|trim');
            
            if ($this->form_validation->run() == TRUE) {
                $property_image = '';

                if (!empty($_FILES['property_image']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png";
                    $config['max_size']      = '1000000';

                    $this->upload->initialize($config);
                    
                    if (!$this->upload->do_upload('property_image')) {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect(admin_url() . 'property', 'refresh');
                    } else {
                        $image_data = $this->upload->data();
                        $property_image = $image_data['file_name'];
                    }
                }

                $post_data = array(
                    'property_type'=> $this->input->post('property_type'),
                    'property_title' => $this->input->post('property_title'),
                    'property_description' => $this->input->post('property_description'),
                    'property_image' => $property_image,
                    'flat_space' => $this->input->post('flat_space'),
                    'total_rooms' => $this->input->post('total_rooms'),
                    'floor_no' => $this->input->post('floor_no'),
                    'parking_available' => $this->input->post('parking_available'),
                    'payment_type' => $this->input->post('payment_type'),
                    'created_at'=>date('Y-m-d H:i:s')
                );
                //print_r($post_data); die;

                $this->property_model->property_add($post_data);

                $this->session->set_flashdata('success_msg', 'Property has been successfully added.');
                redirect(admin_url() . 'property', 'refresh');
            } else {
                $msg = validation_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $this->load->view('admin/property/property_add');
        }
    }

    function update($property_id){
        $data['propertyInfo'] = $this->property_model->getpropertyInfoById($property_id);
        $this->load->view('admin/property/property_edit',$data);
    }

    function editproperty()
    {
    $this->load->library('form_validation');
    $property_id = $this->input->post('id');
    $this->form_validation->set_rules('property_title', 'Title', 'trim|required');

    if ($this->form_validation->run() == FALSE) {
        $msg = validation_errors();
        $this->session->set_flashdata('error_msg', $msg);
        redirect($_SERVER['HTTP_REFERER']);
    } else {
        // $filename = '';
            $propertyInfo = $this->property_model->getpropertyInfoById($property_id);

           $filename = $propertyInfo->property_image; // <-- keep old image by default

        if ($_FILES['property_image']['name'] != "") {
             
            // Set preference 
            $config['upload_path'] = $this->upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|mp4';
            $config['max_size'] = '90000000'; // max_size in kb 
            $config['file_name'] = $_FILES['property_image']['name'];

            // Load upload library 
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            // File upload
            if ($this->upload->do_upload('property_image')) {
                // Get data about the file
                $uploadData = $this->upload->data();
                $filename = $uploadData['file_name'];
            } else {
                $msg = $this->upload->display_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        $post_data = array(
            'property_type'=> $this->input->post('property_type'),
            'property_title' => $this->input->post('property_title'),
            'property_description' => $this->input->post('property_description'),
            'property_image' => $filename,
            'flat_space' => $this->input->post('flat_space'),
            'total_rooms' => $this->input->post('total_rooms'),
            'floor_no' => $this->input->post('floor_no'),
            'parking_available' => $this->input->post('parking_available'),
            'payment_type' => $this->input->post('payment_type'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $result = $this->property_model->editproperty($post_data, $property_id);

        if ($result == true) {
            $this->session->set_flashdata('success', 'Updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Updation failed');
        }

        redirect(admin_url() . 'property', 'refresh');
    }

    }

    function delete($property_id){
        $result = $this->property_model->delete($property_id);
        if ($result == true) {  
            $this->session->set_flashdata('success_msg', 'Data has been deleted successfully');
        } else {
            $this->session->set_flashdata('error_msg', 'Something wrong');
        }
        redirect(admin_url() . 'property', 'refresh');
    } 
}

?>