<?php

class GSTPO extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function get_item_total($rad_code)
	{
     $this->model->get_item_total($rad_code);
	}

	function convert_to_purchase($id)
	{
		$this->model->convert_to_purchase($id);
	}

	function get_email_status($value)
	{
$this->model->get_email_status($value);
	}

	function index() {
 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}

		$this->view->render('GSTPO/index');
	}

	public function Sale_Bill(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$For = '';
		$this->view->Invoice_Max_Valus = $this->model->Invoice_Max_Valus($For);
		$this->view->company_details = $this->model->company_details_();
		$this->view->render('GSTPO/Sale_Bill');
	}

	public function Invoice_Save(){

		//print_r($_POST);exit;
		$data = array();
		$data['Bill_Number'] 			= $this->model->Invoice_Max_Valus($_POST['For'])+1;
		$data['s_d_id'] 				= $_POST['s_d_id'];
		$data['rad_code'] 				= $_POST['rad_code'];
		$data['Vat']					= trim($_POST['Sales_Tax']);
		$data['CST'] 					= trim($_POST['CST']);

		$data['Transport'] 				= trim($_POST['Transport']);
		$data['N_B'] 					= trim($_POST['N_B']);
		$data['Unload'] 				= trim($_POST['Unload']);
		$data['For'] 					= trim($_POST['For']);
		$data['Req_No'] 				= trim($_POST['Req_No']);

		$data['gstpo_date'] 				= $_POST['gstpo_date'];
		$data['Fax_No'] 				= trim($_POST['Fax_No']);
		$data['on_or_off'] 				= 'off';
		$data['OUR_REF_NO'] 			= trim($_POST['OUR_REF_NO']); 
		

		if(!empty($_POST['P_and_F'])){
			$data['P_and_F'] 	= trim($_POST['P_and_F']);
		}else{
			$data['P_and_F'] 	= '0.00';
		}

		if(!empty($_POST['Loding_Charge'])){
			$data['Loding_Charge'] 	= trim($_POST['Loding_Charge']);
		}else{
			$data['Loding_Charge'] 	= '0.00';
		}

		if(!empty($_POST['ED'])){
			$data['ED'] 		= trim($_POST['ED']);
		}else{
			$data['ED'] 		= '0.00';
		}

		if(!empty($_POST['Crec_Commiss'])){
			$data['Crec_Commiss'] 	= trim($_POST['Crec_Commiss']);
		}else{
			$data['Crec_Commiss'] 	= '0.00';
		}

		
		$this->model->Invoice_Save($data);
	}

	public function max_invoice_val(){
		$For = '';
		$this->model->Invoice_Max_Valus($For);
	}

	function data_display_total_days_reGSTPO(){
		$data = array();
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		
		$this->model->data_display_total_days_reGSTPO($data);
	}

	function data_display_total_month_reGSTPO()
	{
		$data = array();
		$data['Select_Month'] = $_GET['Select_Month'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		$data['SubVal'] = $_GET['SubVal'];
		
		$this->model->data_display_total_month_reGSTPO($data);
	}

	public function uncheck_GSTPO($id)
	{
		$a=explode(".",$id);
		$mail_id=$a[0];
		$GSTPO_id=$a[1];
$this->model->uncheck_GSTPO($mail_id,$GSTPO_id);
	}

	public function Invoice_Update(){
		$data = array();
		$data['id_'] 					= $_POST['id_'];
		$data['rad_code'] 				= $_POST['rad_code'];
		$data['Vat']					= trim($_POST['Sales_Tax']);
		$data['CST'] 					= trim($_POST['CST']);

		$data['transport'] 				= trim($_POST['transport']);
		$data['N_B'] 					= trim($_POST['N_B']);
		$data['Unload'] 				= trim($_POST['Unload']);
		$data['For'] 					= trim($_POST['For']);
		$data['Req_No'] 				= trim($_POST['Req_No']);

		$data['gstpo_date'] 				= $_POST['gstpo_date'];
		$data['Fax_No'] 				= trim($_POST['Fax_No']);
		$data['on_or_off'] 				= 'off';
		$data['OUR_REF_NO'] 			= trim($_POST['OUR_REF_NO']); 


		
		$data['gstpo_date']	= trim($_POST['gstpo_date']);
if(isset($_POST['sup_emails']))
{
$data['sup_emails']=trim($_POST['sup_emails']);

}
		
		if(!empty($_POST['P_and_F'])){
			$data['P_and_F'] 	= trim($_POST['P_and_F']);
		}else{
			$data['P_and_F'] 	= '0.00';
		}
//echo $data['P_and_F'];exit;
		if(!empty($_POST['Loding_Charge'])){
			$data['Loding_Charge'] 	= trim($_POST['Loding_Charge']);
		}else{
			$data['Loding_Charge'] 	= '0.00';
		}

		if(!empty($_POST['ED'])){
			$data['ED'] 		= trim($_POST['ED']);
		}else{
			$data['ED'] 		= '0.00';
		}

		if(!empty($_POST['Crec_Commiss'])){
			$data['Crec_Commiss'] 	= trim($_POST['Crec_Commiss']);
		}else{
			$data['Crec_Commiss'] 	= '0.00';
		}

		$this->model->Invoice_Update($data);
	}

	
	public function Invoice_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Invoice_Delete($id);
	}

	function invice_get_data_all(){
		$Name_Mobile = $_GET['Name_Mobile'];
		$Invoice_No = $_GET['Invoice_No'];
		$this->model->invice_get_data_all($Name_Mobile,$Invoice_No);
		
	}

	public function invoice_edit_approval($id){
		$this->model->invoice_edit_approval($id);
	}
	
	public function Invoice_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Invoice_Select = $this->model->Invoice_Select($id);
		$this->view->render('GSTPO/Sale_Bill_Edit');
	}

	public function Invoice_Print($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$Invoice_Divijan = $this->model->Invoice_Divijan($id);
		//echo $Invoice_Divijan;exit;
		if($Invoice_Divijan == '0'){
			$this->model->Invoice_without_dis_Print($id);
		}else{
			$this->model->Invoice_with_dis_Print($id);
		}
	}
	
	
	public function Email_Invoice_Print($id){
		$ids=explode(".",$id);
		$Invoice_Divijan = $this->model->Invoice_Divijan($ids[0]);
		//echo $Invoice_Divijan;exit;
		if($Invoice_Divijan == '0'){
			$this->model->Email_Invoice_without_dis_Print($id);
		}else{
			$this->model->Email_Invoice_with_dis_Print($id);
		}
	}

	function Invoice_Details(){
		$this->model->Invoice_Details();
	}
	function I_D_GET()
	{
		//$this->model->I_D_GET();	
	}
	
	function Total_Day_Wise_ReGSTPOrts()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Total_Day_Wise_ReGSTPOrts');	
	}
	
	function Total_Month_Wise_ReGSTPOrts()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Total_Month_Wise_ReGSTPOrts');	
	}

	function Payment_Pending_Day_Wise_ReGSTPOrts()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Payment_Pending_Day_Wise_ReGSTPOrts');	
	}

	function payment_pending_data_display_total_days_reGSTPO()
	{
		$data = array();
		$data['from'] 	= $_GET['from'];
		$data['to'] 	= $_GET['to'];
		$data['Tax_Type'] 		= $_GET['tax_type'];
		
		if($_GET['tax_type'] == 'Customer'){
			$data['C_ID'] 	= $_GET['C_ID'];
		}

		$data['For_'] 			= $_GET['For_'];
		
		$this->model->payment_pending_data_display_total_days_reGSTPO($data);
	}


	function payment_collection_data_display_total_days_reGSTPO()
	{
		$data = array();
		$data['from'] 	= $_GET['from'];
		$data['to'] 	= $_GET['to'];
		$data['Tax_Type'] 		= $_GET['tax_type'];
		
		if($_GET['tax_type'] == 'Customer'){
			$data['C_ID'] 	= $_GET['C_ID'];
		}

		$data['For_'] 			= $_GET['For_'];
		
		$this->model->payment_collection_data_display_total_days_reGSTPO($data);
	}

	function Payment_Pending_Month_Wise_ReGSTPOrts(){
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Payment_Pending_Month_Wise_ReGSTPOrts');	
	}

	function payment_pending_data_display_total_month_reGSTPO(){
		$data = array();
		$data['Select_Month'] = $_GET['Select_Month'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		if($_GET['tax_type'] == 'Customer'){
			$data['C_ID'] 	= $_GET['C_ID'];
		}
		$this->model->payment_pending_data_display_total_month_reGSTPO($data);
	}


	function Total_Customer_Wise_ReGSTPOrts()
	{
		$this->view->render('Sales/Total_Customer_Wise_ReGSTPOrts');	
	}

	function payment_pending_data_display_total_customer_reGSTPO()
	{
		$data = array();
		$data['C_ID'] 	= $_GET['C_ID'];
		$this->model->payment_pending_data_display_total_customer_reGSTPO($data);
	}


	public function Payment_Collection()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Payment_Collection');	
	}

	public function Bill_Test()
	{
		$this->model->Bill_Test();
	}
// /END //		
}

