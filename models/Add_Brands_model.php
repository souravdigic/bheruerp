<?php

class Add_Brands_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="2"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{
//print_r($rights);exit;
return $rights[0];
		}
		else
		{
			//echo $emp_id;exit;
			return 0;
		}
		
	}

	function Brands_Display(){
		//return $this->db->select('SELECT * FROM items');
		$Query = "SELECT * FROM brands ORDER BY brands_name ASC";
		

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
				"b_id":"'.$value['id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"brands":"'.$value['brands_name'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	function brands_data_edit($id){
		return $this->db->select('SELECT * FROM brands WHERE id = '.$id.' ');
	}

	function Update_Brands($data){
		$sth = $this->db->prepare("UPDATE `brands` SET `brands_name` = '".$data['brands']."' WHERE `id` = :B_ID");
		$sth->execute(array(':B_ID' => $data['id']));
		Session::set('Success','Successfully Update..');
		header('Location:'.URL.'Add_Brands');
		exit();
	}

	function Brands_Delete($id){
		$sth = $this->db->prepare("DELETE FROM brands WHERE id = :B_ID");
		$sth->execute(array(':B_ID' => $id));

		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Add_Brands');
		exit();
	}

	function Add_Brands_Insert($data){
		$brands_name = $this->db->select('SELECT * FROM brands WHERE brands_name = "'.$data['Brands'].'" ');
		if(count($brands_name) == 0){
			$this->db->insert('brands',array('brands_name'=>$data['Brands'])); 
			
			Session::set('Success','Successfully Added');
			header('Location:'.URL.'Add_Brands');
			exit();
		}else{
			Session::set('Error','This Brand Already Added..');
			header('Location:'.URL.'Add_Brands');
			exit();
		}
	}

// /END //
}