<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class File_model extends CI_Model{

    function __construct() {
        $this->tableName = 'files';
    }
    
    /*
     * Fetch files data from the database
     * @param id returns a single record if specified, otherwise all records
     */
    public function getRows($id = ''){
        $this->db->select('id_files,file_name,uploaded_on');
        $this->db->from('files');
        if($id){
            $this->db->where('id_files',$id);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            $this->db->order_by('uploaded_on','desc');
            $query = $this->db->get();
            $result = $query->result_array();
        }
        return !empty($result)?$result:false;
    }
    
  
    public function insert($data = array()){
        $insert = $this->db->insert_batch('files',$data);
        return $insert?true:false;
    }
    
}