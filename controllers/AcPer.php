<?php

class AcPer extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	public function Items() {
		$this->view->render('AcPer/Items');
	}
	function Get_Item_Info(){
		$term = $_GET['term'];
		$this->model->Get_Item_Info($term);
	}
	
	function Get_Item_(){
		$Get_Item_ = $_GET['Product'];
		$this->model->Get_Item_($Get_Item_);
	}
	
	public function Items_Details(){
		$this->model->Items_Details();
	}
// /END //		
}