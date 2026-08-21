<?php 
class Pending_payment_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}
	public function company_name_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT city,company_name,tin_number FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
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
	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}
	function download_excel($data)
	{
		$Tax_Type = $data['Tax_Type'];
		$For_ = $data['For_'];
		$SubVal=$data['SubVal'];
		$date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);
$invoice_data_get_chack_=0;
		if($data['from']!='' && $data['to']!='')
		{
			$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		}


		
		$json = '[';
		$first = true;
		$sql=' AND (`cst`="0" or `cst`="") AND  (`gst`="0" or `gst`="") AND (`sales_tax`="0" or `sales_tax`="")';
if($data['from']!='' && $data['to']!='')
{

	if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 AND `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1"');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0 '.$sql);
		}
		elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0 AND `cst`!="" AND `cst`!="0" AND `cst`="'.$SubVal.'" ');
		}
		elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0  AND `sales_tax`!="" AND `sales_tax`!="0" AND `sales_tax`="'.$SubVal.'"');
		}

}
else
{
	if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE  `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0 AND `c_d_id` = "'.$data['C_ID'].'" ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE  `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 '.$sql);
		}
		elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE   `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 AND `cst`!="" AND `cst`!="0" AND `cst`="'.$SubVal.'" ');
		}
		elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0  AND `sales_tax`!="" AND `sales_tax`!="0" AND `sales_tax`="'.$SubVal.'"');
		}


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
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Company Name');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Tin No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Invoice No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Tax Type');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Tax');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Tax Amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Payment Type');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Cheque No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Total Amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Amount paid');
    	$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Pending Amount');
    	$ccm=1;
		foreach ($quotation_save as $key => $value) {
$ccm++;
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
				$tax_type='cst';
			}

			if($value['sales_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
				$tax_type='vat';
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			$amount_paid=0;
			//if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){
				if(1){

					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
							//$amount_paid=round($invoice_data_get_chack_,2);
							$amount_paid=0;
						
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
							$amount_paid=round($value['cheque_amount'],2);
						}
					}
                    elseif($value['payment_type'] == 'Advance'){
						if($value['amount_advance'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['amount_advance'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['amount_advance'];
							$amount_paid=round($value['amount_advance'],2);
						}
					}

					else{
						$p_amt_ind = 0;
						$p_amt += $invoice_data_get_chack_;
						$amount_paid=round($invoice_data_get_chack_,2);
					}

					/*$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
					$json .= '"company_name":"'.$company_name['company_name'].'", ';
					$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
					$json .= '"tax_type":"'.$tax_type.'", ';
					$json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					$json .= '"credit_date":"'.$value['credit_date'].'", ';
					$json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
					$json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
					$json .= '"cheque_info":"'.$value['cheque_info'].'", ';
					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					if($_for_get == 'DELTON PNEUMATICS'){
						$json .= '"for_":"DP", ';
					}else if($_for_get == 'Delton Air Control'){
						$json .= '"for_":"DAC", ';
					}

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';*/
$tax_val_=0;
$total_tax_val_=0;
$tax_val='';
											
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
						$total_tax_val_=round($invoice_data_get_c,2);
					}

					if($value['sales_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['sales_tax'];				
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_chack_;
						$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
						$total_tax_val_=round($invoice_data_get_v,2);
					}	
					/*$json .= '"amount_paid":"Rs. '.$amount_paid.' /-", ';
					$json .= '"amount_":"Rs. '.round($invoice_data_get_chack_,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['sales_tax'].' %", ';
					$json .= '"total_tax":"'.$total_tax_val_.' ", ';
					$json .= '"tax":"'.$tax_val.' %", ';*/
					$total_amount_ += $invoice_data_get_chack_;

					$vat_count_all += $invoice_data_get_chack_;

					/*$json .= '"invoice_number":"'.$value['num_form'].'", ';
					
					$json .= '"vat_count_":"Rs. '.number_format($vat_count_,2).'/-", ';
					$json .= '"cst_count_":"Rs. '.number_format($cst_count_,2).'/-", ';
					$json .= '"p_t_amt":"Rs. '.number_format($p_amt,2).'/-", ';
					$json .= '"t_chk_amt":"Rs. '.number_format($t_chk_amt,2).'/-", ';
					$json .= '"t_adv_amt":"Rs. '.number_format($t_adv_amt,2).'/-", ';
					$json .= '"total_amount_val":"Rs. '.number_format($vat_count_all,2).'/-"}';*/
					$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $company_name['company_name']);
					$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['tin_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $date_time_[0]);
					$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $value['num_form']);
					$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $data['Tax_Type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $tax_val);
					$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $total_tax_val_);
					$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $value['payment_type']);
					$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, $value['cheque_number']);
					$objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, round($invoice_data_get_chack_,2));
					$objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm, $amount_paid);
					$objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm, round($p_amt_ind,2));
			}


		}


		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/SalesTax/SalesTax_customer_".date("d-m-Y").".xlsx");
		return "files/SalesTax/SalesTax_customer_".date("d-m-Y").".xlsx";
	}
function payment_pending_data_display_total_month_repo($data){

		$Tax_Type = $data['Tax_Type'];
		$For_ = $data['For_'];
		$SubVal=$data['SubVal'];
		//$y = date('Y'); 
		/*$y = $data['Select_Year'];
		$m = date($data['Select_Month']);
		$d = date('01'); 
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
		$date_one_ = $y.'-'.$m.'-'.$d;
		$date_two_ = $y.'-'.$m.'-'.$daysInMonth;*/
		$date_one = explode('-', $data['from']);
		$date_two = explode('-', $data['to']);
		$invoice_data_get_chack_=0;

		if($data['from']!='' && $data['to']!='')
		{
			$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
		}


		
		$json = '[';
		$first = true;
		$sql=' AND (`cst`="0" or `cst`="") AND  (`gst`="0" or `gst`="") AND (`sales_tax`="0" or `sales_tax`="")';
if($data['from']!='' && $data['to']!='')
{

	if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 AND `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1"');


		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0 '.$sql);
		}
		elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0 AND `cst`!="" AND `cst`!="0" AND `cst`="'.$SubVal.'" ');
		}
		elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'"  AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0  AND `sales_tax`!="" AND `sales_tax`!="0" AND `sales_tax`="'.$SubVal.'"');
		}

}
else
{
	if($data['Tax_Type'] == 'Total_Amount'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE  `for` = "'.$data['For_'].'" AND tax_type!="1" AND `dalate_` = 0 AND `c_d_id` = "'.$data['C_ID'].'" ');
		}elseif($data['Tax_Type'] == 'NilTax'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE  `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 '.$sql);
		}
		elseif($data['Tax_Type'] == 'CST'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE   `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 AND `cst`!="" AND `cst`!="0" AND `cst`="'.$SubVal.'" ');
		}
		elseif($data['Tax_Type'] == 'VAT'){
			$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE `c_d_id` = "'.$data['C_ID'].'" AND tax_type!="1" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0  AND `sales_tax`!="" AND `sales_tax`!="0" AND `sales_tax`="'.$SubVal.'"');
		}


}
		

		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$p_amt = 0;
		$t_adv_amt = 0;
		$t_chk_amt = 0;
		$link=$this->download_excel($data);
	//$link='';
		foreach ($quotation_save as $key => $value) {

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			$invoice_data_get_chack_ = 0;
				$tax_type='';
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
				$tax_type='cst';
			}

			if($value['sales_tax'] == 0){
				$vat_ehack_ma = '0';
			}else{
				$vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_;
				$tpcv = round($vat_ehack_ma,2);
				$invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
				$invoice_data_get_chack_ = round($invoice_data_get_chack);
				$tax_type='vat';
			}	
			$cheque_amount_main = round($value['cheque_amount']);
			$credit_advance_amount_ = round($value['credit_advance_amount']);
			$amount_paid=0;
			//if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){
                 
                 if(1){
					if (!$first) { $json .=  ','; } else { $first = false; }

					if($value['payment_type'] == 'credit'){
						if($value['credit_advance_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
							$p_amt += $p_amt_ind;
							$t_adv_amt += $value['credit_advance_amount'];
							//$amount_paid=round($invoice_data_get_chack_,2);
							$amount_paid=0;
						
						}
					}elseif($value['payment_type'] == 'cheque'){
						if($value['cheque_amount'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							
							$value['cheque_amount']=round(floatval(str_replace(',', '', $value['cheque_amount'])),2);

							$p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['cheque_amount'];
							
							$amount_paid=round($value['cheque_amount'],2);
						}
					}
                    elseif($value['payment_type'] == 'Advance'){
						if($value['amount_advance'] == ''){
							$p_amt_ind = $invoice_data_get_chack_-'0';
						}else{
							$p_amt_ind = $invoice_data_get_chack_-$value['amount_advance'];
							$p_amt += $p_amt_ind;
							$t_chk_amt += $value['amount_advance'];
							$amount_paid=round($value['amount_advance'],2);
						}
					}

					else{
						$p_amt_ind = 0;
						$p_amt += $invoice_data_get_chack_;
						$amount_paid=round($invoice_data_get_chack_,2);
					}

					$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
					$json .= '"xlsxUrl":"'.$link.'",';
					$json .= '"company_name":"'.$company_name['company_name'].'", ';
					$json .= '"tin_number":"'.$company_name['tin_number'].'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
					$json .= '"tax_type":"'.$tax_type.'", ';
					$json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';
                    $json .= '"p_amt_ind_":"'.round($p_amt_ind,2).'", ';
					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					$json .= '"credit_date":"'.$value['credit_date'].'", ';
					$json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
					$json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
					$json .= '"cheque_info":"'.$value['cheque_number'].'", ';
					$json .= '"payment_type":"'.$value['payment_type'].'", ';
					if($_for_get == 'DELTON PNEUMATICS'){
						$json .= '"for_":"DP", ';
					}else if($_for_get == 'Delton Air Control'){
						$json .= '"for_":"DAC", ';
					}

					$json .= '"Code":"'.$value['rand_code'].'", ';
					$json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';
$tax_val_=0;
$total_tax_val_=0;
$tax_val='';
											
					if($value['cst'] == 0){
						$json .= '"cst_tax":"0", ';
					}else{
						$tax_val = $value['cst'];				
						$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
						$cst_count_ += round($invoice_data_get_c,2);
						$json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
						$total_tax_val_=round($invoice_data_get_c,2);
					}

					if($value['sales_tax'] == 0){
						$json .= '"vat_tax":"0", ';
					}else{
						$tax_val = $value['sales_tax'];				
						$invoice_data_get_v = ($value['sales_tax'] / 100) * $invoice_data_get_chack_;
						$vat_count_ += round($invoice_data_get_v, 2);
						$json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
						$total_tax_val_=round($invoice_data_get_v,2);
					}	
					$json .= '"amount_paid":"Rs. '.$amount_paid.' /-", ';
					$json .= '"amount_":"Rs. '.round($invoice_data_get_chack_,2).' /-", ';
					$json .= '"cst_":"'.$value['cst'].' %", ';
					$json .= '"vat_":"'.$value['sales_tax'].' %", ';
					$json .= '"total_tax":"'.$total_tax_val_.' ", ';
					$json .= '"tax":"'.$tax_val.' %", ';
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
?>