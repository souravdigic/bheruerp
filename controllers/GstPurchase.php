<?php

class GstPurchase extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}
		function get_item_total($rad_code)
	{
     $this->model->get_item_total($rad_code);
	}
	public function Combined_Reports()
{
$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstPurchase/Reports/Combined_Reports');	
	
}
public function get_combined_repo()
	{
		$data = array();
		if(isset($_GET['from'] ) && isset($_GET['to']))
		{
$data['from'] = $_GET['from'];
		$data['to'] = $_GET['to'];
		}
		else
		{
			
			$data['from'] = '';
		$data['to'] = '';
		}
		
		$data['payment_type'] = $_GET['payment_type'];
		$data['tax_type']=$_GET['tax_type'];
		$data['for_'] = $_GET['for_'];
		
		$this->model->get_combined_repo($data);


	}

	public function data_display_sales_repo()
	{
		$data = array();
		if(isset($_GET['from'] ) && isset($_GET['to']))
		{
$data['from'] = $_GET['from'];
		$data['to'] = $_GET['to'];
		}
		else
		{
			
			$data['from'] = '';
		$data['to'] = '';
		}
		
		$data['payment_type'] ="ALL";
		$data['tax_type']=$_GET['tax_type'];
		$data['for_'] = $_GET['for_'];
		$data['page']=$_GET['page'];
		$this->model->data_display_sales_repo($data);


	}
	public function Sales_Reports()
{
$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstPurchase/Sales_Reports');	
	
}
	public function B2B_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstPurchase/Total_B2B_Reports');	
	
}
function data_display_B2B_repo_new()
	{
		$data = array();
		if(!isset($_GET['page']))
		{
$page=1;
		}
		else
		{
			$page=$_GET['page'];
		}
		if(isset($_GET['from'] ) && isset($_GET['to']))
		{
$data['from'] = $_GET['from'];
		$data['to'] = $_GET['to'];
		}
		else
		{
			
			$data['from'] = '';
		$data['to'] = '';
		}
		
		
		$data['for_'] = $_GET['for_'];
		$data['page']=$page;
		$data['tax_type']=$_GET['tax_type'];
		$this->model->data_display_B2B_repo_new($data);


	}
function data_display_B2B_repo()
	{
		$data = array();
		if(isset($_GET['from'] ) && isset($_GET['to']))
		{
$data['from'] = $_GET['from'];
		$data['to'] = $_GET['to'];
		}
		else
		{
			
			$data['from'] = '';
		$data['to'] = '';
		}
		
		
		$data['for_'] = $_GET['for_'];
		
		$this->model->data_display_B2B_repo($data);


	}
function data_display_total_month_repo()
	{
		$data = array();
	
		$data['Select_Month'] = $_GET['Select_Month'];
		$data['Select_Year'] = $_GET['Select_Year'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		$data['SubVal'] = $_GET['SubVal'];
		
		$this->model->data_display_total_month_repo($data);
	}
function Total_Month_Wise_Reports()
{
			$this->view->company_details = $this->model->company_details();

			$this->view->render('GstPurchase/Total_Month_Wise_Reports');	

}
	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}

		$this->view->render('GstPurchase/index');
	}
	
	public function GstPurchase_Sent_Email_And_Sms($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_send_Email']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
		$this->model->GstPurchase_Sent_Email_And_Sms($id);
		
	}
	
	function GstPurchase_get_data_all(){
		$Name_Mobile = $_GET['Name_Mobile'];
		$Invoice_No = $_GET['Bill_No'];
		$ForCom = $_GET['ForCom'];

		/*$Name_Mobile = '';
		$Invoice_No = '12';
		$ForCom = '';*/
		$this->model->GstPurchase_get_data_all($Name_Mobile,$Invoice_No,$ForCom);
		
	}
	
	function get_GstPurchase_petails_in_xls()
	{
		
		$month = $_POST['month'];
		$sub_val = $_POST['sub_val'];
		$tax = $_POST['tax'];
		$For = $_POST['For'];
		$year = $_POST['year'];
		return $this->model->get_GstPurchase_petails_in_xls($month,$sub_val,$tax,$For,$year);
	}

	function GstPurchase_bill_report()
	{
		$this->view->company_details = $this->model->get_company_details();
		$this->view->render('GstPurchase/GstPurchase_bill_report');
	}
	
	function GstPurchase_Details(){
		$this->model->GstPurchase_Details();
	}

	function GstPurchase_Bill_Details(){
		$id = $_GET['id'];
		$this->model->GstPurchase_Bill_Details($id);
	}

	function GstPurchase_Bill(){
		//echo " you can not add gst purchase now";exit;
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details_();
		$this->view->render('GstPurchase/GstPurchase_bill');
	}

	function GstPurchase_Per($id){
		$this->model->GstPurchase_Per($id);
	}

	function GstPurchase_Print($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
		//$this->model->GstPurchase_Print($id);
		$GstPurchase_Divijan = $this->model->GstPurchase_Divijan($id);
		if($GstPurchase_Divijan == '0'){
		
			$this->model->GstPurchase_without_dis_Print($id);
		}else{
		
			$this->model->GstPurchase_with_dis_Print($id); //new
		}
	}

	function GstPurchase_Edit($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		//print_r($rights);exit;
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$values_check = $this->model->GstPurchase_Edit($id);
		
		if($values_check['save_invoice_bill_business_terms_data'][0]['on_or_off'] == 'off'){
			if(Session::get('Email') == 'admin@bheru.in'){
				$this->view->GstPurchase_Edit = $this->model->GstPurchase_Edit($id);
				$this->view->render('GstPurchase/GstPurchase_bill_edit');
			}else{
				Session::set('Error','Ask Permission To Edit..');
				header('Location:'.URL.'GstPurchase');
				exit();
			}			
		}else{
			$this->view->GstPurchase_Edit = $this->model->GstPurchase_Edit($id);
			$this->view->render('GstPurchase/GstPurchase_bill_edit');
		}

	}

	function GstPurchase_Bill_Save(){
		$data = array();
		$data['rad_code'] = $_POST['rad_code'];
		$data['s_d_id'] = $_POST['s_d_id'];
		$data['Sales_Tax'] = $_POST['Sales_Tax'];
		$data['CST'] = $_POST['CST'];
		$data['Your_Order_No'] = $_POST['Your_Order_No'];
		$data['P_F'] = $_POST['P_F'];
		$data['Despatched_To'] = $_POST['Despatched_To'];
		$data['Remarks'] = $_POST['Remarks'];
		$data['payment'] = $_POST['payment'];
		$data['L_R_R_R_No'] = $_POST['L_R_R_R_No'];
		$data['Freight'] = $_POST['Freight'];
		$data['Sent_Through'] = $_POST['Sent_Through'];
		$data['Packaging_Charges'] = $_POST['Packaging_Charges'];
		$data['Delivery_Charges'] = $_POST['Delivery_Charges'];
		
        $data['Supplier_Invoice_No'] = $_POST['Supplier_Invoice_No'];
		$data['Invoice_Date'] = $_POST['Invoice_Date'];
$data['payment']=$_POST['payment'];
		$data['ED'] = $_POST['ED'];
		$data['For'] = $_POST['For'];
		/*if($_POST['payment'] == 'CASH'){
			$data['Cash_Amount'] = $_POST['Cash_Amount'];
			$data['Cash_Given_By_Supplier'] = $_POST['Cash_Given_By_Supplier'];
			$data['Cash_To_Be_Returned_To_Supplier'] = $_POST['Cash_To_Be_Returned_To_Supplier'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];		
		}else if($_POST['payment'] == 'CREDIT'){
			$data['Credit_Amount'] = $_POST['Credit_Amount'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];
		}else if($_POST['payment'] == 'CHEQUE'){
			$data['Chq_Date'] = $_POST['Chq_Date'];
			$data['Chq_No'] = $_POST['Chq_No'];
			$data['Bank'] = $_POST['Bank'];
			$data['branch'] = $_POST['branch'];
			$data['Cheque_Amount'] = $_POST['Cheque_Amount'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];	
		}else if($_POST['payment'] == 'NEFT'){
			$data['Payment'] = $_POST['Payment'];
			$data['Part_Payment'] = $_POST['Part_Payment'];
			$data['Full_Payment'] = $_POST['Full_Payment'];
			$data['Advance'] = $_POST['Advance'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];
			$data['Bank'] = $_POST['Bank'];	
			$data['branch'] = $_POST['branch'];
		}else{
			$data['Payment'] = $_POST['Payment'];
			$data['Part_Payment'] = $_POST['Part_Payment'];
			$data['Full_Payment'] = $_POST['Full_Payment'];
			$data['Advance'] = $_POST['Advance'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];	
		}*/
		//print_r($data);exit;		
		$this->model->GstPurchase_Bill_Save($data);
	}

	function GstPurchase_Bill_Update($id){
		$data = array();
		$data['id'] = $id;
		$data['rad_code'] = $_POST['rad_code'];
		$data['s_d_id'] = $_POST['s_d_id'];
		$data['Sales_Tax'] = $_POST['Sales_Tax'];
		$data['CST'] = $_POST['CST'];
		$data['Your_Order_No'] = $_POST['Your_Order_No'];
		$data['P_F'] = $_POST['P_F'];
		$data['Despatched_To'] = $_POST['Despatched_To'];
		$data['Remarks'] = $_POST['Remarks'];
		$data['payment'] = $_POST['payment'];
		$data['L_R_R_R_No'] = $_POST['L_R_R_R_No'];
		$data['Freight'] = $_POST['Freight'];
		$data['Sent_Through'] = $_POST['Sent_Through'];
		$data['Packaging_Charges'] = $_POST['Packaging_Charges'];
		$data['Delivery_Charges'] = $_POST['Delivery_Charges'];
		$data['Supplier_Invoice_No'] = $_POST['Supplier_Invoice_No'];
		$data['Invoice_Date'] = $_POST['Invoice_Date'];
		$data['ED'] = $_POST['ED'];
		$data['For'] = $_POST['For'];
		$data['payment']=$_POST['payment'];
		/*if($_POST['payment'] == 'CASH'){
			$data['Cash_Amount'] = $_POST['Cash_Amount'];
			$data['Cash_Given_By_Supplier'] = $_POST['Cash_Given_By_Supplier'];
			$data['Cash_To_Be_Returned_To_Supplier'] = $_POST['Cash_To_Be_Returned_To_Supplier'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];		
		}else if($_POST['payment'] == 'CREDIT'){
			$data['Credit_Amount'] = $_POST['Credit_Amount'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];
		}else if($_POST['payment'] == 'CHEQUE'){
			$data['Chq_Date'] = $_POST['Chq_Date'];
			$data['Chq_No'] = $_POST['Chq_No'];
			$data['Bank'] = $_POST['Bank'];	
			$data['branch'] = $_POST['branch'];
			$data['Cheque_Amount'] = $_POST['Cheque_Amount'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];	
		}else if($_POST['payment'] == 'NEFT'){
			$data['Payment'] = $_POST['Payment'];
			$data['Part_Payment'] = $_POST['Part_Payment'];
			$data['Full_Payment'] = $_POST['Full_Payment'];
			$data['Advance'] = $_POST['Advance'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];	
			$data['Bank'] = $_POST['Bank'];	
			$data['branch'] = $_POST['branch'];
		}else{
			$data['Payment'] = $_POST['Payment'];
			$data['Part_Payment'] = $_POST['Part_Payment'];
			$data['Full_Payment'] = $_POST['Full_Payment'];
			$data['Advance'] = $_POST['Advance'];
			$data['Nett_Amount'] = $_POST['Nett_Amount'];	
		}*/
		
		$this->model->GstPurchase_Bill_Update($data);
	}

        function GstPurchase_Delete($id){
        	 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->GstPurchase_Delete($id);
	}
// /END //		
}