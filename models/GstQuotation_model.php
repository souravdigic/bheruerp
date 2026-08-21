<?php

class GstQuotation_Model extends Model {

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

	function saveAttachmentFile($NewImageName,$NewImageNameActual,$rad_code)
{
	$id=$this->db->insert("attachment_uploads",array("file_name"=>$NewImageName,"actual_file_name"=>$NewImageNameActual,"rad_code"=>$rad_code));
	return $id;
}

function delete_attachment_file($id)
{
  $files=$this->db->select("select * from attachment_uploads where id='$id'");
  if(count($files)>0)
  {
   $file_name=$files[0]['actual_file_name'];
  
   if(file_exists($_SERVER['DOCUMENT_ROOT']."/bheruerp/attachment_uploads/".$file_name))
   {
   	 //echo $_SERVER['DOCUMENT_ROOT']."/bheruerp/attachment_uploads/".$file_name;exit;
    unlink($_SERVER['DOCUMENT_ROOT']."/bheruerp/attachment_uploads/".$file_name);
   }
   $this->db->query("delete from attachment_uploads where id='$id'");
  }
}

	function cleans($string) {
   //$string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

	public function Proforma_Max_Valus($For){
		
		if($For == ''){
			$count_sql="SELECT * FROM `gst_proforma` where gst_proforma_id>0 AND gst_proforma_id!=0 AND gst_proforma_id!=0";
			
			$sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `gst_proforma` where gst_proforma_id>0 AND gst_proforma_id!=0 AND gst_proforma_id!=0";
			
		}else{
			
			$count_sql="SELECT * FROM `gst_proforma` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  gst_proforma_id>0 AND gst_proforma_id!=0 AND gst_proforma_id!=0";
			$sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `gst_proforma` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  gst_proforma_id>0 AND gst_proforma_id!=0 AND gst_proforma_id!=0";
		
			
		}
		//echo $sql;die();
		$count=$this->db->select($count_sql);
             $dat = $this->db->select($sql);

if(count($count)==0)
{
return 0;
}
else
{
			return $dat[0]['MAX_VALUE'];
		}

	}

	function qt_to_proforma($id)
	{
		$quotation_data_=$this->db->select("select * from gst_quotation where gst_quotation_id='".$id."'");
		$quotation_data=$quotation_data_[0];

		$rand_code=rand(9000,99986789);
$Bill_Number=$this->Proforma_Max_Valus($quotation_data['for'])+1;

$rand_code_=$quotation_data['rand_code'];
unset($quotation_data['quotation_number']);
$quotation_data['rand_code']=$rand_code;
$quotation_data['proforma_start_text']=$quotation_data['quotation_start_text'];

unset($quotation_data['quotation_start_text']);
unset($quotation_data['next_quotation_date']);
//unset($quotation_data['email_subject_text']);
unset($quotation_data['gst_quotation_id']);

$invoice_data=$quotation_data;
$invoice_data['proforma_number']=$Bill_Number;
$invoice_data['num_form']=$Bill_Number;
//print_r($invoice_data);exit;
$arr=$invoice_data;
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
		
		
		$sql = "insert into `gst_proforma`(".$val1.")VALUES(".$val2.") ";
		
		//echo $sql;exit;

$this->db->insert("gst_proforma",$invoice_data);
$proforma_id=$this->db->lastInsertId();
$add_items_manages=$this->db->select("select * from add_items_manage where rad_code='".$rand_code_."'");
foreach($add_items_manages as $add_items_manage)
{
	 unset($add_items_manage['a_i_m_id']);
$add_items_manage['rad_code']=$rand_code;
//print_r($add_items_manage);
//echo '<br/>';
$this->db->insert('add_items_manage',$add_items_manage);
}


$quotation_mails=$this->db->select("select * from gst_quotation_mails where quotation_id='$id'");
foreach($quotation_mails as $q_m)
{
$proforma_mail=array();
$proforma_mail['proforma_id']=$proforma_id;
$proforma_mail['email']=$q_m['email'];
$proforma_mail['send_status']="0";
$proforma_mail['del_status']="0";
$proforma_mail['c_m_e_id']=$q_m['c_m_e_id'];
$this->db->insert('gst_proforma_mails',$proforma_mail);
}



Session::set('Success' ,'Proforma Successfully Created');
		header('Location:'.URL.'GstProforma');

	}

	public function Invoice_Max_Valus($For){
		
		if($For == ''){
			$count_sql="SELECT * FROM `save_invoice_bill_business_terms` where s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
			
			$sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `save_invoice_bill_business_terms` where s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
			
		}else{
			
			$count_sql="SELECT * FROM `save_invoice_bill_business_terms` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
			$sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `save_invoice_bill_business_terms` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
		
			
		}
		//echo $sql;die();
		$count=$this->db->select($count_sql);
             $dat = $this->db->select($sql);

if(count($count)==0)
{
return 0;
}
else
{
			return $dat[0]['MAX_VALUE'];
		}

	}

	function qt_to_inv($id)
	{
		$quotation_data_=$this->db->select("select * from gst_quotation where gst_quotation_id='".$id."'");
		$quotation_data=$quotation_data_[0];

		$rand_code=rand(9000,99986789);
$Bill_Number=$this->Invoice_Max_Valus($quotation_data['for'])+1;

$rand_code_=$quotation_data['rand_code'];
unset($quotation_data['quotation_number']);
$quotation_data['rand_code']=$rand_code;
unset($quotation_data['quotation_start_text']);
unset($quotation_data['email_subject_text']);
unset($quotation_data['gst_quotation_id']);
unset($quotation_data['next_quotation_date']);

unset($quotation_data['sez_zone']);
unset($quotation_data['mepz_zone']);
unset($quotation_data['green_card']);
unset($quotation_data['validity']);
unset($quotation_data['del_period']);

$invoice_data=$quotation_data;
$invoice_data['invoice_number']=$Bill_Number;
$invoice_data['num_form']=$Bill_Number;
//print_r($invoice_data);exit;


$arr=$invoice_data;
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
		
		
		$sql = "insert into `save_invoice_bill_business_terms`(".$val1.")VALUES(".$val2.") ";
		
		//echo $sql;exit;
$this->db->insert("save_invoice_bill_business_terms",$invoice_data);

$add_items_manages=$this->db->select("select * from add_items_manage where rad_code='".$rand_code_."'");
foreach($add_items_manages as $add_items_manage)
{
	 unset($add_items_manage['a_i_m_id']);
$add_items_manage['rad_code']=$rand_code;
//print_r($add_items_manage);
//echo '<br/>';
$this->db->insert('add_items_manage',$add_items_manage);
}

Session::set('Success' ,'Invoive Successfully Created');
		header('Location:'.URL.'GstSales');

	}

	function qt_to_proforma_old($id)
	{
		$quotation_data_=$this->db->select("select * from gst_quotation where gst_quotation_id='".$id."'");
		$quotation_data=$quotation_data_[0];

		$rand_code=rand(9000,99986789);
$Bill_Number=$this->Invoice_Max_Valus($quotation_data['for'])+1;

$rand_code_=$quotation_data['rand_code'];
unset($quotation_data['quotation_number']);
$quotation_data['rand_code']=$rand_code;
$quotation_data['proforma_start_text']=$quotation_data['quotation_start_text'];

unset($quotation_data['quotation_start_text']);
//unset($quotation_data['email_subject_text']);
unset($quotation_data['gst_quotation_id']);

$invoice_data=$quotation_data;
$invoice_data['proforma_number']=$Bill_Number;
$invoice_data['num_form']=$Bill_Number;
//print_r($invoice_data);exit;
$this->db->insert("gst_proforma",$invoice_data);

$add_items_manages=$this->db->select("select * from add_items_manage where rad_code='".$rand_code_."'");
foreach($add_items_manages as $add_items_manage)
{
	 unset($add_items_manage['a_i_m_id']);
$add_items_manage['rad_code']=$rand_code;
//print_r($add_items_manage);
//echo '<br/>';
$this->db->insert('add_items_manage',$add_items_manage);
}

Session::set('Success' ,'Proforma Successfully Created');
		header('Location:'.URL.'GstProforma');

	}

	function Quotation_Sent_without_dis($quotation_id,$quotation_email_id,$email)
	{
$pdf=$this->Quotation_without_dis_Print($quotation_id,true);

	
		$dataabc = array();
		
		$dataabc['send_status'] = '1';
    	
		$this->db->update('gst_quotation_mails', $dataabc, "`id` = '".$quotation_email_id."'");

		$gst_quotation_mail_data=$this->db->SELECT("select * from gst_quotation_mails where id='".$quotation_email_id."'");
		$email_to_be_sent=$gst_quotation_mail_data[0]['email'];
		$c_m_e_id=$gst_quotation_mail_data[0]['c_m_e_id'];
		$customer_data=$this->db->SELECT("select * from `customer_multiple_emails`where c_m_e_id='".$c_m_e_id."'");
		$quotation_data=$this->db->SELECT("select * from `gst_quotation` where gst_quotation_id='".$quotation_id."'");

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
				$mail->Username = 'info@bheruindustrialsuppliers.com';
				$mail->Password = 'cloplusdeepak';

				//$mail->Username = 'deltonaircontrol@gmail.com';
				//$mail->Password = 'DACSAPNA12';

				$mail->SetFrom('info@bheruindustrialsuppliers.com');
				$mail->FromName = 'BHERU INDUSTRIALS SUPPLIERS';
				//exit;
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$customer_data[0]['mr_ms'].'. '.$customer_data[0]['customer_name'].'</font>,</h3>
								'.$quotation_data[0]['quotation_start_text'].'	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000"></font> | <font color="#f5821f">Bheru</font> <font color="#555555">Industrials Suppliers</font></h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,<br/>96&104,Nungambakkam High Road,Chennai-600034
									</div>
								</div>
									<div>Web Site :- sales@bheruindustrialsuppliers.com</div>
									<div>Email id :-  www.bheruindustrialsuppliers.com</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = $quotation_data[0]['email_subject_text'];
				$mail->Body     = $msg;
				$address 		= $email_to_be_sent;
				
		
				//echo $address;exit;
					$mail->AddAddress($address);
                 $mail->AddAddress('info@bheruindustrialsuppliers.com');
				 $mail->AddAddress('sales@bheruindustrialsuppliers.com');

				$quotation = 'Q'.$quotation_data[0]['num_form'].'BHERU '.$quotation_data[0]['quotation_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf, $quotation, 'base64', 'application/pdf');

                //$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/bheruerp/attachment_uploads/excel/OUR-TEAM.xlsx');	
            $catlog_add = $this->db->select('SELECT * FROM attachment_uploads WHERE rad_code = :Rad_Code',array(':Rad_Code'=>$quotation_data[0]['rand_code']));
		foreach ($catlog_add as $value_a) {

			//echo $_SERVER['DOCUMENT_ROOT'].'/bheruerp/uploads/'.$value_a['catlog_name'];
			$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/bheruerp/attachment_uploads/'.$value_a['actual_file_name']);	
		}
			//exit;	

				 if(!$mail->Send())
				    {
					  // $this->EmailSendByGmailWithOutDis($pdf_,$qt_data,$qt_data_,$ids);
				    	Session::set('Failed','Quotation Sent failed..');
				    }
				    else
				    {
				$this->add_user_activity('Quotation',' A Quotation with No '.$quotation_data[0]['num_form'].' is Sent to mail address '.$address);
						Session::set('Success','Quotation Sent Successfully..');
				    }

				
					
					header('Location:'.URL.'GstQuotation');
					exit();


	}
	function Quotation_Sent_with_dis($quotation_id,$quotation_email_id,$email)
	{
$pdf=$this->Quotation_with_dis_Print($quotation_id,true);
$dataabc = array();
		
		$dataabc['send_status'] = '1';
    	
		$this->db->update('gst_quotation_mails', $dataabc, "`id` = '".$quotation_email_id."'");

		$gst_quotation_mail_data=$this->db->SELECT("select * from gst_quotation_mails where id='".$quotation_email_id."'");

		
		$email_to_be_sent=$gst_quotation_mail_data[0]['email'];
		$c_m_e_id=$gst_quotation_mail_data[0]['c_m_e_id'];
		$customer_data=$this->db->SELECT("select * from `customer_multiple_emails` where c_m_e_id='".$c_m_e_id."'");
		$quotation_data=$this->db->SELECT("select * from `gst_quotation` where gst_quotation_id='".$quotation_id."'");
		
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
					$mail->Username = 'info@bheruindustrialsuppliers.com';
				$mail->Password = 'cloplusdeepak';

				//$mail->Username = 'deltonaircontrol@gmail.com';
				//$mail->Password = 'DACSAPNA12';

				$mail->SetFrom('info@bheruindustrialsuppliers.com');
				$mail->FromName = 'BHERU INDUSTRIALS SUPPLIERS';
				//exit;
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$customer_data[0]['mr_ms'].'. '.$customer_data[0]['customer_name'].'</font>,</h3>
								'.$quotation_data[0]['quotation_start_text'].'	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000"></font> | <font color="#f5821f">Bheru</font> <font color="#555555">Industrials Suppliers</font></h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,<br/>96&104,Nungambakkam High Road,Chennai-600034
									</div>
								</div>
									<div>Web Site :- sales@bheruindustrialsuppliers.com</div>
                                    <div>Email id :-  www.bheruindustrialsuppliers.com</div>
							</div>
							</body>
							</html>';				

				$mail->Subject  = $quotation_data[0]['email_subject_text'];
				//echo $quotation_data[0]['email_subject_text'];exit;
				$mail->Body     = $msg;
				$address 		= $email_to_be_sent;

				
				
					$mail->AddAddress($address);
					    $mail->AddAddress('info@bheruindustrialsuppliers.com');
				 $mail->AddAddress('sales@bheruindustrialsuppliers.com');

				//$mail->AddCC('deltonaircontrol@gmail.com', 'Pramod');

				$quotation = 'Q'.$quotation_data[0]['num_form'].' BHERU '.$quotation_data[0]['quotation_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf, $quotation, 'base64', 'application/pdf');

            //$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/bheruerp/attachment_uploads/excel/OUR-TEAM.xlsx');	
            $catlog_add = $this->db->select('SELECT * FROM attachment_uploads WHERE rad_code = :Rad_Code',array(':Rad_Code'=>$quotation_data[0]['rand_code']));
		foreach ($catlog_add as $value_a) {

			//echo $_SERVER['DOCUMENT_ROOT'].'/bheruerp/uploads/'.$value_a['catlog_name'];
			$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/bheruerp/attachment_uploads/'.$value_a['actual_file_name']);	
		}

				

				 if(!$mail->Send())
				    {
					  // $this->EmailSendByGmailWithOutDis($pdf_,$qt_data,$qt_data_,$ids);
				    	Session::set('Failed','Quotation Sent failed..');
				    	
				    }
				    else
				    {
				$this->add_user_activity('Quotation',' A Quotation with No '.$quotation_data[0]['num_form'].' is Sent to mail address '.$address);
						Session::set('Success','Quotation Sent Successfully..');
					
				    }

			
					//exit;
					header('Location:'.URL.'GstQuotation');
					exit();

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

function Customer_Details_Get_Unit_Wise($c_d_id){
		$json = '[';
		$first = true;
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$c_d_id.' ');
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
		echo $json;

	}
function country_get($id){
		$country = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		if(count($country) == 0){
			return 'no'; 
		}else{
			return $country[0]['country_name'];
		}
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
					$query .= " qs.`num_form` LIKE '%".$data[$keyx]."%' AND ";	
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
				$qt_data = $this->db->select('SELECT * FROM `gst_quotation` qs ,`customer_details` cd WHERE qs.`c_d_id` = cd.`c_d_id` AND '.$query.' ORDER BY qs.gst_quotation_id DESC ');		
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
					$for_get = 'BHERU';
					/*if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					else if($_for_get == 'Delton Automation System'){
						$for_get = 'DAS';
					}*/
				

				$date_time_ = str_replace('_',' ',$value['date_and_time']);
			///echo $date_time_;exit;
			$date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

			$date_time_ = explode(' ', $date_time_);

					if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}
					
							$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$value['c_d_id']."'");
			
			
	
			
			
			$dataxy = $this->db->SELECT("select * from `gst_quotation_mails` WHERE `quotation_id` = '".$value['gst_quotation_id']."' and `del_status` = '0'");
			
			
					
					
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
				
				
				array_push($arr,$key1['email']."|||".$key1['id']);
				
			}
		

			$count = count($arr);	


					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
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
					$json .= '"quotation_number":"'.$value['num_form'].'"}';
				}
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
					$query .= " qs.`num_form` LIKE '%".$data[$keyx]."%' AND ";	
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
			
            //echo 'SELECT * FROM `quotation_save` qs ,`customer_details` cd WHERE qs.`c_d_id` = cd.`c_d_id` AND '.$query.' ';
            //die(); 			
			$qt_data = $this->db->select('SELECT * FROM `gst_quotation` qs ,`customer_details` cd WHERE qs.`c_d_id` = cd.`c_d_id` AND '.$query.' ORDER BY qs.gst_quotation_id DESC');		
			
				$json = '[';
				$first = true;
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
					$for_get = 'BHERU';
					/*if($_for_get == 'DELTON PNEUMATICS'){
						$for_get = 'DP';
					}else if($_for_get == 'Delton Air Control'){
						$for_get = 'DAC';
					}
					else
					{
						$for_get='DAS';
					}*/
					$date_time_ = str_replace('_',' ',$value['date_and_time']);
			///echo $date_time_;exit;
			$date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

			$date_time_ = explode(' ', $date_time_);
					$follow_up = '0';
					/*if($value['follow_up'] == ''){
						$follow_up = '0';
					}else{
						$follow_up = $value['follow_up'];
					}*/
					
					
						$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$value['c_d_id']."'");
			
			
	
			
			
			$dataxy = $this->db->SELECT("select * from `gst_quotation_mails` WHERE `quotation_id` = '".$value['gst_quotation_id']."' and `del_status` = '0'");
			
					
					if(!empty($company_name['company_name'])){
						$company_name_ = $company_name['company_name'];
					}else{
						$company_name_ = 'N/A';
					}
					
								$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key1)
			{
				
				
				array_push($arr,$key1['email']."|||".$key1['id']);
				
			}
		

			$count = count($arr);	


					
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
					$json .= '"company_name":"'.$this->StrReplace($company_name_).'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$for_get.'", ';
					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"Email_Status":"0", ';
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
					$json .= '"print_root":"0", ';
					$json .= '"quotation_number":"'.$value['num_form'].'"}';
					
				}

				$json .= ']';
				echo $json;
		}
	}


	function get_max_Quotation_number_by_company($id)
	{
		$max=$this->Quotation_Max_Valus($id);
		$max=$max+1;
	echo $max;
	}
	public function getStates()
	{
$states=array("ANDAMAN AND NICOBAR ISLANDS"=>"35","ANDHRA PRADESH"=>"37","ARUNACHAL PRADESH"=>"12","ASSAM"=>"18","BIHAR"=>"10",
			"CHANDIGARH"=>"04","CHHATTISGARH"=>"22","DADRA AND NAGARHAVELI"=>"26","DAMAN AND DIU"=>"25","DELHI"=>"07","GOA"=>"30","GUJARAT"=>"24","HARYANA"=>"06","HIMACHAL PRADESH"=>"02","JAMMU AND KASHMIR"=>"01","JHARKHAND"=>"20","KARNATAKA"=>"29","KERALA"=>"32","LAKSHADWEEP"=>"31","MADHYA PRADESH"=>"21","MAHARASHTRA"=>"27","MANIPUR"=>"14","MEGHALAYA"=>"17","MIZORAM"=>"15","NAGALAND"=>"13","ODISHA"=>"21","PUDUCHERRY"=>"34","PUNJAB"=>"03","RAJASTHAN"=>"08","SIKKIM"=>"11","TAMILNADU"=>"33","TELENGANA"=>"36","TRIPURA"=>"16","UTTAR PRADESH"=>"09","UTTARAKHAND"=>"05","WEST BENGAL"=>"19","OTHERS"=>"97");
return $states;

	}

	public function getStateCode($state)
	{
		$codes=array("ANDAMANANDNICOBARISLANDS"=>"35","ANDHRAPRADESH"=>"37","ARUNACHALPRADESH"=>"12","ASSAM"=>"18","BIHAR"=>"10",
			"CHANDIGARH"=>"04","CHHATTISGARH"=>"22","DADRAANDNAGARHAVELI"=>"26","DAMANANDDIU"=>"25","DELHI"=>"07","GOA"=>"30","GUJARAT"=>"24","HARYANA"=>"06","HIMACHALPRADESH"=>"02","JAMMUANDKASHMIR"=>"01","JHARKHAND"=>"20","KARNATAKA"=>"29","KERALA"=>"32","LAKSHADWEEP"=>"31","MADHYAPRADESH"=>"21","MAHARASHTRA"=>"27","MANIPUR"=>"14","MEGHALAYA"=>"17","MIZORAM"=>"15","NAGALAND"=>"13","ODISHA"=>"21","PUDUCHERRY"=>"34","PUNJAB"=>"03","RAJASTHAN"=>"08","SIKKIM"=>"11","TAMILNADU"=>"33","TELENGANA"=>"36","TRIPURA"=>"16","UTTARPRADESH"=>"09","UTTARAKHAND"=>"05","WESTBENGAL"=>"19","OTHERTERRITORY"=>"97","OTHERS"=>"97");
		$statename=strtoupper((str_replace(" ", "", trim($state))));
			if(array_key_exists($statename, $codes))
			{
              $code=$codes[$statename];
			}
			else
			{
				$code='97';
			}
			return $code;
	}

	public function add_items_data_update_gst($data){
		/*$postData = array(
			    'item_name'=>$data['item_name'],
			    'qty'=>$data['qty'],
			    'rate'=>$data['rate'],
			    'description'=>$data['description'],
			    'del_period'=>$data['del_period'],
			    'total'=>$data['total'],
			    'dis'=>$data['dis'],
			    'dis_price'=>$data['dis_price'],
			    'with_dis'=>$data['with_dis']
			);	*/
			//print_r($_GET);exit;
			if(isset($_GET['Part_no']))
			{
            $Part_no=$_GET['Part_no'];
			}
			else
				{
					$Part_no='';
				}

				if(isset($_GET['Del_period']))
			{
            $del_period=$_GET['Del_period'];
			}
			else
				{
					$del_period='';
				}
          //$description=mb_convert_encoding($data['Description'],"UTF-8");

          $description=$data['Description'];
			$postData=array(
					
					'item_name'		=>$data['Item_Name'],
					'qty'			=>$data['Qty'],
					'rate'			=>$data['Rate'],
					'description'	=>$description,
					
					'total'			=>$data['Total'],
					'rad_code'		=>$data['rad_code'],
					'dis'			=>$data['Discount'],
					
					'irate'			=>$data['iRate'],
					'iamount'			=>$data['iAmount'],

					'srate'			=>$data['sRate'],
					'samount'			=>$data['sAmount'],

					'crate'			=>$data['cRate'],
					'camount'			=>$data['cAmount'],
					'gross'			=>$data['Gross'],
					'unit'          =>$data['Unit'],
					'hsn'=>$data['HSN'],
					'total_amount'=>$data['Total_amount'],
					'part_no'=>$Part_no,
					'del_period'=>$del_period
					
				);
			//print_r($postData);exit;
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$data['Item_Main_Id']}' ");


			 $quotation_info=$this->db->select("select rad_code from add_items_manage where a_i_m_id='".$data['Item_Main_Id']."'");
                if(count($quotation_info)>0)
                {
               $quotation_info=$this->db->select("select num_form from gst_quotation where rand_code='".$quotation_info[0]['rad_code']."'");
               if(count($quotation_info)>0)
               {
                 $this->add_user_activity('Quotation','An Item '.$data['Item_Name'].' in Quotation No '.$quotation_info[0]['num_form'].' has been updated'); 
               }
                }
	}

	public function add_items_data_save_gst($data){
		/*$count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rand_code = "'.$data['rand_code'].'" ');
		
		if(count($count_val) == 0){
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$data['item_id'],
					'item_name'		=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'			=>$data['total'],
					'rand_code'		=>$data['rand_code'],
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
					'rand_code'		=>$data['rand_code']
			);	
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$count_val[0]['a_i_m_id']}' ");
			
		}*/
			if(isset($_GET['Part_no']))
			{
            $Part_no=$_GET['Part_no'];
			}
			else
				{
					$Part_no='';
				}

				if(isset($_GET['Del_period']))
			{
            $del_period=$_GET['Del_period'];
			}
			else
				{
					$del_period='';
				}
				//$description=mb_convert_encoding($data['Description'],"UTF-8");
				$description=$data['Description'];
		$this->db->insert('add_items_manage',array(
					
					'item_name'		=>$data['Item_name'],
					'qty'			=>$data['Qty'],
					'rate'			=>$data['Rate'],
					'description'	=>$description,
					
					'total'			=>$data['Total'],
					'rad_code'		=>$data['rad_code'],
					'dis'			=>$data['Discount'],
					
					'irate'			=>$data['iRate'],
					'iamount'			=>$data['iAmount'],

					'srate'			=>$data['sRate'],
					'samount'			=>$data['sAmount'],

					'crate'			=>$data['cRate'],
					'camount'			=>$data['cAmount'],
					'gross'			=>$data['Gross'],
					'item_id'       =>$data['item_id'],
					'unit'          =>$data['Unit'],
					'hsn'=>$data['HSN'],
					'total_amount'=>$data['Total_amount'],
					'part_no'=>$Part_no,
					'del_period'=>$del_period
				));


		 $quotation_info=$this->db->select("select num_form from gst_quotation where rand_code='".$data['rad_code']."'");
               if(count($quotation_info)>0)
               {
                 $this->add_user_activity('Quotation','An Item '.$data['Item_Name'].' in Quotation No '.$quotation_info[0]['num_form'].' has been Inserted'); 
               }
			

	}

	function Quotation_to_dc($id)
   {
	$Quotation=$this->db->select('SELECT * FROM gst_quotation where gst_quotation_id='.$id.'');
	$Quotation_rade_code=$Quotation[0]['rand_code'];

	$Quotation_c_d_id=$Quotation[0]['c_d_id'];

	$Quotation_date_and_time=$Quotation[0]['date_and_time'];

	$Quotation_date_dis=$Quotation[0]['date_dis'];

	$items=$this->db->select('SELECT * from add_items_manage where rand_code='.$Quotation_rade_code.'');
$customer=$this->db->select('SELECT * from customer_details where c_d_id='.$Quotation_c_d_id.'');
$customer_code=$customer[0]['customer_code'];
	$mails=$this->db->select('SELECT * from customer_multiple_emails where customer_code='.$customer_code.' ');
$dc_rad=rand(0,91020999);


/*print_r($Quotation);
echo "<br>";echo "<br>";echo "<br>";echo "<br>";
print_r($items);
echo "<br>";echo "<br>";echo "<br>";echo "<br>";
print_r($mails);


echo "<br>";echo "<br>";echo "<br>";echo "<br>";
echo $dc_rad;exit;*/

$dc_add=array();

$dc_add['date_']=$Quotation_date_and_time;
$dc_add['rdate_']=$Quotation_date_dis;
$dc_add['rdatetime']=str_replace("_"," ",$Quotation_date_dis);
$dc_add['customer_id']=$Quotation_c_d_id;
$dc_add['made_by']=Session::get('Email');
$dc_add['rand_code']=$dc_rad;
$dc_add['for']=$Quotation[0]['for'];

$this->db->insert('dc',$dc_add);
$dc_id=$this->db->lastInsertId();

foreach($items as $item)
{
	$dc_items=array();
$dc_items['item_name']=$item['item_name'];
$dc_items['item_desc']=$item['description'];
$dc_items['qty']=$item['qty'];
$dc_items['rand_code']=$dc_rad;

$this->db->insert('dc_items',$dc_items);
}




foreach($mails as $mail)
{
	$dc_mails=array();
	$dc_mails['dc_id']=$dc_id;
	$dc_mails['customer_email_id']=$mail['c_m_e_id'];
	$dc_mails['del_status']=0;
	$dc_mails['send_status']=0;
	$this->db->insert('dc_mails',$dc_mails);

}


header("Location:".URL."Dc");

   }

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="9"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	
	public function add_items_data_save($data){
		$count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rand_code = "'.$data['rand_code'].'" ');
		
		if(count($count_val) == 0){
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$data['item_id'],
					'item_name'		=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'			=>$data['total'],
					'rand_code'		=>$data['rand_code'],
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
					'rand_code'		=>$data['rand_code']
			);	
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$count_val[0]['a_i_m_id']}' ");
			
		}

	}
	
	
	public function Get_Customer($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM customer_details WHERE company_name LIKE "%'.$value.'%" OR mobile_number LIKE "%'.$value.'%" LIMIT 10');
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

	
	public function Get_Item_Info($value){
		
		$sql = 'SELECT DISTINCT(`item_name`),`item_description`,`price` FROM `items` WHERE `item_name` LIKE "%'.$value.'%" LIMIT 0,10';
		
		
		$email_data_ = $this->db->select($sql);
	     		
		
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$this->clean($value['item_name']).'",';
			$json .= '"label":"'.$this->clean($value['item_name']).' ('.$this->clean($value['item_description']).')",';
			$json .= '"item_name":"'.$this->clean($value['item_name']).'",';
			$json .= '"item_description":"'.$this->clean($value['item_description']).'",';
			$json .= '"price":"'.$value['price'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}
	
	function clean($string) {
		$string = str_replace('/', ' bar ', $string); // Replaces all spaces with hyphens.
		$string = str_replace('#', 'yash', $string); // Replaces all spaces with hyphens.
		$string_val = preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
		$string_val_y = str_replace('yash', '#', $string_val); // Replaces all spaces with hyphens.
		$string_val_ = str_replace(' bar ', '/', $string_val_y); // Replaces all spaces with hyphens.
		return trim($string_val_);
	}
	

	function Bill_Test()
	{
		$data = $this->db->select('SELECT * FROM `gst_quotation` WHERE `ond_or_new` = "New" ');
		foreach ($data as $value) {
			//echo $value['gst_quotation_id'].' :- '.$value['ond_or_new'].' :- '.$value['num_form'].'<br/>';
			$postData = array(
						'Quotation_number'=>$value['num_form'],
						'ond_or_new' => 'Old No :-'.$value['num_form']
						);
			$this->db->update('gst_quotation', $postData, "`gst_quotation_id` = '{$value['gst_quotation_id']}' ");

		}
	}

	function invice_get_data_all($Name_Mobile,$Quotation_No){
		
		if($Name_Mobile == ''){
			$no=1;
			$data = array();
			$Query = 'SELECT * FROM gst_quotation WHERE (Quotation_number = '.$Quotation_No.' OR num_form = '.$Quotation_No.') AND tax_type="1" ';
			$sth = $this->db->prepare($Query);
			$sth->execute();				
			$data = $sth->fetchAll();
			$json = '[';
			$first = true;
			foreach ($data as $value) {
				if($value['payment_status']=='')
				{
$value['payment_status']='no';
				}
				$company_name = $this->company_name_get($value['c_d_id']);
				$_for_get = $this->_for_get($value['for']);
				$date_time_ = explode('_', $value['date_and_time']);
					if (!$first) { $json .=  ','; } else { $first = false; }
					if($_for_get == 'Delton Air Control'){
						$_for_get_ = 'DAC';
					}elseif($_for_get == 'DELTON PNEUMATICS'){
						$_for_get_ = 'DP';
					}
					elseif($_for_get == 'Delton Automation System'){
						$_for_get_ = 'DAS';
					}
					else
					{
						$_for_get_='BHERU';
					}
					$json .= '{ 
						"gst_quotation_id":"'.$value['gst_quotation_id'].'" , 
						"company_name":"'.$company_name['company_name'].'" , 
						"date_":"'.$date_time_[0].'" , 
						"time_":"'.$date_time_[1].'" , 
						"for_":"'.$_for_get_.'" , 
						"rand_code":"'.$value['rand_code'].'" , 
						"made_it":"'.$value['made_it'].'" ,
						"Quotation_number":"'.$value['num_form'].'",
						"old_or_new":"'.$value['ond_or_new'].'",
						"on_or_off":"'.$value['on_or_off'].'",
		                "delete_":"'.$value['dalate_'].'",
		                "payment_status":"'.$value['payment_status'].'",
						"on_off_code":"'.$value['on_off_code'].'"
					} ';
				}

				$json .= ']';
			
			echo $json;
		}elseif($Quotation_No == ''){
			$data = array();
			$no=1;
			$QueryS = "SELECT c_d_id,company_name FROM customer_details WHERE company_name LIKE '%".$Name_Mobile."%' ";
			$sth1 = $this->db->prepare($QueryS);
			$sth1->execute();
			$data_cum = $sth1->fetchAll();
			
			foreach ($data_cum as $value) {
				$Query = "SELECT * FROM gst_quotation WHERE c_d_id = '".$value['c_d_id']."' AND tax_type='1' ";
				$sth = $this->db->prepare($Query);
				$sth->execute();				
				$data[] = $sth->fetchAll();
			}
			
			$json = '[';
			$first = true;
			foreach ($data as $ValueMain) {
				foreach ($ValueMain as $value) {
				$company_name = $this->company_name_get($value['c_d_id']);
				$_for_get = $this->_for_get($value['for']);
				$date_time_ = explode('_', $value['date_and_time']);
					if (!$first) { $json .=  ','; } else { $first = false; }
					if($_for_get == 'Delton Air Control'){
						$_for_get_ = 'DAC';
					}elseif($_for_get == 'DELTON PNEUMATICS'){
						$_for_get_ = 'DP';
					}
					elseif($_for_get == 'Delton Automation System'){
						$_for_get_ = 'DAS';
					}
					else
					{
						$_for_get_='BHERU';
					}
					$json .= '{ 
						"gst_quotation_id":"'.$value['gst_quotation_id'].'" , 
						"company_name":"'.$company_name['company_name'].'" , 
						"date_":"'.$date_time_[0].'" , 
						"time_":"'.$date_time_[1].'" , 
						"for_":"'.$_for_get_.'" , 
						"rand_code":"'.$value['rand_code'].'" , 
						"made_it":"'.$value['made_it'].'" ,
						"Quotation_number":"'.$value['num_form'].'",
						"old_or_new":"'.$value['ond_or_new'].'",
						"on_or_off":"'.$value['on_or_off'].'",
		                "delete_":"'.$value['dalate_'].'",
		                 "payment_status":"'.$value['payment_status'].'",
						"on_off_code":"'.$value['on_off_code'].'"
					} ';
				}

			}
				$json .= ']';
			
			echo $json;
		}
		
		
	}
	

	public function Quotation_Select($id){
		$data_valus = array();
		$gst_quotation_data = $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));
		$qt_data=$gst_quotation_data;
		$add_items_manage_data = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = :Rand_Code',array(':Rand_Code'=>$gst_quotation_data[0]['rand_code']));
		//echo $gst_quotation_data[0]['rand_code'];
		//print_r($add_items_manage_data);exit;
		$customer_details_data = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = :C_D_ID',array(':C_D_ID'=>$gst_quotation_data[0]['c_d_id']));
		$Cuntry_Data = $this->db->select('SELECT * FROM country WHERE country_id = :Country_ID',array(':Country_ID'=>$customer_details_data[0]['country']));
		$Company_Details_Data = $this->db->select('SELECT * FROM company_details ');





		$customer_details = $this->db->select('SELECT c_d_id,customer_code FROM customer_details WHERE c_d_id = :C_D_ID',array(':C_D_ID'=>$qt_data[0]['c_d_id']));
		

		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = :C_M_Code',array(':C_M_Code'=>$customer_details[0]['customer_code']));
		/*$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = :Customer_Code',array(':Customer_Code'=>$customer_details[0]['customer_code']));
		$units_and_email_data_sent_qt = $this->db->select('SELECT * FROM units_and_email_data_sent_qt WHERE qt_code = :Qt_Code',array(':Qt_Code'=>$qt_data[0]['rand_code']));
		*/

		$all_data = '';
		
		
		
		$testxy = $this->db->select("SELECT * from `gst_quotation_mails` WHERE `quotation_id` = '".$qt_data[0]['gst_quotation_id']."'");
	$gst_quotation_id = $qt_data[0]['gst_quotation_id'];
		
         foreach($testxy as $key)
		 {
		
		$cust_det = $this->db->select("SELECT * from `customer_multiple_emails` WHERE `email` = '".$key['email']."'");
        
		if($key['del_status']=='0')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input checked name="Customer_Details_[]" value="update---'.$key['id'].'---'.$key['email'].'---'.$cust_det[0]['mobile_number'].'" type="checkbox" disabled="disabled">'.$key['email'].' ('.$cust_det[0]['mobile_number'].') <a id="uncheck" href="'.URL.'GstQuotation/uncheck_qt/'.$key['id'].'---'.$gst_quotation_id.'" class="btn btn-red" style="cursor: pointer;"><i class="fa fa-trash-o delete"></i></a></label>';
		}
		elseif($key['del_status']=='1')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="update---'.$key['id'].'---'.$key['email'].'---'.$cust_det[0]['mobile_number'].'" type="checkbox">'.$key['email'].' ('.$cust_det[0]['mobile_number'].')';
			
			
		}
		
		
		 
		 } 
		 
		 
		
		$customer_multiple_and_units_all_data_ = $all_data;

		//echo $customer_multiple_and_units_all_data_;exit;
		
		$data_valus['customer_multiple_and_units_all_data'] = $customer_multiple_and_units_all_data_;
		$data_valus['customer_units_check'] = count($customer_multiple_units);

		
		$data_valus['gst_quotation_data'] = $gst_quotation_data;
		$data_valus['add_items_manage_data'] = $add_items_manage_data; 
		$data_valus['customer_details_data'] = $customer_details_data;
		$data_valus['Company_Details_Data'] = $Company_Details_Data;
		$data_valus['Cuntry_Data'] = $Cuntry_Data[0]['country_name'];

		$data_valus['Attachment_Files']=$this->db->select('SELECT * FROM attachment_uploads WHERE rad_code = :Rand_Code',array(':Rand_Code'=>$gst_quotation_data[0]['rand_code']));

		return $data_valus;
	}
	function uncheck_qt($id){
		$ids = explode('---', $id);
		$this->db->query("UPDATE `gst_quotation_mails` SET `del_status` = '1',`send_status` = '0' WHERE id = '".$ids[0]."'");
		header('Location:'.URL.'GstQuotation/Quotation_Edit/'.$ids[1]);
		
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
	public function StrReplace($input){
		$inPutVal = trim($input);
    	$output =  preg_replace("~/^'|[^@.,#&()/A-Za-z0-9\s-]|'$/~", "", $inPutVal);
	    return $output;
	}


function Quotation_Details(){

		$Query = "SELECT * FROM gst_quotation ORDER BY gst_quotation_id DESC";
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
			$company_name = $this->company_name_get($value['c_d_id']);

			//echo $value['c_d_id'];
			//print_r($company_name);

			$_for_get = $this->_for_get($value['for']);
			$for_get = 'BHERU';
			/*if($_for_get == 'DELTON PNEUMATICS'){
				$for_get = 'DP';
			}else if($_for_get == 'Delton Air Control'){
				$for_get = 'DAC';
			}
			else if($_for_get == 'Delton Automation System')
			{
				$for_get='DAS';
			}*/
			$date_time_ = str_replace('_',' ',$value['date_and_time']);
			///echo $date_time_;exit;
			$date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

			$date_time_ = explode(' ', $date_time_);
			/*if($value['follow_up'] == ''){
				$follow_up = '0';
			}else{
				$follow_up = $value['follow_up'];
			}*/
			//$date=date('M-d-y',strtotime())
			$units_data_get_for_qt = $this->units_data_get_for_qt($value['rand_code']);
			
			if(!empty($company_name['company_name'])){
				$company_name_ = $company_name['company_name'];
			}else{
				$company_name_ = 'N/A';
			}
			
			
			
		$datax = $this->db->SELECT("select * from `customer_details` WHERE `c_d_id` = '".$value['c_d_id']."'");
		

		
		$dataxy = $this->db->SELECT("select * from `gst_quotation_mails` WHERE `quotation_id` = '".$value['gst_quotation_id']."'  and `del_status`='0'");
	
        
        
			$arr = array();
			
			$arr2 = array();
            $cnt = 0;			
			foreach($dataxy as $key)
			{
				
				
				array_push($arr,trim($key['email'])."||".$key['id']."||".$key['c_m_e_id']);
				
			}
	
/*$date_e=explode("-",$date_time_[0]);
$date=$date_e[2].'-'.$date_e[0].'-'.$date_e[1];
$time=$date_time_[1];*/

			$count = count($arr);
if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
			$json .= '"company_name":"'.$company_name_.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"lastpage":"'.$LastPage.'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$for_get.'", ';
			$json .= '"Code":"'.$value['rand_code'].'", ';
			
			
			$json .= '"Email_Status":"", ';	
				
			
			//$json .= '"follow_up":"'.$follow_up.'", ';
			//$json .= '"emails":"'.$emails[0]['email'].'", ';
			$json .= '"emails":"'.implode("----",$arr).'", ';
			
			$json .= '"emails_count":"'.$count.'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
			//$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['num_form'].'"}';
		}
			$json .= ']';
		//exit;
		echo $json;
	}
	public function Quotation_Details_(){

		$Query = "SELECT * FROM gst_quotation where tax_type='1' ORDER BY gst_quotation_id DESC ";
		
//echo $Query;exit;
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
			if($value['payment_status']=='')
			{
$value['payment_status']='no';
			}
		$company_name = $this->company_name_get($value['c_d_id']);
		$_for_get = $this->_for_get($value['for']);
		$date_time_ = explode('_', $value['date_and_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
if($_for_get == 'Delton Air Control'){
				$_for_get_ = 'DAC';
			}elseif($_for_get == 'DELTON PNEUMATICS'){
				$_for_get_ = 'DP';
			}
			elseif($_for_get == 'Delton Automation System'){
						$_for_get_ = 'DAS';
					}
			else
			{
				$_for_get_='BHERU';
			}
			$json .= '{ 
				"gst_quotation_id":"'.$value['gst_quotation_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"date_":"'.$date_time_[0].'" , 
				"time_":"'.$date_time_[1].'" , 
				"for_":"'.$_for_get_.'" , 
				"rand_code":"'.$value['rand_code'].'" , 
				"made_it":"'.$value['made_it'].'" ,
				"quotation_number":"'.$value['num_form'].'",
				"old_or_new":"'.$value['ond_or_new'].'",
				"on_or_off":"'.$value['on_or_off'].'",
                "delete_":"'.$value['dalate_'].'",
                "payment_status":"'.$value['payment_status'].'",
				"on_off_code":"'.$value['on_off_code'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	  public function edit_tax($id)
{
  $info=$this->db->SELECT('select * from gst_quotation where gst_quotation_id="'.$id.'"');
         $present_place_of_supply=$info[0]['place_of_supply'];
         $present_rand_code=$info[0]['rand_code'];
         
         if(strtoupper($_POST['place_of_supply'])!=strtoupper($present_place_of_supply) )
         {
          $present_items=$this->db->SELECT('select * from add_items_manage where rad_code="'.$present_rand_code.'"');
          foreach ($present_items as $present_item) 
          {
          $a_i_m_id=$present_item['a_i_m_id'];
          $update_array=array();
          if(strtoupper($_POST['place_of_supply'])=='TAMILNADU')
          {
            $update_array['crate']=9;
            $update_array['camount']=(($present_item['gross']*9)/100);

             $update_array['srate']=9;
            $update_array['samount']=(($present_item['gross']*9)/100);

             $update_array['irate']=0;
            $update_array['iamount']=0;

            $this->db->update('add_items_manage', $update_array, "`a_i_m_id` = '{$a_i_m_id}' ");

          }
          else
          {

            $update_array['crate']=0;
            $update_array['camount']=0;

             $update_array['irate']=18;
            $update_array['iamount']=(($present_item['gross']*18)/100);

             $update_array['srate']=0;
            $update_array['samount']=0;

           $this->db->update('add_items_manage', $update_array, "`a_i_m_id` = '{$a_i_m_id}' ");

          }
          }
          
         }
}

	public function Quotation_Update($data){
		$this->edit_tax($data['id_']);
		$Bill_Date = explode('-', $data['Quotation_Date']);

		$next=explode("-",$_POST['next_quotation_date']);
		//echo $_POST['next_quotation_date'];exit;
	$next_quotation_date=$next[2].'-'.$next[1].'-'.$next[0];

		$date_ = $Bill_Date[2].'-'.$Bill_Date[1].'-'.$Bill_Date[0];
		 $o_t_d = $date_.'_'.date("g:i:s A");
   $cheque_amount='';$branch='';
                  $bank_name='';
                  $city='';
                  $state='';
                  $cheque_number='';
                  $cheque_date='';
                  $debit_card_number=$debit_card_name=$credit_card_name=$credit_card_number='';
                  if(isset($_POST['d_bank_name']))
{
$deposited_bank=$_POST['d_bank_name'];
}
else
{
$deposited_bank='';	
}
		if($_POST['payment'] == 'credit'){
			$payment = $_POST['payment'];	
			$date_credit = $_POST['date_credit'];	
			$cheque_info_credit ='';
			$cheque_amount = '';	
			$credit_advance_amount = $_POST['Credit_Advance_Amount'];
		}else if($_POST['payment'] == 'cash'){
			$payment = $_POST['payment'];
			$date_credit = $date_;
			$cheque_info_credit ='';
			$cheque_amount = '';	
			$credit_advance_amount = '';
		}else if($_POST['payment'] == 'cheque'){
                        $branch=$_POST['branch'];
			$payment = $_POST['payment'];	
			$date_credit = $date_;
			$cheque_info_credit = $_POST['cheque_info_credit'];
			$cheque_amount = $_POST['cheque_amount'];
			$credit_advance_amount = '';
                          $cheque_amount=$_POST["cheque_amount"];
                  $bank_name=$_POST["bank_name"];
                  $city=$_POST["city"];
                  $state=$_POST["state"];
                  $cheque_number=$_POST["cheque_number"];
                  $cheque_date=$_POST["cheque_date"];	
		}
        else if($_POST['payment'] =='debitcard')
        {
$payment = $_POST['payment'];	
$debit_card_name=$_POST['debit_card_name'];
$debit_card_number=$_POST['debit_card_number'];
        }
         else if($_POST['payment'] =='creditcard')
        {
$payment = $_POST['payment'];	
$credit_card_name=$_POST['credit_card_name'];
$credit_card_number=$_POST['credit_card_number'];
        }
		else{
			$payment =  $_POST['payment'];
			$date_credit = $date_;
			$cheque_info_credit = '';	
			$cheque_amount = '';
			$credit_advance_amount = '';
		}

		if(isset($_POST["bank_name"]))
		{
$bank_name=$_POST["bank_name"];
		}
		if(isset($_POST["branch"]))
		{
$branch=$_POST["branch"];
		}

		$postData = array(
   
                  'bank_name'=>$bank_name,
                  'city'=>$city,
                  'state'=>$state,
                  'cheque_number'=>$cheque_number,
                  'cheque_date'=>$cheque_date,
                  'branch'=>$branch,
				'Quotation_number' 			=> 	$data['Quotation_Number'],
				'c_d_id' 					=> 	$data['c_d_id'],
				'date_'						=>  $date_,
				'date_and_time'				=>  $o_t_d,
				'date_dis'					=>  $data['Quotation_Date'],
				'Sales_tax' 				=> 	$data['Sales_Tax'],
				'delivery_challan_no' 		=> 	$data['Delivery_Challan_No'],
				'lr_no' 					=> 	$data['L_R_No'],
				'order_no'					=> 	$data['Order_No'],
				'for' 						=> 	$data['For'],
				'despatch_to' 				=> 	$data['despatch_to'],
				'payment' 					=> 	$data['payment'],
				'cst' 						=> 	$data['CST'],
				'on_or_off' 				=> 	$data['on_or_off'],
				'on_off_code' 				=> 	$data['on_off_code'],
				'n_b' 						=> 	$data['N_B'],
				'p_f'						=>	$data['P_and_F'],
				'ed'						=>	$data['ED'],
				'freight'					=>	$data['Freight'],
				'insurance'					=>	$data['Insurance'],
				'order_no_date'				=>	$data['Order_No_Date'],
				'l_r_no_date'				=>	$data['L_R_No_Date'],
				'delivery_challan_no_date'	=>	$data['Delivery_Challan_No_Date'],
				'payment_type' 				=>	$payment,
				'credit_date' 				=>	$_POST['date_credit'],
				'credit_advance_amount'		=>	$credit_advance_amount,
				'cheque_info' 				=>	$cheque_info_credit,
				
				'cheque_amount'				=>$_POST['cheque_amount'],
			'bank_name'                 => $_POST['bank_name'],
			'branch'                 => $_POST['branch'],
			'city'                      => $_POST['city'],
			'state'                     => $_POST['State'] ,
			'cheque_number'             => $_POST['cheque_number'] ,
			'cheque_date'               => $_POST['cheque_date'],
				'debit_card_name'=>$debit_card_name,
				'debit_card_number'=>$debit_card_number,
				'credit_card_name'=>$credit_card_name,
				'credit_card_number'=>$credit_card_number,
				'amount_advance' => $_POST['amount_advance'],
				'payment_status'=>$data['payment_status'],
				'price_type'=>$data['price_type'],
				'gst'=>$data['gst'],
				'advance_payment_type'=>$_POST['advance_payment_type'],
            'adv_date'=>$_POST['adv_date'],
            'deposited_bank'=>$deposited_bank,	
'place_of_supply'=>$_POST['place_of_supply'],
'email_subject_text'=>$_POST['email_subject_text'],
            'quotation_start_text'=>$_POST['quotation_start_text'],
            'validity'=>$_POST['validity'],
            'sez_zone'=>$_POST['sez_zone'],
            'mepz_zone'=>$_POST['mepz_zone'],
            'green_card'=>$_POST['green_card'],
            'del_period'=>$_POST['del_period'],
             'bank'=>$_POST['Select_Bank']
            
		);
       // print_r($postData);exit;  
$c_d_id=$data['c_d_id'];
       $last_id=$this->db->select('select gst_quotation_id from gst_quotation where c_d_id="'.$c_d_id.'" order by gst_quotation_id desc limit 1');   
       if( $last_id[0]['gst_quotation_id']==$data['id_'])
       {
         $postData['next_quotation_date']=$next_quotation_date;
         
          
          $for=$_POST['For'];
          $this->db->query("delete from quotation_remainder where c_d_id='$c_d_id'");
		if($_POST['next_quotation_date']!='')
		{
          
          $remainder=array("c_d_id"=>$c_d_id,"for_"=>$for,"next_date"=>$next_quotation_date);
          $this->db->insert('quotation_remainder',$remainder);
		}
       }

		$this->db->update('gst_quotation', $postData, "`gst_quotation_id` = '{$data['id_']}' ");
		$this->add_user_activity('Quotation','A  Quotation with  No '.$data['Quotation_Number'].' is Updated');

			 $cmail = $_POST['Customer_Details_'];

			 foreach($cmail as $key)			
			 {
				 $emailx = explode("---",$key);
				 $emaily = $emailx[2];
				 $quotation_mail_id=$emailx[1];
				 $sql = "UPDATE `gst_quotation_mails` SET `send_status` = '0',`del_status`= '0' WHERE `email`='".$emaily."' and `id`='".$quotation_mail_id."'";
				 $this->db->query($sql);
				 
			 }
		Session::set('Success' ,'Successfully Changed');
		header('Location:'.URL.'GstQuotation');
		exit();
	}

	
	public function Quotation_Delete($id){
		$data = explode('---', $id);

		$quotation_info=$this->db->select("select * from gst_quotation where gst_quotation_id='".$data[1]."'");
		if(count($quotation_info)>0)
		{
$this->add_user_activity('Quotation','A Quotation With No '.$quotation_info[0]['quotation_number'].' is Deleted');
		}

		$quotation_save = $this->db->prepare("DELETE FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id");
		$quotation_save->execute(array(':gst_quotation_id'=>$data[1]));

		$quotation_mail = $this->db->prepare("DELETE FROM gst_quotation_mails WHERE quotation_id = :Quotation_Id");
		$quotation_mail->execute(array(':Quotation_Id'=>$data[1]));

		$add_items_manage = $this->db->prepare("DELETE FROM add_items_manage WHERE rad_code = :Rad_Code");
		$add_items_manage->execute(array(':Rad_Code'=>$data[0]));
	
		//$this->q_d_a_s();

		Session::set('Success','Quotation Successfully Deleted..');
		header('Location:'.URL.'GstQuotation');
		exit();
	}

	public function Quotation_edit_approval($id){
		$approval = explode('---', $id);
		$Quotation_data = $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id AND on_off_code = :On_Off_Code',array(':gst_quotation_id'=>$approval[0],':On_Off_Code'=>$approval[1]));		
		
		if(count($Quotation_data) == 0){
			Session::set('Error','Sending Failed Try Again..');
			header('Location:'.URL.'GstQuotation');
			exit();
		}else{
			 
			if($Quotation_data[0]['on_or_off'] == 'off'){
				$update_text = 'on';
			}else{
				$update_text = 'off';
			}	
			
			$sth = $this->db->prepare("UPDATE `gst_quotation` SET `on_or_off` = '".$update_text."' WHERE `gst_quotation_id` = :I_ID");
			$sth->execute(array(':I_ID' => $approval[0]));

			Session::set('Success' ,'Successfully Changed');
			header('Location:'.URL.'GstQuotation');
			exit();
		}
	}

	public function Quotation_Divijan($id){
		$Quotation_data 		= $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));
	//echo $id;exit;		
		$add_items_manage 	= $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$Quotation_data[0]['rand_code'].'"');
		$count = 0;
		$count_ = '';
		$count_o = 1;
		foreach ($add_items_manage as $value) {
			//echo $value['dis'];
			if($value['dis'] == '0' || $value['dis']==''){
				$count_ += $count;
			}else{
				$count_ += $count_o;
			}
		}
		return $count_;
		//echo $val_count;
	}

	public function Quotation_with_dis_Print($id,$type=false){
		//$type=0;
	
		$Quotation_data = $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));		
//echo $id;
		//print_r($Quotation_data);
//exit;
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$Quotation_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$Quotation_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$Quotation_data[0]['for'].' ');
		//print_r($company_details);exit;
		ob_end_clean();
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
			border:0px solid #4B0082;
			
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

			width:45%;
			float:left;
		}

		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #4B0082;
		}
		td{
			border:1px solid #4B0082;
			padding:3px;
		}

		#header {width: 100%;position:relative;border:1px solid #0f3945;border-bottom:0px;}
			#header .logoleft {float:left;width:32%;display: inline-block;border-bottom:0px;}
			#header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
			#header .heading h1 {font-size:18px;text-align:center;}
			#header .heading p {font-size :14px;margin:5px;}
			#header .detailsright {float:right;width:66%;display:inline-block;border-left:1px solid #0f3945;border-bottom:0px;}
		
		</style>';
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		$html = '<br/>';
	
		
		$html .= '<h1 style="text-align:center;font-size:14px;">QUOTATION</h1>';

		$html .= '<div id="header">';

			$html .= '<div class="logoleft">';
			$html .= '<img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="220px" >';
			$html .= '</div>';
			$html .= '<div class="detailsright">';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;color:#4B0082">'.$company_details[0]['company_name'].'</p>';
			$html .= '<h4 class="fcolor" style="text-align:center;margin:2px;font-size:14px;font-weight:bold;font-family:serif;">'.$company_details[0]['address'].'</h4>';
			//$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Mobile : '.$company_details[0]['mobile_number'].' , Whatsapp : 9381200116</p>';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Email : '.$company_details[0]['email'].' <br/>Website : '.$company_details[0]['web_site'].'</p>';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">GST Number: '.$company_details[0]['gst_number'].'</p>';
			
			$html .= '</div>';
			$html .= '<div style="clear:both"></div>';
			$html .= '</div>';



		$html .= '<div id="top_div" style="width:100%;">';
		

		$html .= '<div id="left_div" style="width:100%;">';
		
		$html .= '<div style="width:100%;border:1px solid #4B0082;">';


		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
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
			if($c_d_value['tin_number'] == ''){
				$tin_number = '';
			}else{
				$tin_number = $c_d_value['tin_number'];
			}
if($c_d_value['cst_number'] == ''){
$cst_number_ = '';
}else{
$cst_number_ = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CST No. '.$c_d_value['cst_number'];
}
			$html .= '<tr>';
			$html .= '<td>';
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/><br/>';
			if($c_d_value['gst_number']=='')
			{
             $c_d_value['gst_number']='UnRegistered';
			}
			$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Party GST No : '.$c_d_value['gst_number'].'</h4>';
			if($c_d_value['mobile_number']!='' && $c_d_value['mobile_number']!='0')
			{
				$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Mobile : '.$c_d_value['mobile_number'].' </h4>';
			}
if($c_d_value['state_code']!='')
{
	//$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> State Code : '.$c_d_value['state_code'].' </h4>';
}
if($Quotation_data[0]['place_of_supply']!='')
{
	$place_of_supply_code=$this->getStateCode($Quotation_data[0]['place_of_supply']);
	$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Place Of Supply : '.$Quotation_data[0]['place_of_supply'].'</h4>';
}
			$html .= '</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
		$html .= '<table style="width:100%;">';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Quotation No.</td>';
		if($Quotation_data[0]['ond_or_new'] == 'New'){
			$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}else{
			$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}
		
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['date_dis'].'</td>';
	    $html .= '</tr>';
	    if($Quotation_data[0]['delivery_challan_no']!='0' && $Quotation_data[0]['delivery_challan_no']!='')
	    {
	    	  $html .= '<tr>';
		  
    	$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">DC No. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['delivery_challan_no'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['delivery_challan_no_date'].'</td>';
		$html .= '</tr>';

	    }
	    if($Quotation_data[0]['order_no']!='0' && $Quotation_data[0]['order_no']!='')
	    {
	    		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['order_no'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['order_no_date'].'</td>';
		$html .= '</tr>';

	    }

	if($Quotation_data[0]['lr_no']!='0' && $Quotation_data[0]['lr_no']!='')
	{
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['lr_no'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['l_r_no_date'].'</td>';
		$html .= '</tr>';

	}

		if($Quotation_data[0]['despatch_to']!='0' && $Quotation_data[0]['despatch_to']!='')
		{
			$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['despatch_to'].'</td>';
		
		$html .= '</tr>';

		}

		

		//$html .= '<tr>';
		
		//$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

		//$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
		//$html .= '</tr>';
		if($Quotation_data[0]['payment_type']=="Advance")
		{
			
			$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Advance Payment Type </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['advance_payment_type'].'</td>';
	$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
		$html .= '</tr>';
		}
		//$html.='</table><table style="width:100%;">';
		$payment_type = $Quotation_data[0]['payment_type'];
		
        if($payment_type=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Due Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment_type=="cheque")
		{
			//$cheque_amount=$this->Quotation_with_dis_Print_return($id);
			//$cheque_amount=0;
			$cheque_amount=$Quotation_data[0]['cheque_amount'];
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		//$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		//$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			/*$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';

		$html .= '</tr>';	*/
		}
		elseif($payment_type=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['branch'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="Advance")
		{
			$apt = $Quotation_data[0]['advance_payment_type'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		//$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		//$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			/*$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';

		$html .= '</tr>';	*/
		}
		elseif($apt=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['branch'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}
		
		
		$html .= '</tbody>';
		$html .= '</table>';

	

	$html .= '<table style="width:100%;">';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Account Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bheru industrial suppliers</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Name</td>';
     //   $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kotak Mahindra Bank</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Canara Bank</td>';
        $html .= '</tr>';
       
$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account No</td>';
       // $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">7512881257</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">120002525799</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account Type</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Current Account</td>';
$html .= '</tr>';

$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Branch</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Chennai Egmore</td>';   
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kilpauk, Chennai</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">IFSC Code</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">KKBK0008513</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">CNRB0001650</td>';
        
$html .= '</tr>';

        $html .= '</tbody>';
        $html .= '</table>';


		$html .= '</div>';
		
		$html .= '<br/>';
		$check_unit=$check_irate=$check_srate=$check_crate=false;
		foreach($add_items_manage as $key1 => $I_value)
		{
			if($I_value['unit']=='0')
			{
				
			}
			else
			{
				$check_unit=true;
				break;
			}
		}
		foreach($add_items_manage as $key2 => $I_value)
		{
			if($I_value['crate']=='0' || $I_value['crate']=='')
			{
				
			}
			else
			{
				$check_crate=true;
				break;
			}
		}
		foreach($add_items_manage as $key3 => $I_value)
		{
			if($I_value['srate']=='0' || $I_value['srate']=='')
			{
				
			}
			else
			{
				$check_srate=true;
				break;
			}
		}
		foreach($add_items_manage as $key3 => $I_value)
		{
			if($I_value['irate']=='0' || $I_value['irate']=='')
			{
				
			}
			else
			{
				$check_irate=true;
				break;
			}
		}

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';
		//$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Part No</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
        if($check_unit)
        {
        	$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
        }
		

		$html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate('.$Quotation_data[0]['price_type'].')</td>';
		
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:2px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
		 if($check_irate)
        {
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
        }
		 if($check_crate)
        {
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
        }
         if($check_srate)
        {
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
        }
        
$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Del Period</td>';

		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';
		
		$total_discount=$total_iamount=$total_camount=$total_samount=$total_gstamount=0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rand_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['hsn'].'</td>';
			//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['part_no'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			if($check_unit)
			{
				$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
			}
			
			$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
				
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].'%</td>';
				
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';

					if($check_irate)
        {
				$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
				
				}
 if($check_crate)
        {
					$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['crate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['camount'],2).' </td>';

}
 if($check_srate)
        {
				$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['srate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['samount'],2).' </td>';

}
$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['del_period'].'</td>';
 
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
				
				
			$html .= '</tr>';	
			$sum_ += $I_value['total'];			
			$sum +=  $I_value['gross'];	
			$total_discount+=$I_value['dis'];	
			$total_iamount+=$I_value['iamount'];
			$total_camount+=$I_value['camount'];
			$total_samount+=$I_value['samount'];
		}
		$total_gstamount=$total_iamount+$total_camount+$total_samount;
		$total_discount=$sum_-$sum;
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
		//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			if($check_unit)
        {
			$html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;"></td>';
		}
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
			
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_discount,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
			$html .= '</tr>';	
if($check_irate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
if($check_crate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}

	$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;"></td>';
	$html .= '</tr>';	


			$p_f = '';
			$ed = '';
			if(!empty($Quotation_data[0]['p_f'])){
				if($Quotation_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$per_symbol='';
					if(is_numeric($Proforma_data[0]['p_f']))
					{
                     $per_symbol='%';
					}
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';

					$p_f_percentage = $Quotation_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">P&F '.$Quotation_data[0]['p_f'].$per_symbol.'</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($Quotation_data[0]['ed'])){
				if($Quotation_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $Quotation_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">ED '.$Quotation_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';	
					
					$ed = $ed_new_width;
				}
			}

			
			
			if(!empty($Quotation_data[0]['Quotation_tax'])){
                       if($Quotation_data[0]['Quotation_tax'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'VAT '.$Quotation_data[0]['Quotation_tax'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['Quotation_tax'];
			}

}else if(!empty($Quotation_data[0]['cst'])){
if($Quotation_data[0]['cst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'CST '.$Quotation_data[0]['cst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['cst'];
			}
}
else if(!empty($Quotation_data[0]['gst'])){
if($Quotation_data[0]['gst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'GST '.$Quotation_data[0]['gst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['gst'];
			}
}

			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $GstQuotation_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_+$total_gstamount;
$grand_total__ = $all_get_vals+$new_width_;
			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}
if($GstQuotation_tax!='')
{
	

            $html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			if($check_unit)
        {
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
		}
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$GstQuotation_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';

	
			$html .= '</tr>';	
		}

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
		
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
		
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
			
			$html .= '</tr>';	

if($check_crate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">CGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_srate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">SGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
					
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					$html .= '</tr>';
					
				}
				if($check_irate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">IGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';
					
				}

			$Freight = '';
			$Insurance = '';
			if(!empty($Quotation_data[0]['freight'])){
				if($Quotation_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.$Quotation_data[0]['freight'].'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';
					$Freight = $Quotation_data[0]['freight'];
				}
			}

			if(!empty($Quotation_data[0]['insurance'])){
				if($Quotation_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($Quotation_data[0]['insurance'],2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';
					$Insurance = $Quotation_data[0]['insurance'];
				}
			}
			$g_t = $all_get_vals+$new_width_+$Insurance+$Freight+$total_gstamount;
			
			$val_m_p = explode('.', number_format($g_t,2));
			
				$main_val_c = '';

				if($val_m_p[1] >= '50'){
					$main_val = '100'-$val_m_p[1];
					$dis_roung_off = '(+) 0.'.$main_val;
					$main_val_c = $main_val;
				}else{
					$main_val = $val_m_p[1];
					$dis_roung_off = '(-) 0.'.$main_val;
					$main_val_c = $main_val;
				}	
				$border = '';
				if($main_val_c == '00'){
					$border = 'border-top:1px solid #4B0082;';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Round Off</td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
			//$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'"></td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'"></td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';
       /* $html.='<h3>OUR TEAM</h3>';
		$html.='<table>';

		$html.='<tr><td>Category</td><td>Name</td></tr>';
 
		$html.='<tr><td>AIR COMPRESSORS, AIR DRYERS,AIR CHILLERS, HYDRAULICS,PNEUMATICS ,VACUUM PRODUCTS,SHIPPING /MARINE PRODUCTS etc..</td><td>D.PRAMOD</td></tr>';
		$html.='<tr><td>WEBSITE DESIGNING & DEVELOPMENT,E-COMMERCE WEBSITE, SEO GOOGLE PROMOTION ON 1ST PAGE, CUSTOMISED ERP SOFTWARE ,ADVERTISEMENT CONSULTANT </td><td>DEEPAK RAWAL</td></tr>';
		$html.='<tr><td>HOME AUTOMATION</td><td>M.R .KRISHNAN</td></tr>';
		$html.='<tr><td>CARPETS & VINYL FLOORIONG</td><td>MOHAMED THAMEEM</td></tr>';
		$html.='<tr><td>MOBILE</td><td>AMIT HEMDEV</td></tr>';
		$html.='<tr><td>CORPORATE TRAINING </td><td>ABHISHEK SIROYA</td></tr>';
		$html.='<tr><td>BAKERS</td><td>MEHAL SAKARIA</td></tr>';
		$html.='<tr><td>CIVIL CONTRACTOR</td><td>J.FAREED JAMAN</td></tr>';
		$html.='<tr><td>DAIRY FARM PRODUCTS</td><td>N.SUMITHRA</td></tr>';
		$html.='<tr><td>AUTOMOTIVE</td><td>P.SAKTHIVEL</td></tr>';
		$html.='<tr><td>UPS/INVERTOR</td><td>ARUL SHANKARAN</td></tr>';
		$html.='<tr><td>CHARTERED ACCOUNTANT</td><td>KARTIK RAGAVENDAR R</td></tr>';
		$html.='<tr><td>AUDIO VISUAL EQUIPMENTS</td><td>SRINIVASAN BALARAMAN</td></tr>';
		$html.='<tr><td>PLYWOOD AND TIMBER</td><td>MUKUND KHEMKA</td></tr>';
		$html.='<tr><td>INTERIOR DESIGNER</td><td>MAMATA LADDHA</td></tr>';
		$html.='<tr><td>ELECTRICALS</td><td>SANJAY JAIN</td></tr>';
		$html.='<tr><td>UPVC WINDOWS</td><td>VARUN MOHTA</td></tr>';


		$html.='<tr><td>ADVOCATE</td><td>SUNDARA PANDYA RAJA</td></tr>';
		$html.='<tr><td>TRAVEL</td><td>VIKRAM CHAND</td></tr>';
		$html.='<tr><td>SILVER JEWELLEY</td><td>AKSHAY CHHAALANI</td></tr>';
		$html.='<tr><td>WALLPAPER</td><td>KALPANA MOORTHY</td></tr>';
		$html.='<tr><td>DIAMOND JEWELLERY</td><td>SATHISH GULECHA</td></tr>';
		$html.='<tr><td>AIR CONDITIONING</td><td>VIJAY KUMAR</td></tr>';
		$html.='<tr><td>BAG MANUFACTURERS</td><td>PADAM JAIN</td></tr>';
		$html.='<tr><td>GENERAL INSURANCE</td><td>HARI BABU R</td></tr>';
		$html.='<tr><td>FIRE FIGHTING &  DETECTION SYSTEMS</td><td>MANI ASHOK KUMAR</td></tr>';
		$html.='<tr><td>RO WATER SYSTEM</td><td>MOHAMMED SAMEER</td></tr>';
		$html.='<tr><td>IT HARDWARE</td><td>CHIRAG SETHIA</td></tr>';
		$html.='<tr><td>INVITATION CARDS</td><td>DEVANSH JAIN</td></tr>';
		$html.='<tr><td>CCTV</td><td>P.SRINIVASAN</td></tr>';
		$html.='<tr><td>LIGHTTING</td><td>VIMAL KUMAR</td></tr>';
		$html.='<tr><td>TILES & SANITARYWARE</td><td>PAWAN KOTHARI</td></tr>';
		$html.="<tr><td>MEN'S WEAR</td><td>KUNAL R JAIN</td></tr>";
		$html.='<tr><td>GOLD JEWELLERY</td><td>M.PANKAJ KUMAR</td></tr>';
		$html.='<tr><td>WEALTH BUILDER FINESERV</td><td>K KUMARAGURU</td></tr>';
		$html.='<tr><td>PHOTOGRAPHY</td><td>RAKESH REDDY</td></tr>';
		$html.='<tr><td>ARCHITECT</td><td>SIDDARTH LULLA</td></tr>';
        
        $html.='<tr><td>SCIENTIFIC EQUIPMENTS & CHEMICALS</td><td>M.P PARAMESHWAR</td></tr>';
        $html.='<tr><td>TAPE MANUFACTURER</td><td>SAILESH</td></tr>';
        $html.='<tr><td>CLC BLOCKS</td><td>MOHAMMED IJAZ</td></tr>';
      

		$html.='</table><br/>';*/

		if($Quotation_data[0]['n_b']!='0')
		{
			$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;"> '.$Quotation_data[0]['n_b'].'</div>';
		}
		
		
		$html .= '</div>';

		/*$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';*/
		$html .= '<div id="Business_Terms">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($Quotation_data[0]['discount'] == '0' || $Quotation_data[0]['discount'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Discount : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['discount'].'</div>';
		}
		if($Quotation_data[0]['p_f'] == '0' || $Quotation_data[0]['p_f'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">P&F : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['p_f'].'</div>';
		}

		if($Quotation_data[0]['excise_duty'] == '0' || $Quotation_data[0]['excise_duty'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Excise Duty : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['excise_duty'].'</div>';
		}

		if($Quotation_data[0]['cess'] == '0' || $Quotation_data[0]['cess'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">CESS : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['cess'].'</div>';
		}

		if($Quotation_data[0]['sales_tax'] == '0' || $Quotation_data[0]['sales_tax'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Sales Tax : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['sales_tax'].'</div>';
		}

		if($Quotation_data[0]['payment_status'] == '0' || $Quotation_data[0]['payment_status'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Payment : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['payment_status'].'</div>';
		}

		if($Quotation_data[0]['freight'] == '0' || $Quotation_data[0]['freight'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Freight : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['freight'].'</div>';
		}

		if($Quotation_data[0]['validity'] == '0' || $Quotation_data[0]['validity'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Validity : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['validity'].'</div>';
		}

		if($Quotation_data[0]['cst'] == '0' || $Quotation_data[0]['cst'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">CST : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['cst'].'</div>';
		}

		if($Quotation_data[0]['mepz_zone'] == '0' || $Quotation_data[0]['mepz_zone'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">MEPZ Zone : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['mepz_zone'].'</div>';
		}

		if($Quotation_data[0]['green_card'] == '0' || $Quotation_data[0]['green_card'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Green Card : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['green_card'].'</div>';
		}

		if($Quotation_data[0]['sez_zone'] == '0' || $Quotation_data[0]['sez_zone'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">SEZ Zone : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['sez_zone'].'</div>';
		}

		

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:5%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;"> '.$company_details[0]['mobile_number'].' </div>';
		$html .= '</div>';
		$html .= '</div>';
//echo $html;exit;
		$mpdf->WriteHTML($html);
		 if($type==true)
        {
        $pdf_ = $mpdf->Output('Quotation.pdf','S');
        return $pdf_;
        }
        else
        {
        	$this->add_user_activity('Quotation',' A Quotation with No '.$Quotation_data[0]['num_form'].' Pdf is Viewed');
        	$mpdf->Output();
        }
	}

public function Quotation_without_dis_Print($id,$type=false){
	//$type=0;
	$type_text='';
	
		$Quotation_data = $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$Quotation_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$Quotation_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$Quotation_data[0]['for'].' ');
		
		ob_end_clean();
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
			border:0px solid #4B0082;
			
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
			border:0px solid #4B0082;
		}
		td{
			border:1px solid #4B0082;
			padding:3px;
		}
		#header {width: 100%;position:relative;border:1px solid #0f3945;border-bottom:0px;}
			#header .logoleft {float:left;width:32%;display: inline-block;border-bottom:0px;}
			#header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
			#header .heading h1 {font-size:18px;text-align:center;}
			#header .heading p {font-size :14px;margin:5px;}
			#header .detailsright {float:right;width:66%;display:inline-block;border-left:1px solid #0f3945;border-bottom:0px;}
		
		</style>';
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		$html = '<br/>';
	
		

		$html .= '<h1 style="text-align:center;font-size:14px;">QUOTATION</h1>';

		$html .= '<div id="header">';

			$html .= '<div class="logoleft">';
			$html .= '<img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px">';
			$html .= '</div>';
			$html .= '<div class="detailsright">';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;color:#4B0082">'.$company_details[0]['company_name'].'</p>';
			$html .= '<h4 class="fcolor" style="text-align:center;margin:2px;font-size:14px;font-weight:bold;font-family:serif;">'.$company_details[0]['address'].'</h4>';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Mobile : '.$company_details[0]['mobile_number'].'</p>';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Email : '.$company_details[0]['email'].' <br/> Website : '.$company_details[0]['web_site'].'</p>';
			$html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">GST Number: '.$company_details[0]['gst_number'].'</p>';
			
			$html .= '</div>';
			$html .= '<div style="clear:both"></div>';
			$html .= '</div>';



		$html .= '<div id="top_div" style="width:100%;">';
		

		$html .= '<div id="left_div" style="width:100%;">';
		
		$html .= '<div style="width:100%;border:1px solid #4B0082;">';


		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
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
			if($c_d_value['tin_number'] == ''){
				$tin_number = '';
			}else{
				$tin_number = $c_d_value['tin_number'];
			}
if($c_d_value['cst_number'] == ''){
$cst_number_ = '';
}else{
$cst_number_ = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CST No. '.$c_d_value['cst_number'];
}
			$html .= '<tr>';
			$html .= '<td>';
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/><br/>';
			if($c_d_value['gst_number']=='')
			{
             $c_d_value['gst_number']='UnRegistered';
			}
			$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Party GST No : '.$c_d_value['gst_number'].' </h4>';
			if($c_d_value['mobile_number']!='' && $c_d_value['mobile_number']!='0')
			{
				$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Mobile : '.$c_d_value['mobile_number'].' </h4>';
			}
if($c_d_value['state_code']!='')
{
	//$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> State Code : '.$c_d_value['state_code'].' </h4>';
}
if($Quotation_data[0]['place_of_supply']!='')
{
	$place_of_supply_code=$this->getStateCode($Quotation_data[0]['place_of_supply']);
	$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Place Of Supply : '.$Quotation_data[0]['place_of_supply'].'</h4>';
}
//$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;">Party GST No : '.$c_d_value['gst_number'].'</h4>';

			$html .= '</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
		$html .= '<table style="width:100%;">';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Quotation No.</td>';
		if($Quotation_data[0]['ond_or_new'] == 'New'){
			$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}else{
			$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}
		
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['date_dis'].'</td>';
	    $html .= '</tr>';
	    if($Quotation_data[0]['delivery_challan_no']!='0' && $Quotation_data[0]['delivery_challan_no']!='')
	    {
	    	  $html .= '<tr>';
		  
    	$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">DC No. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['delivery_challan_no'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['delivery_challan_no_date'].'</td>';
		$html .= '</tr>';

	    }
	    if($Quotation_data[0]['order_no']!='0' && $Quotation_data[0]['order_no']!='')
	    {
	    		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['order_no'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['order_no_date'].'</td>';
		$html .= '</tr>';

	    }

	if($Quotation_data[0]['lr_no']!='0' && $Quotation_data[0]['lr_no']!='')
	{
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['lr_no'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['l_r_no_date'].'</td>';
		$html .= '</tr>';

	}

		if($Quotation_data[0]['despatch_to']!='0' && $Quotation_data[0]['despatch_to']!='')
		{
			$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['despatch_to'].'</td>';
		
		$html .= '</tr>';

		}

		

		//$html .= '<tr>';
		
		//$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

		//$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
		//$html .= '</tr>';

		if($Quotation_data[0]['payment_type']=="Advance")
		{
			
			$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Advance Payment Type </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['advance_payment_type'].'</td>';
	$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
		$html .= '</tr>';
		}
		//$html.='</table><table style="width:100%;">';
		$payment_type = $Quotation_data[0]['payment_type'];
		
        if($payment_type=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Due Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment_type=="cheque")
		{
			//$cheque_amount=$this->Quotation_with_dis_Print_return($id);
			//$cheque_amount=0;
			$cheque_amount=$Quotation_data[0]['cheque_amount'];
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		//$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		//$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			/*$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';

		$html .= '</tr>';	*/
		}
		elseif($payment_type=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['branch'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="Advance")
		{
			$apt = $Quotation_data[0]['advance_payment_type'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		//$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		//$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			/*$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';

		$html .= '</tr>';	*/
		}
		elseif($apt=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['branch'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}
		
		
		
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<table style="width:100%;">';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Account Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bheru industrial suppliers</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Name</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kotak Mahindra Bank</td>';

         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Canara Bank</td>';

        $html .= '</tr>';
       
$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account No</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">7512881257</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">120002525799</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account Type</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Current Account</td>';
$html .= '</tr>';

$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Branch</td>';
       // $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Chennai Egmore</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kilpauk, Chennai</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">IFSC Code</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">KKBK0008513</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">CNRB0001650</td>';
$html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
		$html .= '</div>';
		
		
		$check_crate=$check_srate=$check_irate=false;
foreach($add_items_manage as $key2 => $I_value)
		{
			if($I_value['crate']=='0' || $I_value['crate']=='')
			{
				
			}
			else
			{
				$check_crate=true;
				break;
			}
		}
		foreach($add_items_manage as $key3 => $I_value)
		{
			if($I_value['srate']=='0' || $I_value['srate']=='')
			{
				
			}
			else
			{
				$check_srate=true;
				break;
			}
		}
		foreach($add_items_manage as $key3 => $I_value)
		{
			if($I_value['irate']=='0' || $I_value['irate']=='')
			{
				
			}
			else
			{
				$check_irate=true;
				break;
			}
		}
		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';

		//$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Part No</td>';

		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate('.$Quotation_data[0]['price_type'].')</td>';
		
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
		//$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:2px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
		
		if($check_irate)
		{
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
}

		if($check_crate)
		{
			$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
		}
		
if($check_srate)
		{
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
}

$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Del Period</td>';

		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';
		$total_discount=$total_iamount=$total_camount=$total_samount=$total_gstamount=0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rand_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['hsn'].'</td>';
			//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['part_no'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
			$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
				
					//$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis'],2).'</td>';
				
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';
					if($check_irate)
		{
				$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
			}
if($check_crate)
		{
					$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['crate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['camount'],2).' </td>';
}
if($check_srate)
		{

				$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['srate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['samount'],2).' </td>';

}
	$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['del_period'].'</td>';
				
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
				
				
			$html .= '</tr>';	
			$sum_ += $I_value['total'];			
			$sum +=  $I_value['gross'];	
			$total_discount+=$I_value['dis'];	
			$total_iamount+=$I_value['iamount'];
			$total_camount+=$I_value['camount'];
			$total_samount+=$I_value['samount'];
		}
		$total_gstamount=$total_iamount+$total_camount+$total_samount;
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
		   //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
			
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_discount,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
			$html .= '</tr>';	
if($check_irate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
if($check_crate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082; "></td>';
			$html .= '</tr>';	

			$p_f = '';
			$ed = '';
			if(!empty($Quotation_data[0]['p_f'])){
				if($Quotation_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$per_symbol='';
					if(is_numeric($Proforma_data[0]['p_f']))
					{
                     $per_symbol='%';
					}
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
                      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$p_f_percentage = $Quotation_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">P&F '.$Quotation_data[0]['p_f'].$per_symbol.'</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($Quotation_data[0]['ed'])){
				if($Quotation_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $Quotation_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">ED '.$Quotation_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
					$ed = $ed_new_width;
				}
			}

			
			
			if(!empty($Quotation_data[0]['Quotation_tax'])){
                       if($Quotation_data[0]['ales_tax'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'VAT '.$Quotation_data[0]['Quotation_tax'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['Quotation_tax'];
			}

}else if(!empty($Quotation_data[0]['cst'])){
if($Quotation_data[0]['cst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'CST '.$Quotation_data[0]['cst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['cst'];
			}
}
else if(!empty($Quotation_data[0]['gst'])){
if($Quotation_data[0]['gst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'GST '.$Quotation_data[0]['gst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['gst'];
			}
}

			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $GstQuotation_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_+$total_gstamount;
$grand_total__ = $all_get_vals+$new_width_;
			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}
if($GstQuotation_tax!='')
{
	

            $html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">'.$GstQuotation_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
			$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
	
			$html .= '</tr>';	
		}

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
			$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
			
			$html .= '</tr>';	

if($check_crate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">CGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_srate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">SGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_irate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">IGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}

			$Freight = '';
			$Insurance = '';
			if(!empty($Quotation_data[0]['freight'])){
				if($Quotation_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$Quotation_data[0]['freight'].'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					$Freight = $Quotation_data[0]['freight'];
				}
			}

			if(!empty($Quotation_data[0]['insurance'])){
				if($Quotation_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($Quotation_data[0]['insurance'],2).'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$Insurance = $Quotation_data[0]['insurance'];
				}
			}
			$g_t = $all_get_vals+$new_width_+$Insurance+$Freight+$total_gstamount;
			
			$val_m_p = explode('.', number_format($g_t,2));
			
				$main_val_c = '';

				if($val_m_p[1] >= '50'){
					$main_val = '100'-$val_m_p[1];
					$dis_roung_off = '(+) 0.'.$main_val;
					$main_val_c = $main_val;
				}else{
					$main_val = $val_m_p[1];
					$dis_roung_off = '(-) 0.'.$main_val;
					$main_val_c = $main_val;
				}	
				$border = '';
				if($main_val_c == '00'){
					$border = 'border-top:1px solid #4B0082;';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Round Off</td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
					$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td colspan="6" style="padding:2px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			$html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		$html .= '</table>';

		$html .= '<br/>';
       /* $html.='<h3>OUR TEAM</h3>';
		$html.='<table>';

		$html.='<tr><td>Category</td><td>Name</td></tr>';
     //$our_team=array("");
		$html.='<tr><td>AIR COMPRESSORS, AIR DRYERS,AIR CHILLERS, HYDRAULICS,PNEUMATICS ,VACUUM PRODUCTS,SHIPPING /MARINE PRODUCTS etc..</td><td>D.PRAMOD</td></tr>';
		$html.='<tr><td>WEBSITE DESIGNING & DEVELOPMENT,E-COMMERCE WEBSITE, SEO GOOGLE PROMOTION ON 1ST PAGE, CUSTOMISED ERP SOFTWARE ,ADVERTISEMENT CONSULTANT </td><td>DEEPAK RAWAL</td></tr>';
		$html.='<tr><td>HOME AUTOMATION</td><td>M.R .KRISHNAN</td></tr>';
		$html.='<tr><td>CARPETS & VINYL FLOORIONG</td><td>MOHAMED THAMEEM</td></tr>';
		$html.='<tr><td>MOBILE</td><td>AMIT HEMDEV</td></tr>';
		$html.='<tr><td>CORPORATE TRAINING </td><td>ABHISHEK SIROYA</td></tr>';
		$html.='<tr><td>BAKERS</td><td>MEHAL SAKARIA</td></tr>';
		$html.='<tr><td>CIVIL CONTRACTOR</td><td>J.FAREED JAMAN</td></tr>';
		$html.='<tr><td>DAIRY FARM PRODUCTS</td><td>N.SUMITHRA</td></tr>';
		$html.='<tr><td>AUTOMOTIVE</td><td>P.SAKTHIVEL</td></tr>';
		$html.='<tr><td>UPS/INVERTOR</td><td>ARUL SHANKARAN</td></tr>';
		$html.='<tr><td>CHARTERED ACCOUNTANT</td><td>KARTIK RAGAVENDAR R</td></tr>';
		$html.='<tr><td>AUDIO VISUAL EQUIPMENTS</td><td>SRINIVASAN BALARAMAN</td></tr>';
		$html.='<tr><td>PLYWOOD AND TIMBER</td><td>MUKUND KHEMKA</td></tr>';
		$html.='<tr><td>INTERIOR DESIGNER</td><td>MAMATA LADDHA</td></tr>';
		$html.='<tr><td>ELECTRICALS</td><td>SANJAY JAIN</td></tr>';
		$html.='<tr><td>UPVC WINDOWS</td><td>VARUN MOHTA</td></tr>';


		$html.='<tr><td>ADVOCATE</td><td>SUNDARA PANDYA RAJA</td></tr>';
		$html.='<tr><td>TRAVEL</td><td>VIKRAM CHAND</td></tr>';
		$html.='<tr><td>SILVER JEWELLEY</td><td>AKSHAY CHHAALANI</td></tr>';
		$html.='<tr><td>WALLPAPER</td><td>KALPANA MOORTHY</td></tr>';
		$html.='<tr><td>DIAMOND JEWELLERY</td><td>SATHISH GULECHA</td></tr>';
		$html.='<tr><td>AIR CONDITIONING</td><td>VIJAY KUMAR</td></tr>';
		$html.='<tr><td>BAG MANUFACTURERS</td><td>PADAM JAIN</td></tr>';
		$html.='<tr><td>GENERAL INSURANCE</td><td>HARI BABU R</td></tr>';
		$html.='<tr><td>FIRE FIGHTING &  DETECTION SYSTEMS</td><td>MANI ASHOK KUMAR</td></tr>';
		$html.='<tr><td>RO WATER SYSTEM</td><td>MOHAMMED SAMEER</td></tr>';
		$html.='<tr><td>IT HARDWARE</td><td>CHIRAG SETHIA</td></tr>';
		$html.='<tr><td>INVITATION CARDS</td><td>DEVANSH JAIN</td></tr>';
		$html.='<tr><td>CCTV</td><td>P.SRINIVASAN</td></tr>';
		$html.='<tr><td>LIGHTTING</td><td>VIMAL KUMAR</td></tr>';
		$html.='<tr><td>TILES & SANITARYWARE</td><td>PAWAN KOTHARI</td></tr>';
		$html.="<tr><td>MEN'S WEAR</td><td>KUNAL R JAIN</td></tr>";
		$html.='<tr><td>GOLD JEWELLERY</td><td>M.PANKAJ KUMAR</td></tr>';
		$html.='<tr><td>WEALTH BUILDER FINESERV</td><td>K KUMARAGURU</td></tr>';
		$html.='<tr><td>PHOTOGRAPHY</td><td>RAKESH REDDY</td></tr>';
		$html.='<tr><td>ARCHITECT</td><td>SIDDARTH LULLA</td></tr>';
        
        $html.='<tr><td>SCIENTIFIC EQUIPMENTS & CHEMICALS</td><td>M.P PARAMESHWAR</td></tr>';
        $html.='<tr><td>TAPE MANUFACTURER</td><td>SAILESH</td></tr>';
        $html.='<tr><td>CLC BLOCKS</td><td>MOHAMMED IJAZ</td></tr>';
      

		$html.='</table><br/>';*/


		if($Quotation_data[0]['n_b']!='0')
		{
		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;"> '.$Quotation_data[0]['n_b'].'</div>';
		}
		$html .= '</div>';

		/*$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';*/

		$html .= '<div id="Business_Terms">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($Quotation_data[0]['discount'] == '0' || $Quotation_data[0]['discount'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Discount : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['discount'].'</div>';
		}
		if($Quotation_data[0]['p_f'] == '0' || $Quotation_data[0]['p_f'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">P&F : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['p_f'].'</div>';
		}

		if($Quotation_data[0]['excise_duty'] == '0' || $Quotation_data[0]['excise_duty'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Excise Duty : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['excise_duty'].'</div>';
		}

		if($Quotation_data[0]['cess'] == '0' || $Quotation_data[0]['cess'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">CESS : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['cess'].'</div>';
		}

		if($Quotation_data[0]['sales_tax'] == '0' || $Quotation_data[0]['sales_tax'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Sales Tax : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['sales_tax'].'</div>';
		}

		if($Quotation_data[0]['payment_status'] == '0' || $Quotation_data[0]['payment_status'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Payment : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['payment_status'].'</div>';
		}

		if($Quotation_data[0]['freight'] == '0' || $Quotation_data[0]['freight'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Freight : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['freight'].'</div>';
		}

		if($Quotation_data[0]['validity'] == '0' || $Quotation_data[0]['validity'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Validity : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['validity'].'</div>';
		}

		if($Quotation_data[0]['cst'] == '0' || $Quotation_data[0]['cst'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">CST : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['cst'].'</div>';
		}

		if($Quotation_data[0]['mepz_zone'] == '0' || $Quotation_data[0]['mepz_zone'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">MEPZ Zone : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['mepz_zone'].'</div>';
		}

		if($Quotation_data[0]['green_card'] == '0' || $Quotation_data[0]['green_card'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">Green Card : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['green_card'].'</div>';
		}

		if($Quotation_data[0]['sez_zone'] == '0' || $Quotation_data[0]['sez_zone'] == ''){

		}else{
			$html .= '<div style="width:30%;float:left;">SEZ Zone : </div>';
			$html .= '<div style="width:8%;float:left;"></div>';
			$html .= '<div style="width:60%;float:left;">'.$Quotation_data[0]['sez_zone'].'</div>';
		}

		

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:5%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;"> '.$company_details[0]['mobile_number'].' </div>';
		$html .= '</div>';
		$html .= '</div>';
       //echo $html;exit;
		$mpdf->WriteHTML($html);
		 if($type==true)
        {
        $pdf_ = $mpdf->Output('Quotation.pdf','S');
        return $pdf_;
        }
        else
        {
        	$this->add_user_activity('Quotation',' A Quotation with No '.$Quotation_data[0]['num_form'].' Pdf is Viewed');
        	$mpdf->Output();
        }
		
	}


	


/*----------------------return------------------------------------------*/
public function Quotation_with_dis_Print_return($id){
		$Quotation_data = $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$Quotation_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rand_code = "'.$Quotation_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$Quotation_data[0]['for'].' ');
		
		ob_end_clean();
		//include("./MPDF54/mpdf.php");
		//require './config.php';
		ini_set('memory_limit','1280M');
		//$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		//$mpdf->debug = true;
		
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
			border:0px solid #4B0082;
			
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
			border:0px solid #4B0082;
		}
		td{
			border:1px solid #4B0082;
			padding:3px;
		}

		#header {width: 100%;position:relative;border:1px solid #0f3945;border-bottom:0px;}
			#header .logoleft {float:left;width:32%;display: inline-block;border-bottom:0px;}
			#header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
			#header .heading h1 {font-size:18px;text-align:center;}
			#header .heading p {font-size :14px;margin:5px;}
			#header .detailsright {float:right;width:66%;display:inline-block;border-left:1px solid #0f3945;border-bottom:0px;}
		
		</style>';
		
		$html = '<br/>';
		$html .= '<br/>';
		
		$html .= '<h1 style="text-align:center;">TAX Quotation</h1>';
		

		$html .= '<div id="top_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #4B0082;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
			$html .= '<tr>';
			
			$html .= '<td style="width:50%;">TIN No.: '.$company_details[0]['tin_number'].'</td>';
			$html .= '<td style="width:50%;">Phone : '.$company_details[0]['landline_number'].'</td>';
			
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">CST : '.$company_details[0]['cst_number'].'</td>';
			$html .= '<td style="width:50%;">Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;" colspan="2">'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			
			//$html .= '<tr>';
			//$html .= '<td style="width:100%;" colspan="2">'.$company_details[0]['address2'].'</td>';
			//$html .= '</tr>';

		$html .= '</table>';
		
		$html .= '</div>';

		$html .= '<div id="left_div" style="width:100%;">';
		
		$html .= '<div style="width:100%;border:1px solid #4B0082;">';


		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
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
			if($c_d_value['tin_number'] == ''){
				$tin_number = '';
			}else{
				$tin_number = $c_d_value['tin_number'];
			}
if($c_d_value['cst_number'] == ''){
$cst_number_ = '';
}else{
$cst_number_ = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CST No. '.$c_d_value['cst_number'];
}
			$html .= '<tr>';
			$html .= '<td>';
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/><br/>';
			$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:50%;">Party TIN : '.$tin_number.$cst_number_.'</h4>';

			$html .= '</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">Quotation No.</td>';
		if($Quotation_data[0]['ond_or_new'] == 'New'){
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}else{
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['date_dis'].'</td>';
	    $html .= '</tr>';
	    $html .= '<tr>';
		  
    	$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['delivery_challan_no'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['delivery_challan_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['order_no'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['order_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['lr_no'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['l_r_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['despatch_to'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['payment_type'].'</td>';
		$html .= '</tr>';
		
		$payment_type = $Quotation_data[0]['payment_type'];
		
        if($payment_type=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment_type=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['cheque_amount'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';

		$html .= '</tr>';	
		}
		elseif($payment_type=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="Advance")
		{
			$apt = $Quotation_data[0]['advance_payment_type'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';

		$html .= '</tr>';	
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}
		
		
		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';
		
		$html .= '<br/>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$Quotation_data[0]['price_type'].')</td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$Quotation_data[0]['price_type'].')</td>';
		
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:5px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$Quotation_data[0]['price_type'].')</td>';
		
		
		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';

		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rand_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['rate'].'/-</td>';
			$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['total'].'/-</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';
				if($I_value['with_dis'] == '0'){
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['total'].'/-</td>';
				}else{
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['with_dis'].'/-</td>';
				}
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis_price'].'/-</td>';
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
				
				if($I_value['with_dis'] == '0'){
					$totl_with = $I_value['total'];
				}else{
					$totl_with = $I_value['with_dis'];
				}
			$html .= '</tr>';	
			$sum_ += $I_value['total'];			
			$sum += $totl_with;			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
		
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sum_.'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$sum.'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$dis_price.'/-</td>';
			$html .= '</tr>';	


			$p_f = '';
			$ed = '';
			if(!empty($Quotation_data[0]['p_f'])){
				if($Quotation_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$p_f_percentage = $Quotation_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">P&F '.$Quotation_data[0]['p_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$p_f_new_width.'/-</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($Quotation_data[0]['ed'])){
				if($Quotation_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $Quotation_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">ED '.$Quotation_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$ed_new_width.'/-</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
					$ed = $ed_new_width;
				}
			}

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			
			if(!empty($Quotation_data[0]['Quotation_tax'])){
                       if($Quotation_data[0]['Quotation_tax'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'VAT '.$Quotation_data[0]['Quotation_tax'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['Quotation_tax'];
			}

}else if(!empty($Quotation_data[0]['cst'])){
if($Quotation_data[0]['cst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'CST '.$Quotation_data[0]['cst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['cst'];
			}
}
else if(!empty($Quotation_data[0]['gst'])){
if($Quotation_data[0]['gst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'GST '.$Quotation_data[0]['gst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['gst'];
			}
}

			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $GstQuotation_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_;

			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">'.$GstQuotation_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
	
			$html .= '</tr>';	

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$grand_total_.'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
			
			$html .= '</tr>';	



			$Freight = '';
			$Insurance = '';
			if(!empty($Quotation_data[0]['freight'])){
				if($Quotation_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$Quotation_data[0]['freight'].'/-</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					$Freight = $Quotation_data[0]['freight'];
				}
			}

			if(!empty($Quotation_data[0]['insurance'])){
				if($Quotation_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$Quotation_data[0]['insurance'].'/-</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$Insurance = $Quotation_data[0]['insurance'];
				}
			}
			$g_t = $all_get_vals+$new_width_+$Insurance+$Freight;
			
			$val_m_p = explode('.', number_format($g_t,2));
			
				$main_val_c = '';

				if($val_m_p[1] >= '50'){
					$main_val = '100'-$val_m_p[1];
					$dis_roung_off = '(+) 0.'.$main_val;
					$main_val_c = $main_val;
				}else{
					$main_val = $val_m_p[1];
					$dis_roung_off = '(-) 0.'.$main_val;
					$main_val_c = $main_val;
				}	
				$border = '';
				if($main_val_c == '00'){
					$border = 'border-top:1px solid #4B0082;';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Round Off</td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">'.round($grand_tol).'/-</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		
		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">N.B. '.$Quotation_data[0]['n_b'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

	return number_format(round($grand_tol),2);
	}



	public function Quotation_without_dis_Print_return($id){
		$Quotation_data = $this->db->select('SELECT * FROM gst_quotation WHERE gst_quotation_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$Quotation_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rand_code = "'.$Quotation_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$Quotation_data[0]['for'].' ');
	
		ob_end_clean();
		//include("./MPDF54/mpdf.php");
		//require './config.php';
		ini_set('memory_limit','1280M');
		//$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		//$mpdf->debug = true;
		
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
			border:0px solid #4B0082;
			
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
			border:0px solid #4B0082;
		}
		td{
			border:1px solid #4B0082;
			padding:3px;
		}
		
		</style>';
		
		$html = '<br/>';
		$html .= '<br/>';
		
		$html .= '<h1 style="text-align:center;">TAX Quotation</h1>';
		

		$html .= '<div id="left_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #4B0082;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
			$html .= '<tr>';
			
			$html .= '<td style="width:50%;">TIN No.: '.$company_details[0]['tin_number'].'</td>';
			$html .= '<td style="width:50%;">Phone : '.$company_details[0]['landline_number'].'</td>';
			
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">CST : '.$company_details[0]['cst_number'].'</td>';
			$html .= '<td style="width:50%;">Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;" colspan="2">'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			
		//	$html .= '<tr>';
			//$html .= '<td style="width:100%;" colspan="2">'.$company_details[0]['address2'].'</td>';
			//$html .= '</tr>';

		$html .= '</table>';
		
		$html .= '</div>';

		$html .= '<div id="left_div" style="width:100%;">';
		
		$html .= '<div style="width:100%;border:1px solid #4B0082;">';


		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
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
			if($c_d_value['tin_number'] == ''){
				$tin_number = '';
			}else{
				$tin_number = $c_d_value['tin_number'];
			}
			$html .= '<tr>';
			$html .= '<td>';
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/><br/>';
			$html .= '<h4 style="text-align:right;display:inline-block;">Party TIN : '.$tin_number.'</h4>';
			$html .= '</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<div id="right_div" style="width:100%;margin-left:0%;border:1px solid #4B0082;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">Quotation No.</td>';
		if($Quotation_data[0]['ond_or_new'] == 'New'){
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}else{
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$Quotation_data[0]['num_form'].'</td>';
		}	
	
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['date_dis'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['delivery_challan_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['delivery_challan_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['order_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['order_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$Quotation_data[0]['lr_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['l_r_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['despatch_to'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment Type</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['payment'].'</td>';
		$html .= '</tr>';
		
		
$payment_type = $Quotation_data[0]['payment_type'];
		
        if($payment_type=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment_type=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['cheque_amount'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>'; //phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>'; //phani
		$html .= '</tr>';	
		
			$html .= '<tr>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>'; //phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>'; //phani

		$html .= '</tr>';	
		}
		elseif($payment_type=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="Advance")
		{
			$apt = $Quotation_data[0]['advance_payment_type'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['branch'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';//phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['city'].'</td>';//phani
		$html .= '</tr>';	
		
			$html .= '<tr>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';//phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['state'].'</td>';//phani

		$html .= '</tr>';	
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$Quotation_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$Quotation_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';
		
		$html .= '<br/>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$Quotation_data[0]['price_type'].')</td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$Quotation_data[0]['price_type'].')</td>';

		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rand_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.round($I_value['rate'],2).'/-</td>';
			$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.round($I_value['total'],2).'/-</td>';

		


			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			if($add_items_manage[0]['dis'] == '0'){
				
				$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.round($sum,2).'/-</td>';
				
			}else{
				$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.round($sum,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;">'.round($dis_price,2).'</td>';
				$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.round($with_dis,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
				
			}

			$html .= '</tr>';	
			
			$p_f = '';
			$ed = '';
			if(!empty($Quotation_data[0]['p_f'])){
				if($Quotation_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';


					$p_f_percentage = $Quotation_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
						
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;">P&F '.$Quotation_data[0]['p_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.round($p_f_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($Quotation_data[0]['ed'])){
				if($Quotation_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';

					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $Quotation_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;">ED '.$Quotation_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.round($ed_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$ed = $ed_new_width;
				}
			}


			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			
if(!empty($Quotation_data[0]['Quotation_tax'])){
                       if($Quotation_data[0]['Quotation_tax'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'VAT '.$Quotation_data[0]['Quotation_tax'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['Quotation_tax'];
			}

}else if(!empty($Quotation_data[0]['cst'])){
if($Quotation_data[0]['cst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'CST '.$Quotation_data[0]['cst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['cst'];
			}
}
else if(!empty($Quotation_data[0]['gst'])){
if($Quotation_data[0]['gst'] == '0'){
				$GstQuotation_tax = '';
				$GstQuotation_tax_s = '0';
			}else{
				$GstQuotation_tax = 'GST '.$Quotation_data[0]['gst'].'%';
				$GstQuotation_tax_s = $Quotation_data[0]['gst'];
			}
}
			


			$all_get_vals = $p_f+$ed+$sum;
			$percentage = $GstQuotation_tax_s;
			$totle_sum = $all_get_vals;

			$new_width = ($percentage / 100) * $totle_sum;
				if(number_format($new_width,2) == '0.00'){
$new_width_ = '';

}else{
$new_width_ = number_format($new_width,2).'/-';
}
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;">'.$GstQuotation_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.$new_width_.'</td>';
			$html .= '</tr>';	

			$html .= '<tr>';
			$grand_total = $all_get_vals+$new_width;
			$html .= '<td colspan="4" style="border-bottom:0px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.number_format($grand_total,2).'/-</td>';
			$html .= '</tr>';
			
			$Freight = '';
			$Insurance = '';
			if(!empty($Quotation_data[0]['freight'])){
				if($Quotation_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';
					$grand_total = $all_get_vals+$new_width;
					$html .= '<td colspan="4" style="border-bottom:0px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.number_format($Quotation_data[0]['freight'],2).'/-</td>';
					$html .= '</tr>';
					$Freight = $Quotation_data[0]['freight'];
				}
			}

			if(!empty($Quotation_data[0]['insurance'])){
				if($Quotation_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$grand_total = $all_get_vals+$new_width;
					$html .= '<td colspan="4" style="border-bottom:0px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.number_format($Quotation_data[0]['insurance'],2).'/-</td>';
					$html .= '</tr>';
					$Insurance = $Quotation_data[0]['insurance'];
				}
			}

			$g_t = $all_get_vals+$new_width+$Insurance+$Freight;

			$val_m_p = explode('.', number_format($g_t,2));
			$main_val_c = '';
			if($val_m_p[1] >= '50'){
				$main_val = '100'-$val_m_p[1];
				$dis_roung_off = '(+) 0.'.$main_val;
				$main_val_c = $main_val;
			}else{
				$main_val = $val_m_p[1];
				$dis_roung_off = '(-) 0.'.$main_val;
				$main_val_c = $main_val;
			}
			$border = '';
			if($main_val_c == '00'){
				$border = 'border-top:1px solid #4B0082;';
			}else{

				$html .= '<tr>';
				$html .= '<td colspan="4" style="border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
				$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Round Off </td>';
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.$dis_roung_off.'/-</td>';
				$html .= '</tr>';
				$border = '';
			}
			
			$html .= '<tr>';
			
			$grand_total = $g_t;
			$html .= '<td colspan="4" style="border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_total)).'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;'.$border.'">GRAND TOTAL</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_total),2).'/-</td>';
			$html .= '</tr>';

		$html .= '</table>';
		$html .= '<br/>';

		
		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">N.B. '.$Quotation_data[0]['n_b'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

		return number_format(round($grand_total),2);
	}

/*-----------------------end return -------------------------------------------------*/
	function convert_number_to_words($number) {

    	$hyphen      = '-';
    	$conjunction = ' and ';
	    $separator   = ', ';
	    $negative    = 'negative ';
	    $decimal     = ' point ';
	    $dictionary  = array(
	        0                   => 'zero',
	        1                   => 'one',
	        2                   => 'two',
	        3                   => 'three',
	        4                   => 'four',
	        5                   => 'five',
	        6                   => 'six',
	        7                   => 'seven',
	        8                   => 'eight',
	        9                   => 'nine',
	        10                  => 'ten',
	        11                  => 'eleven',
	        12                  => 'twelve',
	        13                  => 'thirteen',
	        14                  => 'fourteen',
	        15                  => 'fifteen',
	        16                  => 'sixteen',
	        17                  => 'seventeen',
	        18                  => 'eighteen',
	        19                  => 'nineteen',
	        20                  => 'twenty',
	        30                  => 'thirty',
	        40                  => 'fourty',
	        50                  => 'fifty',
	        60                  => 'sixty',
	        70                  => 'seventy',
	        80                  => 'eighty',
	        90                  => 'ninety',
	        100                 => 'hundred',
	        1000                => 'thousand',
	        1000000             => 'million',
	        1000000000          => 'billion',
	        1000000000000       => 'trillion',
	        1000000000000000    => 'quadrillion',
	        1000000000000000000 => 'quintillion'
	    );

	    if (!is_numeric($number)) {
	        return false;
	    }

	    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
	        // overflow
	        trigger_error(
	            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
	            E_USER_WARNING
	        );
	        return false;
	    }

	    if ($number < 0) {
	        return $negative . convert_number_to_words(abs($number));
	    }

	    $string = $fraction = null;

	    if (strpos($number, '.') !== false) {
	        list($number, $fraction) = explode('.', $number);
	    }

	    switch (true) {
	        case $number < 21:
	            $string = $dictionary[$number];
	            break;
	        case $number < 100:
	            $tens   = ((int) ($number / 10)) * 10;
	            $units  = $number % 10;
	            $string = $dictionary[$tens];
	            if ($units) {
	                $string .= $hyphen . $dictionary[$units];
	            }
	            break;
	        case $number < 1000:
	            $hundreds  = $number / 100;
	            $remainder = $number % 100;
	            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
	            if ($remainder) {
	                $string .= $conjunction . $this->convert_number_to_words($remainder);
	            }
	            break;
	        default:
	            $baseUnit = pow(1000, floor(log($number, 1000)));
	            $numBaseUnits = (int) ($number / $baseUnit);
	            $remainder = $number % $baseUnit;
	            $string = $this->convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
	            if ($remainder) {
	                $string .= $remainder < 100 ? $conjunction : $separator;
	                $string .= $this->convert_number_to_words($remainder);
	            }
	            break;
	    }

	    if (null !== $fraction && is_numeric($fraction)) {
	        $string .= $decimal;
	        $words = array();
	        foreach (str_split((string) $fraction) as $number) {
	            $words[] = $dictionary[$number];
	        }
	        $string .= implode(' ', $words);
	    }

	    return $string;
	}
	public function company_name_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT city,company_name,tin_number,address,gst_number FROM customer_details WHERE c_d_id = :gst_quotation_id',array(':gst_quotation_id'=>$id));
		if(!empty($qt_data[0]['company_name'])){
			$value['company_name'] = $qt_data[0]['company_name'];
		}else{
			$value['company_name'] = 'N/A';
		}
if(!empty($qt_data[0]['tin_number'])){
			$value['tin_number'] = $qt_data[0]['tin_number'];
		}else{
			$value['tin_number'] = 'N/A';
		}
if(!empty($qt_data[0]['city'])){
			$value['city'] = $qt_data[0]['city'];
		}else{
			$value['city'] = 'N/A';
		}
		if(!empty($qt_data[0]['address'])){
			$value['address'] = $qt_data[0]['address'];
		}else{
			$value['address'] = 'N/A';
		}

		if(!empty($qt_data[0]['gst_number'])){
			$value['gst_number'] = $qt_data[0]['gst_number'];
		}else{
			$value['gst_number'] = 'N/A';
		}

		
		//print_r($value);exit;
		return $value;
	}

	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}

	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}

	public function company_details_(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details where c_d_id!="3"');
	}
public function Quotation_Save_old($data){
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
			$cheque_amount = '';
			$credit_advance_amount = $_POST['Credit_Advance_Amount'];
		}else if($_POST['payment'] == 'cash'){
			$payment = $data['payment'];
			$date_credit = $date_;
			$cheque_info_credit ='';
			$cheque_amount = '';
			$credit_advance_amount = '';
		}else{
			$payment = $data['payment'];	
			$cheque_amount = $data['cheque_amount'];	
			$date_credit = $date_;
			//$cheque_info_credit = $data['cheque_info_credit'];	
			$credit_advance_amount = '';
		}

		
        $arr = array(
			'num_form'					=>	$data['Bill_Number'],
			'date_'						=>	$date_,
			'date_and_time'				=>	$o_t_d,
			'date_dis'					=>	$data['Bill_Date'],
			'c_d_id'					=>	$data['c_d_id'],
			'rand_code'					=>	$data['rand_code'],
			'Quotation_tax'					=>	$data['Quotation_Tax'],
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
			'credit_advance_amount'		=>	$credit_advance_amount,
			'ond_or_new' 				=>	'New',
			'cheque_amount'				=> $cheque_amount,
			'bank_name'                 => $data['bank_name'],
			'branch'                 => $data['branch'],
			'city'                      => $data['city'],
			'state'                     => $data['State'] ,
			'cheque_number'             => $data['cheque_number'] ,
			'cheque_date'               => $data['cheque_date'],
            'amount_advance'            => $data['amount_advance'],
            'credit_card_number' => $data['credit_card_number'],
            'credit_card_name' => $data['credit_card_name'],
            'debit_card_name' => $data['debit_card_name'],
            'debit_card_number' => $data['debit_card_number'],     
            'payment_status'=>$data['payment_status'],
            'price_type'=>$data['price_type'],
            'gst'=>$data['gst']		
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
		
		
		$sql = "insert into `gst_quotation`(".$val1.")VALUES(".$val2.") ";
		
		
		$this->db->query($sql);
		$tin_number=$data['tin_number'];
		$c_d_id=$data['c_d_id'];
		$this->db->query("update customer_details set tin_number='$tin_number' where c_d_id='$c_d_id'");
		

			Session::set('Success','Quotation Successfully Saved..');
			header('Location:'.URL.'GstQuotation');
			exit();



			Session::set('Success','Quotation Successfully Saved..');
			header('Location:'.URL.'GstQuotation');
			exit();
			
	}
	public function Quotation_Save($data){
		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
	$next=explode("-",$_POST['next_quotation_date']);
	$next_quotation_date=$next[2].'-'.$next[1].'-'.$next[0];
		$credit_card_number=$debit_card_name=$debit_card_number=$credit_card_name=$advance_payment_type=$date_credit=$adv_date=$amount_advance='';
		if(isset($_POST['amount_advance']))
		{
$amount_advance=$_POST['amount_advance'];
		}
		if(isset($_POST['advance_payment_type']))
		{
$advance_payment_type=$_POST['advance_payment_type'];

		}
		if(isset($_POST['date_credit']))
		{
$date_credit=$_POST['date_credit'];
		}
		if(isset($_POST['adv_date']))
		{
$adv_date=$_POST['adv_date'];
		}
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
			$cheque_amount = '';
			$credit_advance_amount = $_POST['Credit_Advance_Amount'];
		}else if($_POST['payment'] == 'cash'){
			$payment = $data['payment'];
			$date_credit = $date_;
			$cheque_info_credit ='';
			$cheque_amount = '';
			$credit_advance_amount = '';
		}
       else if($_POST['payment'] =='debitcard')
        {
$payment = $_POST['payment'];	
$debit_card_name=$_POST['debit_card_name'];
$debit_card_number=$_POST['debit_card_number'];
        }
         else if($_POST['payment'] =='creditcard')
        {
$payment = $_POST['payment'];	
$credit_card_name=$_POST['credit_card_name'];
$credit_card_number=$_POST['credit_card_number'];
        }
		else{
			$payment = $data['payment'];	
			$cheque_amount = $data['cheque_amount'];	
			$date_credit = $date_;
			//$cheque_info_credit = $data['cheque_info_credit'];	
			$credit_advance_amount = '';
		}
if(isset($_POST['d_bank_name']))
{
$deposited_bank=$_POST['d_bank_name'];
}
else
{
$deposited_bank='';	
}
		
        $arr = array(
			'num_form'					=>	$data['Quotation_Number'],
			'date_'						=>	$date_,
			'date_and_time'				=>	$o_t_d,
			'date_dis'					=>	$data['Quotation_Date'],
			'c_d_id'					=>	$data['c_d_id'],
			'rand_code'					=>	$data['rand_code'],
			'Sales_tax'					=>	$data['Sales_Tax'],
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
			'credit_advance_amount'		=>	$credit_advance_amount,
			'ond_or_new' 				=>	'New',
			'cheque_amount'				=> $cheque_amount,
			'bank_name'                 => $data['bank_name'],
			'branch'                 => $data['branch'],
			'city'                      => $data['city'],
			'state'                     => $data['State'] ,
			'cheque_number'             => $data['cheque_number'] ,
			'cheque_date'               => $data['cheque_date'],
            'amount_advance'            => $amount_advance,
            'credit_card_number' => $credit_card_number,
            'credit_card_name' => $credit_card_name,
            'debit_card_name' => $debit_card_name,
            'debit_card_number' => $debit_card_number,     
            'payment_status'=>$data['payment_status'],
            'price_type'=>$data['price_type'],
            'gst'=>$data['gst']	,
            'advance_payment_type'=>$advance_payment_type,
            'adv_date'=>$adv_date,
            'deposited_bank'=>$deposited_bank,
            'tax_type'=>'1',
            'place_of_supply'=>$_POST['place_of_supply'],
            'email_subject_text'=>$_POST['email_subject_text'],
            'quotation_start_text'=>$_POST['quotation_start_text'],
            'next_quotation_date'=>$next_quotation_date,
            'validity'=>$_POST['validity'],
            'sez_zone'=>$_POST['sez_zone'],
            'mepz_zone'=>$_POST['mepz_zone'],
            'green_card'=>$_POST['green_card'],
            'del_period'=>$_POST['del_period'],
            'bank'=>$_POST['Select_Bank']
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
		
		
		$sql = "insert into `gst_quotation`(".$val1.")VALUES(".$val2.") ";
		
		//echo $sql;exit;
		$this->db->query($sql);
         $q_f_c_id = $this->db->lastInsertId();

         $this->add_user_activity('Quotation','A new Quotation is Created with No '.$data['Quotation_Number'].' ');
			$id = $q_f_c_id;
		$emails = $_POST['Customer_Details_'];
		foreach($emails as $key)
		{
			$abc = explode("---",$key);
			
			$keyx = $abc[2];
			$keyxx=$abc[4];
			
			$sql = "insert into `gst_quotation_mails`(`quotation_id`,`email`,`send_status`,`del_status`,`c_m_e_id`)VALUES('$id','$keyx','0','0','$keyxx') "; 
			
			//echo $sql;
            $this->db->query($sql);
		}

		$gst_number=$data['gst_number'];
		$c_d_id=$data['c_d_id'];
		$this->db->query("update customer_details set gst_number='$gst_number' where c_d_id='$c_d_id'");

		$c_d_id=$data['c_d_id'];
         
          $for=$_POST['For'];
          $this->db->query("delete from quotation_remainder where c_d_id='$c_d_id'");

		if($_POST['next_quotation_date']!='')
		{
          
          $remainder=array("c_d_id"=>$c_d_id,"for_"=>$for,"next_date"=>$next_quotation_date);
          $this->db->insert('quotation_remainder',$remainder);
		}
		
//exit;
			Session::set('Success','Quotation Successfully Saved..');
			header('Location:'.URL.'GstQuotation');
			exit();



			
			
	}

	public function Quotation_Max_Valus($For){
		
		if($For == ''){
			$count_sql="SELECT * FROM `gst_quotation` where gst_quotation_id>5117 AND gst_quotation_id!=5125 AND gst_quotation_id!=5126";
			
			$sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `gst_quotation` where gst_quotation_id>5117 AND gst_quotation_id!=5125 AND gst_quotation_id!=5126";
			
		}else{
			
			$count_sql="SELECT * FROM `gst_quotation` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  gst_quotation_id>5117 AND gst_quotation_id!=5125 AND gst_quotation_id!=5126";
			$sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `gst_quotation` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  gst_quotation_id>5117 AND gst_quotation_id!=5125 AND gst_quotation_id!=5126";
		
			
		}
		//echo $sql;die();
		$count=$this->db->select($count_sql);
             $dat = $this->db->select($sql);

if(count($count)==0)
{
return 0;
}
else
{
			return $dat[0]['MAX_VALUE'];
		}

	}

	public function daa_or_dp($for)
	{
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$for.' ');
		$va = 'BHERU';
		if($company_details[0]['company_name'] == 'DELTON PNEUMATICS'){
			$va = 'DP';
			return $va;
		}else if($company_details[0]['company_name'] == 'Delton Air Control'){
			$va = 'DAC';
			return $va;
		}
		else if($company_details[0]['company_name'] == 'Delton Automation System'){
			$va = 'DAS';
			return $va;
		}

	}

	function convert_number($number) 
	{ 
	    if (($number < 0) || ($number > 999999999)) 
	    { 
	    throw new Exception("Number is out of range");
	    } 

	    $Gn = floor($number / 1000000);  /* Millions (giga) */ 
	    $number -= $Gn * 1000000; 
	    $kn = floor($number / 1000);     /* Thousands (kilo) */ 
	    $number -= $kn * 1000; 
	    $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
	    $number -= $Hn * 100; 
	    $Dn = floor($number / 10);       /* Tens (deca) */ 
	    $n = $number % 10;               /* Ones */ 

	    $res = ""; 

	    if ($Gn) 
	    { 
	        $res .=  $this->convert_number($Gn) . " Million"; 
	    } 

	    if ($kn) 
	    { 
	        $res .= (empty($res) ? "" : " ") . 
	             $this->convert_number($kn) . " Thousand"; 
	    } 

	    if ($Hn) 
	    { 
	        $res .= (empty($res) ? "" : " ") . 
	            $this->convert_number($Hn) . " Hundred"; 
	    } 

	    $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
	        "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
	        "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
	        "Nineteen"); 
	    $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
	        "Seventy", "Eigthy", "Ninety"); 

	    if ($Dn || $n) 
	    { 
	        if (!empty($res)) 
	        { 
	            $res .= " "; 
	        } 

	        if ($Dn < 2) 
	        { 
	            $res .= $ones[$Dn * 10 + $n]; 
	        } 
	        else 
	        { 
	            $res .= $tens[$Dn]; 

	            if ($n) 
	            { 
	                $res .= "-" . $ones[$n]; 
	            } 
	        } 
	    } 

	    if (empty($res)) 
	    { 
	        $res = "zero"; 
	    } 

	    return $res; 
	} 

	function Quotation_data_get_gst($value)
	{
		$add_items_manage = $this->db->select('SELECT gross,iamount,camount,samount FROM add_items_manage WHERE rand_code = "'.$value.'" ');
		$total = $grand_total=0;
	    $total_i=$total_c=$total_s=0;
		
		foreach ($add_items_manage as $add_items_manage_value) {

			$total=$total+$add_items_manage_value['gross'];
			$total_i=$total_i+$add_items_manage_value['iamount'];
			$total_c=$total_c+$add_items_manage_value['camount'];

			$total_s=$total_s+$add_items_manage_value['samount'];
             $grand_total=$grand_total+$add_items_manage_value['gross']+$add_items_manage_value['iamount']+$add_items_manage_value['camount']+$add_items_manage_value['samount'];
		       
		}
		$sum['sum']=$total;
		$sum['sum_iamount']=$total_i;
		$sum['sum_samount']=$total_s;
		$sum['sum_camount']=$total_c;
		$sum['grand_total']=$grand_total;
		return $sum;
	}

	function Download_Excel_Customer_Wise_Report($data){

		include 'Classes/PHPExcel.php';
		include 'Classes/PHPExcel/Writer/Excel2007.php';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$count = 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'serial_no');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Comapny Name');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'GstIn');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Address');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Quotation_No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Quotation_Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'igst');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'cgst');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'sgst');
    	$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Received Amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Balance Amount');

		
		$date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);
		$c_d_id=$data['c_d_id'];
		$for=$data['for_'];
		if($data['from']!='' && $data['to']!='')
		{
			$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		}
		

			if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `gst_quotation` WHERE  c_d_id='".$c_d_id."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}
else
{
	$sql = "SELECT * FROM `gst_quotation` WHERE  c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}

//echo $sql;exit;
        $Quotations=$this->db->select($sql);
        $json='[';
        $first=true;
        $count=1;
        $total_grand_amount=$total_grand_received_amount=$total_grand_balance_amount=0;
        //exit;
        foreach($Quotations as $key=>$value)
        {
        	$Quotation_data_get_ = $this->Quotation_data_get_gst($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
              
              if(strtoupper($value['payment_type'])=='CHEQUE')
              {
               $amount_given=$value['cheque_amount'];
              }
              else if(strtoupper($value['payment_type'])=='CREDIT')
              {
               $amount_given=0;
              }
               else if(strtoupper($value['payment_type'])=='ADVANCE')
              {
               $amount_given=$value['amount_advance'];
              }
              else
              {
              	$amount_given=$Quotation_data_get_['grand_total'];
              }
              

              $balance_amount=$Quotation_data_get_['grand_total']-$amount_given;
              $total_grand_amount=$total_grand_amount+$Quotation_data_get_['grand_total'];

              $total_grand_received_amount=$total_grand_received_amount+$amount_given;
              $total_grand_balance_amount=$total_grand_balance_amount+$balance_amount;


              $cm = $count++;
					$ccm = $cm+1;

					$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $cm);
    	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['company_name']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name['gst_number']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $company_name['address']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $value['num_form']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $date_time_[0]);
    	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $Quotation_data_get_['sum_iamount']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $Quotation_data_get_['sum_camount']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, $Quotation_data_get_['sum_samount']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, $Quotation_data_get_['grand_total']);
    	$objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm, $amount_given);
    	$objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm, $balance_amount);

          }

/*$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm+1, '');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm+1, '');*/
    	if($total_grand_amount>0)
    	{
    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.($ccm+1),"TOTAL");
    	$objPHPExcel->getActiveSheet()->SetCellValue('J'.($ccm+1), $total_grand_amount);
    	$objPHPExcel->getActiveSheet()->SetCellValue('K'.($ccm+1), $total_grand_received_amount);
    	$objPHPExcel->getActiveSheet()->SetCellValue('L'.($ccm+1), $total_grand_balance_amount);

    	}

             
//exit;
    	
	
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/GstQuotationTax/GstQuotationTax_".date("d-m-Y").".xlsx");
		return "files/GstQuotationTax/GstQuotationTax_".date("d-m-Y").".xlsx";
		/*$json .= ']';
		echo $json;*/

	}

	public function data_display_customer_wise_repo($data)
	{
ini_set('max_execution_time','2000M');
$xlsxUrl=$this->Download_Excel_Customer_Wise_Report($data);
		//$xlsxUrl='';
					$c_d_id=$data['c_d_id'];
		$for=$data['for_'];

		$date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);

		if($data['from']!='' && $data['to']!='')
		{
			$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		}

if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `gst_quotation` WHERE  c_d_id='".$c_d_id."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}
else
{
	$sql = "SELECT * FROM `gst_quotation` WHERE c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}
			
			//echo $sql;exit;
        $Quotations=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($Quotations);exit;
        foreach($Quotations as $key=>$value)
        {
        	$Quotation_data_get_ = $this->Quotation_data_get_gst($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
              
              if(strtoupper($value['payment_type'])=='CHEQUE')
              {
               $amount_given=$value['cheque_amount'];
              }
              else if(strtoupper($value['payment_type'])=='CREDIT')
              {
               $amount_given=0;
              }
               else if(strtoupper($value['payment_type'])=='ADVANCE')
              {
               $amount_given=$value['amount_advance'];
              }
              else
              {
              	$amount_given=$Quotation_data_get_['grand_total'];
              }
              

              $balance_amount=$Quotation_data_get_['grand_total']-$amount_given;
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
			$json .= '"gst_number":"'.$company_name['gst_number'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"Quotation_no":"'.$value['num_form'].'", ';
		
			
			if($_for_get == 'DELTON PNEUMATICS'){
				$json .= '"for_":"DP", ';
			}else if($_for_get == 'Delton Air Control'){
				$json .= '"for_":"DAC", ';
			}
			else if($_for_get == 'Delton Automation System'){
				$json .= '"for_":"DAS", ';
			}
			$json.='"amount":"'.$Quotation_data_get_['grand_total'].'",';
			$json.='"igst":"'.$Quotation_data_get_['sum_iamount'].'",';
			$json.='"cgst":"'.$Quotation_data_get_['sum_camount'].'",';
			$json.='"sgst":"'.$Quotation_data_get_['sum_samount'].'",';
			$json.='"received_amount":"'.$amount_given.'",';
			$json.='"balance_amount":"'.$balance_amount.'",';
			$json.='"xlsxUrl":"'.$xlsxUrl.'"';
			$json.='}';

        }
        $json.=']';
        echo $json;
	}

public function data_display_total_days_repo($data){
		$Tax_Type = $data['Tax_Type'];
		$Tax=$data['Tax'];
		$For_ = $data['For_'];
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		//echo $date_one_;
		//echo $date_two_;exit;
		$json = '[';
		$first = true;
		$tax_query='';

		 if($Tax=='all')
	{
		$tax_query='';
	}
	else if($Tax=='5')
		{
			if($data['Tax_Type'] == 'Total_Amount'){
$tax_query="and (`Quotation_tax`='5' or `cst`='5' or `Quotation_tax`='VAT 5% Extra')";
}
elseif($data['Tax_Type'] == 'CST'){
$tax_query="and `cst`='5'";
	}
	elseif($data['Tax_Type'] == 'VAT'){
$tax_query="and (`Quotation_tax`='5' or `Quotation_tax`='VAT 5% Extra')";
	}
}
else if($Tax=='14.5')
		{
			if($data['Tax_Type'] == 'Total_Amount'){
$tax_query="and (`Quotation_tax`='14.5' or `cst`='14.5' or `Quotation_tax`='VAT 14.5% Extra')";
}
elseif($data['Tax_Type'] == 'CST'){
$tax_query="and `cst`='14.5'";
	}
	elseif($data['Tax_Type'] == 'VAT'){
$tax_query="and (`Quotation_tax`='14.5' or `Quotation_tax`='VAT 14.5% Extra')";
	}
}

if($Tax=='0')
		{

		$sql = "SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`Quotation_tax`,`num_form` FROM `gst_quotation` WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND Quotation_tax = '0' AND  cst='0' AND  `for` = '".$data['For_']."'";
			//echo $sql;die();
			$quotation_save = $this->db->select($sql.' '.$tax_query);
			//echo $sql.' '.$tax_query;exit;	
       }

		
		else if($data['Tax_Type'] == 'Total_Amount'){
			
			$sql = "SELECT * FROM `gst_quotation` WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND `for` = '".$data['For_']."'";
			//echo $sql;die();
			$quotation_save = $this->db->select($sql.' '.$tax_query);
		}elseif($data['Tax_Type'] == 'CST'){
			
			$sql = "SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`cst`,`num_form` FROM gst_quotation WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND cst != 0 AND `for` = '".$data['For_']."'";
			//echo $sql;die();
			$quotation_save = $this->db->select($sql.' '.$tax_query);
		}elseif($data['Tax_Type'] == 'VAT'){
			$sql = "SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`Quotation_tax`,`num_form` FROM `gst_quotation` WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND Quotation_tax != 0 AND `for` = '".$data['For_']."'";
			//echo $sql;die();
			$quotation_save = $this->db->select($sql.' '.$tax_query);
		}

	
		//echo $sql.' '.$tax_query;exit;

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		foreach ($quotation_save as $key => $value) {

			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
			$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
			
			if($_for_get == 'DELTON PNEUMATICS'){
				$json .= '"for_":"DP", ';
			}else if($_for_get == 'Delton Air Control'){
				$json .= '"for_":"DAC", ';
			}
			else if($_for_get == 'Delton Automation System'){
				$json .= '"for_":"DAS", ';
			}

			$json .= '"Code":"'.$value['rand_code'].'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

			if($data['Tax_Type'] == 'Total_Amount'){
				
				if($value['cst'] == '0'){
					$json .= '"cst_tax":"0", ';
				}else{
					$tax_val = $value['cst'];				
					$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
					$cst_count_ += number_format($Quotation_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
				}

				if($value['Quotation_tax'] == '0'){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['Quotation_tax'];				
					$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
					$vat_count_ += round($Quotation_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
				}	
				
				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
				
				
				$total_amount_ += $Quotation_data_get_;

				$vat_count_all += $Quotation_data_get_;

			}elseif($data['Tax_Type'] == 'CST'){
				$tax_val = $value['cst'];				
				$Quotation_data_get_m = ($value['cst'] / 100) * $Quotation_data_get_;
				$cst_count_ += number_format($Quotation_data_get_m,2);

				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_m,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';

				$json .= '"vat_tax":"No Info", ';
				$json .= '"vat_":"No Info", ';
				
				$total_amount_ += $Quotation_data_get_;

				$vat_count_all += $Quotation_data_get_m;	

			}elseif($data['Tax_Type'] == 'VAT'){
				$tax_val = $value['Quotation_tax'];				
				$Quotation_data_get_m = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$vat_count_ += round($Quotation_data_get_m, 2);

				$json .= '"cst_":"No Info", ';
				$json .= '"cst_tax":"No Info", ';

				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_m,2).' /-", ';
				$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
				
				$total_amount_ += $Quotation_data_get_;		
				
				$vat_count_all += $Quotation_data_get_m;		
			
			}

			$json .= '"Quotation_number":"'.$value['num_form'].'", ';
			if($data['Tax_Type'] == 'Total_Amount'){
				$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
				$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
			}else{

				$json .= '"total_amount_cst_or_vat":"Rs. '.number_format($total_amount_,2).'/-",';
			
			}
			
			$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';
		}


		$json .= ']';
		echo $json;
	}

	function Quotation_data_get($value)
	{
		$add_items_manage = $this->db->select('SELECT total,dis,with_dis,rand_code FROM add_items_manage WHERE rand_code = "'.$value.'" ');
		$total 		= 0;
		$with_dis 	= 0;
		$sum = '';
		foreach ($add_items_manage as $add_items_manage_value) {

			if($add_items_manage_value['dis'] == 0){
				$total += $add_items_manage_value['total'];
			}elseif($add_items_manage_value['dis'] != 0){
				$with_dis += $add_items_manage_value['with_dis'];
			}

			$sum = $total+$with_dis;
		}
		return $sum;
	}
function I_D_GET()
	{
		$val_ = $this->db->select('SELECT `gst_quotation_id`,`for`,`Quotation_number` FROM gst_quotation WHERE `for` = "3" ORDER BY gst_quotation_id ASC');
		foreach ($val_ as $key => $value) {
			$val_count = 1000+$key;
			$postData = array('num_form'=>$val_count,'ond_or_new'=>'Old No :- '.$value['Quotation_number']);
			$this->db->update('gst_quotation', $postData, "`gst_quotation_id` = '{$value['gst_quotation_id']}' ");
		}
	}
function data_display_total_month_repo($data)
	{
		$json = '[';
		$first = true;
	


		$y = $data['Select_Year']; 
		
		$m = date($data['Select_Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;
$subval=$data['SubVal'];
$xlsxUrl = $this->Download_Excel_Total_Month_Repo($data);
		

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `Quotation_tax` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`cst`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`Quotation_tax`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Quotation_tax = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`cst`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`Quotation_tax`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Quotation_tax != 0 AND Quotation_tax= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		foreach ($quotation_save as $key => $value) {

			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
			$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
			$json .= '"xlsxUrl":"'.$xlsxUrl.'",';
			if($_for_get == 'DELTON PNEUMATICS'){
				$json .= '"for_":"DP", ';
			}else if($_for_get == 'Delton Air Control'){
				$json .= '"for_":"DAC", ';
			}
			else if($_for_get == 'Delton Automation System'){
				$json .= '"for_":"DAS", ';
			}
			 

			$json .= '"Code":"'.$value['rand_code'].'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

			if($data['Tax_Type'] == 'Total_Amount'){
				
				if($value['cst'] == 0){
					$json .= '"cst_tax":"0", ';
				}else{
					$tax_val = $value['cst'];				
					$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
					$cst_count_ += round($Quotation_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
				}

				if($value['Quotation_tax'] == 0){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['Quotation_tax'];				
					$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
					$vat_count_ += round($Quotation_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
				}	
				
				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
				
				
				$total_amount_ += $Quotation_data_get_;

				$vat_count_all += $Quotation_data_get_;

			}elseif($data['Tax_Type'] == 'CST'){
				$tax_val = $value['cst'];				
				$Quotation_data_get_m = ($value['cst'] / 100) * $Quotation_data_get_;
				$cst_count_ += round($Quotation_data_get_m,2);

				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_m,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';

				$json .= '"vat_tax":"No Info", ';
				$json .= '"vat_":"No Info", ';
				
				$total_amount_ += $Quotation_data_get_;

				$vat_count_all += $Quotation_data_get_m;	

			}elseif($data['Tax_Type'] == 'VAT'){
				$tax_val = $value['Quotation_tax'];				
				$Quotation_data_get_m = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$vat_count_ += round($Quotation_data_get_m, 2);

				$json .= '"cst_":"No Info", ';
				$json .= '"cst_tax":"No Info", ';

				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_m,2).' /-", ';
				$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
				
				$total_amount_ += $Quotation_data_get_;		
				
				$vat_count_all += $Quotation_data_get_m;		
			
			}elseif($data['Tax_Type'] == 'NilTax'){
				
				if($value['cst'] == 0){
					$json .= '"cst_tax":"0", ';
				}else{
					$tax_val = $value['cst'];				
					$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
					$cst_count_ += round($Quotation_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
				}

				if($value['Quotation_tax'] == 0){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['Quotation_tax'];				
					$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
					$vat_count_ += round($Quotation_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
				}	
				
				$json .= '"amount_":"Rs. '.round($Quotation_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
				
				
				$total_amount_ += $Quotation_data_get_;

				$vat_count_all += $Quotation_data_get_;

			}

			$json .= '"Quotation_number":"'.$value['num_form'].'", ';
			if($data['Tax_Type'] == 'Total_Amount'){
				$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
				$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
			}else{

				$json .= '"total_amount_cst_or_vat":"Rs. '.number_format($total_amount_,2).'/-",';
			
			}
			
			$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';
		}

		$json .= ']';
		echo $json;

	}
	function payment_pending_data_display_total_days_repo($data)
	{

		$Tax_Type = $data['Tax_Type'];
		$For_ = $data['For_'];

		
		$date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'Customer'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		foreach ($quotation_save as $key => $value) {

			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $Quotation_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($cst_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}

			if($value['Quotation_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($vat_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			if($cheque_amount_main != $Quotation_data_get_chack_ && $cheque_amount_main < $Quotation_data_get_chack_ && $credit_advance_amount_ < $Quotation_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['credit_advance_amount'];
							
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['cheque_amount'];
							
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						
						$p_amt += $Quotation_data_get_chack_;
					}
					$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
					$json .= '"company_name":"'.$company_name['company_name'].'", ';
					$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
					$json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					$json .= '"credit_date":"'.$value['credit_date'].'", ';
					$json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
					$json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
					$json .= '"cheque_info":"'.$value['cheque_info'].'", ';
					
					if($_for_get == 'DELTON PNEUMATICS'){
						$json .= '"for_":"DP", ';
					}else if($_for_get == 'Delton Air Control'){
						$json .= '"for_":"DAC", ';
					}
					else if($_for_get == 'Delton Automation System'){
						$json .= '"for_":"DAS", ';
					}
					

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

					
						
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
						$cst_count_ += round($Quotation_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
					}

					if($value['Quotation_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['Quotation_tax'];				
						$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
						$vat_count_ += round($Quotation_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
					}
					
					$json .= '"amount_":"Rs. '.round($Quotation_data_get_chack,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
					
					
					$total_amount_ += $Quotation_data_get_chack_;

					$vat_count_all += $Quotation_data_get_chack_;

					$json .= '"Quotation_number":"'.$value['num_form'].'", ';
					
					$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
					$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
					$json .= '"p_t_amt":"Rs. '.number_format($p_amt,2).'/-", ';
					$json .= '"t_chk_amt":"Rs. '.number_format($t_chk_amt,2).'/-", ';
					$json .= '"t_adv_amt":"Rs. '.number_format($t_adv_amt,2).'/-", ';
					$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';
			}else{

			}
		}


		$json .= ']';
		echo $json;
	}


	function payment_collection_data_display_total_days_repo($data)
	{

		$Tax_Type = $data['Tax_Type'];
		$For_ = $data['For_'];

		
		$date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "credit" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'Customer'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "credit" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		foreach ($quotation_save as $key => $value) {

			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $Quotation_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($cst_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}

			if($value['Quotation_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($vat_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			if($cheque_amount_main != $Quotation_data_get_chack_ && $cheque_amount_main < $Quotation_data_get_chack_ && $credit_advance_amount_ < $Quotation_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['credit_advance_amount'];
							
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['cheque_amount'];
							
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						
						$p_amt += $Quotation_data_get_chack_;
					}
					$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
					$json .= '"company_name":"'.$company_name['company_name'].'", ';
					$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
					$json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					$json .= '"credit_date":"'.$value['credit_date'].'", ';
					$json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
					$json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
					$json .= '"cheque_info":"'.$value['cheque_info'].'", ';
					
					if($_for_get == 'DELTON PNEUMATICS'){
						$json .= '"for_":"DP", ';
					}else if($_for_get == 'Delton Air Control'){
						$json .= '"for_":"DAC", ';
					}
					else if($_for_get == 'Delton Automation System'){
						$json .= '"for_":"DAS", ';
					}

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

					
						
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
						$cst_count_ += round($Quotation_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
					}

					if($value['Quotation_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['Quotation_tax'];				
						$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
						$vat_count_ += round($Quotation_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
					}
					
					$json .= '"amount_":"Rs. '.round($Quotation_data_get_chack,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
					
					
					$total_amount_ += $Quotation_data_get_chack_;

					$vat_count_all += $Quotation_data_get_chack_;

					$json .= '"Quotation_number":"'.$value['num_form'].'", ';
					
					$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
					$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
					$json .= '"p_t_amt":"Rs. '.number_format($p_amt,2).'/-", ';
					$json .= '"t_chk_amt":"Rs. '.number_format($t_chk_amt,2).'/-", ';
					$json .= '"t_adv_amt":"Rs. '.number_format($t_adv_amt,2).'/-", ';
					$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';
			}else{

			}
		}


		$json .= ']';
		echo $json;
	}

    function payment_pending_data_display_total_month_repo($data){

		$Tax_Type = $data['Tax_Type'];
		$For_ = $data['For_'];
		
		$y = date('Y'); 
		$m = date($data['Select_Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		
		$json = '[';
		$first = true;
		
		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'Customer'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		foreach ($quotation_save as $key => $value) {

			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $Quotation_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($cst_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}

			if($value['Quotation_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($vat_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			if($cheque_amount_main != $Quotation_data_get_chack_ && $cheque_amount_main < $Quotation_data_get_chack_ && $credit_advance_amount_ < $Quotation_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['credit_advance_amount'];
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['cheque_amount'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						$p_amt += $Quotation_data_get_chack_;
					}

					$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
					$json .= '"company_name":"'.$company_name['company_name'].'", ';
					$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
					$json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					$json .= '"credit_date":"'.$value['credit_date'].'", ';
					$json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
					$json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
					$json .= '"cheque_info":"'.$value['cheque_info'].'", ';
					
					if($_for_get == 'DELTON PNEUMATICS'){
						$json .= '"for_":"DP", ';
					}else if($_for_get == 'Delton Air Control'){
						$json .= '"for_":"DAC", ';
					}
					else if($_for_get == 'Delton Automation System'){
						$json .= '"for_":"DAS", ';
					}

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

											
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
						$cst_count_ += round($Quotation_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
					}

					if($value['Quotation_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['Quotation_tax'];				
						$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_chack_;
						$vat_count_ += round($Quotation_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
					}	
					
					$json .= '"amount_":"Rs. '.round($Quotation_data_get_chack_,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
					
					$total_amount_ += $Quotation_data_get_chack_;

					$vat_count_all += $Quotation_data_get_chack_;

					$json .= '"Quotation_number":"'.$value['num_form'].'", ';
					
					$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
					$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
					$json .= '"p_t_amt":"Rs. '.number_format($p_amt,2).'/-", ';
					$json .= '"t_chk_amt":"Rs. '.number_format($t_chk_amt,2).'/-", ';
					$json .= '"t_adv_amt":"Rs. '.number_format($t_adv_amt,2).'/-", ';
					$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';
			}else{

			}


		}


		$json .= ']';
		echo $json;
	}


	 function payment_pending_data_display_total_customer_repo($data){

		$json = '[';
		$first = true;
	
		$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE `payment_type` != "cash" AND `payment` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `dalate_` = 0 ');
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;

		foreach ($quotation_save as $key => $value) {
			
			
			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);

			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $Quotation_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($cst_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}

			if($value['Quotation_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($vat_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}

			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			
			//echo $Quotation_data_get_chack_;

			if($cheque_amount_main != $Quotation_data_get_chack_ && $cheque_amount_main < $Quotation_data_get_chack_ && $credit_advance_amount_ < $Quotation_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['credit_advance_amount'];
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $Quotation_data_get_chack_-'0';
						}else{
							$p_amt_ind = $Quotation_data_get_chack_-$value['cheque_amount'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						$p_amt += $Quotation_data_get_chack_;
					}

					$json .= '{"gst_quotation_id":"'.$value['gst_quotation_id'].'",';
					$json .= '"company_name":"'.$company_name['company_name'].'", ';
					$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					$json .= '"credit_date":"'.$value['credit_date'].'", ';
					$json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
					$json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
					$json .= '"cheque_info":"'.$value['cheque_info'].'", ';
					
					if($_for_get == 'DELTON PNEUMATICS'){
						$json .= '"for_":"DP", ';
					}else if($_for_get == 'Delton Air Control'){
						$json .= '"for_":"DAC", ';
					}
					else if($_for_get == 'Delton Automation System'){
						$json .= '"for_":"DAS", ';
					}

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

											
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
						$cst_count_ += round($Quotation_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($Quotation_data_get_c,2).' /-", ';
					}

					if($value['Quotation_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['Quotation_tax'];				
						$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_chack_;
						$vat_count_ += round($Quotation_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($Quotation_data_get_v,2).' /-", ';
					}	
					
					$json .= '"amount_":"Rs. '.round($Quotation_data_get_chack_,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['Quotation_tax'].' %", ';
					
					$total_amount_ += $Quotation_data_get_chack_;

					$vat_count_all += $Quotation_data_get_chack_;

					$json .= '"Quotation_number":"'.$value['num_form'].'", ';
					
					$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
					$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
					$json .= '"p_t_amt":"Rs. '.number_format($p_amt,2).'/-", ';
					$json .= '"t_chk_amt":"Rs. '.number_format($t_chk_amt,2).'/-", ';
					$json .= '"t_adv_amt":"Rs. '.number_format($t_adv_amt,2).'/-", ';
					$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';
			}else{

			}


		}


		$json .= ']';
		echo $json;
	}

function Download_Excel_Total_Month_Repo($data){

		$For_ = $data['For_'];
		
		$y = $data['Select_Year']; 
	

		$m = date($data['Select_Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;
$subval=$data['SubVal'];
		
		/*$json = '[';
		$first = true;*/
		
		//$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		 if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `Quotation_tax` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`cst`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`Quotation_tax`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Quotation_tax = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`cst`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `gst_quotation_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`Quotation_number`,`date_`,`Quotation_tax`,`num_form`,`dalate_` FROM gst_quotation WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Quotation_tax != 0 AND Quotation_tax= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;

		include 'Classes/PHPExcel.php';
		include 'Classes/PHPExcel/Writer/Excel2007.php';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$count = 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'serial_no');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name_of_buyer');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Buyer_TIN');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'commodity_code');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Quotation_No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Quotation_Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'GstQuotation_Value');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tax_rate');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'VAT_CST_paid');
    	$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Category');
    	
		foreach ($quotation_save as $key => $value) {

			$Quotation_data_get_ = $this->Quotation_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $Quotation_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($cst_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}

			if($value['Quotation_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$Quotation_data_get_chack = $Quotation_data_get_+round($vat_ehack_ma,2);
				$Quotation_data_get_chack_ = round($Quotation_data_get_chack);
			}	
		/*	$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
		*/
					$cm = $count++;
					$ccm = $cm+1;

					$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $cm);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['company_name'].'                  '.$company_name['city']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name['tin_number']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $data['For_']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $value['num_form']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, date("d/m/Y", strtotime($date_time_[0])));
			    	//$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, number_format($Quotation_data_get_chack_,2));
			    	

			
$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, number_format($Quotation_data_get_,2));
		/*$json .= '{"Name_of_buyer":"'.$company_name['company_name'].' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$company_name['city'].'",';
					$json .= '"Buyer_TIN":"'.$company_name['tin_number'].'", ';
					$json .= '"commodity_code":"'.$data['For_'].'", ';
					$json .= '"Quotation_No":"'.$value['num_form'].'", ';
					$json .= '"Quotation_Date":"'.date("d/m/Y", strtotime($date_time_[0])).'", ';

					$json .= '"GstQuotation_Value":"'.number_format($Quotation_data_get_chack_,2).'", ';
					*/

					if($value['cst'] == 0 && $value['Quotation_tax'] == 0){
						$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, '0');
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, '0');
						$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, 'E');
					}else if($value['cst'] != 0){
						//$json .= '"cst_tax":"0", ';
					 
						$tax_val = $value['cst'];		
								
						$Quotation_data_get_c = ($value['cst'] / 100) * $Quotation_data_get_;
						/*$cst_count_ += round($Quotation_data_get_c,2);
						$json .= '"Tax_rate":"'.$tax_val.'", ';
						$json .= '"VAT_CST_paid":"'.number_format($Quotation_data_get_c,2).'", ';
*/
						$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax_val);
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, number_format($Quotation_data_get_c,2));
						$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, 'F');
					}else if($value['Quotation_tax'] != 0){
						//$json .= '"vat_tax":"0", ';
 
						$tax_val = $value['Quotation_tax'];		
								
						//$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_chack_;
						$Quotation_data_get_v = ($value['Quotation_tax'] / 100) * $Quotation_data_get_;
						/*$vat_count_ += round($Quotation_data_get_v, 2);
						$json .= '"Tax_rate":"'.$tax_val.'", ';
						$json .= '"VAT_CST_paid":"'.number_format($Quotation_data_get_v,2).'", ';
*/
						$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax_val);
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, number_format($Quotation_data_get_v,2));
			    		$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, 'F');
					}					 
					

					 
		 

		}

		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/GstQuotationTax/GstQuotationTax_".date("d-m-Y").".xlsx");
		return "files/GstQuotationTax/GstQuotationTax_".date("d-m-Y").".xlsx";
		/*$json .= ']';
		echo $json;*/

	}
}