<?php
class Fixed_contact_model extends CI_Model
{
    function __construct() 
	{
		parent::__construct();	
	}

    public function GetContactDetails()
    {
		$this->db->select('*');
		$this->db->from('contact');
		$result=$this->db->get();
        return $result->row();
    }

    public function edit_home($id,$data)
    {
        if($id !="")
        {
            $this->db->where('id',$id);
            if($this->db->update('contact',$data))
            {
                return true;
            }
            else
            {
            return false;
            }
        } else {
            if($this->db->insert('contact',$data))
            {
                return true;
            }
            else
            {
            return false;
            }
        }
    }

}
?>