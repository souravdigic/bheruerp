<?php

class Customer_Feedback extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

		Auth::HandleLogin();

	}

	function index() {
		$this->view->render('Customer_Feedback/index');
	}

	function Customer_Feedback_Cat_Details(){
		$val = $_GET['val'];
		$this->model->Customer_Feedback_Cat_Details($val);
	}

	function values_get(){
		$this->model->values_get();
	}

	function mailes_send(){
		$this->model->mailes_send();
	}

	function Customer_Feedback_View($id){
		$this->view->Customer_Feedback_View = $this->model->Customer_Feedback_View($id);
		$this->view->render('Customer_Feedback/Customer_Feedback_View');	
	}

	function Customer_Feedback_Edit($id){
		$this->view->Customer_Feedback_View = $this->model->Customer_Feedback_Edit($id);
		$this->view->render('Customer_Feedback/Customer_Feedback_Edit');	
	}

	function Customer_Feedback_Update($id){
		$data = array();
		$data['id'] = $id;
		$data['C_D_ID'] = $_POST['C_D_ID'];
		$data['Feedback'] = $_POST['Feedback'];
		$data['QT_Numbet'] = $_POST['qt_numbet'];
		$data['Contact_Person'] = $_POST['contact_person'];
		$data['Date_'] = $_POST['date_'];
		$data['Fresh_Follow_Up'] = $_POST['Fresh_Follow_Up'];
		$data['Remarks_Sub'] = $_POST['Remarks'];
		$data['Customer_Or_Supplier'] = $_POST['Customer_Or_Supplier'];
		$data['Email_Send_Others'] = $_POST['email_send_others'];
		$this->model->Customer_Feedback_Update($data);

	}

	function Feedback_Details(){
		$this->model->Feedback_Details();
	}

	function Feedback_Details_Get_For_Ser(){
		$value = $_GET['Search_Feedbacks'];
		$this->model->Feedback_Details_Get_For_Ser($value);
	}

	function Add_Feedback_(){
$this->view->ComDeatils = $this->model->compdea();
		$this->view->render('Customer_Feedback/Add_Feedback_');	
	}

	function Feedbacks_Entry(){
		$data = array();
		$data['C_D_ID'] = $_POST['C_D_ID'];
		$data['Feedback'] = $_POST['Feedback'];
		$data['QT_Numbet'] = $_POST['qt_numbet'];
		$data['Contact_Person'] = $_POST['contact_person'];
		$data['Date_'] = $_POST['date_'];
		$data['Fresh_Follow_Up'] = $_POST['Fresh_Follow_Up'];

		$data['Remarks_Sub'] = $_POST['Remarks'];
		if(!empty($_POST['Customer_Or_Supplier'])){
			$data['Customer_Or_Supplier'] = $_POST['Customer_Or_Supplier'];
		}else{
			$data['Customer_Or_Supplier'] = 'N/A';
		}
		if(!empty($_POST['Select_Type'])){
			$data['Select_Type'] = $_POST['Select_Type'];
		}else{
			$data['Select_Type'] = 'N/A';
		}
		$data['Email_Send_Others'] = $_POST['email_send_others'];
		
		/*if(!empty($_POST['time_re'])){
			$data['Time_Remarks'] = $_POST['time_re'];
		}else{
			$data['Time_Remarks'] = '';
		}*/
$data['selCompany'] 		= $_POST['selCompany'];
		$this->model->Feedbacks_Entry($data);

	}

	function alerts_send(){
		$this->model->alerts_send();
	}
	function Get_Customer_(){
		$id = $_GET['id'];
		$select_type = $_GET['select_type'];
$selCompany = $_GET['selCompany'];
		$this->model->Get_Customer_($id,$select_type,$selCompany);
	}

	function Get_Customer_Data(){
		$value = $_GET['term'];
		$this->model->Get_Customer_Data($value);
	}
function tax_alerts_send()
	{
		$this->model->tax_alerts_send();
	}
//Area2D
// /END //		
}