<?php

class Supplier_Add extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}
	public function test()
	{
		echo "test";
	}
	public function get_states(){
		$id = $_POST['id'];
		$this->model->get_states($id);
		
	}
	
	public function get_cities(){
		$id = $_POST['id'];
		$this->model->get_cities($id);
		
	}
	

	public function Units_Delete($id)
	{
$idx = explode("---",$id);

$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->supplier_mail_delete($id);

		$arr=$this->model->Get_Supplier_By_code($idx[1]);
		
		
		header("Location:".URL."Supplier_Add/Supplier_Edit/".$arr[0]['s_a_id']);
	}
	
	public function supplier_mail_delete($id)
	{
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->supplier_mail_delete($id);
		$this->Add_Suppliers();
	}
	
	public function Suppliers_Emails_Insert()
	{
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
	
			
			$data = array();
		
		
		$data['mr_ms'] = $_POST['mr_ms'];
		$data['name'] = $_POST['name_'];
		$data['email'] = $_POST['emails_'];
		$data['mobile'] = $_POST['mobile_'];
		$data['supplier_units_code'] = $_POST['supplier_units_code'];
		$data['rand_code'] = $_POST['rand_code'];
		$this->model->Supplier_Emails_Insert($data);

	}

	function index() {
		
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->render('Supplier_Add/index');
	}

	function suppliers_mails_add($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
		$idx = explode("_",$id);
		$this->view->code = $idx[0];
		$this->view->rand_code = $idx[1];
		
		$this->view->suppliers_mails_add = $this->model->suppliers_mails_add('SUP'.$idx[0]);
		
		$this->view->render('Supplier_Add/mail_add');
		
	}

	function Add_Suppliers(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->Supplier_Max_Valus = $this->model->Supplier_Max_Valus();
		$idx = $this->view->Supplier_Max_Valus[0]['MAX_VALUE'];
		$idx = $idx+1;
		$this->view->suppliers_mails_add = $this->model->suppliers_mails_add('SUP'.$idx);
		
		$this->view->country = $this->model->get_country();
		$this->view->render('Supplier_Add/Add_Suppliers');
	}

	function Supplier_Email_Data_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Supplier_Email_Data_Delete($id);
	}

	function Supplier_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->Supplier_Data = $this->model->Supplier_Edit($id);
		
		$datax = $this->view->Supplier_Data;
		$data = $datax['Supplier_Data'];
		
		
		
		$country_id = $data[0]['country'];
		$state_id = $data[0]['state'];
		$city_id = $data[0]['city'];
		$this->view->country = $this->model->country_Details();
		$this->view->state = $this->model->state_Details($country_id);
		$this->view->city = $this->model->city_Details($state_id);
		$this->view->render('Supplier_Add/Supplier_Edit');
	}

	function Supplier_Details(){
		
		$this->model->Supplier_Details();
	}

	function supplier_data_send_to_db(){
		$data = array();
		$data['mr_ms_'] = substr($_GET['mr_ms_'], 0,-4);
		$data['name_'] = substr($_GET['name_'], 0,-4);
		$data['emails_'] = substr($_GET['emails_'], 0,-4);
		$data['mobile_'] = substr($_GET['mobile_'], 0,-4);
		$data['Company_Code'] = $_GET['Company_Code'];
		
		
		$this->model->supplier_data_send_to_db($data);
	}

	function Get_Supplier_Items(){
		$value = $_GET['term'];
		$this->model->Get_Supplier_Items($value);
	}

	function send_data_to_db_items_(){
		$data = array();
		$data['Suppliers_Code_'] 	= $_GET['Suppliers_Code_'];
		$data['count_vals'] 		= $_GET['count_vals'];
		if(!empty($_GET['Brands'])){
			$Brands = explode('---', $_GET['Brands']);
			$data['Brands'] = $Brands[1];
			$data['Brands_Id'] = $Brands[0];
		}else{
			$data['Brands'] = '';
			$data['Brands_Id'] = '';
		}
		if($data['count_vals'] == 1){
			$data['name_'] 				= substr($_GET['name_'], 0,-4);
			$data['description_'] 		= substr($_GET['description_'], 0,-4);
			$this->model->send_data_to_db_items_insert($data);
			$this->model->send_data_to_db_items_($data['Suppliers_Code_']);
		}else{
			$name_ = explode('____', $_GET['name_']);
			$description_ = explode('____', $_GET['description_']);
			$description_ = array_filter($description_);
			$name_ = array_filter($name_);
			foreach ($name_ as $key => $value) {
				$data['name_'] = $value;
				$data['description_'] = $description_[$key];
				$this->model->send_data_to_db_items_insert($data);
			}
			$this->model->send_data_to_db_items_($data['Suppliers_Code_']);
		}
	}
	public function Get_Supplier(){
		$value = $_GET['term'];
		$this->model->Get_Supplier($value);
	}
public function Get_Supplier_new(){
		$value = $_GET['term'];
		$this->model->Get_Supplier_new($value);
	}
	function Sup_Details_Get_(){
		$data = array();

		$data['Suppliers_Find'] = $_GET['Suppliers_Find'];
		$data['Product'] 		= $_GET['Product'];
		$this->model->Sup_Details_Get_($data);
		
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

	function Items_Data_Delete($id){
		$this->model->Items_Data_Delete($id);
	}

	function Insert_Supplier(){
		$data = array();
		$data['Brands'] = $_POST['Brands'];
		$data['Company_Name'] = $_POST['Company_Name'];
		$data['website'] = $_POST['website'];
		$data['Suppliers_Code'] = $_POST['Suppliers_Code'];
		//$data['CST_Number'] = $_POST['CST_Number'];

		$data['Department_Name'] = $_POST['Department_Name'];
		//$data['ECC_Number'] = $_POST['ECC_Number'];
		$data['Ref_No'] = $_POST['Ref_No'];
		
		$data['Area_Location'] = $_POST['Area_Location'];
		$data['Country'] = $_POST['Country'];
		$data['State'] = $_POST['State'];
		$data['City'] = $_POST['City'];
		$data['Address'] = $_POST['Address'];
		$data['Fax'] = $_POST['Fax'];
		$data['Landmark'] = $_POST['Landmark'];
		$data['Landline_Number'] = $_POST['Landline_Number'];
		$data['rand_code_'] = $_POST['rand_code_'];
		$data['Pin_Code'] = $_POST['Pin_Code'];
		$data['Supplier_Name'] = $_POST['Supplier_Name'];
		$data['Supplier_Email'] = $_POST['Supplier_Email'];
		$data['Supplier_Mobile'] = $_POST['Supplier_Mobile'];
		$data['mr_ms'] = $_POST['mr_ms'];
		$this->model->Insert_Supplier($data);
	}

	

	function Update_Supplier($id){
		$data = array();
		$data['id'] 				= $id;
		$data['Brands'] 			= $_POST['Brands'];
		$data['Company_Name'] 		= $_POST['Company_Name'];
		$data['website'] 		= $_POST['website'];
		$data['Suppliers_Code'] 	= $_POST['Suppliers_Code'];
		//$data['CST_Number'] 		= $_POST['CST_Number'];
		$data['Area_Location'] 		= $_POST['Area_Location'];
		$data['Country'] 			= $_POST['Country'];
		$data['State'] 				= $_POST['State'];
		$data['City'] 				= $_POST['City'];
		$data['Address'] 			= $_POST['Address'];
		$data['Fax'] 				= $_POST['Fax'];
		$data['Landmark'] 			= $_POST['Landmark'];
		$data['Landline_Number'] 	= $_POST['Landline_Number'];
		$data['Pin_Code'] 			= $_POST['Pin_Code'];
		$data['rand_code_'] 		= $_POST['rand_code_'];
		$data['Supplier_Name'] 		= $_POST['Supplier_Name'];
		$data['Supplier_Mobile'] 	= $_POST['Supplier_Mobile'];
		$data['Supplier_Email'] 	= $_POST['Supplier_Email'];
		$data['mr_ms'] 				= $_POST['mr_ms'];
		
		$data['Department_Name'] 	= $_POST['Department_Name'];
		//$data['ECC_Number'] 		= $_POST['ECC_Number'];
		$data['Ref_No'] 			= $_POST['Ref_No'];

		$this->model->Update_Supplier($data);
	}

	function Supplier_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$values = explode('---', $id);
		$data = array();
		$data['s_code'] = $values[0];
		$data['s_id'] = $values[1];
		$this->model->Supplier_Delete($data);
	}
	///END//
}