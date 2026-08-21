<?php  

class Leads extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
		
		$this->view->render('Leads/index');
	}

	public function Leads_Details_Get_(){
		$this->model->Leads_Details_Get_();
	}

	public function Add_Leads(){
		//$this->view->Company_Details = $this->model->Company_Details_();
		$this->view->render('Leads/Add_Leads');	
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


	
	public function LeadsEdit($id)
	{
		$this->view->LeadsDetails = $this->model->LeadsDetails($id);
		$this->view->render('Leads/LeadsEdit');		
	}
	public function UpdateLeads($id)
	{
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



// /END //		
}