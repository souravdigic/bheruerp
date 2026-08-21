<?php

class account_setting extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
		 Session::set('password_change','');
		 unset($_SESSION['password_change']);
		 $emp_id =  Session::get('user_id');
		
		
			
		
			if($emp_id!=0)
			{
$this->view->render('denied/index');
return false;
			}
		
		
		$this->view->render('account_setting/index');
	}
	
	function change_password() {
           if($_POST['change_password'])
           {
$password=$_POST['L_Password'];
$this->model->change_password($password);
$this->view->render('account_setting/index');
           }
           else
           {

	$this->view->render('denied/index');
return false;
	}
		
		
	}
	
	
	
	
	
	
}