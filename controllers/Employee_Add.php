<?php

class Employee_Add extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

	}

	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
		$this->view->render('Employee_Add/index');
	}

	function employee_enable_and_disable_($id){
		
		$this->model->employee_enable_and_disable_($id);
	}

	public function employee_Details(){
		$this->model->employee_Details();
	}

	public function Add_Employee_(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
		$this->view->render('Employee_Add/Add_Employee_');	
	}

	public function Insert_Employee(){
		$data = array();
		$data['First_Name'] = $_POST['First_Name'];
		$data['Last_Number'] = $_POST['Last_Number'];
		$data['Email'] = $_POST['Email'];
		$data['Land_Line'] = $_POST['Land_Line'];
		$data['Address'] = $_POST['Address'];
		$data['Mobile_Number'] = $_POST['Mobile_Number'];
		$data['Signature'] = $_POST['Signature'];
		$data['L_Email'] = $_POST['L_Email'];
		$data['L_Password'] = $_POST['L_Password'];
		$data['S_Email'] = $_POST['S_Email'];
		$data['S_Password'] = $_POST['S_Password'];
$data['Permissions'] = $_POST['Permissions'];
		$this->model->Insert_Employee($data);	
	}
	public function Employee_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Employee_Delete($id);	
	}

	public function Employee_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Employee_Select = $this->model->Employee_Select($id);
		$this->view->render('Employee_Add/Employee_Edit');	
	}
	public function Update_Employee($id){
		$data = array();
		$data['First_Name'] = $_POST['First_Name'];
		$data['Last_Number'] = $_POST['Last_Number'];
		$data['Email'] = $_POST['Email'];
		$data['Land_Line'] = $_POST['Land_Line'];
		$data['Address'] = $_POST['Address'];
		$data['Mobile_Number'] = $_POST['Mobile_Number'];
		$data['Signature'] = $_POST['Signature'];
		$data['L_Email'] = $_POST['L_Email'];
		$data['L_Password'] = $_POST['L_Password'];
		$data['S_Email'] = $_POST['S_Email'];
		$data['S_Password'] = $_POST['S_Password'];
		$data['id'] = $id;
		$this->model->Update_Employee($data);
	}

// /END //		
}