<?php

class GstPurchase_Model extends Model {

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
  function purchase_data_get($value)
  {
    $add_items_manage = $this->db->select('SELECT total,dis,with_dis,rad_code FROM add_items_manage WHERE rad_code = "'.$value.'" ');
    $total    = 0;
    $with_dis   = 0;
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
   function get_purchase_data_get_gst($value)
  {
    $res=$this->db->select('select * from total_purchase where rad_code="'.$value.'"');
    if(count($res)>0)
    {
   $sum['sum']=$res[0]['gross'];
    $sum['sum_iamount']=$res[0]['iamount'];
    $sum['sum_samount']=$res[0]['samount'];
    $sum['sum_camount']=$res[0]['camount'];;
    $sum['grand_total']=$res[0]['gross']+$res[0]['iamount']+$res[0]['camount']+$res[0]['samount'];
    return $sum;
    }
 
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

    public function get_combined_repo($data)
  {
ini_set('max_execution_time','20000');
$current_date=date("d-m-Y");
    $xlsxUrl="files/GstSalesTax/VatGstReportPurchase_".$current_date.".xlsx";
          $payment_type=$data['payment_type'];
          $tax_type=$data['tax_type'];

    $for=$data['for_'];

    $date_one = explode('-', $data['from']);
    $date_two = explode('-', $data['to']);

    if($data['from']!='' && $data['to']!='')
    {
      $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    }


  
   //$sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `date_` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";
    $sql = "SELECT * FROM `purchase_bill` WHERE   (p_b_id>0 or vat!='0') and ( `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."')";

      
     // echo $sql;exit;

  include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
      $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Sl No');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Bill Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Vou No');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Bill No');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Party Name');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Gst No');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Gst%');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Gst Amt');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'CGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'SGST');
       $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'IGST');
       $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'VAT%');
       $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Vat Amt');
       $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Amount Before Tax');
       $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Amount After Tax');

        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        $clm=2;
        $grand_total_amount=$grand_gross_amount=$grand_igst=$grand_cgst=$grand_sgst= $grand_amount_before_tax= $grand_amount_after_tax=$grand_gst_amount=0;
        foreach($invoices as $key=>$value)
        {
         
$value['payment_type']=$value['payment'];
          if( ($data['payment_type']=='IMPS' && strtoupper($value['payment_type'])=='IMPS') || ($data['payment_type']=='CHEQUE' && strtoupper($value['payment_type'])=='CHEQUE') || ($data['payment_type']=='CASH' && strtoupper($value['payment_type'])=='CASH')  || ($data['payment_type']=='CREDIT' && strtoupper($value['payment_type'])=='CREDIT') || ($data['payment_type']=='ADVANCE' && strtoupper($value['payment_type'])=='ADVANCE') || ($data['payment_type']=='CREDITCARD' && strtoupper($value['payment_type'])=='CREDITCARD') || ($data['payment_type']=='DEBITCARD' && strtoupper($value['payment_type'])=='DEBITCARD') || ($data['payment_type']=='NEFT' && strtoupper($value['payment_type'])=='NEFT') || ($data['payment_type']=='RTGS' && strtoupper($value['payment_type'])=='RTGS') || ($data['payment_type']=='ALL' ) )
          {

          
          $invoice_data_get_ = $this->get_purchase_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['s_d_id']);
      $_for_get = $this->_for_get($value['for']);
    /*  $date_time_ = str_replace('_',' ',$value['date_time']);
    
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );
     $date_time_ = explode(' ', $date_time_);
      $date_time__ = explode('-', $date_time_[0]);
$yrdata= strtotime($date_time_[0]);
    $date_here= date('d-M-Y', $yrdata);  */
              
              if(strtoupper($value['payment_type'])=='CHEQUE')
              {
               $amount_given=$value['cheque_amount'];
              }
              else if(strtoupper($value['payment_type'])=='CREDIT')
              {
               $amount_given=0;
              }
               else if(strtoupper($value['payment_type'])=='ADVANCE')
              {
               $amount_given=$value['amount_advance'];
              }
              else if(strtoupper($value['payment_type'])=='IMPS')
              {
               $amount_given=$value['imps_amount'];
              }
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              
              $amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($invoice_data_get_['grand_total']),2)-round($amount_given,2));

if( ($data['tax_type']=='IGST' && $invoice_data_get_['sum_iamount']>0) || ($data['tax_type']=='CGST-SGST' && $invoice_data_get_['sum_iamount']<=0) || ($data['tax_type']=='ALL') )
{

  $vat_percantage=0;
  $vat_amount=0;

$in=$value['supplier_invoice_no'];
//$in=$value['']
            $yrdata= strtotime($date_time_[0]);
    $date_here= date('d-M-Y', $yrdata);   
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
         $json .= '"party_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_no":"'.$company_name['gst_number'].'", ';
      $json .= '"bill_date":"'.$value['invoice_date'].'", ';
     // $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"bill_no":"'.$in.'", ';

      if($value['p_b_id']>0)
      {

      
    $gst_total=$invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount'];
    $sum=$invoice_data_get_['sum'];
    if($sum>0)
    {
 $gst_percentage=($gst_total/$sum)*100;
    }
    else
    {
      $gst_percentage=0;
    }
   
  }
  else
  {
    $sum=$this->purchase_data_get($value['rand_code']);
      $vat_percantage=$value['vat'];
  $vat_amount=($sum*$vat_percantage)/100;
    $gst_total='';
    $gst_percentage='';
  }
      $amount_before_tax=$sum;
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'DP');
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'DAC');
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'DAS');
      }
      if($value['p_b_id']>0)
      {
        $amount_after_tax=$invoice_data_get_['sum']+$invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']+$vat_amount;
      $gst_amount=round( ($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']),2);

      }
      else
      {
        $amount_after_tax=$sum+$vat_amount;
        $gst_amount=0;
      }
      
      $json.='"gst_amount":"'.$gst_amount.'",';
      $json.='"gst_percentage":"'.$gst_percentage.'",';
       $json.='"vat_percentage":"'.$vat_percantage.'",';
      //$json.='"total_amount":"'.round($invoice_data_get_['grand_total'],2).'",';
      $json.='"igst":"'.round($invoice_data_get_['sum_iamount'],2).'",';
      $json.='"cgst":"'.round($invoice_data_get_['sum_camount'],2).'",';
      $json.='"sgst":"'.round($invoice_data_get_['sum_samount'],2).'",';

      $json.='"amount_before_tax":"'.round($sum,2).'",';

      $json.='"amount_after_tax":"'.round($amount_after_tax,2).'",';
      $json.='"vat_amount":"'.$vat_amount.'",';
       $json.='"type":"'.$value['type'].'",';
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';

$grand_igst=$grand_igst+$invoice_data_get_['sum_iamount'];
$grand_cgst=$grand_cgst+$invoice_data_get_['sum_camount'];
$grand_sgst=$grand_sgst+$invoice_data_get_['sum_samount'];

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$clm, ($clm-1));
       $objPHPExcel->getActiveSheet()->SetCellValue('B'.$clm, $value['invoice_date']);

      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$clm, '');

      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$clm, $in);
     
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$clm, $company_name['company_name']);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$clm, $company_name['gst_number']);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$clm, $gst_percentage);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$clm, round( $gst_amount,2));
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$clm, round($invoice_data_get_['sum_camount'],2));
       $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, round($invoice_data_get_['sum_samount'],2));
       $objPHPExcel->getActiveSheet()->SetCellValue('K'.$clm, round($invoice_data_get_['sum_iamount'],2));
       $objPHPExcel->getActiveSheet()->SetCellValue('L'.$clm, $vat_percantage,2);
       $objPHPExcel->getActiveSheet()->SetCellValue('M'.$clm, $vat_amount);
        $objPHPExcel->getActiveSheet()->SetCellValue('N'.$clm, round($amount_before_tax,2));
          $objPHPExcel->getActiveSheet()->SetCellValue('O'.$clm, round($amount_after_tax,2));
      $clm=$clm+1;
      $grand_amount_before_tax+=$amount_before_tax;
      $grand_amount_after_tax+=$amount_after_tax; 
      $grand_gst_amount+= $invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount'];    

    }

        }
      }


      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$clm, 'Total');
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$clm, $grand_gst_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$clm, $grand_cgst);
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, $grand_sgst);
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$clm, $grand_igst);
      $objPHPExcel->getActiveSheet()->SetCellValue('N'.$clm, $grand_amount_before_tax);
      $objPHPExcel->getActiveSheet()->SetCellValue('O'.$clm, $grand_amount_after_tax);

      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/VatGstReportPurchase_".$current_date.".xlsx");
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

  function invoice_data_get_gst($value)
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

  public function data_display_sales_repo($data)
  {
    $page=$data['page'];
    $limit=20;

    $offset=($page-1)*$limit;
ini_set('max_execution_time','20000');
$current_date=date("d-m-Y");
    $xlsxUrl="files/GstSalesTax/finalSalesReport_".$current_date.".xlsx";
          $payment_type=$data['payment_type'];
          $tax_type=$data['tax_type'];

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
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";

  if($data['tax_type']=='IGST')
  {
$sql = "SELECT distinct pb.* FROM `purchase_bill` pb left outer join  add_items_manage aim on aim.rad_code=pb.rand_code  WHERE  pb.p_b_id>0 and pb.type!='old'  and pb.`invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   pb.`for` = '".$data['for_']."'  and aim.iamount!='0' and aim.iamount!='' ";
  }
   if($data['tax_type']=='CGST-SGST')
  {
$sql = "SELECT distinct pb.* FROM `purchase_bill` pb left outer join  add_items_manage aim on aim.rad_code=pb.rand_code  WHERE  pb.p_b_id>0 and pb.type!='old'  and pb.`invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   pb.`for` = '".$data['for_']."'  and (aim.iamount='0' || aim.iamount='') ";
  }
 
}
  $invoices=$this->db->select($sql);
      
        $grand_total_amount_g=$grand_gross_amount_g=$grand_igst_g=$grand_cgst_g=$grand_sgst_g=0;
        $cell_count=0;
        //$test='';
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->purchase_data_get_gst($value['rand_code']);
          if( ($data['tax_type']=='IGST' && $invoice_data_get_['sum_iamount']>0) || ($data['tax_type']=='CGST-SGST' && $invoice_data_get_['sum_iamount']<=0) || ($data['tax_type']=='ALL') )
{
  $cell_count++;
          $grand_total_amount_g=$grand_total_amount_g+$invoice_data_get_['grand_total'];
$grand_gross_amount_g=$grand_gross_amount_g+$invoice_data_get_['sum'];
$grand_igst_g=$grand_igst_g+$invoice_data_get_['sum_iamount'];
$grand_cgst_g=$grand_cgst_g+$invoice_data_get_['sum_camount'];
$grand_sgst_g=$grand_sgst_g+$invoice_data_get_['sum_samount'];
//$test.='-'.$value['supplier_invoice_no'];
}
        }
        $lastpage=ceil($cell_count/$limit);

       /*if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."' limit ".$limit." offset ".$offset;

   if($data['tax_type']=='IGST')
  {
$sql = "SELECT distinct pb.* FROM `purchase_bill` pb left outer join  add_items_manage aim on aim.rad_code=pb.rand_code  WHERE  pb.p_b_id>0 and pb.type!='old'  and pb.`invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   pb.`for` = '".$data['for_']."'  and aim.iamount!='0' and aim.iamount!='' limit ".$limit." offset ".$offset;
  }
   if($data['tax_type']=='CGST-SGST')
  {
$sql = "SELECT distinct pb.* FROM `purchase_bill` pb left outer join  add_items_manage aim on aim.rad_code=pb.rand_code  WHERE  pb.p_b_id>0 and pb.type!='old'  and pb.`invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   pb.`for` = '".$data['for_']."'  and (aim.iamount='0' || aim.iamount='') limit ".$limit." offset ".$offset;
  }
}*/
      //echo $sql;exit;

if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";

  if($data['tax_type']=='IGST')
  {
$sql = "SELECT distinct pb.* FROM `purchase_bill` pb left outer join  add_items_manage aim on aim.rad_code=pb.rand_code  WHERE  pb.p_b_id>0 and pb.type!='old'  and pb.`invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   pb.`for` = '".$data['for_']."'  and aim.iamount!='0' and aim.iamount!='' ";
  }
   if($data['tax_type']=='CGST-SGST')
  {
$sql = "SELECT distinct pb.* FROM `purchase_bill` pb left outer join  add_items_manage aim on aim.rad_code=pb.rand_code  WHERE  pb.p_b_id>0 and pb.type!='old'  and pb.`invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   pb.`for` = '".$data['for_']."'  and (aim.iamount='0' || aim.iamount='') ";
  }
 
}

  include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
      $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Company name');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'GST Number');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Purchase Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Purchase No');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Gross Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'IGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'CGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'SGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Total Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'For');

        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        $clm=2;$test=0;
        $grand_total_amount=$grand_gross_amount=$grand_igst=$grand_cgst=$grand_sgst=0;
        foreach($invoices as $key=>$value)
        {
  

        /*  if( ($data['payment_type']=='IMPS' && strtoupper($value['payment_type'])=='IMPS') || ($data['payment_type']=='CHEQUE' && strtoupper($value['payment_type'])=='CHEQUE') || ($data['payment_type']=='CASH' && strtoupper($value['payment_type'])=='CASH')  || ($data['payment_type']=='CREDIT' && strtoupper($value['payment_type'])=='CREDIT') || ($data['payment_type']=='ADVANCE' && strtoupper($value['payment_type'])=='ADVANCE') || ($data['payment_type']=='CREDITCARD' && strtoupper($value['payment_type'])=='CREDITCARD') || ($data['payment_type']=='DEBITCARD' && strtoupper($value['payment_type'])=='DEBITCARD') || ($data['payment_type']=='NEFT' && strtoupper($value['payment_type'])=='NEFT') || ($data['payment_type']=='ALL' ) )*/
        if($data['payment_type']=='ALL')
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
               $amount_given=$value['amount_advance'];
              }
              else if(strtoupper($value['payment'])=='IMPS')
              {
               $amount_given=$value['imps_amount'];
              }
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              
              $amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($invoice_data_get_['grand_total']),2)-round($amount_given,2));

if( ($data['tax_type']=='IGST' && $invoice_data_get_['sum_iamount']>0) || ($data['tax_type']=='CGST-SGST' && $invoice_data_get_['sum_iamount']<=0) || ($data['tax_type']=='ALL') )
{
$in=$value['supplier_invoice_no'];
$test++;
            $yrdata= strtotime($date_time_[0]);
    $date_here= date('d-M-Y', $yrdata);   
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"p_b_id":"'.$value['p_b_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_number":"'.$company_name['gst_number'].'", ';
      $json .= '"date_":"'.$value['invoice_date'].'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"cell_count":"'.$cell_count.'", ';
          $json .= '"test":"'.$test.'", ';
      $json .= '"grand_gross_amount":"'.$grand_gross_amount_g.'", ';
      $json .= '"grand_total_amount":"'.$grand_total_amount_g.'", ';
      $json .= '"grand_igst_amount":"'.$grand_igst_g.'", ';
      $json .= '"grand_cgst_amount":"'.$grand_cgst_g.'", ';
      $json .= '"grand_sgst_amount":"'.$grand_sgst_g.'", ';

    
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'DP');
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'DAC');
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'DAS');
      }
       $json.='"purchase_no":"'.$in.'",';
      $json.='"gross_amount":"'.round($invoice_data_get_['sum'],2).'",';
      $json.='"total_amount":"'.round($invoice_data_get_['grand_total'],2).'",';
      $json.='"igst":"'.round($invoice_data_get_['sum_iamount'],2).'",';
      $json.='"cgst":"'.round($invoice_data_get_['sum_camount'],2).'",';
      $json.='"sgst":"'.round($invoice_data_get_['sum_samount'],2).'",';
      $json.='"received_amount":"'.$amount_given.'",';
      $json.='"balance_amount":"'.$balance_amount.'",';
      $json.='"lastpage":"'.$lastpage.'",';
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';
$grand_total_amount=$grand_total_amount+$invoice_data_get_['grand_total'];
$grand_gross_amount=$grand_gross_amount+$invoice_data_get_['sum'];
$grand_igst=$grand_igst+$invoice_data_get_['sum_iamount'];
$grand_cgst=$grand_cgst+$invoice_data_get_['sum_camount'];
$grand_sgst=$grand_sgst+$invoice_data_get_['sum_samount'];

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$clm, $company_name['company_name']);

      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$clm, $company_name['gst_number']);

      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$clm, $value['invoice_date']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$clm, $in);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$clm, $invoice_data_get_['sum']);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$clm, $invoice_data_get_['sum_iamount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$clm, $invoice_data_get_['sum_camount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$clm, $invoice_data_get_['sum_samount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$clm, $invoice_data_get_['grand_total']);
      $clm=$clm+1;

    }

        }
      }


      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$clm, 'Total');
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$clm, $grand_gross_amount_g);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$clm, $grand_igst_g);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$clm, $grand_cgst_g);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$clm, $grand_sgst_g);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$clm, $grand_total_amount_g);

      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/finalSalesReport_".$current_date.".xlsx");
        $json.=']';
        echo $json;
  }

  public function data_display_B2B_repo_new($data)
  {
  	$page=$data['page'];
  	$limit=20;

  	$offset=($page-1)*$limit;


    ini_set('max_execution_time','20000');
      include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Purchase No');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Purchase Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Purchase Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'State');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Reverse Charge');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Purchase Type');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'E-Commerce GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Rate');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Taxable Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Cess Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'For');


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
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";
}
      
      //echo $sql;exit;
$invoices=$this->db->select($sql);
 $total_invoice_valueg=$total_taxable_valueg=0;
 foreach($invoices as $key=>$value)
        {
          $invoice_data_get_g = $this->purchase_data_get_gst($value['rand_code']);
          if( ($data['tax_type']=='IGST' && $invoice_data_get_g['sum_iamount']>0) || ($data['tax_type']=='CGST-SGST' && $invoice_data_get_g['sum_iamount']<=0) || ($data['tax_type']=='ALL') )
{

          $total_invoice_valueg=$total_invoice_valueg+round($invoice_data_get_g['grand_total']);
if($data['tax_type']=='ALL')
{
$total_taxable_valueg=$total_taxable_valueg+round($invoice_data_get_g['sum_iamount']+$invoice_data_get_g['sum_camount']+$invoice_data_get_g['sum_samount']);
}
else if($data['tax_type']=='IGST')
{
$total_taxable_valueg=$total_taxable_valueg+round($invoice_data_get_g['sum_iamount']);
}
else if($data['tax_type']=='CGST-SGST')
{
$total_taxable_valueg=$total_taxable_valueg+round($invoice_data_get_g['sum_camount']+$invoice_data_get_g['sum_samount']);
}
   }
      }
        
        $lastpage=ceil(count($invoices)/$limit);

/*if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."' limit ".$limit." offset ".$offset;
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."' limit ".$limit." offset ".$offset;
}*/

 if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `invoice_date` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";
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

            if( ($data['tax_type']=='IGST' && $invoice_data_get_['sum_iamount']>0) || ($data['tax_type']=='CGST-SGST' && $invoice_data_get_['sum_iamount']<=0) || ($data['tax_type']=='ALL') )
{

      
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

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $company_name['gst_number']);

      $json .= '"ecommerce_gst_in":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm,'');
      $json .= '"cess_amount":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm,'');
      $json .= '"reverse_charge":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm,'');
      $json .= '"purchase_type":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm,'');
      $json .= '"state":"'.$company_name['state'].'", ';

      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $company_name['state']);

      $json .= '"date__":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';
      $json .= '"date_":"'.$value['invoice_date'].'", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0]);
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"purchase_no":"'.$value['supplier_invoice_no'].'", ';
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $value['bill_no']);
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm,'DP');
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm,'DAC');
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm,'DAS');
      }
      $json.='"invoice_value":"'.round($invoice_data_get_['grand_total']).'",';

      $total_invoice_value=$total_invoice_value+round($invoice_data_get_['grand_total']);

      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, round($invoice_data_get_['grand_total']));

      $json.='"rate":"'.$this->invoice_rate_get($value['rand_code']).'",';
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm,$this->invoice_rate_get($value['rand_code']));
      if($data['tax_type']=='ALL')
  {
      $json.='"taxable_value":"'.round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']).'",';
      $total_taxable_value=$total_taxable_value+round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']);
  }
  else if($data['tax_type']=='IGST')
  {
      $json.='"taxable_value":"'.round($invoice_data_get_['sum_iamount']).'",';
      $total_taxable_value=$total_taxable_value+round($invoice_data_get_['sum_iamount']);
  }
  else if($data['tax_type']=='CGST-SGST')
  {
      $json.='"taxable_value":"'.round($invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']).'",';
      $total_taxable_value=$total_taxable_value+round($invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']);
  }
      $json.='"grandtaxable_value":"'.round($total_taxable_valueg).'",';
      $json.='"grandinvoice_value":"'.round($total_invoice_valueg).'",';

      
       if($data['tax_type']=='ALL')
  {
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm,round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']));
  }else if($data['tax_type']=='IGST')
  {
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm,round($invoice_data_get_['sum_iamount']));
  }else if($data['tax_type']=='CGST-SGST')
  {
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm,round(+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']));
  }
      $json.='"xlsxUrl":"'.$xlsxUrl.'",';
      $json.='"lastpage":"'.$lastpage.'"';
      $json.='}';
      $ccm++;
}
        }
        $ccm++;
        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, 'TOTAL');
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $total_invoice_valueg);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, $total_taxable_valueg);
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm, '');

        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/PurchaseB2BReports_".$todate.".xlsx");

        $json.=']';
        ob_clean();
        echo $json;
  }


	public function data_display_B2B_repo($data)
  {

  	$page=$data['page'];
  	$limit=30;

  	$offset=($page-1)*$limit;

    ini_set('max_execution_time','20000');
      include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Purchase No');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Purchase Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Purchase Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'State');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Reverse Charge');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Purchase Type');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'E-Commerce GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Rate');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Taxable Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Cess Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'For');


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
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `date_` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $lastpage=ceil(count($invoices)/$limit);

if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `purchase_bill` WHERE   p_b_id>0 and type!='old'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `purchase_bill` WHERE  p_b_id>0 and type!='old'  and `date_` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."' limit ".$limit." offset ".$offset;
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

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $company_name['gst_number']);

      $json .= '"ecommerce_gst_in":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm,'');
      $json .= '"cess_amount":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm,'');
      $json .= '"reverse_charge":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm,'');
      $json .= '"purchase_type":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm,'');
      $json .= '"state":"'.$company_name['state'].'", ';

      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $company_name['state']);

      $json .= '"date_":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0]);
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"purchase_no":"'.$value['supplier_invoice_no'].'", ';
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $value['bill_no']);
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm,'DP');
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm,'DAC');
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm,'DAS');
      }
      $json.='"invoice_value":"'.round($invoice_data_get_['grand_total']).'",';

      $total_invoice_value=$total_invoice_value+round($invoice_data_get_['grand_total']);

      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, round($invoice_data_get_['grand_total']));

      $json.='"rate":"'.$this->invoice_rate_get($value['rand_code']).'",';
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm,$this->invoice_rate_get($value['rand_code']));
      
      $json.='"taxable_value":"'.round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']).'",';

      $total_taxable_value=$total_taxable_value+round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']);

      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm,round($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']));
      $json.='"xlsxUrl":"'.$xlsxUrl.'",';
       $json.='"lastpage":"'.$lastpage.'"';
      $json.='}';
      $ccm++;

        }
        $ccm++;
        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, 'TOTAL');
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $total_invoice_value);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, $total_taxable_value);
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm, '');

        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/PurchaseB2BReports_".$todate.".xlsx");

        $json.=']';
        ob_clean();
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
   function get_user_rights_reports($emp_id)
  {
    $rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="19"  AND  emp_id='.$emp_id.'');

    if(count($rights)>0)
    {

return $rights[0];
    }
    else
    {
      return 0;
    }
    
  }
	
	function get_GstPurchase_petails_in_xls($month,$sub_val,$tax,$For,$year)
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
    	$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'GstPurchase_No');
    	$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'GstPurchase_Date');
    	$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'GstPurchase_Value');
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
		$objWriter->save("files/Purchase_bill_".$taxx."_".date("d-m-Y").".xlsx");
		echo "files/Purchase_bill_".$taxx."_".date("d-m-Y").".xlsx";
	

	}
	
	public function get_company_details()
	{
		
		return $this->db->SELECT("SELECT * from `company_details`");
	}

	public function GstPurchase_get_data_all($Name_Mobile,$Bill_No,$ForCom){
		if($Name_Mobile == '' && $Bill_No != ''){
			if($ForCom == 0){
				$Query = 'SELECT * FROM `purchase_bill` WHERE `supplier_invoice_no` like "%'.$Bill_No.'%" AND (p_b_id>0 and type!="old") ';
			}else{				
				$Query = 'SELECT * FROM `purchase_bill` WHERE `supplier_invoice_no` like "%'.$Bill_No.'%" AND `for` = '.$ForCom.' AND (p_b_id>0 and type!="old") ';
			}

		}else if($Bill_No == '' && $Name_Mobile != ''){

			$data_cum = $this->db->select('SELECT * FROM supplier_add WHERE company_name LIKE "%'.$Name_Mobile.'%" OR supplier_name LIKE "%'.$Name_Mobile.'%" ');

			if($ForCom == 0){
				$Query = 'SELECT * FROM `purchase_bill` WHERE `s_d_id` = '.$data_cum[0]['s_a_id'].' AND (p_b_id>0 and type!="old") ';
			}else{
				$Query = 'SELECT * FROM `purchase_bill` WHERE `s_d_id` = '.$data_cum[0]['s_a_id'].' AND `for` = '.$ForCom.' AND (p_b_id>0 and type!="old")';
			}
		}else if($Name_Mobile == '' && $Bill_No == '' && $ForCom != 0){
			
			$Query = 'SELECT * FROM `purchase_bill` WHERE `for` = '.$ForCom.' AND (p_b_id>0 and type!="old")';
		}
		//echo $Query;exit;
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
		else
		{
			$CompanyName = 'BHERU';
		}
		$date_time_ = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"p_b_id":"'.$value['p_b_id'].'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"date__":"'.$date_time_[0].'" , 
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

	public function GstPurchase_Details(){

		$Query = "SELECT * FROM  purchase_bill WHERE  type!='old' ORDER BY p_b_id DESC";
		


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
		else
		{
			$CompanyName = 'BHERU';
		}
		$date_time_ = explode('_', $value['date_time']);
			if (!$first) { $json .=  ','; } else { $first = false; }
		$json .= '{ 
				"p_b_id":"'.$value['p_b_id'].'" , 
				"lastpage":"'.$LastPage.'" , 
				"company_name":"'.$company_name['company_name'].'" , 
				"date__":"'.$date_time_[0].'" , 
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

	public function GstPurchase_Per($id){
		$approval = explode('---', $id);
		$invoice_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_D_ID AND on_off_code = :On_Off_Code',array(':P_D_ID'=>$approval[0],':On_Off_Code'=>$approval[1]));		
		
		if(count($invoice_data) == 0){
			Session::set('Error','Sending Failed Try Again..');
			header('Location:'.URL.'GstPurchase');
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
			header('Location:'.URL.'GstPurchase');
			exit();
		}
	}

	function Purchase_bill_Details($id){
		$Query = "SELECT * FROM purchase_bill WHERE p_b_id>0 and type!='old' ORDER BY p_b_id DESC";
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		$data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = '.$id.' ');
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

	function GstPurchase_Edit($id){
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

	public function GstPurchase_Divijan($id){
		$GstPurchase_data 		= $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_B_ID',array(':P_B_ID'=>$id));		
		$add_items_manage 	= $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$GstPurchase_data[0]['rand_code'].'"');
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

	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}

	public function company_details_(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details where c_d_id!="3"');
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

	function GstPurchase_bill_Save($data){
		$max_val = $this->GstPurchase_Max_Valus($data['For'])+1;
		$o_t_d = date("Y-m-d_g:i:s A");
		$Email = Session::get('Email');
		$date_ = date("Y-m-d");
		$_code = rand(0,91050969);
    $advance_amount=isset($_POST['advance_amount'])?$_POST['advance_amount']:'';
   
    $credit_date=isset($_POST['credit_date'])?$_POST['credit_date']:'';
    $payment_json=$this->payment();
		/*if($data['payment'] == 'CASH'){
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
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount	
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
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount	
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
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount	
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
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount	
				));
			}else{
				
			
					
			}*/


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
          'your_order_no'   =>$data['Your_Order_No'],
          'despatched_to'   =>$data['Despatched_To'],
          'for'       =>$data['For'],
          'l_r_r_r_no'    =>$data['L_R_R_R_No'],
          'remarks'     =>$data['Remarks'],
          /*'payment'     =>$data['payment'],

          'part_payment'        => $data['Part_Payment'],
          'full_payment'        => $data['Full_Payment'],
          'advance'           => $data['Advance'],
          'nett_amount'         => $data['Nett_Amount'],*/
          'date_time'   =>  $o_t_d,
          'date_'     =>  $date_,
          'made_by'   =>  $Email,
          'bill_no'   =>  $max_val,
          'on_or_off'   =>  'off',
          'on_off_code' =>  $_code,
          'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
          'invoice_date'=>$data['Invoice_Date'],
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount ,
      'credit_date'=>$credit_date
          ));
//exit;
      $rad_code=$data['rad_code'];

     $res=$this->db->SELECT("select rad_code,sum(total) as total,sum(camount) as camount,sum(samount) as samount,sum(iamount) as iamount,sum(gross) as gross,sum(total_amount) as total_amount from add_items_manage where rad_code='$rad_code' group by(rad_code) ");
  foreach($res as $rs)
  {
$this->db->insert("total_purchase",$rs);
  }

			Session::set('Success','GstPurchase Bill Saved Successfully..');
			header('Location:'.URL.'GstPurchase');
			exit();
	}

	function GstPurchase_bill_Update($data){
		
		$_code = rand(0,91050969);
    $advance_amount=isset($_POST['advance_amount'])?$_POST['advance_amount']:'';
     $credit_date=isset($_POST['credit_date'])?$_POST['credit_date']:'';
    $payment_json=$this->payment();
		/*if($data['payment'] == 'CASH'){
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
					'invoice_date'=>$data['Invoice_Date'],
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount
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
					'invoice_date'=>$data['Invoice_Date'],
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount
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
					'cheque_amount' 					=> $data['Cheque_Amount'],
					'nett_amount' 						=> $data['Nett_Amount'],
					'on_or_off'		=>	'off',
					'on_off_code'	=>	$_code,
					'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
					'invoice_date'=>$data['Invoice_Date'],
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount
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
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount
				);
			}else{
			
					
			}*/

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
         /* 'payment'=>$data['payment'],
          'part_payment'        => $data['Part_Payment'],
          'full_payment'        => $data['Full_Payment'],
          'advance'           => $data['Advance'],
          'nett_amount'         => $data['Nett_Amount'],*/
          'on_or_off'   =>  'off',
          'on_off_code' =>  $_code,
          'supplier_invoice_no'=> $data['Supplier_Invoice_No'],
          'invoice_date'=>$data['Invoice_Date'],
          'payment_json'=>$payment_json,
      'payment_type'=>$_POST['payment_type'],
      'advance_amount'=>$advance_amount,
      'credit_date'=>$credit_date
          );
		$this->db->update('purchase_bill', $postData, "`p_b_id` = '{$data['id']}' ");
		
		Session::set('Success' ,'Successfully Changed');
		header('Location:'.URL.'GstPurchase');
		exit();
	}

	function GstPurchase_without_dis_Print($id){
		$GstPurchase_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_B_ID',array(':P_B_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$GstPurchase_data[0]['s_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$GstPurchase_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$GstPurchase_data[0]['for'].' ');
		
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


		$stylesheet1 = '<style type="text/css">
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
		$mpdf->WriteHTML($stylesheet,0);

		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		$html = '<table style="width:100%;">';
		
		$html .= '<tr>';
		$html .= '<td style="text-align:center;width:95%;font-size:22px;color:#4B0082;font-weight:bold;">Purchase Bill </td>';
		$html .= '<td>Orignal</td>';
		$html .= '</tr>';
		
		$html .= '</table>';

		$html .= '<div id="right_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
			$html .= '<tr>';
			
			$html .= '<td style="width:50%;">GST No.: '.$company_details[0]['gst_number'].'</td>';
			$html .= '<td style="width:50%;text-align:right;">Mobile : '.$company_details[0]['mobile_number'].'</td>';
			
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;"></td>';
			$html .= '<td style="width:50%;text-align:right;">Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
			$html .= '</tr>';
      $html .= '<tr>';
    $html .= '<td style="width:100%;text-align:center;font-size:14px;" colspan="2">'.$company_details[0]['company_name'].'</td>';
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
		
		$html .= '<br/><div style="width:100%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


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
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/>';
			if($c_d_value['gst_number']!='')
			{
				$html .= 'GST IN: '.$c_d_value['gst_number'];
			}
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
			$html .= '<td>'.$GstPurchase_data[0]['supplier_invoice_no'].'</td>';
			$html .= '<td>Invoice Date : </td>';
			$html .= '<td>'.$GstPurchase_data[0]['invoice_date'].'</td>';
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<br/><div id="right_div" style="width:30%;margin-left:1.7%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;">Your Order No.</td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;">'.$GstPurchase_data[0]['your_order_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">L R / R R No. </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['l_r_r_r_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">Sent Through </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['sent_through'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">Packaging Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['packaging_charges'].'</td>';
		$html .= '</tr>';


		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">Despatch To </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['despatched_to'].'</td>';
		$html .= '</tr>';
		

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:0px;border-top:0px;">'.$GstPurchase_data[0]['delivery_charges'].'</td>';
		$html .= '</tr>';

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';


		$html .= 'Payment Type : <b style="color:red;">'.$GstPurchase_data[0]['payment_type'].'</b>';
		$html .= '<div style="width:100%;margin-top:1%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		/*$html .= '<table>';
		$html .= '<tbody>';
		
		if($GstPurchase_data[0]['payment'] == 'CASH'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cash_amount'].'</td>';

			$html .= '<td style="width:50%;">Cash Given By Supplier :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cash_given_by_supplier'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash To Be Returned To Supplier :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cash_to_be_returned_to_supplier'].'</td>';
			
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($GstPurchase_data[0]['payment'] == 'CREDIT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Credit Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['credit_amount'].'</td>';
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($GstPurchase_data[0]['payment'] == 'CHEQUE'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Chq Date :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['chq_date'].'</td>';

			$html .= '<td style="width:50%;">Chq No :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['chq_no'].'</td>';

			$html .= '<td style="width:50%;">Bank :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['bank'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Cheque Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cheque_amount'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';

		}else if($GstPurchase_data[0]['payment'] == 'NEFT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['full_payment'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';
		}else if($GstPurchase_data[0]['payment'] == 'RTGS'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['full_payment'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';
		}

		$html .= '</tbody>';
		$html .= '</table>';*/

    $html .= '<table>';
    $payment_jsons=json_decode($GstPurchase_data[0]['payment_json']);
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
		$html .= '</div>';


			
		$html .= '<br/>';


		$check_crate=$check_srate=$check_irate=false;
foreach($add_items_manage as $key2 => $I_value)
		{
			if($I_value['crate']=='0')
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
			if($I_value['srate']=='0')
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
			if($I_value['irate']=='0')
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


$invoice_data=$GstPurchase_data;
		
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


        $p_f = '';
      $ed = '';
      
$p_f='';
      if(!empty($GstPurchase_data[0]['p_f'])){
        if($GstPurchase_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          

          $p_f_percentage = $GstPurchase_data[0]['p_f'];
          $p_f_totle_sum = $sum+$total_gstamount;

          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">P&F '.$GstPurchase_data[0]['p_f'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }


      $Freight = '';
      $Insurance = '';
      if(!empty($GstPurchase_data[0]['freight'])){
        if($GstPurchase_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($GstPurchase_data[0]['freight'],2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $Freight = $GstPurchase_data[0]['freight'];
        }
      }


      $delivery_charges='';
      if(!empty($GstPurchase_data[0]['delivery_charges'])){
        if($GstPurchase_data[0]['delivery_charges'] == '0'){
          $delivery_charges = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Delivery Charges</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($GstPurchase_data[0]['delivery_charges'],2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $delivery_charges = $GstPurchase_data[0]['delivery_charges'];
        }
      }


      $packaging_charges='';
      if(!empty($GstPurchase_data[0]['packaging_charges'])){
        if($GstPurchase_data[0]['packaging_charges'] == '0'){
          $packaging_charges = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Packaging Charges</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($GstPurchase_data[0]['packaging_charges'],2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $packaging_charges = $GstPurchase_data[0]['packaging_charges'];
        }
      }
			

		
			$g_t = $all_get_vals+$new_width_+$packaging_charges+$Freight+$total_gstamount+$delivery_charges+$p_f;
			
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

		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style=" width:95%;border:1px solid #4B0082;text-align:center;padding:2%;height:10%;">'.$GstPurchase_data[0]['remarks'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style=" width:95%;margin-left:3%;border:1px solid #4B0082;text-align:center;padding:2%;height:10%;">FOR '.$company_details[0]['company_name'].'</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}

	public function GstPurchase_with_dis_Print($id){
		$GstPurchase_data = $this->db->select('SELECT * FROM purchase_bill WHERE p_b_id = :P_B_ID',array(':P_B_ID'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM supplier_add WHERE s_a_id = "'.$GstPurchase_data[0]['s_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$GstPurchase_data[0]['rand_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$GstPurchase_data[0]['for'].' ');
		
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
		
		
		$html = '<table style="width:100%;">';
		
		$html .= '<tr>';
		$html .= '<td style="text-align:center;width:95%;font-size:22px;color:#4B0082;font-weight:bold;">Purchase Bill </td>';
		$html .= '<td>Orignal</td>';
		$html .= '</tr>';
		
		$html .= '</table>';

		$html .= '<div id="right_div" style="width:100%;">';
			$html .= '<div style="width:100%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
			$html .= '<tr>';
			
			$html .= '<td style="width:50%;">GST No.: '.$company_details[0]['gst_number'].'</td>';
			$html .= '<td style="width:50%;text-align:right;">Mobile : '.$company_details[0]['mobile_number'].'</td>';
			
			
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;"></td>';
			$html .= '<td style="width:50%;text-align:right;">Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:100%;text-align:center;" colspan="2"><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="250px"></td>';
			$html .= '</tr>';

        $html .= '<tr>';
      $html .= '<td style="width:100%;text-align:center;" colspan="2">'.$company_details[0]['company_name'].'</td>';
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
		
		$html .= '<br/><div style="width:100%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';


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
			$html .= '<h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'. <br/>';

			if($c_d_value['gst_number']!='')
			{
				$html .= 'GST IN: '.$c_d_value['gst_number'];
			}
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
			$html .= '<td>'.$GstPurchase_data[0]['supplier_invoice_no'].'</td>';
			$html .= '<td>Invoice Date : </td>';
			$html .= '<td>'.$GstPurchase_data[0]['invoice_date'].'</td>';
			$html .= '</tr>';



			
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '</div>';

		$html .= '</div>';

		$html .= '<br/><div id="right_div" style="width:30%;margin-left:1.7%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
		$html .= '<table>';
		$html .= '<tbody>';
		
		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;">Your Order No.</td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;">'.$GstPurchase_data[0]['your_order_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">L R / R R No. </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['l_r_r_r_no'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">Sent Through </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['sent_through'].'</td>';
		$html .= '</tr>';

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">Packaging Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['packaging_charges'].'</td>';
		$html .= '</tr>';


		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:1px solid #4B0082;border-top:0px;">Despatch To </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:1px solid #4B0082;border-top:0px;">'.$GstPurchase_data[0]['despatched_to'].'</td>';
		$html .= '</tr>';
		

		$html .= '<tr>';
		$html .= '<td style="width:100%;padding:1.5%;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Charges </td>';
		$html .= '<td style="width:100%;padding:1.5%;border-left:0px;border-bottom:0px;border-top:0px;">'.$GstPurchase_data[0]['delivery_charges'].'</td>';
		$html .= '</tr>';

		$html .= '</tbody>';
		$html .= '</table>';
		$html .= '</div>';


		$html .= 'Payment Type : <b style="color:red;">'.$GstPurchase_data[0]['payment_type'].'</b>';
		$html .= '<div style="width:100%;margin-top:1%;border:1px solid #4B0082;border-radius: 10px;-moz-border-radius: 10px;-webkit-border-radius: 10px;">';
    $html .= '<table>';
    $payment_jsons=json_decode($GstPurchase_data[0]['payment_json']);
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
		/*$html .= '<table>';
		$html .= '<tbody>';
		
		if($GstPurchase_data[0]['payment'] == 'CASH'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cash_amount'].'</td>';

			$html .= '<td style="width:50%;">Cash Given By Supplier :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cash_given_by_supplier'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td style="width:50%;">Cash To Be Returned To Supplier :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cash_to_be_returned_to_supplier'].'</td>';
			
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($GstPurchase_data[0]['payment'] == 'CREDIT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Credit Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['credit_amount'].'</td>';
			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '</tr>';
		}else if($GstPurchase_data[0]['payment'] == 'CHEQUE'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Chq Date :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['chq_date'].'</td>';

			$html .= '<td style="width:50%;">Chq No :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['chq_no'].'</td>';

			$html .= '<td style="width:50%;">Bank :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['bank'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Cheque Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['cheque_amount'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';

		}else if($GstPurchase_data[0]['payment'] == 'NEFT'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['full_payment'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';
		}else if($GstPurchase_data[0]['payment'] == 'RTGS'){
			$html .= '<tr>';
			$html .= '<td style="width:50%;">Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['payment'].'</td>';

			$html .= '<td style="width:50%;">Part Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['part_payment'].'</td>';

			$html .= '<td style="width:50%;">Full Payment :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['full_payment'].'</td>';

			$html .= '</tr>';


			$html .= '<tr>';

			$html .= '<td style="width:50%;">Advance :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['advance'].'</td>';

			$html .= '<td style="width:50%;">Nett Amount :</td>';
			$html .= '<td style="width:50%;">'.$GstPurchase_data[0]['nett_amount'].'</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '<td style="width:50%;">&nbsp;</td>';
			$html .= '</tr>';
		}

		$html .= '</tbody>';
		$html .= '</table>';*/
		$html .= '</div>';


			
		$html .= '<br/>';

		$html .= '<table>';
$check_crate=$check_srate=$check_irate=false;
foreach($add_items_manage as $key2 => $I_value)
		{
			if($I_value['crate']=='0')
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
			if($I_value['srate']=='0')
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
			if($I_value['irate']=='0')
			{
				
			}
			else
			{
				$check_irate=true;
				break;
			}
		}
		
		$invoice_data=$GstPurchase_data;
			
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

			$p_f='';

			if(!empty($GstPurchase_data[0]['p_f'])){
        if($GstPurchase_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          

          $p_f_percentage = $GstPurchase_data[0]['p_f'];
          $p_f_totle_sum = $sum+$total_gstamount;

          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">P&F '.$GstPurchase_data[0]['p_f'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }


      $Freight = '';
      $Insurance = '';
      if(!empty($GstPurchase_data[0]['freight'])){
        if($GstPurchase_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
             $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($GstPurchase_data[0]['freight'],2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $Freight = $GstPurchase_data[0]['freight'];
        }
      }


      $delivery_charges='';
      if(!empty($GstPurchase_data[0]['delivery_charges'])){
        if($GstPurchase_data[0]['delivery_charges'] == '0'){
          $delivery_charges = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
             $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Delivery Charges</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($GstPurchase_data[0]['delivery_charges'],2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $delivery_charges = $GstPurchase_data[0]['delivery_charges'];
        }
      }


      $packaging_charges='';
      if(!empty($GstPurchase_data[0]['packaging_charges'])){
        if($GstPurchase_data[0]['packaging_charges'] == '0'){
          $packaging_charges = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
             $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Packaging Charges</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($GstPurchase_data[0]['packaging_charges'],2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $packaging_charges = $GstPurchase_data[0]['packaging_charges'];
        }
      }
			$g_t = $all_get_vals+$new_width_+$delivery_charges+$total_gstamount+$packaging_charges+$Freight+$p_f;
			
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

		


		$html .= '<div id="left_div">';
		$html .= '<div  class="ri" style=" width:95%;border:1px solid #4B0082;text-align:center;padding:2%;height:10%;">'.$GstPurchase_data[0]['remarks'].'</div>';
		
		$html .= '</div>';

		$html .= '<div id="right_div">';
		$html .= '<div  class="ri" style=" width:95%;margin-left:3%;border:1px solid #4B0082;text-align:center;padding:2%;height:10%;">FOR '.$company_details[0]['company_name'].'</div>';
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

       function GstPurchase_Delete($id){
       	$postData = array('dalate_'=>'1');
       	$this->db->update('purchase_bill', $postData, "`p_b_id` = '{$id}' ");
		
		Session::set('Success','Successfully Delete..');
		header('Location:'.URL.'GstPurchase');
		exit();
	}
// /END //
}