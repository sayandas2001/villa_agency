<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Feature extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('fixed_feature_model');
        $this->load->model('feature_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library("pagination");
        $this->upload_path = UPLOAD_PATH.'feature_image/';
		$this->load->library(array('upload','form_validation'));
    }

    public function fixed_content()
    {
        $data = array();
        $data['feature_details'] = $this->fixed_feature_model->GetFeatureDetails();
        $this->load->view('admin/feature/fixed_content', $data);
    }

    public function do_edit_featurecontent()
    {
        if ($_SERVER["REQUEST_METHOD"] == 'POST') {
            $id = $this->input->post('content_id');

            $this->form_validation->set_rules('feature_content', 'Feature Content', 'trim|required');

            if ($this->form_validation->run() == FALSE) {
                $msg = validation_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            } else {
                $featureInfo = $this->fixed_feature_model->GetFeatureDetails();
                $filename = $featureInfo->feature_image;

                if (!empty($_FILES['feature_image']['name'])) {
                    $config['upload_path'] = $this->upload_path;
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = '2000000000'; // in KB
                    $config['file_name'] = $_FILES['feature_image']['name'];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('feature_image')) {
                        $uploadData = $this->upload->data();
                        $filename = $uploadData['file_name'];
                    } else {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                }

                $post_data = [
                    'feature_content' => $this->input->post('feature_content'),
                    'feature_image'   => $filename,
                    'updated_at'      => date('Y-m-d H:i:s')
                ];

                $result = $this->fixed_feature_model->edit_home($id, $post_data);

                if ($result) {
                    $this->session->set_flashdata('success_msg', 'Feature image updated successfully.');
                } else {
                    $this->session->set_flashdata('error_msg', 'Update failed.');
                }

                redirect(admin_url() . 'feature/fixed_content', 'refresh');
            }
        }
    }

    public function index()
    {  
        $data['allfeature'] = $this->feature_model->feature_listing(); 
        $this->load->view('admin/feature/feature_list',$data);
    }
 
    function add(){
            if (strtolower($_SERVER["REQUEST_METHOD"]) == 'post'){
                $this->load->library('form_validation');
                $this->form_validation->set_rules('feature_title', 'Title', 'required|trim');
                $this->form_validation->set_rules('feature_description', 'Description', 'required|trim'); 

                if ($this->form_validation->run() == TRUE) {
                    $post_data = array(
                        'feature_title' => $this->input->post('feature_title'),
                        'feature_description' => $this->input->post('feature_description'),
                        'created_at'=>date('Y-m-d H:i:s')
                    );
        
                //print_r($post_data); die;
                    $this->feature_model->feature_add($post_data);
        
                    $msg = 'Feature has been successfully added.';
                    $this->session->set_flashdata('success_msg', $msg);
                    redirect(admin_url() . 'feature', 'refresh');
                } else {
                    $msg = validation_errors();
                    $this->session->set_flashdata('error_msg', $msg);
                    header('Location: ' . $_SERVER['HTTP_REFERER']);
                }
            }
            else {
            $this->load->view('admin/feature/feature_add');
        }
    }

    function update($feature_id){
        $data['featureInfo'] = $this->feature_model->getfeatureInfoById($feature_id);
        $this->load->view('admin/feature/feature_edit',$data);
    }

    public function editfeature()
    {
        $this->load->library('form_validation');
        $feature_id = $this->input->post('id');
        $this->form_validation->set_rules('feature_title', 'Title', 'required|trim');
        $this->form_validation->set_rules('feature_description', 'Description', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $msg = validation_errors();
            $this->session->set_flashdata('error_msg', $msg);
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $post_data = array(
                'feature_title' => $this->input->post('feature_title'),
                'feature_description' => $this->input->post('feature_description'),
                'updated_at'=>date('Y-m-d H:i:s')
            );

            $result = $this->feature_model->editfeature($post_data, $feature_id);

            if ($result == true) {
                $this->session->set_flashdata('success', 'Updated successfully');
            } else {
                $this->session->set_flashdata('error', 'Updation failed');
            }

            redirect(admin_url() . 'feature', 'refresh');
        }
    }
    function delete($feature_id){
        $result = $this->feature_model->delete($feature_id);
        if ($result == true) {  
            $this->session->set_flashdata('success_msg', 'Data has been deleted successfully');
        } else {
            $this->session->set_flashdata('error_msg', 'Something wrong');
        }
        redirect(admin_url() . 'feature', 'refresh');
    } 
}
?>
