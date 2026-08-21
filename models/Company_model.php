<?php

class Company_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="1"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	public function Company_Details($id)
	{
		return $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
	}

	public function Company_Details_(){
		return $this->db->select('SELECT * FROM company_details');		
	}
	public function Insert_Company($data){
		if(isset($_FILES["Logo"]))
		{
			$output_dir 	= $_SERVER['DOCUMENT_ROOT']."/bheruerp/public/images/";
			$ImageName      = str_replace(' ','-',strtolower($_FILES['Logo']['name']));
			$ImageType      = $_FILES['Logo']['type']; //"image/png", image/jpeg etc.
		 	
            $ImageExt 		= substr($ImageName, strrpos($ImageName, '.'));
            $ImageExt       = str_replace('.','',$ImageExt);
            $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
            $NewImageName   = $ImageName.'.'.$ImageExt;
			move_uploaded_file($_FILES["Logo"]["tmp_name"],$output_dir. $NewImageName);
			
			$this->db->insert('company_details',array(
				'company_name'		=>	$data['Company_Name'],
				'tin_number'		=>	$data['TIN_Number'],
				'cst_number'		=>	$data['CST_Number'],
				'email'				=>	$data['Email'],
				'state'				=>	$data['State'],
				'address'			=>	$data['Address1'],
				'address2'			=>	$data['Address2'],
				'mobile_number'		=>	$data['Mobile_Number'],
				'landline_number'	=>	$data['Landline_Number'],
				'country'			=>	$data['Country'],
				'city'				=>	$data['City'],
				'logo'				=>	$NewImageName,
				'web_site'			=> 	$data['Web_Site'],
				'pan_number'=>$_POST['pan_number'],
			'gst_number'=>$_POST['gst_number']
			));
			Session::set('Success','Company Successfully Added..');
			header('Location:'.URL.'Company');
			exit();
		}else{
			Session::set('Error','Logo Required..');
			header('Location:'.URL.'Company/Add_Company');
			exit();

		}
	}

	public function Update_Company($data)
	{
		if(!empty($_FILES["Logo"]['name']))
		{
			$output_dir 	= $_SERVER['DOCUMENT_ROOT']."/bheruerp/public/images/";
			$ImageName      = str_replace(' ','-',strtolower($_FILES['Logo']['name']));
			$ImageType      = $_FILES['Logo']['type']; //"image/png", image/jpeg etc.
		 	
            $ImageExt 		= substr($ImageName, strrpos($ImageName, '.'));
            $ImageExt       = str_replace('.','',$ImageExt);
            $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
            $NewImageName   = $ImageName.'.'.$ImageExt;
			move_uploaded_file($_FILES["Logo"]["tmp_name"],$output_dir. $NewImageName);
			
			$postData = array(
				'company_name'		=>	$data['Company_Name'],
				'tin_number'		=>	$data['TIN_Number'],
				'cst_number'		=>	$data['CST_Number'],
				'email'				=>	$data['Email'],
				'state'				=>	$data['State'],
				'address'			=>	$data['Address1'],
				'address2'			=>	$data['Address2'],
				'mobile_number'		=>	$data['Mobile_Number'],
				'landline_number'	=>	$data['Landline_Number'],
				'country'			=>	$data['Country'],
				'city'				=>	$data['City'],
				'logo'				=>	$NewImageName,
				'web_site'			=> 	$data['Web_Site'],
				'pan_number'=>$_POST['pan_number'],
			'gst_number'=>$_POST['gst_number']
			);
		}else{
			$postData = array(
				'company_name'		=>	$data['Company_Name'],
				'tin_number'		=>	$data['TIN_Number'],
				'cst_number'		=>	$data['CST_Number'],
				'email'				=>	$data['Email'],
				'state'				=>	$data['State'],
				'address'			=>	$data['Address1'],
				'address2'			=>	$data['Address2'],
				'mobile_number'		=>	$data['Mobile_Number'],
				'landline_number'	=>	$data['Landline_Number'],
				'country'			=>	$data['Country'],
				'city'				=>	$data['City'],
				'web_site'			=> 	$data['Web_Site'],
				'pan_number'=>$_POST['pan_number'],
			'gst_number'=>$_POST['gst_number']
			);
		}
		

		$this->db->update('company_details', $postData, "`c_d_id` = '{$data['id']}' ");
		
		Session::set('Success','Company Successfully Edit..');
		header('Location:'.URL.'Company');
		exit();
	}
// /END //
}