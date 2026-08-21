<?php

class Iap_items extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->render('iap/index');
	}
	
	
	

	public function Items_Details(){
		$this->model->Items_Details();
	}
	
	public function export_to_excel($id){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$value = $id;
		$exe = $this->model->export_to_excel($value);

          
	}
	
	function Get_Item_Info(){
		$term = $_GET['term'];
	
		$this->model->Get_Item_Info($term);
	}
	function Get_Item_(){
		$Get_Item_ = $_GET['Product'];
		$this->model->Get_Item_($Get_Item_);
	}
	
	public function Items_Edit($id){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->Items_Select = $this->model->Items_Select($id);
		$this->view->render('iap/Items_Edit');
	}

	public function Update_Items($id){
		$data = array();

		$data['Brands'] = $this->clean($_POST['Brands']);
		$data['part_no'] = $this->clean($_POST['part_no']);
		$data['Item_Name'] = $this->clean($_POST['Item_Name']);
		$data['Item_Description'] = $this->clean($_POST['Item_Description']);
		$data['purchase_date'] = $this->clean($_POST['purchase_date']);
		$data['purchase_invoice_no'] = $this->clean($_POST['purchase_invoice_no']);
		$data['box'] = $this->clean($_POST['box']);
		$data['qty'] = $this->clean($_POST['qty']);
		$data['godown'] = $this->clean($_POST['godown']);
		$data['price'] = $this->clean($_POST['price']);
		$data['dead_stock'] = $this->clean($_POST['dead_stock']);
		$data['stock_minimum_quantity'] = $this->clean($_POST['stock_minimum_quantity']);
		$data['stock_maximum_quantity'] = $this->clean($_POST['stock_maximum_quantity']);

		$data['mrp'] = $this->clean($_POST['mrp']);

		if(!empty($_FILES["file"]["name"])){
			$data['files_'] = $_FILES["file"]["name"];
			
			ini_set('memory_limit', '-1');
			$image_folder = $_SERVER['DOCUMENT_ROOT']."/IapERP/uploads/iap/";
			$tmp_name = $_FILES["file"]["tmp_name"];
	        $name = $_FILES["file"]["name"];
	        move_uploaded_file($tmp_name, "$image_folder/$name");

		}else{
			$data['files_'] = '';
		}
		$data['id'] = $id;
		$this->model->Update_Items($data);
	}

	public function Items_Delete($id){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Items_Delete($id);
	}

	function Items_File_Upload(){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_bulk_item_upload($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->render('iap/Items_File_Upload');
	}

	public function Items_Add(){
		$emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->render('iap/Items_Add');	
	}

	public function Insert_Items()
	{
		$data = array();

		$data['Brands'] = $this->clean($_POST['Brands']);
		$data['part_no'] = $this->clean($_POST['part_no']);
		$data['Item_Name'] = $this->clean($_POST['Item_Name']);
		$data['Item_Description'] = $this->clean($_POST['Item_Description']);
		$data['purchase_date'] = $this->clean($_POST['purchase_date']);
		$data['purchase_invoice_no'] = $this->clean($_POST['purchase_invoice_no']);
		$data['box'] = $this->clean($_POST['box']);
		$data['qty'] = $this->clean($_POST['qty']);
		$data['godown'] = $this->clean($_POST['godown']);
		$data['price'] = $this->clean($_POST['price']);
		$data['dead_stock'] = $this->clean($_POST['dead_stock']);
		$data['stock_minimum_quantity'] = $this->clean($_POST['stock_minimum_quantity']);
		$data['stock_maximum_quantity'] = $this->clean($_POST['stock_maximum_quantity']);

		$data['mrp'] = $this->clean($_POST['mrp']);

		if(!empty($_FILES["file"]["name"])){
			$data['files_'] = $_FILES["file"]["name"];
			
			ini_set('memory_limit', '-1');
			$image_folder = $_SERVER['DOCUMENT_ROOT']."/IapERP/uploads/iap/";
			$tmp_name = $_FILES["file"]["tmp_name"];
	        $name = $_FILES["file"]["name"];
	        move_uploaded_file($tmp_name, "$image_folder/$name");

		}else{
			$data['files_'] = '';
		}
		$this->model->Insert_Items($data);
	}
	function Xls_Files_Data_Save(){
		ini_set('memory_limit', '-1');
		$image_folder = $_SERVER['DOCUMENT_ROOT']."/IapERP/files/xls_files/";
		$tmp_name = $_FILES["xls_file"]["tmp_name"];
        $name = $_FILES["xls_file"]["name"];
        move_uploaded_file($tmp_name, "$image_folder/$name");

		set_include_path(get_include_path() . PATH_SEPARATOR . 'Classes/');

		/** PHPExcel_IOFactory */
		include 'Classes/PHPExcel/IOFactory.php';

		
		$inputFileName = $image_folder.$_FILES['xls_file']['name'];  // File to read
		//echo 'Loading file ',pathinfo($inputFileName,PATHINFO_BASENAME),' using IOFactory to identify the format<br />';
		try {
			$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
		} catch(Exception $e) {
			die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
		}
		$sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
		//print_r($sheetData);
		$brand = $_POST['Brands'];
		$brands = explode('---', $brand);
		$all_data = '';
		foreach($sheetData as $rec){
			$this->model->Item_Xlsx_file_Data_Insert($this->clean($rec['A']),$this->clean($rec['B']),$this->clean($rec['C']),$this->clean($rec['D']),$this->clean($rec['E']),$brands[1],$brands[0],$this->clean($rec['G']),$this->clean($rec['H']));
		}
		//$all_data = substr($all_data, 0,-1);
		Session::set('Success' ,'Successfully Added');
		header('Location:'.URL.'Items');
	}
	
	function clean($string) {
		return trim($string);
	}

	function principles_data_send_to_db(){
		$data = array();
		$data['category_'] = substr($_GET['category_'],0,-4);
		$data['value_'] = substr($_GET['value_'],0,-4);
		$data['Item_Code'] = $_GET['Item_Code'];
		$data['count_val'] = $_GET['count_val'];
		$this->model->principles_data_send_to_db($data);
	}

	function Items_Principles_Data_Delete($id){

		$data = array();

		$data['i_id'] = $id;
		$this->model->Items_Principles_Data_Delete($data);
	}
	
	function get_item_data()
	{
		
		$term = $_GET['term'];
		$this->model->get_item_data($term);
		
	}


// /END //		
}