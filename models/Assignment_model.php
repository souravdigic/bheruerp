<?php

class Assignment_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	public function Employee_Select(){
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


	public function data_display_employee_and_date_wise($Assign_To_Employee,$Start_Date,$End_Date){
		if($Assign_To_Employee == 'enquiry@deltongroup.in'){
			$Assign_To_Employee_ = 'admin@bheru.in';
		}else{
			$Assign_To_Employee_ = $Assign_To_Employee;
		}
		$json = '[';
		$first = true;
		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE `made_it` = "'.$Assign_To_Employee_.'" AND `date_` BETWEEN "'.$Start_Date.'" AND "'.$End_Date.'" ');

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

	public function qt_assign_to($data){
		$em_info = $this->db->select('SELECT * FROM employee_add WHERE login_email = "'.$data['em_email'].'" ');
		$made_it = $em_info[0]['login_email'];
		$made_it_user = $em_info[0]['login_email'];
		$made_it_pass = $em_info[0]['send_password_'];
		$em_first_name = $em_info[0]['first_name'];
		$em_last_name = $em_info[0]['last_name'];
		$em_land_line = $em_info[0]['land_line'];
		$em_signature = $em_info[0]['signature'];

		$sth = $this->db->prepare("UPDATE `quotation_save` SET `made_it` = '".$made_it."', `made_it_user` = '".$made_it_user."', `made_it_pass` = '".$made_it_pass."', `em_first_name` = '".$em_first_name."', `em_last_name` = '".$em_last_name."', `em_land_line` = '".$em_land_line."', `em_signature` = '".$em_signature."' WHERE `q_s_id` = :Q_S_Id");
		$sth->execute(array(':Q_S_Id' => $data['qt_id']));
		$this->q_d_a_s();
	}

	public function assign_to_em_data($data){
		if($data['Made_By'] == 'enquiry@deltongroup.in'){
			$data_ = 'admin@bheru.in';
		}else{
			$data_ = $data['Made_By'];
		}

		$em_info = $this->db->select('SELECT * FROM employee_add WHERE login_email = "'.$data['Assign_To'].'" ');
		$made_it = $em_info[0]['login_email'];
		$made_it_user = $em_info[0]['login_email'];
		$made_it_pass = $em_info[0]['send_password_'];
		$em_first_name = $em_info[0]['first_name'];
		$em_last_name = $em_info[0]['last_name'];
		$em_land_line = $em_info[0]['land_line'];
		$em_signature = $em_info[0]['signature'];

		$quotation_save = $this->db->select('SELECT * FROM quotation_save WHERE `made_it` = "'.$data_.'" AND `date_` BETWEEN "'.$data['Start_Date'].'" AND "'.$data['End_Date'].'" ');
		
		foreach ($quotation_save as $key => $value) {
			//$value['q_s_id']
			$sth = $this->db->prepare("UPDATE `quotation_save` SET `made_it` = '".$made_it."', `made_it_user` = '".$made_it_user."', `made_it_pass` = '".$made_it_pass."', `em_first_name` = '".$em_first_name."', `em_last_name` = '".$em_last_name."', `em_land_line` = '".$em_land_line."', `em_signature` = '".$em_signature."' WHERE `q_s_id` = :Q_S_Id");
			$sth->execute(array(':Q_S_Id' => $value['q_s_id']));
		}
		$this->q_d_a_s();

		$json = '[';
		$first = true;
		if (!$first) { $json .=  ','; } else { $first = false; }
		$json .= '{"check":"Successfully Assigned To '.$made_it.'"}';
		$json .= ']';
		echo $json;

	}

	public function company_name_get($id,$quotation_id){
		$qt_data = $this->db->select('SELECT company_name FROM quotation_for_customer WHERE quotation_id = :Quotation_Id AND c_d_id = :Q_S_Id',array(':Quotation_Id'=>$quotation_id,':Q_S_Id'=>$id));
		return $qt_data;
	}
	
	public function q_d_a_s(){
		$json = '[';
		$first = true;
		$quotation_save = $this->db->select('SELECT * FROM quotation_save ORDER BY q_s_id DESC');
		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get_s($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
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

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT']."/Admin/json/save_quotation_data.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}
	public function company_name_get_s($id){
		$value = array();
		$qt_data = $this->db->select('SELECT company_name FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
		$value['company_name'] = $qt_data[0]['company_name'];
		return $value;
	}


// /END //
}