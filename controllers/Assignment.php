<?php

class Assignment extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

		Auth::HandleLogin();

	}

	function index() {		
		$this->view->Employee_Select = $this->model->Employee_Select();
		$this->view->render('Assignment/index');
	}

	function data_display_employee_wise(){
		$this->model->data_display_employee_wise($_GET['value_']);
	}

	function data_display_employee_and_date_wise(){

		$this->model->data_display_employee_and_date_wise($_GET['Assign_To_Employee'],$_GET['Start_Date'],$_GET['End_Date']);
	}

	function qt_assign_to(){
		$data = array();
		$data['qt_id'] = $_GET['qt_id'];
		$data['em_email'] = $_GET['em_email'];
		$this->model->qt_assign_to($data);
	}

	function assign_to_em_data(){
		$data = array();
		$data['Made_By'] =	$_GET['Made_By']; 
		$data['Assign_To'] =	$_GET['Assign_To']; 
		$data['Start_Date'] =	$_GET['Start_Date']; 
		$data['End_Date'] =	$_GET['End_Date']; 
		$this->model->assign_to_em_data($data);
	}

//Area2D
// /END //		
}