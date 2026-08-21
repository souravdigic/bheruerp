<?php

class bank_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	/*-----------------------------------Expences------------------------------------*/

	public function get_all_bank_ladger($bank)
	{
		$xls=$this->download_excel_bank_ladger($bank);
		$res=$this->db->select('SELECT * FROM bank_ladger_temp order by date_');
		$array=array();
		foreach($res as $key=>$rs)
		{
			$arr=array();
			$arr['xls']=$xls;
			$arr['number']=$rs['number'];
				$arr['type']=$rs['type'];
				$arr['amount']=($rs['amount']);
				$arr['date_']=$rs['date_'];
				$arr['payment']=$rs['payment'];
				
				$arr['customer_name']=$rs['customer_name'];
				$arr['company_name']=$rs['company_name'];
				$arr['cheque_number']=$rs['cheque_number'];
				$arr['for']=trim($rs['for']);
				$array[$key]=$arr;
		}
		return $array;
	}

	public function download_excel_bank_ladger($bank)
	{
		include 'Classes/PHPExcel.php';
		include 'Classes/PHPExcel/Writer/Excel2007.php';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$count = 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Transaction');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Bill No');
    	
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'For');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'DATE');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Payment Type');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Cheque_No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Company_name');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Customer Name');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Bank');
    	$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Balance');

    	$res=$this->db->select('SELECT * FROM bank_ladger_temp order by date_');
		$ccm=1;
		$balance=1000;
		foreach($res as $key=>$rs)
		{
			$ccm++;
			if($rs['type']=='invoice')
			{
				$balance+=$rs['amount'];
			}
			else
			{
			$balance=$balance-$rs['amount'];	
			}
			       $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $rs['type']);
			  $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $rs['number']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $rs['for']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $rs['date_']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $rs['payment']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $rs['cheque_number']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $rs['company_name']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $rs['customer_name']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, $bank);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, $rs['amount']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm, $balance);
		
		}
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/SalesTax/Bank_Ladger_".date("d-m-Y").".xlsx");
		return "files/SalesTax/Bank_Ladger_".date("d-m-Y").".xlsx";
	}


	public function get_all_expences($type,$bank)
	{
		$tb1=$type.'_expences';
		$tb3=$type.'_expence';
		$tb2=$type.'_expences_values';
		$expences=$this->db->select('SELECT '.$tb1.'.*,company_details.company_name as for_ FROM '.$tb1.' left outer join company_details on company_details.c_d_id='.$tb1.'.for_ WHERE payment!="cash" and bank="'.$bank.'" ');
//print_r($expences);exit;
       $total_array=array();
		foreach($expences as $key=>$expence)
		{
			$arr=array();
			$id=$expence['id'];
			$exp=0;
			$val=$this->db->select('SELECT sum(value) as value FROM '.$tb2.' WHERE expence_id="'.$id.'" group by expence_id');
			if(isset($val[0]['value']))
			{
				$exp=$val[0]['value'];
		   }
				$arr['invoice_id']=$id;
				$arr['type']=$tb1;
				$arr['amount']=$exp;
				$arr['date']=$expence['date_'];
				$arr['payment']=$expence['payment'];
				$arr['bank']=$expence['bank'];
				$arr['customer_name']=$expence['name'];
				$arr['company_name']='COMPANY';
				$total_array[$key]=$arr;
			$cheque_no='NA';
			if($expence['payment']=='cheque')
			{
			$cheque_no=$expence['cheque_no'];	
			}
			$insert_arr=array();
         $insert_arr['type']=$tb3;
         $insert_arr['type_id']=$expence['id'];
          $insert_arr['date_']=$expence['date_'];
         
             $insert_arr['number']=$expence['id'];
          $insert_arr['company_name']='NA';
          $insert_arr['customer_name']=$expence['name'];
          $insert_arr['amount']=round($exp);
          $insert_arr['payment']=$expence['payment'];
          $insert_arr['cheque_number']=$cheque_no;
          $insert_arr['for']=$expence['for_'];
          $this->db->insert('bank_ladger_temp',$insert_arr);

		}
		return $total_array;
	}
	/*-----------------------------------End-----------------------------------------*/

	/*----------------temp table------------------------------*/
	public function delete_bank_ladger_temp()
	{
		$this->db->query('delete from bank_ladger_temp');
	}
	/*----------------end temp table---------------------------*/
	/*-------------------------------------Purchase Model----------------------------*/
public function get_all_purchases($bank)
{
	$purchases		= $this->db->select('SELECT * FROM purchase_bill WHERE ((payment="cheque") or (payment="neft"))  and bank="'.$bank.'" ');
	
	//print_r($purchases);exit;
$total_array=array();
	foreach($purchases as $key=>$purchase)
	{
		$id=$purchase['p_b_id'];
		$arr=array();
		$for_=$this->db->select('SELECT company_name from company_details where c_d_id="'.$purchase['for'].'"');
       $for=$for_[0]['company_name'];
		$cheque_no='NA';
 if($purchase['payment']=='cheque' || $purchase['payment']=='CHEQUE' )
     	{
$amount=round(preg_replace('/[^0-9.]+/i', '', $purchase['cheque_amount']));
$cheque_no=$purchase['chq_no'];
     	}
     	else
     		{
     			
     			$purchase_Divijan = $this->purchase_Divijan($id);


			if($purchase_Divijan == '0'){
				
				$amount=$this->purchase_without_dis_Print_return($id);
			}else{
				
				$amount=$this->purchase_with_dis_Print_return($id);
			}

     		}
     		$arr['invoice_id']=$purchase['p_b_id'];
     		$arr['payment']=$purchase['payment'];
     		$arr['bank']=$purchase['bank'];
     		$arr['amount']=$amount;
     		$arr['type']='purchase';
     		$s_d_id=$purchase['s_d_id'];

     		$customer_name=$this->db->select('SELECT * FROM supplier_add where s_a_id="'.$s_d_id.'" ');


     		if(count($customer_name)>0)
     		{
           $arr['company_name']=$customer_name[0]['company_name'];
     		$arr['customer_name']=$customer_name[0]['supplier_name'];
     		}
     		else
     		{
     			$arr['company_name']='NA';
     		$arr['customer_name']='NA';
     		}
         $insert_arr=array();
         $insert_arr['type']='purchase';
         $insert_arr['type_id']=$purchase['p_b_id'];
          $insert_arr['date_']=$purchase['invoice_date'];
          $insert_arr['number']=$purchase['bill_no'];
          $insert_arr['company_name']=$customer_name[0]['company_name'];
          $insert_arr['customer_name']=$customer_name[0]['supplier_name'];
          $insert_arr['amount']=$amount;
           $insert_arr['payment']=$purchase['payment'];
           $insert_arr['cheque_number']=$cheque_no;
           $insert_arr['for']=$for;
          $this->db->insert('bank_ladger_temp',$insert_arr);
     		$total_array[$key]=$arr;
	}

return $total_array;
}
public function purchase_Divijan($id){
		$purchase_data 		= $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :p_b_id',array(':p_b_id'=>$id));		
		$add_items_manage 	= $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$purchase_data[0]['rand_code'].'"');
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
	
public function purchase_with_dis_Print_return($id){
	$sales_tax_s=$sales_tax=0;
		$purchase_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :p_b_id',array(':p_b_id'=>$id));	
			
		$supplier_add = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$purchase_data[0]['s_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$purchase_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$purchase_data[0]['for'].' ');
		
		//ob_end_clean();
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
			border:0px solid #A84812;
			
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
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		
		$html = '<br/>';
		$html .= '<br/>';
		
		$html .= '<h1 style="text-align:center;">TAX purchase</h1>';
		

		$html .= '<div id="top_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #A84812;">';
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
		
		$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($supplier_add as $c_d_value) {
			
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

		$html .= '<div id="right_div" style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">purchase No.</td>';
	
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
	    $html .= '</tr>';
	    $html .= '<tr>';
		  
    	$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
	
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Despatch To. </td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['payment'].'</td>';
		$html .= '</tr>';
		
		$payment = $purchase_data[0]['payment'];
		
        if($payment=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['cheque_amount'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['branch'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['state'].'</td>';

		$html .= '</tr>';	
		}
		elseif($payment=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment=="Advance")
		{
			$apt = $purchase_data[0]['advance_payment'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['branch'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['state'].'</td>';

		$html .= '</tr>';	
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}
		
		
		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';
		
		$html .= '<br/>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-right:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;padding:5px;border-right:1px solid #A84812;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		
		
		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['rate'],2).'/-</td>';
			$html .= '<td style="border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['total'],2).'/-</td>';

			
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';
				if($I_value['with_dis'] == '0'){
					$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).'/-</td>';
				}else{
					$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['with_dis'],2).'/-</td>';
				}
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis_price'],2).'/-</td>';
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
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
		
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($dis_price,2).'/-</td>';
			$html .= '</tr>';	


			$p_f = '';
			$ed = '';
			if(!empty($purchase_data[0]['p_f'])){
				if($purchase_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					

					$p_f_percentage = $purchase_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">P&F '.$purchase_data[0]['p_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($purchase_data[0]['ed'])){
				if($purchase_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $purchase_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">ED '.$purchase_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
					$ed = $ed_new_width;
				}
			}

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
			if(!empty($purchase_data[0]['sales_tax'])){
                       if($purchase_data[0]['sales_tax'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'VAT '.$purchase_data[0]['sales_tax'].'%';
				$sales_tax_s = $purchase_data[0]['sales_tax'];
			}

}else if(!empty($purchase_data[0]['cst'])){
if($purchase_data[0]['cst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'CST '.$purchase_data[0]['cst'].'%';
				$sales_tax_s = $purchase_data[0]['cst'];
			}
}
else if(!empty($purchase_data[0]['gst'])){
if($purchase_data[0]['gst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'GST '.$purchase_data[0]['gst'].'%';
				$sales_tax_s = $purchase_data[0]['gst'];
			}
}

			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $sales_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_;

			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">'.$sales_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
	
			$html .= '</tr>';	

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total_,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
			
			$html .= '</tr>';	



			$Freight = '';
			$Insurance = '';
			if(!empty($purchase_data[0]['freight'])){
				if($purchase_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($purchase_data[0]['freight'],2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					$Freight = $purchase_data[0]['freight'];
				}
			}

			if(!empty($purchase_data[0]['insurance'])){
				if($purchase_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($purchase_data[0]['insurance'],2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$Insurance = $purchase_data[0]['insurance'];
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
					$border = 'border-top:1px solid #A84812;';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #A84812;padding:5px;font-weight:bold;text-align:right;">Round Off</td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.round($grand_tol).'</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #A84812;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #A84812;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		
		$html .= '<div id="left_div">';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #f6821f;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

	return round($grand_tol);
	}



	public function purchase_without_dis_Print_return($id){
		$sales_tax_s=$sales_tax=0;
		$purchase_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :p_b_id',array(':p_b_id'=>$id));		
		$supplier_add = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$purchase_data[0]['s_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$purchase_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$purchase_data[0]['for'].' ');
	
		//ob_end_clean();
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
			border:0px solid #A84812;
			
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
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		
		$html = '<br/>';
		$html .= '<br/>';
		
		$html .= '<h1 style="text-align:center;">TAX purchase</h1>';
		

		$html .= '<div id="left_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #A84812;">';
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
		
		$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($supplier_add as $c_d_value) {
			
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

		$html .= '<div id="right_div" style="width:100%;margin-left:0%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">purchase No.</td>';
		
	
		
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$purchase_data[0]['lr_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Despatch To. </td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment Type</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['payment'].'</td>';
		$html .= '</tr>';
		
		
$payment = $purchase_data[0]['payment'];
		
        if($payment=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['cheque_amount'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['branch'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>'; //phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['city'].'</td>'; //phani
		$html .= '</tr>';	
		
			$html .= '<tr>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>'; //phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['state'].'</td>'; //phani

		$html .= '</tr>';	
		}
		elseif($payment=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment=="Advance")
		{
			$apt = $purchase_data[0]['advance_payment'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['branch'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';//phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['city'].'</td>';//phani
		$html .= '</tr>';	
		
			$html .= '<tr>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>';//phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['state'].'</td>';//phani

		$html .= '</tr>';	
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$purchase_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';
		
		$html .= '<br/>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';

		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.round($I_value['rate'],2).'/-</td>';
			$html .= '<td style="border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10.7%;text-align:right;">'.round($I_value['total'],2).'/-</td>';

		


			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			if($add_items_manage[0]['dis'] == '0'){
				
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.round($sum,2).'/-</td>';
				
			}else{
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.round($sum,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;">'.round($dis_price,2).'</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.round($with_dis,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
				
			}

			$html .= '</tr>';	
			
			$p_f = '';
			$ed = '';
			if(!empty($purchase_data[0]['p_f'])){
				if($purchase_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';


					$p_f_percentage = $purchase_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
						
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">P&F '.$purchase_data[0]['p_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.round($p_f_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($purchase_data[0]['ed'])){
				if($purchase_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';

					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $purchase_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">ED '.$purchase_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.round($ed_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$ed = $ed_new_width;
				}
			}


			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
if(!empty($purchase_data[0]['sales_tax'])){
                       if($purchase_data[0]['sales_tax'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'VAT '.$purchase_data[0]['sales_tax'].'%';
				$sales_tax_s = $purchase_data[0]['sales_tax'];
			}

}else if(!empty($purchase_data[0]['cst'])){
if($purchase_data[0]['cst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'CST '.$purchase_data[0]['cst'].'%';
				$sales_tax_s = $purchase_data[0]['cst'];
			}
}
else if(!empty($purchase_data[0]['gst'])){
if($purchase_data[0]['gst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'GST '.$purchase_data[0]['gst'].'%';
				$sales_tax_s = $purchase_data[0]['gst'];
			}
}
			


			$all_get_vals = $p_f+$ed+$sum;
			$percentage = $sales_tax_s;
			$totle_sum = $all_get_vals;

			$new_width = ($percentage / 100) * $totle_sum;
				if(number_format($new_width,2) == '0.00'){
$new_width_ = '';

}else{
$new_width_ = number_format($new_width,2).'/-';
}
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">'.$sales_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.$new_width_.'</td>';
			$html .= '</tr>';	

			$html .= '<tr>';
			$grand_total = $all_get_vals+$new_width;
			$html .= '<td colspan="4" style="border-bottom:0px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($grand_total,2).'/-</td>';
			$html .= '</tr>';
			
			$Freight = '';
			$Insurance = '';
			if(!empty($purchase_data[0]['freight'])){
				if($purchase_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';
					$grand_total = $all_get_vals+$new_width;
					$html .= '<td colspan="4" style="border-bottom:0px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($purchase_data[0]['freight'],2).'/-</td>';
					$html .= '</tr>';
					$Freight = $purchase_data[0]['freight'];
				}
			}

			if(!empty($purchase_data[0]['insurance'])){
				if($purchase_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$grand_total = $all_get_vals+$new_width;
					$html .= '<td colspan="4" style="border-bottom:0px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($purchase_data[0]['insurance'],2).'/-</td>';
					$html .= '</tr>';
					$Insurance = $purchase_data[0]['insurance'];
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
				$border = 'border-top:1px solid #A84812;';
			}else{

				$html .= '<tr>';
				$html .= '<td colspan="4" style="border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
				$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Round Off </td>';
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.$dis_roung_off.'/-</td>';
				$html .= '</tr>';
				$border = '';
			}
			
			$html .= '<tr>';
			
			$grand_total = $g_t;
			$html .= '<td colspan="4" style="border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;'.$border.'">RUPPES : '.round($grand_total).'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;'.$border.'">GRAND TOTAL</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_total),2).'/-</td>';
			$html .= '</tr>';

		$html .= '</table>';
		$html .= '<br/>';

		
		$html .= '<div id="left_div">';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #f6821f;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

		return round($grand_total);
	}



	/*------------------------------------------End Purchase Model----------------------------*/

/*---------------------------Invoice Models------------------------------*/

public function get_all_invoices($bank)
{
	$invoices		= $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE ((payment_type="cheque") or (payment_type="neft") or (payment_type="advance" and (advance_payment_type="cheque" or advance_payment_type="neft" ))) and deposited_bank="'.$bank.'" ');
	
	
$total_array=array();
	foreach($invoices as $key=>$invoice)
	{
		$id=$invoice['s_i_b_b_t_id'];
			$for_=$this->db->select('SELECT company_name from company_details where c_d_id="'.$invoice['for'].'"');
       $for=$for_[0]['company_name'];
		$arr=array();
		$cheque_no='NA';
 if($invoice['payment_type']=='cheque' || ($invoice['payment_type']=='advance' && $invoice['advance_payment_type']=='cheque'))
     	{

  $amount=  round(preg_replace('/[^0-9.]+/i', '', $invoice['cheque_amount']));
$cheque_no=$invoice['cheque_number'];
     	}
     	else
     		{
     			
     			$Invoice_Divijan = $this->Invoice_Divijan($id);


			if($Invoice_Divijan == '0'){
				
				$amount=$this->Invoice_without_dis_Print_return($id);
				
			}else{
				
				$amount=$this->Invoice_with_dis_Print_return($id);
				
			}

     		}
     		$arr['invoice_id']=$invoice['s_i_b_b_t_id'];
     		$arr['payment']=$invoice['payment_type'];
     		$arr['bank']=$invoice['deposited_bank'];
     		$arr['amount']=$amount;
     		$arr['number']=$invoice['s_i_b_b_t_id'];
     		$arr['type']='invoice';
     		$c_d_id=$invoice['c_d_id'];

     		$customer_name=$this->db->select('SELECT * FROM customer_details where c_d_id="'.$c_d_id.'" ');

         
     		if(count($customer_name)>0)
     		{
           $arr['company_name']=$customer_name[0]['company_name'];
     		$arr['customer_name']=$customer_name[0]['customer_name'];
     		}
     		else
     		{
     			$arr['company_name']='NA';
     		$arr['customer_name']='NA';
     		}
     		$insert_arr=array();
         $insert_arr['type']='invoice';
         $insert_arr['type_id']=$invoice['s_i_b_b_t_id'];
          $insert_arr['date_']=$invoice['date_'];
             $insert_arr['number']=$invoice['num_form'];
          $insert_arr['company_name']=$arr['company_name'];
          $insert_arr['customer_name']=$arr['customer_name'];
          $insert_arr['amount']=$amount;
           $insert_arr['payment']=$invoice['payment_type'];
           $insert_arr['cheque_number']=$cheque_no;
           $insert_arr['for']=$for;
          $this->db->insert('bank_ladger_temp',$insert_arr);
     		$total_array[$key]=$arr;
	}

return $total_array;
}
public function Invoice_Divijan($id){
		$invoice_data 		= $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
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
	public function Invoice_with_dis_Print_return($id){
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$invoice_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for'].' ');
		
		//ob_end_clean();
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
			border:0px solid #A84812;
			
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
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		
		$html = '<br/>';
		$html .= '<br/>';
		
		$html .= '<h1 style="text-align:center;">TAX INVOICE</h1>';
		

		$html .= '<div id="top_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #A84812;">';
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
		
		$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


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

		$html .= '<div id="right_div" style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';
		if($invoice_data[0]['ond_or_new'] == 'New'){
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
		}else{
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
		}
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['date_dis'].'</td>';
	    $html .= '</tr>';
	    $html .= '<tr>';
		  
    	$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['order_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['l_r_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Despatch To. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['despatch_to'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment_type'].'</td>';
		$html .= '</tr>';
		
		$payment_type = $invoice_data[0]['payment_type'];
		
        if($payment_type=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment_type=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['cheque_amount'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['branch'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['state'].'</td>';

		$html .= '</tr>';	
		}
		elseif($payment_type=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="Advance")
		{
			$apt = $invoice_data[0]['advance_payment_type'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['branch'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
		$html .= '</tr>';	
		
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['state'].'</td>';

		$html .= '</tr>';	
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}
		
		
		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';
		
		$html .= '<br/>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$invoice_data[0]['price_type'].')</td>';
		$html .= '<td style="border-right:1px solid #A84812;border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$invoice_data[0]['price_type'].')</td>';
		
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-right:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;padding:5px;border-right:1px solid #A84812;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:0px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$invoice_data[0]['price_type'].')</td>';
		
		
		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$sum_ = 0;
		$with_dis = 0;
		$dis_price = 0;
		$totl = '';
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['rate'],2).'/-</td>';
			$html .= '<td style="border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['total'],2).'/-</td>';

			
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';
				if($I_value['with_dis'] == '0'){
					$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).'/-</td>';
				}else{
					$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['with_dis'],2).'/-</td>';
				}
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis_price'],2).'/-</td>';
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
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
		
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($dis_price,2).'/-</td>';
			$html .= '</tr>';	


			$p_f = '';
			$ed = '';
			if(!empty($invoice_data[0]['p_f'])){
				if($invoice_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					

					$p_f_percentage = $invoice_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">P&F '.$invoice_data[0]['p_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($invoice_data[0]['ed'])){
				if($invoice_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $invoice_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">ED '.$invoice_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';	
					
					$ed = $ed_new_width;
				}
			}

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
			if(!empty($invoice_data[0]['sales_tax'])){
                       if($invoice_data[0]['sales_tax'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'VAT '.$invoice_data[0]['sales_tax'].'%';
				$sales_tax_s = $invoice_data[0]['sales_tax'];
			}

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'CST '.$invoice_data[0]['cst'].'%';
				$sales_tax_s = $invoice_data[0]['cst'];
			}
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'GST '.$invoice_data[0]['gst'].'%';
				$sales_tax_s = $invoice_data[0]['gst'];
			}
}

			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $sales_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_;

			if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">'.$sales_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
	
			$html .= '</tr>';	

			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total_,2).'/-</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
			
			$html .= '</tr>';	



			$Freight = '';
			$Insurance = '';
			if(!empty($invoice_data[0]['freight'])){
				if($invoice_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';

					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['freight'],2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					
					$html .= '</tr>';
					$Freight = $invoice_data[0]['freight'];
				}
			}

			if(!empty($invoice_data[0]['insurance'])){
				if($invoice_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['insurance'],2).'/-</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$Insurance = $invoice_data[0]['insurance'];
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
					$border = 'border-top:1px solid #A84812;';
				}else{
					$html .= '<tr>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:0px;"></td>';
					
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
					$html .= '<td colspan="2" style="border-bottom:1px solid #A84812;padding:5px;font-weight:bold;text-align:right;">Round Off</td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
					$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;"></td>';
					
					$html .= '</tr>';
					$border = '';
				}
			$grand_tol = $g_t;
			$html .= '<tr>';	
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.round($grand_tol).'</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #A84812;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #A84812;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		
		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style="border:1px solid #f6821f;text-align:center;padding:2%;height:30px;">N.B. '.$invoice_data[0]['n_b'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #f6821f;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

	return round($grand_tol);
	}



	public function Invoice_without_dis_Print_return($id){
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$invoice_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for'].' ');
	
		//ob_end_clean();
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
			border:0px solid #A84812;
			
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
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		
		$html = '<br/>';
		$html .= '<br/>';
		
		$html .= '<h1 style="text-align:center;">TAX INVOICE</h1>';
		

		$html .= '<div id="left_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #A84812;">';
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
		
		$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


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

		$html .= '<div id="right_div" style="width:100%;margin-left:0%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';
		if($invoice_data[0]['ond_or_new'] == 'New'){
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
		}else{
			$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
		}	
	
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['date_dis'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['order_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['l_r_no_date'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Despatch To. </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['despatch_to'].'</td>';
		
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment Type</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment'].'</td>';
		$html .= '</tr>';
		
		
$payment_type = $invoice_data[0]['payment_type'];
		
        if($payment_type=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_date'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
		$html .= '</tr>';
		}
		elseif($payment_type=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['cheque_amount'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['branch'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>'; //phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>'; //phani
		$html .= '</tr>';	
		
			$html .= '<tr>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>'; //phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['state'].'</td>'; //phani

		$html .= '</tr>';	
		}
		elseif($payment_type=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($payment_type=="Advance")
		{
			$apt = $invoice_data[0]['advance_payment_type'];
	 if($apt=="credit")
		{
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Credit Date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';
		}
		elseif($apt=="cheque")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
		$html .= '</tr>';	
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_date </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_date'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
		$html .= '</tr>';	
		
		
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">branch </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['branch'].'</td>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';//phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';//phani
		$html .= '</tr>';	
		
			$html .= '<tr>';
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">state </td>';//phani
		//$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['state'].'</td>';//phani

		$html .= '</tr>';	
		}
		elseif($apt=="creditcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">credit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
		elseif($apt=="debitcard")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">debit_card_name </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
		$html .= '</tr>';	
			
			
		}
			
			
		}

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';
		
		$html .= '<br/>';

		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$invoice_data[0]['price_type'].')</td>';
		$html .= '<td style="border-right:1px solid #A84812;border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$invoice_data[0]['price_type'].')</td>';

		
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.round($I_value['rate'],2).'/-</td>';
			$html .= '<td style="border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10.7%;text-align:right;">'.round($I_value['total'],2).'/-</td>';

		


			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			if($add_items_manage[0]['dis'] == '0'){
				
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.round($sum,2).'/-</td>';
				
			}else{
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.round($sum,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;">'.round($dis_price,2).'</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.round($with_dis,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
				
			}

			$html .= '</tr>';	
			
			$p_f = '';
			$ed = '';
			if(!empty($invoice_data[0]['p_f'])){
				if($invoice_data[0]['p_f'] == '0'){
					$p_f = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';


					$p_f_percentage = $invoice_data[0]['p_f'];
					$p_f_totle_sum = $sum;

					$p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
						
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">P&F '.$invoice_data[0]['p_f'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.round($p_f_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$p_f = $p_f_new_width;
				}
			}

			if(!empty($invoice_data[0]['ed'])){
				if($invoice_data[0]['ed'] == '0'){
					$ed = '0';
				}else{
					$html .= '<tr>';	
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';

					$ed_totle_sum_val = $p_f+$sum;
					$ed_percentage = $invoice_data[0]['ed'];
					$ed_totle_sum = $ed_totle_sum_val;

					$ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
						
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">ED '.$invoice_data[0]['ed'].'%</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.round($ed_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$ed = $ed_new_width;
				}
			}


			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
if(!empty($invoice_data[0]['sales_tax'])){
                       if($invoice_data[0]['sales_tax'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'VAT '.$invoice_data[0]['sales_tax'].'%';
				$sales_tax_s = $invoice_data[0]['sales_tax'];
			}

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'CST '.$invoice_data[0]['cst'].'%';
				$sales_tax_s = $invoice_data[0]['cst'];
			}
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
				$sales_tax = '';
				$sales_tax_s = '0';
			}else{
				$sales_tax = 'GST '.$invoice_data[0]['gst'].'%';
				$sales_tax_s = $invoice_data[0]['gst'];
			}
}
			


			$all_get_vals = $p_f+$ed+$sum;
			$percentage = $sales_tax_s;
			$totle_sum = $all_get_vals;

			$new_width = ($percentage / 100) * $totle_sum;
				if(number_format($new_width,2) == '0.00'){
$new_width_ = '';

}else{
$new_width_ = number_format($new_width,2).'/-';
}
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">'.$sales_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.$new_width_.'</td>';
			$html .= '</tr>';	

			$html .= '<tr>';
			$grand_total = $all_get_vals+$new_width;
			$html .= '<td colspan="4" style="border-bottom:0px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">TOTAL</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($grand_total,2).'/-</td>';
			$html .= '</tr>';
			
			$Freight = '';
			$Insurance = '';
			if(!empty($invoice_data[0]['freight'])){
				if($invoice_data[0]['freight'] == '0'){
					$Freight = '0';
				}else{
					$html .= '<tr>';
					$grand_total = $all_get_vals+$new_width;
					$html .= '<td colspan="4" style="border-bottom:0px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Freight</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($invoice_data[0]['freight'],2).'/-</td>';
					$html .= '</tr>';
					$Freight = $invoice_data[0]['freight'];
				}
			}

			if(!empty($invoice_data[0]['insurance'])){
				if($invoice_data[0]['insurance'] == '0'){
					$Insurance = '0';
				}else{
					$html .= '<tr>';
					$grand_total = $all_get_vals+$new_width;
					$html .= '<td colspan="4" style="border-bottom:0px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Insurance</td>';
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($invoice_data[0]['insurance'],2).'/-</td>';
					$html .= '</tr>';
					$Insurance = $invoice_data[0]['insurance'];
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
				$border = 'border-top:1px solid #A84812;';
			}else{

				$html .= '<tr>';
				$html .= '<td colspan="4" style="border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
				$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Round Off </td>';
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.$dis_roung_off.'/-</td>';
				$html .= '</tr>';
				$border = '';
			}
			
			$html .= '<tr>';
			
			$grand_total = $g_t;
			$html .= '<td colspan="4" style="border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;'.$border.'">RUPPES : '.round($grand_total).'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;'.$border.'">GRAND TOTAL</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_total),2).'/-</td>';
			$html .= '</tr>';

		$html .= '</table>';
		$html .= '<br/>';

		
		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style="border:1px solid #f6821f;text-align:center;padding:2%;height:30px;">N.B. '.$invoice_data[0]['n_b'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style="border:1px solid #f6821f;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

		return round($grand_total);
	}


/*-----------------------------End Invoice Models----------------------------------*/



	public function Company_Details()
	{
		return $this->db->select('SELECT * FROM company_details');
	}
	function Brands(){
		return $this->db->select('SELECT * FROM brands ORDER BY `brands_name` ASC');			
	}


	function get_user_rights_bulk_item_upload($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="4"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="3"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	public function Insert_bank($data)
	{
	
		$count = $this->db->select('SELECT * FROM bank WHERE bank_name = "'.$data['bank_name'].'" ');
		if(count($count) >= 1){
			Session::set('Success' ,'Already Added');
			header('Location:'.URL.'bank');
			exit();
			die();
		}else{

			$this->db->insert('bank',array(
				'bank_name'			=>	$data['bank_name'],
			
			));
			
			Session::set('Success' ,'Successfully Added');
			header('Location:'.URL.'bank');
			exit();
			die();
		}

	}

	function Item_Xlsx_file_Data_Insert($bank_name){
	
		
			$count = $this->db->select('SELECT * FROM bank WHERE bank_name = "'.$bank_name.'"');
		if(count($count) >= 1){

		}else{
			$date_ = date("Y-m-d");
			$this->db->insert('bank',array(
				'bank_name'			=>	$bank_name
			
				
				));
		}
		
	}

	function principles_data_send_to_db($data){
		if($data['count_val'] == 1){
			$this->db->insert('item_principles',array(
				'item_code'	=>	$data['Item_Code'],
				'category_'	=>  $data['category_'],
				'value_'	=>	$data['value_']
				));
		}else{
		$category_ = explode('____', $data['category_']);
		$value_ = explode('____', $data['value_']);
			foreach ($category_ as $key => $value_s) {
					$this->db->insert('item_principles',array(
							'item_code'	=>	$data['Item_Code'],
							'category_'	=>  $value_s,
							'value_'	=>	$value_[$key]
						));
			}
		}
		$values = $this->db->select('SELECT * FROM item_principles WHERE item_code = "'.$data['Item_Code'].'" ');	
		$json = '[';
		$first = true;

		foreach ($values as $key => $value) {
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_p_id":"'.$value['i_p_id'].'" , 
				"category_":"'.$value['category_'].'" , 
				"value_":"'.$value['value_'].'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}
	public function bank_Details(){
		//return $this->db->select('SELECT * FROM bank');
		$Query = "SELECT * FROM bank ORDER BY bank_name DESC";
		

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
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['i_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"bank_name":"'.$value['bank_name'].'" 
			
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Get_Item_Info($value){
		$email_data_ = $this->db->select('SELECT * FROM bank WHERE bank_name LIKE "%'.$value.'%"  LIMIT 0,20');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
		    $json .= '{"value":"'.$value['bank_name'].'",';
			$json .= '"label":"'.$value['bank_name'].'",';
			$json .= '"i_id":"'.$value['i_id'].'",';
			$json .= '"bank_name":"'.$value['bank_name'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}

	public function Get_Item_($value){
		
		$Query = 'SELECT * FROM bank WHERE bank_name LIKE "%'.$value.'%" ';
		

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
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"i_id":"'.$value['i_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"bank_name":"'.$value['bank_name'].'"
				
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function bank_Select($id){
		$data = array();
		$item_data = $this->db->select('SELECT * FROM bank WHERE i_id = "'.$id.'" ');	
			
		$data['item_data'] = $item_data;

		return $data;
	}
	
	public function Update_bank($data){

	
$bank_name=$data['bank_name'];
$id=$data['id'];
	$this->db->query("update bank set bank_name='$bank_name' where i_id='$id'");

		Session::set('Success','Successfully Update..');
		header('Location:'.URL.'bank');
		exit();
	}

	public function bank_Delete($id){
		$value_all = explode('---', $id);
		$sth = $this->db->prepare("DELETE FROM bank WHERE i_id = :I_ID");
		$sth->execute(array(':I_ID' => $value_all[0]));

	

		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'bank');
		exit();
	}

	public function Insert_Company($data)
	{
		$this->db->insert('company_details',array(
			'company_name'=>$data['data_send'][0],
			'tin_number'=>$data['data_send'][1],
			'cst_number'=>$data['data_send'][2],
			'ref_no'=>$data['data_send'][3],
			'area_location'=>$data['data_send'][7],
			'fax'=>$data['data_send'][8],
			'email'=>$data['data_send'][9],
			'state'=>$data['data_send'][10],
			'address'=>$data['data_send'][4],
			'company_code'=>$data['data_send'][5],
			'ecc_number'=>$data['data_send'][6],
			'mobile_number'=>$data['data_send'][11],
			'landline_number'=>$data['data_send'][12],
			'country'=>$data['data_send'][13],
			'city'=>$data['data_send'][14]
			));

	}
	function bank_Principles_Data_Delete($data){
		$sth = $this->db->prepare("DELETE FROM item_principles WHERE i_p_id = :I_P_Id");
		$sth->execute(array(':I_P_Id' => $data['i_id']));
	}
// /END //
}