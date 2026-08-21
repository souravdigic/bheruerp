<?php

class GSTPO_Model extends Model {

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

	function get_item_total($rad_code)
	{
     $total_gross=0;
     $total_iamount=0;
     $total_camount=0;
     $total_samount=0;

     $rows=$this->db->select("select * from add_items_manage where rad_code='$rad_code'");
      foreach($rows as $row)
      {
     $total_gross+=$row['gross'];
     $total_iamount+=$row['iamount'];
     $total_camount+=$row['camount'];
     $total_samount+=$row['samount'];
      }

      $array['total']=$total_gross+$total_iamount+$total_camount+$total_samount;
      $array['total_gross']=$total_gross;
      $array['total_samount']=$total_samount;
      $array['total_camount']=$total_camount;
      $array['total_iamount']=$total_iamount;
      echo json_encode($array);

	}

	public function GstPurchase_Max_Valus($For){
		if($For == ''){
			$dat = $this->db->select('SELECT MAX(bill_no) AS Bill_No FROM purchase_bill');
			return $dat[0]['Bill_No'];
		}else{
			$dat = $this->db->select('SELECT MAX(bill_no) AS Bill_No FROM purchase_bill WHERE `for` = "'.$For.'" ');
			return $dat[0]['Bill_No'];
			
		}

	}

	function convert_to_purchase($id)
	{
      $po_info=$this->db->select("select * from gstpo_bills where gstpo_id='$id'");
      $rand_code=$po_info[0]['rand_code'];
      $items=$this->db->select("select * from add_items_manage where rad_code='$rand_code'");
      	$max_val = $this->GstPurchase_Max_Valus($po_info[0]['for_'])+1;
		$o_t_d = date("Y-m-d_g:i:s A");
		$Email = Session::get('Email');
		$date_ = date("Y-m-d");
		$_code = rand(0,91050969);
		$rad_code=rand(0,91020999);

		
		unset($po_info[0]['gstpo_id']);

		$insert=array();
		$insert=$po_info[0];
		$insert['s_d_id']=$po_info[0]['supplier_id'];
		$insert['rand_code']=$rad_code;
		$insert['date_time']=$o_t_d;
		$insert['date_']=$date_;
		$insert['on_off_code']=$_code;
		$insert['on_or_off']='off';
		$insert['made_by']=$Email;
		$insert['invoice_date']=date('Y-m-d');
		$insert['for']=$po_info[0]['for_'];

		$this->db->_insert_("purchase_bill",$insert);

		foreach($items as $item)
		{
         unset($item['a_i_m_id']);
         $item['rad_code']=$rad_code;
         $this->db->insert("add_items_manage",$item);
		}

		   $res=$this->db->SELECT("select rad_code,sum(total) as total,sum(camount) as camount,sum(samount) as samount,sum(iamount) as iamount,sum(gross) as gross,sum(total_amount) as total_amount from add_items_manage where rad_code='$rad_code' group by(rad_code) ");
  foreach($res as $rs)
  {
$this->db->insert("total_purchase",$rs);
  }

  	Session::set('Success','GstPurchase Bill Saved Successfully..');
			header('Location:'.URL.'GstPurchase');
			exit();

	}

	function payment()
	{
		$json=array();
		if(isset($_POST['payment_names']))
		{
         $payment_names=$_POST['payment_names'];
         foreach($payment_names as $payment_name)
         {
           if(isset($_POST[$payment_name]))
           {
              //$json[]=array('fieldname'=>$payment_name,$payment_name=>$_POST[$payment_name]);
              $json[$payment_name]=$_POST[$payment_name];
           }
         }
		}
		return json_encode($json);
	}

	function get_email_status($value)
	{
		$res=$this->db->select("select * from gstpo_mails where id='$value'");
		if($res[0]['send_status']=='0')
		{
$r=0;
		}
		else
		{
			$r=1;
		}
		echo $r;
	}
	
function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="12"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	public function Email_Invoice_without_dis_Print($id){

$ar=explode(".",$id);
if(count($ar)>1)
{
$id=$ar[0];
$mail_id=$ar[1];
}
else
{
	$id=$id;
}

		$oldid=$id;
		$invoice_data = $this->db->select('SELECT * FROM gstpo_bills WHERE gstpo_id = :gstpo_id',array(':gstpo_id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$invoice_data[0]['supplier_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for_'].' ');
		
	
		$email_to_be_sent = $customer_details[0]['supplier_email'];
		if(isset($mail_id))
		{
$mail_details = $this->db->select('SELECT * FROM gstpo_mails WHERE id = "'.$mail_id.'"');	
$email_to_be_sent=$mail_details[0]['email'];

$this->db->query("update gstpo_mails set send_status='1' where id='$mail_id'");


		}

		ob_end_clean();

		$pdf_=$this->Invoice_without_dis_Print($oldid,0);
		
		require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';
				
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
				$mail->GSTPOrt = 465; // or 587
				$mail->IsHTML(true);
				       $mail->Username = 'info@bheruindustrialsuppliers.com';
                                $mail->Password = 'cloplusdeepak';

                                //$mail->Username = 'deltonaircontrol@gmail.com';
                                //$mail->Password = 'DACSAPNA12';

                                $mail->SetFrom('info@bheruindustrialsuppliers.com');
                                $mail->FromName = 'BHERU INDUSTRIALS SUPPLIERS';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">Mr. '.$customer_details[0]['customer_name'].'</font>,</h3>
								GSTPO  
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$invoice_data[0]['em_signature'].'</font> | <font color="#f5821f">Bheru</font> <font color="#555555">Industrials Suppliers</font></h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,<br/>96&104,Nungambakkam High Road,Chennai-600034
									</div>
								</div>
									<div>Web Site :- www.bheruindustrialsuppliers.com</div>
									<div>Email id :- sales@bheruindustrialsuppliers.com</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = 'PO';
				$mail->Body     = $msg;
				$address 		= $email_to_be_sent;
				
				
				//echo $address;exit;
					$mail->AddAddress($address);

			$mail->AddAddress('info@bheruindustrialsuppliers.com');
				 $mail->AddAddress('sales@bheruindustrialsuppliers.com');
				
				$invoice = 'Q'.$qt_data[0]['quotation_number'].' Bheru '.$qt_data[0]['quotation_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				

				 if(!$mail->Send())
				    {
					   //$this->EmailSendByGmailWithOutDis($pdf_,$qt_data,$qt_data_,$ids);
				    }
				    else
				    {
				    //echo "Message has been sent";
						$json = '[{';
						$first = true;	
						if (!$first) { $json .=  ','; } else { $first = false; }
						$json .= '"success":"successfully sent.."';
						$json .= '}]';			
						//echo $json;
						$GSTPOstData_ = array(
							'email_status'=>'Success'
						);
						$GSTPOstData_S = array(
							'email_sent'=>'Success'
						);
						Session::set('Success','GSTPO Sent Successfully..');
				    }

					
					
					header('Location:'.URL.'GSTPO');
					exit();
	}
	
	public function Email_Invoice_with_dis_Print($id){

$ar=explode(".",$id);
if(count($ar)>1)
{
$id=$ar[0];
$mail_id=$ar[1];
}
else
{
	$id=$id;
}

		$oldid=$id;
		$invoice_data = $this->db->select('SELECT * FROM gstpo_bills WHERE gstpo_id = :gstpo_id',array(':gstpo_id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$invoice_data[0]['supplier_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for_'].' ');
		
	
		$email_to_be_sent = $customer_details[0]['supplier_email'];
		if(isset($mail_id))
		{
$mail_details = $this->db->select('SELECT * FROM gstpo_mails WHERE id = "'.$mail_id.'"');	
$email_to_be_sent=$mail_details[0]['email'];

$this->db->query("update gstpo_mails set send_status='1' where id='$mail_id'");


		}

		ob_end_clean();
		

		$pdf_=$this->Invoice_with_dis_Print($oldid,0);
		
		require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';
				
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
				$mail->GSTPOrt = 465; // or 587
				$mail->IsHTML(true);
					       $mail->Username = 'info@bheruindustrialsuppliers.com';
                                $mail->Password = 'cloplusdeepak';

                                //$mail->Username = 'deltonaircontrol@gmail.com';
                                //$mail->Password = 'DACSAPNA12';

                                $mail->SetFrom('info@bheruindustrialsuppliers.com');
                                $mail->FromName = 'BHERU INDUSTRIALS SUPPLIERS';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">Mr. '.$customer_details[0]['customer_name'].'</font>,</h3>
								GSTPO  
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$invoice_data[0]['em_signature'].'</font> | <font color="#f5821f">Bheru</font> <font color="#555555">Industrials Suppliers</font></h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,<br/>96&104,Nungambakkam High Road,Chennai-600034
									</div>
								</div>
									<div>Web Site :- www.bheruindustrialsuppliers.com</div>
									<div>Email id :- sales@bheruindustrialsuppliers.com</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = 'PO';
				$mail->Body     = $msg;
				$address 		= $email_to_be_sent;
				
				
				//echo $address;exit;
					$mail->AddAddress($address);

			$mail->AddAddress('info@bheruindustrialsuppliers.com');
				 $mail->AddAddress('sales@bheruindustrialsuppliers.com');
				
				$invoice = 'Q'.$qt_data[0]['quotation_number'].' BHERU '.$qt_data[0]['quotation_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				

				 if(!$mail->Send())
				    {
					   //$this->EmailSendByGmailWithOutDis($pdf_,$qt_data,$qt_data_,$ids);
				    }
				    else
				    {
				    //echo "Message has been sent";
						$json = '[{';
						$first = true;	
						if (!$first) { $json .=  ','; } else { $first = false; }
						$json .= '"success":"successfully sent.."';
						$json .= '}]';			
						//echo $json;
						$GSTPOstData_ = array(
							'email_status'=>'Success'
						);
						$GSTPOstData_S = array(
							'email_sent'=>'Success'
						);
						Session::set('Success','GSTPO Sent Successfully..');
				    }

					
					
					header('Location:'.URL.'GSTPO');
					exit();
	}



	function Bill_Test()
	{
		$data = $this->db->select('SELECT * FROM `save_invoice_bill_business_terms` WHERE `ond_or_new` = "New" ');
		foreach ($data as $value) {
			//echo $value['s_i_b_b_t_id'].' :- '.$value['ond_or_new'].' :- '.$value['num_form'].'<br/>';
			$GSTPOstData = array(
						'invoice_number'=>$value['num_form'],
						'ond_or_new' => 'Old No :-'.$value['num_form']
						);
			$this->db->update('save_invoice_bill_business_terms', $GSTPOstData, "`s_i_b_b_t_id` = '{$value['s_i_b_b_t_id']}' ");

		}
	}

	function invice_get_data_all($Name_Mobile,$Invoice_No){
		if($Name_Mobile == ''){
			$Query = 'SELECT * FROM gstpo_bills WHERE billnum = '.$Invoice_No.'';
		}else if($Invoice_No == ''){
			$data_cum = $this->db->select('SELECT * FROM supplier_add WHERE company_name LIKE "%'.$Name_Mobile.'%" ');
			//echo 'SELECT * FROM supplier_add WHERE company_name LIKE "%'.$Name_Mobile.'%" ';exit;
			$Query = "SELECT * FROM gstpo_bills WHERE supplier_id = '".$data_cum[0]['s_a_id']."' ";
		}

		//echo 
		$sth = $this->db->prepare($Query);

		$sth->execute();
		
		$data = $sth->fetchAll();

		
		$json = '[';
		$first = true;

		foreach ($data as $key => $value) {
		$company_name = $this->supplier_add_get($value['supplier_id']);

		$gstpo_id=$value['gstpo_id'];
$select='';
		$gstpo_mails=$this->db->select("select * from gstpo_mails where gstpo_id='$gstpo_id' and del_status='0'");

		foreach ($gstpo_mails as $p_m) {

$select.= $p_m['id'].'|||'.$p_m['email'].'__||';
		
		}

		$_for_get = $this->_for_get($value['for_']);
		$date_time_ = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$_for_get_='BHERU';
			$json .= '{ 
				"s_i_b_b_t_id":"'.$value['gstpo_id'].'" , 
				
				"company_name":"'.$company_name['company_name'].'" , 
				"tin_number":"'.$company_name['tin_number'].'" , 
				"date_":"'.$date_time_[0].'" , 
				"time_":"'.$date_time_[1].'" , 
				"for_":"'.$_for_get_.'" , 
				"rand_code":"'.$value['rand_code'].'" , 
				"made_it":"'.$value['madebylogin'].'" ,
				"invoice_number":"'.$value['billnum'].'",
				"on_or_off":"'.$value['on_or_off'].'",
				"multiple_emails":"'.$select.'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}
	
	
	public function FunctionName($id)
	{
		return $this->db->select('SELECT gstpo_id as gstpo_id,supplier_id as supplier_id,rand_code as rand_code,date_ as date_,date_time as date_time,vat as vat,cst as cst,p_and_f as p_and_f,transport as transport,unload as unload,req_no as req_no,nb as nb,ed as ed,lodingcharge as lodingcharge,creccommiss as creccommiss,faxno as faxno,ourrefno as ourrefno,for_ as for_,paymenttype as paymenttype,creditdate as creditdate,credit_advance_amount as credit_advance_amount,cheque_info as cheque_info,cheque_amount as cheque_amount,on_or_off as on_or_off,madebyemail as madebyemail,madebylogin as madebylogin,madebypass as madebypass,billnum as billnum  WHERE l_id = '.$id.'');

	}


public function uncheck_GSTPO($mail_id,$gstpo_id)
{
	$this->db->query("update gstpo_mails set del_status='1' where id='$mail_id'");
	header("Location:".URL."GSTPO/Invoice_Edit/".$gstpo_id);

}

	public function Invoice_Select($id){
		$data_valus = array();
		$save_invoice_bill_business_terms_data = $this->db->select('SELECT * FROM gstpo_bills WHERE gstpo_id = :gstpo_id',array(':gstpo_id'=>$id));
		$add_items_manage_data = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = :Rand_Code',array(':Rand_Code'=>$save_invoice_bill_business_terms_data[0]['rand_code']));
		$customer_details_data = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = :S_D_ID',array(':S_D_ID'=>$save_invoice_bill_business_terms_data[0]['supplier_id']));
		
		if($customer_details_data[0]['country'] == 0 || $customer_details_data[0]['country'] == ''){
			$Cuntry_Data = 'N/A';
		}else{
			$Cuntry_Data = $this->db->select('SELECT * FROM country WHERE country_id = :Country_ID',array(':Country_ID'=>$customer_details_data[0]['country']));			
			$Cuntry_Data =  $Cuntry_Data[0]['country_name'];
		}


$all_data='';
		$testxy = $this->db->select("SELECT * from `gstpo_mails` WHERE `gstpo_id` = '".$id."'");
	
         foreach($testxy as $key)
		 {
		
		//$cust_det = $this->db->select("SELECT * from `customer_multiple_emails` WHERE `email` = '".$key['email']."'");
        
		if($key['del_status']=='0')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input checked name="sup_emails_[]" value="update---'.$key['id'].'---'.$key['email'].'" type="checkbox" disabled="disabled">'.$key['email'].'<a style="margin-left:20px;" id="uncheck" href="'.URL.'GSTPO/uncheck_GSTPO/'.$key['id'].'.'.$id.'" class="btn btn-red" style="cursor: GSTPOinter;"><i class="fa fa-trash-o delete"></i></a></label>';
		}
		elseif($key['del_status']=='1')
		{
		$all_data .= '<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="sup_emails_[]" value="update---'.$key['id'].'---'.$key['email'].'" type="checkbox">'.$key['email'];
			
			
		}
		
		
		 
		 } 
		 
		 
		
		
		$Company_Details_Data = $this->db->select('SELECT * FROM company_details ');
		
		$data_valus['save_invoice_bill_business_terms_data'] = $save_invoice_bill_business_terms_data;
		$data_valus['add_items_manage_data'] = $add_items_manage_data; 
		$data_valus['customer_details_data'] = $customer_details_data;
		$data_valus['Company_Details_Data'] = $Company_Details_Data;
		$data_valus['Cuntry_Data'] = $Cuntry_Data;
		$data_valus['sup_emails_']=$all_data;
		

		return $data_valus;
	}

	public function Invoice_Details(){

		$Query = "SELECT * FROM gstpo_bills ORDER BY gstpo_id DESC";
		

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
		$company_name = $this->supplier_add_get($value['supplier_id']);

		$gstpo_id=$value['gstpo_id'];
$select='';
		$gstpo_mails=$this->db->select("select * from gstpo_mails where gstpo_id='$gstpo_id' and del_status='0'");

		foreach ($gstpo_mails as $p_m) {

$select.= $p_m['id'].'|||'.$p_m['email'].'__||';
		
		}
		

		$_for_get = $this->_for_get($value['for_']);
		$date_time_ = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			if($_for_get == 'Delton Air Control'){
				$_for_get_ = 'DAC';
			}elseif($_for_get == 'DELTON PNEUMATICS'){
				$_for_get_ = 'DP';
			}
			else
			{
				$_for_get_='BHERU';
			}
			$json .= '{ 
				"s_i_b_b_t_id":"'.$value['gstpo_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"tin_number":"'.$company_name['tin_number'].'" , 
				"date_":"'.$date_time_[0].'" , 
				"time_":"'.$date_time_[1].'" , 
				"for_":"'.$_for_get_.'" , 
				"rand_code":"'.$value['rand_code'].'" , 
				"made_it":"'.$value['madebylogin'].'" ,
				"invoice_number":"'.$value['billnum'].'",
				"on_or_off":"'.$value['on_or_off'].'",
				"multiple_emails":"'.$select.'"

			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Invoice_Update($data){
		$GSTPOVars = new GSTPOVars();

		$GSTPOVars->DataAndTime = date("Y-m-d_g:i:s A");
		$GSTPOVars->Date_ = date("Y-m-d");
		if(Session::get('Email') == 'admin@bheru.in'){
			$GSTPOVars->Email = 'enquiry@deltongroup.in';
			$GSTPOVars->EmLogin = 'enquiry@deltongroup.in';
			$GSTPOVars->EmLoginPass = 'Champa1hydraulics';
		}else{
			$GSTPOVars->Email = Session::get('Email');
			$GSTPOVars->EmLogin = Session::get('Em_Login');
			$GSTPOVars->EmLoginPass = Session::get('Em_Pass');
		}
		if($_POST['payment'] == 'credit'){
			$GSTPOVars->Payment = (string)$_POST['payment'];	
			$GSTPOVars->DateCredit = (string)$_POST['date_credit'];	
			$GSTPOVars->ChequeInfoCredit ='Null';
			$GSTPOVars->ChequeAmount = '0';
			$GSTPOVars->CreditAdvanceAmount = (int)$_POST['Credit_Advance_Amount'];
		}else if($_POST['payment'] == 'cash'){
			$GSTPOVars->Payment = (string)$_POST['payment'];
			$GSTPOVars->DateCredit = (string)$GSTPOVars->Date;
			$GSTPOVars->ChequeInfoCredit ='Null';
			$GSTPOVars->ChequeAmount = '0';
			$GSTPOVars->CreditAdvanceAmount = '0';
		}else{
			$GSTPOVars->Payment = (string)$_POST['payment'];	
			$GSTPOVars->ChequeAmount = (int)$_POST['cheque_amount'];
			$GSTPOVars->DateCredit = $GSTPOVars->Date;
			$GSTPOVars->ChequeInfoCredit = (string)$_POST['cheque_info_credit'];	
			$GSTPOVars->CreditAdvanceAmount = '0';
		}

		
		$GSTPOVars->SDId = (int)$data['s_d_id'];
		$GSTPOVars->RadCode = (int)$data['rad_code'];
		$GSTPOVars->Vat = (int)$data['Vat'];
		$GSTPOVars->CST = (int)$data['CST'];
		$GSTPOVars->transport = (int)$data['transport'];
		$GSTPOVars->NB = (string)$data['N_B'];
		$GSTPOVars->Unload = (int)$data['Unload'];
		$GSTPOVars->For_ = (int)$data['For'];
		$GSTPOVars->ReqNo = (string)$data['Req_No'];
		$GSTPOVars->GSTPODate = (string)$data['gstpo_Date'];
		$GSTPOVars->FaxNo = (string)$data['Fax_No'];
		$GSTPOVars->OnOrOff = (string)$data['on_or_off'];
		$GSTPOVars->PAndF = (int)$data['P_and_F'];
		$GSTPOVars->LodingCharge = (int)$data['Loding_Charge'];
		$GSTPOVars->ED = (int)$data['ED'];
		$GSTPOVars->CrecCommiss = (int)$data['Crec_Commiss'];
		$GSTPOVars->OurRefNo = (string)$data['OUR_REF_NO'];
$advance_amount=isset($_POST['advance_amount'])?$_POST['advance_amount']:'';

		$GSTPOstData = array(
			'date_'=>$data['gstpo_Date'],
			'vat'=>$GSTPOVars->Vat,
			'cst'=>	$GSTPOVars->CST,
			'p_and_f'=>	$GSTPOVars->PAndF,
			'transport'=>	$GSTPOVars->transport,
			'unload'=>	$GSTPOVars->Unload,
			'req_no'=>	$GSTPOVars->ReqNo,
			'nb'=>	$GSTPOVars->NB,
			'ed'=>	$GSTPOVars->ED,
			'lodingcharge'=>	$GSTPOVars->LodingCharge,
			'creccommiss'=>	$GSTPOVars->CrecCommiss,
			'faxno'=>	$GSTPOVars->FaxNo,
			'ourrefno'=> $GSTPOVars->OurRefNo,
			'for_'=>$GSTPOVars->For_,
			'paymenttype'			=>	$GSTPOVars->Payment,
			'creditdate'			=>	$GSTPOVars->DateCredit,
			'credit_advance_amount'	=>	$GSTPOVars->CreditAdvanceAmount,
			'cheque_info'			=>	$GSTPOVars->ChequeInfoCredit,
			'cheque_amount'			=>	$GSTPOVars->ChequeAmount,
			'on_or_off'=>$GSTPOVars->OnOrOff,
			'madebyemail'=>	$GSTPOVars->Email,
			'madebylogin'=>	$GSTPOVars->EmLogin,
			'madebypass'=>	$GSTPOVars->EmLoginPass,
			'payment_json'=>$this->payment(),
			'payment_type'=>$_POST['payment_type'],
			'advance_amount'=>$advance_amount
			);
		$this->db->update('gstpo_bills', $GSTPOstData, "`gstpo_id` = '{$data['id_']}' ");
		if(isset($_POST['sup_emails_']))
		{
			$sup_emails=$_POST['sup_emails_'];
			foreach($sup_emails as $s_e)
			{

				//update---'.$key['id'].'---'.$key['email']
				$vb=explode("---",$s_e);
				$mail_id=$vb[1];
				$email=$vb[2];
$this->db->query("update gstpo_mails set del_status='0', send_status='0' where id='$mail_id' and del_status='1'");

			}

		}
		

		Session::set('Success','GSTPO Invoice Successfully Updated..');
		header('Location:'.URL.'GSTPO');
		exit();
	}

	public function Invoice_Delete($id){
		$id_ = explode('---', $id);
		$sql = "DELETE FROM `gstpo_bills` WHERE `gstpo_id` = '".$id_[1]."' AND rand_code = '".$id_[0]."' ";
		$sth = $this->db->prepare($sql);
		$sth->execute();
		
		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'GSTPO');
		exit();
	}

	public function invoice_edit_approval($id){
		$approval = explode('---', $id);
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID AND on_off_code = :On_Off_Code',array(':S_I_B_B_T_ID'=>$approval[0],':On_Off_Code'=>$approval[1]));		
		
		if(count($invoice_data) == 0){
			Session::set('Error','Sending Failed Try Again..');
			header('Location:'.URL.'Sales');
			exit();
		}else{
			 
			if($invoice_data[0]['on_or_off'] == 'off'){
				$update_text = 'on';
			}else{
				$update_text = 'off';
			}	
			
			$sth = $this->db->prepare("UPDATE `save_invoice_bill_business_terms` SET `on_or_off` = '".$update_text."' WHERE `s_i_b_b_t_id` = :I_ID");
			$sth->execute(array(':I_ID' => $approval[0]));

			Session::set('Success' ,'Successfully Changed');
			header('Location:'.URL.'Sales');
			exit();
		}
	}

	public function Invoice_Divijan($id){
		$invoice_data 		= $this->db->select('SELECT * FROM gstpo_bills WHERE gstpo_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$add_items_manage 	= $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$count = 0;
		$count_ = '';
		$count_o = 1;
		foreach ($add_items_manage as $value) {
			//echo $value['dis'];
			if($value['dis'] == '0'){
				$count_ += $count;
			}else{
				$count_ += $count_o;
			}
		}
		return $count_;
		//echo $val_count;
	}

	public function Invoice_with_dis_Print($id,$type=1){
		$invoice_data = $this->db->select('SELECT * FROM gstpo_bills WHERE gstpo_id = :gstpo_id',array(':gstpo_id'=>$id));	

		//print_r($invoice_data);exit;	
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$invoice_data[0]['supplier_id'].'"');	
		//print_r($customer_details);exit;	
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for_'].' ');
		//print_r($customer_details);exit;
		ob_end_clean();
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		
		$stylesheet = '<style type="text/css">
		h2{
			width:100%;
			text-align:center;
			font-size:26px;
			font-family:verdana;
			font-weight:normal;
			color:#4B0082;
			margin-bottom:0px;
		}
		div#left_div{
			
			width:50%;

			float:left;
		}
		.border,div#left_div,div#right_div,.ri,.le{
			border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;
		}
		div#right_div{
			
			width:50%;
			float:left;
		}
		table{
			font-family:tahoma;
			text-align:justify;
			font-size:13px;
			border-spacing:0px;
			border:0px solid #4B0082;
		}
		
		td{
			border:1px solid #4B0082;
			padding:3px;
		}

		#bottom_div_sty_1{
			width:100%;
			border:0px solid #4B0082;
			font-family:tahoma;
			line-height:25px;
		}
		br{
			clear: both;
		}
		</style>';
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
			

		$html = '<div id="left_div" style="width:100%;">';
		
		//print_r($invoice_data[0]);exit;
		$date=explode("-",$invoice_data[0]['date_']);
		$new_date=$date[2].'-'.$date[1].'-'.$date[0];

		$html .= '</div>';

		$html .= '<h2>PURCHASE ORDER</h2>';
		
		$html .= '<div id="left_div" style="width:100%;">';
		$html .= '<div style="width:100%;border:1px solid #4B0082;border-bottom:0px solid #000;">';
		$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
		

		$html .= '<tr>';
		$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;text-align:center;font-size:14px;" colspan="2">'.$company_details[0]['company_name'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;text-align:center;font-size:14px;" colspan="2">'.$company_details[0]['address'].' <br/> Mobile : '.$company_details[0]['mobile_number'].' , Email : '.$company_details[0]['email'].'</td>';
		$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		$html .= '<table style="width:100%;">';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">GST NO : </td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">'.$company_details[0]['gst_number'].'</td>';
		//$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">CST NO : </td>';
		//$html .= '<td style="border-right:0px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">'.$company_details[0]['cst_number'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';

		$html .= '<table style="width:100%;">';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">Purchase Order No : </td>';
		$html .= '<td style="border-right:0px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">'.$invoice_data[0]['billnum'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">Purchase Order Date: </td>';
		$html .= '<td style="border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">'.$new_date.'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		

		$html .= '<div style="width:100%;margin-top:20px;border:0px solid #4B0082;border-bottom:1px solid #4B0082;">';


		$html .= '<table style="width:100%;" id="bottom_div_sty_1">';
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
				$cst_number = '';
			}else{
				$cst_number = $c_d_value['cst_number'];
			}
			if($c_d_value['gst_number'] == ''){
				$gst_number = '';
			}else{
				$gst_number = $c_d_value['gst_number'];
			}

			$html .= '<tr>';
			$html .= '<td style="width:50%;">';
			$html .= '<h3 style="font-size:17px;color:#111;"> To, <br/>'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. Party GST Number : '.$gst_number.'';
			
			$html .= '</td>';

			$html .= '<td style="width:49%;">';
			$html .= '<h3 style="text-align:left;font-size:16px;color:#111;">Delivery address : <br/> </h3>';
			$html .= '<h5 style="text-align:left;font-size:12px;color:#111;">'.$company_details[0]['address'].'<br/> </h5>';
			$html .= '</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:14px;width:4%;text-align:left;font-weight:bold;">Kindly invoice the bill as mentioned below. VAT/CST/GST as applicable</td>';

		$html .= '</tr>';
		$html .= '</table>';

		

		$html .= '<table>';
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
		
		//$invoice_data=$GstPurchase_data;
			
		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate</td>';
		
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:5px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
		
		if($check_crate)
		{
			$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
		}
		
if($check_srate)
		{
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
}
if($check_irate)
		{
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
}


		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';
		$total_discount=$total_iamount=$total_camount=$total_samount=$total_gstamount=0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
			$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
				
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';
				
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';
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
if($check_irate)
		{
				$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
			}	
				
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
		
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
			
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;border-bottom:1px solid #4B0082;">'.number_format(($sum_-$sum),2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
			$html .= '</tr>';	
if($check_crate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}
if($check_irate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
			


			$p_f = '';
			$ed = '';
			

			
			
			

			$all_get_vals = $p_f+$ed+$sum+$Freight;
			$percentage_ = $GstSales_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_+$total_gstamount;
$grand_total__ = $all_get_vals+$new_width_;
			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}


			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;border-left:1px solid #4B0082;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
			
			$html .= '</tr>';	

if($check_crate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">CGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_srate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">SGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_irate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">IGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
$transport=$lodingcharge=$creccommiss=$unload=0;

					if(!empty($invoice_data[0]['p_and_f'])){
				if($invoice_data[0]['p_and_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$p_f_percentage = $invoice_data[0]['p_and_f'];
					$p_f_totle_sum = $sum+$total_camount+$total_iamount+$total_samount;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">P&F '.$invoice_data[0]['p_and_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}


					if(!empty($invoice_data[0]['transport'])){
				if($invoice_data[0]['transport'] == '0'){
					$transport = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$transport = $invoice_data[0]['transport'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Transport </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($transport,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			if(!empty($invoice_data[0]['creccommiss'])){
				if($invoice_data[0]['creccommiss'] == '0'){
					$creccommiss = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$creccommiss = $invoice_data[0]['creccommiss'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">CrecCommiss </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($creccommiss,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			if(!empty($invoice_data[0]['lodingcharge'])){
				if($invoice_data[0]['lodingcharge'] == '0'){
					$lodingcharge = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$lodingcharge = $invoice_data[0]['lodingcharge'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">LodingCharge </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($lodingcharge,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			if(!empty($invoice_data[0]['unload'])){
				if($invoice_data[0]['unload'] == '0'){
					$unload = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$unload = $invoice_data[0]['unload'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Unload </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($unload,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			$g_t = $all_get_vals+$new_width_+$p_f+$total_gstamount+$unload+$creccommiss+$lodingcharge+$transport;
			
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
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Round Off</td>';
					$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
					//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';



		$html .= '</table>';

		$html .= '<br/>';

			

$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;width:4%;text-align:left;">Payment Type: '.$invoice_data[0]['payment_type'].'</td>';
           if($invoice_data[0]['payment_type']=='Advance')
           {
           $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;width:4%;text-align:left;">Advance Amount: '.number_format($invoice_data[0]['advance_amount'],2).'</td>';
           }
           if($invoice_data[0]['payment_type']=='Credit')
           {
           $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;width:4%;text-align:left;">Credit Amount: '.number_format(round($grand_tol),2).'</td>';
           }
		$html .= '</tr>';
		$html .= '</table>';

		$html .= '<table>';
		$payment_jsons=json_decode($invoice_data[0]['payment_json']);
		$actual_payment=json_decode('[{"value":"CASH","item":"0"},{"value":"CREDITCARD","item":[{"value":"Creditcardno","item":"0","type":"text"}]},{"value":"DEBITCARD","item":[{"value":"Debitcardno","item":"0","type":"text"}]},{"value":"IMPS","item":[{"value":"Imps_no","item":"0","type":"text"}]},{"value":"PAYTM","item":[{"value":"Paytmno","item":"0","type":"text"}]},{"value":"CHEQUE","item":[{"value":"Chq_Date","item":"0","type":"date"},{"value":"ChequeNo","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"ChequeAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"NEFT","item":[{"value":"NeftPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"UTINo","item":"0","type":"text"}]},{"value":"RTGS","item":[{"value":"RTGSPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}]');
		$actual_payment=(array)$actual_payment;
		/*print $actual_payment[0]->value;
		print_r($actual_payment);exit;*/
		if(count($payment_jsons)>0)
		{
        $html .= '<tr>';
		}
		$pj_count=0;$pj_count_=0;
		foreach($payment_jsons as $pj_key=>$payment_json)
		{
			$pj_count_++;
			//$firt_key=0;
			if($pj_key=='payment')
			{
				      $firt_key=$payment_json;
             $payment_json=$actual_payment[$payment_json]->value;
              $pj_key='Payment Method';
             //echo $firt_key;exit;
			}
			else if($pj_key=='payment1')
			{
				/*echo $firt_key;
                echo $pj_count;
                echo $payment_json;
				exit;*/
             $payment_jsonh=$actual_payment[$firt_key]->item;
             $payment_jsonh=$payment_jsonh[$pj_count-1]->item;
             $payment_json=$payment_jsonh[$payment_json]->value;
             $pj_key='Advance Payment Type';
			}
			else
			{
				$pj_count++;
			}

           $html .= '<td style="font-size:16px;">'.$pj_key.' : </td><td>'.$payment_json.'</td>';
           if($pj_count_%3==0)
           {
             $html .= '</tr><tr>';
           }
		}
		if(count($payment_jsons)>0)
		{
        $html .= '</tr>';
		}
	
		$html .= '</table><br/>';
$tax='';
if($invoice_data[0]['ed']!='0' && $invoice_data[0]['ed']!='' )
{

$tax.='ED : '.$invoice_data[0]['ed'].'%';
}
if($invoice_data[0]['p_and_f']!='0' && $invoice_data[0]['p_and_f']!='' )
{

$tax.='<br/>PF : '.$invoice_data[0]['p_and_f'].'%';
}
$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;font-weight:bold;width:4%;text-align:left;">Note: '.$invoice_data[0]['nb'].'</td>';

		$html .= '</tr>';
		$html .= '</table>';


		$html .= '<br/>';

		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style=" width:95%;border:1px solid #4B0082;text-align:left;padding:2%;height:10%;"><strong>Business Terms</strong> <br/> '.$tax.'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style=" width:95%;margin-left:3%;border:1px solid #4B0082;text-align:center;padding:2%;height:10%;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';
//echo $html;exit;
		$mpdf->WriteHTML($html);
		if($type==1)
		{
$mpdf->Output();
		}
		else if($type==0)
		{
			//$mpdf->Output();exit;
$pdf_ = $mpdf->Output('Bheru_PO.pdf','S');
return $pdf_;
		}
		
	}



public function Invoice_without_dis_Print($id,$type=1){
		$invoice_data = $this->db->select('SELECT * FROM gstpo_bills WHERE gstpo_id = :gstpo_id',array(':gstpo_id'=>$id));	

		//print ($invoice_data[0]['nb']);exit;	
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$invoice_data[0]['supplier_id'].'"');	
		//print_r($customer_details);exit;	
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for_'].' ');
		//print_r($customer_details);exit;
		ob_end_clean();
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		
		$stylesheet = '<style type="text/css">
		h2{
			width:100%;
			text-align:center;
			font-size:26px;
			font-family:verdana;
			font-weight:normal;
			color:#4B0082;
			margin-bottom:0px;
		}
		div#left_div{
			
			width:50%;

			float:left;
		}
		.border,div#left_div,div#right_div,.ri,.le{
			border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;
		}
		div#right_div{
			
			width:50%;
			float:left;
		}
		table{
			font-family:tahoma;
			text-align:justify;
			font-size:13px;
			border-spacing:0px;
			border:0px solid #4B0082;
		}
		
		td{
			border:1px solid #4B0082;
			padding:3px;
		}

		#bottom_div_sty_1{
			width:100%;
			border:0px solid #4B0082;
			font-family:tahoma;
			line-height:25px;
		}
		br{
			clear: both;
		}
		</style>';
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
			

		$html = '<div id="left_div" style="width:100%;">';
		
		//print_r($invoice_data[0]);exit;
		$date=explode("-",$invoice_data[0]['date_']);
		$new_date=$date[2].'-'.$date[1].'-'.$date[0];

		$html .= '</div>';

		$html .= '<h2>PURCHASE ORDER</h2>';
		
		$html .= '<div id="left_div" style="width:100%;">';
		$html .= '<div style="width:100%;border:1px solid #4B0082;border-bottom:0px solid #000;">';
		$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
		

		$html .= '<tr>';
		$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;text-align:center;font-size:14px;" colspan="2">'.$company_details[0]['company_name'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;text-align:center;font-size:14px;" colspan="2">'.$company_details[0]['address'].' <br/> Mobile : '.$company_details[0]['mobile_number'].' , Email : '.$company_details[0]['email'].'</td>';
		$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		$html .= '<table style="width:100%;">';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">GST NO : </td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">'.$company_details[0]['gst_number'].'</td>';
		//$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">CST NO : </td>';
		//$html .= '<td style="border-right:0px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-size:14px;text-align:left;width:25%;">'.$company_details[0]['cst_number'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';

		$html .= '<table style="width:100%;">';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">Purchase Order No : </td>';
		$html .= '<td style="border-right:0px solid #4B0082;border-bottom:0px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">'.$invoice_data[0]['billnum'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">Purchase Order Date: </td>';
		$html .= '<td style="border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;border-top:1px solid #4B0082;padding:5px;font-weight:bold;font-size:14px;text-align:left;width:50%;">'.$new_date.'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		

		$html .= '<div style="width:100%;margin-top:20px;border:0px solid #4B0082;border-bottom:1px solid #4B0082;">';


		$html .= '<table style="width:100%;" id="bottom_div_sty_1">';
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
				$cst_number = '';
			}else{
				$cst_number = $c_d_value['cst_number'];
			}
			if($c_d_value['gst_number'] == ''){
				$gst_number = '';
			}else{
				$gst_number = $c_d_value['gst_number'];
			}


			$html .= '<tr>';
			$html .= '<td style="width:50%;">';
			$html .= '<h3 style="font-size:17px;color:#111;"> To, <br/>'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. Party GST Number : '.$gst_number.'';
			
			$html .= '</td>';

			$html .= '<td style="width:49%;">';
			$html .= '<h3 style="text-align:left;font-size:16px;color:#111;">Delivery address : <br/> </h3>';
			$html .= '<h5 style="text-align:left;font-size:12px;color:#111;">'.$company_details[0]['address'].'<br/> </h5>';
			$html .= '</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:14px;width:4%;text-align:left;font-weight:bold;">Kindly invoice the bill as mentioned below. VAT/CST/GST as applicable</td>';

		$html .= '</tr>';
		$html .= '</table>';

		

		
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
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
		$html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate</td>';
		
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
		//$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:5px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
		
		if($check_crate)
		{
			$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
		}
		
if($check_srate)
		{
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
}
if($check_irate)
		{
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
		$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
}


		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';
		$total_discount=$total_iamount=$total_camount=$total_samount=$total_gstamount=0;
	
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
			$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
				
					//$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis'],2).'</td>';
				
					$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';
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
if($check_irate)
		{
				$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

			
				$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
			}	
				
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


//$invoice_data=$GstPurchase_data;
		
		$total_gstamount=$total_iamount+$total_camount+$total_samount;
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
		
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
			
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_discount,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
			$html .= '</tr>';	
if($check_crate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}
if($check_irate)
        {
			$html .= '<td style="border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
			


			$p_f = '';
			$ed = '';
	


			$Freight = '';
			$Insurance = '';
			


			
			
			

			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $GstSales_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_+$total_gstamount;
$grand_total__ = $all_get_vals+$new_width_+$Freight;
			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}


			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
			
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
			//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
			
			$html .= '</tr>';	




if($check_crate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">CGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_srate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">SGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}
				if($check_irate){
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">IGST Tax</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					
				}

			$transport=$lodingcharge=$creccommiss=$unload=0;

					if(!empty($invoice_data[0]['p_and_f'])){
				if($invoice_data[0]['p_and_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$p_f_percentage = $invoice_data[0]['p_and_f'];
					$p_f_totle_sum = $sum+$total_camount+$total_iamount+$total_samount;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">P&F '.$invoice_data[0]['p_and_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}


					if(!empty($invoice_data[0]['transport'])){
				if($invoice_data[0]['transport'] == '0'){
					$transport = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$transport = $invoice_data[0]['transport'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Transport </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($transport,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			if(!empty($invoice_data[0]['creccommiss'])){
				if($invoice_data[0]['creccommiss'] == '0'){
					$creccommiss = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$creccommiss = $invoice_data[0]['creccommiss'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">CrecCommiss </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($creccommiss,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			if(!empty($invoice_data[0]['lodingcharge'])){
				if($invoice_data[0]['lodingcharge'] == '0'){
					$lodingcharge = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$lodingcharge = $invoice_data[0]['lodingcharge'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">LodingCharge </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($lodingcharge,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			if(!empty($invoice_data[0]['unload'])){
				if($invoice_data[0]['unload'] == '0'){
					$unload = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
					

					$unload = $invoice_data[0]['unload'];
					
					
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Unload </td>';
					$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($unload,2).'/-</td>';
					//$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
				}
			}
			$g_t = $all_get_vals+$new_width_+$p_f+$total_gstamount+$unload+$creccommiss+$lodingcharge+$transport;
			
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
					//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			//$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

			
		$html .= '<br/>';


$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;width:4%;text-align:left;">Payment Type: '.$invoice_data[0]['payment_type'].'</td>';
            if($invoice_data[0]['payment_type']=='Advance')
           {
           $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;width:4%;text-align:left;">Advance Amount: '.number_format($invoice_data[0]['advance_amount'],2).'</td>';
           }
           if($invoice_data[0]['payment_type']=='Credit')
           {
           $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;width:4%;text-align:left;">Credit Amount: '.number_format(round($grand_tol),2).'</td>';
           }
		$html .= '</tr>';
		$html .= '</table>';


		$html .= '<table>';
		$payment_jsons=json_decode($invoice_data[0]['payment_json']);
		$actual_payment=json_decode('[{"value":"CASH","item":"0"},{"value":"CREDITCARD","item":[{"value":"Creditcardno","item":"0","type":"text"}]},{"value":"DEBITCARD","item":[{"value":"Debitcardno","item":"0","type":"text"}]},{"value":"IMPS","item":[{"value":"Imps_no","item":"0","type":"text"}]},{"value":"PAYTM","item":[{"value":"Paytmno","item":"0","type":"text"}]},{"value":"CHEQUE","item":[{"value":"Chq_Date","item":"0","type":"date"},{"value":"ChequeNo","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"ChequeAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"NEFT","item":[{"value":"NeftPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"UTINo","item":"0","type":"text"}]},{"value":"RTGS","item":[{"value":"RTGSPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}]');
		$actual_payment=(array)$actual_payment;
		/*print $actual_payment[0]->value;
		print_r($actual_payment);exit;*/
		if(count($payment_jsons)>0)
		{
        $html .= '<tr>';
	
		$pj_count=0;$pj_count_=0;
		foreach($payment_jsons as $pj_key=>$payment_json)
		{
			$pj_count_++;
			//$firt_key=0;
			if($pj_key=='payment')
			{
				      $firt_key=$payment_json;
             $payment_json=$actual_payment[$payment_json]->value;
               $pj_key='Payment Method';
             //echo $firt_key;exit;
			}
			else if($pj_key=='payment1')
			{
				/*echo $firt_key;
                echo $pj_count;
                echo $payment_json;
				exit;*/
             $payment_jsonh=$actual_payment[$firt_key]->item;
             $payment_jsonh=$payment_jsonh[$pj_count-1]->item;
             $payment_json=$payment_jsonh[$payment_json]->value;
             $pj_key='Advance Payment Type';
			}
			else
			{
				$pj_count++;
			}

           $html .= '<td style="font-size:16px;">'.$pj_key.' : </td><td>'.$payment_json.'</td>';
           if($pj_count_%3==0)
           {
             $html .= '</tr><tr>';
           }
		}
		
        $html .= '</tr>';
		}
	
		$html .= '</table><br/>';

$tax='';
if($invoice_data[0]['ed']!='0' && $invoice_data[0]['ed']!='' )
{

$tax.='ED : '.$invoice_data[0]['ed'].'%';
}
if($invoice_data[0]['p_and_f']!='0' && $invoice_data[0]['p_and_f']!='' )
{

$tax.='<br/>PF : '.$invoice_data[0]['p_and_f'].'%';
}
$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;font-size:16px;font-weight:bold;width:4%;text-align:left;">Note: '.$invoice_data[0]['nb'].'</td>';

		$html .= '</tr>';
		$html .= '</table><br/>';

	$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style=" width:95%;border:1px solid #4B0082;text-align:left;padding:2%;height:10%;"><strong>Business Terms</strong> <br/> '.$tax.'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style=" width:95%;margin-left:3%;border:1px solid #4B0082;text-align:center;padding:2%;height:10%;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';
//echo $html;exit;
		$mpdf->WriteHTML($html);
		if($type==1)
		{
$mpdf->Output();
		}
		else if($type==0)
		{
				//$mpdf->Output();exit;
$pdf_ = $mpdf->Output('Delton_ExGSTPOrts_GSTPO.pdf','S');
return $pdf_;
		}
		
	}


	function convert_number_to_words($number) {

    	$hyphen      = '-';
    	$conjunction = ' and ';
	    $separator   = ', ';
	    $negative    = 'negative ';
	    $decimal     = ' GSTPOint ';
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
		$qt_data = $this->db->select('SELECT company_name,tin_number FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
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
		return $value;
	}


	public function supplier_add_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT company_name,tin_number FROM supplier_add WHERE s_a_id = :S_A_Id',array(':S_A_Id'=>$id));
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
	public function Invoice_Save($data){
		$GSTPOVars = new GSTPOVars();
		$GSTPOVars->Date = $data['gstpo_date'];
		$GSTPOVars->DataAndTime = date("Y-m-d_g:i:s A");
		$GSTPOVars->Date_ = date("Y-m-d");
		if(Session::get('Email') == 'admin@bheru.in'){
			$GSTPOVars->Email = 'enquiry@deltongroup.in';
			$GSTPOVars->EmLogin = 'enquiry@deltongroup.in';
			$GSTPOVars->EmLoginPass = 'Champa1hydraulics';
		}else{
			$GSTPOVars->Email = Session::get('Email');
			$GSTPOVars->EmLogin = Session::get('Em_Login');
			$GSTPOVars->EmLoginPass = Session::get('Em_Pass');
		}
		if($_POST['payment'] == 'credit'){
			$GSTPOVars->Payment = (string)$_POST['payment'];	
			$GSTPOVars->DateCredit = (string)$_POST['date_credit'];	
			$GSTPOVars->ChequeInfoCredit ='Null';
			$GSTPOVars->ChequeAmount = '0';
			$GSTPOVars->CreditAdvanceAmount = (int)$_POST['Credit_Advance_Amount'];
		}else if($_POST['payment'] == 'cash'){
			$GSTPOVars->Payment = (string)$_POST['payment'];
			$GSTPOVars->DateCredit = (string)$GSTPOVars->Date;
			$GSTPOVars->ChequeInfoCredit ='Null';
			$GSTPOVars->ChequeAmount = '0';
			$GSTPOVars->CreditAdvanceAmount = '0';
		}else{
			$GSTPOVars->Payment = (string)$_POST['payment'];	
			//$GSTPOVars->ChequeAmount = (int)$_POST['cheque_amount'];
			$GSTPOVars->DateCredit = $GSTPOVars->Date;
			//$GSTPOVars->ChequeInfoCredit = (string)$_POST['cheque_info_credit'];	
			$GSTPOVars->CreditAdvanceAmount = '0';
		}

		$GSTPOVars->BillNumber = (int)$data['Bill_Number'];
		$GSTPOVars->SDId = (int)$data['s_d_id'];
		$GSTPOVars->RadCode = (int)$data['rad_code'];
		$GSTPOVars->Vat = (int)$data['Vat'];
		$GSTPOVars->CST = (int)$data['CST'];
		$GSTPOVars->transport = (int)$data['transport'];
		$GSTPOVars->NB = (string)$data['N_B'];
		$GSTPOVars->Unload = (int)$data['Unload'];
		$GSTPOVars->For_ = (int)$data['For'];
		$GSTPOVars->ReqNo = (string)$data['Req_No'];
		$GSTPOVars->GSTPODate = (string)$data['gstpo_date'];
		$GSTPOVars->FaxNo = (string)$data['Fax_No'];
		$GSTPOVars->OnOrOff = (string)$data['on_or_off'];
		$GSTPOVars->PAndF = (int)$data['P_and_F'];
		$GSTPOVars->LodingCharge = (int)$data['Loding_Charge'];
		$GSTPOVars->ED = (int)$data['ED'];
		$GSTPOVars->CrecCommiss = (int)$data['Crec_Commiss'];
		$GSTPOVars->OurRefNo = (string)$data['OUR_REF_NO'];
		$max_val = $this->Invoice_Max_Valus($GSTPOVars->For_);
         $payment_json=$this->payment();

         $advance_amount=isset($_POST['advance_amount'])?$_POST['advance_amount']:'';
		$arr = array(
			'billnum' =>$max_val+1,
			'rand_code'=>$GSTPOVars->RadCode,
			'date_'=>$GSTPOVars->Date_,
			'date_time'=>$GSTPOVars->DataAndTime,
			'vat'=>$GSTPOVars->Vat,
			'cst'=>$GSTPOVars->CST,
			'p_and_f'=>$GSTPOVars->PAndF,
			'transport'=>$GSTPOVars->Transport,
			'unload'=>$GSTPOVars->Unload,
			'req_no'=>$GSTPOVars->ReqNo,
			'nb'=>$GSTPOVars->NB,
			'ed'=>$GSTPOVars->ED,
			'lodingcharge'=>$GSTPOVars->LodingCharge,
			'creccommiss'=>$GSTPOVars->CrecCommiss,
			'faxno'=>$GSTPOVars->FaxNo,
			'ourrefno'=>$GSTPOVars->OurRefNo,
			'for_'=>$GSTPOVars->For_,
			'paymenttype'=>$GSTPOVars->Payment,
			'creditdate'=>$GSTPOVars->DateCredit,
			'credit_advance_amount'=>$GSTPOVars->CreditAdvanceAmount,
			'cheque_info'=>$GSTPOVars->ChequeInfoCredit,
			'cheque_amount'=>$GSTPOVars->ChequeAmount,
			'on_or_off'=>$GSTPOVars->OnOrOff,
			'madebyemail'=>$GSTPOVars->Email,
			'madebylogin'=>$GSTPOVars->EmLogin,
			'madebypass'=>$GSTPOVars->EmLoginPass,
			'supplier_id'=>$GSTPOVars->SDId,
			'payment_json'=>$payment_json,
			'payment_type'=>$_POST['payment_type'],
			'advance_amount'=>$advance_amount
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
		
		
		$sql = "insert into `gstpo_bills`(".$val1.")VALUES(".$val2.") ";
		
		//echo $sql;exit;
		
		
		$this->db->query($sql);
		$gstpo_id_ = $this->db->lastInsertId();


		if(isset($_POST['sup_info_']))
		{
			$sup_info_mail=$_POST['sup_info_'];
			foreach($sup_info_mail as $key)
			{
				$array=explode("||||",$key);
				$email=$array[0];
				$array2=explode(".",$array[1]);
				$gender=$array2[0];
				$array3=explode("(",$array2[1]);
				$name=$array3[0];
				$array4=explode(")",$array3[1]);
				$mobile=$array4[0];
				$s_m_d_id=$array4[1];
				$sql="insert into gstpo_mails values(NULL,'$gstpo_id_','$s_m_d_id','$email','$name','$mobile','$gender','0','0')";
				$this->db->query($sql);

			}
		}
		else
		{
			$name=$_POST['Supplier_Name'];
			$email=$_POST['Supplier_Email'];
			$mobile=$_POST['Supplier_Mobile'];
			$gender='Mr';
			$s_m_d_id=0;
			$sql="insert into gstpo_mails values(NULL,'$gstpo_id_','$s_m_d_id','$email','$name','$mobile','$gender','0','0')";
				$this->db->query($sql);

		}
			

		Session::set('Success','GSTPO Invoice Successfully Saved..');
		header('Location:'.URL.'GSTPO');
		exit();
		
		
	}

	public function Invoice_Max_Valus($For){
		
		if($For == ''){
			$dat = $this->db->select('SELECT MAX(billnum) AS MAX_VALUE FROM gstpo_bills');
			if(!isset($dat[0]['MAX_VALUE']))
			{
            $dat = $this->db->select('SELECT MAX(billnum) AS MAX_VALUE FROM po_bills');     
			}
			return $dat[0]['MAX_VALUE'];
		}else{
			$dat = $this->db->select('SELECT MAX(billnum) AS MAX_VALUE FROM gstpo_bills WHERE `for_` = "'.$For.'"');
			if(!isset($dat[0]['MAX_VALUE']))
			{
           $dat = $this->db->select('SELECT MAX(billnum) AS MAX_VALUE FROM po_bills WHERE `for_` = "'.$For.'"');
			}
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
public function data_display_total_days_reGSTPO($data){
		$Tax_Type = $data['Tax_Type'];
		$For_ = $data['For_'];
		$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		
		$json = '[';
		$first = true;
		
		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND `for` = "'.$data['For_'].'" ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`sales_tax`,`num_form` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND sales_tax != 0 AND `for` = "'.$data['For_'].'" ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		foreach ($quotation_save as $key => $value) {

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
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

			$json .= '"Code":"'.$value['rand_code'].'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

			if($data['Tax_Type'] == 'Total_Amount'){
				
				if($value['cst'] == '0'){
					$json .= '"cst_tax":"0", ';
				}else{
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					$cst_count_ += number_format($invoice_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
				}

				if($value['sales_tax'] == '0'){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['sales_tax'];				
					$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_;
					$vat_count_ += round($invoice_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
				}	
				
				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['sales_tax'].' %", ';
				
				
				$total_amount_ += $invoice_data_get_;

				$vat_count_all += $invoice_data_get_;

			}elseif($data['Tax_Type'] == 'CST'){
				$tax_val = $value['cst'];				
				$invoice_data_get_m = ($value['cst'] / 100) * $invoice_data_get_;
				$cst_count_ += number_format($invoice_data_get_m,2);

				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';

				$json .= '"vat_tax":"No Info", ';
				$json .= '"vat_":"No Info", ';
				
				$total_amount_ += $invoice_data_get_;

				$vat_count_all += $invoice_data_get_m;	

			}elseif($data['Tax_Type'] == 'VAT'){
				$tax_val = $value['sales_tax'];				
				$invoice_data_get_m = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$vat_count_ += round($invoice_data_get_m, 2);

				$json .= '"cst_":"No Info", ';
				$json .= '"cst_tax":"No Info", ';

				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"vat_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
				$json .= '"vat_":"'.$value['sales_tax'].' %", ';
				
				$total_amount_ += $invoice_data_get_;		
				
				$vat_count_all += $invoice_data_get_m;		
			
			}

			$json .= '"invoice_number":"'.$value['num_form'].'", ';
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

	function invoice_data_get($value)
	{
		$add_items_manage = $this->db->select('SELECT total,dis,with_dis,rad_code FROM add_items_manage WHERE rad_code = "'.$value.'" ');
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
		$val_ = $this->db->select('SELECT `s_i_b_b_t_id`,`for`,`invoice_number` FROM save_invoice_bill_business_terms WHERE `for` = "3" ORDER BY s_i_b_b_t_id ASC');
		foreach ($val_ as $key => $value) {
			$val_count = 1000+$key;
			$GSTPOstData = array('num_form'=>$val_count,'ond_or_new'=>'Old No :- '.$value['invoice_number']);
			$this->db->update('save_invoice_bill_business_terms', $GSTPOstData, "`s_i_b_b_t_id` = '{$value['s_i_b_b_t_id']}' ");
		}
	}
function data_display_total_month_reGSTPO($data)
	{
		$json = '[';
		$first = true;
		
		$y = date('Y'); 
		$m = date($data['Select_Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;

		

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `sales_tax` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`sales_tax`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND sales_tax = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`sales_tax`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND sales_tax != 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		foreach ($quotation_save as $key => $value) {

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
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

			$json .= '"Code":"'.$value['rand_code'].'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

			if($data['Tax_Type'] == 'Total_Amount'){
				
				if($value['cst'] == 0){
					$json .= '"cst_tax":"0", ';
				}else{
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					$cst_count_ += round($invoice_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
				}

				if($value['sales_tax'] == 0){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['sales_tax'];				
					$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_;
					$vat_count_ += round($invoice_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
				}	
				
				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['sales_tax'].' %", ';
				
				
				$total_amount_ += $invoice_data_get_;

				$vat_count_all += $invoice_data_get_;

			}elseif($data['Tax_Type'] == 'CST'){
				$tax_val = $value['cst'];				
				$invoice_data_get_m = ($value['cst'] / 100) * $invoice_data_get_;
				$cst_count_ += round($invoice_data_get_m,2);

				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';

				$json .= '"vat_tax":"No Info", ';
				$json .= '"vat_":"No Info", ';
				
				$total_amount_ += $invoice_data_get_;

				$vat_count_all += $invoice_data_get_m;	

			}elseif($data['Tax_Type'] == 'VAT'){
				$tax_val = $value['sales_tax'];				
				$invoice_data_get_m = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$vat_count_ += round($invoice_data_get_m, 2);

				$json .= '"cst_":"No Info", ';
				$json .= '"cst_tax":"No Info", ';

				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"vat_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
				$json .= '"vat_":"'.$value['sales_tax'].' %", ';
				
				$total_amount_ += $invoice_data_get_;		
				
				$vat_count_all += $invoice_data_get_m;		
			
			}elseif($data['Tax_Type'] == 'NilTax'){
				
				if($value['cst'] == 0){
					$json .= '"cst_tax":"0", ';
				}else{
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					$cst_count_ += round($invoice_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
				}

				if($value['sales_tax'] == 0){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['sales_tax'];				
					$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_;
					$vat_count_ += round($invoice_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
				}	
				
				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['sales_tax'].' %", ';
				
				
				$total_amount_ += $invoice_data_get_;

				$vat_count_all += $invoice_data_get_;

			}

			$json .= '"invoice_number":"'.$value['num_form'].'", ';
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
	function payment_pending_data_display_total_days_reGSTPO($data)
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
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'Customer'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		foreach ($quotation_save as $key => $value) {

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}

			if($value['sales_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
							
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
							
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						
						$p_amt += $invoice_data_get_chack_;
					}
					$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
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

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

					
						
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
					}

					if($value['sales_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['sales_tax'];				
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_;
						$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
					}
					
					$json .= '"amount_":"Rs. '.round($invoice_data_get_chack,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['sales_tax'].' %", ';
					
					
					$total_amount_ += $invoice_data_get_chack_;

					$vat_count_all += $invoice_data_get_chack_;

					$json .= '"invoice_number":"'.$value['num_form'].'", ';
					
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


	function payment_collection_data_display_total_days_reGSTPO($data)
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
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "credit" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'Customer'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "credit" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		foreach ($quotation_save as $key => $value) {

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}

			if($value['sales_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
							
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
							
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						
						$p_amt += $invoice_data_get_chack_;
					}
					$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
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

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

					
						
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
					}

					if($value['sales_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['sales_tax'];				
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_;
						$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
					}
					
					$json .= '"amount_":"Rs. '.round($invoice_data_get_chack,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['sales_tax'].' %", ';
					
					
					$total_amount_ += $invoice_data_get_chack_;

					$vat_count_all += $invoice_data_get_chack_;

					$json .= '"invoice_number":"'.$value['num_form'].'", ';
					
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

    function payment_pending_data_display_total_month_reGSTPO($data){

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
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'Customer'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		foreach ($quotation_save as $key => $value) {

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}

			if($value['sales_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						$p_amt += $invoice_data_get_chack_;
					}

					$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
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

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

											
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
					}

					if($value['sales_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['sales_tax'];				
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_chack_;
						$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
					}	
					
					$json .= '"amount_":"Rs. '.round($invoice_data_get_chack_,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['sales_tax'].' %", ';
					
					$total_amount_ += $invoice_data_get_chack_;

					$vat_count_all += $invoice_data_get_chack_;

					$json .= '"invoice_number":"'.$value['num_form'].'", ';
					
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


	 function payment_pending_data_display_total_customer_reGSTPO($data){

		$json = '[';
		$first = true;
	
		$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE `payment_type` != "cash" AND `payment` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `dalate_` = 0 ');
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;

		foreach ($quotation_save as $key => $value) {
			
			
			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);

			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);

			if($value['cst'] == 0){
				$cst_ehack_ma = '0';
			}else{
				$cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
				$tpcv = round($cst_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}

			if($value['sales_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
			}

			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			
			//echo $invoice_data_get_chack_;

			if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
						}
					}else{
						$p_amt_ind = 0;
						$p_amt += $invoice_data_get_chack_;
					}

					$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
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

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

											
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
					}

					if($value['sales_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['sales_tax'];				
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_chack_;
						$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
					}	
					
					$json .= '"amount_":"Rs. '.round($invoice_data_get_chack_,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['sales_tax'].' %", ';
					
					$total_amount_ += $invoice_data_get_chack_;

					$vat_count_all += $invoice_data_get_chack_;

					$json .= '"invoice_number":"'.$value['num_form'].'", ';
					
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
}





class GSTPOVars{
	public $SDId;
	public $BillNumber;
	public $RadCode;
	public $Vat;
	public $CST;
	public $transport;
	public $NB;
	public $Unload;
	public $For_;
	public $ReqNo;
	public $GSTPODate;
	public $FaxNo;
	public $OnOrOff;
	public $OnOffCode;
	public $PAndF;
	public $LodingCharge;
	public $ED;
	public $CrecCommiss;
	public $Email;
	public $EmLogin;
	public $EmLoginPass;
	public $Payment;	
	public $ChequeAmount;
	public $DateCredit;
	public $ChequeInfoCredit;
	public $CreditAdvanceAmount;
	public $DateAndTime;
	public $Date_;
	public $OurRefNo;
}