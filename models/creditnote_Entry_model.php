<?php

class creditnote_Entry_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	
	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}
public function company_details_(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details where c_d_id!="3"');
	}
function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="18"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}


public function convert_quote_to_invoice($id)
	{
		$data = $this->db->select("SELECT * FROM `creditnote_for_customer` qc , `creditnote_save` qs  WHERE qs.`q_s_id` = '$id' AND qc.`creditnote_id` = '$id' ");
		$datax = $this->db->select("SELECT MAX(`num_form`) as `max_no` FROM `save_invoice_bill_business_terms`");
	$max_no = $datax[0]['max_no'];
	
	
	
	$arr = array();
	$arr['invoice_number'] = $max_no+1;
	
	$arr['date_'] = date('d/m/Y');
	$arr['date_and_time'] = date('d/m/Y_H:i:s');
	$arr['date_dis'] = date('d/m/Y');
	$arr['c_d_id'] = $data[0]['c_d_id'];
	$arr['rand_code'] = $data[0]['rad_code'];
	$arr['sales_tax'] = $data[0]['sales_tax'];
	$arr['order_no'] = '';
	$arr['delivery_challan_no'] = '';
	$arr['lr_no'] = ''; 
	$arr['for'] = $data[0]['for'];
	$arr['despatch_to'] = '';
	$arr['payment'] = $data[0]['payment'];
	$arr['n_b'] = '';
	$arr['made_it'] = $data[0]['made_it'];
	$arr['made_it_user'] = $data[0]['made_it_user'];
	$arr['made_it_pass'] = $data[0]['made_it_pass'];
	$arr['cst'] = $data[0]['cst'];
	$arr['on_or_off'] = 'on';
	$arr['on_off_code'] = '';
	$arr['p_f'] = $data[0]['p_f'];
	$arr['ed'] = '';
	$arr['freight'] = $data[0]['freight'];
	$arr['insurance'] = '';
	$arr['order_no_date'] = '';
	$arr['l_r_no_date'] = '';
	$arr['delivery_challan_no_date'] = '';
	$arr['despatch_to_date'] = '';
	$arr['dalate_'] = '';
	$arr['payment_type'] = '';
	$arr['credit_date'] = '';
	$arr['credit_advance_amount'] = '';
	$arr['ond_or_new'] = 'New';
    $arr['bank_name'] = '';
    $arr['branch']  = '';
	$arr['city'] = '';
	$arr['state']  = '';
	$arr['cheque_number']  = '';
	$arr['cheque_date'] = '';
	
	$email = $data[0]['email'];
	
	$email1 = explode("____||||",$email);
	
	$arr['emails'] = $email1[0];
	$arr['ond_or_new'] = 'New';
	$arr['num_form'] = $max_no+1;
	
	//print_r($arr);exit;
   $this->db->insert("save_invoice_bill_business_terms",$arr);
		
  header("Location:".URL."Sales");      
	

	
	
	}
	public function add_items_data_save($data){
		$count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rad_code = "'.$data['rad_code'].'" ');
		
		if(count($count_val) == 0){
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$data['item_id'],
					'item_name'		=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'			=>$data['total'],
					'rad_code'		=>$data['rad_code'],
					'dis'			=>$data['dis'],
					'with_dis'		=>$data['With_Dis'],
					'dis_price'		=>$data['Dis_Price']
				));
		}else{

			$postData = array(
					'item_id'		=>$data['item_id'],
					'item_name'	=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'		=>$data['total'],
					'rad_code'		=>$data['rad_code']
			);	
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$count_val[0]['a_i_m_id']}' ");
			
		}

	}
	
	function clean($string) {
		$string = str_replace('/', ' bar ', $string); // Replaces all spaces with hyphens.
		$string = str_replace('#', 'yash', $string); // Replaces all spaces with hyphens.
		$string_val = preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
		$string_val_y = str_replace('yash', '#', $string_val); // Replaces all spaces with hyphens.
		$string_val_ = str_replace(' bar ', '/', $string_val_y); // Replaces all spaces with hyphens.
		return trim($string_val_);
	}

	public function Get_Item_Info($value){
		
		$sql = "SELECT DISTINCT(item_name),item_description,price,i_id,qty FROM `items` WHERE item_name LIKE '%".$value."%' LIMIT 0,10";
		
		
		$email_data_ = $this->db->select($sql);
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$this->clean($value['item_name']).'",';
			$json .= '"label":"'.$this->clean($value['item_name']).' ('.$this->clean($value['item_description']).')",';
			$json .= '"item_name":"'.$this->clean($value['item_name']).'",';
			$json .= '"description":"'.$this->clean($value['item_description']).'",';
			$json .= '"price_":"'.$value['price'].'",';
			$json .= '"i_id":"'.$value['i_id'].'",';
			$json .= '"qty":"'.$value['qty'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}
	
	/*function Customer_Details_Scr($id){
		
	}
*/
	public function creditnote_Follow_Up($id){
		$qt_data = $this->db->select('SELECT * FROM creditnote_save WHERE q_s_id = '.$id.'');
		if(count($qt_data) == 0){
			Session::set('Error','creditnote Could Not Find..');
			header('Location:'.URL.'creditnote_Entry');
			exit();
		}else{
			if($qt_data[0]['follow_up'] == ''){
				$postData_ = array(
					'follow_up'=>'done'
				);
				$this->db->update('creditnote_save', $postData_, "`q_s_id` = '{$id}' ");
				
			}elseif($qt_data[0]['follow_up'] == 'done'){
				$postData_ = array(
					'follow_up'=>'no'
				);
				$this->db->update('creditnote_save', $postData_, "`q_s_id` = '{$id}' ");
				
			}else{
				$postData_ = array(
					'follow_up'=>'done'
				);
				$this->db->update('creditnote_save', $postData_, "`q_s_id` = '{$id}' ");
			} 

			$this->q_d_a_s();
			Session::set('Success','creditnote Successfully Followed Up..');
			header('Location:'.URL.'creditnote_Entry');
			exit();
		}
	}

	function units_data_get($unit_id,$c_email,$c_mobile,$rad_code){
		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_u = "'.$unit_id.'" ');
		$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE units_ids = "'.$unit_id.'" AND email = "'.$c_email.'" AND mobile_number = "'.$c_mobile.'" ');
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE customer_code = "'.$customer_multiple_units[0]['c_m_code'].'" ');
		$country = $this->country_get($customer_details[0]['country']);
		if($country == 'no'){
			$country_ = $value['country'];
		}else{
			$country_ = $country;
		}
		$this->db->insert('units_and_email_data_sent_qt',
			array(
				'unit_id'=>$unit_id,
				'c_emails'=>$c_email,
				'email_sent'=>'Pending',
				'c_mobile'=>$c_mobile,
				'c_names'=>$customer_multiple_emails[0]['customer_name'],
				'c_addrs'=>$customer_multiple_units[0]['unit_address'],
				'c_d_id'=>$customer_multiple_units[0]['c_m_code'],
				'qt_code'=>$rad_code,
				'company_name'=>$customer_details[0]['company_name'],
				'department_name'=>$customer_details[0]['department_name'],
				'tin_number'=>$customer_details[0]['tin_number'],
				'cst_number'=>$customer_details[0]['cst_number'],
				'ref_no'=>$customer_details[0]['ref_no'],
				'area_location'=>$customer_details[0]['area_location'],
				'fax'=>$customer_details[0]['fax'],
				'state'=>$customer_details[0]['state'],
				'customer_code'=>$customer_details[0]['customer_code'],
				'ecc_number'=>$customer_details[0]['ecc_number'],
				'landline_number'=>$customer_details[0]['landline_number'],
				'country'=>$country_,
				'city'=>$customer_details[0]['city'],
				'pin_code'=>$customer_details[0]['pin_code'],
				'landmark'=>$customer_details[0]['landmark'],
				'mr_ms'=>$customer_details[0]['mr_ms'],
				'print_root'=>'Print'
				));

	}

	function email_data_get($c_d_id,$c_email,$c_mobile,$rad_code){
		$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE email = "'.$c_email.'" AND mobile_number = "'.$c_mobile.'" ');
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$c_d_id.'" ');
		$country = $this->country_get($customer_details[0]['country']);
		if($country == 'no'){
			$country_ = $value['country'];
		}else{
			$country_ = $country;
		}
		if(count($customer_multiple_emails) == 0){
			$this->db->insert('units_and_email_data_sent_qt',
			array(
				'unit_id'=>0,
				'c_emails'=>$c_email,
				'email_sent'=>'Pending',
				'c_mobile'=>$c_mobile,
				'c_names'=>$customer_details[0]['customer_name'],
				'c_addrs'=>$customer_details[0]['address'],
				'c_d_id'=>$c_d_id,
				'qt_code'=>$rad_code,
				'company_name'=>$customer_details[0]['company_name'],
				'department_name'=>$customer_details[0]['department_name'],
				'tin_number'=>$customer_details[0]['tin_number'],
				'cst_number'=>$customer_details[0]['cst_number'],
				'ref_no'=>$customer_details[0]['ref_no'],
				'area_location'=>$customer_details[0]['area_location'],
				'fax'=>$customer_details[0]['fax'],
				'state'=>$customer_details[0]['state'],
				'customer_code'=>$customer_details[0]['customer_code'],
				'ecc_number'=>$customer_details[0]['ecc_number'],
				'landline_number'=>$customer_details[0]['landline_number'],
				'country'=>$country_,
				'city'=>$customer_details[0]['city'],
				'pin_code'=>$customer_details[0]['pin_code'],
				'landmark'=>$customer_details[0]['landmark'],
				'mr_ms'=>$customer_details[0]['mr_ms'],
				'print_root'=>'Print'
				));

		}else{

		$this->db->insert('units_and_email_data_sent_qt',
			array(
				'unit_id'=>0,
				'c_emails'=>$c_email,
				'email_sent'=>'Pending',
				'c_mobile'=>$c_mobile,
				'c_names'=>$customer_multiple_emails[0]['customer_name'],
				'c_addrs'=>$customer_details[0]['address'],
				'c_d_id'=>$c_d_id,
				'qt_code'=>$rad_code,
				'company_name'=>$customer_details[0]['company_name'],
				'department_name'=>$customer_details[0]['department_name'],
				'tin_number'=>$customer_details[0]['tin_number'],
				'cst_number'=>$customer_details[0]['cst_number'],
				'ref_no'=>$customer_details[0]['ref_no'],
				'area_location'=>$customer_details[0]['area_location'],
				'fax'=>$customer_details[0]['fax'],
				'state'=>$customer_details[0]['state'],
				'customer_code'=>$customer_details[0]['customer_code'],
				'ecc_number'=>$customer_details[0]['ecc_number'],
				'landline_number'=>$customer_details[0]['landline_number'],
				'country'=>$country_,
				'city'=>$customer_details[0]['city'],
				'pin_code'=>$customer_details[0]['pin_code'],
				'landmark'=>$customer_details[0]['landmark'],
				'mr_ms'=>$customer_details[0]['mr_ms'],
				'print_root'=>'Print'
				));
		}
	}

	public function creditnote_Save($data){
		$emails = $data['Customer_Details_'];

		foreach ($data['Customer_Details_'] as $key => $value) {

			$v_exloade = explode('---', $value);
			if($v_exloade[0] == 'unit'){
				$unit = 1;
				$this->units_data_get($v_exloade[1],$v_exloade[2],$v_exloade[3],$data['rad_code']);
			}else{
				$this->email_data_get($v_exloade[1],$v_exloade[2],$v_exloade[3],$data['rad_code']);
				$unit = 0;
			}
		}

		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
		if(Session::get('Email') == 'admin@bheru.in'){
            $Email = 'enquiry@deltongroup.in';
			$Em_Login = 'enquiry@deltongroup.in';
			$Em_Pass = 'IAPSAPNA1';
		}else{
            $Email = Session::get('Email');
			$Em_Login = Session::get('Em_Login');
			$Em_Pass = Session::get('Em_Pass');
		}
		$data_em = $this->db->select('SELECT * FROM employee_add WHERE send_email_ = :Email', array(':Email'=>$Email));
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rand_Code', array(':Rand_Code'=>$data['rad_code']));
		if(count($add_email) == 0){
			$add_email_val = '';
		}else{
			$add_email_val = 'Yes';
		}
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE creditnote_id = :creditnote_Id', array(':creditnote_Id'=>$data['rad_code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}
		$max_val = $this->creditnote_Max_Valus()+1;

if($_POST['c_type']=='s')
{
$s_a_id=$data['c_d_id'];
$c_d_id='';
}
else if($_POST['c_type']=='c')
{
$c_d_id=$data['c_d_id'];
$s_a_id='';
}

		$add_array=array(
		'rad_code'=>$data['rad_code'],
		'c_d_id'=>$c_d_id,
		's_a_id'=>$s_a_id,
		'creditnote_date'=>$data['creditnote_Date'],
		'creditnote_number'=>$max_val,
		'creditnote_start_text'=>$data['creditnote_Start_Text'],
		'email_subject_text'=>$data['Email_Subject_Text'],
		'discount'=>$data['Discount'],
		'p_f'=>$data['P_F'],
		'excise_duty'=>$data['Excise_Duty'],
		'cess'=>$data['CESS'],
		'payment'=>$data['Payment'],
		'sales_tax'=>$data['Sales_Tax'],
		'freight'=>$data['Freight'],
		'validity'=>$data['Validity'],
		'cst'=>$data['Cst'],
		'gst'=>$_POST['gst'],
		'mepz_zone'=>$data['Mepz_Zone'],
		'green_card'=>$data['Green_Card'],
		'sez_zone'=>$data['Sez_Zone'],
		'note_1'=>$data['Note_1'],
		'dely_period'=>$data['Dely_Period'],
		'for'=>$data['For'],
		'note_2'=>$data['Note_2'],
		'made_it'=>Session::get('Email'),
		'made_it_user'=>$Em_Login,
		'made_it_pass'=>$Em_Pass,
		'date_time_'=>$o_t_d,
		'date_'=>$date_,
		'email_status'=>'Pending',
		'print_root'=>'Print',
		'add_email_check'=>$add_email_val,
		'catalog_files_check'=>$catalog_files_val,
		'em_first_name'=>$data_em[0]['first_name'],
		'em_last_name'=>$data_em[0]['last_name'],
		'em_land_line'=>$data_em[0]['land_line'],
		'em_signature'=>$data_em[0]['signature'],
		'price_type'=>$data['Price_Type'],
		'units_check'=>$unit,
		'purchase_bill_no'=>$_POST['purchase_bill_no'],
		'purchase_bill_date'=>$_POST['purchase_bill_date'],
		'delivered_through'=>$_POST['delivered_through'],
		'delivered'=>$_POST['delivered']
		);
//print_r($add_array);exit;


		
		$q_s_d = $this->db->insert('creditnote_save',$add_array);

		//echo $q_s_d;exit;
		$q_f_c_id = $this->db->lastInsertId();
		
		
		$id = $q_f_c_id;
		
		foreach($emails as $key)
		{
			$abc = explode("---",$key);
			
			$keyx = $abc[2];
			
			$sql = "insert into `creditnote_mails`(`creditnote_id`,`email`,`send_status`,`del_status`)VALUES('$id','$keyx','0','0') "; 
			
			
            $this->db->query($sql);
		}
		
		$this->db->insert('creditnote_for_customer',array(
		'creditnote_id'=>$q_f_c_id,
		'c_d_id'=>$data['c_d_id'],
		'company_name'=>$data['Company_Name'],
		'customer_name'=>$data['Customer_Name'],
		'tin_number'=>$data['TIN_Number'],
		'cst_number'=>$data['CST_Number'],
		'company_code'=>$data['Company_Code'],
		'ecc_number'=>$data['ECC_Number'],
		'area_location'=>$data['Area_Location'],
		'country'=>$data['Country'],
		'state'=>$data['State'],
		'city'=>$data['City'],
		'department_name'=>$data['Department_Name'],
		'ref_no'=>$data['Ref_No'],
		'address'=>$data['Address'],
		'mobile_number'=>$data['Mobile_Number'],
		'landline_number'=>$data['Landline_Number'],
		'pin_code'=>$data['Pin_Code'],
		'landmark'=>$data['Landmark'],
		'fax'=>$data['Fax'],
		'email'=>$data['Email'],
		'creditnote_number'=>$max_val,
		'creditnote_date'=>$data['creditnote_Date']
		));

		//$this->q_d_a_s();
        Session::set('Success','creditnote Successfully Saved..');
		header('Location:'.URL.'creditnote_Entry');
		exit();
		
	}
	public function items_select_and_inserts($select_id,$insert_id){
		$items_data_ = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = '.$select_id.'');		
		foreach ($items_data_ as $value) {
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$value['item_id'],
					'item_name'		=>$value['item_name'],
					'qty'			=>$value['qty'],
					'rate'			=>$value['rate'],
					'description'	=>$value['description'],
					'del_period'	=>$value['del_period'],
					'total'			=>$value['total'],
					'rad_code'		=>$insert_id,
					'dis'			=>$value['dis'],
					'with_dis'		=>$value['with_dis'],
					'dis_price'		=>$value['dis_price']
				));
		}
	}

	public function Add_creditnote_To_Customer_($data){
		//QT_No
		//echo $data['QT_No'];
		$qt_data = $this->db->select('SELECT * FROM creditnote_save WHERE creditnote_number = '.$data['QT_No'].'');
		if(count($qt_data) == 0){
			Session::set('Error','creditnote Number Not Match..?');
			header('Location:'.URL.'creditnote_Entry');
			exit();
		}else{
			$this->items_select_and_inserts($qt_data[0]['rad_code'],$data['rad_code']);
			$o_t_d = date("Y-m-d_g:i:s A");
			$Email = Session::get('Email');
			$date_ = date("Y-m-d");
			if(Session::get('Email') == 'admin@bheru.in'){
				$Em_Pass = 'N/A';
			}else{
				$Em_Pass = Session::get('Em_Pass');
			}
			$max_val = $this->creditnote_Max_Valus()+1;
			$q_s_d = $this->db->insert('creditnote_save',array(
			'rad_code'=>$data['rad_code'],
			'c_d_id'=>$data['c_d_id'],
			'mr_ms'=>$data['Mr_Ms'],
			'person_name'=>$data['Person_Name'],
			'creditnote_date'=>$data['creditnote_Date'],
			'creditnote_number'=>$max_val,
			'creditnote_start_text'=>$data['creditnote_Start_Text'],
			'email_subject_text'=>$data['Email_Subject_Text'],
			'sms_text'=>$data['SMS_Text'],
			'discount'=>$data['Discount'],
			'p_f'=>$data['P_F'],
			'excise_duty'=>$data['Excise_Duty'],
			'cess'=>$data['CESS'],
			'payment'=>$data['Payment'],
			'sales_tax'=>$data['Sales_Tax'],
			'freight'=>$data['Freight'],
			'validity'=>$data['Validity'],
			'cst'=>$data['Cst'],
			'mepz_zone'=>$data['Mepz_Zone'],
			'green_card'=>$data['Green_Card'],
			'sez_zone'=>$data['Sez_Zone'],
			'note_1'=>$data['Note_1'],
			'dely_period'=>$data['Dely_Period'],
			'for'=>$data['For'],
			'note_2'=>$data['Note_2'],
			'made_it'=>$qt_data[0]['made_it'],
			'made_it_user'=>$qt_data[0]['made_it_user'],
			'made_it_pass'=>$qt_data[0]['made_it_pass'],
			'date_time_'=>$o_t_d,
			'date_'=>$date_,
			'email_status'=>'Pending',
			'sms_status'=>'Pending',
			'print_root'=>$qt_data[0]['print_root'],
			'em_first_name'=>$qt_data[0]['em_first_name'],
			'em_last_name'=>$qt_data[0]['em_last_name'],
			'em_land_line'=>$qt_data[0]['em_land_line'],
			'em_signature'=>$qt_data[0]['em_signature']
			));
			$q_f_c_id = $this->db->lastInsertId();
			
			$sql1 = "SELECT * from `suppliers_multiple_emails` WHERE `supplier_code` = '".$data['supplier_code']."'";
			$query1 = $this->db->query($sql1);
			foreach($query1 as $key)
			{
				$email = $key['email'];
				$this->db->query("INSERT into `creditnote_mails`(`creditnote_id`,`email`,`send_status`,`del_status`)VALUES('$q_f_c_id','$email','0','0')");
            }
			
			$this->db->insert('creditnote_for_customer',array(
			'creditnote_id'=>$q_f_c_id,
			'c_d_id'=>$data['c_d_id'],
			'company_name'=>$data['Company_Name'],
			'customer_name'=>$data['Customer_Name'],
			'tin_number'=>$data['TIN_Number'],
			'cst_number'=>$data['CST_Number'],
			'company_code'=>$data['Company_Code'],
			'ecc_number'=>$data['ECC_Number'],
			'area_location'=>$data['Area_Location'],
			'country'=>$data['Country'],
			'state'=>$data['State'],
			'city'=>$data['City'],
			'department_name'=>$data['Department_Name'],
			'ref_no'=>$data['Ref_No'],
			'address'=>$data['Address'],
			'mobile_number'=>$data['Mobile_Number'],
			'landline_number'=>$data['Landline_Number'],
			'pin_code'=>$data['Pin_Code'],
			'landmark'=>$data['Landmark'],
			'fax'=>$data['Fax'],
			'email'=>$data['Email'],
			'creditnote_number'=>$max_val,
			'creditnote_date'=>$data['creditnote_Date']
			));

			$this->q_d_a_s();

			Session::set('Success','creditnote Successfully Saved..');
			header('Location:'.URL.'creditnote_Entry');
			exit();
		}
	}

	public function creditnote_Update($data){
		
	$cmail = $data['Customer_Details_'];
		foreach($data['Customer_Details_'] as $key => $value) {

			$v_exloade = explode('---', $value);
			if($v_exloade[0] == 'unit'){
				$unit = 1;
				$this->units_data_get($v_exloade[1],$v_exloade[2],$v_exloade[3],$data['rad_code']);
			}else{
				$this->email_data_get($v_exloade[1],$v_exloade[2],$v_exloade[3],$data['rad_code']);
				$unit = 0;
			}
		}


		$item_data = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = :Rad_Code', array(':Rad_Code'=>$data['rad_code']));
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rand_Code', array(':Rand_Code'=>$data['rad_code']));
		if(count($add_email) == 0){
			$add_email_val = '';
		}else{
			$add_email_val = 'Yes';
		}
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE creditnote_id = :creditnote_Id', array(':creditnote_Id'=>$data['rad_code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}
		//echo count($item_data);
		$sum = 0;
		foreach ($item_data as $value) {
			$cou = 1;
			if($value['dis'] == '0'){
				$all = $cou++;
				$sum += $all;
			}
		}
		
		if(count($item_data) == $sum){
			$print_root = 'Print';
		}else{
			$print_root = 'Edit';
		}
		$postData = array(
					'rad_code'=>$data['rad_code'],
					'creditnote_date'=>$data['creditnote_Date'],
					'creditnote_number'=>$data['creditnote_Number'],
					'creditnote_start_text'=>$data['creditnote_Start_Text'],
					'email_subject_text'=>$data['Email_Subject_Text'],
					'discount'=>$data['Discount'],
					'p_f'=>$data['P_F'],
					'excise_duty'=>$data['Excise_Duty'],
					'cess'=>$data['CESS'],
					'payment'=>$data['Payment'],
					'sales_tax'=>$data['Sales_Tax'],
					'freight'=>$data['Freight'],
					'validity'=>$data['Validity'],
					'cst'=>$data['Cst'],
					'gst'=>$_POST['gst'],
					'mepz_zone'=>$data['Mepz_Zone'],
					'green_card'=>$data['Green_Card'],
					'sez_zone'=>$data['Sez_Zone'],
					'note_1'=>$data['Note_1'],
					'dely_period'=>$data['Dely_Period'],
					'for'=>$data['For'],
					'note_2'=>$data['Note_2'],
					'email_status'=> 'Pending',
					'print_root'=>$print_root,
					'add_email_check'=>$add_email_val,
					'catalog_files_check'=>$catalog_files_val,
					'price_type'=>$data['Price_Type'],
					'purchase_bill_no'=>$_POST['purchase_bill_no'],
		'purchase_bill_date'=>$_POST['purchase_bill_date'],
		'delivered_through'=>$_POST['delivered_through'],
		'delivered'=>$_POST['delivered']
			);	

//print_r($postData);exit;
			$this->db->update('creditnote_save', $postData, "`rad_code` = '{$data['rad_code']}' ");
			
			//$data['q_id']
			$postData_ = array(
				'creditnote_number'=>$data['creditnote_Number'],
				'creditnote_date'=>$data['creditnote_Date']
				);
			$this->db->update('creditnote_for_customer', $postData_, "`creditnote_id` = '{$data['q_id']}' ");
			
			$id =  $data['q_id'];
			$sql = "SELECT count(*) as count from `creditnote_mails` WHERE `creditnote_id` = '".$data['q_id']."'";
			
			$data = $this->db->query($sql);
			$num = count($data);
			
			if($num==0)
			{
			$sql1 = "SELECT * from `suppliers_multiple_emails` WHERE `supplier_code` = '".$data['supplier_code']."'";
			$query1 = $this->db->query($sql1);
			foreach($query1 as $key)
			{
				$email = $key['email'];
				$this->db->query("INSERT into `creditnote_mails`(`creditnote_id`,`email`,`send_status`,`del_status`)VALUES('$id','$email','0','0')");
            }	
			}
			else
			{
			
			
        
			 
			 foreach($cmail as $key)			
			 {
				 $emailx = explode("---",$key);
				 $emaily = $emailx[2];
				 $sql = "UPDATE `creditnote_mails` SET `send_status` = '0',`del_status`= '0' WHERE `email`='".$emaily."'";
				 $this->db->query($sql);
				 
			 }
			
				
			}
			$this->q_d_a_s();

			Session::set('Success','creditnote Successfully Updated..');
			header('Location:'.URL.'creditnote_Entry');
			exit();
	}

	function creditnote_Details_Get(){

		$Query = "SELECT * FROM creditnote_save ORDER BY q_s_id DESC";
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
			
		
		foreach ($data as $key => $value) {
			if($value['c_d_id']=='')
			{
$company_name = $this->company_name_get_supplier($value['s_a_id']);
			}
			else
			{
$company_name = $this->company_name_get($value['c_d_id']);
			}
			
			$_for_get = $this->_for_get($value['for']);
			$for_get = '';
			if($_for_get == 'DELTON PNEUMATICS'){
				$for_get = 'DP';
			}else if($_for_get == 'Delton Air Control'){
				$for_get = 'DAC';
			}
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if($value['follow_up'] == ''){
				$follow_up = '0';
			}else{
				$follow_up = $value['follow_up'];
			}
			$units_data_get_for_qt = $this->units_data_get_for_qt($value['rad_code']);
			
			if(!empty($company_name[0]['company_name'])){
				$company_name_ = $company_name[0]['company_name'];
			}else{
				$company_name_ = 'N/A';
			}
			
			
			if($value['c_d_id']!='')
			{
				$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$value['c_d_id']."'");
			}
			else if($value['s_a_id']!='')
			{
$datax = $this->db->SELECT("select * from `supplier_add` WHERE `c_d_id` = '".$value['c_d_id']."'");
			}
		
		

		
		$dataxy = $this->db->SELECT("select * from `creditnote_mails` WHERE `creditnote_id` = '".$value['q_s_id']."'");
	
        
        
			$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key)
			{
				
				
				array_push($arr,trim($key['email'])."||".$key['id']);
				
			}
	

			$count = count($arr);
if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name_.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"lastpage":"'.$LastPage.'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			
			
			$json .= '"Email_Status":"", ';	
				
			
			$json .= '"follow_up":"'.$follow_up.'", ';
			//$json .= '"emails":"'.$emails[0]['email'].'", ';
			$json .= '"emails":"'.implode("----",$arr).'", ';
			
			$json .= '"emails_count":"'.$count.'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
		}
			$json .= ']';
		
		echo $json;
	}

	public function StrReplace($input){
		$inPutVal = trim($input);
    	$output =  preg_replace("~/^'|[^@.,#&()/A-Za-z0-9\s-]|'$/~", "", $inPutVal);
	    return $output;
	}

	function units_data_get_for_qt($code){
		$units_data_ = $this->db->select('SELECT * FROM units_and_email_data_sent_qt WHERE qt_code = '.$code.' ');
		
		$emails_ = '';
		
		$all_data_values = array();
		if(count($units_data_) == 0){
			
		}else{
			$emails_count = 0;
			foreach ($units_data_ as $value_u_d_v) {
					$emails_ .= $value_u_d_v['u_e_d_s_qt_id'].'----'.$this->StrReplace($value_u_d_v['c_emails']).'----'.$this->StrReplace($value_u_d_v['email_sent']).'----'.$value_u_d_v['print_root'].'||||____';
					$emails_count++;
			}
		}
		$all_data_values['emails_'] = substr($emails_, 0,-8);
		if(!empty($emails_count)){
			$emails_count_ = $emails_count;
		}else{
			$emails_count_ = '0';
		}
		$all_data_values['emails_count'] = $emails_count_;
		return $all_data_values;
	}

	function unit_name_get($id){
		return $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_u = '.$id.' ');
	}

	function creditnote_Emails_Get($data_values){
		$data_values_ = explode('----', $data_values);
		$data_ = $this->db->select('SELECT u_e_d_s_qt_id,unit_id,c_emails,qt_code,email_sent,print_root FROM units_and_email_data_sent_qt WHERE unit_id = '.$data_values_[0].' AND qt_code = '.$data_values_[1].' ');
		echo json_encode($data_);
	}

	function creditnote_Data_just(){

		$c_d_id = $this->db->select('SELECT creditnote_save.c_d_id,creditnote_save.mr_ms as q_mr_ms,units_and_email_data_sent_qt.* FROM units_and_email_data_sent_qt,creditnote_save WHERE creditnote_save.c_d_id = units_and_email_data_sent_qt.c_d_id');
		//print_r($c_d_id[0]['email_status']);
		foreach ($c_d_id as $value) {
			/*$country = $this->country_get($value['country']);
			if($country == 'no'){
				$country_ = $value['country'];
			}else{
				$country_ = $country;
			}
		$this->db->insert('units_and_email_data_sent_qt',
			array(
				'unit_id'=>0,
				'c_emails'=>$value['email'],
				'c_mobile'=>$value['mobile_number'],
				'c_names'=>$value['customer_name'],
				'c_addrs'=>$value['address'],
				'c_d_id'=>$value['c_d_id'],
				'qt_code'=>$value['rad_code'],
				'company_name'=>$value['company_name'],
				'department_name'=>$value['department_name'],
				'tin_number'=>$value['tin_number'],
				'cst_number'=>$value['cst_number'],
				'ref_no'=>$value['ref_no'],
				'area_location'=>$value['area_location'],
				'fax'=>$value['fax'],
				'state'=>$value['state'],
				'customer_code'=>$value['customer_code'],
				'ecc_number'=>$value['ecc_number'],
				'landline_number'=>$value['landline_number'],
				'country'=>$country_,
				'city'=>$value['city'],
				'pin_code'=>$value['pin_code'],
				'landmark'=>$value['landmark'],
				'mr_ms'=>$value['q_mr_ms'],
				'print_root'=>$value['q_print_root'],
				'email_sent'=>$value['email_status']
				));*/
			/*$postData_ = array(
							'mr_ms'=>substr($value['q_mr_ms'], 0,-1)
						);
			$this->db->update('units_and_email_data_sent_qt', $postData_, "`u_e_d_s_qt_id` = '{$value['u_e_d_s_qt_id']}' ");
			
*/
			/*$country = $this->country_get($value['country']);
			if($country == 'no'){
				$country_ = $value['country'];
			}else{
				$country_ = $country;
			}*/
			/*$this->db->insert('units_and_email_data_sent_qt',
			array(
				'unit_id'=>0,
				'c_emails'=>$value['email'],
				'c_mobile'=>$value['mobile_number'],
				'c_names'=>$value['customer_name'],
				'c_addrs'=>$value['address'],
				'c_d_id'=>$value['c_d_id'],
				'qt_code'=>$value['rad_code'],
				'company_name'=>$value['company_name'],
				'department_name'=>$value['department_name'],

				'tin_number'=>$value['tin_number'],
				'cst_number'=>$value['cst_number'],
				'ref_no'=>$value['ref_no'],
				'area_location'=>$value['area_location'],
				'fax'=>$value['fax'],
				'state'=>$value['state'],

				'customer_code'=>$value['customer_code'],
				'ecc_number'=>$value['ecc_number'],
				'landline_number'=>$value['landline_number'],
				'country'=>$country_,
				'city'=>$value['city'],
				'pin_code'=>$value['pin_code'],
				'landmark'=>$value['landmark'],
				'mr_ms'=>$value['mr_ms'],
				'print_root'=>$value['q_print_root'],
				'email_status'=>$value['email_status']
				));*/
		}
	}

	public function q_d_a_s(){
		$json = '[';
		$first = true;
		$creditnote_save = $this->db->select('SELECT * FROM creditnote_save ORDER BY q_s_id DESC');
		foreach ($creditnote_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if($value['follow_up'] == ''){
				$follow_up = '0';
			}else{
				$follow_up = $value['follow_up'];
			}
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"follow_up":"'.$follow_up.'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT']."/Admin/json/save_creditnote_data.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}
	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}

	public function _for_get_supplier($id){
		$data = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = '.$id.' ');
		return $data[0]['company_name']; 
	}
	public function Attachments_Files_Data_Insert($data){
		$this->db->insert('catalog_files',array(
			'files_name'	=> $data['File_Name'],
			'creditnote_id'	=> $data['creditnote_Id']
		));
	}

	public function add_emails_database($data){
		if($data['count_'] == 1){
			$this->db->insert('add_email',array(
				'emails'	=> $data['add_emails_'],
				'rand_code'	=> $data['rand_code']
			));
		}else{
			$add_emails_ = explode('____', $data['add_emails_']);
			foreach ($add_emails_ as $value) {
				$this->db->insert('add_email',array(
					'emails'	=> $value,
					'rand_code'	=> $data['rand_code']
				));
			}
		}
		$email_data_ = $this->db->select('SELECT DISTINCT emails FROM add_email');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['emails'].'",';
			$json .= '"label":"'.$value['emails'].'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT']."/Admin/json/email_coki_data.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function company_name_get($id){
		
		$qt_data = $this->db->select('SELECT company_name FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
		
		return $qt_data;
	}

	public function company_name_get_supplier($id){
		
		$sa_data = $this->db->select('SELECT company_name FROM supplier_add WHERE s_a_id = :S_A_Id',array(':S_A_Id'=>$id));
		
		return $sa_data;
	}
public function qt_Details_Get_($data){
		if(!empty($data['it_des'])){
			
		$email_data_ = $this->db->select('SELECT item_name,description,rate,rad_code FROM add_items_manage WHERE item_name LIKE "%'.$data['it_des'].'%" OR description LIKE "%'.$data['it_des'].'%" GROUP BY rad_code');
		/*if(!empty($data['for'])){
			$for_ = '`for` = '.$data['for'].' AND ';
		}else{
			$for_ ='';
		}
		if(!empty($data['com'])){
			$com_ = '`c_d_id` = '.$data['com'].' AND ';
		}else{
			$com_ ='';
		}

			if(!empty($for_) && !empty($com_)){
				$query = $com_.$for_;
			}else if(!empty($for_) && empty($com_)){
				$query = $for_;
			}else if(empty($for_) && !empty($com_)){
				$query = '`c_d_id` = '.$data['com'].' ';
			}
			
		*/


        $query = '';
			
			$arr = array('for','qt_no','com');
			
			foreach($arr as $keyx)
			{
				
				if(!empty($data[$keyx]))
				{
					if($keyx=="qt_no")
					{
					$query .= " qs.`creditnote_number` LIKE '%".$data[$keyx]."%' AND ";	
					}
					elseif($keyx=="com")
					{
					$query .= " cd.`company_name` LIKE '%".$data[$keyx]."%' AND ";	
					}
					else
					{
					$query .= " qs.`".$keyx."` LIKE '%".$data[$keyx]."%' AND ";
					}
				}
				
			}
			
			$len = strlen($query);
			
			$query = substr($query,0,$len-4);
					

			$json = '[';
			$first = true;
			foreach ($email_data_ as $value) {
				


				$qt_data = $this->db->select('SELECT * FROM `creditnote_save` qs ,`customer_details` cd WHERE qs.`c_d_id` = cd.`c_d_id` AND '.$query.' ');	


				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
					$for_get = '';
					if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}
					
							$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$value['c_d_id']."'");
			
			
	
			
			
			$dataxy = $this->db->SELECT("select * from `creditnote_mails` WHERE `creditnote_id` = '".$value['q_s_id']."' and `del_status` = '0'");
			
			
					
					
					if(!empty($company_name[0]['company_name'])){
						$company_name_ = $company_name[0]['company_name'];
					}else{
						$company_name_ = 'N/A';
					}
					
										$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key1)
			{
				
				
				array_push($arr,$key1['email']."_".$key1['id']);
				
			}
		

			$count = count($arr);	


					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$this->StrReplace($company_name_).'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$this->StrReplace($value['email_status']).'", ';
					$json .= '"follow_up":"'.$this->StrReplace($follow_up).'", ';
					
						if($count>0)
			{
			$json .= '"emails":"'.implode("----",$arr).'", ';
			}
			else
			{
			$json .= '"emails":"", ';	
				
			}
					
					$json .= '"emails_count":"'.$count.'", ';
				
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
					$json .= '"print_root":"'.$this->StrReplace($value['print_root']).'", ';
					$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
				}




				/*-----------------for suppliers----------------------*/






				$qt_data = $this->db->select('SELECT * FROM `creditnote_save` qs ,`supplier_add` cd WHERE qs.`s_a_id` = cd.`s_a_id` AND '.$query.' ');	


				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get_supplier($value['s_a_id']);
					$_for_get = $this->_for_get_supplier($value['for']);
					$for_get = '';
					if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}
					
							$datax = $this->db->SELECT("select * from `supplier_add` WHERE `s_a_id` = '".$value['s_a_id']."'");
			
			
	
			
			
			$dataxy = $this->db->SELECT("select * from `creditnote_mails` WHERE `creditnote_id` = '".$value['q_s_id']."' and `del_status` = '0'");
			
			
					
					
					if(!empty($company_name[0]['company_name'])){
						$company_name_ = $company_name[0]['company_name'];
					}else{
						$company_name_ = 'N/A';
					}
					
										$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key1)
			{
				
				
				array_push($arr,$key1['email']."_".$key1['id']);
				
			}
		

			$count = count($arr);	


					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$this->StrReplace($company_name_).'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$this->StrReplace($value['email_status']).'", ';
					$json .= '"follow_up":"'.$this->StrReplace($follow_up).'", ';
					
						if($count>0)
			{
			$json .= '"emails":"'.implode("----",$arr).'", ';
			}
			else
			{
			$json .= '"emails":"", ';	
				
			}
					
					$json .= '"emails_count":"'.$count.'", ';
				
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
					$json .= '"print_root":"'.$this->StrReplace($value['print_root']).'", ';
					$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
				}
				/*------------------end of Suppliers-----------------*/




			}
			$json .= ']';
			echo $json;



			

		}else{
			/*if(!empty($data['for'])){
				$for_ = '`for` = '.$data['for'].'';
			}else{
				$for_ ='';
			}
			if(!empty($data['com'])){
				$com_ = '`c_d_id` = '.$data['com'].' AND ';
			}else{
				$com_ ='';
			}

			if(!empty($for_) && !empty($com_)){
				$query = $com_.$for_;
			}else if(!empty($for_) && empty($com_)){
				$query = $for_;
			}else if(empty($for_) && !empty($com_)){
				$query = '`c_d_id` = '.$data['com'].' ';
			}
			*/
			
			$query = '';
			
			$arr = array('for','qt_no','com');
			
			foreach($arr as $keyx)
			{
				
				if(!empty($data[$keyx]))
				{
					if($keyx=="qt_no")
					{
					$query .= " qs.`creditnote_number` LIKE '%".$data[$keyx]."%' AND ";	
					}
					elseif($keyx=="com")
					{
					$query .= " cd.`company_name` LIKE '%".$data[$keyx]."%' AND ";	
					}
					else
					{
					$query .= " qs.`".$keyx."` LIKE '%".$data[$keyx]."%' AND ";
					}
				}
				
			}
			
			$len = strlen($query);
			
			$query = substr($query,0,$len-4);
			
            //echo 'SELECT * FROM `creditnote_save` qs ,`customer_details` cd WHERE qs.`c_d_id` = cd.`c_d_id` AND '.$query.' ';
            //die(); 			
			$qt_data = $this->db->select('SELECT * FROM `creditnote_save` qs ,`customer_details` cd WHERE qs.`c_d_id` = cd.`c_d_id` AND '.$query.' ');		
			
				$json = '[';
				$first = true;
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
					$for_get = '';
					if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}
					
					
						$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$value['c_d_id']."'");
			
			
	
			
			
			$dataxy = $this->db->SELECT("select * from `creditnote_mails` WHERE `creditnote_id` = '".$value['q_s_id']."' and `del_status` = '0'");
			
					
					if(!empty($company_name[0]['company_name'])){
						$company_name_ = $company_name[0]['company_name'];
					}else{
						$company_name_ = 'N/A';
					}
					
								$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key1)
			{
				
				
				array_push($arr,$key1['email']."_".$key1['id']);
				
			}
		

			$count = count($arr);	


					
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$this->StrReplace($company_name_).'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$this->StrReplace($value['email_status']).'", ';
					$json .= '"follow_up":"'.$this->StrReplace($follow_up).'", ';
					
						if($count>0)
			{
			$json .= '"emails":"'.implode("----",$arr).'", ';
			}
			else
			{
			$json .= '"emails":"", ';	
				
			}
					
					$json .= '"emails_count":"'.$count.'", ';
				
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
					$json .= '"print_root":"'.$this->StrReplace($value['print_root']).'", ';
					$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
					
				}


				$qt_data = $this->db->select('SELECT * FROM `creditnote_save` qs ,`supplier_add` cd WHERE qs.`s_a_id` = cd.`s_a_id` AND '.$query.' ');		
			
			
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get_supplier($value['s_a_id']);
					$_for_get = $this->_for_get_supplier($value['for']);
					$for_get = '';
					if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}
					
					
						$datax = $this->db->SELECT("select * from `supplier_add` WHERE `s_a_id` = '".$value['s_a_id']."'");
			
			
	
			
			
			$dataxy = $this->db->SELECT("select * from `creditnote_mails` WHERE `creditnote_id` = '".$value['q_s_id']."' and `del_status` = '0'");
			
					
					if(!empty($company_name[0]['company_name'])){
						$company_name_ = $company_name[0]['company_name'];
					}else{
						$company_name_ = 'N/A';
					}
					
								$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key1)
			{
				
				
				array_push($arr,$key1['email']."_".$key1['id']);
				
			}
		

			$count = count($arr);	


					
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$this->StrReplace($company_name_).'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$this->StrReplace($value['email_status']).'", ';
					$json .= '"follow_up":"'.$this->StrReplace($follow_up).'", ';
					
						if($count>0)
			{
			$json .= '"emails":"'.implode("----",$arr).'", ';
			}
			else
			{
			$json .= '"emails":"", ';	
				
			}
					
					$json .= '"emails_count":"'.$count.'", ';
				
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
					$json .= '"print_root":"'.$this->StrReplace($value['print_root']).'", ';
					$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
					
				}

				$json .= ']';
				echo $json;
		}
	}

	function Qt_No_Details_Get_($data){
		$qt_data = $this->db->select('SELECT * FROM `creditnote_save` WHERE creditnote_number = '.$data['qt_no'].' ');		
			
				$json = '[';
				$first = true;
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
					$for_get = '';
					if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}
					$units_data_get_for_qt = $this->units_data_get_for_qt($value['rad_code']);
					
					if(!empty($company_name[0]['company_name'])){
						$company_name_ = $company_name[0]['company_name'];
					}else{
						$company_name_ = 'N/A';
					}

					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$this->StrReplace($company_name_).'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$this->StrReplace($value['email_status']).'", ';
					$json .= '"follow_up":"'.$this->StrReplace($follow_up).'", ';
					$json .= '"emails":"'.$units_data_get_for_qt['emails_'].'", ';
					$json .= '"emails_count":"'.$units_data_get_for_qt['emails_count'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
					$json .= '"print_root":"'.$this->StrReplace($value['print_root']).'", ';
					$json .= '"creditnote_number":"'.$value['creditnote_number'].'"}';
					
				}

				$json .= ']';
				echo $json;
	}

	public function pdf_check(){
		require('./fpdf/fpdf.php');
		$pdf = new FPDF();
		$pdf->AddPage();
		$pdf->SetFont('Arial','B',16);
		$pdf->Cell(40,10,'Hello World!');
		$pdf->Output();
	}

	public function creditnote_Print($id){
		$ids = explode('.', $id);
		
		
		$qt_data = $this->db->select('SELECT * FROM creditnote_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$ids[0]));		
		if($qt_data[0]['s_a_id']=='')
		{
	$c_d_id	= $qt_data[0]['c_d_id'];

		$customer_details = $this->db->select('SELECT * FROM `customer_details` WHERE `c_d_id` = "'.$c_d_id.'"');	
		}
		else
		{
			$s_a_id	= $qt_data[0]['s_a_id'];

		$customer_details = $this->db->select('SELECT * FROM `supplier_add` WHERE `s_a_id` = "'.$s_a_id.'"');
		}
				
if(is_numeric($ids[1])){
$ids_s = $ids[1];
}else{
$ids_ss = explode('||', $id);
$ids_s = $ids_ss[1];
}
$cm_details1 = $this->db->select('SELECT * FROM `creditnote_mails` WHERE `id` = "'.$ids_s.'"');

if($qt_data[0]['s_a_id']=='')
		{
		$cm_details2 = $this->db->select('SELECT * FROM `customer_multiple_emails` WHERE `email` = "'.$cm_details1[0]['email'].'" AND `customer_code` = "'.$customer_details[0]['customer_code'].'"');		
		}
		else
		{
			$cm_details2 = $this->db->select('SELECT * FROM `suppliers_multiple_emails` WHERE `email` = "'.$cm_details1[0]['email'].'" AND `supplier_code` = "'.$customer_details[0]['supplier_code'].'"');	

			$cm_details2[0]['customer_name']=$cm_details2[0]['name'];
			$cm_details2[0]['mobile_number']=$cm_details2[0]['mobile'];
			//print_r($cm_details2);exit;
		}
		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');
		
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
			$html = '<div id="top_div">';

			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:center;font-size:22px;width:100%;">creditnote</td>';					
			$html .= '</tr>';
			$html .= '</table>';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">creditnote No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$qt_data[0]['creditnote_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">creditnote No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$qt_data[0]['creditnote_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}			

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		$data = $customer_details;

$countries = $this->db->select('SELECT * FROM `countries` WHERE id = '.$data[0]['country'].' ');
$states = $this->db->select('SELECT * FROM `states` WHERE id = '.$data[0]['state'].' ');
$cities = $this->db->select('SELECT * FROM `cities` WHERE id = '.$data[0]['city'].' ');
		
		foreach ($customer_details as $c_d_value) {
			
			if($c_d_value['mobile_number']!="")
			{
			$mobile_number = '('.$c_d_value['mobile_number'].')';
			}
			else
			{
				$mobile_number = '';
			}
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$cm_details2[0]['mr_ms'].'. '.$cm_details2[0]['customer_name'].'('.$cm_details2[0]['mobile_number'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['address'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['address'];
			}
			
			
			if($states[0]['name']!="")
			{
			$states_name = ', '.$states[0]['name'].'';
			}
			else
			{
				
			$states_name = '';	
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.chop($address,",").', '.$cities[0]['name'].$pin_code.', '.$states[0]['name'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['creditnote_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		if($qt_data[0]['purchase_bill_no']!='0' && $qt_data[0]['purchase_bill_no']!='')
		{

			$html .= '<table border="0" width="50%"><tr><td width="50%">Purchase Bill NO:</td><td>'.$qt_data[0]['purchase_bill_no'].'</td></tr></table>';

		//$html .= '<div style="width:100%;">Purchase Bill NO: '.$qt_data[0]['purchase_bill_no'].'</div>';
}
if($qt_data[0]['purchase_bill_date']!='0' && $qt_data[0]['purchase_bill_date']!='0000-00-00')
		{
			$p_date=explode("-",$qt_data[0]['purchase_bill_date']);
			$p_date=$p_date[2].'-'.$p_date[1].'-'.$p_date[0];

			$html .= '<table border="0" width="50%"><tr><td width="50%">Purchase Bill Date:</td><td>'.$p_date.'</td></tr></table>';


		//$html .= '<div style="width:100%;">Purchase Bill Date: '.$p_date.'</div>';
}
if($qt_data[0]['delivered_through']!='0' && $qt_data[0]['delivered_through']!='')
		{

		$html .= '<table border="0" width="50%"><tr><td width="50%">Delivered Through:</td><td>'.$qt_data[0]['delivered_through'].'</td></tr></table>';


		//$html .= '<div style="width:100%;">Delivered Through: '.$qt_data[0]['delivered_through'].'</div>';
}
if($qt_data[0]['delivered']!='0' && $qt_data[0]['delivered']!='')
		{
			$html .= '<table border="0" width="50%"><tr><td width="50%">Delivered: </td><td>'.$qt_data[0]['delivered'].'</td></tr></table>';

		//$html .= '<div style="width:100%;">Delivered: '.$qt_data[0]['delivered'].'</div>';
}


if($qt_data[0]['creditnote_start_text']!='0' && $qt_data[0]['creditnote_start_text']!='')
		{
		$html .= '<div style="width:100%;">'.$qt_data[0]['creditnote_start_text'].'</div>';
		}
		$html .= '<table>';
		$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}

		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
			$sum_dis += $I_Value_C['dis'];
		}


		if($sum_dis == 0){

		}else{
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		}
		//$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		
		foreach ($add_items_manage as $key => $I_value) {
			
			
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.$I_value['dis'].' %</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			//$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
		$html .= '</table>';
		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:25%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;">Total </td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'/-</td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';
		$actual_sum=$sum;
$tax_bol=false;

$tax_type_array=array('sales_tax','cst','gst','p_f','cess','freight','excise_duty');
foreach($tax_type_array as $key)
{
		$type_name=$key;
		if($qt_data[0][$key]!='0' && $qt_data[0][$key]!='')
		{
			$tax_bol=true;
			$tax_name=$type_name.''.$qt_data[0][$key].'%';
			$tax_amount=(($actual_sum*$qt_data[0][$key])/100);
			$sum=$sum+$tax_amount;

		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">'.$tax_name.'</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%">'.$sym.number_format($tax_amount,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$tax_name.'</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($tax_amount,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';

		}
	}

	if($tax_bol)
	{
		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">TotalWithTax</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total With Tax</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';


	}

	if($qt_data[0]['discount']!='' && $qt_data[0]['discount']!='0')
	{
		$discount_name='discount'.$qt_data[0]['discount'].'%';
			$discount_amount=(($sum*$qt_data[0]['discount'])/100);
			$sum=$sum-$discount_amount;
		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">'.$discount_name.'</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%;">'.$sym.number_format($discount_amount,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$discount_name.'</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($discount_amount,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';


	}


	$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">GRAND TOTAL</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">GRAND TOTAL</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';



		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
  
              

		$html .= '<table width="100%" style="border:0px;">';
		$html .= '<tr>';
		$html .= '<td style="width:100%;color:#000;font-size:14px;border:0px;">For further queries, kindly email us on: <strong style="font-size:14px;font-weight:bold;">enquiry@deltongroup.in</strong></td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}
		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}

		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		/*if($qt_data[0]['validity'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.trim($qt_data[0]['validity']).'</div>';
		}*/

		if($qt_data[0]['cst'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}
			if($qt_data[0]['gst'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">GST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['gst'].'</div>';
		}

		/*if($qt_data[0]['mepz_zone'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}*/

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;"> '.$company_details[0]['landline_number'].' </div>';
		$html .= '</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();

	}

	public function creditnote_Edit_Print($id){
		$ids = explode('.', $id);
		$qt_data = $this->db->select('SELECT * FROM creditnote_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$ids[0]));		
		$customer_details = $this->db->select('SELECT * FROM units_and_email_data_sent_qt WHERE u_e_d_s_qt_id = "'.$ids[1].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');
		
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
		$html = '<div id="top_div">';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">creditnote No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$qt_data[0]['creditnote_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">creditnote No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$qt_data[0]['creditnote_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}	

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$customer_details[0]['mr_ms'].'. '.$c_d_value['c_names'].' ('.$c_d_value['c_mobile'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['c_addrs'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['c_addrs'];
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['creditnote_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['creditnote_start_text'].'</div>';
		
		$html .= '<table>';

		$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}

		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';

		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
				$sum_dis += $I_Value_C['dis'];
		}

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';			
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.$I_value['dis'].'%</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			
			$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
			$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
			$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'/-</td>';
			$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-left:0px;"></td>';
		
			
			$html .= '</tr>';	


		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';

               

		$html .= '<table width="100%" style="border:0px;">';
		$html .= '<tr>';
		$html .= '<td style="width:100%;color:#000;font-size:14px;border:0px;">For further queries, kindly email us on: <strong style="font-size:14px;font-weight:bold;">enquiry@deltongroup.in</strong></td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}

		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}


		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		if($qt_data[0]['validity'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['validity'].'</div>';
		}

		if($qt_data[0]['cst'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}

		if($qt_data[0]['mepz_zone'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}


		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;">'.$company_details[0]['landline_number'].'</div>';
		$html .= '</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();

	}



	public function creditnote_Details(){
		$ac_type = Session::get('ac_type');
		if($ac_type == 'Admin'){
			$where = '';
		}else{
			$Email = Session::get('Email');
			$where = 'WHERE made_it = "'.$Email.'"';
		}
		return $this->db->select('SELECT * FROM creditnote_save '.$where);		
	}

	public function creditnote_Max_Valus(){
		$dat = $this->db->select('SELECT MAX(creditnote_number) AS MAX_VALUE FROM creditnote_save');
		return $dat[0]['MAX_VALUE'];
	}

	public function item_delete_($data){
		$sth = $this->db->prepare("DELETE FROM add_items_manage WHERE item_id = :Item_Id AND rad_code = :Rad_Code ");
		$sth->execute(array(':Item_Id' => $data['item_id'],':Rad_Code'=>$data['rad_code']));
	}

	public function delete_catalog_file_($id){
		$sth = $this->db->prepare("DELETE FROM catalog_files WHERE c_f_id = :C_F_Id");
		$sth->execute(array(':C_F_Id' => $id));
	}

	public function delete_emails_($id){
		$sth = $this->db->prepare("DELETE FROM add_email WHERE a_e_id = :A_E_Id");
		$sth->execute(array(':A_E_Id' => $id));
	}

	public function creditnote_Delete($id){
		$data = explode('---', $id);
		$creditnote_save = $this->db->prepare("DELETE FROM creditnote_save WHERE q_s_id = :Q_S_Id");
		$creditnote_save->execute(array(':Q_S_Id'=>$data[1]));

		$creditnote_for_customer = $this->db->prepare("DELETE FROM creditnote_for_customer WHERE creditnote_id = :creditnote_Id");
		$creditnote_for_customer->execute(array(':creditnote_Id'=>$data[1]));

		$add_items_manage = $this->db->prepare("DELETE FROM add_items_manage WHERE rad_code = :Rad_Code");
		$add_items_manage->execute(array(':Rad_Code'=>$data[0]));
	
		$this->q_d_a_s();

		Session::set('Success','creditnote Successfully Deleted..');
		header('Location:'.URL.'creditnote_Entry');
		exit();
	}

	function Customer_Details_Get_Unit_Wise($c_d_id,$c_type){
		if($c_type=='c')
		{
		$json = '[';
		$first = true;
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$c_d_id.' ');
		$cou=count($customer_details);
		foreach ($customer_details as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			if(!empty($value['c_d_id'])){$c_d_id = $value['c_d_id'];}else{$c_d_id = 'N/A';}
			if(!empty($value['company_name'])){$company_name = $value['company_name'];}else{$company_name = 'N/A';}
			if(!empty($value['email'])){$email = $value['email'];}else{$email = 'N/A';}
			if(!empty($value['state'])){$state = $value['state'];}else{$state = 'N/A';}
			if(!empty($value['mobile_number'])){$mobile_number = $value['mobile_number'];}else{$mobile_number = 'N/A';}
			if(!empty($value['city'])){$city = $value['city'];}else{$city = 'N/A';}
			$com_count = $this->custmor_data_($value['customer_code'],$value['email'],$value['mobile_number']);
			$country = $this->country_get($value['country']);
			if($country == 'no'){
				$country_ = $value['country'];
			}else{
				$country_ = $country;
			}
			$json .= '{"c_d_id":"'.$c_d_id.'",';
			$json .= '"value":"'.trim($company_name).'", ';
			$json .= '"label":"'.trim($company_name).'", ';
			$json .= '"company_name":"'.strtolower($company_name).'", ';
			$json .= '"email":"'.trim($com_count['email']).'", ';
			$json .= '"units":"'.trim($com_count['cus_units_count']).'", ';
			$json .= '"customer_code":"'.trim($value['customer_code']).'", ';
			$json .= '"c_m_e_id":"'.trim($com_count['c_m_e_id']).'", ';
			$json .= '"count_val":"'.trim($com_count['count_val']).'", ';
			$json .= '"state":"'.trim($state).'", ';
			$json .= '"units_ids":"'.trim($com_count['units_ids']).'", ';
			$json .= '"mobile_number":"'.trim($com_count['mobile_number']).'", ';
			$json .= '"landline_number":"'.trim($value['landline_number']).'", ';
			$json .= '"address":"", ';
			$json .= '"fax":"'.trim($value['fax']).'", ';
			$json .= '"area_location":"'.trim($value['area_location']).'", ';
			$json .= '"ecc_number":"'.trim($value['ecc_number']).'", ';
			$json .= '"pin_code":"'.trim($value['pin_code']).'", ';
			$json .= '"landmark":"'.trim($value['landmark']).'", ';
			$json .= '"cst_number":"'.trim($value['cst_number']).'", ';
			$json .= '"tin_number":"'.trim($value['tin_number']).'", ';
			$json .= '"department_name":"'.trim($value['department_name']).'", ';
			$json .= '"customer_name":"'.trim($value['customer_name']).'", ';
			$json .= '"ref_no":"'.trim($value['ref_no']).'", ';
			
			$json .= '"country":"'.trim($country_).'", ';
			$json .= '"city":"'.trim($city).'"}';
			
		}

		$json .= ']';
	}

	
	else{
		$json = '[';
		$first = true;
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = '.$c_d_id.' ');
		foreach ($customer_details as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			if(!empty($value['s_a_id'])){$c_d_id = $value['s_a_id'];}else{$c_d_id = 'N/A';}
			if(!empty($value['company_name'])){$company_name = $value['company_name'];}else{$company_name = 'N/A';}
			if(!empty($value['supplier_email'])){$email = $value['supplier_email'];}else{$email = 'N/A';}
			if(!empty($value['state'])){$state = $value['state'];}else{$state = 'N/A';}
			if(!empty($value['supplier_mobile'])){$mobile_number = $value['supplier_mobile'];}else{$mobile_number = 'N/A';}
			if(!empty($value['city'])){$city = $value['city'];}else{$city = 'N/A';}
			$com_count = $this->supplier_data_($value['rand_code'],$value['supplier_email'],$value['supplier_mobile']);
			$country = $this->country_get($value['country']);
			if($country == 'no'){
				$country_ = $value['country'];
			}else{
				$country_ = $country;
			}
			$json .= '{"c_d_id":"'.$c_d_id.'",';
			$json .= '"value":"'.trim($company_name).'", ';
			$json .= '"label":"'.trim($company_name).'", ';
			$json .= '"company_name":"'.strtolower($company_name).'", ';
			$json .= '"email":"'.trim($com_count['email']).'", ';
			$json .= '"units":"'.trim($com_count['cus_units_count']).'", ';
			$json .= '"customer_code":"'.trim($value['customer_code']).'", ';
			$json .= '"c_m_e_id":"'.trim($com_count['c_m_e_id']).'", ';
			$json .= '"count_val":"'.trim($com_count['count_val']).'", ';
			$json .= '"state":"'.trim($state).'", ';
			$json .= '"units_ids":"'.trim($com_count['units_ids']).'", ';
			$json .= '"mobile_number":"'.trim($com_count['mobile_number']).'", ';
			$json .= '"landline_number":"'.trim($value['landline_number']).'", ';
			$json .= '"address":"", ';
			$json .= '"fax":"'.trim($value['fax']).'", ';
			$json .= '"area_location":"'.trim($value['area']).'", ';
			$json .= '"ecc_number":"'.trim($value['ecc_number']).'", ';
			$json .= '"pin_code":"'.trim($value['pin_code']).'", ';
			$json .= '"landmark":"'.trim($value['landmark']).'", ';
			$json .= '"cst_number":"'.trim($value['cst_number']).'", ';
			$json .= '"tin_number":"'.trim($value['tin_number']).'", ';
			$json .= '"department_name":"'.trim($value['department_name']).'", ';
			$json .= '"customer_name":"'.trim($value['supplier_name']).'", ';
			$json .= '"ref_no":"'.trim($value['ref_no']).'", ';
			
			$json .= '"country":"'.trim($country_).'", ';
			$json .= '"city":"'.trim($city).'"}';
			
		}
			$json .= ']';
	}














		
		echo $json;

	}

	function supplier_data_($code_,$email_,$mobile_number)
	{
		$r_val_ = array();
		$customer_multiple_emails = $this->db->select('SELECT * FROM suppliers_multiple_emails WHERE code_ = "'.$code_.'" ');
		//$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = "'.$code_.'" ');
		$val_check = count($customer_multiple_emails);
		$d_val = ''; 
		$vaI = '';
		$cus_units_count = 0;
		if($cus_units_count == 0){

			if($val_check == 1){
				$r_val_['email'] 			= trim($customer_multiple_emails[0]['email']);
				$r_val_['c_m_e_id'] 		= $customer_multiple_emails[0]['s_m_d_id'];
				$r_val_['mobile_number'] 	= trim($customer_multiple_emails[0]['mobile']);
				$r_val_['count_val'] 		= 1;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}else if($val_check == 0){
				$r_val_['email'] 			= trim($email_);
				$r_val_['c_m_e_id'] 		= $code_;
				$r_val_['mobile_number'] 	= trim($mobile_number);
				$r_val_['count_val'] 		= 0;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}else{
				$email = '';
				$c_m_e_id = '';
				$mobile_number = '';
				
				foreach ($customer_multiple_emails as $value) {
					$email .= trim($value['email']).'____||||';
					$c_m_e_id .= $value['s_m_d_id'].'____||||';
					$mobile_number .= trim($value['mobile']).'____||||';
				}
				$email___ = substr($email, 0,-8);
				$c_m_e_id___ = substr($c_m_e_id, 0,-8);
				$mobile_number___ = substr($mobile_number, 0,-8);
				
				$r_val_['email'] 			= $email___;
				$r_val_['c_m_e_id'] 		= $c_m_e_id___;
				$r_val_['mobile_number'] 	= $mobile_number___;
				$r_val_['count_val'] 		= $val_check;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}
	}

	}

	function custmor_data_($code_,$email_,$mobile_number){
		$r_val_ = array();
		$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = "'.$code_.'" ');
		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = "'.$code_.'" ');
		$val_check = count($customer_multiple_emails);
		$d_val = ''; 
		$vaI = '';
		$cus_units_count = count($customer_multiple_units);
		if($cus_units_count == 0){

			if($val_check == 1){
				$r_val_['email'] 			= trim($customer_multiple_emails[0]['email']);
				$r_val_['c_m_e_id'] 		= $customer_multiple_emails[0]['c_m_e_id'];
				$r_val_['mobile_number'] 	= trim($customer_multiple_emails[0]['mobile_number']);
				$r_val_['count_val'] 		= 1;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}else if($val_check == 0){
				$r_val_['email'] 			= trim($email_);
				$r_val_['c_m_e_id'] 		= $code_;
				$r_val_['mobile_number'] 	= trim($mobile_number);
				$r_val_['count_val'] 		= 0;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}else{
				$email = '';
				$c_m_e_id = '';
				$mobile_number = '';
				
				foreach ($customer_multiple_emails as $value) {
					$email .= trim($value['email']).'____||||';
					$c_m_e_id .= $value['c_m_e_id'].'____||||';
					$mobile_number .= trim($value['mobile_number']).'____||||';
				}
				$email___ = substr($email, 0,-8);
				$c_m_e_id___ = substr($c_m_e_id, 0,-8);
				$mobile_number___ = substr($mobile_number, 0,-8);
				
				$r_val_['email'] 			= $email___;
				$r_val_['c_m_e_id'] 		= $c_m_e_id___;
				$r_val_['mobile_number'] 	= $mobile_number___;
				$r_val_['count_val'] 		= $val_check;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}
	}else{
			
			$cus_units_count = '';
			$units_ids = '';
			$r_val_['email'] 			= 'check unit';
			$r_val_['c_m_e_id'] 		= 0;
			$r_val_['mobile_number'] 	= 'check unit';
			$r_val_['count_val'] 		= $val_check;
			foreach ($customer_multiple_units as $value) {
				$cus_units_count .= $value['unit'].'----';
				$units_ids .= $value['c_m_u'].'----';

			}
			$r_val_['units_ids'] = substr($units_ids, 0,-4);
			$r_val_['cus_units_count'] = substr($cus_units_count, 0,-4);
			return $r_val_;
		}
	}


	public function Get_Customer($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM customer_details WHERE company_name LIKE "%'.$value.'%" OR mobile_number LIKE "%'.$value.'%" LIMIT 10');
		foreach ($data as $key => $row) {
			 $data_[] = array(
			 	'c_type'=>'c',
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
						'pin_code'=>$row['pin_code']
	                    );
		}
	$data = $this->db->select('SELECT * FROM supplier_add WHERE company_name LIKE "%'.$value.'%" OR supplier_mobile LIKE "%'.$value.'%" LIMIT 10');
		foreach ($data as $key => $row) {
			 $data_[] = array(
			 	'c_type'=>'s',
	                    'label' => $row['company_name'].' - ('.$row['area'].')',
	                    'value' => $row['company_name'],
	                    'c_d_id' =>$row['s_a_id'],
	                    'customer_name'=>$row['supplier_name'],
	                    'company_name'=>$row['company_name'],
	                    'department_name'=>$row['department_name'],
						'tin_number'=>$row['tin_number'],
						'cst_number'=>$row['cst_number'],
						'ref_no'=>$row['ref_no'],
						'area_location'=>$row['area'],
						'fax'=>$row['fax'],
						'email'=>$row['supplier_email'],
						'state'=>$row['state'],
						'address'=>$row['address'],
						'customer_code'=>$row['rand_code'],
						'ecc_number'=>$row['ecc_number'],
						'mobile_number'=>$row['supplier_mobile'],
						'landline_number'=>$row['landline_number'],
						'country'=>$this->cuntry_get($row['country']),
						'city'=>$row['city'],
						'pin_code'=>$row['pin_code']
	                    );
		}


		echo json_encode($data_);
	}

       public function cuntry_get($id){
		$data = $this->db->select("SELECT * FROM `countries` WHERE `id = '".$id."' ");
		
		if(empty($data[0]['name'])){
			$data[0]['name'] = 'N/A';
		}else{
			return $data[0]['name'];
		}
	}
	public function Get_Items($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM items WHERE item_name LIKE "%'.$value.'%" LIMIT 10');
		foreach ($data as $key => $row) {
			 $data_[] = 
			 array(
	               'label' => $row['item_name'],
	               'value' => $row['item_name'],
	               'i_id' =>$row['i_id'],
	               'item_name'=>$row['item_name'],
					'item_price'=>$row['item_price'],
					'item_description'=>$row['item_description']
	        );
		}

		echo json_encode($data_);
	}

	function uncheck_qt($id){
		$ids = explode('---', $id);
		$this->db->query("UPDATE `creditnote_mails` SET `del_status` = '1',`send_status` = '0' WHERE id = '".$ids[0]."'");
		header('Location:'.URL.'creditnote_Entry/creditnote_Edit/'.$ids[1]);
		
	}

	public function customer_multiple_and_units_all_data($customer_code,$rad_code,$q_s_id){
		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = :C_M_Code',array(':C_M_Code'=>$customer_code));
		$units_and_email_data_sent_qt = $this->db->select("SELECT idx as qm.`id`,qm.*,cme.* FROM `creditnote_mails` qm LEFT OUTER JOIN `customer_multiple_emails` cme ON qm.`email` = cme.`email` WHERE qm.`creditnote_id` = '".$q_s_id."' ");

		$all_data = '';
		if(count($customer_multiple_units) == 0){
			
			$customer_multiple_emails = $this->db->select('SELECT customer_multiple_emails.*,`units_and_email_data_sent_qt`.`qt_code`,`units_and_email_data_sent_qt`.`c_emails`,`units_and_email_data_sent_qt`.`c_d_id`,`units_and_email_data_sent_qt`.`customer_code` as `u_c_cod` FROM `customer_multiple_emails`,`units_and_email_data_sent_qt` WHERE `units_and_email_data_sent_qt`.`qt_code` = "'.$rad_code.'" AND `units_and_email_data_sent_qt`.`c_emails` != `customer_multiple_emails`.`email` AND `customer_multiple_emails`.`customer_code` = `units_and_email_data_sent_qt`.`customer_code`');
			$customer_d_id = $this->db->select('SELECT * FROM customer_details WHERE customer_code = "'.$customer_code.'" ');

			$customer_multiple_emails_n = $this->db->select('SELECT customer_code,email,mobile_number FROM `customer_multiple_emails` WHERE `customer_multiple_emails`.`customer_code` = "'.$customer_code.'"');
			$aaray1 = array();
			$aaray2 = array();
			foreach ($units_and_email_data_sent_qt as $key_ => $units_and_email_data_sent_qt_value) {
				$aaray1[$key_] = $units_and_email_data_sent_qt_value['email'].'-----'.$units_and_email_data_sent_qt_value['mobile_number'];
				
				$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input checked name="Customer_Details_[]" value="update---'.$units_and_email_data_sent_qt_value['idx'].'---'.$units_and_email_data_sent_qt_value['email'].'---'.$units_and_email_data_sent_qt_value['mobile_number'].'" type="checkbox" disabled="disabled">'.$units_and_email_data_sent_qt_value['email'].' ('.$units_and_email_data_sent_qt_value['mobile_number'].') <a id="uncheck" href="'.URL.'creditnote_Entry/uncheck_qt/'.$units_and_email_data_sent_qt_value['idx'].'---'.$q_s_id.'" class="btn btn-red" style="cursor: pointer;"><i class="fa fa-trash-o delete"></i></a></label>';
			}

			$all_data .= '<div id="select_email_2753" style="width: 488px;height: 250px;border: 1px solid rgb(226, 226, 226);overflow-x: hidden;">';
			
			$customer_d_id = $this->db->select('SELECT * FROM customer_details WHERE customer_code = "'.$customer_code.'" ');
			
			//echo $rad_code;
			foreach ($customer_multiple_emails_n as $key => $customer_multiple_emails_value) {
				$aaray2[$key] = $customer_multiple_emails_value['email'].'-----'.$customer_multiple_emails_value['mobile_number'];
			}
			
			$aaray1_2 = array_diff($aaray2,$aaray1);

			foreach ($aaray1_2 as $key_all => $aaray_s_value) {
				$aaray_a_v = explode('-----', $aaray_s_value);
				$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="no---'.$customer_d_id[0]['c_d_id'].'---'.$aaray_a_v[0].'---'.$aaray_a_v[1].'" type="checkbox">'.$aaray_a_v[0].' ('.$aaray_a_v[1].')</label>';
			}

			$all_data .= '</div>';
			
		}else{
			$units_and_email_data_sent_qt_ = $this->db->select('SELECT unit_id,u_e_d_s_qt_id,c_emails as email,c_mobile as mobile_number FROM units_and_email_data_sent_qt WHERE qt_code = :Qt_Code',array(':Qt_Code'=>$rad_code));
			$customer_multiple_emails_n = $this->db->select('SELECT units_ids,email,mobile_number,customer_code FROM `customer_multiple_emails` WHERE `customer_multiple_emails`.`customer_code` = "'.$customer_code.'" AND units_ids != 0 ');

			$aaray1 = array();
			$aaray2 = array();
			foreach ($units_and_email_data_sent_qt_ as $key_=> $units_and_email_data_sent_qt_value) {
				$aaray1[$key_] = $units_and_email_data_sent_qt_value['unit_id'].'-----'.$units_and_email_data_sent_qt_value['email'].'-----'.$units_and_email_data_sent_qt_value['mobile_number'];
				$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input checked name="update_values[]" value="update---'.$units_and_email_data_sent_qt_value['u_e_d_s_qt_id'].'---'.$units_and_email_data_sent_qt_value['email'].'---'.$units_and_email_data_sent_qt_value['mobile_number'].'" type="checkbox" disabled="disabled">'.$units_and_email_data_sent_qt_value['email'].' ('.$units_and_email_data_sent_qt_value['mobile_number'].') <a id="uncheck" href="'.URL.'creditnote_Entry/uncheck_qt/'.$units_and_email_data_sent_qt_value['u_e_d_s_qt_id'].'---'.$q_s_id.'" class="btn btn-red" style="cursor: pointer;"><i class="fa fa-trash-o delete"></i></a></label>';
			}

			foreach ($customer_multiple_emails_n as $key => $customer_multiple_emails_value) {
				$aaray2[$key] = $customer_multiple_emails_value['units_ids'].'-----'.$customer_multiple_emails_value['email'].'-----'.$customer_multiple_emails_value['mobile_number'];
			}
			
			$aaray1_2 = array_diff($aaray2,$aaray1);
			$all_data .= '<div id="select_email_2753" style="width: 488px;height: 100px;border: 1px solid rgb(226, 226, 226);overflow-x: hidden;">';
			foreach ($aaray1_2 as $key_all => $aaray_s_value) {
				$aaray_a_v = explode('-----', $aaray_s_value);
				$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="unit---'.$aaray_a_v[0].'---'.$aaray_a_v[1].'---'.$aaray_a_v[2].'" type="checkbox">'.$aaray_a_v[1].' ('.$aaray_a_v[2].')</label>';
			}
			$all_data .= '</div>';
		}
			return $all_data;
	}

	public function creditnote_Data_Display($id){
		$data = array();
		$qt_data = $this->db->select("SELECT * FROM creditnote_save WHERE q_s_id = '".$id."'");
		
		$customer_details = $this->db->select('SELECT c_d_id,customer_code FROM customer_details WHERE c_d_id = :C_D_ID',array(':C_D_ID'=>$qt_data[0]['c_d_id']));
		

		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = :C_M_Code',array(':C_M_Code'=>$customer_details[0]['customer_code']));
		/*$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = :Customer_Code',array(':Customer_Code'=>$customer_details[0]['customer_code']));
		$units_and_email_data_sent_qt = $this->db->select('SELECT * FROM units_and_email_data_sent_qt WHERE qt_code = :Qt_Code',array(':Qt_Code'=>$qt_data[0]['rad_code']));
		*/

		$all_data = '';
		
		
		
		$testxy = $this->db->select("SELECT * from `creditnote_mails` WHERE `creditnote_id` = '".$qt_data[0]['q_s_id']."'");
	$q_s_id = $qt_data[0]['q_s_id'];
		
         foreach($testxy as $key)
		 {
		
		$cust_det = $this->db->select("SELECT * from `customer_multiple_emails` WHERE `email` = '".$key['email']."'");
        
		if($key['del_status']=='0')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input checked name="Customer_Details_[]" value="update---'.$key['id'].'---'.$key['email'].'---'.$cust_det[0]['mobile_number'].'" type="checkbox" disabled="disabled">'.$key['email'].' ('.$cust_det[0]['mobile_number'].') <a id="uncheck" href="'.URL.'creditnote_Entry/uncheck_qt/'.$key['id'].'---'.$q_s_id.'" class="btn btn-red" style="cursor: pointer;"><i class="fa fa-trash-o delete"></i></a></label>';
		}
		elseif($key['del_status']=='1')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="update---'.$key['id'].'---'.$key['email'].'---'.$cust_det[0]['mobile_number'].'" type="checkbox">'.$key['email'].' ('.$cust_det[0]['mobile_number'].')';
			
			
		}
		
		
		 
		 } 
		 
		 
		
		$customer_multiple_and_units_all_data_ = $all_data;
		
		$data['customer_multiple_and_units_all_data'] = $customer_multiple_and_units_all_data_;
		$data['customer_units_check'] = count($customer_multiple_units);
		


		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');				
		$data['qt_data'] = $qt_data;
		$data['add_items_manage'] = $add_items_manage;
		
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE creditnote_id = "'.$qt_data[0]['rad_code'].'"');
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = "'.$qt_data[0]['rad_code'].'"');
		if(count($catalog_files) == 0){
			$data['catalog_files'] = 0;
		}else{
			$data['catalog_files'] = $catalog_files;
		}

		if(count($add_email) == 0){
			$data['add_email'] = 0;
		}else{
			$data['add_email'] = $add_email;
		}
		$data['company_details'] = $this->company_details();
		return $data;
	}

	public function creditnote_Sent_Email_And_Sms($id){
			ini_set('display_errors', 1);
			ini_set('max_execution_time', 300);
	
			
				$this->creditnote_Email($id);
 
		
 
				
			

	}



	public function creditnote_Email($id){
          $ids = explode('||', $id);
		$email_to_be_sent = $ids[1];
		
		$qt_data = $this->db->select('SELECT * FROM creditnote_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$ids[0]));		
		if($qt_data[0]['s_a_id']=='')
		{
	$c_d_id	= $qt_data[0]['c_d_id'];

		$customer_details = $this->db->select('SELECT * FROM `customer_details` WHERE `c_d_id` = "'.$c_d_id.'"');	
		}
		else
		{
			$s_a_id	= $qt_data[0]['s_a_id'];

		$customer_details = $this->db->select('SELECT * FROM `supplier_add` WHERE `s_a_id` = "'.$s_a_id.'"');
		}
				

$ids_s = $ids[2];

$cm_details1 = $this->db->select('SELECT * FROM `creditnote_mails` WHERE `id` = "'.$ids_s.'"');

if($qt_data[0]['s_a_id']=='')
		{
		$cm_details2 = $this->db->select('SELECT * FROM `customer_multiple_emails` WHERE `email` = "'.$cm_details1[0]['email'].'" AND `customer_code` = "'.$customer_details[0]['customer_code'].'"');		
		}
		else
		{
			$cm_details2 = $this->db->select('SELECT * FROM `suppliers_multiple_emails` WHERE `email` = "'.$cm_details1[0]['email'].'" AND `supplier_code` = "'.$customer_details[0]['supplier_code'].'"');	

			$cm_details2[0]['customer_name']=$cm_details2[0]['name'];
			$cm_details2[0]['mobile_number']=$cm_details2[0]['mobile'];
			//print_r($cm_details2);exit;
		}
		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');
		
		





		/*--------------------*/
			
		$dataabc = array();
		
		$dataabc['send_status'] = '1';
    	
		
	   
	   $this->db->update('creditnote_mails', $dataabc, "`id` = '".$ids_s."'");
	   
	   
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;



		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
			$html = '<div id="top_div">';

			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:center;font-size:22px;width:100%;">creditnote</td>';					
			$html .= '</tr>';
			$html .= '</table>';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">creditnote No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$qt_data[0]['creditnote_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">creditnote No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$qt_data[0]['creditnote_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}			

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		$data = $customer_details;

$countries = $this->db->select('SELECT * FROM `countries` WHERE id = '.$data[0]['country'].' ');
$states = $this->db->select('SELECT * FROM `states` WHERE id = '.$data[0]['state'].' ');
$cities = $this->db->select('SELECT * FROM `cities` WHERE id = '.$data[0]['city'].' ');
		
		foreach ($customer_details as $c_d_value) {
			
			if($c_d_value['mobile_number']!="")
			{
			$mobile_number = '('.$c_d_value['mobile_number'].')';
			}
			else
			{
				$mobile_number = '';
			}
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$cm_details2[0]['mr_ms'].'. '.$cm_details2[0]['customer_name'].'('.$cm_details2[0]['mobile_number'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['address'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['address'];
			}
			
			
			if($states[0]['name']!="")
			{
			$states_name = ', '.$states[0]['name'].'';
			}
			else
			{
				
			$states_name = '';	
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.chop($address,",").', '.$cities[0]['name'].$pin_code.', '.$states[0]['name'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['creditnote_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		if($qt_data[0]['purchase_bill_no']!='0' && $qt_data[0]['purchase_bill_no']!='')
		{

			$html .= '<table border="0" width="50%"><tr><td width="50%">Purchase Bill NO:</td><td>'.$qt_data[0]['purchase_bill_no'].'</td></tr></table>';

		//$html .= '<div style="width:100%;">Purchase Bill NO: '.$qt_data[0]['purchase_bill_no'].'</div>';
}
if($qt_data[0]['purchase_bill_date']!='0' && $qt_data[0]['purchase_bill_date']!='0000-00-00')
		{
			$p_date=explode("-",$qt_data[0]['purchase_bill_date']);
			$p_date=$p_date[2].'-'.$p_date[1].'-'.$p_date[0];

			$html .= '<table border="0" width="50%"><tr><td width="50%">Purchase Bill Date:</td><td>'.$p_date.'</td></tr></table>';


		//$html .= '<div style="width:100%;">Purchase Bill Date: '.$p_date.'</div>';
}
if($qt_data[0]['delivered_through']!='0' && $qt_data[0]['delivered_through']!='')
		{

		$html .= '<table border="0" width="50%"><tr><td width="50%">Delivered Through:</td><td>'.$qt_data[0]['delivered_through'].'</td></tr></table>';


		//$html .= '<div style="width:100%;">Delivered Through: '.$qt_data[0]['delivered_through'].'</div>';
}
if($qt_data[0]['delivered']!='0' && $qt_data[0]['delivered']!='')
		{
			$html .= '<table border="0" width="50%"><tr><td width="50%">Delivered: </td><td>'.$qt_data[0]['delivered'].'</td></tr></table>';

		//$html .= '<div style="width:100%;">Delivered: '.$qt_data[0]['delivered'].'</div>';
}


if($qt_data[0]['creditnote_start_text']!='0' && $qt_data[0]['creditnote_start_text']!='')
		{
		$html .= '<div style="width:100%;">'.$qt_data[0]['creditnote_start_text'].'</div>';
		}
		$html .= '<table>';
		$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}

		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
			$sum_dis += $I_Value_C['dis'];
		}


		if($sum_dis == 0){

		}else{
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		}
		//$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		
		foreach ($add_items_manage as $key => $I_value) {
			
			
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.$I_value['dis'].' %</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			//$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
		$html .= '</table>';
		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:25%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;">Total </td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'/-</td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';
		$actual_sum=$sum;
$tax_bol=false;

$tax_type_array=array('sales_tax','cst','gst','p_f','cess','freight','excise_duty');
foreach($tax_type_array as $key)
{
		$type_name=$key;
		if($qt_data[0][$key]!='0' && $qt_data[0][$key]!='')
		{
			$tax_bol=true;
			$tax_name=$type_name.''.$qt_data[0][$key].'%';
			$tax_amount=(($actual_sum*$qt_data[0][$key])/100);
			$sum=$sum+$tax_amount;

		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">'.$tax_name.'</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%">'.$sym.number_format($tax_amount,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$tax_name.'</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($tax_amount,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';

		}
	}

	if($tax_bol)
	{
		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">TotalWithTax</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total With Tax</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';


	}

	if($qt_data[0]['discount']!='' && $qt_data[0]['discount']!='0')
	{
		$discount_name='discount'.$qt_data[0]['discount'].'%';
			$discount_amount=(($sum*$qt_data[0]['discount'])/100);
			$sum=$sum-$discount_amount;
		$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">'.$discount_name.'</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%;">'.$sym.number_format($discount_amount,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$discount_name.'</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($discount_amount,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';


	}


	$html .= '<table style="width:100%;">';

			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';

			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;width:5%;"></td>';

			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;width:14%;">GRAND TOTAL</td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;width:16%;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="padding:5px;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">GRAND TOTAL</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				//$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';



		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
  
              

		$html .= '<table width="100%" style="border:0px;">';
		$html .= '<tr>';
		$html .= '<td style="width:100%;color:#000;font-size:14px;border:0px;">For further queries, kindly email us on: <strong style="font-size:14px;font-weight:bold;">enquiry@deltongroup.in</strong></td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}
		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}

		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		/*if($qt_data[0]['validity'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.trim($qt_data[0]['validity']).'</div>';
		}*/

		if($qt_data[0]['cst'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}
			if($qt_data[0]['gst'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">GST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['gst'].'</div>';
		}

		/*if($qt_data[0]['mepz_zone'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}*/

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;"> '.$company_details[0]['landline_number'].' </div>';
		$html .= '</div>';
		$html .= '</div>';
$mpdf->WriteHTML($html);
		

				$pdf_ = $mpdf->Output('Delton_Exports_creditnote.pdf','S');
		
		require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';
				
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
				$mail->Username = '⁠deltonaircontrol@gmail.com';
				$mail->Password = 'DACSAPNA12';
				$mail->SetFrom('info@deltonaircontrol.com');
				$mail->FromName = 'Delton Pneumatics';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$qt_data_[0]['mr_ms'].'. '.$qt_data_[0]['c_names'].'</font>,</h3>
								'.$qt_data[0]['creditnote_start_text'].'	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$qt_data[0]['em_signature'].'</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
									<div id="adders_text_">
										#15,Errabalu Street, Area Parrys Chennai - 600001, <br/>
										Tamil Nadu,India.<br/>
										Tel : +(91)-(44)-43012780
									</div>
								</div>
									<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
									<div>Email id :- '.$qt_data[0]['made_it_user'].' / enquiry@deltongroup.in</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = $qt_data[0]['email_subject_text'];
				$mail->Body     = $msg;
				$address 		= $email_to_be_sent;
				
				
				
					$mail->AddAddress($address);

					
				
				$mail->AddCC('manish@deltongroup.in', 'Manish');
				$mail->AddCC('manusurana91@gmail.com', 'Manish');
				$mail->AddCC('pramod@deltongroup.in', 'Pramod');
				
				$invoice = 'Q'.$qt_data[0]['creditnote_number'].' DELTON PNEUMATICS '.$qt_data[0]['creditnote_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				if($qt_data[0]['catalog_files_check'] == ''){
					
				}else{
					$creditnote_id = $this->db->select('SELECT * FROM catalog_files WHERE creditnote_id = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($creditnote_id as $value_a) {
						$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['creditnote_id'].'_'.$value_a['files_name']);	
					}
				}

				 if(!$mail->Send())
				    {
					   $this->EmailSendByGmailWithOutDis($pdf_,$qt_data,$qt_data_,$ids);
				    }
				    else
				    {
				    //echo "Message has been sent";
						$json = '[{';
						$first = true;	
						if (!$first) { $json .=  ','; } else { $first = false; }
						$json .= '"success":"successfully sent.."';
						$json .= '}]';			
						echo $json;
						$postData_ = array(
							'email_status'=>'Success'
						);
						$PostData_S = array(
							'email_sent'=>'Success'
						);
						Session::set('Success','creditnote Sent Successfully..');
				    }

					$this->db->update('creditnote_save', $postData_, "`q_s_id` = '{$ids[0]}' ");
					$this->db->update('units_and_email_data_sent_qt', $PostData_S, "`u_e_d_s_qt_id` = '{$ids[1]}' ");
					//$this->q_d_a_s();
					
					header('Location:'.URL.'creditnote_Entry');
					exit();
	}



	
	public function EmailSendByGmailWithOutDis($pdf_,$qt_data,$qt_data_,$ids){
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
				$mail->Username = 'deltonaircontrol@gmail.com';
				$mail->Password = 'DACSAPNA12';
				$mail->SetFrom('deltonaircontrol@gmail.com');
				$mail->FromName = ' Delton Pneumatics';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$qt_data_[0]['mr_ms'].'. '.$qt_data_[0]['c_names'].'</font>,</h3>
								'.$qt_data[0]['creditnote_start_text'].'	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$qt_data[0]['em_signature'].'</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
									<div id="adders_text_">
										#15,Errabalu Street, Area Parrys Chennai - 600001, <br/>
										Tamil Nadu,India.<br/>
										Tel : +(91)-(44)-43012780
									</div>
								</div>
									<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
									<div>Email id :- '.$qt_data[0]['made_it_user'].' / enquiry@deltongroup.in</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = $qt_data[0]['email_subject_text'];
				$mail->Body     = $msg;
				$address 		= $qt_data_[0]['c_emails'];
				
				
				if($qt_data[0]['add_email_check'] == ''){
					$mail->AddAddress($address);
                    $mail->AddAddress($qt_data[0]['made_it_user']);
				}else{
					$mail->AddAddress($address);
                    $mail->AddAddress($qt_data[0]['made_it_user']);
					/*$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($rand_code as $values) {
						$mail->AddAddress($values['emails']);	
					}*/
				}
				$mail->AddCC('manish@deltongroup.in', 'Manish');
				$mail->AddCC('manusurana91@gmail.com', 'Manish');
				$mail->AddCC('pramod@deltongroup.in', 'Pramod');
				
				$invoice = 'Q'.$qt_data[0]['creditnote_number'].' DELTON PNEUMATICS '.$qt_data[0]['creditnote_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				if($qt_data[0]['catalog_files_check'] == ''){
					
				}else{
					$creditnote_id = $this->db->select('SELECT * FROM catalog_files WHERE creditnote_id = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($creditnote_id as $value_a) {
						$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['creditnote_id'].'_'.$value_a['files_name']);	
					}
				}

				 if(!$mail->Send())
				    {
				    echo "Mailer Error: " . $mail->ErrorInfo;
				    $postData_ = array(
						'email_status'=>'Error'
					);
					Session::set('Error','creditnote Sent Error..');
				    }
				    else
				    {
				    //echo "Message has been sent";
						$json = '[{';
						$first = true;	
						if (!$first) { $json .=  ','; } else { $first = false; }
						$json .= '"success":"successfully sent.."';
						$json .= '}]';			
						echo $json;
						$postData_ = array(
							'email_status'=>'Success'
						);
						$PostData_S = array(
							'email_sent'=>'Success'
						);
						Session::set('Success','creditnote Sent Successfully..');
				    }

					$this->db->update('creditnote_save', $postData_, "`q_s_id` = '{$ids[0]}' ");
					$this->db->update('units_and_email_data_sent_qt', $PostData_S, "`u_e_d_s_qt_id` = '{$ids[1]}' ");
					//$this->q_d_a_s();
					
					header('Location:'.URL.'creditnote_Entry');
					exit();
	}

	public function EmailSendByGmailWithDis($pdf_,$qt_data,$qt_data_,$ids){
			$mail = new PHPMailer(); // create a new object
			//$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = 'deltonaircontrol@gmail.com';
			$mail->Password = 'DACSAPNA12';
			$mail->SetFrom('deltonaircontrol@gmail.com');
			$mail->FromName = ' Delton Pneumatics';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);
			
				$msg = '<html>
						<head></head>
						<body>
						<div>
							<h3><font color="#228D00">'.$qt_data_[0]['mr_ms'].'. '.$qt_data_[0]['c_names'].'</font>,</h3>
							'.$qt_data[0]['creditnote_start_text'].'	
						</div>
						<div>
							<h3>Thanks & Regards,</h3>
							<div style="color:#8D8686;">
								<h4><font color="#BE0000">'.$qt_data[0]['em_signature'].'</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
								<div id="adders_text_">
									#15,Errabalu Street, Area Parrys Chennai - 600001, <br/>
								Tamil Nadu,India.<br/>
									Tel : +(91)-(44)-43012780
								</div>
							</div>
								<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
								<div>Email id :- '.$qt_data[0]['made_it_user'].' / enquiry@deltongroup.in</div>
						</div>
						</body>
						</html>';			

			$mail->Subject  = $qt_data[0]['email_subject_text'];
			$mail->Body     = $msg;
			$address 		= $qt_data_[0]['c_emails'];
			
			
			if($qt_data[0]['add_email_check'] == ''){
				$mail->AddAddress($address);
                $mail->AddAddress($qt_data[0]['made_it_user']);
			}else{
				$mail->AddAddress($address);
                $mail->AddAddress($qt_data[0]['made_it_user']);
				/*$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
				foreach ($rand_code as $values) {
					$mail->AddAddress($values['emails']);	
				}*/
			}
			$mail->AddCC('manish@deltongroup.in', 'Manish');
			$mail->AddCC('manusurana91@gmail.com', 'Manish');
			$mail->AddCC('pramod@deltongroup.in', 'Pramod');
			
			$invoice = 'Q'.$qt_data[0]['creditnote_number'].' DELTON PNEUMATICS '.$qt_data[0]['creditnote_date'].'.pdf'; 
			$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


			if($qt_data[0]['catalog_files_check'] == ''){
				
			}else{
				$creditnote_id = $this->db->select('SELECT * FROM catalog_files WHERE creditnote_id = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
				foreach ($creditnote_id as $value_a) {
					$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['creditnote_id'].'_'.$value_a['files_name']);	
				}
			}

			 if(!$mail->Send())
			    {
			    echo "Mailer Error: " . $mail->ErrorInfo;
			    $postData_ = array(
					'email_status'=>'Error'
				);
				Session::set('Error','creditnote Sent Error..');
			    }
			    else
			    {
			    //echo "Message has been sent";
					$json = '[{';
					$first = true;	
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '"success":"successfully sent.."';
					$json .= '}]';			
					echo $json;
					$postData_ = array(
						'email_status'=>'Success'
					);
					$PostData_S = array(
						'email_sent'=>'Success'
					);
					Session::set('Success','creditnote Sent Successfully..');
			    }

				$this->db->update('creditnote_save', $postData_, "`q_s_id` = '{$ids[0]}' ");
				$this->db->update('units_and_email_data_sent_qt', $PostData_S, "`u_e_d_s_qt_id` = '{$ids[1]}' ");
				//$this->q_d_a_s();
				
				header('Location:'.URL.'creditnote_Entry');
				exit();
	}

	public function creditnote_Start_Text($id){
		$values = array();
		$data = $this->db->select('SELECT * FROM creditnote_save WHERE q_s_id = :Q_S_Id', array(':Q_S_Id'=>$id));
		
		$values['creditnote_start_text'] = $data[0]['creditnote_start_text'];
		$values['email_subject_text'] = $data[0]['email_subject_text'];
		$values['mr_ms'] = $data[0]['mr_ms'];
		$values['made_it'] = $data[0]['made_it'];
		$values['made_it_user'] = $data[0]['made_it_user'];
		$values['made_it_pass'] = $data[0]['made_it_pass'];

		
		$values['rad_code'] = $data[0]['rad_code'];
		return $values;
	}

	public function made_it_details($email){
		return $this->db->select('SELECT * FROM employee_add WHERE email = :Email', array(':Emial'=>$email));
	}

	public function add_items_data_update($data){
		$postData = array(
			    'item_name'=>$data['item_name'],
			    'qty'=>$data['qty'],
			    'rate'=>$data['rate'],
			    'description'=>$data['description'],
			    'del_period'=>$data['del_period'],
			    'total'=>$data['total'],
			    'dis'=>$data['dis'],
			    'dis_price'=>$data['dis_price'],
			    'with_dis'=>$data['with_dis']
			);	
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$data['Item_Main_Id']}' ");
	}

	function country_get($id){
		$country = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		if(count($country) == 0){
			return 'no'; 
		}else{
			return $country[0]['country_name'];
		}
	}
// /END //
}