<?php

class Send_Enquiry extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();

		Auth::HandleLogin();

	}
	function convert_to_purchase($id)
{
$this->model->convert_to_purchase($id);


}

	function index() {

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}

		$this->view->render('Send_Enquiry/index');
	}

	public function Get_Supplier(){
		$value = $_GET['term'];
		$this->model->Get_Supplier($value);
	}

	public function GetEnquiryRecords(){
		$this->model->GetEnquiryRecords();
	}

	public function GetEnquiryRecordsByCom(){
		$id = $_GET['id'];
		$this->model->GetEnquiryRecordsByCom($id);
	}

	public function Add_Enquiry_(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details__();
		$this->view->Enquiry_Max_Valus = $this->model->Enquiry_Max_Valus();
		$this->view->render('Send_Enquiry/Add_Enquiry_');	
	}


	public function Enquiry_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Enquiry_Data_Display = $this->model->Enquiry_Data_Display($id); 
		$this->view->render('Send_Enquiry/Enquiry_Edit');	
	}

	public function add_emails_(){
		$data = array();
		$data['add_emails'] = $_GET['values'];
		$data['rand_code'] 	= $_GET['rand_code'];
		$data['count_'] 	= $_GET['count_'];
		$data['add_emails_'] = substr($data['add_emails'], 0,-4);
		$this->model->add_emails_database($data);
	}

	function Get_Supplier_Emails(){
		$value = $_GET['term'];
		$this->model->Get_Supplier_Emails($value);
	}

	function Enquiry_Update($id){
		$data = array();
		$data['e_id'] = $id;
		$data['Mr_Ms'] = $_POST['Mr_Ms'];
		$data['Enquiry_Date'] = $_POST['Enquiry_Date'];
		$data['Email_Subject_Text'] = $_POST['Email_Subject_Text'];
		$data['Enquiry_Start_Text'] = $_POST['Enquiry_Start_Text'];
		$data['Rad_Code'] = $_POST['rad_code'];
		$data['SMS_Text'] = $_POST['SMS_Text'];
		$data['Note_1'] = $_POST['Note_1'];
		$data['For'] = $_POST['For'];
		$this->model->Enquiry_Update($data);
	}

	public function Enquiry_Save(){
		$data = array();
		$data['rad_code'] 			= $_POST['rad_code'];
		
		$data['Company_Name'] 		= $_POST['Company_Name'];
		$data['TIN_Number'] 		= $_POST['TIN_Number'];
		$data['CST_Number'] 		= $_POST['CST_Number'];
		$data['Supplier_Code'] 		= $_POST['Supplier_Code'];
		$data['ECC_Number'] 		= $_POST['ECC_Number'];
		$data['Area_Location'] 		= $_POST['Area_Location'];
		$data['Country'] 			= $_POST['Country'];
		$data['State'] 				= $_POST['State'];
		$data['City'] 				= $_POST['City'];
		$data['Department_Name'] 	= $_POST['Department_Name'];
		$data['Ref_No'] 			= $_POST['Ref_No'];
		$data['Address'] 			= $_POST['Address'];
		
		$data['Supplier_Name'] 		= $_POST['Supplier_Name'];
		$data['Mobile_Number'] 		= $_POST['Supplier_Mobile'];
		$data['Email'] 				= $_POST['Supplier_Email'];
		$data['Mr_Ms'] 				= $_POST['Mr_Ms'];
		$data['Person_Name'] 		= $_POST['Person_Name'];
		
		if(isset($_POST['sup_info_'])){
			if(count($_POST['sup_info_']) == 0){
				$data['sup_info_'] = 'N/A';
			}else{
				$data['sup_info_'] = $_POST['sup_info_'];
			}
		}else{
			$data['sup_info_'] = 'N/A';
		}

		$data['Landline_Number'] 	= $_POST['Landline_Number'];
		$data['Fax'] 				= $_POST['Fax'];
		$data['Pin_Code'] 			= $_POST['Pin_Code'];
		$data['Landmark'] 			= $_POST['Landmark'];		
		$data['Brands'] 			= $_POST['Brands'];

		$data['s_d_id'] 			= $_POST['s_d_id'];
		$data['Enquiry_Date'] 		= $_POST['Enquiry_Date'];
		$data['Enquiry_Start_Text'] = $_POST['Enquiry_Start_Text'];
		$data['Email_Subject_Text'] = $_POST['Email_Subject_Text'];
		$data['SMS_Text'] 			= $_POST['SMS_Text'];
		/*$data['P_F'] 				= $_POST['P_F'];
		$data['Excise_Duty'] 		= $_POST['Excise_Duty'];
		$data['CESS'] 				= $_POST['CESS'];
		$data['Payment'] 			= $_POST['Payment'];
		$data['Sales_Tax'] 			= $_POST['Sales_Tax'];
		$data['Freight'] 			= $_POST['Freight'];
		$data['Validity'] 			= $_POST['Validity'];*/
		$data['Note_1'] 			= $_POST['Note_1'];
		$data['For'] 				= $_POST['For'];
		/*$data['Dely_Period'] 		= $_POST['Dely_Period'];
		$data['Cst'] 				= $_POST['cst'];*/


		$this->model->Enquiry_Save($data);
	}

	public function Enquiry_Sent_Email_And_Sms($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_send_email']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Enquiry_Sent_Email_And_Sms($id);
	}

	public function Enquiry_Print($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Enquiry_Print($id);
	}

	public function Upload_Xls(){
		$output_dir = $_SERVER['DOCUMENT_ROOT']."/Admin/uploads/";
 
		if(isset($_FILES["myfile"]))
		{
		    $ret = array();
		 
		    $error =$_FILES["myfile"]["error"];
		   {
		 
		        if(!is_array($_FILES["myfile"]['name'])) //single file
		        {
		            $RandomNum   = time();
		 
		            $ImageName      = str_replace(' ','-',strtolower($_FILES['myfile']['name']));
		            $ImageType      = $_FILES['myfile']['type']; //"image/png", image/jpeg etc.
		 
		            $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
		            $ImageExt       = str_replace('.','',$ImageExt);
		            $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
		            $NewImageName = $_GET['rad_code'].'_'.$ImageName.'.'.$ImageExt;
		 			
		 			$data = array();
	 				$data['Enquiry_Id'] = $_GET['rad_code'];
	 				$data['File_Name'] = $ImageName.'.'.$ImageExt;
	 				/*Images Data Insert*/
	 				$this->model->Attachments_Files_Data_Insert($data);
	                /*Images Data Insert End*/
	                
	                move_uploaded_file($_FILES["myfile"]["tmp_name"],$output_dir. $NewImageName);
	                //echo "<br> Error: ".$_FILES["myfile"]["error"];
	 				//$ret[$fileName]= $output_dir.$NewImageName;
		        }
		        else
		        {
		            $fileCount = count($_FILES["myfile"]['name']);
		            for($i=0; $i < $fileCount; $i++)
		            {
		                $RandomNum   = time();
		 
		                $ImageName      = str_replace(' ','-',strtolower($_FILES['myfile']['name'][$i]));
		                $ImageType      = $_FILES['myfile']['type'][$i]; //"image/png", image/jpeg etc.
		 
		                $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
		                $ImageExt       = str_replace('.','',$ImageExt);
		                $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
		                $NewImageName = $_GET['rad_code'].'_'.$ImageName.'.'.$ImageExt;
		 				$data = array();
		 				$data['Enquiry_Id'] = $_GET['rad_code'];
		 				$data['File_Name'] = $ImageName.'.'.$ImageExt;
		 				/*Images Data Insert*/
		 				$this->model->Attachments_Files_Data_Insert($data);
		                /*Images Data Insert End*/

		                $ret[$NewImageName]= $output_dir.$NewImageName;
		                move_uploaded_file($_FILES["myfile"]["tmp_name"][$i],$output_dir.$NewImageName);
		            }
		        }
		    }
		    echo json_encode($ret);
		 
		}
	}

	function Enquiry_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Enquiry_Delete($id);
	}
}