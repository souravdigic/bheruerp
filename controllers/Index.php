<?php

class Index extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

		Auth::HandleLogin();

	}
function test()
{
	$this->model->test();
}
	function index() {

		$this->view->count_customer_and_emp = $this->model->count_customer_and_emp();
		
		$this->view->render('index/index');
	}

	
	
	public function data_display_days_wise(){
		$this->model->data_display_days_wise();
	}

	public function data_display_month_wise(){
		$this->model->data_display_month_wise();
	}

//Area2D
// /END //		
}