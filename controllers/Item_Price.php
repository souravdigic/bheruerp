<?php

class Item_Price extends Controller {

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
		$this->view->render('Items/item_price');
	}

	function Get_Item_Price(){
		$term = $_GET['term'];
		$this->model->Get_Item_Price($term);
	}
// /END //		
}