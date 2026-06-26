<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Home_model extends CI_Model
{
    function banner_listing(){
        $this->db->select('*');
        $this->db->from('banner');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
    }

    function GetFeatureContents()
    {
        return $this->db->order_by('id', 'DESC')->limit(1)->get('feature_content')->row(); 
    }

    function feature_listing()
    {
        $this->db->select('*');
        $this->db->from('feature_list');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function property_listing(){
        return $this->db->select('*')
        ->from('properties')
        ->get()
        ->result();
    }

    function property_lists(){
        $this->db->select('property_type');
        $this->db->from('properties');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
    }

    function get_property_spaces(){
        $this->db->select('p.property_type, p.property_title as main_title, 
                        ps.*');
        $this->db->from('property_space ps');
        $this->db->join('properties p', 'p.id = ps.property_id', 'left');
        return $this->db->get()->result();
    }
    
    function get_all_spaces(){
        $this->db->select('*');
        $this->db->from('property_space');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
      }

    function get_propertyspace_details($id){
        $this->db->select('ps.*,p.id as p_id, p.property_type');
        $this->db->from('property_space ps');
        $this->db->join('properties p','p.id = ps.property_id','left');
        $this->db->where('ps.id',$id);
        $query=$this->db->get();
        return $query->row();
    }    

    function GetContactDetails()
    {
        $this->db->select('*');
        $this->db->from('contact');
        $result=$this->db->get();
        return $result->row();
    }

    public function send($data)
    {
        $this->db->insert('contact_form', $data);
        return $this->db->insert_id();  
    }

    public function addcontact($data)
    {
        $this->db->insert('contact_form', $data);
        return $this->db->insert_id();  
    }



}

?>