 <?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Property_Space_model extends CI_Model
{
 
    function space_add($data){
            if($this->db->insert('property_space',$data))
            {
                return $this->db->insert_id();
            }
            else
            {
                return false;
            }
      }

    function get_all_properties(){
        $this->db->select('id, property_type');
        $this->db->from('properties');
        $this->db->order_by('property_type');
        $query = $this->db->get();
        return $query->result();

      }
    // function get_all_spaces(){
    //     $this->db->select('*');
    //     $this->db->from('property_space');
    //     $query=$this->db->get();
    //     $result = $query->result();
    //     return $result;
    //   }
      function get_all_spaces()
      {
          $this->db->select('ps.*, p.property_type');
          $this->db->from('property_space ps');
          $this->db->join('properties p', 'p.id = ps.property_id', 'left');
          $query = $this->db->get();
          return $query->result();
      }

    
    function getpropertyInfoById($property_id)
    {
        $this->db->select('*');
        $this->db->from('property_space');
        $this->db->where('id', $property_id);
        $query= $this->db->get();
        return $query->row();
      }

    function editproperty($propertyspaceInfo, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('property_space', $propertyspaceInfo);
        
        return TRUE;
      }  
    function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete("property_space");
        return true;             
    }  
}
?>    