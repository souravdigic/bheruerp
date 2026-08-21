<?php

class bank extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

    function get_ledger_report()
    {
   if(isset($_GET['bank_id']))
   {
$bank=$_GET['bank_id'];
   }
   else
   	{
   		$bank='1129';
   	}
$bank_info=$this->model->bank_Select($bank);
$bank_name=$bank_info['item_data'][0]['bank_name'];
$this->model->delete_bank_ladger_temp();
$this->model->get_all_invoices($bank_name);
$this->model->get_all_purchases($bank_name);
$this->model->get_all_expences('permanent',$bank_name);
$this->model->get_all_expences('mis',$bank_name);
$this->model->get_all_expences('daily',$bank_name);
$this->model->get_all_expences('salary',$bank_name);
$invoices=$this->model->get_all_bank_ladger($bank_name);
$this->model->delete_bank_ladger_temp();
$json = '[';
		$first = true;
$balance=1000;
		foreach ($invoices as $key => $value) {

			if($value['type']=='invoice')
			{
				$balance+=$value['amount'];
			}
			else
			{
			$balance=$balance-$value['amount'];	
			}
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"number":"'.$value['number'].'" , 
				"amount":"'.$value['amount'].'" , 
				"payment":"'.$value['payment'].'",
				"bank":"'.$bank_name.'",
				"customer":"'.$value['customer_name'].'",
				"company":"'.$value['company_name'].'",
				"type":"'.$value['type'].'",
				"cheque_number":"'.$value['cheque_number'].'",
				"date_":"'.$value['date_'].'",
				"for_":"'.$value['for'].'",
				"xls":"'.$value['xls'].'",
				"balance":"'.$balance.'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	

    }


	function ledger_report()
	{
		$this->view->render('bank/ledger_report');
	}

	function index() {
        $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
$this->view->render('denied/index');
return false;
			}


		$this->view->render('bank/index');
	}

	public function bank_Details(){
		$this->model->bank_Details();
	}
	
	function Get_Item_Info(){
		$term = $_GET['term'];
		$this->model->Get_Item_Info($term);
	}
	function Get_Item_(){
		$Get_Item_ = $_GET['Product'];
		$this->model->Get_Item_($Get_Item_);
	}
	
	public function bank_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}

		$this->view->Brands = $this->model->Brands();
		$this->view->bank_Select = $this->model->bank_Select($id);
		//print_r($this->view->bank_Select);exit;
		$this->view->render('bank/bank_Edit');
	}

	public function Update_bank($id){
		$data = array();
		$data['bank_name'] = $_POST['bank_name'];
	

	
		$data['id'] = $id;
		$this->model->Update_bank($data);
	}

	public function bank_Delete($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->bank_Delete($id);
	}

	function bank_File_Upload(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights_bulk_item_upload($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->render('bank/bank_File_Upload');
	}

	public function bank_Add(){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->Brands = $this->model->Brands();
		$this->view->render('bank/bank_Add');	
	}

	public function Insert_bank()
	{
		$data = array();
	

		$data['bank_name'] = $_POST['bank_name'];
		
		$this->model->Insert_bank($data);
	}
	function Xls_Files_Data_Save(){
		ini_set('memory_limit', '-1');
		$image_folder = $_SERVER['DOCUMENT_ROOT']."/delton/Admin/files/xls_files_bank/";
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
		$count=0;
		foreach($sheetData as $rec){
			if($count>0)
			{
$this->model->Item_Xlsx_file_Data_Insert($this->clean($rec['A']));
			}
			$count++;
		}
		//$all_data = substr($all_data, 0,-1);
		Session::set('Success' ,'Successfully Added');
		header('Location:'.URL.'bank');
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

	function bank_Principles_Data_Delete($id){

		$data = array();

		$data['i_id'] = $id;
		$this->model->bank_Principles_Data_Delete($data);
	}


// /END //		
}