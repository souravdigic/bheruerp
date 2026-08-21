<?php

class Add_Brands extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights!=0 && $rights['can_read']==1)
			{
$this->view->render('Add_Brands/index');
			}
			else
			{
				$this->view->render('denied/index');
			}

		
	}
	
	function Brands_Display(){
		$this->model->Brands_Display();
	}

	function Add_Brands(){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
			if($rights!=0 && $rights['can_write']==1)
			{
$this->view->render('Add_Brands/add_brand');
			}
			else
			{
				$this->view->render('denied/index');
			}
		
	}
	
	function Brands_Edit($id){
		$this->view->brands_data_edit = $this->model->brands_data_edit($id);
         
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
			if($rights!=0 && $rights['can_edit']==1)
			{
	$this->view->render('Add_Brands/brand_edit');
			}
			else
			{
				$this->view->render('denied/index');
			}
	
	}

	function Update_Brands($id){
		$data = array();
		$data['id'] = $id;
		$data['brands'] = $_POST['brands'];
		$this->model->Update_Brands($data);
	}

	function Brands_Delete($id){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
			if($rights!=0 && $rights['can_delete']==1)
			{
	      $this->model->Brands_Delete($id);
			}
			else
			{
				$this->view->render('denied/index');
			}
		
	}

	function Add_Brands_Insert(){
		$data = array();
		$data['Brands'] = $_POST['Brands'];
		$this->model->Add_Brands_Insert($data);
	}

// /END //		
}