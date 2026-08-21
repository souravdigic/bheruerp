<?php

class Supplier_Add_Model extends Model {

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

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="7"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	public function Get_Supplier_By_code($code)
	{
		return $this->db->SELECT('Select * from supplier_add where supplier_code="'.$code.'"');
	}
	
	public function supplier_mail_delete($id)
	{
		
		$idx = explode("---",$id);

		$datax = $this->db->SELECT("SELECT * from suppliers_multiple_emails WHERE s_m_d_id='".$idx[0]."'");
		if(count($datax)>0)
		{
			$name=$datax[0]['name'];
           $datax = $this->db->SELECT("SELECT * from supplier_add WHERE supplier_code='".$datax[0]['supplier_code']."'");
           if(count($datax)>0)
           {
$this->add_user_activity("Supplier","Delete Person ".$name." From Supplier ".$datax[0]['company_name']);
           }
		}

		$this->db->query("DELETE  from `suppliers_multiple_emails` WHERE `s_m_d_id` = '".$idx[0]."'");	
		
	}
	
	public function get_country()
	{
		
	return $this->db->select("SELECT * from `countries`");	
	}
	public function get_states($id)
	{
		
	$data  = $this->db->select("SELECT * from `states` WHERE `country_id` = '$id'");
    echo json_encode($data);
	}
	
	public function suppliers_mails_add($id){
		$untis_val_array = array();
	
		
		
			$supplier_multiple_emails = $this->db->select("SELECT * FROM `suppliers_multiple_emails` WHERE `supplier_code` = '".$id."'");
			$untis_val_array['supplier_multiple_emails'] = $supplier_multiple_emails;			
		

		$untis_val_array['supplier_multiple_units_count'] = count($supplier_multiple_emails);
		
	
		return $untis_val_array;
	}
	
public function get_cities($id)
	{
		
	$data = $this->db->select("SELECT * from `cities` WHERE `state_id` = '$id'");	
	echo json_encode($data);
	
	}
	
	public function country_Details(){
		return $this->db->select("SELECT * FROM `countries`");		
	}
	public function state_Details($id){
		return $this->db->select("SELECT * FROM `states` WHERE `country_id` = '$id'");		
	}
	public function city_Details($id){
		return $this->db->select("SELECT * FROM `cities` WHERE `state_id` = '$id'");		
	}

	
	function Supplier_Max_Valus(){
		return $this->db->select('SELECT MAX(REPLACE(`supplier_code`, "SUP","")) AS MAX_VALUE FROM suppliers_multiple_emails');
	}

	function Brands(){
		return $this->db->select('SELECT * FROM brands');			
	}
	
	public function Supplier_Emails_Insert($data){
		
	
		
		
		
		$cnt = 0;
		
		$count = sizeof($data['mr_ms']);
		$c_data=$this->db->select("select * from supplier_details where supplier_code='".$data['supplier_units_code']."'");
	
		while($cnt<$count)
		{
				$cntx = 1;
			$cols = '';
		$vals = '';
		$cols = "`mr_ms`,`name`,`email`,`mobile`,`supplier_code`,`code_`";
		foreach($data as $key)
		{
			if($cntx==2)
			{
             $s_n=$key[$cnt];
			}
			
		
			if($cntx<5)
			{
            $vals .= "'".$key[$cnt]."',";			
			}
            elseif($cntx==5)
			{
			$vals .= "'SUP".$data['supplier_units_code']."',";		
				
			}
			elseif($cntx==6)
			{
			$vals .= "'".$data['rand_code']."',";		
				
			}
            $cntx++;			
		}
		
		$cols = chop($cols,",");
		$vals = chop($vals,",");
		

		$sql = "INSERT into `suppliers_multiple_emails`(".$cols.")VALUES(".$vals.")";
		/*if($cnt==1)
		{
		echo $sql = "INSERT into `suppliers_multiple_emails`(".$cols.")VALUES(".$vals.")";	
			die();
		}
		*/
		if(count($c_data)>0)
				{
$this->add_user_activity('Supplier','Add new Person '.$s_n.' in Supplier '.$c_data[0]['company_name']);
				}

	    $this->db->query($sql);
		$cnt++;
		}
		
		Session::set('Success','Successfully Add..');
		header('Location:'.URL.'Supplier_Add/suppliers_mails_add/'.$data['supplier_units_code']."_".$data['rand_code']);
		exit();
		die();

	}


	function Insert_Supplier($data){
		$value_num = $this->Supplier_Max_Valus();

		if(count($value_num[0]['MAX_VALUE']) == 0){
			$max_val = '1000';	
		}else{
			$max_val = $value_num[0]['MAX_VALUE']+1;
		}
		if(count($data['Brands']) == 0){
			$Brands[1] = 'N/A';
			$Brands[0] = '';
		}else{
			$Brands = explode('---', $data['Brands']);
		}
		/*$this->db->insert('supplier_add',array(
				'company_name'=>$data['Company_Name'],
				'supplier_code'=>'SUP'.$max_val,
				'code_'=>$max_val,
				'area'=>$data['Area_Location'],
				'address'=>$data['Address'],
				'state_code'=>$_POST['state_code'],
				'website'=>$_POST['website'],
				'bank'=>$data['bank'],
				'branch'=>$data['branch'],
				'account_no'=>$data['account_no'],
				'account_type'=>$data['account_type'],
				'ifsc_code'=>$data['ifsc_code'],
				'landmark'=>$data['Landmark'],
				'landline_number'=>$data['Landline_Number'],
				'fax'=>$data['Fax'],
				'pin_code'=>$data['Pin_Code'],
				'country'=>$data['Country'],
				'state'=>$data['State'],
				'city'=>$data['City'],
				'brands'=>$Brands[1],
				'brand_id'=>$Brands[0],
				'rand_code'=>$data['rand_code_'],
				'supplier_name'=>$data['Supplier_Name'],
				'supplier_mobile'=>$data['Supplier_Mobile'],
				'supplier_email'=>$data['Supplier_Email'],
				'mr_ms'=>$data['mr_ms'],
				'department_name'=>$data['Department_Name'],
				//'ecc_number'=>$data['ECC_Number'],
				'ref_no'=>$data['Ref_No'],
				'gst_number'=>$_POST['gst_number']
		));*/
$arr=array(
				'company_name'=>$data['Company_Name'],
				'supplier_code'=>'SUP'.$max_val,
				'code_'=>$max_val,
				'area'=>$data['Area_Location'],
				'address'=>$data['Address'],
				'state_code'=>$_POST['state_code'],
				'website'=>$_POST['website'],
				'bank'=>$data['bank'],
				'branch'=>$data['branch'],
				'account_no'=>$data['account_no'],
				'account_type'=>$data['account_type'],
				'ifsc_code'=>$data['ifsc_code'],
				'landmark'=>$data['Landmark'],
				'landline_number'=>$data['Landline_Number'],
				'fax'=>$data['Fax'],
				'pin_code'=>$data['Pin_Code'],
				'country'=>$data['Country'],
				'state'=>$data['State'],
				'city'=>$data['City'],
				'brands'=>$Brands[1],
				'brand_id'=>$Brands[0],
				'rand_code'=>$data['rand_code_'],
				'supplier_name'=>$data['Supplier_Name'],
				'supplier_mobile'=>$data['Supplier_Mobile'],
				'supplier_email'=>$data['Supplier_Email'],
				'mr_ms'=>$data['mr_ms'],
				'department_name'=>$data['Department_Name'],
				//'ecc_number'=>$data['ECC_Number'],
				'ref_no'=>$data['Ref_No'],
				'gst_number'=>$_POST['gst_number']
		);
$arr1 = array_keys($arr);
		
		$arr2 = array_values($arr);
		
		
		
		$val1 = "";
		
		foreach($arr1 as $key)
		{
			$val1.= "`".$key."`,"; 
			
		}
		
		$val1 = chop($val1,",");
		
		$val2 = "";
		
		foreach($arr2 as $key)
		{
			$val2.= "'".$key."',"; 
			
		}
		
		
		
		$val2 = chop($val2,",");
		
		
		$sql = "insert into `supplier_add`(".$val1.")VALUES(".$val2.") ";
        $this->db->query($sql);
          $this->add_user_activity('Supplier','Add New Supplier  '.$data['Company_Name'].'(company name)');
		$this->db->insert('suppliers_multiple_emails',array(
						'email'=>$data['Supplier_Email'],
						'code_'=>$data['rand_code_'],
						'mobile'=>$data['Supplier_Mobile'],
						'name'=>$data['Supplier_Name'],
						'mr_ms'=>$data['mr_ms'],
						'supplier_code'=>'SUP'.$max_val
				));	
		$this->add_user_activity('Supplier','Add New Person '.$data['Supplier_Name'].' in Supplier '.$data['Company_Name']);

		Session::set('Success','Supplier Successfully Added..');
		header('Location:'.URL.'Supplier_Add');
		exit();
	}
function Supplier_Details()
{
	$where="Where `supplier_add`.`company_name` NOT LIKE '%chirag%' AND `supplier_add`.`company_name`!='S A Electronic'";
$where1="Where `supplier_add`.`company_name` NOT LIKE '%chirag%' AND `supplier_add`.`company_name` LIKE '%S A Electronic%'";
$Query = "SELECT * FROM supplier_add ".$where." ORDER BY s_a_id DESC ";
			
		$data_sup=$this->db->select($Query);

$RowCount=count($data_sup);
		if(isset($_GET['page']))
		{
		$GET_Page_Num = $_GET['page'];
}
else
{
$GET_Page_Num=1;
}
		$PerPage = Pagination_Count_Students_List;//Pagination_Count_Students_List
		
		$LastPage = ceil($RowCount/$PerPage);
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;
		

		$Limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;

$data_sup=$this->db->select($Query.$Limit);

			$json = '[';
			
			$first = true;

			foreach ($data_sup as $key => $value) {
				$suppliers_data = $this->suppliers_data_get($value['supplier_code']);
			
				if (!$first) { $json .=  ','; } else { $first = false; }
				$email=$mobile=$name='';
				if(isset($suppliers_data['email']) && $suppliers_data['email']!='')
				{

$email=$suppliers_data['email'];$email=str_replace(' ', '', $email);
				}
				

				if(isset($suppliers_data['name']) && $suppliers_data['name']!='')
				{

$name=$suppliers_data['name'];$name=str_replace(' ', '', $name);
				}
				

				if(isset($suppliers_data['mobile']) && $suppliers_data['mobile']!='')
				{

$mobile=$suppliers_data['mobile'];$mobile=str_replace(' ', '', $mobile);
				}
				

				$json .= '{
					"s_a_id":"'.$value['s_a_id'].'" , 
					"lastpage":"'.$LastPage.'" , 
					"company_name":"'.$value['company_name'].'" , 
					"rand_code":"'.$value['rand_code'].'" , 
					"state":"'.$value['state'].'" , 
					"supplier_code":"'.$value['supplier_code'].'",
					"count_":"'.$suppliers_data['count_'].'",
					"email":"'.$email.'",
					"name":"'.$name.'",
					"mobile":"'.$mobile.'",
					"mr_ms":"'.$suppliers_data['mr_ms'].'",
					"ids":"'.$suppliers_data['ids'].'",
					"brands":"'.$value['brands'].'"


					
				}';
			}

			$json .= ']';
		
		echo $json;

}
	



	function Supplier_Details1(){
		
		$Query = "SELECT * FROM supplier_add  ORDER BY s_a_id DESC";
		
$data_sup=$this->db->select($Query);	
		//$sth = $this->db->prepare($Query);
		//$sth->execute();


		
		//$data = $sth->fetchAll();

		//$RowCount = $sth->RowCount();
$RowCount=count($data_sup);
		if(isset($_GET['page']))
		{
		$GET_Page_Num = $_GET['page'];
}
else
{
$GET_Page_Num=1;
}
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
		
	


		foreach($data as $key => $value) {
			$suppliers_data = $this->suppliers_data_get($value['supplier_code']);
			
		

		
			if (!$first) { $json .=  ','; } else { $first = false; }
			
			$json .= '{ 
				"s_a_id":"'.$value['s_a_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$value['company_name'].'" , 
				"rand_code":"'.$value['rand_code'].'" , 
				"state":"'.$value['state'].'" , 
				"supplier_code":"'.$value['supplier_code'].'",
				"count_":"'.$suppliers_data['count_'].'",
				"email":"'.$suppliers_data['email'].'",
				"name":"'.$suppliers_data['name'].'",
				"mobile":"'.$value['supplier_mobile'].'",
				"mr_ms":"'.$suppliers_data['mr_ms'].'",
				"ids":"'.$suppliers_data['ids'].'",
				"brands":"'.$value['brands'].'"

			} ';
		}
		
		$json .= ']';
		echo $json;
	}

	public function Sup_Details_Get_($data){
		//$data['Suppliers_Find']='DELTON';
		if(!empty($data['Suppliers_Find'])){
			$data_sup = $this->db->select('SELECT `supplier_add`.`s_a_id` as `s_d_id_`,`supplier_add`.`rand_code`,`supplier_add`.`area`,`supplier_add`.`city`,`supplier_add`.`company_name`,`supplier_add`.`supplier_code`,`supplier_add`.`brands`,`supplier_add`.`department_name`,`suppliers_multiple_emails`.`s_m_d_id`,`suppliers_multiple_emails`.`name`,`suppliers_multiple_emails`.`mobile`,`suppliers_multiple_emails`.`email` FROM `supplier_add` LEFT JOIN `suppliers_multiple_emails` ON `supplier_add`.`rand_code`=`suppliers_multiple_emails`.`code_` WHERE `supplier_add`.`company_name` LIKE "%'.$data['Suppliers_Find'].'%" OR `supplier_add`.`brands` LIKE "%'.$data['Suppliers_Find'].'%" OR `suppliers_multiple_emails`.`name` LIKE "%'.$data['Suppliers_Find'].'%" OR `suppliers_multiple_emails`.`mobile` LIKE "%'.$data['Suppliers_Find'].'%" OR `suppliers_multiple_emails`.`email` LIKE "%'.$data['Suppliers_Find'].'%" OR `supplier_add`.`department_name` LIKE "%'.$data['Suppliers_Find'].'%" OR `supplier_add`.`supplier_code` LIKE "%'.$data['Suppliers_Find'].'%" GROUP BY `supplier_add`.`supplier_code`');
//$data_sup = $this->db->select('SELECT `supplier_add`.`s_a_id` as `s_d_id_`,`supplier_add`.`rand_code`,`supplier_add`.`area`,`supplier_add`.`city`,`supplier_add`.`company_name`,`supplier_add`.`supplier_code`,`supplier_add`.`brands`,`supplier_add`.`department_name`,`suppliers_multiple_emails`.`s_m_d_id`,`suppliers_multiple_emails`.`name`,`suppliers_multiple_emails`.`mobile`,`suppliers_multiple_emails`.`email` FROM `supplier_add` LEFT JOIN `suppliers_multiple_emails` ON `supplier_add`.`rand_code`=`suppliers_multiple_emails`.`code_` GROUP BY `supplier_add`.`supplier_code`');
			
			
			$json = '[';
			$first = true;

			foreach ($data_sup as $key => $value) {
				$suppliers_data = $this->suppliers_data_get($value['supplier_code']);
			
				if (!$first) { $json .=  ','; } else { $first = false; }
				
				$json .= '{
					"s_a_id":"'.$value['s_d_id_'].'" , 
					"company_name":"'.$value['company_name'].'" , 
					"rand_code":"'.$value['rand_code'].'" , 
					"supplier_code":"'.$value['supplier_code'].'",
					"count_":"'.$suppliers_data['count_'].'",
					"email":"'.$suppliers_data['email'].'",
					"name":"'.$suppliers_data['name'].'",
					"mobile":"'.$suppliers_data['mobile'].'",
					"mr_ms":"'.$suppliers_data['mr_ms'].'",
					"ids":"'.$suppliers_data['ids'].'",
					"brands":"'.$value['brands'].'"
				}';
			}

			$json .= ']';
			echo $json;
		}else{
			$_data_ = $this->db->select('SELECT * FROM items WHERE item_name LIKE "%'.$data['Product'].'%" OR item_description LIKE "%'.$data['Product'].'%" OR brands LIKE "%'.$data['Product'].'%" GROUP BY suppliers_code');
			$values_data = '';
			foreach ($_data_ as $value) {
				$values_data .= '"'.$value['suppliers_code'].'",';
			}
			$values_data = explode('"",', substr($values_data, 0,-1));
			$values_data = array_filter($values_data);
			
			$values_data = implode(',', $values_data);
			$data_sup = $this->db->select('SELECT `supplier_add`.`s_a_id` as `s_d_id_`,`supplier_add`.`rand_code`,`supplier_add`.`area`,`supplier_add`.`city`,`supplier_add`.`company_name`,`supplier_add`.`supplier_code`,`supplier_add`.`brands`,`supplier_add`.`department_name`,`suppliers_multiple_emails`.`s_m_d_id`,`suppliers_multiple_emails`.`name`,`suppliers_multiple_emails`.`mobile`,`suppliers_multiple_emails`.`email` FROM `supplier_add` LEFT JOIN `suppliers_multiple_emails` ON `supplier_add`.`rand_code`=`suppliers_multiple_emails`.`code_` WHERE `supplier_add`.`supplier_code` IN('.$values_data.') GROUP BY `supplier_add`.`supplier_code`');
			
			$json = '[';
			$first = true;

			foreach ($data_sup as $key => $value) {
				$suppliers_data = $this->suppliers_data_get($value['rand_code']);
			
				if (!$first) { $json .=  ','; } else { $first = false; }
				
				$json .= '{
					"s_a_id":"'.$value['s_d_id_'].'" , 
					"company_name":"'.$value['company_name'].'" , 
					"rand_code":"'.$value['rand_code'].'" , 
					"supplier_code":"'.$value['supplier_code'].'",
					"count_":"'.$suppliers_data['count_'].'",
					"email":"'.$suppliers_data['email'].'",
					"name":"'.$suppliers_data['name'].'",
					"mobile":"'.$suppliers_data['mobile'].'",
					"mr_ms":"'.$suppliers_data['mr_ms'].'",
					"ids":"'.$suppliers_data['ids'].'",
					"brands":"'.$value['brands'].'"
				}';
			}

			$json .= ']';
			echo $json;
		}
	}

	public function suppliers_data_get($supplier_code){
		$all_sup_data = array();
		$data = $this->db->select('SELECT * FROM suppliers_multiple_emails WHERE `supplier_code` = "'.$supplier_code.'" ');
		$email	= '';
		$name	= '';
		$mobile	= '';
		$mr_ms	= '';
		$count = 1;
		$count_ = '';
		$ids = '';
		foreach ($data as $value) {
			$email .= $value['email'].'____||||';
			$name .= $value['name'].'____||||';  
			$mobile .= $value['mobile'].'____||||';  
			$mr_ms .= $value['mr_ms'].'____||||';  
			$count_ = $count++;
			$ids .= $value['s_m_d_id'].'____||||';
		}

		$all_sup_data['count_'] = $count_;
		$all_sup_data['email'] = substr($email, 0,-8);
		$all_sup_data['name'] = substr($name, 0,-8);
		$all_sup_data['mobile'] = substr($mobile, 0,-8);
		$all_sup_data['mr_ms'] = substr($mr_ms, 0,-8);
		$all_sup_data['ids'] = substr($ids, 0,-8);

		return $all_sup_data;
	}

	public function supplier_data_send_to_db($data){

			$mr_ms_ = explode('____', $data['mr_ms_']);
			$name_ = explode('____', $data['name_']);
			$emails_ = explode('____', $data['emails_']);
			$mobile_ = explode('____', $data['mobile_']);
		$supplier_info = $this->db->select('SELECT * FROM supplier_add WHERE supplier_code = "'.$_GET['Suppliers_Code'].'" ');
			foreach ($mr_ms_ as $key => $cu_value) {
			
				$this->db->insert('suppliers_multiple_emails',array(
						'email'=>$emails_[$key],
						'code_'=>$data['Company_Code'],
						'mobile'=>$mobile_[$key],
						'name'=>$name_[$key],
						'mr_ms'=>$cu_value,
						'supplier_code'=>$_GET['Suppliers_Code']
				));


				if(count($supplier_info)>0)
				{
                 $this->add_user_activity('Supplier','Add new Person '.$name_[$key].' in Supplier '.$supplier_info[0]['company_name']);
				}	

				
			}
			$json = '[';
			$first = true;
			$supplier_code = $this->db->select('SELECT * FROM suppliers_multiple_emails WHERE code_ = "'.$data['Company_Code'].'" ');
			foreach ($supplier_code as $values) {
				if (!$first) { $json .=  ','; } else { $first = false; }
				$json .= '{"s_m_d_id":"'.$values['s_m_d_id'].'",';
				$json .= '"email":"'.$values['email'].'", ';
				$json .= '"p_name":"'.$values['name'].'", ';
				$json .= '"mobile_number":"'.$values['mobile'].'", ';
				$json .= '"code_":"'.$values['code_'].'", ';
				$json .= '"supplier_code":"'.$_GET['Suppliers_Code'].'", ';
				$json .= '"mr_ms":"'.$values['mr_ms'].'"}';
			}
			$json .= ']';
			echo $json;
	}
	function send_data_to_db_items_insert($data){
		$this->db->insert('items',array(
						'item_name'=>$data['name_'],
						'item_description'=>$data['description_'],
						'brands'=>$data['Brands'],
						'brand_id'=>$data['Brands_Id'],
						'suppliers_code'=>$data['Suppliers_Code_']
				));
	}
	function send_data_to_db_items_($code){
		
		$items_data_ = $this->db->select('SELECT * FROM items WHERE suppliers_code = "'.$code.'" ');
		$json = '[';
		$first = true;
		foreach ($items_data_ as $values) {
			if (!$first) { $json .=  ','; } 
			else { $first = false; }
			$json .= '{"i_id":"'.$values['i_id'].'",';
			$json .= '"item_name":"'.$values['item_name'].'", ';
			$json .= '"item_description":"'.$values['item_description'].'", ';
			$json .= '"brands":"'.$values['brands'].'", ';
			$json .= '"suppliers_code":"'.$values['suppliers_code'].'"}';
		}
		$json .= ']';
		echo $json;
	}

	function Supplier_Email_Data_Delete($id){

		$datax = $this->db->SELECT("SELECT * from suppliers_multiple_emails WHERE s_m_d_id='".$id."'");
		if(count($datax)>0)
		{
			$name=$datax[0]['name'];
           $datax = $this->db->SELECT("SELECT * from supplier_add WHERE supplier_code='".$datax[0]['supplier_code']."'");
           if(count($datax)>0)
           {
$this->add_user_activity("Supplier","Delete Person ".$name." From Supplier ".$datax[0]['company_name']);
           }
		}

		
		$sth = $this->db->prepare("DELETE FROM suppliers_multiple_emails WHERE s_m_d_id = :S_M_D_Id");
		$sth->execute(array(':S_M_D_Id' => $id));
	}
	function Items_Data_Delete($id){
		$sth = $this->db->prepare("DELETE FROM items WHERE i_id = :I_Id");
		$sth->execute(array(':I_Id' => $id));
			
	}

	function Supplier_Edit($id){
		$data = array();
		$Supplier = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$id.'" ');
		$suppliers_multiple_emails = $this->db->select('SELECT * FROM suppliers_multiple_emails WHERE supplier_code = "'.$Supplier[0]['supplier_code'].'" ');
		$Supplier_Items = $this->db->select('SELECT * FROM items WHERE suppliers_code = "'.$Supplier[0]['supplier_code'].'" ');
		$data['Supplier_Data'] = $Supplier;
		$data['Suppliers_Multiple_Emails_Data'] = $suppliers_multiple_emails;
		$data['Supplier_Items'] = $Supplier_Items;
		return $data;
	}
	
	function Update_Supplier($data){
		$Brands = explode('---', $data['Brands']);
		$postData = array(
				'company_name'=>$data['Company_Name'],
				'supplier_code'=>$data['Suppliers_Code'],
				'code_'=>str_replace("SUP", "", $data['Suppliers_Code']),
				'area'=>$data['Area_Location'],
				'address'=>$data['Address'],
				//'cst_number'=>$data['CST_Number'],
				//'tin_number'=>$data['TIN_Number'],
				'state_code'=>$_POST['state_code'],
				'website'=>$_POST['website'],
				'bank'=>$data['bank'],
				'branch'=>$data['branch'],
				'account_no'=>$data['account_no'],
				'account_type'=>$data['account_type'],
				'ifsc_code'=>$data['ifsc_code'],
				'landmark'=>$data['Landmark'],
				'landline_number'=>$data['Landline_Number'],
				'fax'=>$data['Fax'],
				'pin_code'=>$data['Pin_Code'],
				'country'=>$data['Country'],
				'state'=>$data['State'],
				'city'=>$data['City'],
				'brands'=>$Brands[1],
				'brand_id'=>$Brands[0],
				'supplier_name'=>$data['Supplier_Name'],
				'supplier_mobile'=>$data['Supplier_Mobile'],
				'supplier_email'=>$data['Supplier_Email'],
				'mr_ms'=>$data['mr_ms'],
				'department_name'=>$data['Department_Name'],
				//'ecc_number'=>$data['ECC_Number'],
				'ref_no'=>$data['Ref_No'],
				'gst_number'=>$_POST['gst_number']
		);	
		$this->db->update('supplier_add', $postData, "`s_a_id` = '{$data['id']}' ");
		
		$this->add_user_activity('Supplier','Edit Supplier  '.$data['Company_Name'].'(company name)');
		Session::set('Success','Successfully UpDate..');
		header('Location:'.URL.'Supplier_Add');
		exit();		
	}

	public function Get_Supplier_new($value){
		$data_ = array();
		
		$data = $this->db->select('SELECT `supplier_add`.`rand_code`,`supplier_add`.`area`,`supplier_add`.`city`,`supplier_add`.`company_name`,`supplier_add`.`supplier_code`,`supplier_add`.`brands`,`supplier_add`.`department_name`,`suppliers_multiple_emails`.`s_m_d_id`,`suppliers_multiple_emails`.`name`,`suppliers_multiple_emails`.`mobile`,`suppliers_multiple_emails`.`email` FROM `supplier_add` LEFT JOIN `suppliers_multiple_emails` ON `supplier_add`.`rand_code`=`suppliers_multiple_emails`.`code_` WHERE `supplier_add`.`company_name` LIKE "%'.$value.'%" OR `supplier_add`.`brands` LIKE "%'.$value.'%" LIMIT 0,20');
		
		foreach ($data as $key => $row) {
			 $data_[] = array(
	                    'label' 			=> 	$row['brands'].' - ('.$row['name'].' || '.$row['area'].' || '.$row['city'].')',
	                    'value' 			=> 	$row['name'],
	                    's_m_d_id' 			=>	$row['s_m_d_id'],
	                    'name'				=>	$row['name'],
	                    'company_name'		=>	$row['company_name'],
						'supplier_email'	=>	$row['email'],
						'supplier_code'		=>	$row['supplier_code'],
						'rand_code'			=>	$row['rand_code'],
						'mobile_number'		=>	$row['mobile'],
						'department_name'	=>	$row['department_name'],
						'brands'			=> 	$row['brands']
	                    );
		}

		echo json_encode($data_);

	}

	public function Get_Supplier($value){
		$data_ = array();
		
		$data = $this->db->select('SELECT `supplier_add`.`rand_code`,`supplier_add`.`area`,`supplier_add`.`city`,`supplier_add`.`company_name`,`supplier_add`.`supplier_code`,`supplier_add`.`brands`,`supplier_add`.`department_name`,`suppliers_multiple_emails`.`s_m_d_id`,`suppliers_multiple_emails`.`name`,`suppliers_multiple_emails`.`mobile`,`suppliers_multiple_emails`.`email` FROM `supplier_add` LEFT JOIN `suppliers_multiple_emails` ON `supplier_add`.`rand_code`=`suppliers_multiple_emails`.`code_` WHERE `supplier_add`.`company_name` LIKE "%'.$value.'%" OR `supplier_add`.`brands` LIKE "%'.$value.'%" OR `suppliers_multiple_emails`.`name` LIKE "%'.$value.'%" OR `suppliers_multiple_emails`.`mobile` LIKE "%'.$value.'%" OR `suppliers_multiple_emails`.`email` LIKE "%'.$value.'%" OR `supplier_add`.`department_name` LIKE "%'.$value.'%" OR `supplier_add`.`supplier_code` LIKE "%'.$value.'%" LIMIT 0,20');
		
		foreach ($data as $key => $row) {
			 $data_[] = array(
	                    'label' 			=> 	$row['brands'].' - ('.$row['name'].' || '.$row['area'].' || '.$row['city'].')',
	                    'value' 			=> 	$row['name'],
	                    's_m_d_id' 			=>	$row['s_m_d_id'],
	                    'name'				=>	$row['name'],
	                    'company_name'		=>	$row['company_name'],
						'supplier_email'	=>	$row['email'],
						'supplier_code'		=>	$row['supplier_code'],
						'rand_code'			=>	$row['rand_code'],
						'mobile_number'		=>	$row['mobile'],
						'department_name'	=>	$row['department_name'],
						'brands'			=> 	$row['brands']
	                    );
		}

		echo json_encode($data_);

	}
		
		function Get_Supplier_Items($value){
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

	function Supplier_Delete($data){
		
		$datax = $this->db->SELECT("SELECT * from `supplier_add` WHERE `s_a_id` = '".$data['s_id']."'");
		
		
		
		$sth = $this->db->query("DELETE FROM `suppliers_multiple_emails` WHERE `supplier_code` = '".$datax[0]['supplier_code']."'");


		$s_th = $this->db->query("DELETE FROM `supplier_add` WHERE `s_a_id` = '".$data['s_id']."'");

			if(count($datax)>0)
		{
 $this->add_user_activity('Supplier','Delete Supplier '.$datax[0]['company_name'].'(company name)');
		}


		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Supplier_Add');
		exit();
	}

// /END //
}
