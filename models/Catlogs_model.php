<?php

class Catlogs_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function Catlogs_Data(){
		//return $this->db->select('SELECT * FROM items');
		$Query = "SELECT * FROM catlog_send ORDER BY c_s_id DESC";
		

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
			$date_time = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"c_s_id":"'.$value['c_s_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$value['company_name'].'" , 
				"made_by":"'.$value['made_by'].'" , 
				"mobile_number":"'.$value['mobile_number'].'" , 
				"date_":"'.$date_time[0].'" , 
				"time_":"'.$date_time[1].'" , 
				"eamil_status":"'.$value['eamil_status'].'" 
			} ';
		}
			$json .= ']';
		
		echo $json;
	}


	function Files_Data_Insert($data){
		$this->db->insert('catlog_files',array(
			'catlog_name' => $data['File_Name']
		));
	}

function Catlogs_File_Data_delete($id)
{
	$this->db->query('DELETE FROM catlog_add WHERE catlog_id="'.$id.'"');


$json = '[';
		$json .= '{"catlog_id":"'.$id.'",';
		
			$json .= '"msg":"sucesss"}';
				$json .= ']';
		echo $json;

}
	function Catlogs_File_Data_Insert($data_){
		$this->db->insert('catlog_add',array(
			'catlog_id' 	=> $data_['id'],
			'catlog_name'	=> $data_['file_name'],
			'rand_code' 	=> $data_['rand_code']
		));

		$_data_ = $this->db->select('SELECT * FROM catlog_add WHERE rand_code = "'.$data_['rand_code'].'" ');
	
		$json = '[';
		$first = true;
		foreach ($_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"c_f_id":"'.$value['c_a_id'].'",';
			$json .= '"catlog_id":"'.$value['catlog_id'].'",';
			$json .= '"catlog_name":"'.$value['catlog_name'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function Search_Catlog_File_($value){
		$email_data_ = $this->db->select('SELECT * FROM catlog_files WHERE catlog_name LIKE "%'.$value.'%" LIMIT 0,20');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['catlog_name'].'",';
			$json .= '"label":"'.$value['catlog_name'].'",';
			$json .= '"c_f_id":"'.$value['c_f_id'].'",';
			$json .= '"catlog_name":"'.$value['catlog_name'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function Catlogs_Save($data){
		$rad_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = "'.$data['rad_code'].'" ');
		if(count($rad_code) == 0){
			$file_name = '';
		}else{
			$file_name = 'yes';
		}
		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
		
		$Land_Line = Session::get('Land_Line');
		
		
		if(Session::get('Email') == 'admin@bheru.in'){
			$Email = 'enquiry@deltongroup.in';
			$Em_Login = 'enquiry@deltongroup.in';
			$Em_Pass = 'Champa1hydraulics';
			$Em_Name = 'Pramod';
			$Signature = 'Pramod';
		}else{
			$Email = Session::get('Email');
			$Em_Login = Session::get('Em_Login');
			$Em_Pass = Session::get('Em_Pass');
			$Em_Name = Session::get('Em_Name');
			$Signature = Session::get('Signature');
		}

		$this->db->insert('catlog_send',array(
			'company_name' 			=> 	$data['Company_Name'],
			'customer_name'			=> 	$data['Customer_Name'],
			'area_location'			=> 	$data['Area_Location'],
			'department_name' 		=> 	$data['Department_Name'],
			'address'				=> 	$data['Address'],
			'mobile_number' 		=> 	$data['Mobile_Number'],
			'email' 				=> 	$data['Email'],
			'add_emails'			=> 	$file_name,
			'email_subject_text' 	=> 	$data['Email_Subject_Text'],
			'email_body_text' 		=> 	$data['Quotation_Start_Text'],
			'rand_code'				=> 	$data['rad_code'],
			'customer_details_id' 	=> 	$data['c_d_id'],
			'date_'					=>	$date_,
			'date_time'				=>	$o_t_d,
			'made_by'				=>	$Email,
			'user_name'				=>	$Em_Login,
			'pass'					=>	$Em_Pass,
			'eamil_status'			=>	'pending'
		));

		/*require './libs/PHPMailerAutoload.php';
		require './libs/class.smtp.php';
		require './libs/class.phpmailer.php';

		$mail = new PHPMailer(); // create a new object
		$mail->IsSMTP(); // enable SMTP
		//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
		$mail->SMTPAuth = true; // authentication enabled
		$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
		$mail->Host = "smtp.mail.yahoo.com";

		
		$mail->Port =  465; // or 587;
		$mail->IsHTML(true);
		$mail->Username = $Em_Login;
		$mail->Password = $Em_Pass;
		$mail->SetFrom($Email);

		$mail->FromName = $Em_Name.' Delton Pneumatics';
		
		$mail->WordWrap = 50;
		$mail->IsHTML(true);
		
			$msg = '<html>
					<head></head>
					<body>
					<div>
						'.$data['Quotation_Start_Text'].'	
					</div>
					<div>
						<h3>Thanks & Regards,</h3>
						<div style="color:#8D8686;">
							<h4><font color="#BE0000">'.$Signature.'</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
							<div id="adders_text_">
								Old #42, New # 85, Armenian Street,<br/>
								(Opp Syndicate Bank) Parrys , Chennai-600001.<br/>
								Tel : '.$Land_Line.'
							</div>
						</div>
							<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
							<div>Email id :- '.$Em_Login.' / enquiry@deltongroup.in</div>
					</div>
					</body>
					</html>';			

		$mail->Subject  = $data['Email_Subject_Text'];
		$mail->Body     = $msg;
		$address 		= $data['Email'];
		$address='sourav.digic@gmail.com';
		if($file_name == ''){
			$mail->AddAddress($address);
		}else{
			$mail->AddAddress($address);
			$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$data['rad_code']));
			foreach ($rand_code as $values) {
				$mail->AddAddress($values['emails']);	
			}
		}

		$catlog_add = $this->db->select('SELECT * FROM catlog_add WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$data['rad_code']));
		foreach ($catlog_add as $value_a) {

			//echo $_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['catlog_name'];
			//$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['catlog_name']);	
		}*/


require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';

				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com";
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
				/*$mail->Username = '⁠deltonaircontrol@gmail.com';
				$mail->Password = 'DACSAPNA12';
				$mail->SetFrom('info@deltonaircontrol.com');*/

				$mail->Username = $Em_Login;
		$mail->Password = $Em_Pass;
		$mail->SetFrom($Email);
				$mail->FromName = 'Delton Pneumatic';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
					<head></head>
					<body>
					<div>
						'.$data['Quotation_Start_Text'].'	
					</div>
					<div>
						<h3>Thanks & Regards,</h3>
						<div style="color:#8D8686;">
							<h4><font color="#BE0000">'.$Signature.'</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
							<div id="adders_text_">
								Old #42, New # 85, Armenian Street,<br/>
								(Opp Syndicate Bank) Parrys , Chennai-600001.<br/>
								Tel : '.$Land_Line.'
							</div>
						</div>
							<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
							<div>Email id :- '.$Em_Login.' / enquiry@deltongroup.in</div>
					</div>
					</body>
					</html>';			

				$mail->Subject  = $data['Email_Subject_Text'];
				$mail->Body     = $msg;
				$address 		= 'sourav.digic@gmail.com';
				$address 		= $data['Email'];
				
				if($file_name == ''){
			$mail->AddAddress($address);
		}else{
			$mail->AddAddress($address);
			$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$data['rad_code']));
			foreach ($rand_code as $values) {
				$mail->AddAddress($values['emails']);	
			}
		}


                 
			$mail->AddAddress('sourav.digic@gmail.com');
				
				
$catlog_add = $this->db->select('SELECT * FROM catlog_add WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$data['rad_code']));
		foreach ($catlog_add as $value_a) {

			//echo $_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['catlog_name'];
			$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['catlog_name']);	
		}


		if(!$mail->Send())
	    {
		    echo "Mailer Error: " . $mail->ErrorInfo;
		    $postData_ = array(
				'eamil_status'=>'Error'
			);
			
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
				'eamil_status'=>'Success'
			);
	    }

		$this->db->update('catlog_send', $postData_, "`rand_code` = '{$data['rad_code']}' ");
		
		Session::set('Success','Catlog Sent Successfully..');
		header('Location:'.URL.'Catlogs');
		exit();
	}
// /END //
}