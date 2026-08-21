<?php

class Quotation_Print extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

		Auth::HandleLogin();

	}

	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Quotation_Details = $this->model->Quotation_Details();
		$this->view->render('Quotation_Print/index');
	}

//Area2D
// /END //		
}