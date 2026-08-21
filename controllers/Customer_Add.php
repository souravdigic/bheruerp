<?php

class Customer_Add extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

	}
	function Download_Customer()
	{
		$this->model->Download_Customer();
	}

	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
			/*echo $emp_id;
		print_r($rights);exit;*/
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		//$this->view->Customer_Details = $this->model->Customer_Details();
		$this->view->render('Customer_Add/index');
	}
	function Customers_Emails_Insert(){
		$data = array();
		$data['customer_units_code'] = $_POST['customer_units_code'];
		$data['customer_multiple_units_id'] = $_POST['customer_multiple_units_id'];
		$data['mr_ms'] = $_POST['mr_ms'];
		$data['name_'] = $_POST['name_'];
		$data['emails_'] = $_POST['emails_'];
		$data['mobile_'] = $_POST['mobile_'];
		$this->model->Customers_Emails_Insert($data);
	}
function Insert_Units(){
		$data = array();
		//Company_Code
		$data['Company_Code'] 			= $_POST['Company_Code'];
		$data['Unit_Name_'] 			= $_POST['Unit_Name_'];
		$data['Unit_Area_Location_'] 	= $_POST['Unit_Area_Location_'];
		$data['Unit_Address'] 			= $_POST['Unit_Address'];
		$this->model->Insert_Units($data);
	}
public function Customer_view($id)
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
			/*echo $emp_id;
		print_r($rights);exit;*/
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
$this->model->Customer_view($id);
}
	public function Customer_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}

		$Company_Details = $this->model->Company_Details($id);
		$this->view->Customers_emails_add = $this->model->Customers_emails_add($Company_Details['customer_details'][0]['customer_code']);
		$this->view->Units_Get_ = $this->model->Units_Add_code($Company_Details['customer_details'][0]['customer_code']);
		$this->view->Company_Details = $Company_Details;
		$this->view->render('Customer_Add/Customer_Edit');	
	}
public function Units_Edit_($id){
		$this->view->Units_Edit_ = $this->model->Units_Edit_($id);
		$this->view->render('Customer_Add/Units_Edit_');
	}
public function Units_Delete($id){
		$this->model->Units_Delete($id);
	}

	public function Customer_Details($priority='no'){
		$this->model->Customer_Details($priority);
	}
public function Update_Unit_Info_(){
		$data = array();
		$data['unit_id'] = $_POST['unit_id'];

		$data['Unit_Name_'] = $_POST['Unit_Name_'];
		$data['Unit_Area_Location_'] = $_POST['Unit_Area_Location_'];
		$data['Unit_Address'] = $_POST['Unit_Address'];
		
		$data['person_ids'] = $_POST['person_ids'];
		$data['mr_ms'] = $_POST['mr_ms'];
		$data['name_'] = $_POST['name_'];
		$data['emails_'] = $_POST['emails_'];
		$data['mobile_'] = $_POST['mobile_'];
		$this->model->Update_Unit_Info_($data);

	}
function Units_Add_($id){
		$this->view->Units_Add_ = $id;
		$this->view->render('Customer_Add/Units_Add_');
	}
function Customer_Units_Emails_Get(){
		$value = $_GET['value'];
		$this->model->Customer_Units_Emails_Get($value);
	}
	public function Add_Customer_(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
$this->view->State_Display = $this->model->State_Display();
		$this->view->Citys_Display = $this->model->Citys_Display();

		$this->view->Units_Get_ = $this->model->Units_Add_();
		$val_ = $this->model->Company_Details_Max_Val();
		$this->view->Customer_Max_Valus = $val_;
		$this->view->Customers_emails_add = $this->model->Customers_emails_add($val_[0]['MAX_VALUE']+'1');
		$this->view->render('Customer_Add/Add_Customer_');
	}
public function Customers_emails_add($id){
	 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->code = $id;
		$this->view->Customers_emails_add = $this->model->Customers_emails_add($id);
		$this->view->render('Customer_Add/Customers_emails_add_');
	}
	public function citys_data_get(){
		$this->model->citys_data_get($_GET['id']);
	}

public function custmor_data_send_to_db(){
		$data = array();
		$data['mr_ms_'] = substr($_GET['mr_ms_'], 0,-4);
		$data['name_'] = substr($_GET['name_'], 0,-4);
		$data['emails_'] = substr($_GET['emails_'], 0,-4);
		$data['mobile_'] = substr($_GET['mobile_'], 0,-4);
		$data['Company_Code'] = $_GET['Company_Code'];
		
		$this->model->custmor_data_send_to_db($data);
	}

function delete_cust(){
		$delete_id = $_GET['delete_id'];
		$this->model->delete_cust($delete_id);
	}

	public function get_state_code($state)
	{
		$this->model->get_state_code($state);
	}

	public function Insert_Customer(){
		$City = explode('---', $_POST['City']);
		$State = explode('---', $_POST['State']);
		$data = array();
		$data['Company_Name'] = $this->str_rp($_POST['Company_Name']);
		$data['Department_Name'] = $this->str_rp($_POST['Department_Name']);
		$data['Customer_Name'] = $this->str_rp($_POST['Customer_Name']);
		//$data['TIN_Number'] = $this->str_rp($_POST['TIN_Number']);
		//$data['CST_Number'] = $this->str_rp($_POST['CST_Number']);
		$data['Ref_No'] = $this->str_rp($_POST['Ref_No']);
$data['Mr_Miss']		= $_POST['mr_miss'];
		$data['Area_Location'] = $this->str_rp($_POST['Area_Location']);
		$data['Fax'] = $this->str_rp($_POST['Fax']);
		$data['Email'] = $_POST['Email'];
		$data['State'] = $State[0];
		$data['Address'] = $this->str_rp($_POST['Address']);
		$data['Company_Code'] = $this->str_rp($_POST['Company_Code']);
		//$data['ECC_Number'] = $this->str_rp($_POST['ECC_Number']);
		$data['Mobile_Number'] = $this->str_rp($_POST['Mobile_Number']);
		$data['Landline_Number'] = $this->str_rp($_POST['Landline_Number']);
		$data['Country'] = $this->str_rp($_POST['Country']);
		$data['Landmark'] = $this->str_rp($_POST['Landmark']);
		$data['Pin_Code'] = $this->str_rp($_POST['Pin_Code']);
		$data['City'] = $City[0];
		if($_POST['Unit'] == '0'){
			
			$data['Unit'] = $this->str_rp($_POST['Unit']);
			$data['Area_Location'] = $this->str_rp($_POST['Area_Location']);
			$data['Address'] = $this->str_rp($_POST['Address']);

		}else{
			
			$data['Unit'] = $this->str_rp($_POST['Unit']);
			$data['Area_Location'] = $this->str_rp($_POST['Area_Location']);
			$data['Address'] = $this->str_rp($_POST['Address']);
			
			$data['Unit_Name_'] = $_POST['Unit_Name_'];
			$data['Unit_Area_Location_'] = $_POST['Unit_Area_Location_'];
			$data['Unit_Address'] = $_POST['Unit_Address'];
		}
		$this->model->Insert_Customer($data);
	}

function str_rp($string){
		$string = str_replace("'", '', $string);
		$string = str_replace('/', ' bar ', $string); // Replaces all spaces with hyphens.
		$string = str_replace(',', 'kama', $string); // Replaces all spaces with hyphens.
		$string = str_replace('#', 'yash', $string); // Replaces all spaces with hyphens.
		$string = str_replace('&', 'andphani', $string); // Replaces all spaces with hyphens.
                $string = str_replace('.', 'dotephani', $string); // Replaces all spaces with hyphens.
		$string_val = preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
		$string_val_y = str_replace('yash', '#', $string_val); // Replaces all spaces with hyphens.
		$string_val_ = str_replace(' bar ', '/', $string_val_y); // Replaces all spaces with hyphens.
		$string_val_kama = str_replace('kama', ',', $string_val_); // Replaces all spaces with hyphens.
		$string_val_and = str_replace('andphani', '&', $string_val_kama); // Replaces all spaces with hyphens.
		$string_val_dote = str_replace('dotephani', '.', $string_val_and); // Replaces all spaces with hyphens.
		return trim($string_val_dote);
	}

	public function Customer_Update()
	{
		$data = array();
		$data['id'] = $_POST['id'];
		$data['Company_Name'] = $this->str_rp($_POST['Company_Name']);
		$data['Department_Name'] = $this->str_rp($_POST['Department_Name']);
		$data['Customer_Name'] = $this->str_rp($_POST['Customer_Name']);
		
		//$data['TIN_Number'] = $this->str_rp($_POST['TIN_Number']);
		//$data['CST_Number'] = $this->str_rp($_POST['CST_Number']);
		$data['Ref_No'] = $this->str_rp($_POST['Ref_No']);
		$data['Area_Location'] = $this->str_rp($_POST['Area_Location']);
		$data['Fax'] = $this->str_rp($_POST['Fax']);
		$data['Email'] = $_POST['Email'];
		$data['State'] = $this->str_rp($_POST['State']);
		$data['Address'] = $this->str_rp($_POST['Address']);
		$data['Company_Code'] = $this->str_rp($_POST['Customer_Code']);
		//$data['ECC_Number'] = $this->str_rp($_POST['ECC_Number']);
		$data['Mobile_Number'] = $this->str_rp($_POST['Mobile_Number']);
		$data['Unit'] = $this->str_rp($_POST['Unit']);
		$data['Landline_Number'] = $this->str_rp($_POST['Landline_Number']);
		$data['Country'] = $this->str_rp($_POST['Country']);
		$data['City'] = $this->str_rp($_POST['City']);
		$data['Pin_Code'] = $this->str_rp($_POST['Pin_Code']);
		$data['Mr_Miss'] = $this->str_rp($_POST['mr_miss']); 
		$this->model->Customer_Update($data);
	}

	public function Customer_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Customer_Delete($id);
	}

	function Get_costm(){
		$this->model->Get_costm($_GET['term']);
	}

	public function customer_details_autocom(){

		$this->model->customer_details_autocom($_GET['id']);	
	}
     public function customer_details_autocom_val(){

		$this->model->customer_details_autocom_val($_GET['value']);	
	}
// /END //		
}