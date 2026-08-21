<?php

class Dc_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	
	public function get_mail_by_id($id,$mail_id){
		
		$sql = "SELECT * FROM `dc_mails` dm LEFT OUTER JOIN `customer_multiple_emails` cme ON dm.`customer_email_id` = cme.`c_m_e_id` WHERE dm.`dc_id` = '".$id."' AND dm.`id` = '".$mail_id."'";
		
		$qt_data = $this->db->select($sql);
		
		return $qt_data;
	}
	
	function uncheck_qt($id){
		
		
		$ids = explode('---', $id);
		$this->db->query("UPDATE `dc_mails` SET `del_status` = '1',`send_status` = '0' WHERE id = '".$ids[0]."'");
		header('Location:'.URL.'Dc/dc_Edit/'.$ids[1]);
	
	}
	
	
	public function get_send_status($id,$mail_id){
		
		$sql = "SELECT * FROM `dc_mails` WHERE `dc_id` = '".$id."' AND `id` = '".$mail_id."'";
		
		$qt_data = $this->db->select($sql);
		
		echo $qt_data[0]['send_status'];
	}
	
	
	public function dc_Edit($id){
		$data = array();
		$qt_data = $this->db->select("SELECT * FROM `dc` WHERE `id` = '".$id."'");
		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$qt_data[0]['customer_id']);
		

	$data['states'] = $this->db->select('SELECT * FROM `state` WHERE `countryid` = '.$customer_details[0]['country']);
		
$data['countries'] = $this->db->select('SELECT * FROM `country`');
$sql =  'SELECT * FROM `citys` c LEFT OUTER JOIN `state` s ON c.`stateid` = s.`id`  WHERE `statename` = "'.$customer_details[0]['state'].'"';




$data['cities'] = $this->db->select($sql);

		$all_data = '';
		
		
		
		$testxy = $this->db->select("SELECT * from `dc_mails` WHERE `dc_id` = '".$id."'");


		
         foreach($testxy as $key)
		 {
		
		$cust_det = $this->db->select("SELECT * from `customer_multiple_emails` WHERE `c_m_e_id` = '".$key['customer_email_id']."'");
		
	
        
		if($key['del_status']=='0')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input checked name="Customer_Details_[]" value="update---'.$key['id'].'---'.$cust_det[0]['email'].'---'.$cust_det[0]['mobile_number'].'" type="checkbox" disabled="disabled">'.$cust_det[0]['email'].' ('.$cust_det[0]['mobile_number'].') <a id="uncheck" href="'.URL.'Dc/uncheck_qt/'.$key['id'].'---'.$id.'" class="btn btn-red" style="cursor: pointer;"><i class="fa fa-trash-o delete"></i></a></label>';
		}
		elseif($key['del_status']=='1')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="update---'.$key['id'].'---'.$cust_det[0]['email'].'---'.$cust_det[0]['mobile_number'].'" type="checkbox">'.$cust_det[0]['email'].' ('.$cust_det[0]['mobile_number'].')';
			
			
		}
		
		
		 
		 } 
		 
		 
		
		$customer_multiple_and_units_all_data_ = $all_data;
		
		$data['customer_multiple_and_units_all_data'] = $customer_multiple_and_units_all_data_;
		$data['customer_units_check'] = count($customer_multiple_units);
		$data['customer_details'] = $customer_details;

        $sql = 'SELECT * FROM `dc_items` WHERE rad_code = "'.$qt_data[0]['rad_code'].'"';
		
		$add_items_manage = $this->db->select($sql);				
		$data['qt_data'] = $qt_data;
		$data['add_items_manage'] = $add_items_manage;
		
		
		$data['company_details'] = $this->company_details();
		return $data;
	}
	
	public function company_name_get($id){
		
		$qt_data = $this->db->select("SELECT company_name FROM customer_details WHERE c_d_id = '".$id."'");
		
		return $qt_data;
	}
	
	public function dc_Delete($id){
		
	    $this->db->select("DELETE FROM `dc` WHERE `id` = '".$id."'"); 
		$this->db->select("DELETE FROM `dc_items` WHERE `dc_id` = '".$id."'"); 
		$this->db->select("DELETE FROM `dc_mails` WHERE `dc_id` = '".$id."'"); 
		
	}
	
	
	public function _for_get($id){
		$data = $this->db->select("SELECT * FROM company_details WHERE `c_d_id` = '".$id."'");
		return $data[0]['company_name']; 
	}
	
	
	function dc_details_get(){

		$Query = "SELECT * FROM `dc` ORDER BY id DESC";
		$sth = $this->db->prepare($Query);
		$sth->execute();

		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = 15;//Pagination_Count_Students_List
		
		$LastPage = ceil($RowCount/$PerPage);
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;

		$Limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;	
		$sth = $this->db->prepare($Query.$Limit);

		$sth->execute();
		
		$data = $sth->fetchAll();

		
		$json = '[';
		$first = true;
		

	
		
		foreach($data as $key) {
		


			$company_name = $this->company_name_get($key['c_d_id']);
			$_for_get = $this->_for_get($key['for']);
			$for_get = '';
			if($_for_get == 'DELTON PNEUMATICS'){
				$for_get = 'DP';
			}else if($_for_get == 'Delton Air Control'){
				$for_get = 'DAC';
			}
			$date_time_ = $key['date_'];
			$date_time_ = explode('_', $date_time_);
			
			
			$made_by = $key['made_by'];
		
			
			
		$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$key['customer_id']."'");
		

		if(!empty($datax[0]['company_name'])){
				$company_name_ = $datax[0]['company_name'];
			}else{
				$company_name_ = 'N/A';
			}
			
			$sql = "select dm.`id` as `idx`,dm.*,cme.* from `dc_mails` dm LEFT OUTER JOIN `customer_multiple_emails` cme ON dm.`customer_email_id` = cme.`c_m_e_id` WHERE dm.`dc_id` = '".$key['id']."' AND dm.`del_status` = '0'";
	
		
		$dataxy = $this->db->SELECT($sql);
	
        
        
			$arr = array();
			
			$arr2 = array();
            $cnt = 0;		
		$check = '';
			foreach($dataxy as $keyx)
			{
				
				
				array_push($arr,$keyx['idx'].'---'.$keyx['email'].'---'.$keyx['mobile_number']);
					
				
			}
	

	       $check = implode("||",$arr); 
	
			$count = count($arr);
if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"dc_id":"'.$key['id'].'",';
			$json .= '"company_name":"'.$company_name_.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"lastpage":"'.$LastPage.'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$for_get.'", ';
			$json .= '"Code":"'.$key['rad_code'].'", ';
			
			$json .= '"made_by":"'.$made_by.'", ';
			
			$json .= '"mails":"'.$check.'", ';
			
			$json .= '"emails_count":"'.$count.'", ';
			
			$json .= '"dc_number":"'.$key['id'].'"}';
		}
			$json .= ']';
		
		echo $json;
	}
	
	
	public function get_dc_by_id($id){
		return $this->db->select('SELECT * FROM `dc` WHERE `id`="'.$id.'"');
	}
	
	
	public function get_customer_details($id){
		
		
		return $this->db->select('SELECT * FROM `customer_details` WHERE `c_d_id`="'.$id.'"');
	}
	
	
	public function get_dc_item_details($rad_code){
		
		
		return $this->db->select('SELECT * FROM `dc_items` WHERE `rad_code`="'.$rad_code.'"');
	}
	
	
	
	public function get_dc_mails_by_id($id){
		return $this->db->select('SELECT * FROM `dc_mails` WHERE `dc_id`="'.$id.'"');
	}
	
	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}

	 public function cuntry_get($id){
		$data = $this->db->select("SELECT * FROM `countries` WHERE `id = '".$id."' ");
		
		if(empty($data[0]['name'])){
			$data[0]['name'] = 'N/A';
		}else{
			return $data[0]['name'];
		}
	}
	
	
	public function Get_Customer($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM customer_details WHERE company_name LIKE "%'.$value.'%" OR mobile_number LIKE "%'.$value.'%" LIMIT 10');
		foreach($data as $key => $row) {
		
 
        

$sql = "select * from  `customer_multiple_emails`  WHERE `customer_code` = '".$row['customer_code']."'";
		
	
		
		$dataxx = $this->db->SELECT($sql);
	
     
        
			
         	
		$check = '';
			foreach($dataxx as $keyx)
			{
				
				
				
				$check.= $keyx['c_m_e_id'].'---'.$keyx['email'].'---'.$keyx['mobile_number'].'||';	
				
			}
$check = chop($check,'||');

			 $data_[] = array(
	                    'label' => $row['company_name'].' - ('.$row['area_location'].')',
	                    'value' => $row['company_name'],
	                    'c_d_id' =>$row['c_d_id'],
	                    'customer_name'=>$row['customer_name'],
	                    'company_name'=>$row['company_name'],
	                    'department_name'=>$row['department_name'],
						'tin_number'=>$row['tin_number'],
						'cst_number'=>$row['cst_number'],
						'ref_no'=>$row['ref_no'],
						'area_location'=>$row['area_location'],
						'fax'=>$row['fax'],
						'email'=>$row['email'],
						'state'=>$row['state'],
						'address'=>$row['address'],
						'customer_code'=>$row['customer_code'],
						'ecc_number'=>$row['ecc_number'],
						'mobile_number'=>$row['mobile_number'],
						'landline_number'=>$row['landline_number'],
						'country'=>$this->cuntry_get($row['country']),
						'city'=>$row['city'],
						'pin_code'=>$row['pin_code'],
						'mails'=>$check
						
	                    );
		}

		echo json_encode($data_);
	}

	
	function add_items_data_save($data) {
	
       $count_val = $this->db->select('SELECT * FROM `dc_items` WHERE `id` = "'.$data['id'].'" AND rad_code = "'.$data['rad_code'].'" ');
		
		if(count($count_val) == 0){
			$this->db->insert('dc_items',$data);
		}else{
            
             $arr  = array();			
			 
			 foreach($data as $key => $val)
			 {
				 if($key!="id")
				 {
					 
					 $arr[$key] = $val;
				 }
				 else{
					 
					 $idx = $val;
				 }
				 
			 }
				
			$this->db->update('dc_items', $arr, "`id` = '$idx' ");
   
	}
	}
	
	function dc_save($data) {
		
		$arr = array();
		
		$mails = $data['Customer_Details_'];
	
		
		$arr['customer_id'] = $data['Customer_id'];
		
		$arr['for'] = $data['For'];
		$arr['rad_code'] = $data['rad_code'];
		$arr['date_'] = date('y-m-d_H:i:s');
		
		$arr['made_by'] = Session::get('Email');
		$this->db->insert('dc',$arr);
		
		$id = $this->db->lastInsertId();
		
		foreach($mails as $key)
		{
		$arr = array();
		$parts = explode("---",$key);
		$arr['dc_id'] = $id;
		$arr['customer_email_id'] = $parts[0];
		$arr['send_status'] = '0';
		$arr['del_status'] = '0';
		$this->db->insert('dc_mails',$arr);
		}
		
		
	}
	
	function dc_edit_save($data) {
		
	


		
		$arr = array();
		
		$mails = $data['Customer_Details_'];
	
	
	    $dc_id = $data['dc_id'];  
		
		$arr['customer_id'] = $data['Customer_id'];
		
		$arr['for'] = $data['For'];
		$arr['rad_code'] = $data['rad_code'];
		$arr['date_'] = date('y-m-d_H:i:s');
		
		$arr['made_by'] = Session::get('Email');
		
		
		
	$this->db->update('dc', $arr, "`id` = '$dc_id' ");
		
		
			$sql = "SELECT count(*) as count from `dc_mails` WHERE `dc_id` = '".$id."'";
			
			$data = $this->db->query($sql);
			$num = count($data);
			
			if($num==0)
			{
			$sql1 = "SELECT * from `customer_multiple_emails` WHERE `customer_code` = '".$data['customer_code']."'";
			$query1 = $this->db->query($sql1);
			foreach($query1 as $key)
			{
				$email = $key['c_m_e_id'];
				$this->db->query("INSERT into `dc_mails`(`dc_id`,`customer_email_id`,`send_status`,`del_status`)VALUES('$id','$email','0','0')");
            }	
			}
			else
			{
			
			
        
			 
			 foreach($mails as $key)			
			 {
				 $emailx = explode("---",$key);
				 $emaily = $emailx[1];
				 $sql = "UPDATE `dc_mails` SET `send_status` = '0',`del_status`= '0' WHERE `id`='".$emaily."'";
				 $this->db->query($sql);
				 
			 }
			
				
			}
			
		
		
	}
	
}