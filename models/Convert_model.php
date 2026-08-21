<?php

class Convert_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}

	public function Invoice_Save($data){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE quotation_number = '.$data['Quotation_No'].'');
		if(count($qt_data) == 0){
			Session::set('Error','Quotation Number Not Match..?');
			header('Location:'.URL.'Convert/qt_convert_to_ti');
			exit();
		}else{
		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
		if(Session::get('Email') == 'admin@bheru.in'){
			$Email = 'enquiry@deltongroup.in';
			$Em_Login = 'enquiry@deltongroup.in';
			$Em_Pass = 'Champa1hydraulics';
		}else{
			$Email = Session::get('Email');
			$Em_Login = Session::get('Em_Login');
			$Em_Pass = Session::get('Em_Pass');
		}

		if($_POST['payment'] == 'credit'){
			$payment = $_POST['payment'];	
			$date_credit = $_POST['date_credit'];	
			$cheque_info_credit ='';
		}else if($_POST['payment'] == 'cash'){
			$payment = $_POST['payment'];
			$date_credit = $date_;
			$cheque_info_credit ='';
		}else{
			$payment = $_POST['payment'];	
			$date_credit = $date_;
			$cheque_info_credit = $_POST['cheque_info_credit'];	
		}
		$this->items_select_and_inserts($qt_data[0]['rad_code'],$data['rad_code']);

		$this->db->insert('save_invoice_bill_business_terms',array(
			'invoice_number'			=>	$data['Bill_Number'],
			'date_'						=>	$date_,
			'date_and_time'				=>	$o_t_d,
			'date_dis'					=>	$data['Bill_Date'],
			'c_d_id'					=>	$data['c_d_id'],
			'rand_code'					=>	$data['rad_code'],
			'sales_tax'					=>	$data['Sales_Tax'],
			'order_no'					=>	$data['Order_No'],
			'delivery_challan_no'		=>	$data['Delivery_Challan_No'],
			'lr_no'						=>	$data['L_R_No'],
			'for'						=>	$data['For'],
			'despatch_to'				=>	$data['despatch_to'],
			'n_b'						=>	$data['N_B'],
			'made_it'					=>	$Email,
			'made_it_user'				=>	$Em_Login,
			'made_it_pass'				=>	$Em_Pass,
			'payment'					=>	$data['payment'],
			'cst'						=>	$data['CST'],
			'on_or_off'					=>	$data['on_or_off'],
			'on_off_code'				=>	$data['on_off_code'],
			'p_f'						=>	$data['P_and_F'],
			'ed'						=>	$data['ED'],
			'freight'					=>	$data['Freight'],
			'insurance'					=>	$data['Insurance'],
			'order_no_date'				=>	$data['Order_No_Date'],
			'l_r_no_date'				=>	$data['L_R_No_Date'],
			'delivery_challan_no_date'	=>	$data['Delivery_Challan_No_Date'],
			'payment_type' 				=>	$payment,
			'credit_date' 				=>	$date_credit,
			'cheque_info' 				=>	$cheque_info_credit
			
			));

			Session::set('Success','Invoice Successfully Saved..');
			header('Location:'.URL.'Sales');
			exit();
		}

	}

	public function Attachments_Files_Data_Insert($data){
		$this->db->insert('catalog_files',array(
			'files_name'	=> $data['File_Name'],
			'quotation_id'	=> $data['Quotation_Id']
		));
	}

	function country_get($id){
		$country = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		if(count($country) == 0){
			return 'no'; 
		}else{
			return $country[0]['country_name'];
		}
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

	public function Quotation_Save($data){
		$qt_data = $this->db->select('SELECT * FROM enquiry_save WHERE enquiry_number = '.$data['Enquiry_No'].'');
		if(count($qt_data) == 0){
			Session::set('Error','Enquiry Number Not Match..?');
			header('Location:'.URL.'Convert/eqr_convert_to_qt');
			exit();
		}else{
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
			$Em_Pass = 'Mansi1hydraulics';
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
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE quotation_id = :Quotation_Id', array(':Quotation_Id'=>$data['rad_code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}
		$this->items_select_and_inserts($qt_data[0]['rad_code'],$data['rad_code']);
		$max_val = $this->Quotation_Max_Valus()+1;
		$q_s_d = $this->db->insert('quotation_save',array(
		'rad_code'=>$data['rad_code'],
		'c_d_id'=>$data['c_d_id'],
		'quotation_date'=>$data['Quotation_Date'],
		'quotation_number'=>$max_val,
		'quotation_start_text'=>$data['Quotation_Start_Text'],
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
		'units_check'=>$unit
		));
		$q_f_c_id = $this->db->lastInsertId();
		$this->db->insert('quotation_for_customer',array(
		'quotation_id'=>$q_f_c_id,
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
		'quotation_number'=>$max_val,
		'quotation_date'=>$data['Quotation_Date']
		));

		//$this->q_d_a_s();
        Session::set('Success','Quotation Successfully Saved..');
		header('Location:'.URL.'Quotation_Entry');
		exit();
		}
		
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

	public function Invoice_Max_Valus(){
		$dat = $this->db->select('SELECT MAX(invoice_number) AS MAX_VALUE FROM save_invoice_bill_business_terms');
		return $dat[0]['MAX_VALUE'];
	}

	public function Quotation_Max_Valus(){
		$dat = $this->db->select('SELECT MAX(quotation_number) AS MAX_VALUE FROM quotation_save');
		return $dat[0]['MAX_VALUE'];
	}

}