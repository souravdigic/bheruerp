<?php

class User_rights_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	

	function get_modules(){
		return $this->db->select('SELECT * FROM `mod_name`');
	}

	
	
	function get_emp(){
		return $this->db->select("SELECT * FROM `employee_add` ea LEFT OUTER JOIN `login` l ON ea.`e_a_id` = l.`em_id` AND `ac_type` = 'Employee'");
	}
	
	
function get_user_rights($id){
	
	    	$id=$_GET['user_id'];
		$data =  $this->db->select("SELECT * FROM `user_rights` WHERE `emp_id` = '".$id."'");
		
	    echo json_encode($data); 
	}
	

	function save_user_rights($data) {
		
		if(isset($data['emp_id']))
		{

$emp_id = $data['emp_id'];
		}
		
		$sql = "SELECT * FROM `user_rights` WHERE `emp_id` = '$emp_id'";
		
	
		
	
		$ur = $this->db->SELECT($sql);
	
		$num = count($ur);
		
		
	
	if(isset($data['id']))
		{

$idx = $data['id'];
		}
		if(isset($data['can_write']))
		{

$create = $data['can_write'];
		}
		if(isset($data['emp_id']))
		{

$emp_id = $data['emp_id'];
		}
		if(isset($data['edit']))
		{

$edit = $data['edit'];
		}
		
	if(isset($data['read']))
		{

$read = $data['read'];
		}

if(isset($data['delete']))
		{

$delete = $data['delete'];
		}

if(isset($data['pdf']))
		{

$pdf = $data['pdf'];
		}


	

	if(isset($data['mail']))
		{

$mail = $data['mail'];
		}
	$module_name = $data['module_name'];	
	
	    $cnt = 1; 
		foreach($module_name as $key)
		{
		$module_id = $key;
		if(isset($idx[$cnt]))
		{
        $idy = $idx[$cnt];		
		}
        
		
		if(isset($read[$cnt]))
		{
        $can_read = 1;		
		}
        else
		{
			
		 $can_read = 0;	
		}

		if(isset($create[$cnt]))
		{
        $can_write = 1;		
		}
        else
		{
			
		 $can_write = 0;	
		}
		
		
		if(isset($read[$cnt]))
		{
        $can_read = 1;		
		}
        else
		{
			
		 $can_read = 0;	
		}
		
		
		if(isset($edit[$cnt]))
		{
        $can_edit = 1;		
		}
        else
		{
			
		 $can_edit = 0;	
		}
		
		
		if(isset($delete[$cnt]))
		{
        $can_delete = 1;		
		}
        else
		{
			
		 $can_delete = 0;	
		}
		
		
		if(isset($mail[$cnt]))
		{
        $can_send_email = 1;		
		}
        else
		{
			
		 $can_send_email = 0;	
		}
		
		
		if(isset($pdf[$cnt]))
		{
        $can_view_pdf = 1;		
		}
        else
		{
			
		 $can_view_pdf = 0;	
		}
		
		
		if(isset($emp_id))
		{
        $emp_id = $emp_id;		
		}
        else
		{
			
		 $emp_id = 0;	
		}
		
		
		if(!isset($idx))
		{
        
			
		 $idx = '';	
		}
		
		
		
		
	
		if($num==0)
		{
		$arr = array();
		
		$arr['module_id']= $module_id;
		$arr['can_read']= $can_read;
		$arr['can_write']= $can_write;
		$arr['can_edit']= $can_edit;
		$arr['can_delete']= $can_delete;
		$arr['can_send_email']= $can_send_email;
		$arr['can_view_pdf']= $can_view_pdf;
		$arr['emp_id']= $emp_id;
		
		$keys = array_keys($arr);
		
		$values = array_values($arr);
		
		$abc = '';
		
		$def = '';
		
		foreach($keys as $k)
		{
			
			$abc .= '`'.$k.'`,';
			
			
		}
		
		$abc = chop($abc,",");
		
        foreach($values as $k)
		{
			
			$def .= "'".$k."',";
			
			
		}
		
		$def = chop($def,",");
		
		$sql = "INSERT into `user_rights`(".$abc.")VALUES(".$def.")";
		 
		}
		else
		{
			$arr = array();
		
		$arr['module_id']= $module_id;
		$arr['can_read']= $can_read;
		$arr['can_write']= $can_write;
		$arr['can_edit']= $can_edit;
		$arr['can_delete']= $can_delete;
		$arr['can_send_email']= $can_send_email;
		$arr['can_view_pdf']= $can_view_pdf;
		$arr['emp_id']= $emp_id;
			
			
			$keys = array_keys($arr);
		
		$values = array_values($arr);
		
		$abc = '';
		
		$def = '';
			
		$x = 0;	
		foreach($keys as $k)
		{
			if($k!="id" && $k!="emp_id")
			{
			$abc .= '`'.$keys[$x].'`='.$values[$x].',';
			}
			$x++;
		}
		
		$abc = chop($abc,",");
		
        
		
		$sql = "UPDATE `user_rights` SET ".$abc." WHERE `module_id` ='".$idy."' and `emp_id` ='".$emp_id."'";
	
		}
		
		
		$this->db->query($sql);
		$cnt++;
		}
		
	}
}