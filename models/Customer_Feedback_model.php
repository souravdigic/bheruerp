<?php

class Customer_Feedback_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	public function Feedback_Details(){

		$Query = "SELECT * FROM feedbacks_data GROUP BY c_d_id ORDER BY f_b_d_id DESC";
		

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
			$remainder_date = explode('_', $value['remainder_time']);
			$company_name = $this->company_name_get($value['c_d_id']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"f_d_id":"'.$value['f_b_d_id'].'" , 
				"c_d_id":"'.$value['c_d_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"typs_":"'.str_replace('_', ' ', $value['remarks_']).'" , 
				"made_by":"'.$value['made_by'].'" ,
				"main_date":"'.$remainder_date[0].'",
				"remainder_date":"'.$value['remainder_date'].'",
				"remainder_time":"'.$remainder_date[1].'",
				"_category_":"'.$value['category'].'",
				"fresh_":"'.$value['fresh_and_follow_up'].'"
				
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

function compdea(){
		return $this->db->select('SELECT company_name as CompanyName FROM company_details');
	}

	function Customer_Feedback_View($id){
		$data_array = array();
		$feedbacks = $this->db->select('SELECT * FROM feedbacks_data WHERE c_d_id = '.$id.' ');

		
		$data_array['feedbacks_data'] = $feedbacks;
		$data_array['cs_data'] = $this->company_name_get($feedbacks[0]['c_d_id']);
		return $data_array;
	}
	function Customer_Feedback_Edit($id){
		$data_array = array();
		$feedbacks = $this->db->select('SELECT * FROM feedbacks WHERE f_b_id = '.$id.' ');
		$data_array['feedbacks_data'] = $feedbacks;
		$data_array['cs_data'] = $this->company_name_get($feedbacks[0]['c_d_id']);
		return $data_array;
	}
	
	function values_get(){
		$data_all = array();
		$feedbacks = $this->db->select('SELECT * FROM feedbacks');
		$all_remainder = 0; 
		$status_remainder = 0;
		$emails_send = 0; 
		foreach ($feedbacks as $value) {
			if($value['remarks_'] == 'Remainder'){
				$all_remainder++;
			}
			if($value['status'] == 'Remainder'){
				$status_remainder++;
			}
			if($value['emails'] == 'send'){
				$emails_send++;
			}
		}
		Session::set('all_remainder',$all_remainder);
		Session::set('status_remainder',$status_remainder);
		Session::set('emails_send',$emails_send);

		$data_all['all_remainder'] = $all_remainder;
		$data_all['status_remainder'] = $status_remainder;
		$data_all['emails_send'] = $emails_send;
		echo '<span style="float:right;"><a href="#" title="Massages" class="dropdown-toggle alink" data-toggle="dropdown"><i class="fa fa-envelope"></i><span class="label label-success">'.$emails_send.'</span></a></span>';
      	echo '<span style="float:right;"><a href="#" title="Alrets" class="dropdown-toggle alink" data-toggle="dropdown"><i class="fa fa-warning" style="color: #FFF085;"></i><span class="label_a label-warning">'.$status_remainder.'</span></a></span>';
      	echo '<span style="float:right;"><a href="#" title="Remainders" class="dropdown-toggle alink" data-toggle="dropdown"><i class="fa fa-tasks"></i><span class="label_r label-danger">'.$all_remainder.'</span></a></span>';
		
	}

	function Feedback_Details_Get_For_Ser($value){
		$customer_details = $this->db->select('SELECT c_d_id FROM customer_details WHERE company_name LIKE "%'.$value.'%"');

		$customer_details_val = implode(', ', array_map(function ($customer_details) {
		  return $customer_details['c_d_id'];
		}, $customer_details));
		$feedbacks = $this->db->select('SELECT * FROM feedbacks WHERE c_d_id IN ('.$customer_details_val.') ');
		$json = '[';
		$first = true;

		foreach ($feedbacks as $key => $value) {
			$remainder_date = explode('_', $value['remainder_time']);
			$company_name = $this->company_name_get($value['c_d_id']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"f_d_id":"'.$value['f_b_id'].'" , 
				"c_d_id":"'.$value['c_d_id'].'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"typs_":"'.str_replace('_', ' ', $value['remarks_']).'" , 
				"made_by":"'.$value['made_by'].'" ,
				"_number_":"'.$value['qt_number'].'",
				"main_date":"'.$remainder_date[0].'",
				"remainder_date":"'.$value['remainder_date'].'",
				"remainder_time":"'.$remainder_date[1].'",
				"contact_person":"'.$value['contact_person'].'",
				"_category_":"'.$value['category'].'",
				"fresh_":"'.$value['fresh_and_follow_up'].'"
				
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function mailes_send(){
$todaysDate = date("Y-m-d");
		$feedbacks = $this->db->select('SELECT * FROM feedbacks_data WHERE on_off = "on" AND emails = "" AND DATE(remainder_date) = '.$todaysDate.' LIMIT 1');
		if(count($feedbacks) == 0){

		}else{
			$this->send_remendar($feedbacks[0]['f_b_id'],$feedbacks[0]['made_by']);
		}
	}

	public function alerts_send(){
$todaysDate = date("Y-m-d");
		$feedbacks = $this->db->select('SELECT * FROM feedbacks_data WHERE on_off = "on" AND emails = "sent" AND r_alert_email_ = "" AND remarks_ = "Remainder" AND DATE(alert_check) = '.$todaysDate.' LIMIT 1');
		if(count($feedbacks) == 0){

		}else{
			$this->send_alerts_remendar($feedbacks[0]['f_b_id'],$feedbacks[0]['made_by']);
		}
	}

	function send_alerts_remendar($id,$made_by){
		$f_data = $this->db->select('SELECT * FROM feedbacks WHERE f_b_id = "'.$id.'" ');
		if($made_by == 'admin@bheru.in'){
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "enquiry@deltongroup.in" ');	
		}else{
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "'.$made_by.'" ');
		}
		$company_name = $this->company_name_get($f_data[0]['c_d_id']);
		
		require './libs/PHPMailerAutoload.php';
		require './libs/class.smtp.php';
		require './libs/class.phpmailer.php';


			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "smtp.mail.yahoo.com";
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = $e_data[0]['send_email_'];
			$mail->Password = $e_data[0]['send_password_'];
			$mail->SetFrom($e_data[0]['send_email_']);
			$mail->FromName = $e_data[0]['first_name'].' No Fllow Up Done';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);
			
				$msg = '<html>
						<head></head>
						<body>
						<div>
							<h3><font color="#228D00">Dear Pramod '.$e_data[0]['first_name'].' No Fllow Up Done This '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'].'</font>,</h3>
						</div>
						<div>
							<div style="color:#000000;">
								<h4><font style="color:#BE0000;">No Fllow Up Done Alert</h4>
								<div style="color:#000000;">
									<span style="font-weight:bold;">Company Name : </span><span>'.$company_name['company_name'].'</span><br/>
									<span style="font-weight:bold;">Contact Person : </span><span>'.$f_data[0]['contact_person'].'</span><br/>
									<span style="font-weight:bold;">Category : </span><span>'.$f_data[0]['category'].' No. ('.$f_data[0]['qt_number'].')</span><br/>
									<span style="font-weight:bold;">Aries Date : </span><span>'.$f_data[0]['main_date'].'</span><br/>
									<span style="font-weight:bold;">End Date : </span><span>'.$f_data[0]['remainder_date'].'</span><br/>
									<span style="font-weight:bold;">Status : </span><span>'.$f_data[0]['remarks_'].'</span><br/>
									<span style="font-weight:bold;">Feedback : </span><span>'.$f_data[0]['feedback'].'</span>
								</div>
							</div>
						</div>
						</body>
						</html>';			

			$mail->Subject  = 'Dear Pramod '.$e_data[0]['first_name'].' No Fllow Up This '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'];
			$mail->Body     = $msg;
			$address 		= 'enquiry@deltongroup.in';

			$mail->AddAddress($address);

			 if(!$mail->Send())
			    {
			    echo "Mailer Error: " . $mail->ErrorInfo;
			    $postData_ = array(
					'r_alert_email_'=>''
				);
			    }
			    else
			    {
					$postData_ = array(
						'r_alert_email_'=>'sent'
					);
			    }

				$this->db->update('feedbacks_data', $postData_, "`f_b_id` = '{$id}' ");

	}

	public function send_remendar($id,$made_by){
		$f_data = $this->db->select('SELECT * FROM feedbacks WHERE f_b_id = "'.$id.'" ');
		if($made_by == 'admin@bheru.in'){
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "enquiry@deltongroup.in" ');	
		}else{
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "'.$made_by.'" ');
		}
		$company_name = $this->company_name_get($f_data[0]['c_d_id']);
		
		require './libs/PHPMailerAutoload.php';
		require './libs/class.smtp.php';
		require './libs/class.phpmailer.php';


			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "smtp.mail.yahoo.com";
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = $e_data[0]['send_email_'];
			$mail->Password = $e_data[0]['send_password_'];
			$mail->SetFrom($e_data[0]['send_email_']);
			$mail->FromName = $e_data[0]['first_name'].' Reminder Alert';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);
			
				$msg = '<html>
						<head></head>
						<body>
						<div>
							<h3><font color="#228D00">Dear '.$e_data[0]['first_name'].' Reminder Alert By '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'].'</font>,</h3>
						</div>
						<div>
							<div style="color:#000000;">
								<h4><font style="color:#BE0000;">Reminder Alert</h4>
								<div style="color:#000000;">
									<span style="font-weight:bold;">Company Name : </span><span>'.$company_name['company_name'].'</span><br/>
									<span style="font-weight:bold;">Contact Person : </span><span>'.$f_data[0]['contact_person'].'</span><br/>
									<span style="font-weight:bold;">Category : </span><span>'.$f_data[0]['category'].' No. ('.$f_data[0]['qt_number'].')</span><br/>
									<span style="font-weight:bold;">Aries Date : </span><span>'.$f_data[0]['main_date'].'</span><br/>
									<span style="font-weight:bold;">End Date : </span><span>'.$f_data[0]['remainder_date'].'</span><br/>
									<span style="font-weight:bold;">Status : </span><span>'.$f_data[0]['remarks_'].'</span><br/>
									<span style="font-weight:bold;">Feedback : </span><span>'.$f_data[0]['feedback'].'</span>
								</div>
							</div>
						</div>
						</body>
						</html>';			

			$mail->Subject  = 'Dear '.$e_data[0]['first_name'].' Reminder Alert By '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].'For '.$f_data[0]['company_name'];
			$mail->Body     = $msg;
			$address 		= $e_data[0]['send_email_'];

			$mail->AddAddress($address);

			 if(!$mail->Send())
			    {
			    echo "Mailer Error: " . $mail->ErrorInfo;
			    $postData_ = array(
					'emails'=>''
				);
			    }
			    else
			    {
					$postData_ = array(
						'emails'=>'sent'
					);
			    }

				$this->db->update('feedbacks_data', $postData_, "`f_b_id` = '{$id}' ");

	}

	public function company_name_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT c_d_id,company_name,city FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
		if(!empty($qt_data[0]['company_name'])){
			$value['company_name'] = $qt_data[0]['company_name'];
			$value['city'] = $qt_data[0]['city'];
		}else{
			$value['company_name'] = 'N/A';
			$value['city'] = 'N/A';
		}
		return $value;
	}
	function Customer_Feedback_Update($data){
		
		$o_t_d = date("Y-m-d_g:i:s A");
		
		$com_name = '';
		if($data['Customer_Or_Supplier'] == 'Quotation'){
			$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE quotation_number = "'.$data['QT_Numbet'].'" ');
			$for_data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = "'.$qt_data[0]['for'].'" ');
			$com_name = $for_data[0]['company_name'];
		}

		if($data['Remarks_Sub'] == 'Remainder'){
			$date = $_POST['date_re'];
			$date1 = str_replace('-', '/', $date);
			$tomorrow = date('Y-m-d',strtotime($date1 . "+1 days"));
			
			$st = $this->db->insert('feedbacks', 
				   array(
					'feedback'=>$data['Feedback'],
					'qt_number'=>$data['QT_Numbet'],
					'contact_person'=>$data['Contact_Person'],
					'main_date'=>$data['Date_'],
					'remarks_'=>$data['Remarks_Sub'],
					'remainder_date'=>$_POST['date_re'],
					'c_d_id'=>$data['C_D_ID'],
					'made_by'=>Session::get('Email'),
					'category'=>$data['Customer_Or_Supplier'],
					'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
					'remainder_time'=>$o_t_d,
					'email_send_others'=>$data['Email_Send_Others'],
					'company_name'=>$com_name

					));
			$pdat = array(
						'f_b_id'=>$st,
						'main_date'=>$data['Date_'],
						'remarks_'=>$data['Remarks_Sub'],
						'category'=>$data['Customer_Or_Supplier'],
						'remainder_date'=>$_POST['date_re'],
						'c_d_id'=>$data['C_D_ID'],
						'made_by'=>Session::get('Email'),
						'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
						'remainder_time'=>$o_t_d,
						'on_off'=>'on',
						'alert_check'=>$tomorrow,
						'no_'=>$data['QT_Numbet']
						);
			$this->db->update('feedbacks_data', $pdat, "`f_b_id` = '{$data['id']}' ");
			$this->send_remendar_to_admin($st,Session::get('Email'));
		}else{
			
		$st = $this->db->insert('feedbacks', 
			    array(
				'feedback'=>$data['Feedback'],
				'qt_number'=>$data['QT_Numbet'],
				'contact_person'=>$data['Contact_Person'],
				'main_date'=>$data['Date_'],
				'remarks_'=>$data['Remarks_Sub'],
				'c_d_id'=>$data['C_D_ID'],
				'made_by'=>Session::get('Email'),
				'category'=>$data['Customer_Or_Supplier'],
				'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
				'remainder_time'=>$o_t_d,
				'email_send_others'=>$data['Email_Send_Others'],
				'company_name'=>$com_name
				));
		
		$pdat = array(
				'f_b_id'=>$st,
				'main_date'=>$data['Date_'],
				'remarks_'=>$data['Remarks_Sub'],
				'category'=>$data['Customer_Or_Supplier'],
				'remainder_date'=>$_POST['date_re'],
				'c_d_id'=>$data['C_D_ID'],
				'made_by'=>Session::get('Email'),
				'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
				'remainder_time'=>$o_t_d,
				'on_off'=>'off',
				'no_'=>$data['QT_Numbet']
				);
		$this->db->update('feedbacks_data', $pdat, "`f_b_id` = '{$data['id']}' ");
		$this->send_remendar_to_admin($st,Session::get('Email'));
		}
		
		Session::set('Success','Feedback Successfully Updated..');
		header('Location:'.URL.'Customer_Feedback');
		exit();		
	}

	function Customer_Feedback_Cat_Details($val){
		$val_ = explode('---', $val);
		$all_data = $this->db->select('SELECT * FROM feedbacks WHERE category = "'.$val_[0].'" AND qt_number = "'.$val_[1].'" ');
		echo json_encode($all_data);
	}

	function Feedbacks_Entry($data){
		$o_t_d = date("Y-m-d_g:i:s A");
		$com_name = $data['selCompany'];
		if($data['Select_Type'] == 'Quotation'){
			$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE quotation_number = "'.$data['QT_Numbet'].'" ');
			$for_data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = "'.$qt_data[0]['for'].'" ');
			$com_name = $for_data[0]['company_name'];
		}
		if($data['Remarks_Sub'] == 'Remainder'){
			$date = $_POST['date_re'];
			$date1 = str_replace('-', '/', $date);
			$tomorrow = date('Y-m-d',strtotime($date1 . "+1 days"));
			
			$st = $this->db->insert('feedbacks', array(
											'feedback'=>$data['Feedback'],
											'qt_number'=>$data['QT_Numbet'],
											'contact_person'=>$data['Contact_Person'],
											'main_date'=>$data['Date_'],
											'remarks_'=>$data['Remarks_Sub'],
											'remainder_date'=>$_POST['date_re'],
											'c_d_id'=>$data['C_D_ID'],
											'made_by'=>Session::get('Email'),
											'category'=>$data['Select_Type'],
											'search_type'=>$data['Customer_Or_Supplier'],
											'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
											'remainder_time'=>$o_t_d,
											'email_send_others'=>$data['Email_Send_Others'],
											'company_name'=>$com_name
											));
			$this->db->insert('feedbacks_data', array(
											'f_b_id'=>$st,
											'main_date'=>$data['Date_'],
											'remarks_'=>$data['Remarks_Sub'],
											'category'=>$data['Select_Type'],
											'remainder_date'=>$_POST['date_re'],
											'c_d_id'=>$data['C_D_ID'],
											'made_by'=>Session::get('Email'),
											'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
											'remainder_time'=>$o_t_d,
											'on_off'=>'on',
											'alert_check'=>$tomorrow,
											'no_'=>$data['QT_Numbet']
											));
			$this->send_remendar_to_admin($st,Session::get('Email'));
		}else{
			
		$st = $this->db->insert('feedbacks', array(
										'feedback'=>$data['Feedback'],
										'qt_number'=>$data['QT_Numbet'],
										'contact_person'=>$data['Contact_Person'],
										'main_date'=>$data['Date_'],
										'remarks_'=>$data['Remarks_Sub'],
										'c_d_id'=>$data['C_D_ID'],
										'made_by'=>Session::get('Email'),
										'category'=>$data['Select_Type'],
										'search_type'=>$data['Customer_Or_Supplier'],
										'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
										'remainder_time'=>$o_t_d,
										'email_send_others'=>$data['Email_Send_Others'],
										'company_name'=>$com_name
										));
		
		$this->db->insert('feedbacks_data', array(
											'f_b_id'=>$st,
											'main_date'=>$data['Date_'],
											'remarks_'=>$data['Remarks_Sub'],
											'category'=>$data['Select_Type'],
											'remainder_date'=>$_POST['date_re'],
											'c_d_id'=>$data['C_D_ID'],
											'made_by'=>Session::get('Email'),
											'fresh_and_follow_up'=>$data['Fresh_Follow_Up'],
											'remainder_time'=>$o_t_d,
											'on_off'=>'off',
											'no_'=>$data['QT_Numbet']
											));
		$this->send_remendar_to_admin($st,Session::get('Email'));
		}


		Session::set('Success','Feedback Successfully Added..');
		header('Location:'.URL.'Customer_Feedback');
		exit();
	}

	public function send_remendar_to_admin($id,$made_by){
		$f_data = $this->db->select('SELECT * FROM feedbacks WHERE f_b_id = "'.$id.'" ');
		if($made_by == 'admin@bheru.in'){
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "enquiry@deltongroup.in" ');	
		}else{
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "'.$made_by.'" ');
		}
		$company_name = $this->company_name_get($f_data[0]['c_d_id']);
		
			require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';

			if($f_data[0]['email_send_others'] == ''){
			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "smtp.mail.yahoo.com";
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = $e_data[0]['send_email_'];
			$mail->Password = $e_data[0]['send_password_'];
			$mail->SetFrom($e_data[0]['send_email_']);
			$mail->FromName = $company_name['company_name'].' '.$f_data[0]['remarks_'].' Information';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);
				$cl = '';
				if($f_data[0]['remarks_'] == 'Close'){
					$cl = '';
				}else{
					
					$cl = '<span style="font-weight:bold;">End Date : </span><span>'.$f_data[0]['remainder_date'].'</span><br/>';
				
				}
				$msg = '<html>
						<head></head>
						<body>
						<div>
							<h3><font color="#228D00">'.$company_name['company_name'].' '.$f_data[0]['remarks_'].' Information By '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].'For '.$f_data[0]['company_name'].'</font>,</h3>
						</div>
						<div>
							<div style="color:#000000;">
								<h4><font style="color:#BE0000;">'.$f_data[0]['remarks_'].' Alert</h4>
								<div style="color:#000000;">
									<span style="font-weight:bold;">Company Name : </span><span>'.$company_name['company_name'].'('.$company_name['city'].')</span><br/>
									<span style="font-weight:bold;">Contact Person : </span><span>'.$f_data[0]['contact_person'].'</span><br/>
									<span style="font-weight:bold;">Category : </span><span>'.$f_data[0]['category'].' No. ('.$f_data[0]['qt_number'].')</span><br/>
									<span style="font-weight:bold;">Aries Date : </span><span>'.$f_data[0]['main_date'].'</span><br/>
									'.$cl.'
									<span style="font-weight:bold;">Status : </span><span>'.$f_data[0]['remarks_'].'</span><br/>
									<span style="font-weight:bold;">Feedback : </span><span>'.$f_data[0]['feedback'].'</span>
								</div>
							</div>
						</div>
						</body>
						</html>';		
				$mail->Subject  = $company_name['company_name'].' '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].'For '.$f_data[0]['company_name'];
				$mail->Body     = $msg;
				$send_email_ = 'pramoddancha@gmail.com';
				$address 	= $send_email_;

				$mail->AddAddress($address);

				if(!$mail->Send()){
				    echo "Mailer Error: " . $mail->ErrorInfo;
				    $postData_ = array(
						'emails'=>'Error'
					);
			    }else{
					$postData_ = array(
						'emails'=>'sent'
					);
			    }
			}else if($f_data[0]['email_send_others'] == '0'){
			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "smtp.mail.yahoo.com";
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = $e_data[0]['send_email_'];
			$mail->Password = $e_data[0]['send_password_'];
			$mail->SetFrom($e_data[0]['send_email_']);
			$mail->FromName = $f_data[0]['remarks_'].' Information';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);
				$cl = '';
				if($f_data[0]['remarks_'] == 'Close'){
					$cl = '';
				}else{
					$cl = '<span style="font-weight:bold;">End Date : </span><span>'.$f_data[0]['remainder_date'].'</span><br/>';
				}
				$msg = '<html>
						<head></head>
						<body>
						<div>
							<h3><font color="#228D00">'.$company_name['company_name'].' '.$f_data[0]['remarks_'].' Information By '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'].'</font>,</h3>
						</div>
						<div>
							<div style="color:#000000;">
								<h4><font style="color:#BE0000;">'.$f_data[0]['remarks_'].' Alert</h4>
								<div style="color:#000000;">
									<span style="font-weight:bold;">Company Name : </span><span>'.$company_name['company_name'].' ('.$company_name['city'].')</span><br/>
									<span style="font-weight:bold;">Contact Person : </span><span>'.$f_data[0]['contact_person'].'</span><br/>
									<span style="font-weight:bold;">Category : </span><span>'.$f_data[0]['category'].' No. ('.$f_data[0]['qt_number'].')</span><br/>
									<span style="font-weight:bold;">Aries Date : </span><span>'.$f_data[0]['main_date'].'</span><br/>
									'.$cl.'
									<span style="font-weight:bold;">Status : </span><span>'.$f_data[0]['remarks_'].'</span><br/>
									<span style="font-weight:bold;">Feedback : </span><span>'.$f_data[0]['feedback'].'</span>
								</div>
							</div>
						</div>
						</body>
						</html>';		
				$mail->Subject  = $e_data[0]['send_email_'].' '.$company_name['company_name'].' '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'];
				$mail->Body     = $msg;
				$send_email_ = 'pramoddancha@gmail.com';
				$address 	= $send_email_;
				$mail->AddAddress($address);
				if(!$mail->Send())
					    {
					    echo "Mailer Error: " . $mail->ErrorInfo;
					    $postData_ = array(
							'emails'=>'Error'
						);
					    }
					    else
					    {
							$postData_ = array(
								'emails'=>'sent'
							);
					    }
			}else{
				$send_email_ = 'pramoddancha@gmail.com';
				$address 	= $send_email_;
				$email_send_others = $f_data[0]['email_send_others'].','.$address.',';
				$all_email_send_others = explode(',', $email_send_others);
				$all_email_send_others_ = array_filter($all_email_send_others);
				foreach ($all_email_send_others_ as $value) {
					$mail = new PHPMailer(); // create a new object
					$mail->IsSMTP(); // enable SMTP
					//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
					$mail->SMTPAuth = true; // authentication enabled
					$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
					$mail->Host = "smtp.mail.yahoo.com";
					$mail->Port = 465; // or 587
					$mail->IsHTML(true);
					$mail->Username = $e_data[0]['send_email_'];
					$mail->Password = $e_data[0]['send_password_'];
					$mail->SetFrom($e_data[0]['send_email_']);
					if($value == 'pramoddancha@gmail.com'){
						$mail->FromName = $f_data[0]['remarks_'].' Information';
						$mail->WordWrap = 50;
						$mail->IsHTML(true);
						$cl = '';
						if($f_data[0]['remarks_'] == 'Close'){
							$cl = '';
						}else{
							$cl = '<span style="font-weight:bold;">End Date : </span><span>'.$f_data[0]['remainder_date'].'</span><br/>';
						}
						$msg = '<html>
								<head></head>
								<body>
								<div>
									<h3><font color="#228D00">'.$company_name['company_name'].' '.$f_data[0]['remarks_'].' Information By '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'].'</font>,</h3>
								</div>
								<div>
									<div style="color:#000000;">
										<h4><font style="color:#BE0000;">'.$f_data[0]['remarks_'].' Alert</h4>
										<div style="color:#000000;">
											<span style="font-weight:bold;">Company Name : </span><span>'.$company_name['company_name'].' ('.$company_name['city'].')</span><br/>
											<span style="font-weight:bold;">Contact Person : </span><span>'.$f_data[0]['contact_person'].'</span><br/>
											<span style="font-weight:bold;">Category : </span><span>'.$f_data[0]['category'].' No. ('.$f_data[0]['qt_number'].')</span><br/>
											<span style="font-weight:bold;">Aries Date : </span><span>'.$f_data[0]['main_date'].'</span><br/>
											'.$cl.'
											<span style="font-weight:bold;">Status : </span><span>'.$f_data[0]['remarks_'].'</span><br/>
											<span style="font-weight:bold;">Feedback : </span><span>'.$f_data[0]['feedback'].'</span>
										</div>
									</div>
								</div>
								</body>
								</html>';	
							$mail->Subject  = $e_data[0]['send_email_'].' '.$company_name['company_name'].' '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'];	
							
					}else{
						
						$mail->FromName = 'CRM Call From '.$f_data[0]['company_name'];
						$mail->WordWrap = 50;
						$mail->IsHTML(true);
						
						$msg = '<html>
								<head></head>
								<body>
								<div>
									<h3><font color="#228D00">As Per Our Telecon Discussion.</font>,</h3>
								</div>
								<div>
									<div style="color:#000000;">
										<h4><font style="color:#BE0000;">'.$f_data[0]['category'].' Information</h4>
										<div style="color:#000000;">
											<span style="font-weight:bold;">Company Name : </span><span>'.$company_name['company_name'].' ('.$company_name['city'].')</span><br/>
											<span style="font-weight:bold;">Contact Person : </span><span>'.$f_data[0]['contact_person'].'</span><br/>
											<span style="font-weight:bold;">Category : </span><span>'.$f_data[0]['category'].' No. ('.$f_data[0]['qt_number'].')</span><br/>
											<span style="font-weight:bold;">Aries Date : </span><span>'.$f_data[0]['main_date'].'</span><br/>
											<span style="font-weight:bold;">End Date : </span><span>'.$f_data[0]['remainder_date'].'</span><br/>
											<span style="font-weight:bold;">Status : </span><span>'.$f_data[0]['remarks_'].'</span><br/>
											<span style="font-weight:bold;">Feedback : </span><span>'.$f_data[0]['feedback'].'</span>
										</div>
									</div>
								</div>
								</body>
								</html>';		
						$mail->Subject  = $company_name['company_name'].' '.$f_data[0]['category'].' No. '.$f_data[0]['qt_number'].' For '.$f_data[0]['company_name'];
					}
							$mail->Body     = $msg;
							$mail->AddAddress($value);
							 if(!$mail->Send())
							    {
							    echo "Mailer Error: " . $mail->ErrorInfo;
							    $postData_ = array(
									'emails'=>'Error'
								);
							    }
							    else
							    {
									$postData_ = array(
										'emails'=>'sent'
									);
							    }
					

				}
			}

				$this->db->update('feedbacks', $postData_, "`f_b_id` = '{$id}' ");

	}
	function Get_Customer_Data($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM customer_details WHERE company_name LIKE "%'.$value.'%" LIMIT 0,20');
		foreach ($data as $key => $row) {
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
						'landmark'=>$row['landmark']

	                    );
		}

		echo json_encode($data_);
	}
function Get_Customer_($id,$select_type,$selCompany){
		$this->Quotation_Get_Cos($id,$select_type,$selCompany);
	}

	function Quotation_Get_Cos($id,$select_type,$selCompany){
$for = $this->company_get($selCompany);
		if($select_type == 'Quotation'){
			$quotation_tax_invoice_data = $this->db->select('SELECT `c_d_id`,`quotation_number`,`for` FROM `quotation_save` WHERE `quotation_number` = '.$id.' and `for` = '.$for.' ');
		}else if($select_type == 'Tax_Invoice'){
			$quotation_tax_invoice_data = $this->db->select('SELECT `c_d_id`,`invoice_number`, `for` FROM `save_invoice_bill_business_terms` WHERE `invoice_number`= '.$id.' OR num_form = '.$id.' and `for` = '.$for.'');
		}

		if(count($quotation_tax_invoice_data) == 0){

		}else{
			$data_ = array();
		foreach ($quotation_tax_invoice_data as $Quotation_tax_invoice_dataValue) {
			
			$data = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$Quotation_tax_invoice_dataValue['c_d_id'].' ');
			foreach ($data as $key => $row) {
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
							'landmark'=>$row['landmark']

		                    );
			}
		}
		echo json_encode($data_);


		}
	}

public function tax_alerts_send(){
$todaysDate = date("Y-m-d");
		$save_invoice_bill_business_terms = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE payment_type = "credit" AND emails = "" AND dalate_ = "0" AND DATE(credit_date) = "'.$todaysDate.'" LIMIT 1');
		if(count($save_invoice_bill_business_terms) == 0){

		}else{
		        $this->tax_alerts_send_remendar($save_invoice_bill_business_terms[0]['num_form'],$save_invoice_bill_business_terms[0]['for'],$save_invoice_bill_business_terms[0]['made_it']);
		}
	}

public function tax_alerts_send_remendar($number,$for,$made_by)
	{
$CName = $this->CompanyByIdGet($for);
		$f_data = $this->db->select('SELECT * FROM `save_invoice_bill_business_terms` WHERE `num_form` = '.$number.' AND `for` = '.$for.' ');
			if($made_by == 'admin@bheru.in'){
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "enquiry@deltongroup.in" ');	
		}else{
			$e_data = $this->db->select('SELECT * FROM employee_add WHERE login_email = "'.$made_by.'" ');
		}
		
		
		require './libs/PHPMailerAutoload.php';
		require './libs/class.smtp.php';
		require './libs/class.phpmailer.php';


			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "smtp.bizmail.yahoo.com";
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = $e_data[0]['send_email_'];
			$mail->Password = $e_data[0]['send_password_'];
			$mail->SetFrom($e_data[0]['send_email_']);
			$mail->FromName = 'Tax Invoice Payment Reminder Email';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);
			
				$msg = '<html>
						<head></head>
						<body>
						<div>
							<h3><font color="#228D00">Dear Pramod Tax Invoice Payment Reminder No. '.$f_data[0]['num_form'].' </font> By '.$CName.' ,</h3>
						</div>
						<div>
							<div style="color:#000000;">
								<h4><font style="color:#BE0000;">Payment Reminder Alert</h4>
							</div>
						</div>
						</body>
						</html>';			

			$mail->Subject  = 'Dear Pramod Tax Invoice Payment Reminder No. '.$f_data[0]['num_form'].'By '.$CName;
			$mail->Body     = $msg;
			$address 		= 'enquiry@deltongroup.in';

			$mail->AddAddress($address);

			 if(!$mail->Send())
			    {
			    echo "Mailer Error: " . $mail->ErrorInfo;
			    $postData_ = array(
					'emails'=>''
				);
			    }
			    else
			    {
					$postData_ = array(
						'emails'=>'sent'
					);
			    }

				$this->db->update('save_invoice_bill_business_terms', $postData_, "`s_i_b_b_t_id` = '{$f_data[0]['s_i_b_b_t_id']}' ");
	}

	public function cuntry_get($id){
		$data = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		return $data[0]['country_name'];
	}
public function company_get($name){

		$data = $this->db->select('SELECT * FROM company_details WHERE company_name = "'.$name.'" ');
		return $data[0]['c_d_id'];
	
	}
public function CompanyByIdGet($id){

		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = "'.$id.'" ');
		return $data[0]['company_name'];
	
	}
// /END //
}