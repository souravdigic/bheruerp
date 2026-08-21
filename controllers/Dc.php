<?php

class Dc extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}
	
	function convert_to_invoice($dc_no)
	{
		echo "You can not Convert!!!";exit;
$this->model->convert_to_invoice($dc_no);
	}
	function dc_get_data_all()
	{
		$this->model->dc_get_data_all();
	}
	function item_delete_()
	{
		$id = $_GET['id'];
		$idx = explode("---",$id);
	   $this->model->item_delete_($idx[1],$idx[0]);
		
	
	}
	
	function add_items_data_update() {
		
		/*$arr = array();
		$dataxx = explode("&",$_POST['values']);
		
		
		foreach($dataxx as $key)
		{
			$datayy = explode("=",$key);
			$arr[$datayy[0]] = $datayy[1];
		}*/
		
		$this->model->add_items_data_update($_GET);
	}

	
	
	function create_pdf1($id)
	{
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
	ob_end_clean();	 
	
	
	$qid = $id;
	$dc_details = $this->model->get_dc_by_id($qid);
	
	$c_d_id = $dc_details[0]['customer_id'];

    $rad_code = $dc_details[0]['rad_code']; 
	$dc_items = $this->model->get_dc_item_details($rad_code);
	
    $customer_details = $this->model->get_customer_details($c_d_id);
	
	


	$datax = $customer_details;
	
	$mail = $this->model->get_dc_mails_by_id($qid);
	
	
	$date = explode("_",$dc_details[0]['date_']);
	
	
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
			#wrap .bgcolor {background:#4B0082;}
			#wrap .fcolor {color:#4B0082;}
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

			<div class="dcleft">
			<p style="margin:2px;font-size:14px;">TIN No: 33570061082</p>
			<p style="margin:2px;font-size:14px;">CST No: 82999 DT: 28.03.2007</p>
			</div>

			<div class="dcright">
			<img src="'.DC.'/public/images/DCdelton.png">
			</div>
			<div style="clear:both"></div>

			<div class="logoleft" style="padding:2px;">
			<br/>
			<img style="margin-left:18%;" src="'.DC.'/public/images/air_control.jpg" width="180">
			<h1 class="fcolor" style="text-align:left;margin:0px;font-size:22px;"><strong>Delton Air Control</strong></h1>
			<p style="text-align:left;margin:1px;font-size:14px;">H.O: #15, Errabalu Street, Area Parrys, Chennai - 600001, TamilNadu, India. Land: +(91)-(44)-42164184,</p>
			<p style="text-align:left;margin:1px;font-size:13px;"> Mobile: +(91)-9094544666  </p>
			<p style="text-align:left;margin:1px;font-size:13px;">Email : enquiry@deltongroup.in, <br/> Website : www.deltongroup.in </p>
			</div>
			<div class="logoright">
			<h3 style="margin-top:30px;font-size:15px;">To,</h3>
			<h4 style="font-size:14px;font-weight:normal;"><strong style="font-weight:bold;">Mr. '.$datax[0]['customer_name'].' <br/> '.$datax[0]['company_name'].' </strong><br/> '.$datax[0]['address'].'<br/> '.$datax[0]['area_location'].', <br/> '.$datax[0]['landmark'].', '.$datax[0]['city'].', '.$datax[0]['state'].'- '.$datax[0]['pin_code'].' <br/> Email : '.$datax[0]['email'].' <br/> Mobile : '.$datax[0]['mobile_number'].'</h4>
			</div>
			<div style="clear:both"></div>
			
			</div>

			<br/>
			<table style="width:100%;border:0px;">
			<tr>
			<td style="padding:5px;font-size:15px;width:70%;font-weight:bold;border-left:0px;border-bottom:0px;">No. '.$dc_details[0]['id'].'</td>
 			<td style="padding:5px;font-size:15px;width:30%;font-weight:bold;border-left:0px;border-bottom:0px;">Date :'.$dc_details[0]['rdate_'].' </td>
 			</tr>
 			</table>

 			<table style="width:100%;border:0px;">
 			<tr>
			<td style="padding:1px;font-size:15px;width:100%;border-left:0px;border-bottom:0px;">Please receive the below mentioned goods for which you have placed an order and send the duplicate copy duly signed. </td>
 			</tr>
 			</table>
		

			<br/>
			';
			$html .='<div id="table" style="font-size:15px;">

			<table style="border:0px;border-left:1px solid #000;border-right:1px solid #000;width:100%;">
			<tr>	
			<td class="bgcolor" style="padding:5px;font-weight:bold;border-bottom:0px;border-left:0px;font-size:15px;width:10%;text-align:center;">S.No.</td>
			<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:30%;text-align:center;">Item Name</td>
			<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:50%;text-align:center;">Description</td>
			<td class="bgcolor" style="padding:5px;border-right:1px solid #000;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">QTY</td>
			
			</tr>';
			$cnt = 1;
			foreach($dc_items as $key)
			{
			//items
			
			$item_name = $key['item_name'];
			$item_desc = $key['item_desc'];
			$qty = $key['qty'];
			$html .='<tr>	
			<td style="padding:5px;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">'.$cnt.'</td>
			<td style="padding:5px;border-left:0px;font-size:15px;width:30%;text-align:left;">'.$item_name.'</td>
			<td style="padding:5px;border-left:0px;font-size:15px;width:50%;text-align:left;">'.$item_desc.'</td>
			<td style="padding:5px;border-left:0px solid #000;border-right:1px solid #000;font-size:15px;width:10%;text-align:center;">'.$qty.'</td>
			
			</tr>';
			$cnt++;
			}
			$html .='
			</table>

			
			</div>

			<div id="footer">

			<div class="leftfooter" style="border-right:0px;border-bottom:0px;border-top:0px;font-size:14px;">
			<h4 style="font-size:14px;margin:2px;">Received in good condition</h4>
			<p style="font-size:12px;margin-top:25px;border-bottom:0px;">SIGNATURE & STAMP</p>
			</div>
			 
			<div class="rightfooter" style="border-left:0px;border-bottom:0px;border-top:0px;">	
			<h1 style="font-size:15px;text-align:center;">For Delton Air Control</h1>
			<p style="font-size:13px;"> +91-9094544666</p>
			</div>

			</div>

			
			<div style="border-top:1px solid #000;">	
			<p style="font-size:12px;margin:1px;text-align:center;">Software Developed by Cloplus Media PVT LTD</p>
			</div>
';




 









	$pdf->WriteHTML($html);
	$this->model->add_user_activity('DC',' A DC with No '.$id.' PDF is viewed');
		$pdf->Output();
	}
	
	
	function create_pdf2($id)
	{
		  $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_view_pdf']==0)
			{
$this->view->render('denied/index');
return false;
			}
	ob_end_clean();
	
	$qid = $id;
	$dc_details = $this->model->get_dc_by_id($qid);
	
	$c_d_id = $dc_details[0]['customer_id'];

    $rad_code = $dc_details[0]['rad_code']; 
	$dc_items = $this->model->get_dc_item_details($rad_code);
	$company_details=$this->model->company_details_data($dc_details[0]['for']);
    $customer_details = $this->model->get_customer_details($c_d_id);
	
	


	$datax = $customer_details;
	
	$mail = $this->model->get_dc_mails_by_id($qid);
	
	
	
	
	
	include("./MPDF54/mpdf.php");
	require './config.php';

$pdf = new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
$pdf->debug = true;	
		
		$html .= '<style type="text/css">
			*div{font-family: "Arial", sans-serif;}
			ul {list-style: none;padding: 0px;margin: 0px;}
			li {display: inline;}
			table, th, td {font-size: 15px;background:#ffffff;border-left:1px solid #000;border-bottom: 1px solid #000;border-collapse: collapse;}
			th, td {padding: 7px;font-size:15px;}

			#wrap {width:98%;height:auto;margin:0px auto;font-family:Arial;}
			#wrap .border {border: 1px solid #000;}
			#wrap .bgcolor {background:#4B0082;}
			#wrap .fcolor {color:#4B0082;}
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

		</style>';

		 
		$html .= '<div id="wrap">';

			$html .= '<div id="header">';

			$html .= '<div class="dcleft">';
			$html .= '<p style="margin:2px;font-size:14px;"></p>';
			$html .= '<p style="margin:2px;font-size:14px;"></p>';
			$html .= '</div>';

			$html .= '<div class="dcright">';
			$html .= '<img src="'.DC.'/public/images/DCdelton.png">';
			$html .= '</div>';
			$html .= '<div style="clear:both"></div>';

			$html .= '<div class="logoleft" style="padding:2px;">';
			$html .= '<br/>';
			$html .= '<img style="margin-left:18%;" src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="180">';
			$html .= '<h1 class="fcolor" style="text-align:left;margin:0px;font-size:22px;"><strong>'.$company_details[0]['company_name'].'</strong></h1>' ;
			$html .= '<p style="text-align:left;margin:1px;font-size:14px;">'.$company_details[0]['address'].'</p>' ;
			$html .= '<p style="text-align:left;margin:1px;font-size:13px;"> Mobile: '.$company_details[0]['mobile_number'].'  </p>' ;
			$html .= '<p style="text-align:left;margin:1px;font-size:13px;">Email : '.$company_details[0]['email'].', <br/> Website : '.$company_details[0]['web_site'].' </p>' ;
			$html .= '</div>';
			$html .= '<div class="logoright">';
			$html .= '<h3 style="margin-top:30px;font-size:15px;">To,</h3>';
			$html .= '<h4 style="font-size:14px;font-weight:normal;"><strong style="font-weight:bold;">Mr. '.$datax[0]['customer_name'].' <br/> '.$datax[0]['company_name'].' </strong><br/> '.$datax[0]['address'].'<br/> '.$datax[0]['area_location'].', <br/> '.$datax[0]['landmark'].', '.$datax[0]['city'].', '.$datax[0]['state'].'- '.$datax[0]['pin_code'].' <br/> Email : '.$datax[0]['email'].' <br/> Mobile : '.$datax[0]['mobile_number'].'</h4>';
			$html .= '</div>';
			$html .= '<div style="clear:both"></div>';
			
			$html .= '</div>';

			$html .= '<br/>';
$html .= '<table style="width:100%;border:0px;">';
$html .= '<tr>';
if($dc_details[0]['purchase_order_no'] == '' || $dc_details[0]['purchase_order_no'] == '0' || $dc_details[0]['purchase_order_no'] == null){

}else{
$html .= '<td style="padding:5px;font-size:15px;width:60%;font-weight:bold;border-left:0px;border-bottom:0px;">Purchase Order No : '.$dc_details[0]['purchase_order_no'].'</td>';
}
if($dc_details[0]['purchase_order_date'] == '' || $dc_details[0]['purchase_order_date'] == '0' || $dc_details[0]['purchase_order_date'] == null){

}else{
$html .= '<td style="padding:5px;font-size:15px;width:40%;font-weight:bold;border-left:0px;border-bottom:0px;">Purchase Order Date : '.$dc_details[0]['purchase_order_date'].' </td>';
}

$html .= '</tr>';
$html .= '</table>';
 
			$html .= '<table style="width:100%;border:0px;">';
			$html .= '<tr>';
			$html .= '<td style="padding:5px;font-size:15px;width:70%;font-weight:bold;border-left:0px;border-bottom:0px;">DC No. '.$dc_details[0]['id'].'</td>';
			
			$date = explode("_",$dc_details[0]['date_']);
			
 			$html .= '<td style="padding:5px;font-size:15px;width:30%;font-weight:bold;border-left:0px;border-bottom:0px;">DC Date :'.$dc_details[0]['rdate_'].' </td>';
 			$html .= '</tr>';
 			$html .= '</table>';

 			$html .= '<table style="width:100%;border:0px;">';
 			$html .= '<tr>';
			$html .= '<td style="padding:1px;font-size:15px;width:100%;border-left:0px;border-bottom:0px;">Please receive the below mentioned goods for which you have placed an order and send the duplicate copy duly signed. </td>';
 			$html .= '</tr>';
 			$html .= '</table>';
		

			$html .= '<br/>';
			$html .= '<div id="table" style="font-size:15px;">';

			$html .= '<table style="border:0px;border-left:1px solid #000;border-right:1px solid #000;width:100%;">';
			$html .= '<tr>';	
			$html .= '<td class="bgcolor" style="padding:5px;font-weight:bold;border-bottom:0px;border-left:0px;font-size:15px;width:10%;text-align:center;">S.No.</td>';
				$html .= '<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:30%;text-align:center;">Item Name</td>';
			$html .= '<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:50%;text-align:center;">Description</td>';
			$html .= '<td class="bgcolor" style="padding:5px;border-right:1px solid #000;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">QTY</td>';
			
			$html .= '</tr>';
			
				$cnt = 1;
			foreach($dc_items as $key)
			{
			//items
			
			$item_name = $key['item_name'];
			$item_desc = $key['item_desc'];
			$qty = $key['qty'];
			$html .= '<tr>';	
			$html .= '<td style="padding:5px;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">'.$cnt.'</td>';
			$html .= '<td style="padding:5px;border-left:0px;font-size:15px;width:30%;text-align:left;">'.$item_name.'</td>';
			$html .= '<td style="padding:5px;border-left:0px;font-size:15px;width:50%;text-align:left;">'.$item_desc.'</td>';
			$html .= '<td style="padding:5px;border-left:0px solid #000;border-right:1px solid #000;font-size:15px;width:10%;text-align:center;">'.$qty.'</td>';
			
			$html .= '</tr>';
              $cnt++; 
			}
			
			$html .= '</table>';

			
			$html .= '</div>';

			$html .= '<div id="footer">';
if($dc_details[0]['total'] == '' || $dc_details[0]['total'] == '0' || $dc_details[0]['total'] == null){

}else{
$html .= '<div class="leftfooter" style="border-bottom:0px;border-top:0px;font-size:14px;width:100%;text-align:center;">';
			$html .= '<h4 style="font-size:14px;margin:2px;">Amount : Rs. '.number_format($dc_details[0]['total'],2).' /-</h4>';
			$html .= '</div>';
}
			$html .= '<div class="leftfooter" style="border-right:0px;border-bottom:0px;border-top:0px;font-size:14px;">';
			$html .= '<h4 style="font-size:14px;margin:2px;">Received in good condition</h4>';
			$html .= '<p style="font-size:12px;margin-top:25px;border-bottom:0px;">SIGNATURE & STAMP</p>';
			$html .= '</div>';
			 
			$html .= '<div class="rightfooter" style="border-left:0px;border-bottom:0px;border-top:0px;">';	
			$html .= '<h1 style="font-size:14px;text-align:center;">For '.$company_details[0]['company_name'].'</h1>';
			$html .= '<p style="font-size:13px;"> '.$company_details[0]['mobile_number'].'</p>';
			$html .= '</div>';

			$html .= '</div>';

			
			$html .= '<div style="border-top:1px solid #000;">';	
			$html .= '<p style="font-size:12px;margin:1px;text-align:center;">Software Developed by Cloplus Media PVT LTD</p>';
			$html .= '</div>';
			
			//echo $html;exit;
		$pdf->WriteHTML($html);
		$this->model->add_user_activity('DC',' A DC with No '.$id.' PDF is viewed');
		$pdf->Output();





				
				

		
	}
	
	
	function send_mail1($id)
	{
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_send_email']==0)
			{
$this->view->render('denied/index');
return false;
			}
		
	require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';	 
	
	
	$qidx = explode("-",$id);
	$qid = $qidx[1];
	$mail_id = $qidx[0];
	$dc_details = $this->model->get_dc_by_id($qid);
	$c_d_id = $dc_details[0]['customer_id'];

    $rad_code = $dc_details[0]['rad_code']; 
	$dc_items = $this->model->get_dc_item_details($rad_code);
	
    $customer_details = $this->model->get_customer_details($c_d_id);
	
	
$date = explode("_",$dc_details[0]['date_']);

	$datax = $customer_details;
	
	$mail = $this->model->get_mail_by_id($qid,$mail_id);
	
	$email_to_be_sent = $mail[0]['email'];
	
	$this->model->add_user_activity('DC',' A DC with No '.$qid.' is Sent To Address '.$email_to_be_sent);
	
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
			#wrap .bgcolor {background:#4B0082;}
			#wrap .fcolor {color:#4B0082;}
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

			<div class="dcleft">
			<p style="margin:2px;font-size:14px;">TIN No: 33570061082</p>
			<p style="margin:2px;font-size:14px;">CST No: 82999 DT: 28.03.2007</p>
			</div>

			<div class="dcright">
			<img src="'.DC.'/public/images/DCdelton.png">
			</div>
			<div style="clear:both"></div>

			<div class="logoleft" style="padding:2px;">
			<br/>
			<img style="margin-left:18%;" src="'.DC.'/public/images/air_control.jpg" width="180">
			<h1 class="fcolor" style="text-align:left;margin:0px;font-size:22px;"><strong>Delton Air Control</strong></h1>
			<p style="text-align:left;margin:1px;font-size:14px;">H.O: #15, Errabalu Street, Area Parrys, Chennai - 600001, TamilNadu, India. Land: +(91)-(44)-42164184,</p>
			<p style="text-align:left;margin:1px;font-size:13px;"> Mobile: +(91)-9094544666  </p>
			<p style="text-align:left;margin:1px;font-size:13px;">Email : enquiry@deltongroup.in, <br/> Website : www.deltongroup.in </p>
			</div>
			<div class="logoright">
			<h3 style="margin-top:30px;font-size:15px;">To,</h3>
			<h4 style="font-size:14px;font-weight:normal;"><strong style="font-weight:bold;">Mr. '.$datax[0]['customer_name'].' <br/> '.$datax[0]['company_name'].' </strong><br/> '.$datax[0]['address'].'<br/> '.$datax[0]['area_location'].', <br/> '.$datax[0]['landmark'].', '.$datax[0]['city'].', '.$datax[0]['state'].'- '.$datax[0]['pin_code'].' <br/> Email : '.$datax[0]['email'].' <br/> Mobile : '.$datax[0]['mobile_number'].'</h4>
			</div>
			<div style="clear:both"></div>
			
			</div>

			<br/>


			<table style="width:100%;border:0px;">
			<tr>
			<td style="padding:5px;font-size:15px;width:70%;font-weight:bold;border-left:0px;border-bottom:0px;">No. '.$dc_details[0]['id'].'</td>
 			<td style="padding:5px;font-size:15px;width:30%;font-weight:bold;border-left:0px;border-bottom:0px;">Date :'.$dc_details[0]['rdate_'].' </td>
 			</tr>
 			</table>

 			<table style="width:100%;border:0px;">
 			<tr>
			<td style="padding:1px;font-size:15px;width:100%;border-left:0px;border-bottom:0px;">Please receive the below mentioned goods for which you have placed an order and send the duplicate copy duly signed. </td>
 			</tr>
 			</table>
		

			<br/>
			';
			$html .='<div id="table" style="font-size:15px;">

			<table style="border:0px;border-left:1px solid #000;border-right:1px solid #000;width:100%;">
			<tr>	
			<td class="bgcolor" style="padding:5px;font-weight:bold;border-bottom:0px;border-left:0px;font-size:15px;width:10%;text-align:center;">S.No.</td>
			<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:30%;text-align:center;">Item Name</td>
			<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:50%;text-align:center;">Description</td>
			<td class="bgcolor" style="padding:5px;border-right:1px solid #000;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">QTY</td>
			
			</tr>';
			$cnt = 1;
			foreach($dc_items as $key)
			{
			//items
			
			$item_name = $key['item_name'];
			$item_desc = $key['item_desc'];
			$qty = $key['qty'];
			$html .='<tr>	
			<td style="padding:5px;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">'.$cnt.'</td>
				<td style="padding:5px;border-left:0px;font-size:15px;width:30%;text-align:left;">'.$item_name.'</td>
			<td style="padding:5px;border-left:0px;font-size:15px;width:50%;text-align:left;">'.$item_desc.'</td>
			<td style="padding:5px;border-left:0px solid #000;border-right:1px solid #000;font-size:15px;width:10%;text-align:center;">'.$qty.'</td>
			
			</tr>';
			$cnt++;
			}
 
			$html .='
			</table>

			
			</div>

			<div id="footer">

			<div class="leftfooter" style="border-right:0px;border-bottom:0px;border-top:0px;font-size:14px;">
			<h4 style="font-size:14px;margin:2px;">Received in good condition</h4>
			<p style="font-size:12px;margin-top:25px;border-bottom:0px;">SIGNATURE & STAMP</p>
			</div>
			 
			<div class="rightfooter" style="border-left:0px;border-bottom:0px;border-top:0px;">	
			<h1 style="font-size:15px;text-align:center;">For Delton Air Control</h1>
			<p style="font-size:13px;"> +91-9094544666</p>
			</div>

			</div>

			
			<div style="border-top:1px solid #000;">	
			<p style="font-size:12px;margin:1px;text-align:center;">Software Developed by Cloplus Media PVT LTD</p>
			</div>
';
$pdf->WriteHTML($html);
		$pdf_ = $pdf->Output('Delton_dc.pdf','S');

 $data = array();

 









				
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				// debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = "ssl"; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "ssl://smtp.gmail.com";  //smtp.mail.yahoo.com
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
				$mail->Username = 'deltonaircontrol@gmail.com';
				$mail->Password = 'DACSAPNA12';
				$mail->SetFrom('deltonaircontrol@gmail.com');
				
				$mail->FromName = 'Delton Pneumatics';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
				$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">Mr. '.$datax[0]['customer_name'].'</font>,</h3>
								DC PDF 	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">Delton Air Control</h4>
									<div id="adders_text_">
										Delton Air Control
#15,Errabalu Street, Area Parrys Chennai - 600001, <br/>
										Tamil Nadu,India.<br/>
										Tel : +(91)-(44)-43012780
									</div>
								</div>
									<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
									<div>Email id :- enquiry@deltongroup.in</div>
							</div>
							</body>
							</html>';	
							$mail->Subject  = 'Delivary challan ';
				$mail->Body     = $msg;
				$address 		= '⁠deltonaircontrol@gmail.com';
			
			
					$mail->AddAddress($address);
					
                    $mail->AddAddress($email_to_be_sent);
				 $mail->AddStringAttachment($pdf_, 'DC', 'base64', 'application/pdf');
				
			if($mail->Send())
			{
			
			/// $this->model->dc_mails_update_status($mail_id);
			Session::set('Success','DC pdf Successfully SENT ..');
			header('Location:'.URL.'Dc');
			exit();	
            }
            else
            {
				echo 'could not send mail Error: ' . $mail->ErrorInfo;;
				die();
				
			}	
	}
	
	
	function send_mail2($id)
	{
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_send_email']==0)
			{
$this->view->render('denied/index');
return false;
			}
	require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';	 
	
	
	$qidx = explode("-",$id);
	$qid = $qidx[1];
	$mail_id = $qidx[0];
	$dc_details = $this->model->get_dc_by_id($qid);
	$company_details=$this->model->company_details_data($dc_details[0]['for']);
	$c_d_id = $dc_details[0]['customer_id'];

    $rad_code = $dc_details[0]['rad_code']; 
	$dc_items = $this->model->get_dc_item_details($rad_code);
	
    $customer_details = $this->model->get_customer_details($c_d_id);
	
	


	$datax = $customer_details;
	
	$mail = $this->model->get_mail_by_id($qid,$mail_id);
	

	
	$email_to_be_sent = $mail[0]['email'];
	
	$this->model->add_user_activity('DC',' A DC with No '.$qid.' is Sent To Address '.$email_to_be_sent);
	include("./MPDF54/mpdf.php");
	require './config.php';

$pdf = new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
$pdf->debug = true;	
		
		$html .= '<style type="text/css">
			*div{font-family: "Arial", sans-serif;}
			ul {list-style: none;padding: 0px;margin: 0px;}
			li {display: inline;}
			table, th, td {font-size: 15px;background:#ffffff;border-left:1px solid #000;border-bottom: 1px solid #000;border-collapse: collapse;}
			th, td {padding: 7px;font-size:15px;}

			#wrap {width:98%;height:auto;margin:0px auto;font-family:Arial;}
			#wrap .border {border: 1px solid #000;}
			#wrap .bgcolor {background:#4B0082;}
			#wrap .fcolor {color:#4B0082;}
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

		</style>';

		 
		$html .= '<div id="wrap">';

			$html .= '<div id="header">';

			$html .= '<div class="dcleft">';
			$html .= '<p style="margin:2px;font-size:14px;"></p>';
			$html .= '<p style="margin:2px;font-size:14px;"></p>';
			$html .= '</div>';

			$html .= '<div class="dcright">';
			$html .= '<img src="'.DC.'/public/images/DCdelton.png">';
			$html .= '</div>';
			$html .= '<div style="clear:both"></div>';

			$html .= '<div class="logoleft" style="padding:2px;">';
			$html .= '<br/>';
			$html .= '<img style="margin-left:18%;" src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="180">';
			$html .= '<h1 class="fcolor" style="text-align:left;margin:0px;font-size:22px;"><strong>'.$company_details[0]['company_name'].'</strong></h1>' ;
			$html .= '<p style="text-align:left;margin:1px;font-size:14px;">'.$company_details[0]['address'].'</p>' ;
			$html .= '<p style="text-align:left;margin:1px;font-size:13px;"> Mobile: '.$company_details[0]['mobile_number'].'  </p>' ;
			$html .= '<p style="text-align:left;margin:1px;font-size:13px;">Email : '.$company_details[0]['email'].', <br/> Website : '.$company_details[0]['web_site'].' </p>' ;
			$html .= '</div>';
			$html .= '<div class="logoright">';
			$html .= '<h3 style="margin-top:30px;font-size:15px;">To,</h3>';
			$html .= '<h4 style="font-size:14px;font-weight:normal;"><strong style="font-weight:bold;">Mr. '.$datax[0]['customer_name'].' <br/> '.$datax[0]['company_name'].' </strong><br/> '.$datax[0]['address'].'<br/> '.$datax[0]['area_location'].', <br/> '.$datax[0]['landmark'].', '.$datax[0]['city'].', '.$datax[0]['state'].'- '.$datax[0]['pin_code'].' <br/> Email : '.$datax[0]['email'].' <br/> Mobile : '.$datax[0]['mobile_number'].'</h4>';
			$html .= '</div>';
			$html .= '<div style="clear:both"></div>';
			
			$html .= '</div>';

			$html .= '<br/>';
			$html .= '<table style="width:100%;border:0px;">';
			$html .= '<tr>';
			
$html .= '<td style="padding:5px;font-size:15px;width:70%;font-weight:bold;border-left:0px;border-bottom:0px;">DC No. '.$dc_details[0]['id'].'</td>';
			
			$date = explode("_",$dc_details[0]['date_']);
			
 			$html .= '<td style="padding:5px;font-size:15px;width:30%;font-weight:bold;border-left:0px;border-bottom:0px;">DC Date :'.$date[0].' </td>';
 			$html .= '</tr>';
 			$html .= '</table>';

 			$html .= '<table style="width:100%;border:0px;">';
 			$html .= '<tr>';
			$html .= '<td style="padding:1px;font-size:15px;width:100%;border-left:0px;border-bottom:0px;">Please receive the below mentioned goods for which you have placed an order and send the duplicate copy duly signed. </td>';
 			$html .= '</tr>';
 			$html .= '</table>';
		

			$html .= '<br/>';
			$html .= '<div id="table" style="font-size:15px;">';

			$html .= '<table style="border:0px;border-left:1px solid #000;border-right:1px solid #000;width:100%;">';
			$html .= '<tr>';	
			$html .= '<td class="bgcolor" style="padding:5px;font-weight:bold;border-bottom:0px;border-left:0px;font-size:15px;width:10%;text-align:center;">S.No.</td>';
			$html .= '<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:30%;text-align:center;">Item Name</td>';
			$html .= '<td class="bgcolor" style="padding:5px;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:50%;text-align:center;">Description</td>';
			$html .= '<td class="bgcolor" style="padding:5px;border-right:1px solid #000;border-top:1px solid #000;font-weight:bold;border-bottom:0px solid #000;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">QTY</td>';
			
			$html .= '</tr>';
			
				$cnt = 1;
			foreach($dc_items as $key)
			{
			//items
			
			$item_name = $key['item_name'];
			$item_desc = $key['item_desc'];
			$qty = $key['qty'];
			$html .= '<tr>';	
			$html .= '<td style="padding:5px;border-left:0px solid #000;font-size:15px;width:10%;text-align:center;">'.$cnt.'</td>';
			$html .= '<td style="padding:5px;border-left:0px;font-size:15px;width:30%;text-align:left;">'.$item_name.'</td>';
			$html .= '<td style="padding:5px;border-left:0px;font-size:15px;width:50%;text-align:left;">'.$item_desc.'</td>';
			$html .= '<td style="padding:5px;border-left:0px solid #000;border-right:1px solid #000;font-size:15px;width:10%;text-align:center;">'.$qty.'</td>';
			
			$html .= '</tr>';
              $cnt++; 
			}
			
			$html .= '</table>';

			
			$html .= '</div>';

			$html .= '<div id="footer">';

			$html .= '<div class="leftfooter" style="border-right:0px;border-bottom:0px;border-top:0px;font-size:14px;">';
			$html .= '<h4 style="font-size:14px;margin:2px;">Received in good condition</h4>';
			$html .= '<p style="font-size:12px;margin-top:25px;border-bottom:0px;">SIGNATURE & STAMP</p>';
			$html .= '</div>';
			 
			$html .= '<div class="rightfooter" style="border-left:0px;border-bottom:0px;border-top:0px;">';	
			$html .= '<h1 style="font-size:14px;text-align:center;">For '.$company_details[0]['company_name'].'</h1>';
			$html .= '<p style="font-size:13px;"> '.$company_details[0]['mobile_number'].'</p>';
			$html .= '</div>';

			$html .= '</div>';

			
			$html .= '<div style="border-top:1px solid #000;">';	
			$html .= '<p style="font-size:12px;margin:1px;text-align:center;">Software Developed by Cloplus Media PVT LTD</p>';
			$html .= '</div>';
			
			
			$pdf->WriteHTML($html);
			//$pdf->Output();exit;
		$pdf_ = $pdf->Output('Bheru_dc.pdf','S');

 $data = array();

 









				
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				// debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = "ssl"; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "ssl://smtp.gmail.com";  //smtp.mail.yahoo.com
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
				
				$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">Mr. '.$datax[0]['customer_name'].'</font>,</h3>
								DC PDF 	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">Bheru Industrials Suppliers</h4>
									<div id="adders_text_">
										Kauvery Complex,Shop No 266,2nd Floor ,<br/>96&104,Nungambakkam High Road,Chennai-600034
										Mobile : +(91)-9566225505
									</div>
								</div>
									<div>Web Site :- sales@bheruindustrialsuppliers.com</div>
                                    <div>Email id :-  www.bheruindustrialsuppliers.com</div>
							</div>
							</body>
							</html>';	
							$mail->Subject  = 'Delivary challan ';
				$mail->Body     = $msg;
				
						
                    $mail->AddAddress($email_to_be_sent);
                    $mail->AddAddress('info@bheruindustrialsuppliers.com');
				 $mail->AddAddress('sales@bheruindustrialsuppliers.com');
				 $mail->AddStringAttachment($pdf_, 'DC', 'base64', 'application/pdf');
				
			if($mail->Send())
			{
			
			/// $this->model->dc_mails_update_status($mail_id);
			Session::set('Success','DC pdf Successfully SENT ..');
			header('Location:'.URL.'Dc');
			exit();	
            }
            else
            {
				echo 'could not send mail Error: ' . $mail->ErrorInfo;;
				die();
				
			}	

		
	}
	
	
	function uncheck_qt($id){
		
		
		$this->model->uncheck_qt($id);
	
	}
	
	
	function get_send_status(){
		
		$id = $_POST['id'];
		$mail_id = $_POST['mail_id'];
		$this->model->get_send_status($id,$mail_id);
	
	}
	
	function dc_details_get(){
		$rtn = $this->model->dc_details_get();
		echo json_encode($rtn);
	
	}

function dc_Delete($id){
	 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_delete']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->model->dc_Delete($id);
			Session::set('Success','DC Successfully Deleted..');
			header('Location:'.URL.'Dc');
			exit();	
	}
	
	public function dc_Edit($id){
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_edit']==0)
			{
$this->view->render('denied/index');
return false;
			}
		$this->view->dc_Edit = $this->model->dc_Edit($id); 
		$this->view->render('dc/edit_dc');	
	}
	
	function index() {
		 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_read']==0)
			{
				
$this->view->render('denied/index');
return false;
			}
		$this->view->render('dc/index');
	}
function add_dc() {
	 $emp_id =  Session::get('user_id');
		
		
			$rights = $this->model->get_user_rights($emp_id);
		
			if($rights==0 || $rights['can_write']==0)
			{
$this->view->render('denied/index');
return false;
			}
	
	    $this->view->company_details = $this->model->company_details_();
	    $this->view->company_details = $this->model->company_details_();
		$this->view->render('dc/add_dc');
	}
	
	
	public function Get_Customer(){
		$value = $_GET['term'];
		$this->model->Get_Customer($value);
	}
	
	function add_items_data_save() {
		
		/*$arr = array();
		$dataxx = explode("&",$_POST['values']);
		
		
		foreach($dataxx as $key)
		{
			$datayy = explode("=",$key);
			$arr[$datayy[0]] = $datayy[1];
		}*/
		
		$this->model->add_items_data_save($_GET);
	}

	

	public function dc_save(){
		
	
		$data = $_POST;
		
		
		

		
		
		
		
		$this->model->dc_save($data);

            Session::set('Success','DC Successfully Saved..');
			header('Location:'.URL.'Dc');
			exit();		
	
	}
	
	
	public function dc_edit_save(){
		
	
		$data = $_POST;
		
		
		

		
		
		
		
		$this->model->dc_edit_save($data);

            Session::set('Success','DC Successfully Saved..');
			header('Location:'.URL.'Dc');
			exit();		
	
	}

		
}

