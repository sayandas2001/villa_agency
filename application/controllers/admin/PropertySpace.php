<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class PropertySpace extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
         $this->load->model('Property_space_model'); 
        is_admin_logged_in();
        $this->load->helper(['url', 'form']);
        $this->load->library(['pagination', 'upload', 'form_validation']);
        $this->upload_path = UPLOAD_PATH . 'property_space/';
        $this->load->library(array('upload','form_validation'));

    }

    public function index()
    {
         $data['allspace'] = $this->Property_space_model->get_all_spaces();
        $this->load->view('admin/property_space/space_list',$data);
    }

    function add()
    { 
        if (strtolower($_SERVER["REQUEST_METHOD"]) == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('property_title', 'Title', 'required|trim');
            
            if ($this->form_validation->run() == TRUE) {
                $property_image = '';
                $banner_image = '';

                if (!empty($_FILES['property_image']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png";
                    $config['max_size']      = '2000000';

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
            
                if (!empty($_FILES['banner_image']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png";
                    $config['max_size']      = '2000000';

                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('banner_image')) {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect(admin_url() . 'propertyspace/add', 'refresh');
                    } else {
                        $image_data = $this->upload->data();
                        $banner_image = $image_data['file_name'];
                    }
                }

                $post_data = array(
                    'property_id'      => $this->input->post('property_id'),
                    'property_title' => $this->input->post('property_title'),
                    'property_price' => $this->input->post('property_price'),
                    'property_image' => $property_image,
                    'banner_image'     => $banner_image,
                    'property_address' => $this->input->post('property_address'),
                    'total_bathrooms'=> $this->input->post('total_bathrooms'),
                    'total_area' => $this->input->post('total_area'),
                    'total_bedrooms' => $this->input->post('total_bedrooms'),
                    'total_floor' => $this->input->post('total_floor'),
                    'total_parkings' => $this->input->post('total_parkings'),
                    'property_content' => $this->input->post('property_content'),
                    'created_at'=>date('Y-m-d H:i:s')
                );

                //print_r($post_data); die;

                $this->Property_space_model->space_add($post_data);

                $this->session->set_flashdata('success_msg', 'Property Space has been successfully added.');
                redirect(admin_url() . 'propertyspace', 'refresh');

            } else {
                $msg = validation_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $data['properties'] = $this->Property_space_model->get_all_properties();
            $this->load->view('admin/property_space/space_add',$data);
        }
    }

    function update($property_id){
        $data['properties'] = $this->Property_space_model->get_all_properties(); 
        $data['propertyspaceInfo'] = $this->Property_space_model->getpropertyInfoById($property_id);
        $this->load->view('admin/property_space/space_edit',$data);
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
        $this->load->model('Property_space_model');
        $propertyspaceInfo = $this->Property_space_model->getpropertyInfoById($property_id);

        // keep old images by default
        $property_image = $propertyspaceInfo->property_image;
        $banner_image = $propertyspaceInfo->banner_image;

        //  property_image 
         if (!empty($_FILES['property_image']['name'])) {
            $config['upload_path']   = $this->upload_path;
            $config['allowed_types'] = "jpg|jpeg|gif|png";
            $config['max_size']      = '2000000';
            $config['file_name'] = $_FILES['property_image']['name'];

            $this->load->library('upload', $config);

            $this->upload->initialize($config);

            if ($this->upload->do_upload('property_image')) {
                $uploadData = $this->upload->data();
                $property_image = $uploadData['file_name'];
            } else {
                $msg = $this->upload->display_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        // banner_image 
         if (!empty($_FILES['banner_image']['name'])) {
            $config['upload_path']   = $this->upload_path;
            $config['allowed_types'] = "jpg|jpeg|gif|png";
            $config['max_size']      = '2000000';
            $config['file_name'] = $_FILES['banner_image']['name'];

            $this->load->library('upload', $config);

            // Load upload library 
            $this->upload->initialize($config);
            if ($this->upload->do_upload('banner_image')) {
                $uploadData = $this->upload->data();
                $banner_image = $uploadData['file_name'];
            } else {
                $msg = $this->upload->display_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

    
        $post_data = array(
            'property_id' => $this->input->post('property_id'),
            'property_title' => $this->input->post('property_title'),
            'property_price' => $this->input->post('property_price'),
            'property_image' => $property_image,
            'banner_image' => $banner_image,
            'property_address' => $this->input->post('property_address'),
            'total_bathrooms' => $this->input->post('total_bathrooms'),
            'total_area' => $this->input->post('total_area'),
            'total_bedrooms' => $this->input->post('total_bedrooms'),
            'total_floor' => $this->input->post('total_floor'),
            'total_parkings' => $this->input->post('total_parkings'),
            'property_content' => $this->input->post('property_content'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $result = $this->Property_space_model->editproperty($post_data, $property_id);

        if ($result) {
            $this->session->set_flashdata('success', 'Updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Updation failed');
        }

        redirect(admin_url() . 'propertyspace', 'refresh');
    }
    }

     function delete($property_id){
        $result = $this->Property_space_model->delete($property_id);

        if ($result == true) {  
            $this->session->set_flashdata('success_msg', 'Data has been deleted successfully');
        } else {
            $this->session->set_flashdata('error_msg', 'Something wrong');
        }
        redirect(admin_url() . 'propertyspace', 'refresh');
    } 
    
}
?>
