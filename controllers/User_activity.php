<?php

class User_activity extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			
		
			/*if($emp_id!=-1 && $emp_id!=-2 && $emp_id!=-3)
			{
$this->view->render('denied/index');
return false;
			}*/

		$this->view->render('user_activity/index');
	}
	

	
	
	function Activity_Details() {

      $this->model->Activity_Details();
		
	}
	
	
}