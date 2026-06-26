<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Contact extends CI_Controller
{
    public function __construct()
    {
      parent::__construct();
        $this->load->model('fixed_contact_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library("pagination");
        $this->upload_path = UPLOAD_PATH.'contact_image/';
		$this->load->library(array('upload','form_validation'));
    }

    function fixed_contact()
    {
        $data = array();
        $data['contactInfo'] = $this->fixed_contact_model->GetContactDetails();
        $this->load->view('admin/contact/fixed_contact', $data);
    }

    function do_edit()
    {
    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $id = $this->input->post('contact_id');

        $this->form_validation->set_rules('title', 'Title', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $msg = validation_errors();
            $this->session->set_flashdata('error_msg', $msg);
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $contactInfo = $this->fixed_contact_model->GetContactDetails();
            $filename = $contactInfo->image;
            
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048; // 2MB is enough
                $config['file_name'] = time() . '_' . $_FILES['image']['name'];

                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                    $uploadData = $this->upload->data();
                    $filename = $uploadData['file_name'];

                    // delete old image if exists
                    if (!empty($contactInfo->image) && file_exists($this->upload_path . $contactInfo->image)) {
                        unlink($this->upload_path . $contactInfo->image);
                    }
                } else {
                    $msg = $this->upload->display_errors();
                    $this->session->set_flashdata('error_msg', $msg);
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }


            $post_data = array(
                'title' => $this->input->post('title'),
                'image' => $filename,
                'content' => $this->input->post('content'),
                'phone_no' => $this->input->post('phone_no'),
                'email_id' => $this->input->post('email_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            //print_r($post_data); die;

            $result = $this->fixed_contact_model->edit_home($id, $post_data);

            if ($result) {
                $this->session->set_flashdata('success_msg', 'Contact updated successfully.');
            } else {
                $this->session->set_flashdata('error_msg', 'Update failed.');
            }

            redirect(admin_url() . 'contact/fixed_contact', 'refresh');
        }
    }
    }

}

?>