
<?php

class GstSales extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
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
		$this->view->render('GstSales/Reports/Combined_Reports');	
	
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
public function get_all_total()
{
	$this->model->get_all_total();
}
	public function get_date_interval()
	{
		$from=$_GET['from'];
		$to=$_GET['to'];
	$date=	$this->model->get_date_interval($from,$to);
print_r($date);
	}

	public function data_display_vat_sales_and_purchase_repo()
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
		
		$this->model->data_display_vat_sales_and_purchase_repo($data);


	}

	public function Vat_Sales_and_Purchase_Reports()
{

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Vat_Sales_and_Purchase_Reports');	
	
}

	public function data_display_sales_and_purchase_repo()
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
		
		$this->model->data_display_sales_and_purchase_repo($data);


	}

	public function Sales_and_Purchase_Reports()
{
 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Sales_and_Purchase_Reports');	
	
}

public function New_Sales_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/New_Sales_Reports');	
	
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
		$this->view->render('GstSales/Sales_Reports');	
	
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
		
		$data['payment_type'] = $_GET['payment_type'];
		$data['tax_type']=$_GET['tax_type'];
		$data['for_'] = $_GET['for_'];
		
		$this->model->data_display_sales_repo($data);


	}


	public function new_data_display_sales_repo()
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
		
		$this->model->new_data_display_sales_repo($data);


	}

	public function get_pending_payment($c_d_id)
	{

	}

	public function Customer_Wise_Payment_Pending_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Customer_Wise_Payment_Pending_Reports');	
	
}

public function Customer_Wise_All_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Customer_Wise_All_Reports');	
	
}

public  function data_display_customer_wise_payment_pending_reports()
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
		
		$data['c_d_id'] = $_GET['c_d_id'];
		$data['for_'] = $_GET['for_'];
		
		$this->model->data_display_customer_wise_payment_pending_reports($data);


	}
	public  function data_display_customer_wise_all_reports()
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
		
		$data['c_d_id'] = $_GET['c_d_id'];
		$data['for_'] = $_GET['for_'];
		
		$this->model->data_display_customer_wise_all_reports($data);


	}
function new_data_display_B2B_repo()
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
		
		$this->model->new_data_display_B2B_repo($data);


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

function invoice_to_dc($id)
{
	$this->model->invoice_to_dc($id);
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
		$this->view->render('GstSales/Total_B2B_Reports');	
	
}

public function New_B2B_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/New_Total_B2B_Reports');	
	
}

public function Customer_Wise_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Total_Day_Wise_Reports');	
	
}



public function Hsn_Wise_Reports()
{
	$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_reports($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Hsn_Wise_Reports');	
	
}

function get_max_invoice_number_by_company($id)
{
$this->model->get_max_invoice_number_by_company($id);
}
	

	function Get_Item_Info(){
		$term = $_GET['term'];
		$this->model->Get_Item_Info($term);
	}
	public function add_items_data_save_gst(){
		$data = array();
		/*$data['item_id'] = $_GET['item_id'];
		$item_name = str_replace('_yash_', '#', $_GET['item_name']);
		$item_name = str_replace('_and_', '&', $item_name);
		$item_name = str_replace('_percentage_', '%', $item_name);
		$data['item_name'] = str_replace('_plus_', '+', $item_name);
		$data['qty'] = $_GET['qty'];
		$data['rate'] = $_GET['rate'];
		$description = str_replace('_yash_', '#', $_GET['Description']);
		$description = str_replace('_and_', '&', $description);
		$description = str_replace('_percentage_', '%', $description);
		$data['description'] = str_replace('_plus_', '+', $description);
		$data['del_period'] = $_GET['Del_Period'];
		$data['total'] = $_GET['total'];
		$data['rad_code'] = $_GET['rad_code'];
		$data['dis'] = $_GET['dis'];
		
		$data['With_Dis'] = $_GET['With_Dis'];
		$data['Dis_Price'] = $_GET['Dis_Price'];*/

		$this->model->add_items_data_save_gst($_GET);
	}
	public function add_items_data_update_gst(){
		
        $this->model->add_items_data_update_gst($_GET);
	}
	public function add_items_data_save(){
		
		
		$data = array();
		$data['item_id'] = $_GET['item_id'];
		$item_name = str_replace('_yash_', '#', $_GET['item_name']);
		$item_name = str_replace('_and_', '&', $item_name);
		$item_name = str_replace('_percentage_', '%', $item_name);
		$data['item_name'] = str_replace('_plus_', '+', $item_name);
		$data['qty'] = $_GET['qty'];
		$data['rate'] = $_GET['rate'];
		$description = str_replace('_yash_', '#', $_GET['Description']);
		$description = str_replace('_and_', '&', $description);
		$description = str_replace('_percentage_', '%', $description);
		$data['description'] = str_replace('_plus_', '+', $description);
		$data['del_period'] = $_GET['Del_Period'];
		$data['total'] = $_GET['total'];
		$data['rad_code'] = $_GET['rad_code'];
		$data['dis'] = $_GET['dis'];
		
		$data['With_Dis'] = $_GET['With_Dis'];
		$data['Dis_Price'] = $_GET['Dis_Price'];
		$this->model->add_items_data_save($data);
	}

	
	
	public function Get_Customer(){
		$value = $_GET['term'];
		$this->model->Get_Customer($value);
	}
	
	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}
		$this->view->render('GstSales/index');
	}

	public function GstSale_Bill(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$For = '';
		$this->view->Invoice_Max_Valus = $this->model->Invoice_Max_Valus($For);
		//$this->view->company_details = $this->model->company_details_();
		$this->view->company_details = $this->model->company_details();
		$this->view->states=$this->model->getStates();
		$this->view->render('GstSales/GstSale_Bill');
	}

	public function Invoice_Save(){
		$data = array();
		$data['Bill_Number'] 			= $this->model->Invoice_Max_Valus($_POST['For'])+1;
		$data['c_d_id'] 				= $_POST['c_d_id'];
		$data['rad_code'] 				= $_POST['rad_code'];
		$data['Sales_Tax']				= $_POST['Sales_Tax'];
		$data['Delivery_Challan_No'] 	= $_POST['Delivery_Challan_No'];
		$data['L_R_No'] 				= $_POST['L_R_No'];
		$data['N_B'] 					= $_POST['N_B'];
		$data['Order_No'] 				= $_POST['Order_No'];
		$data['For'] 					= $_POST['For'];
		$data['despatch_to'] 			= $_POST['despatch_to'];
		$data['payment'] 				= $_POST['payment'];
		$data['Bill_Date'] 				= $_POST['Bill_Date'];
		$data['CST'] 					= $_POST['CST'];
		$data['on_or_off'] 				= 'off';
		$data['on_off_code'] 			= rand(0,91020999);
		
		$data['Order_No_Date'] 				= $_POST['Order_No_Date'];
		$data['L_R_No_Date'] 			= $_POST['L_R_No_Date'];
		$data['Delivery_Challan_No_Date'] 	= $_POST['Delivery_Challan_No_Date'];
        $data['payment_status'] 	= $_POST['payment_status'];
        $data['price_type']=$_POST['price_type'];
        //$data['tin_number']=$_POST['TIN_Number'];
        $data['gst_number']=$_POST['GST_Number'];
        if(isset($_POST['GST']))
        {
$data['gst']=$_POST['GST'];
        }
        else
        {
        	$data['gst']='';
        }

		if(!empty($_POST['P_and_F'])){
			$data['P_and_F'] 	= $_POST['P_and_F'];
		}else{
			$data['P_and_F'] 	= '0';
		}
		
		if(!empty($_POST['bank_name'])){
			$data['bank_name'] 	= $_POST['bank_name'];
		}else{
			$data['bank_name'] 	= '';
		}
		
		
		
		if(!empty($_POST['amount_advance'])){
			$data['amount_advance'] 	= $_POST['amount_advance'];
		}else{
			$data['amount_advance'] 	= '';
		}
		
		if(!empty($_POST['credit_card_number'])){
			$data['credit_card_number'] 	= $_POST['credit_card_number'];
		}else{
			$data['credit_card_number'] 	= '';
		}
		
		
		if(!empty($_POST['credit_card_name'])){
			$data['credit_card_name'] 	= $_POST['credit_card_name'];
		}else{
			$data['credit_card_name'] 	= '';
		}
		
		
		if(!empty($_POST['debit_card_name'])){
			$data['debit_card_name'] 	= $_POST['debit_card_name'];
		}else{
			$data['debit_card_name'] 	= '';
		}
		
		
		if(!empty($_POST['debit_card_number'])){
			$data['debit_card_number'] 	= $_POST['debit_card_number'];
		}else{
			$data['debit_card_number'] 	= '';
		}
		
		
		
		if(!empty($_POST['adv_date'])){
			$data['adv_date'] 	= $_POST['adv_date'];
		}else{
			$data['adv_date'] 	= '';
		}
		
			
		if(!empty($_POST['branch'])){
			$data['branch'] 	= $_POST['branch'];
		}else{
			$data['branch'] 	= '';
		}
		
		if(!empty($_POST['city'])){
			$data['city'] 	= $_POST['city'];
		}else{
			$data['city'] 	= '';
		}
		
		
		if(!empty($_POST['State'])){
			$data['State'] 	= $_POST['State'];
		}else{
			$data['State'] 	= '';
		}
		
		
		if(!empty($_POST['cheque_number'])){
			$data['cheque_number'] 	= $_POST['cheque_number'];
		}else{
			$data['cheque_number'] 	= '';
		}
		
		
		if(!empty($_POST['cheque_date'])){
			$data['cheque_date'] 	= $_POST['cheque_date'];
		}else{
			$data['cheque_date'] 	= '';
		}
		
		if(!empty($_POST['cheque_amount'])){
			$data['cheque_amount'] 	= $_POST['cheque_amount'];
		}else{
			$data['cheque_amount'] 	= '';
		}


		if(!empty($_POST['Insurance'])){
			$data['Insurance'] 	= $_POST['Insurance'];
		}else{
			$data['Insurance'] 	= '0';
		}

		if(!empty($_POST['ED'])){
			$data['ED'] 		= $_POST['ED'];
		}else{
			$data['ED'] 		= '0';
		}

		if(!empty($_POST['Freight'])){
			$data['Freight'] 	= $_POST['Freight'];
		}else{
			$data['Freight'] 	= '0';
		}
		

		
		$this->model->Invoice_Save($data);		
	
	}

	public function max_invoice_val(){
		$For = '';
		$this->model->Invoice_Max_Valus($For);
	}
	function data_display_customer_wise_repo()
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
		
		$data['c_d_id'] = $_GET['c_d_id'];
		$data['for_'] = $_GET['for_'];
		
		$this->model->data_display_customer_wise_repo($data);


	}

	function data_display_hsn_wise_repo()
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
		
		$this->model->data_display_hsn_wise_repo($data);

	}

	function data_display_total_days_repo(){
		$data = array();
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		$data['Tax']=$_GET['tax'];
		
		$this->model->data_display_total_days_repo($data);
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

	public function Invoice_Update(){
		$data = array();
 
		$data['id_'] 					= $_POST['id_'];
		$data['Bill_Number'] 			= $_POST['Bill_Number'];
		$data['c_d_id'] 				= $_POST['c_d_id'];
		$data['Sales_Tax']				= $_POST['Sales_Tax'];
		$data['Delivery_Challan_No'] 	= $_POST['Delivery_Challan_No'];
		$data['L_R_No'] 				= $_POST['L_R_No'];
		$data['N_B'] 					= $_POST['N_B'];
		$data['Order_No'] 				= $_POST['Order_No'];
		$data['For'] 					= $_POST['For'];
		$data['despatch_to'] 			= $_POST['despatch_to'];
		$data['payment'] 				= $_POST['payment'];
		$data['Bill_Date'] 				= $_POST['Bill_Date'];
		$data['CST'] 					= $_POST['CST'];
		$data['on_or_off'] 				= 'off';
		$data['on_off_code'] 			= rand(0,91020999);
		
        $data['price_type']=$_POST['price_type'];
		$data['Order_No_Date'] 			  = $_POST['Order_No_Date'];
		$data['L_R_No_Date'] 			  = $_POST['L_R_No_Date'];
		$data['Delivery_Challan_No_Date'] = $_POST['Delivery_Challan_No_Date'];
		$data['payment_status']=$_POST['payment_status'];
		  if(isset($_POST['GST']))
        {
$data['gst']=$_POST['GST'];
        }
        else
        {
        	$data['gst']='';
        }
                if(isset($_POST['cheque_amount']))
                {
                  $cheque_amount=$_POST["cheque_amount"];
                  $bank_name=$_POST["bank_name"];
                  $city=$_POST["city"];
                  $state=$_POST["state"];
                  $cheque_number=$_POST["cheque_number"];
                  $cheque_date=$_POST["cheque_date"];
                  $branch=$_POST["branch"]; 
                 }
              
		
		if(!empty($_POST['P_and_F'])){
			$data['P_and_F'] 	= $_POST['P_and_F'];
		}else{
			$data['P_and_F'] 	= '0';
		}

		if(!empty($_POST['Insurance'])){
			$data['Insurance'] 	= $_POST['Insurance'];
		}else{
			$data['Insurance'] 	= '0';
		}

		if(!empty($_POST['ED'])){
			$data['ED'] 		= $_POST['ED'];
		}else{
			$data['ED'] 		= '0';
		}

		if(!empty($_POST['Freight'])){
			$data['Freight'] 	= $_POST['Freight'];
		}else{
			$data['Freight'] 	= '0';
		}

//print_r($data);exit;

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
			$this->view->states=$this->model->getStates();
		$this->view->Invoice_Select = $this->model->Invoice_Select($id);
		$this->view->render('GstSales/GstSale_Bill_Edit');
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


			if($Invoice_Divijan == '0'){
			
				$this->model->Invoice_without_dis_Print($id);
				
			}else{
				
				$this->model->Invoice_with_dis_Print($id);
				
			}
	}

	public function Invoice_Print1($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
			
				
				$this->model->Invoice_Print1($id);
				
			
	}

	function Invoice_Details(){
		$this->model->Invoice_Details();
	}
	function I_D_GET()
	{
		//$this->model->I_D_GET();	
	}
	
	function Total_Day_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Total_Day_Wise_Reports');	
	}
	
	function Total_Month_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Total_Month_Wise_Reports');	
	}

	function Payment_Pending_Day_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Payment_Pending_Day_Wise_Reports');	
	}

	function payment_pending_data_display_total_days_repo()
	{
		$data = array();
		$data['from'] 	= $_GET['from'];
		$data['to'] 	= $_GET['to'];
		$data['Tax_Type'] 		= $_GET['tax_type'];
		
		if($_GET['tax_type'] == 'Customer'){
			$data['C_ID'] 	= $_GET['C_ID'];
		}

		$data['For_'] 			= $_GET['For_'];
		
		$this->model->payment_pending_data_display_total_days_repo($data);
	}


	function payment_collection_data_display_total_days_repo()
	{
		$data = array();
		$data['from'] 	= $_GET['from'];
		$data['to'] 	= $_GET['to'];
		$data['Tax_Type'] 		= $_GET['tax_type'];
		
		if($_GET['tax_type'] == 'Customer'){
			$data['C_ID'] 	= $_GET['C_ID'];
		}

		$data['For_'] 			= $_GET['For_'];
		
		$this->model->payment_collection_data_display_total_days_repo($data);
	}

	function Payment_Pending_Month_Wise_Reports(){
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Payment_Pending_Month_Wise_Reports');	
	}

	function payment_pending_data_display_total_month_repo(){
		$data = array();
		$data['Select_Month'] = $_GET['Select_Month'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		if($_GET['tax_type'] == 'Customer'){
			$data['C_ID'] 	= $_GET['C_ID'];
		}
		$this->model->payment_pending_data_display_total_month_repo($data);
	}


	function Total_Customer_Wise_Reports()
	{
		$this->view->render('GstSales/Total_Customer_Wise_Reports');	
	}

	function payment_pending_data_display_total_customer_repo()
	{
		$data = array();
		$data['C_ID'] 	= $_GET['C_ID'];
		$this->model->payment_pending_data_display_total_customer_repo($data);
	}


	public function Payment_Collection()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstSales/Payment_Collection');	
	}

	public function Bill_Test()
	{
		$this->model->Bill_Test();
	}
// /END //		
}

