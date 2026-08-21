<?php

class Login extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

	}

	function index() {

		$this->view->render('login/index',true);
	}

	public function logout()
	{
		$this->model->add_user_activity("Login","Logged Out");
		Session::destroy();
		header('location:'.URL.'Login');
	}

	public function verify_user(){
		$data = array();
		$data['Account_Type'] = $_POST['Account_Type'];
		$data['email'] = $_POST['email'];
		$data['password'] = $_POST['password'];
		Validator::notnull($data['Account_Type'],'Account Type'); 
		Validator::notnull($data['email'],'Email'); 
		Validator::notnull($data['password'],'Password'); 
		$this->model->verify_user($data);
	}

	public function mail_admin_password()
	{
		$this->model->mail_admin_password();
	}

	


// /END //		
}