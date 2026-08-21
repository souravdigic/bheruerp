<?php

class Purchase_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	function data_display_consolidated_repo($data)
	{

		include 'Classes/PHPExcel.php';
		include 'Classes/PHPExcel/Writer/Excel2007.php';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$count = 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Seller Name');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Seller TIN');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Purchase Bill No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'For');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Purchase Value');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Tax Rate');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tax Amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Total Value');
    	

		$json = '[';
		$first = true;
	
        $date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];

//$xlsxUrl = $this->Download_Excel_Total_Month_Repo($data);
		$todate=date('m-d-Y');
	$xlsxUrl="files/SalesTax/ConsolidatedPurchase_".$todate.".xlsx";	


		
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE  (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['for'].'" AND `dalate_` = 0 ');
		

	
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$ccm=2;
		$total_purchase_value=$total_tax_amount=$total_total_value=0;
		foreach ($quotation_save as $key => $value) {
$value['sales_tax']=$value['vat'];
			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);

			//echo $value['rand_code'];echo '<br/>';
			//echo $invoice_data_get_;exit;
			$company_name = $this->company_name_get($value['s_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time'];
			$date_time_ = explode('_', $date_time_);
			$date_time__=explode('-', $value['invoice_date']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"s_i_b_b_t_id":"'.$value['p_b_id'].'",';
			$json .= '"seller_name":"'.$company_name['company_name'].'", ';

			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['company_name']);

			$json .= '"seller_tin":"'.$company_name['tin_number'].'", ';

			$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name['tin_number']);

			$json .= '"date_":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';

			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0]);
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"tax_type_":"", ';
			$json .= '"xlsxUrl":"'.$xlsxUrl.'",';
			if($_for_get == 'DELTON PNEUMATICS'){
				$json .= '"for_":"DP", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, "DP");
			}else if($_for_get == 'Delton Air Control'){
				$json .= '"for_":"DAC", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, "DAC");
			}
			else
			{
				$json .= '"for_":"DAS", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, "DAS");
			}

		

			
				if($value['vat']>0){
					$tax_val = $value['vat'];				
					$invoice_data_get_v = ($value['vat'] / 100) * $invoice_data_get_;
					$vat_count_ += round($invoice_data_get_v, 2);
					$json .= '"vat_tax":"'.round($invoice_data_get_v,2).' ", ';
                    $json .= '"tax_rate":"'.$tax_val.'", ';
					$json .= '"tax_amount":"'.$invoice_data_get_v.'", ';
                     $tax_amount=$invoice_data_get_v;
                        $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $tax_val);
                   $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax_amount);
				}
			

				else if($value['cst']>0)
				{
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					$cst_count_ += round($invoice_data_get_c,2);
					$json .= '"cst_tax":"'.round($invoice_data_get_c,2).'", ';

					$json .= '"tax_rate":"'.$tax_val.'", ';
					$json .= '"tax_amount":"'.$invoice_data_get_c.'", ';

					$tax_amount=$invoice_data_get_c;
                   $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $tax_val);
                   $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax_amount);

				}
				else
				{
					 $json .= '"tax_rate":"0", ';
					$json .= '"tax_amount":"0", ';
					$tax_amount=0;

					   $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, "0");
                   $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm,"0");
				}
				$total_tax_amount+=$tax_amount;
				
				$json .= '"purchase_value":"'.round($invoice_data_get_,2).'", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, round($invoice_data_get_,2));
				
				$total_purchase_value+=$invoice_data_get_;

				
		
			

			$json .= '"purchase_number":"'.$value['supplier_invoice_no'].'", ';
			$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $value['supplier_invoice_no']);

			
			
			$json .= '"total_value":"'.round(($invoice_data_get_+$tax_amount),2).'"}';
			$total_total_value+=($invoice_data_get_+$tax_amount);
			   $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, round(($invoice_data_get_+$tax_amount),2));
               
			$ccm++;
		}
$ccm++;

				$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, 'Total');
    	
    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $total_purchase_value);
    
    	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $total_tax_amount);
    	$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, $total_total_value);

		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/SalesTax/ConsolidatedPurchase_".$todate.".xlsx");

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
		
		//$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `vat` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND vat = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND vat != 0 AND vat= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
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
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name_of_Seller');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Seller_TIN');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'commodity_code');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Purbase_Bill_No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Purchase_Bill_Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Purchase_Value');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tax_rate');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'VAT_CST_paid');
    	$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Category');
    	
		foreach ($quotation_save as $key => $value) {
$value['sales_tax']=$value['vat'];
			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['s_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time'];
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
		/*	$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
		*/
					$cm = $count++;
					$ccm = $cm+1;

					$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $cm);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['company_name'].'                  '.$company_name['city']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name['tin_number']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $data['For_']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $value['bill_no']);
			    	//$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, date("d/m/Y", strtotime($date_time_[0])));
			    	//$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, number_format($invoice_data_get_chack_,2));
			    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $value['invoice_date']);

			
$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, number_format($invoice_data_get_,2));
		/*$json .= '{"Name_of_buyer":"'.$company_name['company_name'].' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$company_name['city'].'",';
					$json .= '"Buyer_TIN":"'.$company_name['tin_number'].'", ';
					$json .= '"commodity_code":"'.$data['For_'].'", ';
					$json .= '"Invoice_No":"'.$value['num_form'].'", ';
					$json .= '"Invoice_Date":"'.date("d/m/Y", strtotime($date_time_[0])).'", ';

					$json .= '"Sales_Value":"'.number_format($invoice_data_get_chack_,2).'", ';
					*/

					if($value['cst'] == 0 && $value['sales_tax'] == 0){
						$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, '0');
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, '0');
						$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, 'E');
					}else if($value['cst'] != 0){
						//$json .= '"cst_tax":"0", ';
					 
						$tax_val = $value['cst'];		
								
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						/*$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"Tax_rate":"'.$tax_val.'", ';
						$json .= '"VAT_CST_paid":"'.number_format($invoice_data_get_c,2).'", ';
*/
						$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax_val);
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, number_format($invoice_data_get_c,2));
						$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, 'F');
					}else if($value['sales_tax'] != 0){
						//$json .= '"vat_tax":"0", ';
 
						$tax_val = $value['sales_tax'];		
								
						//$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_chack_;
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_;
						/*$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"Tax_rate":"'.$tax_val.'", ';
						$json .= '"VAT_CST_paid":"'.number_format($invoice_data_get_v,2).'", ';
*/
						$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax_val);
			    		$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, number_format($invoice_data_get_v,2));
			    		$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, 'F');
					}					 
					

					 
		 

		}

		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/SalesTax/SalesTax_".date("d-m-Y").".xlsx");
		return "files/SalesTax/SalesTax_".date("d-m-Y").".xlsx";
		/*$json .= ']';
		echo $json;*/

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

				$add_items_manage_value['with_dis']=$add_items_manage_value['total']-(($add_items_manage_value['total']*$add_items_manage_value['dis'])/100);
				$with_dis += $add_items_manage_value['with_dis'];
				
			}

			$sum = $total+$with_dis;
		}
		//exit;
		return $sum;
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
		
//$xlsxUrl ='';

		/*if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `vat` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND vat = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND vat != 0 AND vat= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}*/

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `vat` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND vat = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}

		if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		}elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type="old") AND invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND vat != 0 AND vat= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
		}
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		foreach ($quotation_save as $key => $value) {
$value['sales_tax']=$value['vat'];
			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['s_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"s_i_b_b_t_id":"'.$value['p_b_id'].'",';
			$json .= '"company_name":"'.$company_name['company_name'].'", ';
			$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
			$json .= '"date_":"'.$value['invoice_date'].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
			$json .= '"xlsxUrl":"'.$xlsxUrl.'",';
			if($_for_get == 'DELTON PNEUMATICS'){
				$json .= '"for_":"DP", ';
			}else if($_for_get == 'Delton Air Control'){
				$json .= '"for_":"DAC", ';
			}

			$json .= '"Code":"'.$value['rand_code'].'", ';
			$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_by']).'", ';

			if($data['Tax_Type'] == 'Total_Amount'){

				if($value['vat'] == 0){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['vat'];				
					$invoice_data_get_v = ($value['vat'] / 100) * $invoice_data_get_;
					$vat_count_ += round($invoice_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
				}	
				
				if($value['cst'] == 0){
					$json .= '"cst_tax":"0", ';
				}else if($value['vat'] == 0 || $value['vat'] == ''){
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					$cst_count_ += round($invoice_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
				}
				else
				{
					$json .= '"cst_tax":"0", ';
				}

				
				
				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['vat'].' %", ';
				
				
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
				$invoice_data_get_m = ($value['vat'] / 100) * $invoice_data_get_;
				$vat_count_ += round($invoice_data_get_m, 2);

				$json .= '"cst_":"No Info", ';
				$json .= '"cst_tax":"No Info", ';

				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"vat_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
				$json .= '"vat_":"'.$value['sales_tax'].' %", ';
				
				$total_amount_ += $invoice_data_get_;		
				
				$vat_count_all += $invoice_data_get_m;		
			
			}elseif($data['Tax_Type'] == 'NilTax'){

				if($value['vat'] == 0){
					$json .= '"vat_tax":"0", ';
				}else{
					$tax_val = $value['vat'];				
					$invoice_data_get_v = ($value['vat'] / 100) * $invoice_data_get_;
					$vat_count_ += round($invoice_data_get_v, 2);
					$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
				}	
				
				if($value['cst'] == 0){
					$json .= '"cst_tax":"0", ';
				}else if($value['vat'] == 0 || $value['vat'] == ''){
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					$cst_count_ += round($invoice_data_get_c,2);
					$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
				}
				else
				{
					$json .= '"cst_tax":"0", ';
				}

				
				
				$json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
				$json .= '"cst_":"'.$value['cst'].' %", ';
				$json .= '"vat_":"'.$value['vat'].' %", ';
				
				
				$total_amount_ += $invoice_data_get_;

				$vat_count_all += $invoice_data_get_;

			}

			$json .= '"invoice_number":"'.$value['bill_no'].'", ';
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

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="10"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	
	function get_purchase_petails_in_xls($month,$sub_val,$tax,$For,$year)
	{
		
		$taxx = $tax;
		
		
		
	

		
        echo "SELECT * from `purchase_bill` WHERE `for` = '$For' and `vat` = '$sub_val' and MONTH(`date_time`) = '$month' and MONTH(`date_time`) = '$year'";
        die();		
		
		
		$data = $this->db->SELECT("SELECT * from `purchase_bill` WHERE `for` = '$For' and `vat` = '$sub_val' and MONTH(`date_time`) = '$month' and MONTH(`date_time`) = '$year'");
		
		include 'Classes/PHPExcel.php';
		include 'Classes/PHPExcel/Writer/Excel2007.php';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$count = 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'serial_no');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name_of_Seller');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Seller_TIN');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'commodity_code');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Purchase_No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Purchase_Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Purchase_Value');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tax_rate');
		
		$ccm = 1;
		
		$net_amount = 0;
		
		$tax_amount = 0;
    	foreach($data as $key) {
			$ccm++;
			$net_amount = $net_amount+$key['nett_amount'];
			
			$company_name = $this->db->SELECT("SELECT * from `supplier_add` WHERE `s_a_id` = '".$key['s_d_id']."'");
		
			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $ccm-1);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name[0]['company_name'].'-'.$company_name[0]['city']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name[0]['tin_number']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, '328');
			    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $key['p_b_id']);
			    	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, date("d/m/Y", strtotime($key['date_'])));
			    	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $key['nett_amount']);
			    	
					if($key['cst']=='0')
					{
						
						$tax = $key['vat'];
					}
					else
					{
						
						$tax = $key['cst'];
					}
					
					$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $tax);
			    		$tax_amount = $tax_amount+(($tax/100)*$key['nett_amount']);
			
		}
    	$ccm=$ccm+5;
		
		$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, 'TOTAL AMOUNT');
		$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $net_amount);
		
		$ccm=$ccm+2;
		
		$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, 'TAX AMOUNT');
		$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $tax_amount);
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/purchase_bill_".$taxx."_".date("d-m-Y").".xlsx");
		echo "files/purchase_bill_".$taxx."_".date("d-m-Y").".xlsx";
	

	}
	
	public function get_company_details()
	{
		
		return $this->db->SELECT("SELECT * from `company_details`");
	}

	public function purchase_get_data_all($Name_Mobile,$Bill_No,$ForCom){
		if($Name_Mobile == '' && $Bill_No != ''){
			if($ForCom == 0){
				$Query = 'SELECT * FROM `purchase_bill` WHERE `supplier_invoice_no` like "%'.$Bill_No.'%" AND (p_b_id<=1846 or type="old")';
			}else{				
				$Query = 'SELECT * FROM `purchase_bill` WHERE `supplier_invoice_no` like "%'.$Bill_No.'%" AND `for` = '.$ForCom.' AND (p_b_id<=1846 or type="old")';
			}

		}else if($Bill_No == '' && $Name_Mobile != ''){

			$data_cum = $this->db->select('SELECT * FROM supplier_add WHERE company_name LIKE "%'.$Name_Mobile.'%" OR supplier_name LIKE "%'.$Name_Mobile.'%" ');

			if($ForCom == 0){
				$Query = 'SELECT * FROM `purchase_bill` WHERE `s_d_id` = '.$data_cum[0]['s_a_id'].' AND (p_b_id<=1846 or type="old")';
			}else{
				$Query = 'SELECT * FROM `purchase_bill` WHERE `s_d_id` = '.$data_cum[0]['s_a_id'].' AND `for` = '.$ForCom.' AND (p_b_id<=1846 or type="old") ';
			}
		}else if($Name_Mobile == '' && $Bill_No == '' && $ForCom != 0){
			
			$Query = 'SELECT * FROM `purchase_bill` WHERE `for` = '.$ForCom.' AND (p_b_id<=1846 or type="old")';
		}
		$sth = $this->db->prepare($Query);

		$sth->execute();
		
		$data = $sth->fetchAll();

		
		$json = '[';
		$first = true;

		foreach ($data as $key => $value) {
		$company_name = $this->company_name_get($value['s_d_id']);
		$_for_get = $this->_for_get($value['for']);
		if($_for_get == 'DELTON PNEUMATICS'){
			$CompanyName = 'DP';
		}elseif($_for_get == 'Delton Air Control'){
			$CompanyName = 'DAC';
		}
		$date_time_ = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"p_b_id":"'.$value['p_b_id'].'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"date_":"'.$value['invoice_date'].'" , 
				"time_":"'.$date_time_[1].'" , 
				"for_":"'.$CompanyName.'" , 
				"rand_code":"'.$value['rand_code'].'" , 
				"DelateValues":"'.$value['dalate_'].'" , 
				"made_it":"'.$value['made_by'].'" ,
				"bill_no":"'.$value['supplier_invoice_no'].'",
				"on_or_off":"'.$value['on_or_off'].'",
				"on_off_code":"'.$value['on_off_code'].'"
				
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Purchase_Details(){

		$Query = "SELECT * FROM purchase_bill WHERE  (p_b_id<=1846 or type='old') ORDER BY p_b_id DESC ";
		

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
		$company_name = $this->company_name_get($value['s_d_id']);
		$_for_get = $this->_for_get($value['for']);
		if($_for_get == 'DELTON PNEUMATICS'){
			$CompanyName = 'DP';
		}elseif($_for_get == 'Delton Air Control'){
			$CompanyName = 'DAC';
		}
		$date_time_ = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"p_b_id":"'.trim($value['p_b_id']).'" , 
				"lastpage":"'.trim($LastPage).'" , 
				"company_name":"'.trim($company_name['company_name']).'" , 
				"date_":"'.trim($value['invoice_date']).'" , 
				"time_":"'.trim($date_time_[1]).'" , 
				"for_":"'.trim($CompanyName).'" , 
				"rand_code":"'.trim($value['rand_code']).'" , 
				"DelateValues":"'.trim($value['dalate_']).'" , 
				"made_it":"'.trim($value['made_by']).'" ,
				"bill_no":"'.trim($value['supplier_invoice_no']).'",
				"on_or_off":"'.trim($value['on_or_off']).'",
				"on_off_code":"'.trim($value['on_off_code']).'"
				
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	public function Purchase_Per($id){
		$approval = explode('---', $id);
		$invoice_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_D_ID AND (p_b_id<=1846 or type="old") AND on_off_code = :On_Off_Code',array(':P_D_ID'=>$approval[0],':On_Off_Code'=>$approval[1]));		
		
		if(count($invoice_data) == 0){
			Session::set('Error','Sending Failed Try Again..');
			header('Location:'.URL.'Purchase');
			exit();
		}else{
			 
			if($invoice_data[0]['on_or_off'] == 'off'){
				$update_text = 'on';
			}else{
				$update_text = 'off';
			}	
			
			$sth = $this->db->prepare("UPDATE `purchase_bill` SET `on_or_off` = '".$update_text."' WHERE `p_b_id` = :I_ID");
			$sth->execute(array(':I_ID' => $approval[0]));

			Session::set('Success' ,'Successfully Changed');
			header('Location:'.URL.'Purchase');
			exit();
		}
	}

	function Purchase_Bill_Details($id){
		$Query = "SELECT * FROM purchase_bill WHERE (p_b_id<=1846 or type='old') ORDER BY p_b_id DESC";
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		$data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = '.$id.' AND  (p_b_id<=1846 or type="old")');
		$json = '[';
		$first = true;

		foreach ($data as $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			if($value['cash_amount'] == ''){
				$cash_amount = '';
			}else{
				$cash_amount = 'Rs. '.number_format($value['cash_amount'],2).' /-';
			}
			if($value['cash_given_by_supplier'] == ''){
				$cash_given_by_supplier = '';
			}else{
				$cash_given_by_supplier = 'Rs. '.number_format($value['cash_given_by_supplier'],2).' /-';
			}
			if($value['cash_to_be_returned_to_supplier'] == ''){
				$cash_to_be_returned_to_supplier = '';
			}else{
				$cash_to_be_returned_to_supplier = 'Rs. '.number_format($value['cash_to_be_returned_to_supplier'],2).' /-';
			}
			if($value['credit_amount'] == ''){
				$credit_amount = '';
			}else{
				$credit_amount = 'Rs. '.number_format($value['credit_amount'],2).' /-';
			}
			if($value['cheque_amount'] == ''){
				$cheque_amount = '';
			}else{
				$cheque_amount = 'Rs. '.number_format($value['cheque_amount'],2).' /-';
			}
			if($value['part_payment'] == ''){
				$part_payment = '';
			}else{
				$part_payment = 'Rs. '.number_format($value['part_payment'],2).' /-';
			}
			if($value['full_payment'] == ''){
				$full_payment = '';
			}else{
				$full_payment = 'Rs. '.number_format($value['full_payment'],2).' /-';
			}
			if($value['advance'] == ''){
				$advance = '';
			}else{
				$advance = 'Rs. '.number_format($value['advance'],2).' /-';
			}
			if($value['nett_amount'] == ''){
				$nett_amount = '';
			}else{
				$nett_amount = 'Rs. '.number_format($value['nett_amount'],2).' /-';
			}
			$json .= '{ 
				"payment":"'.$value['payment'].'", 
				"cash_amount":"'.$cash_amount.'", 
				"cash_given_by_supplier":"'.$cash_given_by_supplier.'",
				"cash_to_be_returned_to_supplier":"'.$cash_to_be_returned_to_supplier.'", 
				"credit_amount":"'.$credit_amount.'", 
				"chq_date":"'.$value['chq_date'].'",
				"chq_no":"'.$value['chq_no'].'", 
				"bank":"'.$value['bank'].'", 
				"cheque_amount":"'.$cheque_amount.'",
				"part_payment":"'.$part_payment.'",
				"full_payment":"'.$full_payment.'", 
				"advance":"'.$advance.'", 
				"nett_amount":"'.$nett_amount.'"
			} ';
		}
			$json .= ']';
		
		echo $json;
	}

	function Purchase_Edit($id){
		$data_valus = array();
		$save_invoice_bill_business_terms_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_D_ID',array(':P_D_ID'=>$id));
		$add_items_manage_data = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = :Rand_Code',array(':Rand_Code'=>$save_invoice_bill_business_terms_data[0]['rand_code']));
		$supplier_add = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = :S_A_ID',array(':S_A_ID'=>$save_invoice_bill_business_terms_data[0]['s_d_id']));
		$Cuntry_Data = $this->db->select('SELECT * FROM country WHERE country_id = :Country_ID',array(':Country_ID'=>$supplier_add[0]['country']));
		$Company_Details_Data = $this->db->select('SELECT * FROM company_details ');
		
		$data_valus['save_invoice_bill_business_terms_data'] = $save_invoice_bill_business_terms_data;
		$data_valus['add_items_manage_data'] = $add_items_manage_data; 
		$data_valus['supplier_add'] = $supplier_add;
		$data_valus['Company_Details_Data'] = $Company_Details_Data;
		if(isset($Cuntry_Data[0]['country_name']))
		{
         $data_valus['Cuntry_Data'] = $Cuntry_Data[0]['country_name'];
		}
		else
		{
			$data_valus['Cuntry_Data'] = '';
		}
		

		return $data_valus;
	}

	public function Purchase_Divijan($id){
		$purchase_data 		= $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_B_ID',array(':P_B_ID'=>$id));		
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
	}

	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}
	
	public function company_name_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = :S_D_Id',array(':S_D_Id'=>$id));
		/*if(!empty($qt_data[0]['company_name'])){
			$value['company_name'] = $qt_data[0]['company_name'];
		}else{
			$value['company_name'] = 'N/A';
		}
		return $value;*/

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
		return $value;
	}


	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}

	public function company_details_(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details where c_d_id!="3"');
	}
	
	public function Purchase_Max_Valus($For){
		if($For == ''){
			$dat = $this->db->select('SELECT MAX(bill_no) AS Bill_No FROM purchase_bill');
			return $dat[0]['Bill_No'];
		}else{
			$dat = $this->db->select('SELECT MAX(bill_no) AS Bill_No FROM purchase_bill WHERE `for` = "'.$For.'" ');
			return $dat[0]['Bill_No'];
			
		}

	}

	function Purchase_Bill_Save($data){
		if(isset($_POST['neft_payment']))
		{
$neft_payment=$_POST['neft_payment'];
		}
		else
		{
			$neft_payment='';
		}
		$max_val = $this->Purchase_Max_Valus($data['For'])+1;
		$o_t_d = date("Y-m-d_g:i:s A");
		$Email = Session::get('Email');
		$date_ = date("Y-m-d");
		$_code = rand(0,91050969);
		if($data['payment'] == 'CASH'){
			$this->db->insert('purchase_bill',array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'cash_amount' 						=> $data['Cash_Amount'],
					'cash_given_by_supplier' 			=> $data['Cash_Given_By_Supplier'],
					'cash_to_be_returned_to_supplier' 	=> $data['Cash_To_Be_Returned_To_Supplier'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'date_time' 	=>	$o_t_d,
					'date_' 		=>	$date_,
					'made_by'		=>	$Email,
					'bill_no'		=>	$max_val,
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'type'=>'old'	
				));
			}else if($data['payment'] == 'CREDIT'){
				$this->db->insert('purchase_bill',array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'credit_amount'						=> $data['Credit_Amount'],
					'nett_amount'						=> $data['Nett_Amount'],
					'date_time' =>	$o_t_d,
					'date_' 	=>	$date_,
					'made_by'	=>	$Email,
					'bill_no'	=>	$max_val,
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'type'=>'old'	
				));
			}else if($data['payment'] == 'CHEQUE'){
				$this->db->insert('purchase_bill',array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'chq_date' 							=> $data['Chq_Date'],
					'chq_no' 							=> $data['Chq_No'],
					'bank' 								=> $data['Bank'],
					'branch' 							=> $data['branch'],
					'cheque_amount' 					=> $data['Cheque_Amount'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'date_time' =>	$o_t_d,
					'date_' 	=>	$date_,
					'made_by'	=>	$Email,
					'bill_no'	=>	$max_val,
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'type'=>'old'	
				));
			}else if($data['payment'] == 'NEFT'){
				$this->db->insert('purchase_bill',array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'part_payment' 						=> $data['Part_Payment'],
					'full_payment' 						=> $data['Full_Payment'],
					'advance' 							=> $data['Advance'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'date_time' =>	$o_t_d,
					'date_' 	=>	$date_,
					'made_by'	=>	$Email,
					'bill_no'	=>	$max_val,
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'bank' 								=> $data['Bank'],
					'branch' 								=> $data['branch'],
					'neft_payment'=>$_POST['neft_payment'],
					'uti_no'=>$_POST['uti_no'],
					'type'=>'old'	
				));
			}else{
				
				$this->db->insert('purchase_bill',array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'		=>$data['Your_Order_No'],
					'despatched_to'		=>$data['Despatched_To'],
					'for'				=>$data['For'],
					'l_r_r_r_no'		=>$data['L_R_R_R_No'],
					'remarks'			=>$data['Remarks'],
					'payment'			=>$data['payment'],

					'part_payment' 				=> $data['Part_Payment'],
					'full_payment' 				=> $data['Full_Payment'],
					'advance' 					=> $data['Advance'],
					'nett_amount' 				=> $data['Nett_Amount'],
					'date_time' 	=>	$o_t_d,
					'date_' 		=>	$date_,
					'made_by'		=>	$Email,
					'bill_no'		=>	$max_val,
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'neft_payment'=>$neft_payment,
					'type'=>'old'	
					));
					
			}

			Session::set('Success','Purchase Bill Saved Successfully..');
			header('Location:'.URL.'Purchase');
			exit();
	}

	function Purchase_Bill_Update($data){
		if(isset($_POST['neft_payment']))
		{
$neft_payment=$_POST['neft_payment'];
		}
		else
		{
			$neft_payment='';
		}
		$_code = rand(0,91050969);
		if($data['payment'] == 'CASH'){
			$postData = array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'cash_amount' 						=> $data['Cash_Amount'],
					'cash_given_by_supplier' 			=> $data['Cash_Given_By_Supplier'],
					'cash_to_be_returned_to_supplier' 	=> $data['Cash_To_Be_Returned_To_Supplier'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date']
				);
			}else if($data['payment'] == 'CREDIT'){
				$postData = array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
				'credit_amount'						=> $data['Credit_Amount'],
				'nett_amount'						=> $data['Nett_Amount'],
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date']
				);
			}else if($data['payment'] == 'CHEQUE'){
				$postData = array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'chq_date' 							=> $data['Chq_Date'],
					'chq_no' 							=> $data['Chq_No'],
					'bank' 								=> $data['Bank'],
					'branch' 							=> $data['branch'],
					'cheque_amount' 					=> $data['Cheque_Amount'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date']
				);
			}else if($data['payment'] == 'NEFT'){
				$postData = array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'part_payment' 						=> $data['Part_Payment'],
					'full_payment' 						=> $data['Full_Payment'],
					'advance' 							=> $data['Advance'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'bank' 		=> $data['Bank'],
					'branch'   => $data['branch'],
					'neft_payment'=>$_POST['neft_payment'],
					'uti_no'=>$_POST['uti_no']	
				);
			}else{
				
				$postData = array(
					's_d_id'=>$data['s_d_id'],
					'rand_code'=>$data['rad_code'],
					'vat'=>$data['Sales_Tax'],
					'cst'=>$data['CST'],
					'p_f'=>$data['P_F'],
					'ed'=>$data['ED'],
					'freight'=>$data['Freight'],
					'delivery_charges'=>$data['Delivery_Charges'],
					'sent_through'=>$data['Sent_Through'],
					'packaging_charges'=>$data['Packaging_Charges'],
					'your_order_no'=>$data['Your_Order_No'],
					'despatched_to'=>$data['Despatched_To'],
					'for'=>$data['For'],
					'l_r_r_r_no'=>$data['L_R_R_R_No'],
					'remarks'=>$data['Remarks'],
					'payment'=>$data['payment'],
					'part_payment' 				=> $data['Part_Payment'],
					'full_payment' 				=> $data['Full_Payment'],
					'advance' 					=> $data['Advance'],
					'nett_amount' 				=> $data['Nett_Amount'],
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
					'neft_payment'=>$neft_payment
					);
					
			}

		$this->db->update('purchase_bill', $postData, "`p_b_id` = '{$data['id']}' ");
		
		Session::set('Success' ,'Successfully Changed');
		header('Location:'.URL.'Purchase');
		exit();
	}

	function Purchase_with_dis_Print($id){
		$purchase_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_B_ID',array(':P_B_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$purchase_data[0]['s_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$purchase_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$purchase_data[0]['for'].' ');
		
		ob_end_clean();
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		
		$stylesheet = '<style type="text/css">
		h1{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:verdana;
			font-weight:bold;
			color:#f6821f;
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
			border:0px solid #A84812;
		}
		
		td{
			border:0px solid #A84812;
			padding:3px;
		}

		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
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
		$html = '<table style="width:100%;">';
		
		$html .= '<tr>';
		$html .= '<td style="text-align:center;width:95%;font-size:22px;color:#F38C3A;font-weight:bold;">Purchase Bill </td>';
		$html .= '<td>Orignal</td>';
		$html .= '</tr>';
		
		$html .= '</table>';

		$html .= '<div id="right_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			
			$html .= '<td style="width:50%;">TIN No.: '.$company_details[0]['tin_number'].'</td>';
			$html .= '<td style="width:50%;text-align:right;">Phone : '.$company_details[0]['landline_number'].'</td>';
			
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">CST : '.$company_details[0]['cst_number'].'</td>';
			$html .= '<td style="width:50%;text-align:right;">Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2">'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			
			/*$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2">'.$company_details[0]['address2'].'</td>';
			$html .= '</tr>';*/

		$html .= '</table>';
		
		$html .= '</div>';

		$html .= '<div id="left_div" style="width:69.5%;">';
		
		$html .= '<br/><div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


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
			$html .= '<td colspan="4">';
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/><br/>';
			$html .= '</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td>TIN No :</td>';
			$html .= '<td>'.$tin_number.'</td>';
			$html .= '<td>Mobile No :</td>';
			$html .= '<td>'.$c_d_value['supplier_mobile'].'</td>';
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td>Department : </td>';
			$html .= '<td>'.$c_d_value['department_name'].'</td>';
			$html .= '<td>Email : </td>';
			$html .= '<td>'.$c_d_value['supplier_email'].'</td>';
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td>Supplier Invoice No : </td>';
			$html .= '<td>'.$purchase_data[0]['supplier_invoice_no'].'</td>';
			$html .= '<td>Invoice Date : </td>';
			$html .= '<td>'.$purchase_data[0]['invoice_date'].'</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<br/><div id="right_div" style="width:30%;margin-left:1.7%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;">Your Order No.</td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['your_order_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">L R / R R No. </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['l_r_r_r_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">Sent Through </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['sent_through'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">Packaging Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['packaging_charges'].'</td>';
		$html .= '</tr>';


		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">Despatch To </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['despatched_to'].'</td>';
		$html .= '</tr>';
		

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:0px;border-top:0px;">'.$purchase_data[0]['delivery_charges'].'</td>';
		$html .= '</tr>';

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';


		$html .= 'Payment Type : <b style="color:red;">'.$purchase_data[0]['payment'].'</b>';
		$html .= ' Customer Bill No : <b style="color:red;">'.$purchase_data[0]['bill_no'].'</b>';
		$html .= '<div style="width:100%;margin-top:1%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		if($purchase_data[0]['payment'] == 'CASH'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cash_amount'].'</td>';

			$html .= '<td style="width:50%;">Cash Given By Supplier :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cash_given_by_supplier'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash To Be Returned To Supplier :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cash_to_be_returned_to_supplier'].'</td>';
			
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($purchase_data[0]['payment'] == 'CREDIT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Credit Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['credit_amount'].'</td>';
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($purchase_data[0]['payment'] == 'CHEQUE'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Chq Date :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['chq_date'].'</td>';

			$html .= '<td style="width:50%;">Chq No :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['chq_no'].'</td>';

			$html .= '<td style="width:50%;">Bank :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['bank'].'</td>';

            

			$html .= '</tr>';


			$html .= '<tr>';

$html .= '<td style="width:50%;">Branch :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['branch'].'</td>';

			$html .= '<td style="width:50%;">Cheque Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cheque_amount'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';

		}else if($purchase_data[0]['payment'] == 'NEFT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['full_payment'].'</td>';

			$html .= '<td style="width:50%;">Bank :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['bank'].'</td>';

           

			$html .= '</tr>';


			$html .= '<tr>';

 $html .= '<td style="width:50%;">Branch :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['branch'].'</td>';
			
			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">UTI No :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['uti_no'].'</td>';
			
			$html .= '</tr>';
		}else if($purchase_data[0]['payment'] == 'RTGS'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['full_payment'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';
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
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price(INR)</td>';
		$html .= '<td style="border-right:1px solid #A84812;border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price(INR)</td>';
		
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-right:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;padding:5px;border-right:1px solid #A84812;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		$html .= '<td style="border-top:1px solid #A84812;border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:0px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price(INR)</td>';
		
		
		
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
					$I_value['with_dis']=$I_value['total']-(($I_value['total']*$I_value['dis'])/100);
					$I_value['dis_price']=($I_value['total']*$I_value['dis'])/100;
					if(is_numeric($I_value['with_dis']))
					{
$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['with_dis'],2).'/-</td>';
					}
					else
					{
						$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.$I_value['with_dis'].'/-</td>';
					}
					
				}
				if(is_numeric($I_value['dis_price']))
				{
				$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis_price'],2).'/-</td>';	
				}
				else
				{
					$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.$I_value['dis_price'].'/-</td>';	
				}
				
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
			
			if($purchase_data[0]['vat'] == '0'){
				$sales_tax = 'CST '.$purchase_data[0]['cst'].'%';
				$sales_tax_s = $purchase_data[0]['cst'];
			}else{
				$sales_tax = 'VAT '.$purchase_data[0]['vat'].'%';
				$sales_tax_s = $purchase_data[0]['vat'];
			}
			$all_get_vals = $p_f+$ed+$sum;
			$percentage_ = $sales_tax_s;
			$totle_sum_ = $all_get_vals;

			$new_width_ = ($percentage_ / 100) * $totle_sum_;
			$grand_total_ = $all_get_vals+$new_width_;
			
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td colspan="2" style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;text-align:right;">'.$sales_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($new_width_,2).'/-</td>';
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
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #A84812;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
			$html .= '<td style="text-align:right;border-bottom:1px solid #A84812;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:0px;border-right:1px solid #A84812;text-align:right;font-weight:bold;'.$border.'"></td>';
		
			$html .= '</tr>';

		$html .= '</table>';

		$html .= '<br/>';

		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style=" width:95%;border:1px solid #f6821f;text-align:center;padding:2%;height:10%;">'.$purchase_data[0]['remarks'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style=" width:95%;margin-left:3%;border:1px solid #f6821f;text-align:center;padding:2%;height:10%;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}

	public function Purchase_without_dis_Print($id){
		$purchase_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_B_ID',array(':P_B_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$purchase_data[0]['s_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$purchase_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$purchase_data[0]['for'].' ');
		
		ob_end_clean();
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		
		$stylesheet = '<style type="text/css">
		h1{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:verdana;
			font-weight:bold;
			color:#f6821f;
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
			border:0px solid #A84812;
		}
		
		td{
			border:0px solid #A84812;
			padding:3px;
		}

		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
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
		
		
		$html = '<table style="width:100%;">';
		
		$html .= '<tr>';
		$html .= '<td style="text-align:center;width:95%;font-size:22px;color:#F38C3A;font-weight:bold;">Purchase Bill </td>';
		$html .= '<td>Orignal</td>';
		$html .= '</tr>';
		
		$html .= '</table>';

		$html .= '<div id="right_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			
			$html .= '<td style="width:50%;">TIN No.: '.$company_details[0]['tin_number'].'</td>';
			$html .= '<td style="width:50%;text-align:right;">Phone : '.$company_details[0]['landline_number'].'</td>';
			
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">CST : '.$company_details[0]['cst_number'].'</td>';
			$html .= '<td style="width:50%;text-align:right;">Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2">'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			
/*			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2">'.$company_details[0]['address2'].'</td>';
			$html .= '</tr>';
*/
		$html .= '</table>';
		
		$html .= '</div>';

		$html .= '<div id="left_div" style="width:69.5%;">';
		
		$html .= '<br/><div style="width:100%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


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
			$html .= '<td colspan="4">';
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/><br/>';
			$html .= '</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td>TIN No :</td>';
			$html .= '<td>'.$tin_number.'</td>';
			$html .= '<td>Mobile No :</td>';
			$html .= '<td>'.$c_d_value['supplier_mobile'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td>Department : </td>';
			$html .= '<td>'.$c_d_value['department_name'].'</td>';
			$html .= '<td>Email : </td>';
			$html .= '<td>'.$c_d_value['supplier_email'].'</td>';
			$html .= '</tr>';


			$html .= '<tr>';
			$html .= '<td>Supplier Invoice No : </td>';
			$html .= '<td>'.$purchase_data[0]['supplier_invoice_no'].'</td>';
			$html .= '<td>Invoice Date : </td>';
			$html .= '<td>'.$purchase_data[0]['invoice_date'].'</td>';
			$html .= '</tr>';



			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<br/><div id="right_div" style="width:30%;margin-left:1.7%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;">Your Order No.</td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;">'.$purchase_data[0]['your_order_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">L R / R R No. </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['l_r_r_r_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">Sent Through </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['sent_through'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">Packaging Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['packaging_charges'].'</td>';
		$html .= '</tr>';


		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #A84812;border-top:0px;">Despatch To </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #A84812;border-top:0px;">'.$purchase_data[0]['despatched_to'].'</td>';
		$html .= '</tr>';
		

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:0px;border-top:0px;">'.$purchase_data[0]['delivery_charges'].'</td>';
		$html .= '</tr>';

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';


		$html .= 'Payment Type : <b style="color:red;">'.$purchase_data[0]['payment'].'</b>';
		$html .= ' Customer Bill No : <b style="color:red;">'.$purchase_data[0]['bill_no'].'</b>';
		$html .= '<div style="width:100%;margin-top:1%;border:1px solid #A84812;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		if($purchase_data[0]['payment'] == 'CASH'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cash_amount'].'</td>';

			$html .= '<td style="width:50%;">Cash Given By Supplier :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cash_given_by_supplier'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash To Be Returned To Supplier :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cash_to_be_returned_to_supplier'].'</td>';
			
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($purchase_data[0]['payment'] == 'CREDIT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Credit Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['credit_amount'].'</td>';
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($purchase_data[0]['payment'] == 'CHEQUE'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Chq Date :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['chq_date'].'</td>';

			$html .= '<td style="width:50%;">Chq No :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['chq_no'].'</td>';

			$html .= '<td style="width:50%;">Bank :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['bank'].'</td>';

           
			$html .= '</tr>';


			$html .= '<tr>';
 $html .= '<td style="width:50%;">Branch :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['branch'].'</td>';

			$html .= '<td style="width:50%;">Cheque Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['cheque_amount'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';

		}else if($purchase_data[0]['payment'] == 'NEFT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['full_payment'].'</td>';
         
		
			$html .= '<td style="width:50%;">Bank :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['bank'].'</td>';

           

			$html .= '</tr>';


			$html .= '<tr>';
 $html .= '<td style="width:50%;">Branch :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['branch'].'</td>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">UTI No :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['uti_no'].'</td>';

		
			$html .= '</tr>';
		}else if($purchase_data[0]['payment'] == 'RTGS'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['full_payment'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$purchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';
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
		$html .= '<td style="border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price(INR)</td>';
		$html .= '<td style="border-right:1px solid #A84812;border-top:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price(INR)</td>';

		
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
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['rate'],2).'/-</td>';
			$html .= '<td style="border-right:1px solid #A84812;border-bottom:1px solid #A84812;border-left:1px solid #A84812;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['total'],2).'/-</td>';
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
				$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($sum,2).'/-</td>';
				
			}else{
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.number_format($sum,2).'/-</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;padding:5px;font-weight:bold;">'.number_format($dis_price,2).'</td>';
				$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;text-align:right;font-weight:bold;">'.number_format($with_dis,2).'/-</td>';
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
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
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
					$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
					$html .= '</tr>';	
					$ed = $ed_new_width;
				}
			}


			$html .= '<tr>';	
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:0px;border-right:0px;"></td>';
			
			if($purchase_data[0]['vat'] == '0'){
				$sales_tax = 'CST '.$purchase_data[0]['cst'].'%';
				$sales_tax_s = $purchase_data[0]['cst'];
			}else{
				$sales_tax = 'VAT '.$purchase_data[0]['vat'].'%';
				$sales_tax_s = $purchase_data[0]['vat'];
			}
			$all_get_vals = $p_f+$ed+$sum;
			$percentage = $sales_tax_s;
			$totle_sum = $all_get_vals;

			$new_width = ($percentage / 100) * $totle_sum;
				
			$html .= '<td style="border-bottom:0px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold;">'.$sales_tax.'</td>';
			$html .= '<td style="border-bottom:0px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;">'.number_format($new_width,2).'/-</td>';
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
			$html .= '<td colspan="4" style="border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_total)).'</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-left:1px solid #A84812;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;'.$border.'">GRAND TOTAL</td>';
			$html .= '<td style="border-bottom:1px solid #A84812;border-right:1px solid #A84812;border-left:1px solid #A84812;text-align:right;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_total),2).'/-</td>';
			$html .= '</tr>';

		$html .= '</table>';
		$html .= '<br/>';
		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style=" width:95%;border:1px solid #f6821f;text-align:center;padding:2%;height:10%;">'.$purchase_data[0]['remarks'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style=" width:95%;margin-left:3%;border:1px solid #f6821f;text-align:center;padding:2%;height:10%;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}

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

       function Purchase_Delete($id){
       	$postData = array('dalate_'=>'1');
       	$this->db->update('purchase_bill', $postData, "`p_b_id` = '{$id}' ");
		
		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Purchase');
		exit();
	}
// /END //
}