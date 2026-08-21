<?php

class Send_Enquiry_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

		public function Invoice_Max_Valus($For){
		
		if($For == ''){
			$dat = $this->db->select('SELECT MAX(billnum) AS MAX_VALUE FROM po_bills');
			return $dat[0]['MAX_VALUE'];
		}else{
			$dat = $this->db->select('SELECT MAX(billnum) AS MAX_VALUE FROM po_bills WHERE `for_` = "'.$For.'"');
			return $dat[0]['MAX_VALUE'];
			
		}


	}

	function convert_to_purchase($id)
{

$enquiry_info=$this->db->select('SELECT *  FROM enquiry_save where e_s_id="'.$id.'"');
$data=$enquiry_info[0];
$s_d_id=$data['s_d_id'];
$items=$this->db->select('SELECT *  FROM add_items_manage where rad_code="'.$enquiry_info[0]['rad_code'].'"');
	$max_val = $this->Invoice_Max_Valus($enquiry_info[0]['for'])+1;
		$o_t_d = date("Y-m-d_g:i:s A");
		$Email = Session::get('Email');
		$date_ = date("Y-m-d");
		$_code = rand(0,91050969);

		if(Session::get('Email') == 'admin@bheru.in'){
			$Email = 'enquiry@deltongroup.in';
			$EmLogin = 'enquiry@deltongroup.in';
			$EmLoginPass = 'Champa1hydraulics';
		}else{
			$Email = Session::get('Email');
			$EmLogin = Session::get('Em_Login');
			$EmLoginPass = Session::get('Em_Pass');
		}

	$arr = array(
			'billnum' =>$max_val+1,
			'rand_code'=>$_code,
			'date_'=>$date_,
			'date_time'=>date("Y-m-d_g:i:s A"),
			'vat'=>$data['sales_tax'],
			'cst'=>$data['cst'],
			'p_and_f'=>$data['p_f'],
			'transport'=>'',
			'unload'=>'',
			'req_no'=>'',
			'nb'=>$data['note_1'],
			'ed'=>$dara['ed'],
			'lodingcharge'=>'',
			'creccommiss'=>'',
			'faxno'=>'',
			'ourrefno'=>'',
			'for_'=>$data['for'],
			'paymenttype'=>'',
			'creditdate'=>'',
			'credit_advance_amount'=>'',
			'cheque_info'=>'',
			'cheque_amount'=>'',
			'on_or_off'=>'',
			'madebyemail'=>$Email,
			'madebylogin'=>$EmLogin,
			'madebypass'=>$EmLoginPass,
			'supplier_id'=>$data['s_d_id'] 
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
		
		
		
		
		$this->db->query($sql);
	$gstpo_id = $this->db->lastInsertId();

		foreach($items as $item)
		{
unset($item['a_i_m_id']);
$item['rad_code']=$_code;
$item['gross']=0;
$item['camount']=0;
$item['iamount']=0;
$item['samount']=0;
 $this->db->insert('add_items_manage',$item);

		}
$s_info=$this->db->select('select supplier_code from supplier_add where s_a_id="'.$s_d_id.'"');

$s_code=$s_info[0]['supplier_code'];

$emails=$this->db->select('select * from suppliers_multiple_emails where supplier_code="'.$s_code.'"');

foreach($emails as $email)
{
$insert_email=array();
$insert_email['gstpo_id']=$gstpo_id;
$insert_email['s_m_d_id']=$email['s_m_d_id'];

$insert_email['email']=$email['email'];
$insert_email['name']=$email['name'];

$insert_email['mobile']=$email['mobile'];
$insert_email['mr_ms']=$email['mr_ms'];

$insert_email['del_status']='0';
$insert_email['send_status']='0';
$this->db->insert("gstpo_mails",$insert_email);

}
//exit;
header("Location:".URL."GSTPO");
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
	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="11"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}

	public function Get_Supplier($value){
		$data_ = array();
		
		$sql = 'SELECT * FROM supplier_add WHERE company_name LIKE "%'.$value.'%" OR supplier_name LIKE "%'.$value.'%" OR brands LIKE "%'.$value.'%" LIMIT 10';
	
		
		$data = $this->db->select($sql);
		
		foreach ($data as $key => $row) {
			 $s_m_d_vals = $this->suppliers_multiple_names_and_emails($row['rand_code']);
			 $data_[] = array(
	                    'label' 			=> 	$row['brands'].' - ('.$row['company_name'].' - '.$row['supplier_name'].' || '.$row['area'].' || '.$row['city'].')',
	                    'value' 			=> 	trim($row['supplier_name']),
	                    's_a_id' 			=>	$row['s_a_id'],
	                    'supplier_name'		=>	$row['supplier_name'],
	                    'company_name'		=>	$row['company_name'],
						'tin_number'		=>	$row['tin_number'],
						'cst_number'		=>	$row['cst_number'],
						'area'				=>	$row['area'],
						'fax'				=>	$row['fax'],
						'landmark'			=>	$row['landmark'],
						'supplier_email'	=>	$row['supplier_email'],
						'state'				=>	$row['state'],
						'address'			=>	$row['address'],
						'supplier_code'		=>	$row['supplier_code'],
						'rand_code'			=>	$row['rand_code'],
						'mobile_number'		=>	$row['supplier_mobile'],
						'landline_number'	=>	$row['landline_number'],
						'country'			=>	$this->cuntry_get($row['country']),
						'city'				=>	$row['city'],
						'pin_code'			=>	$row['pin_code'],
						'mr_ms'				=>  $row['mr_ms'],
						'department_name'	=>	$row['department_name'],
						'ecc_number'		=>	$row['ecc_number'],
						'ref_no'			=>  $row['ref_no'],
						'brands'			=> 	$row['brands'],
						'all_data'			=>	$s_m_d_vals['sup_data'],
						'sup_data_count'	=>	$s_m_d_vals['sup_data_count']
	                    );
		}

		echo json_encode($data_);

	}

	function suppliers_multiple_names_and_emails($rand){
		$data_v = array();
		$allVal = $this->db->select('SELECT * FROM suppliers_multiple_emails WHERE code_ = '.$rand.' ');
		//echo count($allVal);
	
			$sup_data = '';
			foreach ($allVal as $value) {
				$sup_data .= '<tr><td class="data_span"><input type="checkbox" name="sup_info_[]" id="sup_info_" value="'.$value['email'].'||||'.$value['mr_ms'].'. '.$value['name'].' ('.$value['mobile'].')'.$value['s_m_d_id'].'"></td><td class="data_span">'.$value['mr_ms'].'</td><td class="data_span">'.$value['name'].'</td><td class="data_span">'.$value['mobile'].'</td><td class="data_span">'.$value['email'].'</td></tr>';
			}
			$data_v['sup_data'] = substr($sup_data, 0,-8);
			$data_v['sup_data_count'] = count($allVal);
		
		return $data_v;
	}
//"all_data":"Mr---V. Prem Kumar---9379662692---v_premkumar@irco.com","sup_data_count":1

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

	

	function Enquiry_Update($data){
		
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rand_Code', array(':Rand_Code'=>$data['Rad_Code']));
		if(count($add_email) == 0){
			$add_email_val = '';
		}else{
			$add_email_val = 'Yes';
		}
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE enquiry_id = :Enquiry_Id', array(':Enquiry_Id'=>$data['Rad_Code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}

		$postData = array(
				'mr_ms'=>$data['Mr_Ms'],
				'enquiry_date'=>$data['Enquiry_Date'],
				'email_subject_text'=>$data['Email_Subject_Text'],
				'enquiry_start_text'=>$data['Enquiry_Start_Text'],
				'sms_text'=>$data['SMS_Text'],
				'note_1'=>$data['Note_1'],
				'for'=>$data['For'],
				'email_status'=>'Pending',
				'add_email_check'=>$add_email_val,
				'catalog_files_check'=>$catalog_files_val
		);	
		$this->db->update('enquiry_save', $postData, "`e_s_id` = '{$data['e_id']}' ");
		
		$this->e_d_a_s();

		Session::set('Success','Enquiry Successfully Saved..');
		header('Location:'.URL.'Send_Enquiry');
		exit();
	}

	function Get_Supplier_Emails($value){
		$data = $this->db->select('SELECT DISTINCT emails FROM add_email WHERE emails LIKE "%'.$value.'%" LIMIT 10');
		$json = '[';
		$first = true;
		foreach ($data as $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['emails'].'",';
			$json .= '"label":"'.$value['emails'].'"}';
		}
		$json .= ']';
		echo $json;
	}

	public function Enquiry_Data_Display($id){
		$data = array();
		$qt_data = $this->db->select('SELECT * FROM enquiry_save WHERE e_s_id = :E_S_Id',array(':E_S_Id'=>$id));
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');				
		$data['qt_data'] = $qt_data;
		$data['add_items_manage'] = $add_items_manage;
		
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE enquiry_id = "'.$qt_data[0]['rad_code'].'"');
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
		$data['company_details'] = $this->company_details_();
		return $data;
	}

	public function company_details_(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}
public function company_details__(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details where c_d_id!="3"');
	}
	public function Attachments_Files_Data_Insert($data){
		$this->db->insert('catalog_files',array(
			'files_name'	=> $data['File_Name'],
			'enquiry_id'	=> $data['Enquiry_Id']
		));
	}

	function Enquiry_Save($data){

		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
		if(Session::get('Email') == 'admin@bheru.in'){
			$Email = Session::get('Email');
			$Em_Login = Session::get('Em_Login');
			$Em_Pass = Session::get('Em_Pass');
		}else{
			$Email = Session::get('Email');
			$Em_Login = Session::get('Em_Login');
			$Em_Pass = Session::get('Em_Pass');
		}
		//print_r($_SESSION);exit;
		//echo $Em_Login;exit;
		$data_em = $this->db->select('SELECT * FROM employee_add WHERE send_email_ = :Email', array(':Email'=>$Email));
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rand_Code', array(':Rand_Code'=>$data['rad_code']));
		if(count($add_email) == 0){
			$add_email_val = '';
		}else{
			$add_email_val = 'Yes';
		}
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE enquiry_id = :Enquiry_Id', array(':Enquiry_Id'=>$data['rad_code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}

		if(count($this->Enquiry_Max_Valus()) == 0){
			$max_val = '1000';
		}else{
			$max_val = $this->Enquiry_Max_Valus()+1;
		}
		$sup_info_ = '';
		$sup_info_em = '';
		$sup_mail_count_val = '';
		if($data['sup_info_'] == 'N/A'){
			$sup_info_ .= 'N/A';
			$sup_info_em .= 'N/A';
			$sup_mail_count_val .= '0';
		}elseif(count($data['sup_info_']) == 1){
			$sup_info_email = explode('||||', $data['sup_info_'][0]);
			$sup_info_ .= $sup_info_email[1];
			$sup_info_em .= $sup_info_email[0];
			$sup_mail_count_val .= '1';
		}else{
			foreach ($data['sup_info_'] as $value) {
				$values = explode('||||', $value);
				$sup_info_ .= $values[1].' / ';
				$sup_info_em .= $values[0].'---';
			}
			$sup_info_ = substr($sup_info_, 0,-3);
			$sup_info_em = substr($sup_info_em, 0,-3);
			$sup_mail_count_val .= 'more';
		}
		$q_s_d = $this->db->insert('enquiry_save',array(
				'rad_code'=>$data['rad_code'],
				's_d_id'=>$data['s_d_id'],
				'mr_ms'=>$data['Mr_Ms'],
				'person_name'=>$data['Person_Name'],
				'enquiry_date'=>$data['Enquiry_Date'],
				'enquiry_number'=>$max_val,
				'enquiry_start_text'=>$data['Enquiry_Start_Text'],
				'email_subject_text'=>$data['Email_Subject_Text'],
				'sms_text'=>$data['SMS_Text'],
			
				'note_1'=>$data['Note_1'],
				
				'for'=>$data['For'],
				'made_it'=>Session::get('Email'),
				'made_it_user'=>Session::get('Em_Name'),
				'made_it_pass'=>Session::get('Em_Name'),
				'date_time_'=>$o_t_d,
				'date_'=>$date_,
				'email_status'=>'Pending',
				'sms_status'=>'Pending',
				'print_root'=>'Print',
				'add_email_check'=>$add_email_val,
				'catalog_files_check'=>$catalog_files_val,
				'em_first_name'=>'',
				'em_last_name'=>'',
				'em_land_line'=>'',
				'em_signature'=>'',
				'email_mobile_name'=>'',
				'sup_emails'=>$sup_info_em,
				'sup_mail_count'=>$sup_mail_count_val
		));
		$e_f_c_id = $this->db->lastInsertId();
		//echo $e_f_c_id;exit;
		$this->db->insert('enquiry_for_suppliers',array(
				'enquiry_id'=>$e_f_c_id,
				's_d_id'=>$data['s_d_id'],
				'company_name'=>$data['Company_Name'],
				'supplier_name'=>$data['Supplier_Name'],
				'tin_number'=>$data['TIN_Number'],
				'cst_number'=>$data['CST_Number'],
				'supplier_code'=>$data['Supplier_Code'],
				'ecc_number'=>$data['ECC_Number'],
				'area_location'=>$data['Area_Location'],
				'country'=>$data['Country'],
				'state'=>$data['State'],
				'city'=>$data['City'],
				'ref_no'=>$data['Ref_No'],
				'address'=>$data['Address'],
				'mobile_number'=>$data['Mobile_Number'],
				'landline_number'=>$data['Landline_Number'],
				'pin_code'=>$data['Pin_Code'],
				'landmark'=>$data['Landmark'],
				'fax'=>$data['Fax'],
				'email'=>$data['Email'],
				'enquiry_number'=>$max_val,
				'enquiry_date'=>$data['Enquiry_Date'],
				'department_name'=>$data['Department_Name'],
				'brand'=>$data['Brands'],
				'email_mobile_name'=>$sup_info_,
				'sup_emails'=>$sup_info_em,
				'sup_mail_count'=>$sup_mail_count_val

		));

		$this->e_d_a_s();

		Session::set('Success','Enquiry Successfully Saved..');
		header('Location:'.URL.'Send_Enquiry');
		exit();

	}

	public function Enquiry_Sent_Email_And_Sms($id){
			$qt_data = $this->db->select('SELECT * FROM enquiry_save WHERE e_s_id = :E_S_Id',array(':E_S_Id'=>$id));
			
			$pdf_ = $this->Enquiry_Email_With_($id);

			require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';

			$qt_data_ = $this->db->select('SELECT * FROM enquiry_for_suppliers WHERE enquiry_id = :Enquiry_Id',array(':Enquiry_Id'=>$id));
			
			foreach ($qt_data_ as $key => $value) {
					
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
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
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				if($qt_data[0]['person_name'] == 'N/A'){
					$all_data_sup = $qt_data[0]['email_mobile_name'];
				}else{
					$all_data_sup = $qt_data[0]['mr_ms'].' '.$qt_data[0]['person_name'];
				}

					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$all_data_sup.'</font>,</h3>
								'.$qt_data[0]['enquiry_start_text'].'<br/><br/><br/>
								Certificate Belonging To The Offered Products : <br/>
								Data Sheet & Catalog (Drawing) : <br/>
								Technical Specifications : <br/>
								Validity Offer : <br/>
								Estimate Weight : <br/>
								Warranty Period : <br/>
								Excise Duty : <br/>
								Sales Tax : <br/>
								Freight : <br/>
								Validity : <br/>
								P&F : <br/>
								CESS : <br/>
								Payment : <br/>
								Dely Period : <br/>
								CST : <br/>

							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$qt_data[0]['em_signature'].'</font> | <font color="#f5821f">Bheru</font> <font color="#555555">Industrial Suppliers</font></h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,96&104,Nungambakkam High Road,Chennai-600034
									</div>
								</div>
									<div>Web Site :- www.bheruindustrialsuppliers.com </div>
									<div>Email id :- sales@bheruindustrialsuppliers.com</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = $qt_data[0]['email_subject_text'];
				$mail->Body     = $msg;
				
				
				$address 		= $value['email'];
				if($value['email'] == 'N/A'){
					if($value['sup_mail_count'] == 'more'){
						$sup_emails = explode('---', $value['sup_emails']);
						foreach ($sup_emails as $sup_emails_value) {
							$mail->AddAddress($sup_emails_value);
						}
					}else{
						$mail->AddAddress($value['sup_emails']);
					}
				}else{
					$mail->AddAddress($address);
				}
				if($qt_data[0]['add_email_check'] == ''){
					//$mail->AddAddress($address);
				}else{
					//$mail->AddAddress($address);
					$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($rand_code as $values) {
						$mail->AddAddress($values['emails']);	
					}
				}
				
                   $mail->AddAddress('info@bheruindustrialsuppliers.com');
				 $mail->AddAddress('sales@bheruindustrialsuppliers.com');

                   
				$invoice = 'E'.$value['enquiry_number'].' BHERU '.$value['enquiry_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				if($qt_data[0]['catalog_files_check'] == ''){
					
				}else{
					$quotation_id = $this->db->select('SELECT * FROM catalog_files WHERE enquiry_id = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($quotation_id as $value_a) {
						$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/bheruerp/uploads/'.$value_a['enquiry_id'].'_'.$value_a['files_name']);	
					}
				}

				 if(!$mail->Send())
				    {
				       $this->EmailSendByGmailWithOutDis($id,$pdf_,$qt_data,$qt_data_);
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
				    }

					$this->db->update('enquiry_save', $postData_, "`e_s_id` = '{$id}' ");
					$this->e_d_a_s();

					Session::set('Success','Enquiry Sent Successfully..');
					header('Location:'.URL.'Send_Enquiry');
					exit();
			}

	}
public function EmailSendByGmailWithOutDis($id,$pdf_,$qt_data,$qt_data_){


			foreach ($qt_data_ as $key => $value) {
					
				$mail = new PHPMailer(); // create a new object
				$mail->IsSMTP(); // enable SMTP
				//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
				
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
			$mail->Username = 'pragnyasoftwaretesting@gmail.com';
				$mail->Password = 'pragnyapcc';

				//$mail->Username = 'deltonaircontrol@gmail.com';
				//$mail->Password = 'DACSAPNA12';

				$mail->SetFrom('pragnyasoftwaretesting@gmail.com');
				$mail->FromName = 'BHERU INDUSTRIALS SUPPLIERS';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				if($qt_data[0]['person_name'] == 'N/A'){
					$all_data_sup = $qt_data[0]['email_mobile_name'];
				}else{
					$all_data_sup = $qt_data[0]['mr_ms'].' '.$qt_data[0]['person_name'];
				}

					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$all_data_sup.'</font>,</h3>
								'.$qt_data[0]['enquiry_start_text'].'<br/><br/><br/>
								Certificate Belonging To The Offered Products : <br/>
								Data Sheet & Catalog (Drawing) : <br/>
								Technical Specifications : <br/>
								Validity Offer : <br/>
								Estimate Weight : <br/>
								Warranty Period : <br/>
								Excise Duty : <br/>
								Sales Tax : <br/>
								Freight : <br/>
								Validity : <br/>
								P&F : <br/>
								CESS : <br/>
								Payment : <br/>
								Dely Period : <br/>
								CST : <br/>

							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$qt_data[0]['em_signature'].'</font> | <font color="#f5821f">Bheru</font> <font color="#555555">Industrial Suppliers</font></h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,96&104,Nungambakkam High Road,Chennai-600034
									</div>
								</div>
									<div>Web Site :- </div>
									<div>Email id :- </div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = $qt_data[0]['email_subject_text'];
				$mail->Body     = $msg;
				
				
				$address 		= $value['email'];
				if($value['email'] == 'N/A'){
					if($value['sup_mail_count'] == 'more'){
						$sup_emails = explode('---', $value['sup_emails']);
						foreach ($sup_emails as $sup_emails_value) {
							$mail->AddAddress($sup_emails_value);
						}
					}else{
						$mail->AddAddress($value['sup_emails']);
					}
				}else{
					$mail->AddAddress($address);
				}
				if($qt_data[0]['add_email_check'] == ''){
					//$mail->AddAddress($address);
				}else{
					//$mail->AddAddress($address);
					$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($rand_code as $values) {
						$mail->AddAddress($values['emails']);	
					}
				}
				

				$invoice = 'E'.$value['enquiry_number'].' Bheru '.$value['enquiry_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				if($qt_data[0]['catalog_files_check'] == ''){
					
				}else{
					$quotation_id = $this->db->select('SELECT * FROM catalog_files WHERE enquiry_id = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($quotation_id as $value_a) {
						$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/bheruerp/uploads/'.$value_a['enquiry_id'].'_'.$value_a['files_name']);	
					}
				}

				 if(!$mail->Send())
				    {
				    echo "Mailer Error: " . $mail->ErrorInfo;
				    $postData_ = array(
						'email_status'=>'Error'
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
							'email_status'=>'Success'
						);
				    }

					$this->db->update('enquiry_save', $postData_, "`e_s_id` = '{$id}' ");
					$this->e_d_a_s();

					Session::set('Success','Enquiry Sent Successfully..');
					header('Location:'.URL.'Send_Enquiry');
					exit();
			}
	}

	public function Enquiry_Email_With_($id){
		$qt_data = $this->db->select('SELECT * FROM enquiry_save WHERE e_s_id = :E_S_Id',array(':E_S_Id'=>$id));		
		//$customer_details = $this->db->select('SELECT * FROM enquiry_for_suppliers WHERE enquiry_id = "'.$id.'"');	


		$s_d_id=$qt_data[0]['s_d_id'];
	$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$s_d_id.'"');	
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
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
			$html = '<div id="top_div">';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #4B0082;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			/*$html .= '<td rowspan="3" style=""></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';*/
			$html .= '<tr>';
			$html .= '<td>'.$company_details[0]['address'].' WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>GST No.</td><td>'.$company_details[0]['gst_number'].'</td></tr></table>';			
			
			//$html .= '<div align="center">Authorised Distributors For :</div>';
			//$html .= '<hr style="color:#4B0082;margin-bottom:0px;"/>';
			//$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="width:33%;border:0px;" align="right"><img src="'.DC.'/public/images/PneumaxLogo.jpg" style="width:40px;"></td><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/IngersollRand_LogoRd.jpg" style="width:100px;"></td><td style="border:0px;width:33%;" align="left"><img src="'.DC.'/public/images/jelpc_logo.jpg" style="width:100px;"></td></tr></table>'; 
			//$html .= '<hr style="color:#4B0082;margin-bottom:0px;"/>';
			
		if(!empty($customer_details[0]['department_name'])){
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;font-size:20px;margin-bottom:10px;width:50%;">Department Name : <strong style="font-size:20px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
			$html .= '<td style="border:0px;text-align:right;font-size:24px;margin-bottom:10px;width:50%;">Enquiry No.<strong style="font-size:24px;font-weight:normal;color:red;">'.$customer_details[0]['enquiry_number'].'</strong></td>';
			$html .= '</tr>';
			$html .= '</table>';
		}else{
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:right;font-size:28px;margin-bottom:10px;width:100%;">Enquiry No.<strong style="font-size:24px;font-weight:normal;color:red;">'.$customer_details[0]['enquiry_number'].'</strong></td>';
			$html .= '</tr>';
			$html .= '</table>';
		}		

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#4B0082;color:#fff;font-size:18px;">Kind Attn</td>';
			if($c_d_value['supplier_name'] == 'N/A'){
				$html .= '<td colspan="3" style="width:47%;background-color:#4B0082;color:#fff;font-size:18px;">'.$c_d_value['email_mobile_name'].'</td>';
			}else{
				$html .= '<td colspan="3" style="width:47%;background-color:#4B0082;color:#fff;font-size:18px;">'.$qt_data[0]['mr_ms'].'. '.$c_d_value['supplier_name'].' ('.$c_d_value['mobile_number'].')</td>';
			}
			/*$html .= '<td style="width:13%;border-top:1px solid #4B0082;background-color:#4B0082;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';*/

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
			$html .= '<tr>';
			$html .= '<td rowspan="5" style="width:12%;background-color:#4B0082;border-top:1px solid #4B0082;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="5" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#4B0082;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['enquiry_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#4B0082;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#4B0082;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#4B0082;color:#fff;">GST No</td>';
			$html .= '<td>'.$c_d_value['gst_number'].'</td>';
			$html .= '</tr>';

			/*$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#4B0082;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';*/

			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['enquiry_start_text'].'</div>';
		
		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		//$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price(INR)</td>';
		//$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price(INR)</td>';
		if($add_items_manage[0]['dis'] == '0'){

		}else{
			$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
			$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
			$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">% Price(INR)</td>';
		
		}
		//$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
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
			//$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';
			//$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['total'],2).'</td>';

			if($I_value['dis'] == '0'){
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis_price'],2).'/-</td>';			
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			//$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			

		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#4B0082;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';

		$html .= '<div id="right_div_" style="float:right;">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		//$html .= '<div style="text-align:right;font-size:18px;font-weight:bold;">Pramod Surana</div>';
		$html .= '</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
	//	$mpdf->Output();exit;
		return $mpdf->Output('Delton_Exports_Enquiry.pdf','S');
	}

	public function GetEnquiryRecords(){
		$Query = "SELECT es.* FROM enquiry_save as es ORDER BY e_s_id DESC";
		$sth = $this->db->prepare($Query);
		$sth->execute();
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
			$company_name = $this->company_name_get($value['s_d_id']);
			//print_r($company_name);continue;
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			if($value['person_name'] == 'N/A'){
				$person_name = trim($value['email_mobile_name']);
			}else{
				$person_name = trim($value['person_name']).' ('.trim($company_name['supplier_mobile']).')';
			}
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"e_s_id":"'.$value['e_s_id'].'",';
			$json .= '"lastpage":"'.$LastPage.'", ';
			$json .= '"supplier_name":"'.$person_name.'", ';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"brand":"'.$company_name['brands'].'", ';
			$json .= '"enquiry_number":"'.$value['enquiry_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function GetEnquiryRecordsByCom($valu){

		$Query = 'SELECT es.* FROM enquiry_save AS es WHERE es.person_name like "%'.$valu.'%" ';
		$sth = $this->db->prepare($Query);

		$sth->execute();
		
		$data = $sth->fetchAll();

		$json = '[';
		$first = true;
		foreach ($data as $key => $value) {
			$company_name = $this->company_name_get($value['s_d_id']);


			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			if($value['person_name'] == 'N/A'){
				$person_name = $value['email_mobile_name'];
			}else{
				$person_name = $value['person_name'].' ('.$company_name['supplier_mobile'].')';
			}
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"e_s_id":"'.$value['e_s_id'].'",';
			$json .= '"supplier_name":"'.$person_name.'", ';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"brand":"'.$company_name['brands'].'", ';
			$json .= '"enquiry_number":"'.$value['enquiry_number'].'"}';
			
		}

		$json .= ']';
		echo $json;

	}

	public function e_d_a_s(){
		


		$json = '[';
		$first = true;
		$enquiry_save = $this->db->select('SELECT * FROM enquiry_save ORDER BY e_s_id DESC');
		foreach ($enquiry_save as $key => $value) {
			$company_name = $this->company_name_get($value['s_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			if($value['person_name'] == 'N/A'){
				$person_name = $value['email_mobile_name'];
			}else{
				$person_name = $value['person_name'].' ('.$company_name['supplier_mobile'].')';
			}
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"e_s_id":"'.$value['e_s_id'].'",';
			$json .= '"supplier_name":"'.$person_name.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"brand":"'.$company_name['brands'].'", ';
			$json .= '"enquiry_number":"'.$value['enquiry_number'].'"}';
			
		}

		$json .= ']';
		echo $json;
		
		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT']."/Admin/json/save_enquiry_data.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function Enquiry_Print($id){
		$qt_data = $this->db->select('SELECT * FROM enquiry_save WHERE e_s_id = :E_S_Id',array(':E_S_Id'=>$id));		
		//$customer_details = $this->db->select('SELECT * FROM enquiry_for_suppliers WHERE enquiry_id = "'.$id.'"');	

		$s_d_id=$qt_data[0]['s_d_id'];
	$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$s_d_id.'"');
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
			$html .= '<td style="border:0px;text-align:center;font-size:22px;width:100%;">ENQUIRY</td>';					
			$html .= '</tr>';
			$html .= '</table>';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #4B0082;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td rowspan="3" style=""></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td>'.$company_details[0]['address2'].'<br/> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"></td><td style="border:0px;"></td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>GST No.</td><td>'.$company_details[0]['gst_number'].'</td></tr></table>';			
			
			//$html .= '<div align="center">Authorised Distributors For :</div>';
			//$html .= '<hr style="color:#4B0082;margin-bottom:0px;"/>';
			//$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="width:33%;border:0px;" align="right"><img src="'.DC.'/public/images/PneumaxLogo.jpg" style="width:40px;"></td><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/IngersollRand_LogoRd.jpg" style="width:100px;"></td><td style="border:0px;width:33%;" align="left"><img src="'.DC.'/public/images/jelpc_logo.jpg" style="width:100px;"></td></tr></table>'; 
			//$html .= '<hr style="color:#4B0082;margin-bottom:0px;"/>';
			
		if(!empty($customer_details[0]['department_name'])){
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;font-size:20px;margin-bottom:10px;width:50%;">Department Name : <strong style="font-size:20px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
			$html .= '<td style="border:0px;text-align:right;font-size:24px;margin-bottom:10px;width:50%;">Enquiry No.<strong style="font-size:24px;font-weight:normal;color:red;">'.$customer_details[0]['enquiry_number'].'</strong></td>';
			$html .= '</tr>';
			$html .= '</table>';
		}else{
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:right;font-size:28px;margin-bottom:10px;width:100%;">Enquiry No.<strong style="font-size:24px;font-weight:normal;color:red;">'.$customer_details[0]['enquiry_number'].'</strong></td>';
			$html .= '</tr>';
			$html .= '</table>';
		}		

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#4B0082;color:#fff;font-size:18px;">Kind Attn</td>';
			if($c_d_value['supplier_name'] == 'N/A'){
				$html .= '<td colspan="3" style="width:47%;background-color:#4B0082;color:#fff;font-size:18px;">'.$c_d_value['email_mobile_name'].'</td>';
			}else{
				$html .= '<td colspan="3" style="width:47%;background-color:#4B0082;color:#fff;font-size:18px;">'.$qt_data[0]['mr_ms'].'. '.$c_d_value['supplier_name'].' ('.$c_d_value['mobile_number'].')</td>';
			}
			/*$html .= '<td style="width:13%;border-top:1px solid #4B0082;background-color:#4B0082;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';*/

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
			$html .= '<tr>';
			$html .= '<td rowspan="5" style="width:12%;background-color:#4B0082;border-top:1px solid #4B0082;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="5" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#4B0082;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['enquiry_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#4B0082;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#4B0082;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#4B0082;color:#fff;">GST No</td>';
			$html .= '<td>'.$c_d_value['gst_number'].'</td>';
			$html .= '</tr>';

			/*$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#4B0082;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';*/

			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['enquiry_start_text'].'</div>';
		
		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		//$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price(INR)</td>';
		//$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price(INR)</td>';
		if($add_items_manage[0]['dis'] == '0'){

		}else{
			$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
			$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
			$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">% Price(INR)</td>';
		
		}
		//$html .= '<td style="padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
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
			//$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';
			//$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['total'],2).'</td>';

			if($I_value['dis'] == '0'){
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis_price'],2).'/-</td>';			
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			//$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			

		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#4B0082;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';

		$html .= '<div id="right_div_" style="float:right;">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		//$html .= '<div style="text-align:right;font-size:18px;font-weight:bold;">Pramod Surana</div>';
		$html .= '</div>';
		$html .= '</div>';
//echo $html;exit;
		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}

	public function company_name_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT brands,supplier_name,supplier_mobile,company_name FROM supplier_add WHERE s_a_id = :S_A_Id',array(':S_A_Id'=>$id));
		$value['supplier_name'] = $qt_data[0]['supplier_name'];
		$value['brands'] = $qt_data[0]['brands'];
		$value['supplier_mobile'] = $qt_data[0]['supplier_mobile'];
		$value['company_name'] = $qt_data[0]['company_name'];
		return $value;
	}

	public function cuntry_get($id){
		$data = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		if(isset($data[0]['country_name']))
		{
         return $data[0]['country_name'];
		}
		else
		{
			return '';
		}
		
	}

	public function mr_or_ms_get($id){
		$data = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		return $data[0]['country_name'];
	}

	public function Enquiry_Max_Valus(){
		$dat = $this->db->select('SELECT MAX(enquiry_number) AS MAX_VALUE FROM enquiry_save');
		return $dat[0]['MAX_VALUE'];
	}

	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}

	function Enquiry_Delete($id){
		$delete_values = explode('---', $id);

		$sth = $this->db->prepare("DELETE FROM enquiry_save WHERE e_s_id = :E_S_Id");
		$sth->execute(array(':E_S_Id' => $delete_values[1]));

		$s_th = $this->db->prepare("DELETE FROM enquiry_for_suppliers WHERE enquiry_id = :Enquiry_Id");
		$s_th->execute(array(':Enquiry_Id' => $delete_values[1]));
		
		$this->e_d_a_s();

		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Send_Enquiry');
		exit();
	}
// /END //
}