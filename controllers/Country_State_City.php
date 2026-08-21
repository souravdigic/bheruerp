<?php

class Country_State_City extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

	}

	function index() {
		$this->view->render('Country_State_City/index');
	}

	public function countrys_details(){
		$country = $this->model->countrys_details();
		echo json_encode($country);
	}
	
	public function States_details(){
		$state = $this->model->States_details();
		echo json_encode($state);
	}

	public function citys_details(){
		$citys = $this->model->Citys_Details();
		echo json_encode($citys);
	}

	public function States_detailsByID(){
		$con_id = $_POST['con_id'];
		$st = $this->model->States_detailsByID($con_id);
		echo json_encode($st);
	}

	public function Country_Info(){
		$this->view->render('Country_State_City/Country/index');	
	}
	public function State_Info(){
		$this->view->render('Country_State_City/State/index');	
	}
	public function City_Info(){
		$this->view->render('Country_State_City/City/index');	
	}

	public function Country_Add(){
		$this->view->render('Country_State_City/Country/Country_Add');
	}

	public function Insert_Countrys(){
		$data = array();
		$data['Country_Name'] = $_POST['Country_Name'];
		$this->model->Insert_Countrys($data);
	}
	public function Country_Delete($id){
		$this->model->Country_Delete($id);
	}
	public function State_Add(){
		$this->view->render('Country_State_City/State/State_Add');
	}
	public function Insert_State(){
		$data = array();
		$data['Country_Name'] = $_POST['Country_Name'];
		$data['State_Name'] = $_POST['State_Name'];
		$this->model->Insert_State($data);
	}

	public function State_Edit(){
		$this->view->render('Country_State_City/State/State_Edit');
	}
	public function State_Delete($id){
		$this->model->State_Delete($id);
	}
	public function City_Delete($id){
		$this->model->City_Delete($id);
	}
	public function Update_State($id){
		$data = array();
		$data['State_Id'] = $id;
		$data['Country_Name'] = $_POST['Country_Name'];
		$data['State_Name'] = $_POST['State_Name'];
		$this->model->Update_State($data);
	}

	public function City_Add(){
		$this->view->render('Country_State_City/City/City_Add');
	}
	public function City_Insert(){
		$data = array();
		$data['State_Id'] =  $_POST['State_Name'];
		$data['Country_Id'] = $_POST['Country_Name'];
		$data['City_Name'] = $_POST['City_Name'];
		$this->model->City_Insert($data);
	}
	public function City_Update($id){
		$data = array();
		$data['State_Id'] =  $_POST['State_Name'];
		$data['Country_Id'] = $_POST['Country_Name'];
		$data['City_Name'] = $_POST['City_Name'];
		$data['City_Id'] = $id;
		$this->model->City_Update($data);
	}
	public function City_Edit(){
		$this->view->render('Country_State_City/City/City_Edit');
	}
// /END //		
}