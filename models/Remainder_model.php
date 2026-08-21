

<?php

class Remainder_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

public function Quotation_Details(){
		//return $this->db->select('SELECT * FROM items');
	$date=date('Y-m-d');
		$Query = "SELECT * FROM quotation_remainder  qr left outer join customer_details cd on qr.c_d_id=cd.c_d_id  where qr.next_date<='".$date."' ORDER BY qr.id DESC";
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = 10;//Pagination_Count_Students_List
		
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
			$next=explode("-",$value['next_date']);
			$next_date=$next[2].'-'.$next[1].'-'.$next[0];
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$value['company_name'].'" , 
				"customer_name":"'.$value['customer_name'].'" , 
				"date_":"'.$next_date.'" 
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Get_Quotation_($value){
		$date=date('Y-m-d');
		$Query = 'SELECT * FROM quotation_remainder  qr left outer join customer_details cd on qr.c_d_id=cd.c_d_id WHERE  qr.next_date<="'.$date.'" and (cd.company_name LIKE "'.$value.'%" OR cd.customer_name LIKE "'.$value.'%")';
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = 10;//Pagination_Count_Students_List
		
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
		$next=explode("-",$value['next_date']);
			$next_date=$next[2].'-'.$next[1].'-'.$next[0];
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$value['company_name'].'" , 
				"customer_name":"'.$value['customer_name'].'" , 
				"date_":"'.$next_date.'" 
			} ';
		}
			$json .= ']';
		
		echo $json;
	}






	public function Invoice_Details(){
		//return $this->db->select('SELECT * FROM items');
		$date=date('Y-m-d');
		$Query = "SELECT * FROM invoice_remainder  qr left outer join customer_details cd on qr.c_d_id=cd.c_d_id  where qr.next_date<='".$date."' ORDER BY qr.id DESC";
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = 10;//Pagination_Count_Students_List
		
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

			$next=explode("-",$value['next_date']);
			$next_date=$next[2].'-'.$next[1].'-'.$next[0];
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$value['company_name'].'" , 
				"customer_name":"'.$value['customer_name'].'" , 
				"date_":"'.$next_date.'" 
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Get_Invoice_($value){
		$date=date('Y-m-d');
		$Query = 'SELECT * FROM invoice_remainder  qr left outer join customer_details cd on qr.c_d_id=cd.c_d_id WHERE  qr.next_date<="'.$date.'"  and (cd.company_name LIKE "'.$value.'%" OR cd.customer_name LIKE "'.$value.'%")';
		//echo $Query;exit;

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = 10;//Pagination_Count_Students_List
		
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

			$next=explode("-",$value['next_date']);
			$next_date=$next[2].'-'.$next[1].'-'.$next[0];
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$value['company_name'].'" , 
				"customer_name":"'.$value['customer_name'].'" , 
				"date_":"'.$next_date.'" 
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

}