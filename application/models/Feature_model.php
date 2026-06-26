<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Feature_model extends CI_Model
{
    public function feature_listing()
    {
        $this->db->select('*');
        $this->db->from('feature_list');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }
 function feature_add($data)
    {
        if($this->db->insert('feature_list',$data))
        {
            return $this->db->insert_id();
        }
        else
        {
            return false;
        }
    }

 function getfeatureInfoById($feature_id)
    {
        $this->db->select('*');
        $this->db->from('feature_list');
        $this->db->where('id', $feature_id);
        $query= $this->db->get();
        return $query->row();
    }

  function editfeature($featureInfo, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('feature_list', $featureInfo);
        
        return TRUE;
    }

 function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete("feature_list");
        return true;             
    }

}



?>    