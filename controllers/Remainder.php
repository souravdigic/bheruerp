<?php

class Remainder extends Controller {

function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function quotation() {
        $emp_id =  Session::get('user_id');
		
		
			/*$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}*/


		$this->view->render('Remainder/quotation');
	}

	function invoice() {
        $emp_id =  Session::get('user_id');
		
		
			/*$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}*/


		$this->view->render('Remainder/invoice');
	}

	public function Quotation_Details(){
		$this->model->Quotation_Details();
	}

		public function Get_Quotation_(){
		$Get_ = $_GET['Company'];
		$this->model->Get_Quotation_($Get_);
	}

		public function Invoice_Details(){
		$this->model->Invoice_Details();
	}

		public function Get_Invoice_(){
		$Get_ = $_GET['Company'];
		$this->model->Get_Invoice_($Get_);
	}



}