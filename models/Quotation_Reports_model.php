<?php

class Quotation_Reports_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function Employees_Display(){
		return $this->db->select('SELECT * FROM employee_add');
	}

	public function data_display_employee_wise($value_){
		if($value_ == 'enquiry@deltongroup.in'){
			$value = 'admin@bheru.in';
		}else{
			$value = $value_;
		}
		$json = '[';
		$first = true;
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE made_it = :Made_It', array(':Made_It'=>$value));

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}

	public function company_name_get($id,$quotation_id){
		$qt_data = $this->db->select('SELECT company_name FROM quotation_for_customer WHERE quotation_id = :Quotation_Id AND c_d_id = :Q_S_Id',array(':Quotation_Id'=>$quotation_id,':Q_S_Id'=>$id));
		return $qt_data;
	}

	public function data_display_employee_days_wise($data){
		if($data['Em_Name'] == 'enquiry@deltongroup.in'){
			$value = 'admin@bheru.in';
		}else{
			$value = $data['Em_Name'];
		}
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE made_it = "'.$value.'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function data_display_employee_month_wise($data){
		if($data['Em_Name'] == 'enquiry@deltongroup.in'){
			$value = 'admin@bheru.in';
		}else{
			$value = $data['Em_Name'];
		}
	
		$json = '[';
		$first = true;
		
		$y = date('Y'); 
		$m = date($data['Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE made_it = "'.$value.'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	} 

	public function data_display_employee_cotm_wise($data){
		if($data['Em_Name'] == 'enquiry@deltongroup.in'){
			$value = 'admin@bheru.in';
		}else{
			$value = $data['Em_Name'];
		}
	
		$json = '[';
		$first = true;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE made_it = "'.$value.'" AND c_d_id = "'.$data['Company'].'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	} 

	public function data_display_cotm_repo($data){

		$json = '[';
		$first = true;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE c_d_id = "'.$data['Company'].'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function data_display_cotm_days_repo($data){
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE c_d_id = "'.$data['Company'].'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_cotm_month_repo($data){
	
		$json = '[';
		$first = true;
		
		$y = date('Y'); 
		$m = date($data['Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE c_d_id = "'.$data['Company'].'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function data_display_total_days_repo($data){
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_total_month_repo($data){
		$json = '[';
		$first = true;
		
		$y = date('Y'); 
		$m = date($data['Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_email_type_repo($data){

		$json = '[';
		$first = true;
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE email_status = :Email_Status', array(':Email_Status'=>$data['value']));

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_email_days_wise_repo($data){

		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE email_status = "'.$data['Type'].'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}
	function data_display_email_month_wise_repo($data){
		$json = '[';
		$first = true;
		
		$y = date('Y'); 
		$m = date($data['Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE email_status = "'.$data['Type'].'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_email_ctom_wise_repo($data){

		$json = '[';
		$first = true;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE email_status = "'.$data['Type'].'" AND c_d_id = "'.$data['Company'].'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_email_ctom_days_wise_repo($data){
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE c_d_id = "'.$data['Company'].'" AND email_status = "'.$data['Type'].'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_email_ctom_month_wise_repo($data){
		$json = '[';
		$first = true;
		
		$y = date('Y'); 
		$m = date($data['Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE email_status = "'.$data['Type'].'"  AND c_d_id = "'.$data['Company'].'" AND date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');

		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function Locations_Data_Display(){
		
		$sth = $this->db->prepare("UPDATE quotation_for_customer set area_location = TRIM(`area_location`)");
		$sth->execute();

		return $this->db->select('SELECT DISTINCT area_location FROM quotation_for_customer WHERE area_location != "" ORDER BY area_location ASC');
	}

	function data_display_location_wise_repo($data){
		$json = '[';
		$first = true;

		$quotation_save = $this->db->select('SELECT quotation_for_customer.quotation_id,quotation_for_customer.area_location,quotation_save.* FROM `quotation_for_customer`,`quotation_save` WHERE quotation_for_customer.area_location = "'.$data['Location'].'" AND quotation_for_customer.quotation_id = quotation_save.q_s_id');
		
		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			if(empty($company_name[0]['company_name'])){
				$com = '';
			}else{
				$com = $company_name[0]['company_name'];
			}
			$_for_get = $this->_for_get($value['for']);
			if(empty($_for_get)){
				$for_get = '';
			}else{
				$for_get = $_for_get;
			}
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$com.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_location_days_wise_repo($data){
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];

		$json = '[';
		$first = true;

		$quotation_save = $this->db->select('SELECT quotation_for_customer.quotation_id,quotation_for_customer.area_location,quotation_save.* FROM `quotation_for_customer`,`quotation_save` WHERE quotation_for_customer.area_location = "'.$data['Location'].'" AND quotation_for_customer.quotation_id = quotation_save.q_s_id AND quotation_save.date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');
		
		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			if(empty($company_name[0]['company_name'])){
				$com = '';
			}else{
				$com = $company_name[0]['company_name'];
			}
			$_for_get = $this->_for_get($value['for']);
			if(empty($_for_get)){
				$for_get = '';
			}else{
				$for_get = $_for_get;
			}
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$com.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function data_display_location_month_wise_repo($data){
		$y = date('Y'); 
		$m = date($data['Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		$json = '[';
		$first = true;

		$quotation_save = $this->db->select('SELECT quotation_for_customer.quotation_id,quotation_for_customer.area_location,quotation_save.* FROM `quotation_for_customer`,`quotation_save` WHERE quotation_for_customer.area_location = "'.$data['Location'].'" AND quotation_for_customer.quotation_id = quotation_save.q_s_id AND quotation_save.date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"');
		
		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id'],$value['q_s_id']);
			if(empty($company_name[0]['company_name'])){
				$com = '';
			}else{
				$com = $company_name[0]['company_name'];
			}
			$_for_get = $this->_for_get($value['for']);
			if(empty($_for_get)){
				$for_get = '';
			}else{
				$for_get = $_for_get;
			}
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$com.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}
// /END //
}