<?php

class Leads extends Controller {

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
		$this->view->render('Leads/index');
	}

	public function Leads_Details_Get_(){
		$this->model->Leads_Details_Get_();
	}

	public function Leads_Details_Get_ByCom($data){
		$this->model->Leads_Details_Get_ByCom($this->StrReplace($data));
	}

	public function Add_Leads(){
		//$this->view->Company_Details = $this->model->Company_Details_();
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->render('Leads/Add_Leads');	
	}

	public function Leads_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->LeadsDetails = $this->model->LeadsDetails($id);
		$this->view->render('Leads/LeadsEdit');
	}
	
	public function LeadsViews($id){
		$this->model->LeadsViews($id);
	}

	public function Insert_Leads(){
		$data = array();
		$data['QtSentOrNot'] = $_POST['QtSentOrNot'];
		$data['CompanyName'] = trim($_POST['Company_Name']);
		$data['Email'] = trim($_POST['Email']);
		$data['City'] = trim($_POST['City']);
		$data['State'] = trim($_POST['State']);
		$data['PhoneNumber'] = trim($_POST['Phone_Number']);
		$data['Contact_person'] = trim($_POST['Contact_person']);
		$data['Date'] = trim($_POST['Date']);
		$data['Lead_category'] = trim($_POST['Lead_category']);
		$data['Lead_assigned'] = trim($_POST['Lead_assigned']);
		$data['Lead_stage'] = trim($_POST['Lead_stage']);
		$data['Lead_source'] = trim($_POST['Lead_source']);
		$data['Customer_budget'] = trim($_POST['Customer_budget']);
		$data['Action'] = trim($_POST['Action']);
		$data['Prioriry_action'] = trim($_POST['Prioriry_action']);
		$data['Lead_subject'] = trim($_POST['Lead_subject']);
		$data['Lead_details'] = trim($_POST['Lead_details']);
		$data['Approval_status'] = trim($_POST['Approval_status']);
		$data['Lead_status'] = trim($_POST['Lead_status']);
		$data['Remarks'] = trim($_POST['Remarks']);
			
		$this->model->Insert_Leads($data);
	}

	public function UpdateLeads($id){
		$data = array();
		$data['id'] = $id;
		$data['QtSentOrNot'] = $_POST['QtSentOrNot'];
		$data['CompanyName'] = trim($_POST['Company_Name']);
		$data['Email'] = trim($_POST['Email']);
		$data['City'] = trim($_POST['City']);
		$data['State'] = trim($_POST['State']);
		$data['PhoneNumber'] = trim($_POST['Phone_Number']);
		$data['Contact_person'] = trim($_POST['Contact_person']);
		$data['Date'] = trim($_POST['Date']);
		$data['Lead_category'] = trim($_POST['Lead_category']);
		$data['Lead_assigned'] = trim($_POST['Lead_assigned']);
		$data['Lead_stage'] = trim($_POST['Lead_stage']);
		$data['Lead_source'] = trim($_POST['Lead_source']);
		$data['Customer_budget'] = trim($_POST['Customer_budget']);
		$data['Action'] = trim($_POST['Action']);
		$data['Prioriry_action'] = trim($_POST['Prioriry_action']);
		$data['Lead_subject'] = trim($_POST['Lead_subject']);
		$data['Lead_details'] = trim($_POST['Lead_details']);
		$data['Approval_status'] = trim($_POST['Approval_status']);
		$data['Lead_status'] = trim($_POST['Lead_status']);
		$data['Remarks'] = trim($_POST['Remarks']);
			
		$this->model->UpdateLeads($data);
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

	public function StrReplace($input){
    	$output =  preg_replace("~/^'|[^@.,#&()/A-Za-z0-9\s-]|'$/~", "", $input); // lets remove utf-8 special characters except blank spaces
	    return $output; // Results in: Foo Bar Zacarias ASABAD Ferreira
	}
// /END //		
}