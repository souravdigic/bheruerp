<?php

class Company extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
Auth::HandleLogin();
	}

	function index() {
		$this->view->Company_Details = $this->model->Company_Details_();
		$this->view->render('Company/index');
	}

	public function Add_Company(){
		$this->view->Company_Details = $this->model->Company_Details_();
		$this->view->render('Company/Add_Company');	
	}
	
	public function Insert_Company(){
		$data = array();
		$data['Company_Name'] = $_POST['Company_Name'];
		$data['TIN_Number'] = $_POST['TIN_Number'];
		$data['CST_Number'] = $_POST['CST_Number'];
		$data['Web_Site'] = $_POST['Web_Site'];
		$data['Email'] = $_POST['Email'];
		$data['Address1'] = $_POST['Address1'];
		$data['Address2'] = $_POST['Address2'];
		$data['Country'] = $_POST['Country'];
		$data['State'] = $_POST['State'];
		$data['City'] = $_POST['City'];
		$data['Mobile_Number'] = $_POST['Mobile_Number'];
		$data['Landline_Number'] = $_POST['Landline_Number'];
		$this->model->Insert_Company($data);
	}

	public function Company_Edit($id){

		$this->view->Company_Details = $this->model->Company_Details($id);
		$this->view->render('Company/Company_Edit');	
	}
	public function Update_Company()
	{
		$data = array();
		$data['id'] = $_POST['id'];
		$data['Company_Name'] = $_POST['Company_Name'];
		$data['TIN_Number'] = $_POST['TIN_Number'];
		$data['CST_Number'] = $_POST['CST_Number'];
		$data['Web_Site'] = $_POST['Web_Site'];
		$data['Email'] = $_POST['Email'];
		$data['Address1'] = $_POST['Address1'];
		$data['Address2'] = $_POST['Address2'];
		$data['Country'] = $_POST['Country'];
		$data['State'] = $_POST['State'];
		$data['City'] = $_POST['City'];
		$data['Mobile_Number'] = $_POST['Mobile_Number'];
		$data['Landline_Number'] = $_POST['Landline_Number'];
		
		$this->model->Update_Company($data);
	}



// /END //		
}