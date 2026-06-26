<?php
class Fixed_feature_model extends CI_Model
{
    function __construct() 
	{
		parent::__construct();
		//$this->load->database();		
	}

    public function GetFeatureDetails()
    {
		$this->db->select('*');
		$this->db->from('feature_content');
		$result=$this->db->get();
		//echo $this->db->last_query(); die();
		//return $result->row();
        return $result->row();
    }

    public function edit_home($id,$data)
    {
        if($id !="")
        {
            $this->db->where('id',$id);
            if($this->db->update('feature_content',$data))
            {
                return true;
            }
            else
            {
            return false;
            }
        } else {
            if($this->db->insert('feature_content',$data))
            {
                return true;
            }
            else
            {
            return false;
            }
        }
    }

    function GetFeatureContents()
    {
        return $this->db->order_by('id', 'DESC')->limit(1)->get('feature_content')->row(); 
    }



}
?>