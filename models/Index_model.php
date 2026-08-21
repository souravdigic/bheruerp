<?php

class Index_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

public function test()
	{
		
/*$this->db->query('UPDATE save_invoice_bill_business_terms set invoice_number="2531",num_form="2531" WHERE s_i_b_b_t_id="4596"');
$this->db->query('UPDATE save_invoice_bill_business_terms set invoice_number="2532",num_form="2532" WHERE s_i_b_b_t_id="4597"');
$this->db->query('UPDATE save_invoice_bill_business_terms set invoice_number="2533",num_form="2533" WHERE s_i_b_b_t_id="4598"');*/
echo 'Sourav-test';
		
	}
	public function get_eventnoti()
	{
		return $this->db->select('SELECT * FROM event_noti');
	}

	public function email_send(){
		require './libs/PHPMailerAutoload.php';
		require './libs/class.smtp.php';
		require './libs/class.phpmailer.php';

		
			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
			$mail->Host = "deltonexports.com";
			$mail->Port = 465; // or 587
			$mail->IsHTML(true);
			$mail->Username = "deltonexport@deltonexports.com";
			$mail->Password = "Deltonexports1234$#@!";
			$mail->SetFrom("deltonexport@deltonexports.com","John Doe");
			$mail->FromName = 'Delton Exports Quotation';
			
			$mail->WordWrap = 50;
			$mail->IsHTML(true);

			$mail->Subject  =  "Quotation Form Submitted";
			$mail->Body     =  "This is the body of the message.";
			$mail->AddAddress('phani787@gmail.com');

			// we can use file_get_contents to fetch binary data from a remote location
			$url = 'http://localhost/deltongroupquotation/Quotation_Entry/Quotation_Print/28';
			$binary_content = file_get_contents($url);
			
			$mail->AddStringAttachment($binary_content, "sales_invoice.pdf", $encoding = 'base64', $type = 'application/pdf');

			 if(!$mail->Send())
			    {
			    //echo "Mailer Error: " . $mail->ErrorInfo;
			    }
			    else
			    {
			    //echo "Message has been sent";
			    }

		$json = '[{';
		$first = true;	
		if (!$first) { $json .=  ','; } else { $first = false; }
		$json .= '"success":"successfully sent.."';
		$json .= '}]';			
		echo $json;
	}

	public function Add_events($data)
	{
		// insert new admission
		$this->db->insert( 'event_noti', array(

			'title'		=>	$data['title'],
			'type'		=>	$data['type']
		));

		$last_insert_id = $this->db->lastInsertId();

		if(!empty($last_insert_id)) {

			Session::set('Success','Successfully Added');

			header('Location:'.URL.'');
		}
	}


	public function del_event_noti($id)
	{
		$sth = $this->db->prepare("DELETE FROM event_noti WHERE id = :id");
		
		$sth->execute(array('id' => $id));

		Session::set('Success','Successfully Deleted');

		header('Location:'.URL.'');
	}
	public function count_customer_and_emp(){
		$data = array();
		$Query = "SELECT * FROM customer_details";
		$sth = $this->db->prepare($Query);
		$sth->execute();

		$Query1 = "SELECT * FROM employee_add";
		$sth1 = $this->db->prepare($Query1);
		$sth1->execute();	

                $Query3 = "SELECT * FROM brands";
		$sth3 = $this->db->prepare($Query3);
		$sth3->execute();

		$Query2 = "SELECT * FROM supplier_add";
		$sth2 = $this->db->prepare($Query2);
		$sth2->execute();

                $Query4 = "SELECT * FROM items";
		$sth4 = $this->db->prepare($Query4);
		$sth4->execute();

                $val = $this->db->select('SELECT SUM(qty) as qty_ FROM items');

		$data['customer_count'] = $sth->RowCount();
		$data['employee_count'] = $sth1->RowCount();
		$data['suppliers_count'] = $sth2->RowCount();
                $data['brands_count'] = $sth3->RowCount();
                $data['items_count'] = $sth4->RowCount();
                $data['to_items_count'] = $val[0]['qty_'];
		return $data;
	}
	public function data_display_days_wise(){
			//echo $this->getDay('Monday')->format('l d-m-Y');
			//echo $this->getDay('Sunday')->format('l d-m-Y');

			$Monday 	= $this->getDay('Monday')->format('Y-m-d');
			$Tuesday 	= $this->getDay('Tuesday')->format('Y-m-d');
			$Wednesday 	= $this->getDay('Wednesday')->format('Y-m-d');
			$Thursday 	= $this->getDay('Thursday')->format('Y-m-d');
			$Friday 	= $this->getDay('Friday')->format('Y-m-d');
			$Saturday 	= $this->getDay('Saturday')->format('Y-m-d');
			$Sunday 	= $this->getDay('Sunday')->format('Y-m-d');

			$Monday_ 	= $this->getDay('Monday')->format('dS M Y');
			$Tuesday_ 	= $this->getDay('Tuesday')->format('dS M Y');
			$Wednesday_ = $this->getDay('Wednesday')->format('dS M Y');
			$Thursday_ 	= $this->getDay('Thursday')->format('dS M Y');
			$Friday_	= $this->getDay('Friday')->format('dS M Y');
			$Saturday_ 	= $this->getDay('Saturday')->format('dS M Y');
			$Sunday_ 	= $this->getDay('Sunday')->format('dS M Y');

			$dates = array(
				'Monday'=>$Monday,
				'Tuesday'=>$Tuesday,
				'Wednesday'=>$Wednesday,
				'Thursday'=>$Thursday,
				'Friday'=>$Friday,
				'Saturday'=>$Saturday,
				'Sunday'=>$Sunday
				);
			$dates_ = array(
				'Monday'=>$Monday_,
				'Tuesday'=>$Tuesday_,
				'Wednesday'=>$Wednesday_,
				'Thursday'=>$Thursday_,
				'Friday'=>$Friday_,
				'Saturday'=>$Saturday_,
				'Sunday'=>$Sunday_
				);
			$json = '{
				"chart": {
					"formatnumberscale":"0",
					"caption": "DELTON PNEUMATICS",
					"subCaption": "Days Wise Quotation Reports ",
					"xAxisName": "Daily",
					"theme": "zune"
				},
				"data":[';
				$first = true;
                                 
				foreach ($dates as $key => $value) {
					//echo $key;
					if(Session::get('Email') == 'admin@bheru.in'){
						$Query = "SELECT * FROM quotation_save WHERE `date_` = '".$value."'";
					}else{

						$Query = "SELECT * FROM quotation_save WHERE `date_` = '".$value."' AND made_it = '".Session::get('Email')."' ";
					}
					$sth = $this->db->prepare($Query);
					$sth->execute();	
					$R_Count = $sth->RowCount();
					//echo $R_Count;
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{ 
						"label":"'.$key.'\n\n'.$dates_[$key].'",
	             		"value":"'.$R_Count.'"
					} ';
				}
				$json .= ']}';
				echo $json;
				$content = $json;
				$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/Admin/json/days_wise.json","wb");
				fwrite($fp,$content);
				fclose($fp);
			
	}

	public function data_display_month_wise(){
		
         
		$Months = array('Jan'=>'01','Feb'=>'02','Mar'=>'03','Apr'=>'04','May'=>'05','Jun'=>'06','Jul'=>'07','Aug'=>'08','Sep'=>'09','Oct'=>'10','Nov'=>'11','Dec'=>'12');
		$json = '{
				"chart": {
					"formatnumberscale":"0",
					"caption": "DELTON PNEUMATICS",
					"subCaption": "Month Wise Quotation Reports ",
					"xAxisName": "Daily",
					"theme": "zune"
				},
				"data":[';
				$first = true;
		foreach ($Months as $key => $value) {

			$y = date('Y'); 
			$m = date($value);
			$d = date('01'); 
			$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
			$one = $y.'-'.$m.'-'.$d.'<br/>';
			$two = $y.'-'.$m.'-'.$daysInMonth.'<br/>';
			if(Session::get('Email') == 'admin@bheru.in'){
				$Query = "SELECT * FROM quotation_save WHERE `date_` BETWEEN '".$one."' AND '".$two."' ";
			}else{

				$Query = "SELECT * FROM quotation_save WHERE `date_` BETWEEN '".$one."' AND '".$two."' AND made_it = '".Session::get('Email')."' ";
			}
			$sth = $this->db->prepare($Query);
			$sth->execute();	
			$R_Count = $sth->RowCount();
			if (!$first) { $json .=  ','; } else { $first = false; }
				$json .= '{ 
					"label":"'.$key.' '.date('Y').'\n",
             		"value":"'.$R_Count.' Q"
				} ';
			}
			$json .= ']}';
			echo $json;
			$content = $json;
			$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/Admin/json/month_wise.json","wb");
			fwrite($fp,$content);
			fclose($fp);
			/*$y = date('Y')-1;
			echo $delete_date = $y."-01-01";
			$date_format = 'Y-m-d';
			$current_date = date($date_format);
			$diff = date_diff(date_create_from_format($date_format, $delete_date), date_create());
			echo $months = $diff->m;*/
		
	}


	function getDay($day)
	{
	    $days = array('Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7);

	    $today = new DateTime();
	    $today->setISODate($today->format('o'), $today->format('W'), $days[ucfirst($day)]);
	    return $today;
	}


// /END //
}