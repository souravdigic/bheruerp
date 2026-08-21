<?php

class User_rights extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			
		
			if($emp_id!=0 )
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->mod_name = $this->model->get_modules();
		$this->view->emp = $this->model->get_emp();
		//print_r($this->model->get_emp());exit;
		$this->view->render('user_rights/index');
	}
	
	function save_user_rights() {
		$data = $_POST;
		$this->model->save_user_rights($data);
		$this->index();
	}
	
	
	
	function get_user_rights() {
		/* $emp_id =  Session::get('user_id');
		
		
			
		
			if($emp_id!=0 )
			{
$this->view->render('denied/index');
return false;
			}*/
		$user_id = $_GET['user_id'];
		return $this->model->get_user_rights($user_id);
		
	}
	
	
}