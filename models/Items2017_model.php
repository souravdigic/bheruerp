<?php

class Items2017_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	public function Company_Details()
	{
		return $this->db->select('SELECT * FROM company_details');
	}
	function Brands(){
		return $this->db->select('SELECT * FROM brands ORDER BY `brands_name` ASC');			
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

	public function Insert_Items2017($data)
	{
		$Brands = explode('---', $data['Brands']);
		$count = $this->db->select('SELECT * FROM Items2017 WHERE item_name = "'.$data['Item_Description'].'" AND item_description = "'.$data['Item_Name'].'" AND brands = "'.$Brands[1].'" AND brand_id = "'.$Brands[0].'" ');
		if(count($count) >= 1){
			Session::set('Success' ,'Already Added');
			header('Location:'.URL.'Items2017');
			exit();
			die();
		}else{
			$date_ = date("Y-m-d");
			$this->db->insert('Items2017',array(
				'item_name'			=>	$data['Item_Name'],
				'item_description'	=>  $data['Item_Description'],
				'item_code'			=>	$data['rand_code'],
				'brands'			=>	$Brands[1],
				'brand_id'			=>	$Brands[0],
				'box'				=>	$data['box'],
				'qty'				=>	$data['qty'],
				'godown'			=>	$data['godown'],
				'price'				=>	$data['price'],
				'date_'				=>	$date_,
				'file_name'			=>	$data['files_']
			));
			$this->db->insert('catlog_files',array(
				'catlog_name'			=>	$data['files_']
			));
			Session::set('Success' ,'Successfully Added');
			header('Location:'.URL.'Items2017');
			exit();
			die();
		}

	}

	function Item_Xlsx_file_Data_Insert($item_name,$item_description,$box,$qty){
	
		
			$count = $this->db->select('SELECT * FROM Items2017 WHERE item_name = "'.$item_name.'" AND item_description = "'.$item_description.'"');
		if(count($count) >= 1){

		}else{
			$date_ = date("Y-m-d");
			$this->db->insert('Items2017',array(
				'item_name'			=>	$item_name,
				'item_description'	=>	$item_description,
				'box'				=>	$box,
				'qty'				=>	$qty
				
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
	public function Items2017_Details(){
		//return $this->db->select('SELECT * FROM Items2017');
		$Query = "SELECT * FROM Items2017 ORDER BY item_name DESC";
		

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
				"item_name":"'.$value['item_name'].'" , 
				"item_code":"'.$value['item_code'].'" , 
				"brands":"'.$value['brands'].'" , 
				"box":"'.$value['box'].'" , 
				"qty":"'.$value['qty'].'" , 
				"Godown":"'.$value['godown'].'" ,
				"Price":"'.$value['price'].'" ,
				"item_description":"'.$value['item_description'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Get_Item_Info($value){
		$email_data_ = $this->db->select('SELECT * FROM Items2017 WHERE item_name LIKE "%'.$value.'%" OR item_description LIKE "%'.$value.'%" OR brands LIKE "%'.$value.'%" LIMIT 0,20');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['item_name'].'",';
			$json .= '"label":"'.$value['item_name'].' ('.$value['brands'].':- '.$value['item_description'].')",';
			$json .= '"i_id":"'.$value['i_id'].'",';
			$json .= '"item_name":"'.$value['item_name'].'",';
			$json .= '"item_description":"'.$value['item_description'].'",';
			$json .= '"box":"'.$value['box'].'",';
			$json .= '"qty":"'.$value['qty'].'",';
			$json .= '"godown":"'.$value['godown'].'",';
			$json .= '"price":"'.$value['price'].'",';
			$json .= '"brands":"'.$value['brands'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function Get_Item_($value){
		
		$Query = 'SELECT * FROM Items2017 WHERE item_name LIKE "%'.$value.'%" OR item_description LIKE "%'.$value.'%" OR brands LIKE "%'.$value.'%"';
		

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
				"item_name":"'.$value['item_name'].'" , 
				"item_code":"'.$value['item_code'].'" , 
				"brands":"'.$value['brands'].'" , 
				"box":"'.$value['box'].'" , 
				"qty":"'.$value['qty'].'" , 
				"Godown":"'.$value['godown'].'" ,
				"Price":"'.$value['price'].'" ,
				"item_description":"'.$value['item_description'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Items2017_Select($id){
		$data = array();
		$item_data = $this->db->select('SELECT * FROM Items2017 WHERE i_id = "'.$id.'" ');	
		$item_principles = $this->db->select('SELECT * FROM item_principles WHERE item_code = "'.$item_data[0]['item_code'].'" ');	
		$data['item_data'] = $item_data;

		$data['item_principles'] = $item_principles;
		//print_r($data);exit;
		return $data;
	}
	
	public function Update_Items2017($data){

		$Brands = explode('---', $_POST['Brands']);
		//print_r($Brands);exit;
		$sth = $this->db->prepare("UPDATE `Items2017` SET `item_name` =  '".$data['Item_Name']."' , `item_description` =  '".$data['Item_Description']."' , brands = '".$Brands[1]."', brand_id = '".$Brands[0]."', box = '".$data['box']."', qty = '".$data['qty']."', godown = '".$data['godown']."', price = '".$data['price']."', file_name = '".$data['files_']."' WHERE  `i_id` = :I_ID");
		$sth->execute(array(':I_ID' => $data['id']));
		if($data['Employee_Name'] == '' || $data['Employee_Name'] == null){

		}else{
			$o_t_d = date("Y-m-d_g:i:s A");
			$date_ = date("Y-m-d");
			$this->db->insert('stock_adjustment',array(
				'item_name'				=>	$data['Item_Name'],
				'item_description'		=>	$data['Item_Description'],
				'brands'				=>	$Brands[1],
				'brand_id'				=>	$Brands[2],
				'already_existing_qty'	=>	$data['Ex_Qty'],
				'stock_change'			=>	$data['Qty'],
				'remarks'				=>	$data['Remarks'],
				'date_time'				=>	$o_t_d,
				'date_' 				=>	$date_,
				'person' 				=>	$data['Employee_Name']
				));
			
		}
		
		if(!empty($data['files_'])){
			$this->db->insert('catlog_files',array(
				'catlog_name' => $data['files_']
			));
		}

		Session::set('Success','Successfully Update..');
		header('Location:'.URL.'Items2017');
		exit();
	}

	public function Items2017_Delete($id){
		$value_all = explode('---', $id);
		$sth = $this->db->prepare("DELETE FROM Items2017 WHERE i_id = :I_ID");
		$sth->execute(array(':I_ID' => $value_all[0]));

		$sth_ = $this->db->prepare("DELETE FROM item_principles WHERE item_code = :Item_Code");
		$sth_->execute(array(':Item_Code' => $value_all[1]));

		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Items2017');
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
	function Items2017_Principles_Data_Delete($data){
		$sth = $this->db->prepare("DELETE FROM item_principles WHERE i_p_id = :I_P_Id");
		$sth->execute(array(':I_P_Id' => $data['i_id']));
	}
// /END //
}