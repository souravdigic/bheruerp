<?php

class AcPer_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	

	public function Get_Item_Info($value){
		$email_data_ = $this->db->select('SELECT * FROM items WHERE item_name LIKE "%'.$value.'%" OR item_description LIKE "%'.$value.'%" OR brands LIKE "%'.$value.'%" LIMIT 0,20');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['item_name'].'",';
			$json .= '"label":"'.$value['item_name'].' ('.$value['brands'].':- '.$value['item_description'].')",';
			$json .= '"i_id":"'.$value['i_id'].'",';
			$json .= '"item_name":"'.$value['item_name'].'",';
			$json .= '"description":"'.$value['item_description'].'",';
			$json .= '"box":"'.$value['box'].'",';
			$json .= '"qty":"'.$value['qty'].'",';
			$json .= '"godown":"'.$value['godown'].'",';
			$json .= '"price":"'.$value['price'].'",';
			$json .= '"brands":"'.$value['brands'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}
	
	public function Items_Details(){
		//return $this->db->select('SELECT * FROM items');
		$Query = "SELECT * FROM items ORDER BY item_name DESC";
		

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

	
	public function Get_Item_($value){
		
		$Query = 'SELECT * FROM items WHERE item_name LIKE "%'.$value.'%" OR item_description LIKE "%'.$value.'%" OR brands LIKE "%'.$value.'%"';
		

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

// /END //
}