<?php  

class Sales_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function get_max_invoice_number_by_company($id)
	{
		$max=$this->Invoice_Max_Valus($id);
		$max=$max+1;
	echo $max;
	}

		function data_display_total_consolidated_repo($data)
	{

		include 'Classes/PHPExcel.php';
		include 'Classes/PHPExcel/Writer/Excel2007.php';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$count = 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PartyName');
    	$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PartyTin');
    	$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Bill No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'sales value');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'tax rate');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'tax amount');
    	$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'total value');
    	$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'for');
    	



		ini_set('max_execution_time',3000);
		$json = '[';
		$first = true;
	
$date_one = explode('-', $data['From']);
		$date_two = explode('-', $data['To']);
		$date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
		$date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];

$subval=$data['SubVal'];
//$xlsxUrl = $this->Download_Excel_Total_Month_Repo($data);
		$todate=date("d-m-Y");
$xlsxUrl="files/SalesTax/consolidatedReport_".$todate.".xlsx";
		
$quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
		

		
		
		$cst_count_ = 0;
		$vat_count_ = 0;
		$total_amount_ = 0;
		$vat_count_all = 0;
		$ccm=2;

		$total_sales_value=$total_tax_amount=$total_total_value=0;
		foreach ($quotation_save as $key => $value) {
              

			$invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
			
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_and_time'];
			$date_time_ = explode('_', $date_time_);
			$date_time__=explode('-', $date_time_[0]);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
			$json .= '"partyname":"'.$company_name['company_name'].'", ';

			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $company_name['company_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['tin_number']);

			$json .= '"partytin":"'.$company_name['tin_number'].'", ';
			$json .= '"date_":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';

			$objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0]);


			//$json .= '"time_":"'.$date_time_[1].'", ';
			//$json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
			$json .= '"xlsxUrl":"'.$xlsxUrl.'",';
$json .= '"bill_no":"'.$value['num_form'].'",';
$objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $value['num_form']);
			if($_for_get == 'DELTON PNEUMATICS'){
				$json .= '"for_":"DP", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, "DP");	
			}else if($_for_get == 'Delton Air Control'){
				$json .= '"for_":"DAC", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, "DAC");	
			}
			else
			{
				$json .= '"for_":"DAS", ';
				$objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, "DAS");	
			}
$json .= '"sales_value":"'.$invoice_data_get_.'", ';
$total_sales_value=$total_sales_value+$invoice_data_get_;
$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $invoice_data_get_);
		$invoice_data_get_c=0;
		
				
				 if($value['cst']>0){
					$tax_val = $value['cst'];				
					$invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
					
					$json .= '"tax_rate":"'.$tax_val.'", ';
					$json .= '"tax_amount":"'.$invoice_data_get_c.'", ';
					$total_tax_amount=$total_tax_amount+$invoice_data_get_c;
$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $tax_val);
$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $invoice_data_get_c);


				}

				else if($value['sales_tax']>0){
					$tax_val = $value['sales_tax'];				
					$invoice_data_get_c = ($value['sales_tax'] / 100) * $invoice_data_get_;
					
					$json .= '"tax_rate":"'.$tax_val.' ", ';
					$json .= '"tax_amount":"'.$invoice_data_get_c.' ", ';
					$total_tax_amount=$total_tax_amount+$invoice_data_get_c;
					$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $tax_val);
$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $invoice_data_get_c);
				}
				else{
					$json .= '"tax_rate":" 0 ", ';
					$json .= '"tax_amount":" 0 ", ';
					$total_tax_amount=$total_tax_amount;
					$objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, 0);
$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, 0);
				}	
				
				$json .= '"total_value":" '.round(($invoice_data_get_+$invoice_data_get_c),2).' "}';

				$total_total_value=$total_total_value+($invoice_data_get_+$invoice_data_get_c);
				
$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, round(($invoice_data_get_+$invoice_data_get_c),2));
			
				
			$ccm++;	

			
			}
$ccm++;
				$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, 'TOTAL');
    	
    	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $total_sales_value);
    	
    	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $total_tax_amount);
    	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $total_total_value);
    	
			
		
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save("files/SalesTax/consolidatedReport_".$todate.".xlsx");
		$json .= ']';

		ob_clean();
		echo $json;

	}

	function invoice_to_dc($id)
   {
	$invoice=$this->db->select('SELECT * FROM save_invoice_bill_business_terms where s_i_b_b_t_id='.$id.'');
	$invoice_rade_code=$invoice[0]['rand_code'];

	$invoice_c_d_id=$invoice[0]['c_d_id'];

	$invoice_date_and_time=$invoice[0]['date_and_time'];

	$invoice_date_dis=$invoice[0]['date_dis'];

	$items=$this->db->select('SELECT * from add_items_manage where rad_code='.$invoice_rade_code.'');
$customer=$this->db->select('SELECT * from customer_details where c_d_id='.$invoice_c_d_id.'');
$customer_code=$customer[0]['customer_code'];
	$mails=$this->db->select('SELECT * from customer_multiple_emails where customer_code='.$customer_code.' ');
$dc_rad=rand(0,91020999);


/*print_r($invoice);
echo "<br>";echo "<br>";echo "<br>";echo "<br>";
print_r($items);
echo "<br>";echo "<br>";echo "<br>";echo "<br>";
print_r($mails);


echo "<br>";echo "<br>";echo "<br>";echo "<br>";
echo $dc_rad;exit;*/

$dc_add=array();

$dc_add['date_']=$invoice_date_and_time;
$dc_add['rdate_']=$invoice_date_dis;
$dc_add['rdatetime']=str_replace("_"," ",$invoice_date_dis);
$dc_add['customer_id']=$invoice_c_d_id;
$dc_add['made_by']=Session::get('Email');
$dc_add['rad_code']=$dc_rad;
$dc_add['for']=$invoice[0]['for'];

$this->db->insert('dc',$dc_add);
$dc_id=$this->db->lastInsertId();

foreach($items as $item)
{
	$dc_items=array();
$dc_items['item_name']=$item['item_name'];
$dc_items['item_desc']=$item['description'];
$dc_items['qty']=$item['qty'];
$dc_items['rad_code']=$dc_rad;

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
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="13"  AND  emp_id='.$emp_id.'');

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
		$count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rad_code = "'.$data['rad_code'].'" ');
		
		if(count($count_val) == 0){
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$data['item_id'],
					'item_name'		=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'			=>$data['total'],
					'rad_code'		=>$data['rad_code'],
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
					'rad_code'		=>$data['rad_code']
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
		$data = $this->db->select('SELECT * FROM `save_invoice_bill_business_terms` WHERE `ond_or_new` = "New" ');
		foreach ($data as $value) {
			//echo $value['s_i_b_b_t_id'].' :- '.$value['ond_or_new'].' :- '.$value['num_form'].'<br/>';
			$postData = array(
						'invoice_number'=>$value['num_form'],
						'ond_or_new' => 'Old No :-'.$value['num_form']
						);
			$this->db->update('save_invoice_bill_business_terms', $postData, "`s_i_b_b_t_id` = '{$value['s_i_b_b_t_id']}' ");

		}
	}

	function invice_get_data_all($Name_Mobile,$Invoice_No){
		
		if($Name_Mobile == ''){
			$data = array();
			$Query = 'SELECT * FROM save_invoice_bill_business_terms WHERE (invoice_number = '.$Invoice_No.' OR num_form = '.$Invoice_No.') AND tax_type!="1" ';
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
					$json .= '{ 
						"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'" , 
						"company_name":"'.$company_name['company_name'].'" , 
						"date_":"'.$date_time_[0].'" , 
						"time_":"'.$date_time_[1].'" , 
						"for_":"'.$_for_get_.'" , 
						"rand_code":"'.$value['rand_code'].'" , 
						"made_it":"'.$value['made_it'].'" ,
						"invoice_number":"'.$value['num_form'].'",
						"old_or_new":"'.$value['ond_or_new'].'",
						"on_or_off":"'.$value['on_or_off'].'",
		                "delete_":"'.$value['dalate_'].'",
		                "payment_status":"'.$value['payment_status'].'",
						"on_off_code":"'.$value['on_off_code'].'"
					} ';
				}

				$json .= ']';
			
			echo $json;
		}elseif($Invoice_No == ''){
			$data = array();
			$QueryS = "SELECT c_d_id,company_name FROM customer_details WHERE (company_name LIKE '%".$Name_Mobile."%') ";
			
			$sth1 = $this->db->prepare($QueryS);
			$sth1->execute();
			$data_cum = $sth1->fetchAll();
			
			foreach ($data_cum as $value) {
				$Query = "SELECT * FROM save_invoice_bill_business_terms WHERE c_d_id = '".$value['c_d_id']."' AND tax_type!='1'";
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
					$json .= '{ 
						"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'" , 
						"company_name":"'.$company_name['company_name'].'" , 
						"date_":"'.$date_time_[0].'" , 
						"time_":"'.$date_time_[1].'" , 
						"for_":"'.$_for_get_.'" , 
						"rand_code":"'.$value['rand_code'].'" , 
						"made_it":"'.$value['made_it'].'" ,
						"invoice_number":"'.$value['num_form'].'",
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
	

	public function Invoice_Select($id){
		$data_valus = array();
		$save_invoice_bill_business_terms_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));
		$add_items_manage_data = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = :Rand_Code',array(':Rand_Code'=>$save_invoice_bill_business_terms_data[0]['rand_code']));
		$customer_details_data = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = :C_D_ID',array(':C_D_ID'=>$save_invoice_bill_business_terms_data[0]['c_d_id']));
		$Cuntry_Data = $this->db->select('SELECT * FROM country WHERE country_id = :Country_ID',array(':Country_ID'=>$customer_details_data[0]['country']));
		$Company_Details_Data = $this->db->select('SELECT * FROM company_details ');
		
		$data_valus['save_invoice_bill_business_terms_data'] = $save_invoice_bill_business_terms_data;
		$data_valus['add_items_manage_data'] = $add_items_manage_data; 
		$data_valus['customer_details_data'] = $customer_details_data;
		$data_valus['Company_Details_Data'] = $Company_Details_Data;
		$data_valus['Cuntry_Data'] = $Cuntry_Data[0]['country_name'];

		return $data_valus;
	}

	public function Invoice_Details(){

		$Query = "SELECT * FROM save_invoice_bill_business_terms where tax_type!='1' ORDER BY s_i_b_b_t_id DESC";
		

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
			$json .= '{ 
				"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"date_":"'.$date_time_[0].'" , 
				"time_":"'.$date_time_[1].'" , 
				"for_":"'.$_for_get_.'" , 
				"rand_code":"'.$value['rand_code'].'" , 
				"made_it":"'.$value['made_it'].'" ,
				"invoice_number":"'.$value['num_form'].'",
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

	public function Invoice_Update($data){
		$Bill_Date = explode('-', $data['Bill_Date']);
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
				'invoice_number' 			=> 	$data['Bill_Number'],
				'c_d_id' 					=> 	$data['c_d_id'],
				'date_'						=>  $date_,
				'date_and_time'				=>  $o_t_d,
				'date_dis'					=>  $data['Bill_Date'],
				'sales_tax' 				=> 	$data['Sales_Tax'],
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
            'deposited_bank'=>$deposited_bank	

		);
        //print_r($postData);exit;     
		$this->db->update('save_invoice_bill_business_terms', $postData, "`s_i_b_b_t_id` = '{$data['id_']}' ");
		
		Session::set('Success' ,'Successfully Changed');
		header('Location:'.URL.'Sales');
		exit();
	}

	public function Invoice_Delete($id){
		$id_ = explode('---', $id);
		$sql = "UPDATE save_invoice_bill_business_terms SET dalate_ = '1' WHERE s_i_b_b_t_id = '".$id_[1]."' AND rand_code = '".$id_[0]."' ";
		$sth = $this->db->prepare($sql);
		$sth->execute();
		
		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'Sales');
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

	public function Invoice_with_dis_Print($id){
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$invoice_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for'].' ');
		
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
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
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
			$html .= '<td style="width:100%;text-align:center;" colspan="2">GST No : '.$company_details[0]['gst_number'].'</td>';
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
			$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:50%;">Party TIN : '.$tin_number.$cst_number_.' &nbsp; &nbsp; &nbsp;&nbsp; Party GST No : '.$c_d_value['gst_number'].'</h4>';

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
		if($invoice_data[0]['payment_type']=="Advance")
		{
			
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Advance Payment Type </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['advance_payment_type'].'</td>';
	$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;"></td>';

		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;"></td>';
		$html .= '</tr>';
		}
		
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
			$cheque_amount=$this->Invoice_with_dis_Print_return($id);
			//$cheque_amount=0;
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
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
		elseif($payment_type=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Bank name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['branch'].'</td>';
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
		elseif($apt=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Bank name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['branch'].'</td>';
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
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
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

		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}



	public function Invoice_without_dis_Print($id){
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$invoice_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for'].' ');
	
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
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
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
			$html .= '<td style="width:100%;text-align:center;" colspan="2">GST Number : '.$company_details[0]['gst_number'].'</td>';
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
			$html .= '<h4 style="text-align:right;display:inline-block;">Party TIN : '.$tin_number.' &nbsp; &nbsp; &nbsp; &nbsp; Party GST No : '.$c_d_value['gst_number'].'</h4>';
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
		if($invoice_data[0]['payment_type']=="Advance")
		{
			
			$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Advance Payment Type </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['advance_payment_type'].'</td>';
	$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;"></td>';

		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;"></td>';
		$html .= '</tr>';
		}
		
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
			$cheque_amount=$this->Invoice_without_dis_Print_return($id);
			//$cheque_amount=0;
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">cheque_number </td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['cheque_number'].'</td>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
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
		elseif($payment_type=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Bank name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['branch'].'</td>';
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
			elseif($apt=="NEFT")
		{
			
		$html .= '<tr>';
		$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #A84812;">Bank name</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #A84812;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">branch</td>';
		$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['branch'].'</td>';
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
			$html .= '<td colspan="4" style="border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;font-weight:bold; text-transform: uppercase;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_total)).'</td>';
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

		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}


/*----------------------return------------------------------------------*/
public function Invoice_with_dis_Print_return($id){
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$invoice_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for'].' ');
		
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
			$html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #A84812;font-size:10px;border-left:1px solid #A84812;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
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

	return number_format(round($grand_tol),2);
	}



	public function Invoice_without_dis_Print_return($id){
		$invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$invoice_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$invoice_data[0]['for'].' ');
	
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
		//$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</