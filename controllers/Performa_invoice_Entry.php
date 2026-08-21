<?php

class Performa_invoice_Entry extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}


function proforma_to_inv($id)
	{
		echo "You can not Convert!!!";exit;
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
	   $this->model->convert_proforma_to_invoice($id);
		
		
		
	}
	function index() {
		//echo PasswordHash::hash('admin123');
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details();
		$this->view->Performa_invoice_Details = $this->model->Performa_invoice_Details();
		$this->view->render('Performa_invoice_Entry/index');
	}

	function PI_No_Details_Get_(){
		$data = array();
		$data['qt_no'] = $_GET['qt'];
		$this->model->Qt_No_Details_Get_($data);
	}

	public function Performa_invoice_Follow_Up($id){
		$this->model->Performa_invoice_Follow_Up($id);
	}

	function Performa_invoice_Details_Get(){
		$this->model->Performa_invoice_Details_Get();
	}

	function Get_Item_Info(){
		$term = $_GET['term'];
		$this->model->Get_Item_Info($term);
	}

	function qt_Details_Get_(){
		$data = array();
		$data['com'] = $_GET['com'];
		$data['qt_no'] = $_GET['qt_no'];
		$data['it_des'] = $_GET['it_des'];
		$data['for'] = $_GET['for'];
		$this->model->qt_Details_Get_($data);		
	}

	function pi_Details_Get_(){
		$data = array();
		$data['com'] = $_GET['com'];
		$data['qt_no'] = $_GET['qt_no'];
		$data['it_des'] = $_GET['it_des'];
		$data['for'] = $_GET['for'];
		$this->model->qt_Details_Get_($data);		
	}

	public function Upload_Xls(){
		$output_dir = $_SERVER['DOCUMENT_ROOT']."/AdminERP/uploads/";
 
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
	 				$data['Performa_invoice_Id'] = $_GET['rad_code'];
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
		 				$data['Performa_invoice_Id'] = $_GET['rad_code'];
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

	public function Add_Performa_invoice_To_Customer_(){
		$data = array();
		$data['rad_code'] = $_POST['rad_code'];
		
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


		$data['c_d_id'] = $_POST['c_d_id'];
		$data['Mr_Ms'] = $_POST['Mr_Ms'];
		$data['Person_Name'] = $_POST['Person_Name'];
		$data['Performa_invoice_Date'] = $_POST['Performa_invoice_Date'];
		$data['Performa_invoice_Start_Text'] = $_POST['Performa_invoice_Start_Text'];
		$data['Email_Subject_Text'] = $_POST['Email_Subject_Text'];
		$data['SMS_Text'] = $_POST['SMS_Text'];

		$data['QT_No'] = $_POST['QT_No'];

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
		$data['Note_2'] = '';

		$data['Sez_Zone'] = $_POST['Sez_Zone'];
		$data['Cst'] 	= $_POST['cst'];
		$data['Mepz_Zone'] = $_POST['Mepz_Zone'];
		$data['Green_Card'] = $_POST['Green_Card'];

		$this->model->Add_Performa_invoice_To_Customer_($data);
	}

	public function Attach_Performa_invoice_To_Customer(){
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Performa_invoice_Entry/Attach_Performa_invoice_To_Customer');
	}

	public function add_emails_(){
		$data = array();
		$data['add_emails'] = $_GET['values'];
		$data['rand_code'] 	= $_GET['rand_code'];
		$data['count_'] 	= $_GET['count_'];
		$data['add_emails_'] = substr($data['add_emails'], 0,-4);
		$this->model->add_emails_database($data);
	}

	public function Performa_invoice_Save(){

		$data = array();
		$data['rad_code'] = $_POST['rad_code'];
		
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
		$data['Performa_invoice_Date'] = $_POST['Performa_invoice_Date'];
		$data['Performa_invoice_Start_Text'] = $_POST['Performa_invoice_Start_Text'];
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
		//$data['Catalog_Files'] = $_FILES['Catalog_Files'];
		$this->model->Performa_invoice_Save($data);

	}

	public function Performa_invoice_Update($id){
		$data = array();
		$data['q_id'] = $id;
		$data['rad_code'] = $_POST['rad_code'];
		
		$data['supplier_code'] = $_POST['supplier_code'];
		$data['Performa_invoice_Date'] = $_POST['Performa_invoice_Date'];
		$data['Performa_invoice_Number'] = $_POST['Performa_invoice_Number'];
		$data['Email_Subject_Text'] = $_POST['Email_Subject_Text'];
		
		$data['Performa_invoice_Start_Text'] = $_POST['Performa_invoice_Start_Text'];

		$data['Customer_Details_'] = $_POST['Customer_Details_'];

		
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
		$data['Note_2'] = '';

		$data['Sez_Zone'] = $_POST['Sez_Zone'];
		$data['Cst'] 	= $_POST['cst'];
		$data['Mepz_Zone'] = $_POST['Mepz_Zone'];
		$data['Green_Card'] = $_POST['Green_Card'];
		$data['Price_Type'] = $_POST['Price_Type'];
		$this->model->Performa_invoice_Update($data);
	}

	public function Add_Performa_invoice_(){
			echo "You can not add OLD Proforma";exit;
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->company_details = $this->model->company_details_();
		$this->view->Performa_invoice_Max_Valus = $this->model->Performa_invoice_Max_Valus();
		$this->view->render('Performa_invoice_Entry/Add_Performa_invoice_');	
	}

	public function Performa_invoice_Print($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Performa_invoice_Print($id);
	}

	public function _Edit_Print($id){
		$this->model->Performa_invoice_Edit_Print($id);
	}

	public function Get_Customer(){
		$value = $_GET['term'];
		$this->model->Get_Customer($value);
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

	public function item_delete_(){
		$data = array();
		$id = $_GET['id'];
		$id_ = explode('---', $id);
		$data['item_id'] = $id_[0];
		$data['rad_code'] = $id_[1];
		$this->model->item_delete_($data);
	}

	public function Get_Items(){
		$value = $_GET['term'];
		$this->model->Get_Items($value);	
	}

	public function delete_catalog_file_(){
		$id = $_GET['id'];
		$this->model->delete_catalog_file_($id);
		
		$imagefile = $_SERVER['DOCUMENT_ROOT']."/Admin/uploads/".$_GET['title'];
		unlink($imagefile);
	}

	public function delete_emails_(){
		$id = $_GET['id'];
		$this->model->delete_emails_($id);
	}

	public function Performa_invoice_Edit($id){

		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Performa_invoice_Data_Display = $this->model->Performa_invoice_Data_Display($id); 
		$this->view->render('Performa_invoice_Entry/Performa_invoice_Edit');	
	}

	public function Performa_invoice_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Performa_invoice_Delete($id); 
		$this->view->render('Performa_invoice_Entry/Performa_invoice_Edit');	
	}

	public function Performa_invoice_Sent_Email_And_Sms($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_send_email']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Performa_invoice_Sent_Email_And_Sms($id);
	}

	public function add_items_data_update(){
		$data = array();
		$data['item_id'] = $_GET['item_id'];
        $item_name = str_replace('_yash_', '#', $_GET['item_name']);
        $item_name = str_replace('_and_', '&', $item_name);
        $item_name = str_replace('_percentage_', '%', $item_name);
        $data['item_name'] = str_replace('_plus_', '+', $item_name);
        $data['qty'] = $_GET['qty'];
        $data['rate'] = $_GET['rate'];
        $description = str_replace('_yash_', '#', $_GET['description']);
        $description = str_replace('_and_', '&', $description);
        $description = str_replace('_percentage_', '%', $description);
        $data['description'] = str_replace('_plus_', '+', $description);
        $data['del_period'] = $_GET['del_period'];
        $data['total'] = $_GET['total'];
        $data['rad_code'] = $_GET['rad_code'];
        $data['dis'] = $_GET['dis'];
        $data['dis_price'] = $_GET['dis_price'];
        $data['with_dis'] = $_GET['with_dis'];
        $data['Item_Main_Id'] = $_GET['Item_Main_Id'];
        $this->model->add_items_data_update($data);
	}

	function Performa_invoice_Data_just(){
		$this->model->Performa_invoice_Data_just();
	}
	/*Have To Upload These Functions 30-01-2015*/
	function Performa_invoice_Emails_Get(){
		$unit_select_ = $_GET['unit_select_'];
		$this->model->Performa_invoice_Emails_Get($unit_select_);
	}

	public function uncheck_qt($id){
		$this->model->uncheck_qt($id);
	}

	public function Customer_Details_Get_Unit_Wise(){
		$c_d_id = $_GET['c_d_id'];
		$this->model->Customer_Details_Get_Unit_Wise($c_d_id);
	}
	public function get_data_from_excel()
	{
		
		$arr_data = array();
		
	
		if(isset($_FILES['item_add_from_excel']))
		{
	   if($_FILES['item_add_from_excel']['error']==0)
	   {
		$target_file = '';
		
		$target_dir = "./files/";
        $target_file = $target_dir . 'test.xlsx';
		
		move_uploaded_file($_FILES["item_add_from_excel"]["tmp_name"], $target_file);
		
		$file = './files/test.xlsx';
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');


require_once './Classes/PHPExcel.php';

$header = "";

$objPHPExcel = PHPExcel_IOFactory::load($file);

$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

foreach ($cell_collection as $cell) {
    $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
    $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
    $data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();
    //header will/should be in row 1 only. of course this can be modified to suit your need.
    if ($row == 1) {
        $header[$row][$column] = $data_value;
    } else {
        $arr_data[$row][$column] = $data_value;
    }
}
	   }
		}

$this->view->values = $arr_data;

	$this->view->company_details = $this->model->company_details();
		$this->view->Performa_invoice_Max_Valus = $this->model->Performa_invoice_Max_Valus();
		$this->view->render('Performa_invoice_Entry/Add_Performa_invoice_');			
	}





public function get_data_from_excel_edit($id)
	{
		
		$arr_data = array();
		
	
		if(isset($_FILES['item_add_from_excel']))
		{
	   if($_FILES['item_add_from_excel']['error']==0)
	   {
		$target_file = '';
		
		$target_dir = "./files/";
        $target_file = $target_dir . 'test.xlsx';
		
		move_uploaded_file($_FILES["item_add_from_excel"]["tmp_name"], $target_file);
		
		$file = './files/test.xlsx';
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');


require_once './Classes/PHPExcel.php';

$header = "";

$objPHPExcel = PHPExcel_IOFactory::load($file);

$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

foreach ($cell_collection as $cell) {
    $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
    $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
    $data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();
    //header will/should be in row 1 only. of course this can be modified to suit your need.
    if ($row == 1) {
        $header[$row][$column] = $data_value;
    } else {
        $arr_data[$row][$column] = $data_value;
    }
}
	   }
		}

$this->view->values = $arr_data;
$this->view->id = $id;
	$this->view->Performa_invoice_Data_Display = $this->model->Performa_invoice_Data_Display($id); 
		$this->view->render('Performa_invoice_Entry/Performa_invoice_Edit');			
	}



// /END //		
}