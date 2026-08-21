<?php  

class Sales extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();
Auth::HandleLogin();
	}

	function index() {
		$this->view->render('Sales/index');
	}
function invice_get_data_all(){
		$Name_Mobile = $_GET['Name_Mobile'];
		$Invoice_No = $_GET['Invoice_No'];
		$this->model->invice_get_data_all($Name_Mobile,$Invoice_No);
		
	}
	public function Sale_Bill(){
$For = '';
		$this->view->Invoice_Max_Valus = $this->model->Invoice_Max_Valus($For);
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Sale_Bill');
	}


	public function Invoice_Save(){
		$data = array();
		$data['Bill_Number'] 			= $this->model->Invoice_Max_Valus($_POST['For'])+'1';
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



		$this->model->Invoice_Save($data);
	}

	public function max_invoice_val(){
$For = '';
		$this->model->Invoice_Max_Valus($For);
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
		

		$data['Order_No_Date'] 			  = $_POST['Order_No_Date'];
		$data['L_R_No_Date'] 			  = $_POST['L_R_No_Date'];
		$data['Delivery_Challan_No_Date'] = $_POST['Delivery_Challan_No_Date'];
		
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

		$this->model->Invoice_Update($data);
	}

	public function Invoice_Delete($id){
		$this->model->Invoice_Delete($id);
	}

	public function invoice_edit_approval($id){
		$this->model->invoice_edit_approval($id);
	}
	
	public function Invoice_Edit($id){
		$this->view->Invoice_Select = $this->model->Invoice_Select($id);
		$this->view->render('Sales/Sale_Bill_Edit');
	}

	public function Invoice_Print($id){
			$Invoice_Divijan = $this->model->Invoice_Divijan($id);
			if($Invoice_Divijan == '0'){
				$this->model->Invoice_without_dis_Print($id);
			}else{
				$this->model->Invoice_with_dis_Print($id);
			}
	}

	function Invoice_Details(){
		$this->model->Invoice_Details();
	}

	
function data_display_total_days_repo(){
		$data = array();
		$data['From'] = $_GET['from'];
		$data['To'] = $_GET['to'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		$this->model->data_display_total_days_repo($data);
	}
	
function Total_Day_Wise_Reports()
	{
$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Total_Day_Wise_Reports');	
	}
	function I_D_GET()
	{
		$this->model->I_D_GET();	
	}
function data_display_total_month_repo()
	{
		$data = array();
		$data['Select_Month'] = $_GET['Select_Month'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		
		$this->model->data_display_total_month_repo($data);
	}
function Total_Month_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Total_Month_Wise_Reports');	
	}

function Payment_Pending_Day_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Payment_Pending_Day_Wise_Reports');	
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
function Payment_Pending_Month_Wise_Reports(){
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Sales/Payment_Pending_Month_Wise_Reports');	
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
		$this->view->render('Sales/Total_Customer_Wise_Reports');	
	}

	function payment_pending_data_display_total_customer_repo()
	{
		$data = array();
		$data['C_ID'] 	= $_GET['C_ID'];
		$this->model->payment_pending_data_display_total_customer_repo($data);
	}

public function Bill_Test()
	{
		$this->model->Bill_Test();
	}

// /END //		
}



