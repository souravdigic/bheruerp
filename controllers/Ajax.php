
<?php

class Ajax extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();

	}

	function index() {

		$this->view->render('admissions/index');
	}


	public function get_student()
	{
		$data = array();
		
		$data['admission_id'] = $_GET['admission_id'];

		$this->model->get_student($data);
	}


	public function send_teacher()
	{
		$data = array();
		
		$data['eid_ttrowid'] = $_POST['eid_ttrowid'];

		$this->model->send_teacher($data);
	}


	public function resave_period()
	{
		$data = $_POST['data'];

		$this->model->resave_period($data);
	}



	public function remove_teacher()
	{
		$data = array();
		
		$data['id'] = $_POST['id'];

		$this->model->remove_teacher($data);
	}



// /END //		
}



