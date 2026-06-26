<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Banner_model extends CI_Model
{
    function banner_listing(){
        $this->db->select('*');
        $this->db->from('banner');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
    }

    function banner_add($data){
        if($this->db->insert('banner',$data))
        {
            return $this->db->insert_id();
        }
        else
        {
            return false;
        }
    }

    function getbannerInfoById($banner_id)
    {
        $this->db->select('*');
        $this->db->from('banner');
        $this->db->where('id', $banner_id);
        $query= $this->db->get();
        return $query->row();
    }
    function editbanner($bannerInfo, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('banner', $bannerInfo);
        
        return TRUE;
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete("banner");
        return true;             
    }

}

?>