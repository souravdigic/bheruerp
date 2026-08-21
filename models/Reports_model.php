<?php

class Reports_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}




	public function get_purchase_bill($data)
	{
		$data['for_']=$data['for'];
ini_set('max_execution_time','20000');
      

//$xlsxUrl=$this->Download_Excel_B2B_Report($data);
$todate=date('d-m-Y');
    $xlsxUrl="files/GstSalesTax/PurchaseB2BReports_".$todate.".xlsx";
          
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
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>1846 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>1846 and type!='old'  and `date_` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for']."'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
      //  echo count($invoices);echo "<br/>";
        //print_r($invoices);exit;
        $ccm=2;
        $total_invoice_value=$total_taxable_value=0;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->purchase_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['s_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
      $date_time__ = explode('-', $date_time_[0]);
              
              if(strtoupper($value['payment'])=='CHEQUE')
              {
               $amount_given=$value['cheque_amount'];
              }
              else if(strtoupper($value['payment'])=='CREDIT')
              {
               $amount_given=0;
              }
               else if(strtoupper($value['payment'])=='ADVANCE')
              {
               $amount_given=0;
              }
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              

              $balance_amount=$invoice_data_get_['grand_total']-$amount_given;
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"p_b_id":"'.$value['p_b_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_in":"'.$company_name['gst_number'].'", ';

     

      $json .= '"ecommerce_gst_in":"", ';
      
      $json .= '"cess_amount":"", ';
      
      $json .= '"reverse_charge":"", ';
      
      $json .= '"purchase_type":"", ';
    
      $json .= '"state":"'.$company_name['state'].'", ';

      
      $json .= '"date_":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';
      
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"purchase_no":"'.$value['supplier_invoice_no'].'", ';
  
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
       
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
        
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
        
      }
      $json.='"invoice_value":"'.round($invoice_data_get_['grand_total']).'",';

      $total_invoice_value=$total_invoice_value+round($invoice_data_get_['grand_total']);

      

      $json.='"rate":"'.$this->invoice_rate_get($value['rand_code']).'",';
      
      
      $json.='"taxable_value":"'.round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']).'",';

      $total_taxable_value=$total_taxable_value+round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']);

     ;
      $json.='"xlsxUrl":""';
      $json.='}';
      $ccm++;

        }
       

        $json.=']';
        ob_clean();
        echo $json;

		
	}



	function purchase_data_get_gst($value)
  {
    $add_items_manage = $this->db->select('SELECT gross,iamount,camount,samount FROM add_items_manage WHERE rad_code = "'.$value.'" ');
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


  	public function company_name_get($id){
		$value = array();
		$qt_data = $this->db->select('SELECT company_name,gst_number,state FROM supplier_add WHERE s_a_id = :S_D_Id',array(':S_D_Id'=>$id));
		if(!empty($qt_data[0]['company_name'])){
			$value['company_name'] = $qt_data[0]['company_name'];
			$value['gst_number'] = $qt_data[0]['gst_number'];
				$value['state'] = $qt_data[0]['state'];
		}else{
			$value['company_name'] = 'N/A';
			$value['gst_number'] = 'N/A';
				$value['state'] = 'N/A';
		}
		return $value;
	}

	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}

	function invoice_rate_get($value)
  {
    $add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$value.'" ');
    $rate=0;
    if($add_items_manage[0]['irate']>0)
    {
          $rate=$add_items_manage[0]['irate'];
    }
    else if($add_items_manage[0]['crate']>0)
    {
          $rate=$add_items_manage[0]['crate'];
    }
    else if($add_items_manage[0]['srate']>0)
    {
          $rate=$add_items_manage[0]['srate'];
    }
        return $rate;

  }



}
	
