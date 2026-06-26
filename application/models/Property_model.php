<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Property_model extends CI_Model
{
    function property_listing(){
        $this->db->select('*');
        $this->db->from('properties');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
    }
     function property_add($data){
        if($this->db->insert('properties',$data))
        {
            return $this->db->insert_id();
        }
        else
        {
            return false;
        }
    }

    function getpropertyInfoById($property_id)
    {
        $this->db->select('*');
        $this->db->from('properties');
        $this->db->where('id', $property_id);
        $query= $this->db->get();
        return $query->row();
    }

    function editproperty($propertyInfo, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('properties', $propertyInfo);
        
        return TRUE;
    }

 function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete("properties");
        return true;             
    }
}

?>