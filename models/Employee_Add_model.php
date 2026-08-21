<?php

class Employee_Add_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	function add_user_activity($module,$details)
	{
		$insert['emp_id']=Session::get('user_id');
		$insert['module']=$module;
		$insert['details']=$details;
		$insert['date_time']=date('Y-m-d H:i:s');
        $this->db->insert("user_activity",$insert);
	}
	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="6"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	public function Company_Details()
	{
		return $this->db->select('SELECT * FROM company_details');
	}
	public function Insert_Items($data)
	{
		$this->db->insert('items',array(
			'item_name'			=>	$data['data_send'][0],
			'item_price'		=>  $data['data_send'][1],
			'item_description'	=>	$data['data_send'][2]
			));

		Session::set('Success' ,'Successfully Added');
		header('Location:'.URL.'Items');
		exit();
		die();
	}
	public function employee_Details(){
		//return $this->db->select('SELECT * FROM items');
		$Query = "SELECT * FROM employee_add ORDER BY first_name ASC";
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = Pagination_Count_Students_List;//Pagination_Count_Students_List
		
		$LastPage = ceil($RowCount/$PerPage);
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;
		

		$Limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;

		
		$sth = $this->db->prepare($Query.$Limit);

		$sth->execute();
		
		$data = $sth->fetchAll();

		
		$json = '[';
		$first = true;

		foreach ($data as $key => $value) {
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"e_a_id":"'.trim($value['e_a_id']).'" , 
				"lastpage":"'.$LastPage.'" , 
				"first_name":"'.trim($value['first_name']).'" , 
				"last_name":"'.trim($value['last_name']).'" , 
				"email":"'.trim($value['send_email_']).'",
				"address":"'.trim($value['address']).'",
				"mobile_number":"'.trim($value['mobile_number']).'",
				"enable_and_disable":"'.trim($value['enable_and_disable']).'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}
	public function Employee_Select($id){
		return $this->db->select('SELECT * FROM employee_add WHERE e_a_id = "'.$id.'" ');	
	}
	
	function employee_enable_and_disable_($id){
		$values = explode('---', $id);
		if($values[0] == 'Disable'){
			$values_change = 'Enable';
		}else if($values[0] == 'Enable'){
			$values_change = 'Disable';
		}
		$sth = $this->db->prepare("UPDATE employee_add SET `enable_and_disable`= '".$values_change."' WHERE  `e_a_id` = :E_A_ID");
		$sth->execute(array(':E_A_ID' => $values[1]));

		$sth_ = $this->db->prepare("UPDATE login SET `enable_and_disable`= '".$values_change."' WHERE `em_id` = :EM_ID");
		$sth_->execute(array(':EM_ID' => $values[1]));

		Session::set('Success','Successfully Changed..');
		header('Location:'.URL.'Employee_Add');
		exit();
	}	

	public function Update_Employee($data){
		$sth = $this->db->prepare("UPDATE employee_add SET `first_name`= '".$data['First_Name']."', last_name= '".$data['Last_Number']."', email= '".$data['Email']."', login_email= '".$data['S_Email']."', address= '".$data['Address']."', mobile_number= '".$data['Mobile_Number']."', login_pass= '".$data['S_Password']."', land_line= '".$data['Land_Line']."', signature= '".$data['Signature']."', send_email_= '".$data['L_Email']."', send_password_= '".$data['L_Password']."' WHERE  `e_a_id` = :E_A_ID");
		$sth->execute(array(':E_A_ID' => $data['id']));
$this->add_user_activity('Employee',"Update Employee ".$data['First_Name']." ".$data['Last_Number']);

		$sth_ = $this->db->prepare("UPDATE login SET `email`= '".$data['L_Email']."', pass = '".PasswordHash::hash($data['L_Password'])."' WHERE `em_id` = :EM_ID");
		$sth_->execute(array(':EM_ID' => $data['id']));

		Session::set('Success','Successfully Update..');
		header('Location:'.URL.'Employee_Add');
		exit();
	}

	public function Employee_Delete($id){

		$emp_info=$this->db->select("select * from employee_add where e_a_id='".$id."'");
		if(count($emp_info)>0)
		{
        $this->add_user_activity('Employee',"Delete Employee ".$emp_info[0]['first_name']." ".$emp_info[0]['last_name']);
		}
		
		$sth = $this->db->prepare("DELETE FROM employee_add WHERE e_a_id = :E_A_ID");
		$sth->execute(array(':E_A_ID' => $id));
$sth1 = $this->db->prepare("DELETE FROM permissions WHERE EmpID = :EmpID");
		$sth1->execute(array(':EmpID' => $id));

		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Employee_Add');
		exit();
	}

	public function Insert_Employee($data)
	{

		$this->db->insert('employee_add',array(
			'first_name'=>$data['First_Name'],
			'last_name'=>$data['Last_Number'],
			'email'=>$data['Email'],
			'login_email'=>$data['S_Email'],
			'address'=>$data['Address'],
			'mobile_number'=>$data['Mobile_Number'],
			'login_pass'=>$data['S_Password'],
			'land_line'=>$data['Land_Line'],
			'signature'=>$data['Signature'],
			'send_email_'=>$data['L_Email'],
			'send_password_'=>$data['L_Password'],
			'enable_and_disable'=>'Enable',
'permissions'=>$data['Permissions']
			));
		$ids = $this->db->lastInsertId();
		$this->add_user_activity('Employee',"Add New Employee ".$data['First_Name']." ".$data['Last_Number']);
if($data['Permissions'] == "Others"){
			$PermissionsChecks = $_POST['PermissionsChecks'];
			foreach ($PermissionsChecks as $PermissionsChecksValue) {
				$this->db->insert('permissions',array(
					'Permissions'=>$PermissionsChecksValue,
					'EmpID'=>$ids
					));
			}
			$ac_type = 'Others';
		}else{
			$ac_type = 'Employee';
		}

		$this->db->insert('login',array(
			'ac_type'=>$ac_type,
			'email'=>$data['L_Email'],
			'pass'=>PasswordHash::hash($data['L_Password']),
			'em_id'=>$ids,
			'enable_and_disable'=>'Enable'
			));

		Session::set('Success','Successfully Add..');
		header('Location:'.URL.'Employee_Add');
		exit();

	}
// /END //
}