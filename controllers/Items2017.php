<?php

class Items2017 extends Controller {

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


		$this->view->render('Items2017/index');
	}

	public function Items2017_Details(){
		$this->model->Items2017_Details();
	}
	
	function Get_Item_Info(){
		$term = $_GET['term'];
		$this->model->Get_Item_Info($term);
	}
	function Get_Item_(){
		$Get_Item_ = $_GET['Product'];
		$this->model->Get_Item_($Get_Item_);
	}
	
	public function Items2017_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}

		$this->view->Brands = $this->model->Brands();
		$this->view->Items2017_Select = $this->model->Items2017_Select($id);
		//print_r($this->view->Items2017_Select);exit;
		$this->view->render('Items2017/Items2017_Edit');
	}

	public function Update_Items2017($id){
		$data = array();
		$data['Item_Name'] = $this->clean($_POST['Item_Name']);
		$data['Item_Description'] = $this->clean($_POST['part_no']);
		$data['brands'] = $_POST['Brands'];
		
		$data['box'] = $this->clean($_POST['box']);
		$data['qty'] = $this->clean($_POST['qty']);
		$data['godown'] = $this->clean($_POST['godown']);

		$data['price'] = $this->clean($_POST['price']);
		$data['Remarks'] = $this->clean($_POST['Remarks']);
		$data['Ex_Qty'] = $this->clean($_POST['ex_qty']);
		$data['Employee_Name'] = $this->clean($_POST['Employee_Name']);

		//print_r($data);
//exit;
				if(!empty($_FILES["file"]["name"])){
			$data['files_'] = $_FILES["file"]["name"];
			
			ini_set('memory_limit', '-1');
			$image_folder = $_SERVER['DOCUMENT_ROOT']."/deltongroupquotation/uploads/";
			$tmp_name = $_FILES["file"]["tmp_name"];
	        $name = $_FILES["file"]["name"];
	        move_uploaded_file($tmp_name, "$image_folder/$name");

		}else{
			$data['files_'] = '';
		}
		$data['id'] = $id;
		$this->model->Update_Items2017($data);
	}

	public function Items2017_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->Items2017_Delete($id);
	}

	function Items2017_File_Upload(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_bulk_item_upload($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->render('Items2017/Items2017_File_Upload');
	}

	public function Items2017_Add(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->render('Items2017/Items2017_Add');	
	}

	public function Insert_Items2017()
	{
		$data = array();
		/*$data['Item_Description'] = $this->clean($_POST['Item_Description']);
		$data['Item_Name'] = $this->clean($_POST['Item_Name']);
		$data['rand_code'] = $_POST['rand_code'];
		$data['Brands'] = $_POST['Brands'];

		$data['Box'] = $this->clean($_POST['box']);
		$data['Qty'] = $this->clean($_POST['qty']);
		$data['Godown'] = $this->clean($_POST['godown']);
		$data['Price'] = $this->clean($_POST['price']);*/

		$data['Item_Name'] = $this->clean($_POST['Item_Name']);
		$data['Item_Description'] = $this->clean($_POST['part_no']);
		$data['brands'] = $_POST['Brands'];
		
		$data['box'] = $this->clean($_POST['box']);
		$data['qty'] = $this->clean($_POST['qty']);
		$data['godown'] = $this->clean($_POST['godown']);

		$data['price'] = $this->clean($_POST['price']);
		$data['Remarks'] = $this->clean($_POST['Remarks']);
		$data['Ex_Qty'] = $this->clean($_POST['ex_qty']);
		if(!empty($_FILES["file"]["name"])){
			$data['files_'] = $_FILES["file"]["name"];
			
			ini_set('memory_limit', '-1');
			$image_folder = $_SERVER['DOCUMENT_ROOT']."/deltongroupquotation/uploads/";
			$tmp_name = $_FILES["file"]["tmp_name"];
	        $name = $_FILES["file"]["name"];
	        move_uploaded_file($tmp_name, "$image_folder/$name");

		}else{
			$data['files_'] = '';
		}
		$this->model->Insert_Items2017($data);
	}
	function Xls_Files_Data_Save(){
		ini_set('memory_limit', '-1');
		$image_folder = $_SERVER['DOCUMENT_ROOT']."/Admin/files/xls_files/";
		$tmp_name = $_FILES["xls_file"]["tmp_name"];
        $name = $_FILES["xls_file"]["name"];
        move_uploaded_file($tmp_name, "$image_folder/$name");
//exit;
		//xls_file
		//Brands
		/** Include path **/
		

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
		/*$brand = $_POST['Brands'];
		$brands = explode('---', $brand);
		$all_data = '';*/
		/*foreach($sheetData as $rec){
			$this->model->Item_Xlsx_file_Data_Insert($this->clean($rec['B']),$this->clean($rec['C']),$this->clean($rec['D']),$this->clean($rec['E']),$brands[1],$brands[0],$this->clean($rec['F']));
		}*/
		foreach($sheetData as $rec){
			$this->model->Item_Xlsx_file_Data_Insert($this->clean($rec['A']),$this->clean($rec['B']),$this->clean($rec['C']),$this->clean($rec['D']));
		}
		//$all_data = substr($all_data, 0,-1);
		Session::set('Success' ,'Successfully Added');
		header('Location:'.URL.'Items2017');
	}
	
	function clean($string) {
		$string = str_replace("'", '', $string);
		$string = str_replace('/', ' bar ', $string); // Replaces all spaces with hyphens.
		$string = str_replace('#', 'yash', $string); // Replaces all spaces with hyphens.
		$string = str_replace('*', 'starphani', $string); // Replaces all spaces with hyphens.
		$string = str_replace(',', 'kamaphani', $string); // Replaces all spaces with hyphens.
		$string_val = preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
		$string_val_y = str_replace('yash', '#', $string_val); // Replaces all spaces with hyphens.
		$string_val_ = str_replace(' bar ', '/', $string_val_y); // Replaces all spaces with hyphens.
		$string_val_s = str_replace('starphani', '*', $string_val_); // Replaces all spaces with hyphens.
		$string_val_k = str_replace('kamaphani', ',', $string_val_s); // Replaces all spaces with hyphens.
		return trim($string_val_k);
	}

	function principles_data_send_to_db(){
		$data = array();
		$data['category_'] = substr($_GET['category_'],0,-4);
		$data['value_'] = substr($_GET['value_'],0,-4);
		$data['Item_Code'] = $_GET['Item_Code'];
		$data['count_val'] = $_GET['count_val'];
		$this->model->principles_data_send_to_db($data);
	}

	function Items2017_Principles_Data_Delete($id){

		$data = array();

		$data['i_id'] = $id;
		$this->model->Items2017_Principles_Data_Delete($data);
	}


// /END //		
}