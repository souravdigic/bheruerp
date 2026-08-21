<?php

class Reports extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

	}

	function index()
	{
		echo "Reports";
	}

	function get_purchase_bill() {

		$this->model->get_purchase_bill($_GET);
	}

	

	


// /END //		
}