<?php

class Customer_Add_Model extends Model {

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


	function Download_Customer()
	{
	//ini_set('max_execution_time','40000');
$current_date=date("d-m-Y");

    $xlsxUrl="customerreport_".$current_date.".xlsx";


  include 'Classes1/PHPExcel.php';
    include 'Classes1/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

     $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Company name');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Customer Name');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Mobile No');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'EmailId');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'City');
   $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PinCode');


  
            

$count=1;


     //$sql="select c.*,c.contact_person as cp,c.mobile as cm from customer c";
     $sql="select c.* from customer_details c  order by c.c_d_id desc limit 8000";
 
//left outer join customer_email ce on ce.customer_code=c.customer_code
     $customers=$this->db->SELECT($sql);
    //print_r($customers);exit;
     
     foreach($customers as $report)
     {

   set_time_limit(10000);

         $count=$count+1;
         echo $count.' '.$report['company_name'].'<br/>';
    
     /* $objPHPExcel->getActiveSheet()->SetCellValue('A'.$count, $report['company_name']);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$count, $report['customer_name']);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$count, $report['mobile_number']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$count, $report['email']);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$count, $report['city']);


      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$count, $report['pin_code']);*/
      

      $customer_code=$report['customer_code'];
      $other_persons=$this->db->select("select * from customer_multiple_emails ce where ce.customer_code='$customer_code' and ce.email!='".$report['email']."'");
    /*foreach($other_persons as $other_person)
    {
   $count=$count+1;
    	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$count, $report['company_name']);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$count, $other_person['customer_name']);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$count, $report['mobile_number']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$count, $other_person['email']);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$count, $report['city']);


      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$count, $report['pin_code']);
        
    }*/
     
  

      
     
    
     }


//$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);



/*header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="'.$xlsxUrl.'"');
header('Cache-Control: max-age=0');


$objWriter->save('php://output');*/
	}

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="5"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	public function Customer_Details($priority='no')
	{
		//return $this->db->select('SELECT * FROM customer_details');
		//return $this->db->select('SELECT * FROM items');
		$Query = "SELECT * FROM customer_details ORDER BY c_d_id DESC";
		if($priority=='yes')
		{
          $Query = "SELECT * FROM customer_details WHERE priority='1' ORDER BY c_d_id DESC";
		}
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
			if (!$first) { $json .=  ','; } else { $first = false; }
			if(!empty($value['c_d_id'])){$c_d_id = $value['c_d_id'];}else{$c_d_id = 'N/A';}
			if(!empty($value['company_name'])){$company_name = $value['company_name'];}else{$company_name = 'N/A';}
			if(!empty($value['email'])){$email = $value['email'];}else{$email = 'N/A';}
			if(!empty($value['state'])){$state = $value['state'];}else{$state = 'N/A';}
			if(!empty($value['mobile_number'])){$mobile_number = $value['mobile_number'];}else{$mobile_number = 'N/A';}
			if(!empty($value['city'])){$city = $value['city'];}else{$city = 'N/A';}
			$com_count = $this->custmor_data_($value['customer_code'],$value['email'],$value['mobile_number']);
			$json .= '{"c_d_id":"'.$c_d_id.'",';
			$json .= '"value":"'.$company_name.'", ';
			$json .= '"label":"'.$company_name.'", ';
			$json .= '"lastpage":"'.$LastPage.'", ';
			$json .= '"company_name":"'.strtolower($company_name).'", ';
			$json .= '"email":"'.$com_count['email'].'", ';
			$json .= '"units":"'.$com_count['cus_units_count'].'", ';
			$json .= '"customer_code":"'.$value['customer_code'].'", ';
			$json .= '"c_m_e_id":"'.$com_count['c_m_e_id'].'", ';
			$json .= '"count_val":"'.$com_count['count_val'].'", ';
			$json .= '"state":"'.$state.'", ';
			$json .= '"units_ids":"'.$com_count['units_ids'].'", ';
			$json .= '"mobile_number":"'.$com_count['mobile_number'].'", ';
			$json .= '"country":"'.$value['country'].'", ';
			$json .= '"city":"'.$city.'"}';
		}
		
		$json .= ']';
		echo $json;
	}
function Customer_Units_Emails_Get($value){
		$units_data = explode('||||', $value);
		$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE units_ids = "'.$units_data[2].'" ');
		$json = '[';
		$first = true;
		$emails = '';
		$mobile_numbers = '';
		if (!$first) { $json .=  ','; } else { $first = false; }
		foreach ($customer_multiple_emails as $key => $value) {
			$emails .= $value['email'].'____||||';
			$mobile_numbers .= $value['mobile_number'].'____||||';
		}


		$json .= '{"email":"'.substr($emails, 0,-8).'",';
		$json .= '"c_d_id":"'.$units_data[0].'",';
		$json .= '"count_val":"'.count($customer_multiple_emails).'",';
		$json .= '"_val_id":"'.$units_data[2].'",';
		$json .= '"mobile_number":"'.substr($mobile_numbers, 0,-8).'"}';
		$json .= ']';
		echo $json;
	}
function Units_Edit_($id){
		$units_val_ = array();
		$customer_multiple_units 	= $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_u = "'.$id.'" ');
		$customer_multiple_emails 	= $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = "'.$customer_multiple_units[0]['c_m_code'].'" ');
		$units_val_['customer_multiple_units'] = $customer_multiple_units;
		$units_val_['customer_multiple_emails'] = $customer_multiple_emails;
		return $units_val_;
	}
function Update_Unit_Info_($data){
		$postData = array(
				'unit'=>$data['Unit_Name_'],
				'unit_address'=>$data['Unit_Area_Location_'],
				'unit_area_location_'=>$data['Unit_Address']
		);	
		$this->db->update('customer_multiple_units', $postData, "`c_m_u` = '{$data['unit_id']}' ");
		
		foreach ($data['person_ids'] as $key => $value) {
			$postData_ = array(
					'customer_name'	=>	$data['name_'][$key],
					'email'			=>	$data['emails_'][$key],
					'mobile_number'	=>	$data['mobile_'][$key],
					'mr_ms'			=>	$data['mr_ms'][$key]
			);

			$this->db->update('customer_multiple_emails', $postData_, "`c_m_e_id` = '{$value}' ");
		}

		Session::set('Success','Successfully Updated..');
		header('Location:'.URL.'Customer_Add/Add_Customer_');
		exit();
		die();	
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
				
				$r_val_['email'] 			= trim($email___);
				$r_val_['c_m_e_id'] 		= $c_m_e_id___;
				$r_val_['mobile_number'] 	= trim($mobile_number___);
				$r_val_['count_val'] 		= $val_check;
				$r_val_['cus_units_count'] 	= 0;
				$r_val_['units_ids'] = 0;
				return $r_val_;
			}
	}else{
			
			$cus_units_count = '';
			$units_ids = '';
			$r_val_['email'] 			= 'select unit';
			$r_val_['c_m_e_id'] 		= 0;
			$r_val_['mobile_number'] 	= 'select unit';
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
public function custmor_data_send_to_db($data){
			
			$mr_ms_ = explode('____', $data['mr_ms_']);
			$name_ = explode('____', $data['name_']);
			$emails_ = explode('____', $data['emails_']);
			$mobile_ = explode('____', $data['mobile_']);

			foreach ($mr_ms_ as $key => $cu_value) {
				$this->db->insert('customer_multiple_emails',array(
						'email'=>$emails_[$key],
						'customer_code'=>$data['Company_Code'],
						'mobile_number'=>$mobile_[$key],
						'customer_name'=>$name_[$key],
						'mr_ms'=>$cu_value
				));	
			}

			$Company_Code = $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = "'.$data['Company_Code'].'" ');
			$json = '[';
			$first = true;
			foreach ($Company_Code as $key => $value) {

				if (!$first) { $json .=  ','; } else { $first = false; }
				$json .= '{"email":"'.$value['email'].'",';
				$json .= '"d_id":"'.$value['c_m_e_id'].'", ';
				$json .= '"mobile_number":"'.$value['mobile_number'].'", ';
				$json .= '"customer_name":"'.$value['customer_name'].'", ';
				$json .= '"mr_ms":"'.$value['mr_ms'].'"}';
			}
			$json .= ']';
			echo $json;
			
		
	}
function delete_cust($id){
		$this->db->delete('customer_multiple_emails', "c_m_e_id = '$id'");
		exit();
		die();
	}

	public function State_Display(){
		return $this->db->select('SELECT * FROM state ORDER BY statename ASC');
	}
	public function Citys_Display(){
		return $this->db->select('SELECT * FROM citys WHERE stateid = 33 ORDER BY city ASC');
	}

	public function Company_Details($id){
		$all_data = array();
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$id.'');
		$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = "'.$customer_details[0]['customer_code'].'" ');
		$all_data['customer_details'] = $customer_details;
		$all_data['customer_multiple_emails'] = $customer_multiple_emails;
		return $all_data;
	}










public function Customer_view($id)
{
$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$id.'');

$country=$this->db->select('SELECT * FROM country WHERE country_id = '.$customer_details[0]["country"].'');
if($customer_details[0]['mobile_number']!='')
{
$customer_details[0]['mobile_number']='('.$customer_details[0]['mobile_number'].')';
}
$country_name=$country[0]['country_name'];
include("./MPDF54/mpdf.php");
	require './config.php';

$pdf = new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
$pdf->debug = true;
	
	$html = '<style type="text/css">
			*div{font-family: "Arial", sans-serif;}
			ul {list-style: none;padding: 0px;margin: 0px;}
			li {display: inline;}
			table, th, td {font-size: 15px;background:#ffffff;border-left:1px solid #000;border-bottom: 1px solid #000;border-collapse: collapse;}
			th, td {padding: 7px;font-size:15px;}

			#wrap {width:98%;height:auto;margin:0px auto;font-family:Arial;}
			#wrap .border {border: 1px solid #000;}
			#wrap .bgcolor {background:#E57720;}
			#wrap .fcolor {color:#E57720;}
			#header {width: 100%;position:relative;border:1px solid #000;border-radius: 10px 10px 10px 10px;-moz-border-radius: 10px 10px 10px 10px;-webkit-border-radius: 10px 10px 10px 10px;}
			#header .logoleft {float:left;width:50%;display: block;border-right:1px solid #000;}
			#header .dcleft {float:left;width:35%;}
			#header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
			#header .heading h1 {font-size:18px;text-align:center;}
			#header .heading p {font-size :14px;margin:5px;}
			#header .logoright {float:right;width:49%;display:block;}
			#header .dcright {float:left;width:65%;}
			#rightdetails {width: 100%;border-bottom: 1px solid #000;display: block;}
			#rightdetails .numbers {text-align: right;font-size: 14px;}
			#rightdetails .numbers li {padding: 0em 0.5em;}
			#rightdetails .phone {text-align: right;font-size: 14px;} 
			#rightdetails .phone li {padding: 0em 0.5em;}
			#head {background: #CCC0DA;text-align: center;border: 1px solid #000;border-top: none; height: 30px;font-size: 8px;}
			#content {border-top: 1px solid #000;width: 100%;display: block;}
			#content .addres {width: 39%;float: left;border-right: none;border-left: none;display: block; }
			#content .addres h2 {font-size: 16px;}
			#content .addres p {font-size: 14px;}
			#content .rightcontent {width: 60%;	float: right;font-size: 14px;line-height: 13px;display: block;}
			#content .rightcontent td {font-weight: bold;font-size: 14px;text-align: center;}
			#concontent {width: 100%;height: 105px;border-top: 1px solid #000;display: block;}
			#concontent .consine {width: 39%;float: left;font-size: 10px;display: block;}
			#concontent .consinedetails {width: 60%;float: right;font-size: 14px;line-height: 13px;font-weight: bold;display: block;}
			#concontent .consinedetails table {border-top: none;}
			#concontent .consinedetails td {border-top: none;}
			#concontent .consinedetails td:last-child {border-right: none;}
			#head {border: 1px solid #000;height: 40px;line-height: 10px;}
			#subhead {width: 100%;height: 30px;font-size: 8px;border-top: 1px solid #000;}
			#footer {width: 100%;}
			#footer .leftfooter {width: 59%;float:left;border:1px solid #000;font-size: 12px; }
			#footer .rightfooter {width: 40%;float:right;border:1px solid #000;}
			#footer .rightfooter h1 {font-size: 12px;text-align: center;}
			#footer .rightfooter p {font-size: 10px;text-align: center;font-weight: bold;}
			#remarks {border-top: 1px solid #000;border-bottom: 1px solid #000;width: 100%;font-size: 12px;}
			#table {font-size: 14px;display: block;}
			#table th {font-weight: bold;border: 1px solid #000;border-left: none;}
			#table td {text-align: right;border: 1px solid #000;border-left: none;}
			#table th:last-child {border-right: none;}
			#table td:last-child {border-right: none;}
			#emptyhead1 {border: 1px solid #000;height: 30px;}
			#emptyhead2 {border: 1px solid #000;height: 30px;}
			#banks {width: 100%;border-top: 1px solid #000;}
			#banks .empty {width: 4%;float: left;}
			#banks .bankers {width: 94%;float: right;border-left: 1px solid #000;}
			#banks .bankers h1 {padding: 0px;margin: 0px;background: #CCC0DA;border-left: none;border-top: none;font-size: 16px;}
			#banks .bankers p {padding: 0px;margin: 0px;font-size: 14px;font-weight: 400;}	

		</style> 
		<div id="wrap">

			<div id="header">

			

			<div style="padding:2px;">
			<br/>
			
			<h1 class="fcolor" style="text-align:left;margin:0px;font-size:22px;"><strong>'.$customer_details[0]["company_name"].'</strong></h1>
<h1 class="fcolor" style="text-align:left;margin:0px;font-size:22px;"><strong>'.$customer_details[0]["customer_name"].'</strong> <strong style="color:#000;font-weight:normal;font-size:14px;">'.$customer_details[0]["mobile_number"].'</strong></h1>
			<p style="text-align:left;margin:1px;font-size:14px;">'.$customer_details[0]["address"].','.$customer_details[0]["city"].' - '.$customer_details[0]["pin_code"].', '.$customer_details[0]["state"].','.$country_name.'</p>';
			
	if($customer_details[0]["landline_number"]!='')
	{
	$html.='<p style="text-align:left;margin:1px;font-size:14px;">Landline:'.$customer_details[0]["landline_number"].'</p>';
	}
	$html.='</div>';
		




 









	$pdf->WriteHTML($html);
		$pdf->Output();
}


















	public function Company_Details_Max_Val(){
		return $this->db->select('SELECT MAX(customer_code) AS MAX_VALUE FROM customer_multiple_emails');
	}

	public function citys_data_get($id){
		$data = $this->db->select('SELECT * FROM citys WHERE stateid = '.$id.' ORDER BY city ASC');
		echo json_encode($data);
	}

public function Units_Add_(){
		$untis_val_array = array();
		$max_val = $this->Company_Details_Max_Val();
		$MAX_VALUE = $max_val[0]['MAX_VALUE']+'1';
		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = "'.$MAX_VALUE.'" ');
		$untis_val_array['customer_multiple_units'] = $customer_multiple_units;
		$untis_val_array['customer_multiple_units_count'] = count($customer_multiple_units);
		return $untis_val_array;
	}
public function Units_Add_code($code_){
		$untis_val_array = array();
		$MAX_VALUE = $code_;
		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = "'.$MAX_VALUE.'" ');
		$untis_val_array['customer_multiple_units'] = $customer_multiple_units;
		$untis_val_array['customer_multiple_units_count'] = count($customer_multiple_units);
		return $untis_val_array;
	}

public function Customers_emails_add($id){
		$untis_val_array = array();
		$customer_multiple_units = $this->db->select('SELECT * FROM customer_multiple_units WHERE c_m_code = "'.$id.'" ');

		$customer_multiple_emails = $this->db->select('SELECT customer_multiple_emails.c_m_e_id,customer_multiple_emails.customer_name,customer_multiple_emails.customer_code,customer_multiple_emails.email,customer_multiple_emails.email,customer_multiple_emails.mobile_number,customer_multiple_emails.mr_ms ,customer_multiple_units.unit FROM `customer_multiple_emails` INNER JOIN customer_multiple_units On customer_multiple_emails.units_ids =  customer_multiple_units.c_m_u AND customer_multiple_emails.customer_code = '.$id.' ');
		$untis_val_array['customer_multiple_units'] = $customer_multiple_units;
		
		if(count($customer_multiple_emails) == 0){
			$customer_multiple_emails = $this->db->select('SELECT * FROM customer_multiple_emails WHERE customer_code = '.$id.' ');
			$untis_val_array['customer_multiple_emails'] = $customer_multiple_emails;			
		}else{
			$untis_val_array['customer_multiple_emails'] = $customer_multiple_emails;
		}

		$untis_val_array['customer_multiple_units_count'] = count($customer_multiple_units);
		return $untis_val_array;
	}
public function Units_Delete($id){
		$id_ = explode('---', $id);

		$datax = $this->db->SELECT("SELECT * from customer_multiple_emails WHERE c_m_e_id='".$id_[0]."'");
		
		if(count($datax)>0)
		{
			
			$name=$datax[0]['customer_name'];
           $datax = $this->db->SELECT("SELECT * from customer_details WHERE customer_code='".$datax[0]['customer_code']."'");
           if(count($datax)>0)
           {
           
$this->add_user_activity("Customer","Delete Person ".$name." From Customer ".$datax[0]['company_name']);
           }
		}
		$this->db->delete('customer_multiple_emails', "c_m_e_id = '$id_[0]'");
		Session::set('Success','Successfully Deleted..');
		header('Location:'.URL.'Customer_Add/Customers_emails_add/'.$id_[1]);
		exit();
	}

public function Customers_Emails_Insert($data){
		//$data['customer_units_code']
		//$data['customer_multiple_units_id']
		//$data['mr_ms']
		//$data['name_']
		//$data['emails_']
		//$data['mobile_']

		//units_ids

		//echo $data['customer_units_code'];
$c_data=$this->db->select("select * from customer_details where customer_code='".$data['customer_units_code']."'");
		$mr_ms = array_filter($data['mr_ms']);
		$name_ = array_filter($data['name_']);
		$emails_ = array_filter($data['emails_']);
		$mobile_ = array_filter($data['mobile_']);

		if($data['customer_multiple_units_id'] == 0){

			foreach ($mr_ms as $key=> $c_m_u_value) {
				if($mobile_[$key]=='')
				{
                  $mobile_[$key]=0;
				}
				$this->db->insert('customer_multiple_emails',array(
				'customer_name'	=> $name_[$key],
				'email'			=> $emails_[$key],
				'customer_code'	=> $data['customer_units_code'],
				'mobile_number'	=> $mobile_[$key],
				'mr_ms'			=> $c_m_u_value
				));
					if(count($c_data)>0)
				{
$this->add_user_activity('Customer','Add new Person '.$name_[$key].' in Customer '.$c_data[0]['company_name']);
				}
			}
		}else{

			foreach ($mr_ms as $key=> $c_m_u_value) {
				if($mobile_[$key]=='')
				{
                  $mobile_[$key]=0;
				}
				$this->db->insert('customer_multiple_emails',array(
				'units_ids'		=>	$data['customer_multiple_units_id'],
				'customer_name'	=>	$name_[$key],
				'email'			=>	$emails_[$key],
				'customer_code'	=>	$data['customer_units_code'],
				'mobile_number'	=>	$mobile_[$key],
				'mr_ms'			=>	$c_m_u_value
				));
				if(count($c_data)>0)
				{
$this->add_user_activity('Customer','Add new Person '.$name_[$key].' in Customer '.$c_data[0]['company_name']);
				}
			}
		}

		Session::set('Success','Successfully Add..');
		header('Location:'.URL.'Customer_Add/Customers_emails_add/'.$data['customer_units_code']);
		exit();
		die();

	}

function get_state_code($state)
{

	$res=$this->db->select("select * from state where statename='".$state."'");
	if(count($res)>0)
	{
   echo $res[0]['state_code'];
	}
	else
		{
			echo '';
		}
}

	public function Insert_Customer($data)
	{

		$this->db->insert('customer_details',array(
			'company_name'=>$data['Company_Name'],
			'department_name'=>$data['Department_Name'],
			'customer_name'=>$data['Customer_Name'],
			'vendor_code'=>$_POST['vendor_code'],
			'website'=>$_POST['website'],
			'ref_no'=>$data['Ref_No'],
			'area_location'=>$data['Area_Location'],
			'fax'=>$data['Fax'],
			'email'=>$data['Email'],
			'state'=>$data['State'],
'units'=>$data['Unit'],
			'address'=>$data['Address'],
			'customer_code'=>$data['Company_Code'],
			//'ecc_number'=>$data['ECC_Number'],
			'mobile_number'=>$data['Mobile_Number'],
			'landline_number'=>$data['Landline_Number'],
			'country'=>$data['Country'],
			'city'=>$data['City'],
			'landmark'=>$data['Landmark'],
			'pin_code'=>$data['Pin_Code'],
			'mr_ms'=>$data['Mr_Miss'],
			//'pan_number'=>$_POST['pan_number'],
			'gst_number'=>$_POST['gst_number'],
			'state_code'=>$_POST['state_code'],
			'priority'=>$_POST['priority']
			));
		$this->add_user_activity('Customer','Add New Customer '.$data['Company_Name'].'(company name)');

$this->db->insert('customer_multiple_emails',array(
			'customer_name'=>$data['Customer_Name'],
			'email'=>$data['Email'],
			'customer_code'=>$data['Company_Code'],
			'mobile_number'=>$data['Mobile_Number'],
			'mr_ms'=>$data['Mr_Miss']
			));
$this->add_user_activity('Customer','Add New Person '.$data['Customer_Name'].' in Customer '.$data['Company_Name']);
		$this->customer_details_json_data_save();
		Session::set('Success','Successfully Add..');
		header('Location:'.URL.'Customer_Add');
		exit();
		die();	
		
	}
function Insert_Units($data){
		foreach ($data['Unit_Name_'] as $key => $value_c_m_u) {
		$this->db->insert('customer_multiple_units',array(
							'unit'=>$value_c_m_u,
							'unit_address'=>$data['Unit_Address'][$key],
							'unit_area_location_'=>$data['Unit_Area_Location_'][$key],
							'c_m_code'=>$data['Company_Code']
						));

		}
		Session::set('Success','Successfully Add..');
		header('Location:'.URL.'Customer_Add/Add_Customer_');
		exit();
		die();	
	}
	public function Customer_Update($data){

		$postData = array(
				'company_name'=>$_POST['Company_Name'],
				'department_name'=>$data['Department_Name'],
				'customer_name'=>$data['Customer_Name'],
				'vendor_code'=>$_POST['vendor_code'],
				'website'=>$_POST['website'],
				'ref_no'=>$data['Ref_No'],
				'area_location'=>$data['Area_Location'],
				'fax'=>$data['Fax'],
'units'=>$data['Unit'],
				'email'=>$data['Email'],
				'state'=>$data['State'],
				'address'=>$data['Address'],
				'customer_code'=>$data['Company_Code'],
				//'ecc_number'=>$data['ECC_Number'],
				'mobile_number'=>$data['Mobile_Number'],
				'landline_number'=>$data['Landline_Number'],
				'country'=>$data['Country'],
				'city'=>$data['City'],
				'pin_code'=> $data['Pin_Code'],
'mr_ms'=> $data['Mr_Miss'],
//'pan_number'=>$_POST['pan_number'],
			'gst_number'=>$_POST['gst_number'],
			'state_code'=>$_POST['state_code'],
			'priority'=>$_POST['priority']
		);	
		$this->db->update('customer_details', $postData, "`c_d_id` = '{$data['id']}' ");
		$this->add_user_activity('Customer','Edit Customer '.$data['Company_Name'].'(Company name)');
		$this->customer_details_json_data_save();
		Session::set('Success','Successfully UpDate..');
		header('Location:'.URL.'Customer_Add');
		exit();
	}

	public function Customer_Delete($id){
		$check1 = $this->db->select('SELECT * FROM  gst_quotation WHERE c_d_id = '.$id.' ');
		$check2 = $this->db->select('SELECT * FROM quotation_for_customer WHERE c_d_id = '.$id.' ');
		if(count($check1) == 0 && count($check2) == 0){

			$c_data=$this->db->select("select * from customer_details where c_d_id='".$id."'");
			if(count($c_data)>0)
			{
			$this->add_user_activity('Customer','Delete Customer '.$c_data[0]['company_name'].'(Company name)');	
			}

			$this->db->delete('customer_details', "c_d_id = '$id'");
			$this->customer_details_json_data_save();
			Session::set('Success','Successfully Deleted..');
			header('Location:'.URL.'Customer_Add');
			exit();
		}else{
			Session::set('Error','You Can not Delete This Customer Because You Already Made Quotation But You Can Edit This Customer..?');
			header('Location:'.URL.'Customer_Add');
			exit();
		}
	}

	public function customer_details_json_data_save(){
		$json = '[';
		$first = true;
		$customer_details = $this->db->select('SELECT * FROM customer_details ORDER BY c_d_id DESC');
		foreach ($customer_details as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			if(!empty($value['c_d_id'])){$c_d_id = $value['c_d_id'];}else{$c_d_id = 'N/A';}
			if(!empty($value['company_name'])){$company_name = $value['company_name'];}else{$company_name = 'N/A';}
			if(!empty($value['email'])){$email = $value['email'];}else{$email = 'N/A';}
			if(!empty($value['state'])){$state = $value['state'];}else{$state = 'N/A';}
			if(!empty($value['mobile_number'])){$mobile_number = $value['mobile_number'];}else{$mobile_number = 'N/A';}
			if(!empty($value['city'])){$city = $value['city'];}else{$city = 'N/A';}
			
			$json .= '{"c_d_id":"'.$c_d_id.'",';
			$json .= '"value":"'.$company_name.'", ';
			$json .= '"label":"'.$company_name.'", ';
			$json .= '"company_name":"'.strtolower($company_name).'", ';
			$json .= '"email":"'.$email.'", ';
			$json .= '"state":"'.$state.'", ';
			$json .= '"mobile_number":"'.$mobile_number.'", ';
			$json .= '"country":"'.$value['country'].'", ';
			$json .= '"city":"'.$city.'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/Admin/json/save_customer_details.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function Get_costm($id){
		$json = '[';
		$first = true;
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE company_name LIKE "%'.$id.'%" LIMIT 0,10 ');
		foreach ($customer_details as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			if(!empty($value['c_d_id'])){$c_d_id = $value['c_d_id'];}else{$c_d_id = 'N/A';}
			if(!empty($value['company_name'])){$company_name = $value['company_name'];}else{$company_name = 'N/A';}
                        if(!empty($value['area_location'])){$area_location = $value['area_location'];}else{$area_location = 'N/A';}
			$json .= '{"c_d_id":"'.$c_d_id.'",';
			$json .= '"value":"'.$company_name.'", ';
			$json .= '"label":"'.$company_name.' - ('.$area_location.')"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function customer_details_autocom($id){
		$json = '[';
		$first = true;
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = '.$id.' ');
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
			$json .= '"value":"'.$company_name.'", ';
			$json .= '"label":"'.$company_name.'", ';
			$json .= '"company_name":"'.strtolower($company_name).'", ';
			$json .= '"email":"'.$com_count['email'].'", ';
			$json .= '"units":"'.$com_count['cus_units_count'].'", ';
			$json .= '"customer_code":"'.$value['customer_code'].'", ';
			$json .= '"c_m_e_id":"'.$com_count['c_m_e_id'].'", ';
			$json .= '"count_val":"'.$com_count['count_val'].'", ';
			$json .= '"state":"'.$state.'", ';
			$json .= '"units_ids":"'.$com_count['units_ids'].'", ';
			$json .= '"mobile_number":"'.$com_count['mobile_number'].'", ';
			$json .= '"country":"'.$country_.'", ';
			$json .= '"city":"'.$city.'"}';
			
		}

		$json .= ']';
		echo $json;
	}

		public function customer_details_autocom_val($value){
		$json = '[';
		$first = true;
		//echo 'SELECT * FROM customer_details WHERE company_name like "'.$value.'%" ';exit;
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE company_name like "'.$value.'%" ');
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
			$json .= '"value":"'.$company_name.'", ';
			$json .= '"label":"'.$company_name.'", ';
			$json .= '"company_name":"'.strtolower($company_name).'", ';
			$json .= '"email":"'.$com_count['email'].'", ';
			$json .= '"units":"'.$com_count['cus_units_count'].'", ';
			$json .= '"customer_code":"'.$value['customer_code'].'", ';
			$json .= '"c_m_e_id":"'.$com_count['c_m_e_id'].'", ';
			$json .= '"count_val":"'.$com_count['count_val'].'", ';
			$json .= '"state":"'.$state.'", ';
			$json .= '"units_ids":"'.$com_count['units_ids'].'", ';
			$json .= '"mobile_number":"'.$com_count['mobile_number'].'", ';
			$json .= '"country":"'.$country_.'", ';
			$json .= '"city":"'.$city.'"}';
			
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
// /END //
}