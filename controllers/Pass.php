<?php

class Pass extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
		echo PasswordHash::hash('cloplusteamajeetA');
	}
	
	
}