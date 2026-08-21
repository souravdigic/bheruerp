<?php

class Convert extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function qt_convert_to_ti(){
		$this->view->Invoice_Max_Valus = $this->model->Invoice_Max_Valus();
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Convert/qt_convert_to_ti');
	}

	function eqr_convert_to_qt()
	{
		$this->view->company_details = $this->model->company_details();
		$this->view->Quotation_Max_Valus = $this->model->Quotation_Max_Valus();
		$this->view->render('Convert/eqr_convert_to_qt');
	}

	function enq_no_sent()
	{
		$data = array();
		$data['rad_code'] = $_POST['rad_code'];
		$data['Enquiry_No'] = $_POST['Enquiry_No'];
		$data['Company_Name'] = $_POST['Company_Name'];
		$data['Customer_Name'] = $_POST['Customer_Name'];
		$data['TIN_Number'] = $_POST['TIN_Number'];
		$data['CST_Number'] = $_POST['CST_Number'];
		$data['Company_Code'] = $_POST['Company_Code'];
		$data['ECC_Number'] = $_POST['ECC_Number'];
		$data['Area_Location'] = $_POST['Area_Location'];
		$data['Country'] = $_POST['Country'];
		$data['State'] = $_POST['State'];
		$data['City'] = $_POST['City'];
		$data['Department_Name'] = $_POST['Department_Name'];
		$data['Ref_No'] = $_POST['Ref_No'];
		$data['Address'] = $_POST['Address'];
		$data['Mobile_Number'] = $_POST['Mobile_Number'];
		$data['Landline_Number'] = $_POST['Landline_Number'];
		$data['Fax'] = $_POST['Fax'];
		$data['Email'] = $_POST['Email'];
		$data['Pin_Code'] = $_POST['Pin_Code'];
		$data['Landmark'] = $_POST['Landmark'];
		
		$data['Customer_Details_'] = $_POST['Customer_Details_'];
		
		$data['c_d_id'] = $_POST['c_d_id'];
		$data['Quotation_Date'] = $_POST['Quotation_Date'];
		$data['Quotation_Start_Text'] = $_POST['Quotation_Start_Text'];
		$data['Email_Subject_Text'] = $_POST['Email_Subject_Text'];
		$data['Discount'] = $_POST['Discount'];
		$data['P_F'] = $_POST['P_F'];
		$data['Excise_Duty'] = $_POST['Excise_Duty'];
		$data['CESS'] = $_POST['CESS'];
		$data['Payment'] = $_POST['Payment'];
		$data['Sales_Tax'] = $_POST['Sales_Tax'];
		$data['Freight'] = $_POST['Freight'];
		$data['Validity'] = $_POST['Validity'];
		$data['Note_1'] = $_POST['Note_1'];
		$data['Dely_Period'] = $_POST['Dely_Period'];
		$data['For'] = $_POST['For'];
		
		$data['Sez_Zone'] = $_POST['Sez_Zone'];
		$data['Cst'] 	= $_POST['cst'];
		$data['Mepz_Zone'] = $_POST['Mepz_Zone'];
		$data['Green_Card'] = $_POST['Green_Card'];
		
		$data['Note_2'] = '';
		$data['Price_Type'] = $_POST['Price_Type'];
		$this->model->Quotation_Save($data);
	}

	function qt_no_sent(){
		$data = array();
		$data['Quotation_No'] 			= $_POST['Quotation_No'];
		$data['Bill_Number'] 			= $this->model->Invoice_Max_Valus()+1;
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
	 				$data['Quotation_Id'] = $_GET['rad_code'];
	 				$data['File_Name'] = $ImageName.'.'.$ImageExt;
	 				/*Images Data Insert*/
	 				$this->model->Attachments_Files_Data_Insert($data);
	                /*Images Data Insert End*/
	                
	                move_uploaded_file($_FILES["myfile"]["tmp_name"],$output_dir. $NewImageName);
	                //echo "<br> Error: ".$_FILES["myfile"]["error"];
	 				$ret[$fileName]= $output_dir.$NewImageName;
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
		 				$data['Quotation_Id'] = $_GET['rad_code'];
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

// /END //
}