<?php

class Iap_items_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}


	function get_user_rights_bulk_item_upload($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="4"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="3"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	public function Company_Details()
	{
		return $this->db->select('SELECT * FROM company_details');
	}
	function Brands(){
		return $this->db->select('SELECT * FROM brands ORDER BY `brands_name` ASC');			
	}
	
	

	public function Insert_Items($data)
	{
		
		
		$Brands = explode('---', $data['Brands']);
		$count = $this->db->select('SELECT PartNo as PartNo, ModelName as ModelName, brands as brands, brand_id as brand_id FROM iap_items WHERE PartNo = "'.$data['part_no'].'" AND ModelName = "'.$data['Item_Name'].'" AND brands = "'.$Brands[1].'" AND brand_id = "'.$Brands[0].'" ');
		if(count($count) >= 1){
			Session::set('Success' ,'Already Added');
			header('Location:'.URL.'Items');
			exit();
			die();
		}else{

			$date_ = date("Y-m-d");
			$this->db->insert('iap_items', array(
				'PartNo'				=>	$data['part_no'],
				'ModelName'				=>  $data['Item_Name'],
				'ItemName'				=>	$data['Item_Description'],
				'brands'				=>	$Brands[1],
				'brand_id'				=>	$Brands[0],
				'PurchaseDate'			=>	$data['purchase_date'],
				'PurchaseInvoiceNo'		=>	$data['purchase_invoice_no'],
				'Rack'					=>	$data['box'],
				'Qty'					=>	$data['qty'],
				'Godown'				=>	$data['godown'],
 				'Price'					=>	$data['price'],
				'DeadStock'				=>	$data['dead_stock'],
				'StockMinimumQuantity'	=>	$data['stock_minimum_quantity'],
				'StockMaximumQuantity'	=>	$data['stock_maximum_quantity'],
				'date_'					=>	$date_,
				'FileName'				=>	$data['files_'],
				'MRP'					=>	$data['mrp']
			));

			/*$this->db->insert('catlog_files',array(
				'catlog_name'			=>	$data['files_']
			));*/
			Session::set('Success' ,'Successfully Added');
			header('Location:'.URL.'Items');
			exit();
			die();
		}

	}

	function Item_Xlsx_file_Data_Insert($PartNo,$Modelname,$item_description,$qty,$Rate,$brands,$brand_id,$Mrp,$Rack){
		$count = $this->db->select('SELECT PartNo as PartNo, ModelName as ModelName, brands as brands, brand_id as brand_id FROM iap_items WHERE PartNo = "'.$PartNo.'" AND ModelName = "'.$Modelname.'" AND brands = "'.$brands.'" AND brand_id = "'.$brand_id.'" ');
		if(count($count) >= 1){

		}else{
			$date_ = date("Y-m-d");
			$this->db->insert('items', array(
				'PartNo'		=>	$PartNo,
				'ModelName'		=>  $Modelname,
				'ItemName'		=>	$item_description,
				'brands'		=>	$brands,
				'brand_id'		=>	$brand_id,
				'Qty'			=>	$qty,
 				'Price'			=>	$Rate,
				'date_'			=>	$date_,
				'MRP'			=>	$Mrp,
				'Rack'			=>	$Rack
			));
		}
		
	}

	function principles_data_send_to_db($data){
		if($data['count_val'] == 1){
			$this->db->insert('item_principles',array(
				'item_code'	=>	$data['Item_Code'],
				'category_'	=>  $data['category_'],
				'value_'	=>	$data['value_']
				));
		}else{
		$category_ = explode('____', $data['category_']);
		$value_ = explode('____', $data['value_']);
			foreach ($category_ as $key => $value_s) {
					$this->db->insert('item_principles',array(
							'item_code'	=>	$data['Item_Code'],
							'category_'	=>  $value_s,
							'value_'	=>	$value_[$key]
						));
			}
		}
		$values = $this->db->select('SELECT * FROM item_principles WHERE item_code = "'.$data['Item_Code'].'" ');	
		$json = '[';
		$first = true;

		foreach ($values as $key => $value) {
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_p_id":"'.$value['i_p_id'].'" , 
				"category_":"'.$value['category_'].'" , 
				"value_":"'.$value['value_'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}
	public function Items_Details(){

		$sql = "SELECT * FROM `iap_items` ORDER BY i_id DESC";

		$PerPage = 10;//Pagination_Count_Students_List
		
		$data = $this->db->SELECT($sql);
		
		$count = count($data);
		
		$LastPage = ceil($count/$PerPage);
		
		
		
$GET_Page_Num = $_GET['page'];
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;
		

		$limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;

		$data = $this->db->SELECT($sql." ".$limit);
		
		
		$json = '[';
		$first = true;
		
		
		foreach($data as $key) {
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$key['i_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"ModelName":"'.$key['ModelName'].'" , 
				"PartNo":"'.$key['PartNo'].'" , 
				"brands":"'.$key['brands'].'" , 
				"box":"'.$key['Rack'].'" , 
				"qty":"'.$key['Qty'].'" , 
				"Godown":"'.$key['Godown'].'" ,
				"Price":"'.$key['Price'].'" ,
				"item_description":"'.$key['ItemName'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}
	
	
	public function export_to_excel($value){
		
		
		require_once './Classes/PHPExcel.php';
		
		require_once "./Classes/PHPExcel/IOFactory.php";
		
		$objPHPExcel = new PHPExcel(); 
		
		$objPHPExcel->setActiveSheetIndex(0); 
		
		if($value!="")
		{
		$arr = array('brands','PartNo','ModelName','ItemName');
		
		$where = " WHERE ";
		
		foreach($arr as $key)
		{
			
			$where.= "`".$key."` LIKE '%".$value."%' OR ";
			
		}
		
		$where = chop($where," OR ");
		
		
		
		
		
		$data = $this->db->select('SELECT * FROM `iap_items` '.$where);
		}
		else
		{
			$data = $this->db->select('SELECT * FROM `iap_items`');
			
		}
		
		
		

		
		$rowCount = 1; 
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
		
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
		
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
		
		
		
		$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount, 'PartNo'); 
 
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount,'ModelName'); 
	
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, 'ItemName'); 
	
	
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowCount, 'brands'); 
	
	
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowCount, 'Price'); 
	$rowCount++; 
		
		foreach($data as $key){ 

    $objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount, $key['PartNo']); 
 
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount, $key['ModelName']); 
	
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, $key['ItemName']); 
	
	
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowCount, $key['brands']); 
	
	
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowCount, $key['Price']); 
	
	
	
    
    $rowCount++; 
} 

		
// Redirect output to a client’s web browser (Excel5)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="items.xls"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header ('Expires: Fri, 11 Sep 2015 05:00:00 GMT'); // Date
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
	
	
	

   
	


		
	}

	public function Get_Item_Info($value){
		$arr = array('brands','PartNo','ModelName','ItemName');
		if($value!="")
		{
		$where = " WHERE ";
		
		foreach($arr as $key)
		{
			
			$where.= "`".$key."` LIKE '%".$value."%' OR ";
			
		}
		
		$where = chop($where," OR ");
		
		}
		else
		{
			
			$where = ' ';
		}
		
		
		$email_data_ = $this->db->select("SELECT * FROM `iap_items` ".$where." LIMIT 0,20");
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['ModelName'].'",';
			$json .= '"label":"'.$value['ModelName'].' - '.$value['PartNo'].' ('.$value['brands'].':- '.$value['ItemName'].')",';
			$json .= '"ModelName":"'.$value['ModelName'].'",';
			
			$json .= '"i_id":"'.$value['i_id'].'",';
			$json .= '"PartNo":"'.$value['PartNo'].'",';
			$json .= '"brands":"'.$value['brands'].'",';
			$json .= '"box":"'.$value['Rack'].'",';
			$json .= '"Qty":"'.$value['Qty'].'",';
			$json .= '"Godown":"'.$value['Godown'].'",';
			$json .= '"Price":"'.$value['Price'].'",';
			$json .= '"item_description":"'.$value['ItemName'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function Get_Item_($value){
		
		$Query = 'SELECT * FROM iap_items WHERE PartNo LIKE "%'.$value.'%" OR ModelName LIKE "%'.$value.'%" OR ItemName LIKE "%'.$value.'%"';
	

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = Pagination_Count_Students_List;//Pagination_Count_Students_List
		
		$LastPage = ceil($RowCount/$PerPage);
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;
		

		$Limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;

		
		$sth = $this->db->prepare($Query.$Limit);

		$sth->execute();
		
		$data = $sth->fetchAll();

		
		$json = '[';
		$first = true;

		foreach ($data as $key => $value) {
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['i_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"ModelName":"'.$value['ModelName'].'" , 
				"PartNo":"'.$value['PartNo'].'" , 
				"brands":"'.$value['brands'].'" , 
				"box":"'.$value['Rack'].'" , 
				"qty":"'.$value['Qty'].'" , 
				"Godown":"'.$value['Godown'].'" ,
				"Price":"'.$value['Price'].'" ,
				"item_description":"'.$value['ItemName'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Items_Select($id){
		$data = array();
		$item_data = $this->db->select('SELECT * FROM iap_items WHERE i_id = "'.$id.'" ');	
		//$item_principles = $this->db->select('SELECT * FROM item_principles WHERE item_code = "'.$item_data[0]['item_code'].'" ');	
		$data['item_data'] = $item_data;
		//$data['item_principles'] = $item_principles;
		return $data;
	}
	
	public function Update_Items($data){
		$Brands = explode('---', $data['Brands']);
		$postData_ = array(
							'PartNo'				=>	$data['part_no'],
							'ModelName'				=>  $data['Item_Name'],
							'ItemName'				=>	$data['Item_Description'],
							'brands'				=>	$Brands[1],
							'brand_id'				=>	$Brands[0],
							'PurchaseDate'			=>	$data['purchase_date'],
							'PurchaseInvoiceNo'		=>	$data['purchase_invoice_no'],
							'Rack'					=>	$data['box'],
							'Qty'					=>	$data['qty'],
							'Godown'				=>	$data['godown'],
			 				'Price'					=>	$data['price'],
							'DeadStock'				=>	$data['dead_stock'],
							'StockMinimumQuantity'	=>	$data['stock_minimum_quantity'],
							'StockMaximumQuantity'	=>	$data['stock_maximum_quantity'],
							'FileName'				=>	$data['files_'],
							'MRP'					=>	$data['mrp']
						);

			$this->db->update('iap_items', $postData_, "`i_id` = '{$data['id']}' ");

		/*if($data['Employee_Name'] == '' || $data['Employee_Name'] == null){

		}else{
			$o_t_d = date("Y-m-d_g:i:s A");
			$date_ = date("Y-m-d");
			$this->db->insert('stock_adjustment',array(
				'item_name'				=>	$data['Item_Name'],
				'item_description'		=>	$data['Item_Description'],
				'brands'				=>	$Brands[1],
				'already_existing_qty'	=>	$data['Ex_Qty'],
				'stock_change'			=>	$data['Qty'],
				'remarks'				=>	$data['Remarks'],
				'date_time'				=>	$o_t_d,
				'date_' 				=>	$date_,
				'person' 				=>	$data['Employee_Name']
				));
			
		}*/
		/*
		if(!empty($data['files_'])){
			$this->db->insert('catlog_files',array(
				'catlog_name' => $data['files_']
			));
		}*/

		Session::set('Success','Successfully Update..');
		header('Location:'.URL.'Items');
		exit();
	}

	public function Items_Delete($id){
		$sth = $this->db->prepare("DELETE FROM iap_items WHERE i_id = :I_ID");
		$sth->execute(array(':I_ID' => $id));
 	
 		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Items');
		exit();
	}

	public function Insert_Company($data)
	{
		$this->db->insert('company_details',array(
			'company_name'=>$data['data_send'][0],
			'tin_number'=>$data['data_send'][1],
			'cst_number'=>$data['data_send'][2],
			'ref_no'=>$data['data_send'][3],
			'area_location'=>$data['data_send'][7],
			'fax'=>$data['data_send'][8],
			'email'=>$data['data_send'][9],
			'state'=>$data['data_send'][10],
			'address'=>$data['data_send'][4],
			'company_code'=>$data['data_send'][5],
			'ecc_number'=>$data['data_send'][6],
			'mobile_number'=>$data['data_send'][11],
			'landline_number'=>$data['data_send'][12],
			'country'=>$data['data_send'][13],
			'city'=>$data['data_send'][14]
			));

	}
	function Items_Principles_Data_Delete($data){
		$sth = $this->db->prepare("DELETE FROM item_principles WHERE i_p_id = :I_P_Id");
		$sth->execute(array(':I_P_Id' => $data['i_id']));
	}
// /END //
}