<?php

class Quotation_Reports extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

	}

	function index() {
		$this->view->render('Quotation_Reports/index');
	}

	public function Employee_Wise_Reports(){
		$this->view->Employees_Display = $this->model->Employees_Display();
		$this->view->render('Quotation_Reports/Employee_Wise_Reports');	
	}

	function data_display_employee_wise(){

		$this->model->data_display_employee_wise($_GET['value_']);
	}

	function data_display_employee_days_wise(){
		$data = array();
		$data['Em_Name'] = $_GET['em_name'];
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$this->model->data_display_employee_days_wise($data);
	}
	function Employee_Days_Wise_Reports(){
		$this->view->Employees_Display = $this->model->Employees_Display();
		$this->view->render('Quotation_Reports/Employee_Days_Wise_Reports');	
	}
	
	public function Employee_Month_Wise_Reports(){
		$this->view->Employees_Display = $this->model->Employees_Display();
		$this->view->render('Quotation_Reports/Employee_Month_Wise_Reports');	
	
	}
	function data_display_employee_month_wise(){
		$data = array();
		$data['Em_Name'] = $_GET['em_name'];
		$data['Month'] = $_GET['Month'];
		$this->model->data_display_employee_month_wise($data);
	}
	public function Employee_Customer_Wise_Reports(){
		$this->view->Employees_Display = $this->model->Employees_Display();
		$this->view->render('Quotation_Reports/Employee_Customer_Wise_Reports');	
	}

	function data_display_employee_cotm_wise(){
		$data = array();
		$data['Em_Name'] = $_GET['em_name'];
		$data['Company'] = $_GET['Company'];
		$this->model->data_display_employee_cotm_wise($data);
	}
	
	public function Customer_Wise_Reports(){
		$this->view->render('Quotation_Reports/Customer_Wise_Reports');	
	}

	function data_display_cotm_repo(){
		$data = array();
		$data['Company'] = $_GET['Company'];
		$this->model->data_display_cotm_repo($data);
	}
	function Customer_Days_Wise_Reports(){
		$this->view->render('Quotation_Reports/Customer_Days_Wise_Reports');	
	}
	function data_display_cotm_days_repo(){
		$data = array();
		$data['Company'] = $_GET['Company'];
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$this->model->data_display_cotm_days_repo($data);
	}
	function Customer_Month_Wise_Reports(){
		$this->view->render('Quotation_Reports/Customer_Month_Wise_Reports');	
	}
	function data_display_cotm_month_repo(){
		$data = array();
		$data['Company'] = $_GET['Company'];
		$data['Month'] = $_GET['Month'];
		$this->model->data_display_cotm_month_repo($data);
	}

	function Total_Day_Wise_Reports(){
		$this->view->render('Quotation_Reports/Total_Day_Wise_Reports');	
	}
	function data_display_total_days_repo(){
		$data = array();
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$this->model->data_display_total_days_repo($data);
	}
	function Total_Month_Wise_Reports(){
		$this->view->render('Quotation_Reports/Total_Month_Wise_Reports');	
	}
	function data_display_total_month_repo(){
		$data = array();
		$data['Month'] = $_GET['Month'];
		$this->model->data_display_total_month_repo($data);
	}
	function Status_Wise_Email_Reports(){
		$this->view->render('Quotation_Reports/Employee_Wise_Email_Reports');	
	}
	function data_display_email_type_repo(){
		$data = array();
		$data['value'] = $_GET['value'];
		$this->model->data_display_email_type_repo($data);
	}

	function Days_Wise_Email_Reports(){
		$this->view->render('Quotation_Reports/Days_Wise_Email_Reports');
	}

	function data_display_email_days_wise_repo(){
		$data = array();
		$data['Type'] = $_GET['Type'];
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$this->model->data_display_email_days_wise_repo($data);
	}
	
	function Month_Wise_Email_Reports(){
		$this->view->render('Quotation_Reports/Month_Wise_Email_Reports');
	}

	function data_display_email_month_wise_repo(){
		$data = array();
		$data['Type'] = $_GET['Type'];
		$data['Month'] = $_GET['Month'];
		$this->model->data_display_email_month_wise_repo($data);
	}

	function Customer_Wise_Email_Reports(){
		$this->view->render('Quotation_Reports/Customer_Wise_Email_Reports');
	}
	function data_display_email_ctom_wise_repo(){
		$data = array();
		$data['Type'] = $_GET['Type'];
		$data['Company'] = $_GET['Cutm_Id'];
		$this->model->data_display_email_ctom_wise_repo($data);
	}
	function Customer_Wise_Email_Reports_(){
		$this->view->render('Quotation_Reports/Customer_Wise_Email_Reports_');
	}
	function data_display_email_ctom_days_wise_repo(){
		$data = array();
		$data['Type'] = $_GET['Type'];
		$data['Company'] = $_GET['Cutm_Id'];
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$this->model->data_display_email_ctom_days_wise_repo($data);
	
	}

	function Customer_Month_Wise_Email_Reports(){
		$this->view->render('Quotation_Reports/Customer_Month_Wise_Email_Reports');
	}

	function data_display_email_ctom_month_wise_repo(){
		$data = array();
		$data['Type'] = $_GET['Type'];
		$data['Company'] = $_GET['Cutm_Id'];
		$data['Month'] = $_GET['Month'];
		$this->model->data_display_email_ctom_month_wise_repo($data);
	}
	function Location_Wise_Reports(){
		$this->view->Locations_Data_Display = $this->model->Locations_Data_Display();
		$this->view->render('Quotation_Reports/Location_Wise_Reports');		
	}
	function data_display_location_wise_repo(){
		$data = array();
		$data['Location'] = $_GET['location'];
		
		$this->model->data_display_location_wise_repo($data);
	}

	function Location_Days_Wise_Reports(){
		$this->view->Locations_Data_Display = $this->model->Locations_Data_Display();
		$this->view->render('Quotation_Reports/Location_Days_Wise_Reports');		
	}
	function data_display_location_days_wise_repo(){
		$data = array();
		$data['Location'] = $_GET['Location'];
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$this->model->data_display_location_days_wise_repo($data);
	}
	function Location_Month_Wise_Reports(){
		$this->view->Locations_Data_Display = $this->model->Locations_Data_Display();
		$this->view->render('Quotation_Reports/Location_Month_Wise_Reports');
	}
	function data_display_location_month_wise_repo(){
		$data = array();
		$data['Location'] = $_GET['Location'];
		$data['Month'] = $_GET['Month'];
		$this->model->data_display_location_month_wise_repo($data);
	}
// /END //		
}