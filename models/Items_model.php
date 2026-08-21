<?php

class Items_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	function add_user_activity($module,$details)
	{
		$insert['emp_id']=Session::get('user_id');
		$insert['module']=$module;
		$insert['details']=$details;
		$insert['date_time']=date('Y-m-d H:i:s');
        $this->db->insert("user_activity",$insert);
	}
	function get_total_purchase()
	{
		$res=$this->db->select("SELECT SUM( iamount ) as iamount, SUM( camount ) as camount, SUM( samount ) as samount , SUM( gross ) as gross , SUM( total_amount ) as total_amount , SUM( total ) as total,rad_code 
FROM add_items_manage
GROUP BY (
rad_code
)");
		foreach($res as $rs)
		{
			$this->db->insert("total_purchase",$rs);

		}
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

	public function Insert_Items($data)
	{
		$Brands = explode('---', $data['brand_id']);
		$count = $this->db->select('SELECT * FROM items WHERE item_name = "'.$data['item_name'].'" AND item_description = "'.$data['item_description'].'" AND brands = "'.$Brands[1].'" AND brand_id = "'.$Brands[0].'" ');
		if(count($count) >= 1){
			Session::set('Success' ,'Already Added');
			header('Location:'.URL.'Items');
			exit();
			die();
		}else{
			//$date_ = date("Y-m-d");
			$this->db->insert('items',array(
				'item_name'			=>	$data['item_name'],
				
				'hsn'               =>$data['hsn'],
				'item_description'	=>  $data['item_description'],
				
				'brands'			=>	$Brands[1],
				'brand_id'			=>	$Brands[0],
				'box'				=>	$data['box'],
				'qty'				=>	$data['qty'],
				'godown'			=>	$data['godown'],
				'price'				=>	$data['price'],
	
				'file_name'			=>	$data['files_'],
				'part_no'			=>	$_POST['part_no'],
				'gst'=>$_POST['gst'],
				'expiry_date'=>$_POST['expiry_date'],
				'stock_upload_date'=>$_POST['stock_upload_date'],
				'supplier_company_name'=>$_POST['supplier_company_name'],
				'minimum_stock_quantity'=>$_POST['minimum_stock_quantity'],
				'maximum_stock_quantity'=>$_POST['maximum_stock_quantity']
			));
          /* print_r(array(
				'item_name'			=>	$data['item_name'],
				
				'hsn'               =>$data['hsn'],
				'item_description'	=>  $data['item_description'],
				
				'brands'			=>	$Brands[1],
				'brand_id'			=>	$Brands[0],
				'box'				=>	$data['box'],
				'qty'				=>	$data['qty'],
				'godown'			=>	$data['godown'],
				'price'				=>	$data['price'],
	
				'file_name'			=>	$data['files_'],
				'part_no'			=>	$_POST['part_no'],
				'gst'=>$_POST['gst'],
				'expiry_date'=>$_POST['expiry_date'],
				'stock_upload_date'=>$_POST['stock_upload_date'],
				'supplier_company_name'=>$_POST['supplier_company_name'],
				'minimum_stock_quantity'=>$_POST['minimum_stock_quantity'],
				'maximum_stock_quantity'=>$_POST['maximum_stock_quantity']
			));
           echo "<br/><br/>";
			echo $this->db->lastInsertId();exit;*/
			$this->db->insert('catlog_files',array(
				'catlog_name'			=>	$data['files_']
			));
				$this->add_user_activity("Items","New Item HSN ".$data['hsn']." description ".$data['item_description']." is created mannually");
			Session::set('Success' ,'Successfully Added');
			header('Location:'.URL.'Items');
			exit();
			die();
		}

	}

	function Item_Xlsx_file_Data_Insert($hsn,$brand,$part_no,$item_name,$item_description,$price,$gst,$qty,$stock_upload_date,$godown,$box,$expiry_date,$minimum_stock_quantity,$maximum_stock_quantity,$supplier_company_name){
		 $brands=$this->db->select('SELECT * FROM brands where brands_name="'.$brand.'"');
		 $brand_id=0;
		 if(count($brands)>=1)
		 {
         $brand_id=$brands[0]['id'];
		 }

		$count = $this->db->select('SELECT * FROM items WHERE item_description="'.$item_description.'" AND item_name = "'.$item_name.'" AND hsn = "'.$hsn.'"  AND brand_id = "'.$brand_id.'"');
		if(count($count) >= 1){

		}else if(count($brands)>=0){
			$date_ = date("Y-m-d");
			$this->db->insert('items',array(
				'item_name'			=>	$item_name,
				'item_description'	=>	$item_description,
				'gst'=>$gst,
				'hsn'	            =>	$hsn,
				'price'				=>	$price,
				'qty'				=>	$qty,
				'box'			    =>	$box,
				'brand_id'			=>	$brand_id,
		        'brands'            =>$brand,
				'stock_upload_date'				=>	$stock_upload_date,
				'expiry_date'				=>	$expiry_date,
				'minimum_stock_quantity'=>$minimum_stock_quantity,
				'maximum_stock_quantity'=>$maximum_stock_quantity,
				'supplier_company_name'=>$supplier_company_name,
				'part_no'=>$part_no,
				'godown'=>$godown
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
		//return $this->db->select('SELECT * FROM items');
		$Query = "SELECT * FROM items ORDER BY i_id DESC";
		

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
				"hsn":"'.$value['hsn'].'" , 
				"brands":"'.$value['brands'].'" , 
				"box":"'.$value['box'].'" , 
				"qty":"'.$value['qty'].'" , 
				"Godown":"'.$value['godown'].'" ,
				"Price":"'.$value['price'].'" ,
				"part_no":"'.$value['part_no'].'" ,
				"gst":"'.$value['gst'].'" ,
				"item_description":"'.$value['item_description'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Get_Item_Info($value){
		$email_data_ = $this->db->select('SELECT * FROM items WHERE hsn LIKE "'.$value.'%" OR item_name LIKE "'.$value.'%" OR item_description LIKE "'.$value.'%" OR brands LIKE "'.$value.'%"');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['item_name'].'",';
			$json .= '"label":"'.$value['item_name'].' ('.$value['brands'].':- '.$value['item_description'].')",';
			$json .= '"i_id":"'.$value['i_id'].'",';
			$json .= '"item_name":"'.$value['item_name'].'",';
			$json .= '"item_code":"'.$value['item_code'].'",';
			$json .= '"item_description":"'.$value['item_description'].'",';
			$json .= '"box":"'.$value['box'].'",';
			$json .= '"qty":"'.$value['qty'].'",';
			$json .= '"hsn":"'.$value['hsn'].'",';
			$json .= '"godown":"'.$value['godown'].'",';
			$json .= '"price":"'.$value['price'].'",';
			$json .= '"gst":"'.$value['gst'].'",';
			$json .= '"part_no":"'.$value['part_no'].'",';
			$json .= '"brands":"'.$value['brands'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function Get_Item_($value){
		
		$Query = 'SELECT * FROM items WHERE hsn LIKE "'.$value.'%" OR item_name LIKE "'.$value.'%" OR item_description LIKE "'.$value.'%" OR brands LIKE "%'.$value.'%" order by i_id desc';
		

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
				"hsn":"'.$value['hsn'].'" , 
				"brands":"'.$value['brands'].'" , 
				"box":"'.$value['box'].'" , 
				"qty":"'.$value['qty'].'" , 
				"Godown":"'.$value['godown'].'" ,
				"Price":"'.$value['price'].'" ,
				"part_no":"'.$value['part_no'].'" ,
				"gst":"'.$value['gst'].'" ,
				"item_description":"'.$value['item_description'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Items_Select($id){
		$data = array();
		$item_data = $this->db->select('SELECT * FROM items WHERE i_id = "'.$id.'" ');	
		$item_principles = $this->db->select('SELECT * FROM item_principles WHERE item_code = "'.$item_data[0]['item_code'].'" ');	
		$data['item_data'] = $item_data;
		$data['item_principles'] = $item_principles;
		return $data;
	}
	
	public function Update_Items($data){
		$Brands = explode('---', $data['brand_id']);
		$sth = $this->db->prepare("UPDATE `items` SET part_no='".$_POST['part_no']."',supplier_company_name='".$_POST['supplier_company_name']."',expiry_date='".$_POST['expiry_date']."',minimum_stock_quantity='".$_POST['minimum_stock_quantity']."',maximum_stock_quantity='".$_POST['maximum_stock_quantity']."',stock_upload_date='".$_POST['stock_upload_date']."', `hsn` =  '".$data['hsn']."' ,`gst` =  '".$_POST['gst']."' ,`item_name` =  '".$data['item_name']."' , `item_description` =  '".$data['item_description']."' , brands = '".$Brands[1]."', brand_id = '".$Brands[0]."', box = '".$data['box']."', qty = '".$data['qty']."', godown = '".$data['godown']."', price = '".$data['price']."', file_name = '".$data['files_']."' WHERE  `i_id` = :I_ID");
		$sth->execute(array(':I_ID' => $data['id']));
	
		
		if(!empty($data['files_'])){
			$this->db->insert('catlog_files',array(
				'catlog_name' => $data['files_']
			));
		}
        $this->add_user_activity("Items","Update Item HSN ".$data['hsn']." description ".$data['item_description']." is Updated mannually");
		Session::set('Success','Successfully Update..');
		header('Location:'.URL.'Items');
		exit();
	}

	public function Items_Delete($id){
		$value_all = explode('---', $id);

		 $item_info=$this->db->select("select * from items where i_id='".$value_all[0]."'");
		 if(count($item_info)>0)
		 {
          $data=$item_info[0];
          $this->add_user_activity("Items","Delete Item HSN ".$data['hsn']." Description ".$data['item_description']." is deleted mannually");
		 }
	
	
		$sth = $this->db->prepare("DELETE FROM items WHERE i_id = :I_ID");
		$sth->execute(array(':I_ID' => $value_all[0]));

		$sth_ = $this->db->prepare("DELETE FROM item_principles WHERE item_code = :Item_Code");
		$sth_->execute(array(':Item_Code' => $value_all[1]));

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