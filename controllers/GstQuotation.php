
<?php

class GstQuotation extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}


	function Upload_Files($rad_code){
		$output_dir = $_SERVER['DOCUMENT_ROOT']."/bheruerp/attachment_uploads/";
 //$rad_code=$_POST['rad_code'];
		if(isset($_FILES["myfile"]))
		{
		    $ret = array();
		 
		    $error =$_FILES["myfile"]["error"];
		   {
		 
		        if(!is_array($_FILES["myfile"]['name'])) //single file
		        {
		            $RandomNum   = time();
                   $ImageName      = str_replace(' ','-',strtolower($_FILES['myfile']['name']));
		            $FileNames=explode(".",$ImageName);
                  $FileName_=$FileNames[0];
                  $FileName=$ImageName;
                    $found=true;
                    $FileCounter=1;
                    while($found)
                    {
                      if(file_exists($output_dir.$FileName))
                      {
                               $FileName=$FileName_.$FileCounter.'.'.$FileNames[1];
                               $found=true;
                               $FileCounter++;
                      }
                      else
                      {
                      	$found=false;
                      }
                    }

		 
		            /*$ImageName      = str_replace(' ','-',strtolower($FileName));
		            $ImageType      = $_FILES['myfile']['type']; //"image/png", image/jpeg etc.
		 
		            $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
		            $ImageExt       = str_replace('.','',$ImageExt);
		            $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);*/
                    


		            $NewImageName = $FileName;
		         
		 			$NewImageNameActual=$FileName;
		 			$data = array();
	 				$data['File_Name'] = $ImageName.'.'.$ImageExt;
	 			
	                
	                move_uploaded_file($_FILES["myfile"]["tmp_name"],$output_dir. $NewImageNameActual);
	                //echo "<br> Error: ".$_FILES["myfile"]["error"];
	 				//$ret[$data['File_Name']]= $output_dir.$NewImageName;
	 				$ret['file_name']=$NewImageName;
	 				$ret['actual_file_name']=$NewImageNameActual;
	 				$id=$this->model->saveAttachmentFile($NewImageName,$NewImageNameActual,$rad_code);
	 				$ret['id']=$id;
		        }
		        else
		        {
		            $fileCount = count($_FILES["myfile"]['name']);
		            for($i=0; $i < $fileCount; $i++)
		            {
		                $RandomNum   = time();

		                 $FileName=$_FILES['myfile']['name'][$i];

                    $found=true;
                    $FileCounter=1;
                    while($found)
                    {
                      if(file_exists($output_dir.$FileName))
                      {
                               $FileName=$FileName.$FileCounter;
                               $found=true;
                               $FileCounter++;
                      }
                      else
                      {
                      	$found=false;
                      }
                    }
		 
		                $ImageName      = str_replace(' ','-',strtolower($FileName));
		                $ImageType      = $_FILES['myfile']['type'][$i]; //"image/png", image/jpeg etc.
		 
		                $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
		                $ImageExt       = str_replace('.','',$ImageExt);
		                $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
		                $NewImageName = $ImageName.'.'.$ImageExt;
		 				$data = array();
						$data['File_Name'] = $ImageName.'.'.$ImageExt;
		 				

		                //$ret[$NewImageName]= $output_dir.$NewImageName;
		                $ret['file_name']=$NewImageName;
	 				$ret['actual_file_name']=$NewImageNameActual;

		                move_uploaded_file($_FILES["myfile"]["tmp_name"][$i],$output_dir.$NewImageNameActual);
		               $id= $this->model->saveAttachmentFile($NewImageName,$NewImageNameActual,$rad_code);
		               $ret['id']=$id;
		            }
		        }
		    }
		    echo json_encode($ret);
		 
		}
	}

	function delete_attachment_file($id)
	{
     $this->model->delete_attachment_file($id);
	}

function Quotation_to_dc($id)
{
	$this->model->Quotation_to_dc($id);
}
function qt_to_inv($id)
{
$this->model->qt_to_inv($id);
}
function qt_to_proforma($id)
{
$this->model->qt_to_proforma($id);
}

public function Customer_Wise_Reports()
{

		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstQuotation/Total_Day_Wise_Reports');	
	
}

function get_max_Quotation_number_by_company($id)
{
$this->model->get_max_Quotation_number_by_company($id);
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

	function qt_Details_Get_(){
		$data = array();
		$data['com'] = $_GET['com'];
		$data['qt_no'] = $_GET['qt_no'];
		$data['it_des'] = $_GET['it_des'];
		$data['for'] = $_GET['for'];
		$this->model->qt_Details_Get_($data);		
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
			$this->view->company_details = $this->model->company_details();
		$this->view->render('GstQuotation/index');
	}

	public function GstQuotation_Entry(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$For = '';
		$this->view->Quotation_Max_Valus = $this->model->Quotation_Max_Valus($For);
		$this->view->company_details = $this->model->company_details_();
		$this->view->states=$this->model->getStates();
		$this->view->render('GstQuotation/GstQuotation_Bill');
	}

	public function Quotation_Save(){
		$data = array();
		$data['Quotation_Number'] 			= $this->model->Quotation_Max_Valus($_POST['For'])+1;
		$data['c_d_id'] 				= $_POST['c_d_id'];
		$data['rand_code'] 				= $_POST['rand_code'];
		$data['Sales_Tax']				= $_POST['Quotation_Tax'];
		$data['Delivery_Challan_No'] 	= $_POST['Delivery_Challan_No'];
		$data['L_R_No'] 				= $_POST['L_R_No'];
		$data['N_B'] 					= $_POST['N_B'];
		$data['Order_No'] 				= $_POST['Order_No'];
		$data['For'] 					= $_POST['For'];
		$data['despatch_to'] 			= $_POST['despatch_to'];
		$data['payment'] 				= $_POST['payment'];
		$data['Quotation_Date'] 				= $_POST['Quotation_Date'];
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
		
		
		
		$this->model->Quotation_Save($data);		
	
	}

	public function Customer_Details_Get_Unit_Wise(){
		$c_d_id = $_GET['c_d_id'];
		$this->model->Customer_Details_Get_Unit_Wise($c_d_id);
	}

	public function max_Quotation_val(){
		$For = '';
		$this->model->Quotation_Max_Valus($For);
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

	public function Quotation_Update(){
		$data = array();
 
		$data['id_'] 					= $_POST['id_'];
		$data['Quotation_Number'] 			= $_POST['Quotation_Number'];
		$data['c_d_id'] 				= $_POST['c_d_id'];
		$data['Sales_Tax']				= $_POST['Sales_Tax'];
		$data['Delivery_Challan_No'] 	= $_POST['Delivery_Challan_No'];
		$data['L_R_No'] 				= $_POST['L_R_No'];
		$data['N_B'] 					= $_POST['N_B'];
		$data['Order_No'] 				= $_POST['Order_No'];
		$data['For'] 					= $_POST['For'];
		$data['despatch_to'] 			= $_POST['despatch_to'];
		$data['payment'] 				= $_POST['payment'];
		$data['Quotation_Date'] 				= $_POST['Quotation_Date'];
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

		$this->model->Quotation_Update($data);
	}

	
	public function Quotation_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Quotation_Delete($id);
	}

	function invice_get_data_all(){
		$Name_Mobile = $_GET['Name_Mobile'];
		$Quotation_No = $_GET['Quotation_No'];
		$this->model->invice_get_data_all($Name_Mobile,$Quotation_No);
		
	}

	public function Quotation_edit_approval($id){
		$this->model->Quotation_edit_approval($id);
	}
	public function uncheck_qt($id){
		$this->model->uncheck_qt($id);
	}

	public function Quotation_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
			$this->view->states=$this->model->getStates();
		$this->view->Quotation_Select = $this->model->Quotation_Select($id);

		//print_r($this->view->Quotation_Select['customer_multiple_and_units_all_data']);exit;

		$this->view->render('GstQuotation/GstQuotation_Bill_Edit');
	}

	public function Quotation_Print($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
			$idx=explode(".",$id);
			$Quotation_Divijan = $this->model->Quotation_Divijan($idx[0]);


			if($Quotation_Divijan == '0'){
			
				$this->model->Quotation_without_dis_Print($idx[0]);
				//echo 'hhh';exit;
				
			}else{
				
				$this->model->Quotation_with_dis_Print($idx[0]);
				
			}
	}

	public function Quotation_Sent_Email_And_Sms($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_send_email']==0)
			{
$this->view->render('denied/index');
return false;
			}
			$ids = explode('||', $id);
		$Quotation_Divijan = $this->model->Quotation_Divijan($ids[0]);


			if($Quotation_Divijan == '0'){
			
				$this->model->Quotation_Sent_without_dis($ids[0],$ids[1],$ids[2]);
				
			}else{
				
				$this->model->Quotation_Sent_with_dis($ids[0],$ids[1],$ids[2]);
				
			}
	}

	function Quotation_Details(){
		$this->model->Quotation_Details();
	}
	function I_D_GET()
	{
		//$this->model->I_D_GET();	
	}
	
	function Total_Day_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstQuotation/Total_Day_Wise_Reports');	
	}
	
	function Total_Month_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstQuotation/Total_Month_Wise_Reports');	
	}

	function Payment_Pending_Day_Wise_Reports()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->render('GstQuotation/Payment_Pending_Day_Wise_Reports');	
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
		$this->view->render('GstQuotation/Payment_Pending_Month_Wise_Reports');	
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
		$this->view->render('GstQuotation/Total_Customer_Wise_Reports');	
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
		$this->view->render('GstQuotation/Payment_Collection');	
	}

	public function Bill_Test()
	{
		$this->model->Bill_Test();
	}
// /END //		
}

