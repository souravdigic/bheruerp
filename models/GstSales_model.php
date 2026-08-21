<?php

class GstSales_Model extends Model {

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

  
     public function get_combined_repo($data)
  {
ini_set('max_execution_time','20000');
$current_date=date("d-m-Y");
    $xlsxUrl="files/GstSalesTax/VatGstReport_".$current_date.".xlsx";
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


  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND (tax_type='1' or (sales_tax!='0' and sales_tax!='00' and sales_tax!='' ))  AND   `for` = '".$data['for_']."' AND dalate_!='1'";

      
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
         

          if( ($data['payment_type']=='IMPS' && strtoupper($value['payment_type'])=='IMPS') || ($data['payment_type']=='CHEQUE' && strtoupper($value['payment_type'])=='CHEQUE') || ($data['payment_type']=='CASH' && strtoupper($value['payment_type'])=='CASH')  || ($data['payment_type']=='CREDIT' && strtoupper($value['payment_type'])=='CREDIT') || ($data['payment_type']=='ADVANCE' && strtoupper($value['payment_type'])=='ADVANCE') || ($data['payment_type']=='CREDITCARD' && strtoupper($value['payment_type'])=='CREDITCARD') || ($data['payment_type']=='DEBITCARD' && strtoupper($value['payment_type'])=='DEBITCARD') || ($data['payment_type']=='NEFT' && strtoupper($value['payment_type'])=='NEFT') || ($data['payment_type']=='ALL' ) )
          {

          
          $invoice_data_get_ = $this->get_invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              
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

if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
            $yrdata= strtotime($date_time_[0]);
    $date_here= date('d-M-Y', $yrdata);   
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
         $json .= '"party_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_no":"'.$company_name['gst_number'].'", ';
      $json .= '"bill_date":"'.$date_here.'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"bill_no":"'.$in.'", ';

      if($value['tax_type']=='1')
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
    $sum=$this->invoice_data_get($value['rand_code']);
      $vat_percantage=$value['sales_tax'];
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
       else {
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'BHERU');
      }
      if($value['tax_type']=='1')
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
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';

$grand_igst=$grand_igst+$invoice_data_get_['sum_iamount'];
$grand_cgst=$grand_cgst+$invoice_data_get_['sum_camount'];
$grand_sgst=$grand_sgst+$invoice_data_get_['sum_samount'];

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$clm, ($clm-1));
       $objPHPExcel->getActiveSheet()->SetCellValue('B'.$clm, $date_here);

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
    $objWriter->save("files/GstSalesTax/VatGstReport_".$current_date.".xlsx");
        $json.=']';
        ob_clean();
        echo $json;
  }
public function get_all_total()
{
  $res=$this->db->SELECT("select rad_code,sum(total) as total,sum(camount) as camount,sum(samount) as samount,sum(iamount) as iamount,sum(gross) as gross,sum(total_amount) as total_amount from add_items_manage group by(rad_code)");

  foreach($res as $rs)
  {
    
    $this->db->insert("total",$rs);
  }
}

  public function Invoice_Print1($id){
  $type=0;
  $type_text='';
  if(isset($_GET['type']))
  {
    $type=$_GET['type'];
  }
  if($type==1)
  {
    $type_text='( ORIGINAL FOR RECIPIENT )';
  }
  if($type==2)
  {
    $type_text='( DUPLICATE  FOR TRANSPORTATION )';
  }
  if($type==3)
  {
    $type_text='( TRIPLICATE FOR SUPPLIER)';
  }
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

     #header {width: 100%;position:relative;border:1px solid #0f3945;border-bottom:0px;}
      #header .logoleft {float:left;width:32%;display: inline-block;border-bottom:0px;}
      #header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
      #header .heading h1 {font-size:18px;text-align:center;}
      #header .heading p {font-size :14px;margin:5px;}
      #header .detailsright {float:right;width:66%;display:inline-block;border-left:1px solid #0f3945;border-bottom:0px;}
    
    </style>';
    $mpdf->WriteHTML($stylesheet,0);
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->defaultfooterfontsize=12;
    $mpdf->showImageErrors = true; 
    $mpdf->debug = true;
    $mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
    $html = '<br/>';

    
    $html .= '<h1 style="text-align:center;font-size:14px;">TAX INVOICE</h1>';
    if($type_text!='')
    {
      $html .= '<h3 style="text-align:center;">'.$type_text.'</h3>';
    }

    $html .= '<div id="top_div" style="width:100%;">';
      $html .= '<div id="header">';

      $html .= '<div class="logoleft">';
      $html .= '<img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="220px">';
      $html .= '</div>';
      $html .= '<div class="detailsright">';
      
      $html .= '<h4 class="fcolor" style="text-align:center;margin:2px;font-size:14px;font-weight:bold;font-family:serif;">'.$company_details[0]['address'].'</h4>';
     // $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Phone : '.$company_details[0]['landline_number'].' , Whatsapp : 9381200116</p>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Email : '.$company_details[0]['email'].' <br/>Website  : www.deltongroup.in</p>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">GST Number: '.$company_details[0]['gst_number'].'</p>';
      
      $html .= '</div>';
      $html .= '<div style="clear:both"></div>';
      $html .= '</div>';
    
    $html .= '</div>';

    $html .= '<div id="left_div" style="width:100%;">';
    
    $html .= '<div style="width:100%;border:1px solid #4B0082;">';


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
      if($c_d_value['gst_number']=='')
      {
$c_d_value['gst_number']='UnRegistered';
      }
      $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Party GST No : '.$c_d_value['gst_number'].' </h4>';
      if($c_d_value['mobile_number']!='' && $c_d_value['mobile_number']!='0')
      {
        $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Mobile : '.$c_d_value['mobile_number'].' </h4>';
      }
if($c_d_value['state_code']!='')
{
  //$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> State Code : '.$c_d_value['state_code'].' </h4>';
}
if($invoice_data[0]['place_of_supply']!='')
{
  $place_of_supply_code=$this->getStateCode($invoice_data[0]['place_of_supply']);
  $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Place Of Supply : '.$invoice_data[0]['place_of_supply'].'</h4>';
}
//$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;">Party GST No : '.$c_d_value['gst_number'].'</h4>';

      $html .= '</td>';
      $html .= '</tr>';
      
    }
    $html .= '</tbody>';
    $html .= '</table>';

    $html .= '</div>';

    $html .= '</div>';

    $html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
    $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';

     if(trim($invoice_data[0]['manually_invoice_number'])=='')
          {
            $in=$invoice_data[0]['num_form'];
          }
          else
          {
             $in=$invoice_data[0]['manually_invoice_number'];
          }
    if($invoice_data[0]['ond_or_new'] == 'New'){
      $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$in.'</td>';
    }else{
      $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$in.'</td>';
    }
    
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['date_dis'].'</td>';
      $html .= '</tr>';
      if($invoice_data[0]['delivery_challan_no']!='0' && $invoice_data[0]['delivery_challan_no']!='')
      {
          $html .= '<tr>';
      
      $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">DC No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
    $html .= '</tr>';

      }
      if($invoice_data[0]['order_no']!='0' && $invoice_data[0]['order_no']!='')
      {
          $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['order_no_date'].'</td>';
    $html .= '</tr>';

      }

  if($invoice_data[0]['lr_no']!='0' && $invoice_data[0]['lr_no']!='')
  {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['l_r_no_date'].'</td>';
    $html .= '</tr>';

  }

    if($invoice_data[0]['despatch_to']!='0' && $invoice_data[0]['despatch_to']!='')
    {
      $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['despatch_to'].'</td>';
    
    $html .= '</tr>';

    }

    

    $html .= '<tr>';
    
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';

    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment_type'].'</td>';
    $html .= '</tr>';

    if($invoice_data[0]['payment_type']=="Advance")
    {
      
      $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Advance Payment Type </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['advance_payment_type'].'</td>';
  $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
    $html .= '</tr>';
    }
    //$html.='</table><table style="width:100%;">';
    $payment_type = $invoice_data[0]['payment_type'];
    
        if($payment_type=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Due Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
    $html .= '</tr>';
    }
    elseif($payment_type=="cheque")
    {
      //$cheque_amount=$this->Invoice_with_dis_Print_return($id);
      //$cheque_amount=0;
      $cheque_amount=$invoice_data[0]['cheque_amount'];
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    //$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      /*$html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; */
    }
    elseif($payment_type=="NEFT")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">UTR Date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['utr_date'].'</td>';
    $html .= '</tr>'; 

    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">UTR NO</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['utr_no'].'</td>';

    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      


      
    }
    elseif($payment_type=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_Amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debitcard_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debitcard_date'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="imps")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps no </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_no'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_date'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps bank</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_bank'].'</td>';
    $html .= '</tr>'; 
      
      
    }

    elseif($payment_type=="Advance")
    {
      $apt = $invoice_data[0]['advance_payment_type'];
   if($apt=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>';
    }
    elseif($apt=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    //$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      /*$html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; */
    }
    elseif($apt=="NEFT")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">UTR Date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['utr_date'].'</td>';
    $html .= '</tr>'; 

    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">UTR NO</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['utr_no'].'</td>';

    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_Amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debitcard_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debitcard_date'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="imps")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps no </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_no'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_date'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps bank</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_bank'].'</td>';
    $html .= '</tr>'; 
      
      
    }
      
      
    }
    
    
    
    $html .= '</tbody>';
    $html .= '</table>';

    
$html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Account Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bheru industrial suppliers</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Canara Bank</td>';
        $html .= '</tr>';
       
$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account No</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">120002525799</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account Type</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Current Account</td>';
$html .= '</tr>';

$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Branch</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kilpauk, Chennai</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">IFSC Code</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">CNRB0001650</td>';
$html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
    $html .= '</div>';
    
    $html .= '<br/>';
    $check_crate=$check_srate=$check_irate=false;
foreach($add_items_manage as $key2 => $I_value)
    {
      if($I_value['crate']=='0' || $I_value['crate']=='')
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
      if($I_value['srate']=='0' || $I_value['srate']=='')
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
      if($I_value['irate']=='0' || $I_value['irate']=='')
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
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
    $html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate('.$invoice_data[0]['price_type'].')</td>';
    
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
    //$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:2px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
    
    if($check_irate)
    {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
}

    if($check_crate)
    {
      $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
    }
    
if($check_srate)
    {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
}



    
    $html .= '</tr>';

    $count = 1;
    $sum = 0;
    $sum_ = 0;
    $with_dis = 0;
    $dis_price = 0;
    $totl = '';
    $total_discount=$total_iamount=$total_camount=$total_samount=$total_gstamount=0;
    //print_r($add_items_manage);exit;
    foreach ($add_items_manage as $key => $I_value) {
      //$html .= $I_value['rad_code'].'<br/>';
      $html .= '<tr>';  
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['hsn'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
      $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
        
          //$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis'],2).'</td>';
        
          $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';

          if($I_value['irate']='' || $I_value['irate']=='0')
          {
             $I_value['iamount']='';
          }
             if($I_value['crate']='' || $I_value['crate']=='0')
          {
             $I_value['camount']='';
          }
             if($I_value['srate']='' || $I_value['srate']=='0')
          {
             $I_value['samount']='';
          }

          if($check_irate)
    {
        $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
      }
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
    //echo $total_gstamount;exit;
      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
    
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
      
      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_discount,2).'/-</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
      $html .= '</tr>'; 
if($check_irate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
if($check_crate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;"></td>';
      $html .= '</tr>';  

      $p_f = '';
      $ed = '';
      if(!empty($invoice_data[0]['p_f'])){
        if($invoice_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          

          $p_f_percentage = $invoice_data[0]['p_f'];
          $p_f_totle_sum = $sum;
          $pf_symbol='';
    if(is_numeric($invoice_data[0]['p_f']))
    {
 $pf_symbol='%';
    }
          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">P&F '.$invoice_data[0]['p_f'].$pf_symbol.'</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }

      if(!empty($invoice_data[0]['ed'])){
        if($invoice_data[0]['ed'] == '0'){
          $ed = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $ed_totle_sum_val = $p_f+$sum;
          $ed_percentage = $invoice_data[0]['ed'];
          $ed_totle_sum = $ed_totle_sum_val;

          $ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
            
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">ED '.$invoice_data[0]['ed'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
        $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>'; 
          
          $ed = $ed_new_width;
        }
      }

      
      
      if(!empty($invoice_data[0]['sales_tax'])){
                       if($invoice_data[0]['ales_tax'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'VAT '.$invoice_data[0]['sales_tax'].'%';
        $GstSales_tax_s = $invoice_data[0]['sales_tax'];
      }

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'CST '.$invoice_data[0]['cst'].'%';
        $GstSales_tax_s = $invoice_data[0]['cst'];
      }
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'GST '.$invoice_data[0]['gst'].'%';
        $GstSales_tax_s = $invoice_data[0]['gst'];
      }
}

      $all_get_vals = $p_f+$ed+$sum;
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
if($GstSales_tax!='')
{
  

            $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">'.$GstSales_tax.'</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
  
      $html .= '</tr>'; 
    }

      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">TOTAL</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
      
      $html .= '</tr>'; 

if($check_crate){
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">CGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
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
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">SGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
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
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">IGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          
        }

      $Freight = '';
      $Insurance = '';
      if(!empty($invoice_data[0]['freight'])){
        if($invoice_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['freight'],2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $Freight = $invoice_data[0]['freight'];
        }
      }

      if(!empty($invoice_data[0]['insurance'])){
        if($invoice_data[0]['insurance'] == '0'){
          $Insurance = '0';
        }else{
          $html .= '<tr>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Insurance</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['insurance'],2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>';
          $Insurance = $invoice_data[0]['insurance'];
        }
      }
      $g_t = $all_get_vals+$new_width_+$Insurance+$Freight+$total_gstamount;
      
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
          $html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Round Off</td>';
          $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>';
          $border = '';
        }
      $grand_tol = $g_t;
      $html .= '<tr>';  
      $html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      //$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
    
      $html .= '</tr>';

    $html .= '</table>';

  if(!$check_irate)
        {

    $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td rowspan="2" style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">HSN / SAC</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Taxable Value</td>';
         $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Central Tax</td>';
        $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">State Tax</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">Total</td>';
 $html .= '</tr>';


 $html .= '<tr>';
    
      
          $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
        
 $html .= '</tr>';


       
       $hsn_total_gross=$hsn_total_central=$hsn_total_state=$hsn_total_all=0;

       foreach ($add_items_manage as $key => $I_value) {
        if($I_value['irate']!='' && $I_value['irate']!='0')
        {
$state_tax_rate=$central_tax_rate=$I_value['irate']/2;
        }
        else
        {
          $central_tax_rate=$I_value['crate'];
          $state_tax_rate=$I_value['srate'];
        }
        $central_tax=($I_value['gross']*$central_tax_rate)/100;
        $state_tax=($I_value['gross']*$state_tax_rate)/100;
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['hsn'].'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['gross'].'</td>';
         $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$state_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$state_tax.'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">'.($central_tax+$state_tax).'</td>';
 $html .= '</tr>';
 $hsn_total_gross+=$I_value['gross'];
$hsn_total_central+=$central_tax;
$hsn_total_state+=$state_tax;
$hsn_total_all+=($central_tax+$state_tax);
}


 
        $html .= '<tr>';
       
 $html .= '</tr>';
          $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">Total</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_gross.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_central.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_state.'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_all.'</td>';
 $html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';

}
if($check_irate)
        {

        $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td rowspan="2" style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">HSN / SAC</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Taxable Value</td>';
         $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Central Tax</td>';
        
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">Total</td>';
 $html .= '</tr>';


 $html .= '<tr>';
    
      
          $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
      
        
 $html .= '</tr>';
$hsn_total_gross=$hsn_total_central=$hsn_total_state=$hsn_total_all=0;

       foreach ($add_items_manage as $key => $I_value) {
        if($I_value['irate']!='' && $I_value['irate']!='0')
        {
$state_tax_rate=$central_tax_rate=$I_value['irate'];
        }
        else
        {
          $central_tax_rate=$I_value['crate'];
          $state_tax_rate=$I_value['srate'];
        }
        $central_tax=($I_value['gross']*$central_tax_rate)/100;
        $state_tax=($I_value['gross']*$state_tax_rate)/100;
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['hsn'].'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['gross'].'</td>';
         $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax.'</td>';
      
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">'.($central_tax).'</td>';
 $html .= '</tr>';
 $hsn_total_gross+=$I_value['gross'];
$hsn_total_central+=$central_tax;
$hsn_total_state+=$state_tax;
$hsn_total_all+=($central_tax);
}
        $html .= '<tr>';
       
 $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">Total</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_gross.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_central.'</td>';
        //$html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
       
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_all.'</td>';
 $html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
}

    $html .= '<br/>';

    if($invoice_data[0]['n_b']!='0')
    {
    $html .= '<div id="left_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;"> '.$invoice_data[0]['n_b'].'</div>';
    }
    $html .= '</div>';

    $html .= '<div id="right_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
    $html .= '</div>';

    $mpdf->WriteHTML($html);
    $mpdf->Output();
  }

  public function get_date_interval($from,$to)
  {

     $start = $first=$month = strtotime($from);
$end = $last=strtotime($to);

$firstmonth=date('M',$month);
$firstyear=date('Y',$month);
  $date_one = explode('-', $from);
  $date_two = explode('-', $to);
$firstday=date('d',$month);
$firstmonthday=cal_days_in_month(CAL_GREGORIAN, $date_one[1], $firstyear)-$firstday;

$lastmonth=date('M',$end);
$lastyear=date('Y',$end);
$lastday=$lastmonthday=date('d',$end);
$datearray=array();

if($firstmonth==$lastmonth && $firstyear==$lastyear)
{
$at['startdate']=$from;
$at['enddate']=$to;
$datearray[]=$at;
return $datearray;
}

while($month <= $end)
{
     //echo date('d-M-Y', $month);
  $date_array=array();
  $datehere=explode("-",date('d-m-Y',$month));
     

     if( ($datehere[0]==$date_one[0]) && ($datehere[1]==$date_one[1]) &&  ($datehere[2]==$date_one[2]) )
     {
      $date_array['startdate']=date('d-m-Y', $month);
      $month = strtotime("+".$firstmonthday." days", $month);
      $date_array['enddate']=date('d-m-Y', $month);
          $month = strtotime("+1 days", $month);
      if($month>$last)
      {
        //echo 'jjj';exit;
         $month = strtotime("+".$lastmonthday." days", $month);
      $date_array['enddate']=date('d-m-Y', strtotime("-1 days",$month) );
       $month = strtotime("+1 days", $month); 
      }
   
      }
     
     
     else if(($datehere[1]==$date_two[1]) &&  ($datehere[2]==$date_two[2]))
     {
      $date_array['startdate']=date('d-m-Y', $month);
     $month = strtotime("+".$lastmonthday." days", $month);
      $date_array['enddate']=date('d-m-Y', strtotime("-1 days",$month) );
       $month = strtotime("+1 days", $month); 

      
     }
     else
     {
      $date_array['startdate']=date('d-m-Y', $month);
      $month = strtotime("+1 month", $month);
      $date_array['enddate']=date('d-m-Y', strtotime("-1 days",$month) );
     }

     $datearray[]=$date_array;
     
     //echo "<br/>";
}
return $datearray;

  }

  
  public function data_display_vat_sales_and_purchase_repo($data)
  {
ini_set('max_execution_time','20000');


$result=array();
$date_intarvals=$this->get_date_interval($data['from'],$data['to']);
$for=$data['for_'];
$all_gross_=$all_vat_=$all_cst_=$all_total_=0;

$all_purchase_gross_=$all_purchase_vat_=$all_purchase_cst_=$all_purchase_total_=0;


$current_date=date("d-m-Y");
    $xlsxUrl="files/GstSalesTax/vatsalesandpurchasereport_".$current_date.".xlsx";


 include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
      $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Sales Gross');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Sales VAT');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Sales CST');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Sales Total');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Purchase Gross');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Purchase VAT');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Purchase CST');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Purchase Total');
     
//print_r($date_intarvals);exit;

foreach($date_intarvals as $date_intarval)
{
  $count=$count+1;
$res=array();
      $date_one = explode('-', $date_intarval['startdate']);
    $date_two = explode('-', $date_intarval['enddate']);
    $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    $invoices = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['for_'].'" AND `dalate_` = 0 AND tax_type!="1"');

    //echo 'SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['for_'].'" AND `dalate_` = 0 AND tax_type!="1"';exit;
 $all_gross=$all_vat=$all_cst=$all_total=0;
 

  $res['date']=date("M-Y",strtotime($date_intarval['startdate']));
  //echo count($invoices);echo "<br/>";
    foreach($invoices as $invoice)
    {
      $invoice_data_get=$this->invoice_data_get($invoice['rand_code']);

      //echo $invoice_data_get;echo "<br/>";
      $all_gross+=$invoice_data_get;

      $all_vat+= ($invoice['sales_tax'] / 100) * $invoice_data_get;
if($invoice['sales_tax']>0)
{
$invoice['cst']=0;
}
     
      $all_cst+= ($invoice['cst'] / 100) * $invoice_data_get;
      $all_total+=$invoice_data_get+(($invoice['sales_tax'] / 100) * $invoice_data_get)+(($invoice['cst'] / 100) * $invoice_data_get);


    }

     $res['gross']=$all_gross;
      $res['vat']=$all_vat;
      $res['cst']=$all_cst;
      $res['total']=$all_total;
      $all_gross_+=$all_gross;
      $all_vat_+=$all_vat;
      $all_cst_+=$all_cst;
      $all_total_+=$all_total;


     $all_purchase_gross=$all_purchase_vat=$all_purchase_cst=$all_purchase_total=0;

      $purchases = $this->db->select('SELECT * FROM purchase_bill WHERE invoice_date BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['for_'].'" AND `dalate_` = 0  AND (p_b_id<=0 or type="old")  ');


 $all_purchase_gross=$all_purchase_vat=$all_purchase_cst=$all_purchase_total=0;

  
    foreach($purchases as $purchase)
    {
      $purchase_data_get=$this->purchase_data_get($purchase['rand_code']);
      $all_purchase_gross+=$purchase_data_get;

      $all_purchase_vat+= ($purchase['vat'] / 100) * $purchase_data_get;

       if($purchase['vat']>0)
      {
    $purchase['cst']=0;
      }
      $all_purchase_cst+= ($purchase['cst'] / 100) * $purchase_data_get;
      $all_purchase_total+=$purchase_data_get+(($purchase['vat'] / 100) * $purchase_data_get)+(($purchase['cst'] / 100) * $purchase_data_get);


    }

     $res['purchase_gross']=$all_purchase_gross;
      $res['purchase_vat']=$all_purchase_vat;
      $res['purchase_cst']=$all_purchase_cst;
      $res['purchase_total']=$all_purchase_total;
      $all_purchase_gross_+=$all_purchase_gross;
      $all_purchase_vat_+=$all_purchase_vat;
      $all_purchase_cst_+=$all_purchase_cst;
      $all_purchase_total_+=$all_purchase_total;
      $res['xlsxUrl']=$xlsxUrl;
$result[]=$res;


 $objPHPExcel->getActiveSheet()->SetCellValue('A'.$count, $res['date']);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$count, $res['gross']);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$count, $res['vat']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$count, $res['cst']);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$count, $res['total']);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$count, $res['purchase_gross']);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$count, $res['purchase_vat']);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$count, $res['purchase_cst']);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$count, $res['purchase_total']);
}

$count=$count+2;

  $objPHPExcel->getActiveSheet()->SetCellValue('B'.$count, $all_gross_);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$count, $all_vat_);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$count, $all_cst_);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$count, $all_total_);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$count, $all_purchase_gross_);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$count, $all_purchase_vat_);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$count, $all_purchase_cst_);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$count, $all_purchase_total_);
  //exit;    
$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save($xlsxUrl);
echo json_encode($result);
}

public function data_display_sales_and_purchase_repo($data)
  {
ini_set('max_execution_time','20000');

$current_date=date("d-m-Y");
    $xlsxUrl="files/GstSalesTax/gstsalesandpurchasereport_".$current_date.".xlsx";

$result=array();
$date_intarvals=$this->get_date_interval($data['from'],$data['to']);
$for=$data['for_'];


 include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
      $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'GST Sales Gross');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'GST Sales IGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'GST Sales CGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'GST Sales SGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'GST Sales Nill Tax');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'GST Sales Total');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'GST Purchase Gross');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'GST Purchase IGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'GST Purchase CGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'GST Purchase SGST');
      $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'GST Purchase Total');

       $all_gross_=$all_iamount_=$all_camount_=$all_samount_=$all_total_=0;
       $all_purchase_gross_=$all_purchase_iamount_=$all_purchase_camount_=$all_purchase_samount_=$all_purchase_total_=0;
foreach($date_intarvals as $date_intarval)
{
  $count=$count+1;
  $res=array();
  $all_gross=$all_iamount=$all_camount=$all_samount=$all_total=0;

  $all_purchase_gross=$all_purchase_iamount=$all_purchase_camount=$all_purchase_samount=$all_purchase_total=0;
    $date_one = explode('-', $date_intarval['startdate']);
    $date_two = explode('-', $date_intarval['enddate']);

  
      $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];

    $sql="SELECT rand_code FROM `save_invoice_bill_business_terms`  WHERE  save_invoice_bill_business_terms.`date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND  save_invoice_bill_business_terms.tax_type='1' AND   save_invoice_bill_business_terms.`for` = '".$data['for_']."' AND save_invoice_bill_business_terms.dalate_!='1'";

    $invoices=$this->db->SELECT($sql);
    foreach($invoices as $invoice)
    {
      $arr=$this->invoice_data_get_gst($invoice['rand_code']);
     $all_gross+=$arr['sum'];
     $all_iamount+=$arr['sum_iamount'];
     $all_camount+=$arr['sum_camount'];
     $all_samount+=$arr['sum_samount'];
     $all_total+=$arr['grand_total'];
    }
    $res['date']=date("d-M-Y",strtotime($date_intarval['startdate'])).' to '.date("d-M-Y",strtotime($date_intarval['enddate']));

    $res['date']=date("M-Y",strtotime($date_intarval['startdate']));
$res['gross']=$all_gross;
  $res['iamount']=$all_iamount;
  $res['camount']=$all_camount;
  $res['samount']=$all_samount;
  $res['total']=$all_total;



    $sql="SELECT rand_code FROM `purchase_bill`  WHERE  purchase_bill.`date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND  p_b_id>0 AND purchase_bill.type!='old' AND   purchase_bill.`for` = '".$data['for_']."'";

    $purchases=$this->db->SELECT($sql);
    foreach($purchases as $purchase)
    {
      $arr=$this->invoice_data_get_gst($purchase['rand_code']);
     $all_purchase_gross+=$arr['sum'];
     $all_purchase_iamount+=$arr['sum_iamount'];
     $all_purchase_camount+=$arr['sum_camount'];
     $all_purchase_samount+=$arr['sum_samount'];
     $all_purchase_total+=$arr['grand_total'];
    }
    
$res['purchase_gross']=$all_purchase_gross;
  $res['purchase_iamount']=$all_purchase_iamount;
  $res['purchase_camount']=$all_purchase_camount;
  $res['purchase_samount']=$all_purchase_samount;
  $res['purchase_total']=$all_purchase_total;
$res['xlsxUrl']=$xlsxUrl;

$all_total_+=$all_total;
$all_iamount_+=$all_iamount;
$all_camount_+=$all_camount;
$all_samount_+=$all_samount;
$all_gross_+=$all_gross;

$all_purchase_total_+=$all_purchase_total;
$all_purchase_iamount_+=$all_purchase_iamount;
$all_purchase_camount_+=$all_purchase_camount;
$all_purchase_samount_+=$all_purchase_samount;
$all_purchase_gross_+=$all_purchase_gross;

$result[]=$res;

  $objPHPExcel->getActiveSheet()->SetCellValue('A'.$count, $res['date']);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$count, $res['gross']);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$count, $res['iamount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$count, $res['camount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$count, $res['samount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$count, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$count, $res['total']);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$count, $res['purchase_gross']);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$count, $res['purchase_iamount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$count, $res['purchase_camount']);
      
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$count, $res['purchase_samount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('L'.$count, $res['purchase_total']);

}
$count=$count+2;

  $objPHPExcel->getActiveSheet()->SetCellValue('B'.$count, $all_gross_);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$count, $all_iamount_);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$count, $all_camount_);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$count, $all_samount_);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$count, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$count, $all_total_);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$count, $all_purchase_gross_);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$count, $all_purchase_iamount_);
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$count, $all_purchase_camount_);
      
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$count, $all_purchase_samount_);
      $objPHPExcel->getActiveSheet()->SetCellValue('L'.$count, $all_purchase_total_);

$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save($xlsxUrl);
/*foreach($date_intarvals as $date_intarval)
{

$res=array();

    $date_one = explode('-', $date_intarval['startdate']);
    $date_two = explode('-', $date_intarval['enddate']);

  
      $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    


  $sql = "SELECT sum(add_items_manage.iamount) as iamount,sum(add_items_manage.camount) as camount,sum(add_items_manage.samount) as samount,sum(add_items_manage.gross) as gross FROM `save_invoice_bill_business_terms`  left outer join add_items_manage on add_items_manage.rad_code=save_invoice_bill_business_terms.rand_code WHERE  save_invoice_bill_business_terms.`date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND  save_invoice_bill_business_terms.tax_type='1' AND   save_invoice_bill_business_terms.`for` = '".$data['for_']."' group by save_invoice_bill_business_terms.for";


  $invoice=$this->db->SELECT($sql);
  $res['date']=date("d-M-Y",strtotime($date_intarval['startdate'])).' to '.date("d-M-Y",strtotime($date_intarval['enddate']));
if(count($invoice)>0)
{
  $res['gross']=$invoice[0]['gross'];
  $res['iamount']=$invoice[0]['iamount'];
  $res['camount']=$invoice[0]['camount'];
  $res['samount']=$invoice[0]['samount'];
  $res['total']=$invoice[0]['gross']+$invoice[0]['iamount']+$invoice[0]['camount']+$invoice[0]['samount'];
}
else
{
  $res['gross']=0;
  $res['iamount']=0;
  $res['camount']=0;
  $res['samount']=0;
  $res['total']=0;

}

    $sql = "SELECT sum(add_items_manage.iamount) as iamount,sum(add_items_manage.camount) as camount,sum(add_items_manage.samount) as samount,sum(add_items_manage.gross) as gross FROM `purchase_bill`  left outer join add_items_manage on add_items_manage.rad_code=purchase_bill.rand_code WHERE  purchase_bill.`date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND  purchase_bill.type!='old' AND   purchase_bill.`for` = '".$data['for_']."' group by purchase_bill.for";

 $purchase=$this->db->SELECT($sql);


  if(count($purchase)>0)
{
  $res['purchase_gross']=$purchase[0]['gross'];
  $res['purchase_iamount']=$purchase[0]['iamount'];
  $res['purchase_camount']=$purchase[0]['camount'];
  $res['purchase_samount']=$purchase[0]['samount'];
  $res['purchase_total']=$purchase[0]['gross']+$purchase[0]['iamount']+$purchase[0]['camount']+$purchase[0]['samount'];
}
else
{
  $res['purchase_gross']=0;
  $res['purchase_iamount']=0;
  $res['purchase_camount']=0;
  $res['purchase_samount']=0;
  $res['purchase_total']=0;

}
$result[]=$res;

}*/

echo json_encode($result);
  }
 function get_invoice_data_get_gst($value)
  {
    $res=$this->db->select('select * from total where rad_code="'.$value.'"');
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

   public function new_data_display_sales_repo($data)
  {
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


  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";

      
      //echo $sql;exit;

  include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
      $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Company name');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'GST Number');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Invoice Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Invoice No');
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
        $clm=2;
        $grand_total_amount=$grand_gross_amount=$grand_igst=$grand_cgst=$grand_sgst=0;
        foreach($invoices as $key=>$value)
        {
  

          if( ($data['payment_type']=='IMPS' && strtoupper($value['payment_type'])=='IMPS') || ($data['payment_type']=='CHEQUE' && strtoupper($value['payment_type'])=='CHEQUE') || ($data['payment_type']=='CASH' && strtoupper($value['payment_type'])=='CASH')  || ($data['payment_type']=='CREDIT' && strtoupper($value['payment_type'])=='CREDIT') || ($data['payment_type']=='ADVANCE' && strtoupper($value['payment_type'])=='ADVANCE') || ($data['payment_type']=='CREDITCARD' && strtoupper($value['payment_type'])=='CREDITCARD') || ($data['payment_type']=='DEBITCARD' && strtoupper($value['payment_type'])=='DEBITCARD') || ($data['payment_type']=='NEFT' && strtoupper($value['payment_type'])=='NEFT') || ($data['payment_type']=='ALL' ) )
          {

          
          $invoice_data_get_ = $this->get_invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              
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

if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
            $yrdata= strtotime($date_time_[0]);
    $date_here= date('d-M-Y', $yrdata);   
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_number":"'.$company_name['gst_number'].'", ';
      $json .= '"date_":"'.$date_here.'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"invoice_no":"'.$in.'", ';
    
      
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
      else {
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'BHERU');
      }
      $json.='"gross_amount":"'.round($invoice_data_get_['sum'],2).'",';
      $json.='"total_amount":"'.round($invoice_data_get_['grand_total'],2).'",';
      $json.='"igst":"'.round($invoice_data_get_['sum_iamount'],2).'",';
      $json.='"cgst":"'.round($invoice_data_get_['sum_camount'],2).'",';
      $json.='"sgst":"'.round($invoice_data_get_['sum_samount'],2).'",';
      $json.='"received_amount":"'.$amount_given.'",';
      $json.='"balance_amount":"'.$balance_amount.'",';
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';
$grand_total_amount=$grand_total_amount+$invoice_data_get_['grand_total'];
$grand_gross_amount=$grand_gross_amount+$invoice_data_get_['sum'];
$grand_igst=$grand_igst+$invoice_data_get_['sum_iamount'];
$grand_cgst=$grand_cgst+$invoice_data_get_['sum_camount'];
$grand_sgst=$grand_sgst+$invoice_data_get_['sum_samount'];

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$clm, $company_name['company_name']);

      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$clm, $company_name['gst_number']);

      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$clm, $date_here);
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
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$clm, $grand_gross_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$clm, $grand_igst);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$clm, $grand_cgst);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$clm, $grand_sgst);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$clm, $grand_total_amount);

      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/finalSalesReport_".$current_date.".xlsx");
        $json.=']';
        echo $json;
  }


  public function data_display_sales_repo($data)
  {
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


  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";

      
      //echo $sql;exit;

  include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
      $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Company name');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'GST Number');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Invoice Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Invoice No');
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
        $clm=2;
        $grand_total_amount=$grand_gross_amount=$grand_igst=$grand_cgst=$grand_sgst=0;
        foreach($invoices as $key=>$value)
        {
  

          if( ($data['payment_type']=='IMPS' && strtoupper($value['payment_type'])=='IMPS') || ($data['payment_type']=='CHEQUE' && strtoupper($value['payment_type'])=='CHEQUE') || ($data['payment_type']=='CASH' && strtoupper($value['payment_type'])=='CASH')  || ($data['payment_type']=='CREDIT' && strtoupper($value['payment_type'])=='CREDIT') || ($data['payment_type']=='ADVANCE' && strtoupper($value['payment_type'])=='ADVANCE') || ($data['payment_type']=='CREDITCARD' && strtoupper($value['payment_type'])=='CREDITCARD') || ($data['payment_type']=='DEBITCARD' && strtoupper($value['payment_type'])=='DEBITCARD') || ($data['payment_type']=='NEFT' && strtoupper($value['payment_type'])=='NEFT') || ($data['payment_type']=='ALL' ) )
          {

          
          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              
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

if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
            $yrdata= strtotime($date_time_[0]);
    $date_here= date('d-M-Y', $yrdata);   
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_number":"'.$company_name['gst_number'].'", ';
      $json .= '"date_":"'.$date_here.'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"invoice_no":"'.$in.'", ';
    
      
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
       else {
        $json .= '"for_":"DAS", ';
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$clm, 'BHERU');
      }
      $json.='"gross_amount":"'.round($invoice_data_get_['sum'],2).'",';
      $json.='"total_amount":"'.round($invoice_data_get_['grand_total'],2).'",';
      $json.='"igst":"'.round($invoice_data_get_['sum_iamount'],2).'",';
      $json.='"cgst":"'.round($invoice_data_get_['sum_camount'],2).'",';
      $json.='"sgst":"'.round($invoice_data_get_['sum_samount'],2).'",';
      $json.='"received_amount":"'.$amount_given.'",';
      $json.='"balance_amount":"'.$balance_amount.'",';
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';
$grand_total_amount=$grand_total_amount+$invoice_data_get_['grand_total'];
$grand_gross_amount=$grand_gross_amount+$invoice_data_get_['sum'];
$grand_igst=$grand_igst+$invoice_data_get_['sum_iamount'];
$grand_cgst=$grand_cgst+$invoice_data_get_['sum_camount'];
$grand_sgst=$grand_sgst+$invoice_data_get_['sum_samount'];

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$clm, $company_name['company_name']);

      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$clm, $company_name['gst_number']);

      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$clm, $date_here);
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
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$clm, $grand_gross_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$clm, $grand_igst);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$clm, $grand_cgst);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$clm, $grand_sgst);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$clm, $grand_total_amount);

      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/finalSalesReport_".$current_date.".xlsx");
        $json.=']';
        echo $json;
  }

public function get_pending_payment($c_d_id)
  {

  }

  function Download_Excel_customer_wise_all_reports($data){

    include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Invoice No');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Invoice Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Pending Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Due On');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Over Due By Days');
      

    
    $date_one = explode('-', $data['from']);
    $date_two = explode('-', $data['to']);
    $c_d_id=$data['c_d_id'];
    $for=$data['for_'];
    if($data['from']!='' && $data['to']!='')
    {
      $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    }
    

      if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";
}

//echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
        $count=1;
        $total_grand_amount=$total_grand_received_amount=$total_grand_balance_amount=0;
        //exit;
        foreach($invoices as $key=>$value)
        {

          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      $yrdata= strtotime($date_time_[0]);
    $date= date('d-M-Y', $yrdata);

      $date1=date_create($date_time_[0]);
$date2=date_create(date('Y-m-d'));
$diff=date_diff($date1,$date2);

 if($value['tax_type']==1)
{
$all_total=$invoice_data_get_['grand_total'];

//continue;
}
else
{
  //$value['num_form']=$value['num_form'].'old';
  $invoice_data_get_vat = $this->invoice_data_get($value['rand_code']);
  if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_vat;
      
        $invoice_data_get_chack = $invoice_data_get_vat+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      if($value['sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_vat;
        
        $invoice_data_get_chack = $invoice_data_get_vat+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      $all_total=$invoice_data_get_chack_;
}
              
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
              else
              {
                $amount_given=$all_total;
              }
              

$amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($all_total),2)-round($amount_given,2));
              //$balance_amount=$invoice_data_get_['grand_total']-$amount_given;
              $total_grand_amount=$total_grand_amount+$all_total;

              
              $total_grand_balance_amount=$total_grand_balance_amount+$balance_amount;


              $cm = $count++;
          $ccm = $cm+1;
if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
          
      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $date);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $in);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, round($all_total,2));
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, round($balance_amount,2));
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $date);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $diff->format("%R%a days"));
      

          }


      if($total_grand_amount>0)
      {
        $objPHPExcel->getActiveSheet()->SetCellValue('B'.($ccm+1),"TOTAL");
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.($ccm+1), $total_grand_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.($ccm+1), $total_grand_balance_amount);
      

      }

             
//exit;
      
  
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/GstSalesTaxAll_".date("d-m-Y").".xlsx");
    return "files/GstSalesTax/GstSalesTaxAll_".date("d-m-Y").".xlsx";
    /*$json .= ']';
    echo $json;*/

  }

  function Download_Excel_customer_wise_payment_pending_reports($data){

    include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Invoice No');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Invoice Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Pending Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Due On');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Over Due By Days');
      

    
    $date_one = explode('-', $data['from']);
    $date_two = explode('-', $data['to']);
    $c_d_id=$data['c_d_id'];
    $for=$data['for_'];
    if($data['from']!='' && $data['to']!='')
    {
      $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    }
    

      if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND   `for` = '".$data['for_']."'";
}

//echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
        $count=1;
        $total_grand_amount=$total_grand_received_amount=$total_grand_balance_amount=0;
        //exit;
        foreach($invoices as $key=>$value)
        {

          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      $yrdata= strtotime($date_time_[0]);
    $date= date('d-M-Y', $yrdata);

      $date1=date_create($date_time_[0]);
$date2=date_create(date('Y-m-d'));
$diff=date_diff($date1,$date2);


 if($value['tax_type']==1)
{
$all_total=$invoice_data_get_['grand_total'];

//continue;
}
else
{
  //$value['num_form']=$value['num_form'].'old';
  $invoice_data_get_vat = $this->invoice_data_get($value['rand_code']);
  if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_vat;
      
        $invoice_data_get_chack = $invoice_data_get_vat+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      if($value['sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_vat;
        
        $invoice_data_get_chack = $invoice_data_get_vat+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      $all_total=$invoice_data_get_chack_;
}
              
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
              else
              {
                $amount_given=$all_total;
              }
              

$amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($all_total),2)-round($amount_given,2));
              //$balance_amount=$invoice_data_get_['grand_total']-$amount_given;
           
               if($balance_amount>0)
               {
   $total_grand_amount=$total_grand_amount+$all_total;

              
              $total_grand_balance_amount=$total_grand_balance_amount+$balance_amount;
                $cm = $count++;
          $ccm = $cm+1;

          if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $date);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $in);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, round($all_total,2));
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, round($balance_amount,2));
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $date);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $diff->format("%R%a days"));

               }

              
      

          }


      if($total_grand_amount>0)
      {
        $objPHPExcel->getActiveSheet()->SetCellValue('B'.($ccm+1),"TOTAL");
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.($ccm+1), $total_grand_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.($ccm+1), $total_grand_balance_amount);
      

      }

             
//exit;
      
  
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/GstSalesTaxPendingPayment_".date("d-m-Y").".xlsx");
    return "files/GstSalesTax/GstSalesTaxPendingPayment_".date("d-m-Y").".xlsx";
    /*$json .= ']';
    echo $json;*/

  }

public function data_display_customer_wise_all_reports($data)
  {
ini_set('max_execution_time','2000M');
$xlsxUrl=$this->Download_Excel_customer_wise_all_reports($data);
    //$xlsxUrl='';
          $c_d_id=$data['c_d_id'];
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
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."'  AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."'  AND   `for` = '".$data['for_']."'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              $yrdata= strtotime($date_time_[0]);
    $date= date('d-M-Y', $yrdata);


    if($value['tax_type']==1)
{
$all_total=$invoice_data_get_['grand_total'];

//continue;
}
else
{
  //$value['num_form']=$value['num_form'].'old';
  $invoice_data_get_vat = $this->invoice_data_get($value['rand_code']);
  if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_vat;
      
        $invoice_data_get_chack = $invoice_data_get_vat+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      if($value['sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_vat;
        
        $invoice_data_get_chack = $invoice_data_get_vat+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      $all_total=$invoice_data_get_chack_;
}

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
              else
              {
                $amount_given=$all_total;
              }
              
              $amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($all_total),2)-round($amount_given,2));
              
                $date1=date_create($date_time_[0]);
$date2=date_create(date('Y-m-d'));
$diff=date_diff($date1,$date2);
if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
                   if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"date_":"'.$date.'", ';
      $json .= '"invoice_no":"'.$in.'", ';
      $json .= '"invoice_amount":"'.round($all_total,2).'", ';
      $json .= '"pending_amount":"'.round($balance_amount,2).'", ';
      $json .= '"due_on":"'.$date.'", ';
      $json .= '"overdue_by_days":"'.$diff->format("%R%a days").'", ';
    
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
      }
    
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';
               
              
      

        }
        $json.=']';
        echo $json;
  }
  public function data_display_customer_wise_payment_pending_reports($data)
  {
ini_set('max_execution_time','2000M');
$xlsxUrl=$this->Download_Excel_customer_wise_payment_pending_reports($data);
    //$xlsxUrl='';
          $c_d_id=$data['c_d_id'];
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
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND    `for` = '".$data['for_']."' AND dalate_!='1'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);

      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              $yrdata= strtotime($date_time_[0]);
    $date= date('d-M-Y', $yrdata);
if($value['tax_type']==1)
{
$all_total=$invoice_data_get_['grand_total'];

//continue;
}
else
{
  //$value['num_form']=$value['num_form'].'old';
  $invoice_data_get_vat = $this->invoice_data_get($value['rand_code']);
  if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_vat;
      
        $invoice_data_get_chack = $invoice_data_get_vat+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      if($value['sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['sales_tax'] / 100) * $invoice_data_get_vat;
        
        $invoice_data_get_chack = $invoice_data_get_vat+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
        
      }

      $all_total=$invoice_data_get_chack_;
}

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
              else
              {
                $amount_given=$all_total;
              }
              
              $amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($all_total),2)-round($amount_given,2));
               if($balance_amount>0)
               {
                $date1=date_create($date_time_[0]);
$date2=date_create(date('Y-m-d'));
$diff=date_diff($date1,$date2);
                   if (!$first) { $json .=  ','; } else { $first = false; }

                   if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"date_":"'.$date.'", ';
      $json .= '"invoice_no":"'.$in.'", ';
      $json .= '"invoice_amount":"'.round($all_total,2).'", ';
      $json .= '"pending_amount":"'.round($balance_amount,2).'", ';
      $json .= '"due_on":"'.$date.'", ';
    
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
      }
    
      $json.='"overdue_by_days":"'.$diff->format("%R%a days").'",';
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';
               }
              
      

        }
        $json.=']';
        echo $json;
  }

  function invoice_rate_get($value)
  {
    $add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$value.'" ');
    $rate=0;
    if(count($add_items_manage)>0)
    {

    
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
  }
        return $rate;

  }

  public function new_data_display_B2B_repo($data)
  {
    ini_set('max_execution_time','20000');
      include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Invoice No');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Invoice Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Invoice Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Place Of Supply');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Reverse Charge');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Invoice Type');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'E-Commerce GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Rate');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Taxable Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Cess Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'For');


//$xlsxUrl=$this->Download_Excel_B2B_Report($data);
$todate=date('d-m-Y');
    $xlsxUrl="files/GstSalesTax/B2BReports_".$todate.".xlsx";
          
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
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE   tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        $ccm=2;
        $total_invoice_value=$total_taxable_value=0;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->get_invoice_data_get_gst($value['rand_code']);
      $rate_=$this->invoice_rate_get($value['rand_code']);
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
      $date_time__ = explode('-', $date_time_[0]);
      if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
              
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
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              

              $balance_amount=$invoice_data_get_['grand_total']-$amount_given;
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_in":"'.$company_name['gst_number'].'", ';

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $company_name['gst_number']);

      $json .= '"ecommerce_gst_in":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm,'');
      $json .= '"cess_amount":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm,'');
      $json .= '"reverse_charge":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm,'');
      $json .= '"invoice_type":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm,'');
      $json .= '"place_of_supply":"'.$value['place_of_supply'].'", ';

      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $value['place_of_supply']);

      $json .= '"date_":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0]);
      $json .= '"time_":"'.$date_time_[1].'", ';
      
      $json .= '"invoice_no":"'.$in.'", ';
      
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $in);
      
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
      $json.='"invoice_value":"'.$invoice_data_get_['grand_total'].'",';

      $total_invoice_value=$total_invoice_value+$invoice_data_get_['grand_total'];

      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $invoice_data_get_['grand_total']);

      //$json.='"rate":"'.$this->invoice_rate_get($value['rand_code']).'",';
      $json.='"rate":"'.$rate_.'",';
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm,$rate_);
      
      $json.='"taxable_value":"'.($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']).'",';

      $total_taxable_value=$total_taxable_value+($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']);

      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm,($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']));
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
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
    $objWriter->save("files/GstSalesTax/B2BReports_".$todate.".xlsx");

        $json.=']';
        ob_clean();
        echo $json;
  }
public function data_display_B2B_repo($data)
  {
    ini_set('max_execution_time','20000');
      include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Invoice No');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Invoice Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Invoice Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Place Of Supply');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Reverse Charge');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Invoice Type');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'E-Commerce GSTIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Rate');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Taxable Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Cess Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'For');


//$xlsxUrl=$this->Download_Excel_B2B_Report($data);
$todate=date('d-m-Y');
    $xlsxUrl="files/GstSalesTax/B2BReports_".$todate.".xlsx";
          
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
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE   tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        $ccm=2;
        $total_invoice_value=$total_taxable_value=0;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
      $date_time__ = explode('-', $date_time_[0]);
      if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
              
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
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              

              $balance_amount=$invoice_data_get_['grand_total']-$amount_given;
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_in":"'.$company_name['gst_number'].'", ';

      $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $company_name['gst_number']);

      $json .= '"ecommerce_gst_in":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm,'');
      $json .= '"cess_amount":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm,'');
      $json .= '"reverse_charge":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm,'');
      $json .= '"invoice_type":"", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm,'');
      $json .= '"place_of_supply":"'.$value['place_of_supply'].'", ';

      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $value['place_of_supply']);

      $json .= '"date_":"'.$date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0].'", ';
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $date_time__[2].'-'.$date_time__[1].'-'.$date_time__[0]);
      $json .= '"time_":"'.$date_time_[1].'", ';
      
      $json .= '"invoice_no":"'.$in.'", ';
      
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $in);
      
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
      $json.='"invoice_value":"'.$invoice_data_get_['grand_total'].'",';

      $total_invoice_value=$total_invoice_value+$invoice_data_get_['grand_total'];

      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $invoice_data_get_['grand_total']);

      $json.='"rate":"'.$this->invoice_rate_get($value['rand_code']).'",';
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm,$this->invoice_rate_get($value['rand_code']));
      
      $json.='"taxable_value":"'.($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']).'",';

      $total_taxable_value=$total_taxable_value+($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']);

      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm,($invoice_data_get_['sum_iamount']+$invoice_data_get_['sum_camount']+$invoice_data_get_['sum_samount']));
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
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
    $objWriter->save("files/GstSalesTax/B2BReports_".$todate.".xlsx");

        $json.=']';
        echo $json;
  }


  function get_max_invoice_number_by_company($id)
  {
    $max=$this->Invoice_Max_Valus($id);
    $max=$max+1;
  echo $max;
  }
  public function getStates()
  {
$states=array("ANDAMAN AND NICOBAR ISLANDS"=>"35","ANDHRA PRADESH"=>"37","ARUNACHAL PRADESH"=>"12","ASSAM"=>"18","BIHAR"=>"10",
      "CHANDIGARH"=>"04","CHHATTISGARH"=>"22","DADRA AND NAGARHAVELI"=>"26","DAMAN AND DIU"=>"25","DELHI"=>"07","GOA"=>"30","GUJARAT"=>"24","HARYANA"=>"06","HIMACHAL PRADESH"=>"02","JAMMU AND KASHMIR"=>"01","JHARKHAND"=>"20","KARNATAKA"=>"29","KERALA"=>"32","LAKSHADWEEP"=>"31","MADHYA PRADESH"=>"21","MAHARASHTRA"=>"27","MANIPUR"=>"14","MEGHALAYA"=>"17","MIZORAM"=>"15","NAGALAND"=>"13","ODISHA"=>"21","PUDUCHERRY"=>"34","PUNJAB"=>"03","RAJASTHAN"=>"08","SIKKIM"=>"11","TAMILNADU"=>"33","TELENGANA"=>"36","TRIPURA"=>"16","UTTAR PRADESH"=>"09","UTTARAKHAND"=>"05","WEST BENGAL"=>"19","OTHERS"=>"97");
return $states;

  }

  public function getStateCode($state)
  {
    $codes=array("ANDAMANANDNICOBARISLANDS"=>"35","ANDHRAPRADESH"=>"37","ARUNACHALPRADESH"=>"12","ASSAM"=>"18","BIHAR"=>"10",
      "CHANDIGARH"=>"04","CHHATTISGARH"=>"22","DADRAANDNAGARHAVELI"=>"26","DAMANANDDIU"=>"25","DELHI"=>"07","GOA"=>"30","GUJARAT"=>"24","HARYANA"=>"06","HIMACHALPRADESH"=>"02","JAMMUANDKASHMIR"=>"01","JHARKHAND"=>"20","KARNATAKA"=>"29","KERALA"=>"32","LAKSHADWEEP"=>"31","MADHYAPRADESH"=>"21","MAHARASHTRA"=>"27","MANIPUR"=>"14","MEGHALAYA"=>"17","MIZORAM"=>"15","NAGALAND"=>"13","ODISHA"=>"21","PUDUCHERRY"=>"34","PUNJAB"=>"03","RAJASTHAN"=>"08","SIKKIM"=>"11","TAMILNADU"=>"33","TELENGANA"=>"36","TRIPURA"=>"16","UTTARPRADESH"=>"09","UTTARAKHAND"=>"05","WESTBENGAL"=>"19","OTHERTERRITORY"=>"97","OTHERS"=>"97");
    $statename=strtoupper((str_replace(" ", "", trim($state))));
      if(array_key_exists($statename, $codes))
      {
              $code=$codes[$statename];
      }
      else
      {
        $code='97';
      }
      return $code;
  }

  public function add_items_data_update_gst($data){
    /*$postData = array(
          'item_name'=>$data['item_name'],
          'qty'=>$data['qty'],
          'rate'=>$data['rate'],
          'description'=>$data['description'],
          'del_period'=>$data['del_period'],
          'total'=>$data['total'],
          'dis'=>$data['dis'],
          'dis_price'=>$data['dis_price'],
          'with_dis'=>$data['with_dis']
      );  */

     if(!isset($data['Total_amount']))
    {
$data['Total_amount']='';
    }
    if(!isset($data['item_name']))
    {
$data['item_name']=$data['HSN'];
    }
 if(isset($_GET['part_no']))
    {
$part_no=$_GET['part_no'];
    }
    else
    {
      $part_no='';
    }
    $description=mb_convert_encoding($data['Description'],"UTF-8");
      $postData=array(
          
          'item_name'   =>$data['item_name'],
          'qty'     =>$data['Qty'],
          'rate'      =>$data['Rate'],
          'description' =>$description,
          
          'total'     =>$data['Total'],
          'rad_code'    =>$data['rad_code'],
          'dis'     =>$data['Discount'],
          
          'irate'     =>$data['iRate'],
          'iamount'     =>$data['iAmount'],

          'srate'     =>$data['sRate'],
          'samount'     =>$data['sAmount'],

          'crate'     =>$data['cRate'],
          'camount'     =>$data['cAmount'],
          'gross'     =>$data['Gross'],
          'unit'          =>$data['Unit'],
          'hsn'=>$data['HSN'],
          'total_amount'=>$data['Total_amount'],
          'part_no'=>$part_no
          
        );
      //print_r($postData);
      $this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$data['Item_Main_Id']}' ");

      $rad_code=$data['rad_code'];

     $res=$this->db->SELECT("select rad_code,sum(total) as total,sum(camount) as camount,sum(samount) as samount,sum(iamount) as iamount,sum(gross) as gross,sum(total_amount) as total_amount from add_items_manage where rad_code='$rad_code' group by(rad_code) ");
  foreach($res as $rs)
  {
$this->db->update('total', $rs, "`rad_code` = '{$rad_code}' ");
$this->db->update('total_purchase', $rs, "`rad_code` = '{$rad_code}' ");
  }


   $invoice_info=$this->db->select("select num_form from save_invoice_bill_business_terms where rand_code='".$data['rad_code']."'");
               if(count($invoice_info)>0)
               {
                 $this->add_user_activity('Invoice','An Item '.$data['item_name'].' in Invoice No '.$invoice_info[0]['invoice_number'].' has been Updated'); 
               }

               $arr['msg']='Success';
echo json_encode($arr);
    
  }

  public function add_items_data_save_gst($data){
    /*$count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rad_code = "'.$data['rad_code'].'" ');
    
    if(count($count_val) == 0){
      $this->db->insert('add_items_manage',array(
          'item_id'   =>$data['item_id'],
          'item_name'   =>$data['item_name'],
          'qty'     =>$data['qty'],
          'rate'      =>$data['rate'],
          'description' =>$data['description'],
          'del_period'  =>$data['del_period'],
          'total'     =>$data['total'],
          'rad_code'    =>$data['rad_code'],
          'dis'     =>$data['dis'],
          'with_dis'    =>$data['With_Dis'],
          'dis_price'   =>$data['Dis_Price']
        ));
    }else{

      $postData = array(
          'item_id'   =>$data['item_id'],
          'item_name' =>$data['item_name'],
          'qty'     =>$data['qty'],
          'rate'      =>$data['rate'],
          'description' =>$data['description'],
          'del_period'  =>$data['del_period'],
          'total'   =>$data['total'],
          'rad_code'    =>$data['rad_code']
      );  
      $this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$count_val[0]['a_i_m_id']}' ");
      
    }*/
    if(!isset($data['Item_name']))
    {
$data['Item_name']='';

if(isset($data['HSN']))
{
$data['Item_name']=$data['HSN'];
}
    }
     if(!isset($data['Total_amount']))
    {
$data['Total_amount']='';
    }

    if(isset($_GET['part_no']))
    {
$part_no=$_GET['part_no'];
    }
    else
    {
      $part_no='';
    }
    $description=mb_convert_encoding($data['Description'],"UTF-8");
    $this->db->insert('add_items_manage',array(
          
          'item_name'   =>$data['Item_name'],
          'qty'     =>$data['Qty'],
          'rate'      =>$data['Rate'],
          'description' =>$description,
          
          'total'     =>$data['Total'],
          'rad_code'    =>$data['rad_code'],
          'dis'     =>$data['Discount'],
          
          'irate'     =>$data['iRate'],
          'iamount'     =>$data['iAmount'],

          'srate'     =>$data['sRate'],
          'samount'     =>$data['sAmount'],

          'crate'     =>$data['cRate'],
          'camount'     =>$data['cAmount'],
          'gross'     =>$data['Gross'],
          'item_id'       =>$data['item_id'],
          'unit'          =>$data['Unit'],
          'hsn'=>$data['HSN'],
          'total_amount'=>$data['Total_amount'],
          'part_no'=>$part_no
        ));

    if(isset($_GET['edit']))
    {
      $rad_code=$data['rad_code'];

     $res=$this->db->SELECT("select rad_code,sum(total) as total,sum(camount) as camount,sum(samount) as samount,sum(iamount) as iamount,sum(gross) as gross,sum(total_amount) as total_amount from add_items_manage where rad_code='$rad_code' group by(rad_code) ");
  foreach($res as $rs)
  {
$this->db->update('total', $rs, "`rad_code` = '{$rad_code}' ");
$this->db->update('total_purchase', $rs, "`rad_code` = '{$rad_code}' ");
  }



    }
      

       $invoice_info=$this->db->select("select num_form from save_invoice_bill_business_terms where rand_code='".$data['rad_code']."'");
               if(count($invoice_info)>0)
               {
                 $this->add_user_activity('Invoice','An Item '.$data['Item_name'].' in Invoice No '.$invoice_info[0]['invoice_number'].' has been Inserted'); 
               }
               $arr['msg']='Success';
echo json_encode($arr);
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

  
  public function add_items_data_save($data){
    $count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rad_code = "'.$data['rad_code'].'" ');
    
    if(count($count_val) == 0){
      $this->db->insert('add_items_manage',array(
          'item_id'   =>$data['item_id'],
          'item_name'   =>$data['item_name'],
          'qty'     =>$data['qty'],
          'rate'      =>$data['rate'],
          'description' =>$data['description'],
          'del_period'  =>$data['del_period'],
          'total'     =>$data['total'],
          'rad_code'    =>$data['rad_code'],
          'dis'     =>$data['dis'],
          'with_dis'    =>$data['With_Dis'],
          'dis_price'   =>$data['Dis_Price']
        ));
    }else{

      $postData = array(
          'item_id'   =>$data['item_id'],
          'item_name' =>$data['item_name'],
          'qty'     =>$data['qty'],
          'rate'      =>$data['rate'],
          'description' =>$data['description'],
          'del_period'  =>$data['del_period'],
          'total'   =>$data['total'],
          'rad_code'    =>$data['rad_code']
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
      $no=1;
      $data = array();
      $Query = 'SELECT * FROM save_invoice_bill_business_terms WHERE (invoice_number = "'.$Invoice_No.'"  OR num_form = "'.$Invoice_No.'"  OR manually_invoice_number="'.$Invoice_No.'") AND tax_type="1" ';
      //echo $Query;exit;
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
          $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
          if (!$first) { $json .=  ','; } else { $first = false; }
          if($_for_get == 'Delton Air Control'){
            $_for_get_ = 'DAC';
          }elseif($_for_get == 'DELTON PNEUMATICS'){
            $_for_get_ = 'DP';
          }
          elseif($_for_get == 'Delton Automation System'){
            $_for_get_ = 'DAS';
          }
          else
          {
            $_for_get_='BHERU';
          }
          if(trim($value['manually_invoice_number'])=='')
          {
            $in=$value['num_form'];
          }
          else
          {
             $in=$value['manually_invoice_number'];
          }
          $json .= '{ 
            "s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'" , 
            "company_name":"'.$company_name['company_name'].'" , 
            "date_":"'.$date_time_[0].'" , 
            "time_":"'.$date_time_[1].'" , 
            "for_":"'.$_for_get_.'" , 
            "rand_code":"'.$value['rand_code'].'" , 
            "made_it":"'.$value['made_it'].'" ,
            "invoice_number":"'.$in.'",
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
      $no=1;
      $QueryS = "SELECT c_d_id,company_name FROM customer_details WHERE company_name LIKE '%".$Name_Mobile."%' ";
      $sth1 = $this->db->prepare($QueryS);
      $sth1->execute();
      $data_cum = $sth1->fetchAll();
      
      foreach ($data_cum as $value) {
        $Query = "SELECT * FROM save_invoice_bill_business_terms WHERE c_d_id = '".$value['c_d_id']."' AND tax_type='1' ";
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
          $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
          if (!$first) { $json .=  ','; } else { $first = false; }
          if($_for_get == 'Delton Air Control'){
            $_for_get_ = 'DAC';
          }elseif($_for_get == 'DELTON PNEUMATICS'){
            $_for_get_ = 'DP';
          }
          elseif($_for_get == 'Delton Automation System'){
            $_for_get_ = 'DAS';
          }
          else
          {
            $_for_get_='BHERU';
          }
           if(trim($value['manually_invoice_number'])=='')
          {
            $in=$value['num_form'];
          }
          else
          {
             $in=$value['manually_invoice_number'];
          }
          $json .= '{ 
            "s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'" , 
            "company_name":"'.$company_name['company_name'].'" , 
            "date_":"'.$date_time_[0].'" , 
            "time_":"'.$date_time_[1].'" , 
            "for_":"'.$_for_get_.'" , 
            "rand_code":"'.$value['rand_code'].'" , 
            "made_it":"'.$value['made_it'].'" ,
            "invoice_number":"'.$in.'",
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

    $Query = "SELECT * FROM save_invoice_bill_business_terms where tax_type='1' ORDER BY s_i_b_b_t_id DESC ";
    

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
    //$date_time_ = explode('_', $value['date_and_time']);

      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      if (!$first) { $json .=  ','; } else { $first = false; }
if($_for_get == 'Delton Air Control'){
        $_for_get_ = 'DAC';
      }elseif($_for_get == 'DELTON PNEUMATICS'){
        $_for_get_ = 'DP';
      }
      elseif($_for_get == 'Delton Automation System'){
            $_for_get_ = 'DAS';
          }
      else
      {
        $_for_get_='BHERU';
      }
      if(trim($value['manually_invoice_number'])=='')
      {
$in=$value['num_form'];
      }
      else
      {
        $in=$value['manually_invoice_number'];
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
        "invoice_number":"'.$in.'",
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
    public function edit_tax($id)
{
  $info=$this->db->SELECT('select * from save_invoice_bill_business_terms where s_i_b_b_t_id="'.$id.'"');
         $present_place_of_supply=$info[0]['place_of_supply'];
         $present_rand_code=$info[0]['rand_code'];
         
         if(strtoupper($_POST['place_of_supply'])!=strtoupper($present_place_of_supply) )
         {
          $present_items=$this->db->SELECT('select * from add_items_manage where rad_code="'.$present_rand_code.'"');
          foreach ($present_items as $present_item) 
          {
          $a_i_m_id=$present_item['a_i_m_id'];
          $update_array=array();
          if(strtoupper($_POST['place_of_supply'])=='TAMILNADU')
          {
            $update_array['crate']=9;
            $update_array['camount']=(($present_item['gross']*9)/100);

             $update_array['srate']=9;
            $update_array['samount']=(($present_item['gross']*9)/100);

             $update_array['irate']=0;
            $update_array['iamount']=0;

            $this->db->update('add_items_manage', $update_array, "`a_i_m_id` = '{$a_i_m_id}' ");

          }
          else
          {

            $update_array['crate']=0;
            $update_array['camount']=0;

             $update_array['irate']=18;
            $update_array['iamount']=(($present_item['gross']*18)/100);

             $update_array['srate']=0;
            $update_array['samount']=0;

           $this->db->update('add_items_manage', $update_array, "`a_i_m_id` = '{$a_i_m_id}' ");

          }
          }
          
         }
}

  public function Invoice_Update($data){
$this->edit_tax($data['id_']);
    $next=explode("-",$_POST['next_invoice_date']);
    //echo $_POST['next_quotation_date'];exit;
  $next_invoice_date=$next[2].'-'.$next[1].'-'.$next[0];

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
                  'manually_invoice_number'=>$_POST['manually_invoice_number'],
                  'city'=>$city,
                  'state'=>$state,
                  'cheque_number'=>$cheque_number,
                  'cheque_date'=>$cheque_date,
                  'branch'=>$branch,
        'invoice_number'      =>  $data['Bill_Number'],
        'c_d_id'          =>  $data['c_d_id'],
        'date_'           =>  $date_,
        'date_and_time'       =>  $o_t_d,
        'date_dis'          =>  $data['Bill_Date'],
        'Sales_tax'         =>  $data['Sales_Tax'],
        'delivery_challan_no'     =>  $data['Delivery_Challan_No'],
        'lr_no'           =>  $data['L_R_No'],
        'order_no'          =>  $data['Order_No'],
        'for'             =>  $data['For'],
        'despatch_to'         =>  $data['despatch_to'],
        'payment'           =>  $data['payment'],
        'cst'             =>  $data['CST'],
        'on_or_off'         =>  $data['on_or_off'],
        'on_off_code'         =>  $data['on_off_code'],
        'n_b'             =>  $data['N_B'],
        'p_f'           =>  $data['P_and_F'],
        'ed'            =>  $data['ED'],
        'freight'         =>  $data['Freight'],
        'insurance'         =>  $data['Insurance'],
        'order_no_date'       =>  $data['Order_No_Date'],
        'l_r_no_date'       =>  $data['L_R_No_Date'],
        'delivery_challan_no_date'  =>  $data['Delivery_Challan_No_Date'],
        'payment_type'        =>  $payment,
        'credit_date'         =>  $_POST['date_credit'],
        'credit_advance_amount'   =>  $credit_advance_amount,
        'cheque_info'         =>  $cheque_info_credit,
        
        'cheque_amount'       =>$_POST['cheque_amount'],
      'bank_name'                 => $_POST['bank_name'],
      'branch'                 => (isset($_POST['branch'])?$_POST['branch']:''),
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
            'deposited_bank'=>$deposited_bank,  
'place_of_supply'=>$_POST['place_of_supply'],
'bank'=>$_POST['Select_Bank'],
'imps_no'=>(isset($_POST['imps_no'])?$_POST['imps_no']:''),
            'imps_amount'=>(isset($_POST['imps_amount'])?$_POST['imps_amount']:''),
            'imps_date'=>(isset($_POST['imps_date'])?$_POST['imps_date']:''),
            'imps_bank'=>(isset($_POST['imps_bank'])?$_POST['imps_bank']:''),
            'debitcard_amount'=>(isset($_POST['debitcard_amount'])?$_POST['debitcard_amount']:''),
            'debitcard_date'=>(isset($_POST['debitcard_date'])?$_POST['debitcard_date']:''),
            'utr_no'=>(isset($_POST['utr_no'])?$_POST['utr_no']:''),
            'utr_date'=>(isset($_POST['utr_date'])?$_POST['utr_date']:'')
    );
        //print_r($postData);exit;  
        $c_d_id=$data['c_d_id'];   
        $last_id=$this->db->select('select s_i_b_b_t_id from save_invoice_bill_business_terms  where c_d_id="'.$c_d_id.'"  order by s_i_b_b_t_id desc limit 1');   
         if( $last_id[0]['s_i_b_b_t_id']==$data['id_'])
       {
         $postData['next_invoice_date']=$next_invoice_date;

         
          
          $for=$_POST['For'];
          $this->db->query("delete from invoice_remainder where c_d_id='$c_d_id'");

    if($_POST['next_invoice_date']!='')
    {
          
          $remainder=array("c_d_id"=>$c_d_id,"for_"=>$for,"next_date"=>$next_invoice_date);
          $this->db->insert('invoice_remainder',$remainder);
    }
         
       }
    $this->db->update('save_invoice_bill_business_terms', $postData, "`s_i_b_b_t_id` = '{$data['id_']}' ");

    if(trim($data['manually_invoice_number'])=='')
          {
            $in=$data['Bill_Number'];
          }
          else
          {
             $in=$data['manually_invoice_number'];
          }
    $this->add_user_activity('Invoice','A Invoice  with No '.$in.' is Updated');
    
    Session::set('Success' ,'Successfully Changed');
    header('Location:'.URL.'GstSales');
    exit();
  }

  public function Invoice_Delete($id){
    $id_ = explode('---', $id);

    $invoice_info=$this->db->select("select * from save_invoice_bill_business_terms where s_i_b_b_t_id='".$id_[1]."'");
    if(count($invoice_info)>0)
    {

       if(trim($invoice_info[0]['manually_invoice_number'])=='')
          {
            $in=$invoice_info[0]['Bill_Number'];
          }
          else
          {
             $in=$invoice_info[0]['manually_invoice_number'];
          }
$this->add_user_activity('Invoice','A Invoice With No '.$in.' is Deleted');
    }

    $sql = "UPDATE save_invoice_bill_business_terms SET dalate_ = '1' WHERE s_i_b_b_t_id = '".$id_[1]."' AND rand_code = '".$id_[0]."' ";
    $sth = $this->db->prepare($sql);
    $sth->execute();
    
    Session::set('Success','Successfully Delete..');
    header('Location:'.URL.'GstSales');
    exit();
  }

  public function invoice_edit_approval($id){
    $approval = explode('---', $id);
    $invoice_data = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID AND on_off_code = :On_Off_Code',array(':S_I_B_B_T_ID'=>$approval[0],':On_Off_Code'=>$approval[1]));    
    
    if(count($invoice_data) == 0){
      Session::set('Error','Sending Failed Try Again..');
      header('Location:'.URL.'GstSales');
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
      header('Location:'.URL.'GstSales');
      exit();
    }
  }

  public function Invoice_Divijan($id){
    $invoice_data     = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE s_i_b_b_t_id = :S_I_B_B_T_ID',array(':S_I_B_B_T_ID'=>$id));   
    $add_items_manage   = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$invoice_data[0]['rand_code'].'"');
    $count = 0;
    $count_ = '';
    $count_o = 1;
    foreach ($add_items_manage as $value) {
      //echo $value['dis'];
      if($value['dis'] == '0' || $value['dis']==''){
        $count_ += $count;
      }else{
        $count_ += $count_o;
      }
    }
    return $count_;
    //echo $val_count;
  }

  public function Invoice_with_dis_Print($id){
    $type=0;
  $type_text='';
  if(isset($_GET['type']))
  {
    $type=$_GET['type'];
  }
  if($type==1)
  {
    $type_text='( ORIGINAL FOR RECIPIENT )';
  }
  if($type==2)
  {
    $type_text='( DUPLICATE  FOR TRANSPORTATION )';
  }
  if($type==3)
  {
    $type_text='( TRIPLICATE FOR SUPPLIER)';
  }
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

    #header {width: 100%;position:relative;border:1px solid #0f3945;border-bottom:0px;}
      #header .logoleft {float:left;width:32%;display: inline-block;border-bottom:0px;}
      #header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
      #header .heading h1 {font-size:18px;text-align:center;}
      #header .heading p {font-size :14px;margin:5px;}
      #header .detailsright {float:right;width:66%;display:inline-block;border-left:1px solid #0f3945;border-bottom:0px;}
    
    </style>';
    $mpdf->WriteHTML($stylesheet,0);
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->defaultfooterfontsize=12;
    $mpdf->showImageErrors = true; 
    $mpdf->debug = true;
    $mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
    $html = '<br/>';

    
    $html .= '<h1 style="text-align:center;font-size:14px;">TAX INVOICE</h1>';
    if($type_text!='')
    {
      $html .= '<h3 style="text-align:center;">'.$type_text.'</h3>';
    }

    $html .= '<div id="top_div" style="width:100%;">';
    
    $html .= '<div id="header">';

      $html .= '<div class="logoleft">';
      $html .= '<img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px">';
      $html .= '</div>';
      $html .= '<div class="detailsright">';

      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;color:#4B0082">'.$company_details[0]['company_name'].'</p>';
      
      $html .= '<h4 class="fcolor" style="text-align:center;margin:2px;font-size:14px;font-weight:bold;font-family:serif;">'.$company_details[0]['address'].'</h4>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Mobile : '.$company_details[0]['mobile_number'].'</p>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Email : '.$company_details[0]['email'].' <br/> Website  : '.$company_details[0]['web_site'].'</p>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">GST Number: '.$company_details[0]['gst_number'].'</p>';
      
      $html .= '</div>';
      $html .= '<div style="clear:both"></div>';
      $html .= '</div>';

    $html .= '<div id="left_div" style="width:100%;">';
    
    $html .= '<div style="width:100%;border:1px solid #4B0082;">';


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
      if($c_d_value['gst_number']=='')
      {
$c_d_value['gst_number']='UnRegistered';
      }
      $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Party GST No : '.$c_d_value['gst_number'].'</h4>';
      if($c_d_value['mobile_number']!='' && $c_d_value['mobile_number']!='0')
      {
        $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Mobile : '.$c_d_value['mobile_number'].' </h4>';
      }
if($c_d_value['state_code']!='')
{
  //$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> State Code : '.$c_d_value['state_code'].' </h4>';
}
if($invoice_data[0]['place_of_supply']!='')
{
  $place_of_supply_code=$this->getStateCode($invoice_data[0]['place_of_supply']);
  $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Place Of Supply : '.$invoice_data[0]['place_of_supply'].'</h4>';
}
      $html .= '</td>';
      $html .= '</tr>';
      
    }
    $html .= '</tbody>';
    $html .= '</table>';

    $html .= '</div>';

    $html .= '</div>';

    $html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
    $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';
    if(trim($invoice_data[0]['manually_invoice_number'])=='')
          {
            $in=$invoice_data[0]['num_form'];
          }
          else
          {
             $in=$invoice_data[0]['manually_invoice_number'];
          }
    if($invoice_data[0]['ond_or_new'] == 'New'){
      $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$in.'</td>';
    }else{
      $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$in.'</td>';
    }
    
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['date_dis'].'</td>';
      $html .= '</tr>';
      if($invoice_data[0]['delivery_challan_no']!='0' && $invoice_data[0]['delivery_challan_no']!='')
      {
          $html .= '<tr>';
      
      $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">DC No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
    $html .= '</tr>';

      }
      if($invoice_data[0]['order_no']!='0' && $invoice_data[0]['order_no']!='')
      {
          $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['order_no_date'].'</td>';
    $html .= '</tr>';

      }

  if($invoice_data[0]['lr_no']!='0' && $invoice_data[0]['lr_no']!='')
  {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['l_r_no_date'].'</td>';
    $html .= '</tr>';

  }

    if($invoice_data[0]['despatch_to']!='0' && $invoice_data[0]['despatch_to']!='')
    {
      $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['despatch_to'].'</td>';
    
    $html .= '</tr>';

    }

    

    $html .= '<tr>';
    
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';

    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment_type'].'</td>';
    $html .= '</tr>';
    if($invoice_data[0]['payment_type']=="Advance")
    {
      
      $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Advance Payment Type </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['advance_payment_type'].'</td>';
  $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
    $html .= '</tr>';
    }
    //$html.='</table><table style="width:100%;">';
    $payment_type = $invoice_data[0]['payment_type'];
    
        if($payment_type=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Due Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
    $html .= '</tr>';
    }
    elseif($payment_type=="cheque")
    {
      //$cheque_amount=$this->Invoice_with_dis_Print_return($id);
      //$cheque_amount=0;
      $cheque_amount=$invoice_data[0]['cheque_amount'];
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    //$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      /*$html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; */
    }
    elseif($payment_type=="NEFT")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">UTR Date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['utr_date'].'</td>';
    $html .= '</tr>'; 

    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">UTR NO</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['utr_no'].'</td>';

    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_Amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debitcard_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debitcard_date'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="imps")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps no </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_no'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_date'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps bank</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_bank'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="Advance")
    {
      $apt = $invoice_data[0]['advance_payment_type'];
   if($apt=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>';
    }
    elseif($apt=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    //$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      /*$html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; */
    }
    elseif($apt=="NEFT")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">UTR Date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['utr_date'].'</td>';
    $html .= '</tr>'; 

    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">UTR NO</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['utr_no'].'</td>';

    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_Amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debitcard_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debitcard_date'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="imps")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps no </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_no'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_date'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps bank</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_bank'].'</td>';
    $html .= '</tr>'; 
      
      
    }
      
      
    }
    
    
    $html .= '</tbody>';
    $html .= '</table>';



   
$html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Account Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bheru industrial suppliers</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Canara Bank</td>';
        $html .= '</tr>';
       
$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account No</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">120002525799</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account Type</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Current Account</td>';
$html .= '</tr>';

$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Branch</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kilpauk, Chennai</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">IFSC Code</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">CNRB0001650</td>';
$html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
    $html .= '</div>';
    
    $html .= '<br/>';
    $check_unit=$check_irate=$check_srate=$check_crate=false;
    foreach($add_items_manage as $key1 => $I_value)
    {
      if($I_value['unit']=='0')
      {
        
      }
      else
      {
        $check_unit=true;
        break;
      }
    }
    foreach($add_items_manage as $key2 => $I_value)
    {
      if($I_value['crate']=='0' || $I_value['crate']=='')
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
      if($I_value['srate']=='0' || $I_value['srate']=='')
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
      if($I_value['irate']=='0' || $I_value['irate']=='')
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
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
        if($check_unit)
        {
          $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
        }
    

    $html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate('.$invoice_data[0]['price_type'].')</td>';
    
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:2px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
     if($check_irate)
        {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
        }
     if($check_crate)
        {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
        }
         if($check_srate)
        {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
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
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['hsn'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
      if($check_unit)
      {
        $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
      }
      
      $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
        
          $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].'%</td>';
        
          $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';
           if($I_value['irate']=='' || $I_value['irate']=='0')
          {
             $I_value['iamount']='';
          }
             if($I_value['crate']=='' || $I_value['crate']=='0')
          {
             $I_value['camount']='';
          }
             if($I_value['srate']=='' || $I_value['srate']=='0')
          {
             $I_value['samount']='';
          }

          if($check_irate)
        {
        $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
        
        }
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
    $total_discount=$sum_-$sum;
      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
    
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      if($check_unit)
        {
      $html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;"></td>';
    }
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
      
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_discount,2).'/-</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
      $html .= '</tr>'; 
if($check_irate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
if($check_crate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;"></td>';
      $html .= '</tr>';  

      $p_f = '';
      $ed = '';
      if(!empty($invoice_data[0]['p_f'])){
        if($invoice_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          

          $p_f_percentage = $invoice_data[0]['p_f'];
          $p_f_totle_sum = $sum;

          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;

            $pf_symbol='';
    if(is_numeric($invoice_data[0]['p_f']))
    {
 $pf_symbol='%';
    }
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">P&F '.$invoice_data[0]['p_f'].$pf_symbol.'</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }

      if(!empty($invoice_data[0]['ed'])){
        if($invoice_data[0]['ed'] == '0'){
          $ed = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $ed_totle_sum_val = $p_f+$sum;
          $ed_percentage = $invoice_data[0]['ed'];
          $ed_totle_sum = $ed_totle_sum_val;

          $ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
            
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">ED '.$invoice_data[0]['ed'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>'; 
          
          $ed = $ed_new_width;
        }
      }

      
      
      if(!empty($invoice_data[0]['sales_tax'])){
                       if($invoice_data[0]['sales_tax'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'VAT '.$invoice_data[0]['sales_tax'].'%';
        $GstSales_tax_s = $invoice_data[0]['sales_tax'];
      }

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'CST '.$invoice_data[0]['cst'].'%';
        $GstSales_tax_s = $invoice_data[0]['cst'];
      }
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'GST '.$invoice_data[0]['gst'].'%';
        $GstSales_tax_s = $invoice_data[0]['gst'];
      }
}

      $all_get_vals = $p_f+$ed+$sum;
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
if($GstSales_tax!='')
{
  

            $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      if($check_unit)
        {
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
    }
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$GstSales_tax.'</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
       $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      $html .= '</tr>'; 
    }

      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
    
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
    
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">TOTAL</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      $html .= '</tr>'; 

if($check_crate){
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">CGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
          
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>';
          
        }
        if($check_srate){
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">SGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
          
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>';
          
        }
        if($check_irate){
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">IGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
          
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>';
          
        }

      $Freight = '';
      $Insurance = '';
      if(!empty($invoice_data[0]['freight'])){
        if($invoice_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['freight'],2).'/-</td>';
          
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>';
          $Freight = $invoice_data[0]['freight'];
        }
      }

      if(!empty($invoice_data[0]['insurance'])){
        if($invoice_data[0]['insurance'] == '0'){
          $Insurance = '0';
        }else{
          $html .= '<tr>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Insurance</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['insurance'],2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>';
          $Insurance = $invoice_data[0]['insurance'];
        }
      }
      $g_t = $all_get_vals+$new_width_+$Insurance+$Freight+$total_gstamount;
      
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
          $html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;text-align:right;"></td>';
          $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Round Off</td>';
          $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>';
          $border = '';
        }
      $grand_tol = $g_t;
      $html .= '<tr>';  
      $html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'"></td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
    $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      $html .= '</tr>';

    $html .= '</table>';
 if(!$check_irate)
        {

        $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td rowspan="2" style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">HSN / SAC</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Taxable Value</td>';
         $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Central Tax</td>';
        $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">State Tax</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">Total</td>';
 $html .= '</tr>';


 $html .= '<tr>';
    
      
          $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
        
 $html .= '</tr>';
$hsn_total_gross=$hsn_total_central=$hsn_total_state=$hsn_total_all=0;

       foreach ($add_items_manage as $key => $I_value) {
        if($I_value['irate']!='' && $I_value['irate']!='0')
        {
$state_tax_rate=$central_tax_rate=$I_value['irate']/2;
        }
        else
        {
          $central_tax_rate=$I_value['crate'];
          $state_tax_rate=$I_value['srate'];
        }
        $central_tax=($I_value['gross']*$central_tax_rate)/100;
        $state_tax=($I_value['gross']*$state_tax_rate)/100;
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['hsn'].'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['gross'].'</td>';
         $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$state_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$state_tax.'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">'.($central_tax+$state_tax).'</td>';
 $html .= '</tr>';
 $hsn_total_gross+=$I_value['gross'];
$hsn_total_central+=$central_tax;
$hsn_total_state+=$state_tax;
$hsn_total_all+=($central_tax+$state_tax);
}
        $html .= '<tr>';
       
 $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">Total</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_gross.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_central.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_state.'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_all.'</td>';
 $html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
}

if($check_irate)
        {

        $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td rowspan="2" style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">HSN / SAC</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Taxable Value</td>';
         $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Central Tax</td>';
        
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">Total</td>';
 $html .= '</tr>';


 $html .= '<tr>';
    
      
          $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
      
        
 $html .= '</tr>';
$hsn_total_gross=$hsn_total_central=$hsn_total_state=$hsn_total_all=0;

       foreach ($add_items_manage as $key => $I_value) {
        if($I_value['irate']!='' && $I_value['irate']!='0')
        {
$state_tax_rate=$central_tax_rate=$I_value['irate'];
        }
        else
        {
          $central_tax_rate=$I_value['crate'];
          $state_tax_rate=$I_value['srate'];
        }
        $central_tax=($I_value['gross']*$central_tax_rate)/100;
        $state_tax=($I_value['gross']*$state_tax_rate)/100;
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['hsn'].'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['gross'].'</td>';
         $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax.'</td>';
      
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">'.($central_tax).'</td>';
 $html .= '</tr>';
 $hsn_total_gross+=$I_value['gross'];
$hsn_total_central+=$central_tax;
$hsn_total_state+=$state_tax;
$hsn_total_all+=($central_tax);
}
        $html .= '<tr>';
       
 $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">Total</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_gross.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_central.'</td>';
        //$html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
       
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_all.'</td>';
 $html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
}
    $html .= '<br/>';

    if($invoice_data[0]['n_b']!='0')
    {
      $html .= '<div id="left_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;"> '.$invoice_data[0]['n_b'].'</div>';
    }
    
    
    $html .= '</div>';

    $html .= '<div id="right_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
    $html .= '</div>';

    $mpdf->WriteHTML($html);
    $this->add_user_activity('Invoice',' A Invoice with No '.$in.' Pdf is Viewed');
    $mpdf->Output();
  }

public function Invoice_without_dis_Print($id){
  $type=0;
  $type_text='';
  if(isset($_GET['type']))
  {
    $type=$_GET['type'];
  }
  if($type==1)
  {
    $type_text='( ORIGINAL FOR RECIPIENT )';
  }
  if($type==2)
  {
    $type_text='( DUPLICATE  FOR TRANSPORTATION )';
  }
  if($type==3)
  {
    $type_text='( TRIPLICATE FOR SUPPLIER)';
  }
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

     #header {width: 100%;position:relative;border:1px solid #0f3945;border-bottom:0px;}
      #header .logoleft {float:left;width:32%;display: inline-block;border-bottom:0px;}
      #header .heading {float:left;width:65%;border-left:1px solid #000;display:block;}
      #header .heading h1 {font-size:18px;text-align:center;}
      #header .heading p {font-size :14px;margin:5px;}
      #header .detailsright {float:right;width:66%;display:inline-block;border-left:1px solid #0f3945;border-bottom:0px;}
    
    </style>';
    $mpdf->WriteHTML($stylesheet,0);
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->defaultfooterfontsize=12;
    $mpdf->showImageErrors = true; 
    $mpdf->debug = true;
    $mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
    $html = '<br/>';

    
    $html .= '<h1 style="text-align:center;font-size:14px;">TAX INVOICE</h1>';
    if($type_text!='')
    {
      $html .= '<h3 style="text-align:center;">'.$type_text.'</h3>';
    }

    $html .= '<div id="top_div" style="width:100%;">';
      $html .= '<div id="header">';

      $html .= '<div class="logoleft">';
      $html .= '<img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px">';
      $html .= '</div>';
      $html .= '<div class="detailsright">';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;color:#4B0082">'.$company_details[0]['company_name'].'</p>';
      
      $html .= '<h4 class="fcolor" style="text-align:center;margin:2px;font-size:14px;font-weight:bold;font-family:serif;">'.$company_details[0]['address'].'</h4>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Mobile : '.$company_details[0]['mobile_number'].'</p>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">Email : '.$company_details[0]['email'].' <br/> Website  : '.$company_details[0]['web_site'].'</p>';
      $html .= '<p style="text-align:center;margin:2px;font-size:14px;font-weight:bold;">GST Number: '.$company_details[0]['gst_number'].'</p>';
      
      $html .= '</div>';
      $html .= '<div style="clear:both"></div>';
      $html .= '</div>';
    
    $html .= '</div>';

    $html .= '<div id="left_div" style="width:100%;">';
    
    $html .= '<div style="width:100%;border:1px solid #4B0082;">';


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
      if($c_d_value['gst_number']=='')
      {
$c_d_value['gst_number']='UnRegistered';
      }
      $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Party GST No : '.$c_d_value['gst_number'].' </h4>';
      if($c_d_value['mobile_number']!='' && $c_d_value['mobile_number']!='0')
      {
        $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Mobile : '.$c_d_value['mobile_number'].' </h4>';
      }
if($c_d_value['state_code']!='')
{
  //$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> State Code : '.$c_d_value['state_code'].' </h4>';
}
if($invoice_data[0]['place_of_supply']!='')
{
  $place_of_supply_code=$this->getStateCode($invoice_data[0]['place_of_supply']);
  $html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;"> Place Of Supply : '.$invoice_data[0]['place_of_supply'].'</h4>';
}
//$html .= '<h4 style="text-align:right;display:inline-block;float:left;width:40%;">Party GST No : '.$c_d_value['gst_number'].'</h4>';

      $html .= '</td>';
      $html .= '</tr>';
      
    }
    $html .= '</tbody>';
    $html .= '</table>';

    $html .= '</div>';

    $html .= '</div>';

    $html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
    $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';
      if(trim($invoice_data[0]['manually_invoice_number'])=='')
          {
            $in=$invoice_data[0]['num_form'];
          }
          else
          {
             $in=$invoice_data[0]['manually_invoice_number'];
          }
    if($invoice_data[0]['ond_or_new'] == 'New'){
      $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$in.'</td>';
    }else{
      $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;">'.$in.'</td>';
    }
    
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['date_dis'].'</td>';
      $html .= '</tr>';
      if($invoice_data[0]['delivery_challan_no']!='0' && $invoice_data[0]['delivery_challan_no']!='')
      {
          $html .= '<tr>';
      
      $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">DC No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
    $html .= '</tr>';

      }
      if($invoice_data[0]['order_no']!='0' && $invoice_data[0]['order_no']!='')
      {
          $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['order_no_date'].'</td>';
    $html .= '</tr>';

      }

  if($invoice_data[0]['lr_no']!='0' && $invoice_data[0]['lr_no']!='')
  {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['l_r_no_date'].'</td>';
    $html .= '</tr>';

  }

    if($invoice_data[0]['despatch_to']!='0' && $invoice_data[0]['despatch_to']!='')
    {
      $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['despatch_to'].'</td>';
    
    $html .= '</tr>';

    }

    

    $html .= '<tr>';
    
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';

    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment_type'].'</td>';
    $html .= '</tr>';

    if($invoice_data[0]['payment_type']=="Advance")
    {
      
      $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Advance Payment Type </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['advance_payment_type'].'</td>';
  $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;"></td>';

    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;"></td>';
    $html .= '</tr>';
    }
    //$html.='</table><table style="width:100%;">';
    $payment_type = $invoice_data[0]['payment_type'];
    
        if($payment_type=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Due Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
    $html .= '</tr>';
    }
    elseif($payment_type=="cheque")
    {
      //$cheque_amount=$this->Invoice_with_dis_Print_return($id);
      //$cheque_amount=0;
      $cheque_amount=$invoice_data[0]['cheque_amount'];
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$cheque_amount.'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    //$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      /*$html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; */
    }
    elseif($payment_type=="NEFT")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">UTR Date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['utr_date'].'</td>';
    $html .= '</tr>'; 

    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">UTR NO</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['utr_no'].'</td>';

    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      


      
    }
    elseif($payment_type=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_Amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debitcard_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debitcard_date'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="imps")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps no </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_no'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_date'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps bank</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_bank'].'</td>';
    $html .= '</tr>'; 
      
      
    }

    elseif($payment_type=="Advance")
    {
      $apt = $invoice_data[0]['advance_payment_type'];
   if($apt=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>';
    }
    elseif($apt=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    //$html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      /*$html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; */
    }
    elseif($apt=="NEFT")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Bank name</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['bank_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">UTR Date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['utr_date'].'</td>';
    $html .= '</tr>'; 

    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">UTR NO</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['utr_no'].'</td>';

    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_number</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_Amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debitcard_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">debit_card_date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['debitcard_date'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="imps")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps no </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_no'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps date</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_date'].'</td>';
    $html .= '</tr>'; 
    $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">imps amount </td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['imps_amount'].'</td>';
$html .= '<td style="width:25%;padding:5px;border-right:0px;border-top:0px;">imps bank</td>';
    $html .= '<td style="width:25%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['imps_bank'].'</td>';
    $html .= '</tr>'; 
      
      
    }
      
      
    }
    
    
    
    $html .= '</tbody>';
    $html .= '</table>';

    $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    //$html .= '<tr>';
    //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Account Name</td>';
      //  $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bheru industrial suppliers</td>';
        // $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Name</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kotak Mahindra Bank</td>';
        //$html .= '</tr>';
       
       //$html .= '<tr>';
       // $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account No</td>';
       // $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">7512881257</td>';
        // $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account Type</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Current Account</td>';
      //$html .= '</tr>';

       //$html .= '<tr>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Branch</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Chennai Egmore</td>';
         //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">IFSC Code</td>';
        //$html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">KKBK0008513</td>';
     //$html .= '</tr>';
	
	
	 $html .= '<tr>';
    $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Account Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bheru industrial suppliers</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Name</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Canara Bank</td>';
        $html .= '</tr>';
       
$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account No</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">120002525799</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Account Type</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Current Account</td>';
$html .= '</tr>';

$html .= '<tr>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Bank Branch</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">Kilpauk, Chennai</td>';
         $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">IFSC Code</td>';
        $html .= '<td style="width:25%;padding:5px;border-right:0px;border-bottom:0px;">CNRB0001650</td>';
$html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
    $html .= '</div>';
    
    $html .= '<br/>';
    $check_crate=$check_srate=$check_irate=false;
foreach($add_items_manage as $key2 => $I_value)
    {
      if($I_value['crate']=='0' || $I_value['crate']=='')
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
      if($I_value['srate']=='0' || $I_value['srate']=='')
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
      if($I_value['irate']=='0' || $I_value['irate']=='')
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
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">HSN</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit</td>';
    $html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Rate('.$invoice_data[0]['price_type'].')</td>';
    
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Total</td>';
    //$html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:2px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Discount</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Gross</td>';
    
    if($check_irate)
    {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">IGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">IGST Amount</td>';
}

    if($check_crate)
    {
      $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">CGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">CGST Amount</td>';
    }
    
if($check_srate)
    {
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">SGST Rate</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:2px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">SGST Amount</td>';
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
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['hsn'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['unit'].'</td>';
      $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.number_format($I_value['rate'],2).'</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['total'],2).' </td>';
        
          //$html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['dis'],2).'</td>';
        
          $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['gross'],2).'</td>';
           if($I_value['irate']=='' || $I_value['irate']=='0')
          {
             $I_value['iamount']='';
          }
             if($I_value['crate']=='' || $I_value['crate']=='0')
          {
             $I_value['camount']='';
          }
             if($I_value['srate']=='' || $I_value['srate']=='0')
          {
             $I_value['samount']='';
          }
          if($check_irate)
    {
        $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['irate'].'%</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.number_format($I_value['iamount'],2).' </td>';
      }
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
    //echo $total_gstamount;exit;
      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
    
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($sum_,2).'/-</td>';
      
      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_discount,2).'/-</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($sum,2).'/-</td>';
      $html .= '</tr>'; 
if($check_irate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
}
if($check_crate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
}
if($check_srate)
        {
      $html .= '<td style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
}
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;"></td>';
      $html .= '</tr>';  

      $p_f = '';
      $ed = '';
      if(!empty($invoice_data[0]['p_f'])){
        if($invoice_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          

          $p_f_percentage = $invoice_data[0]['p_f'];
          $p_f_totle_sum = $sum;
          $pf_symbol='';
    if(is_numeric($invoice_data[0]['p_f']))
    {
 $pf_symbol='%';
    }
          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:2px;text-align:center;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">P&F '.$invoice_data[0]['p_f'].$pf_symbol.'</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($p_f_new_width,2).'/-</td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }

      if(!empty($invoice_data[0]['ed'])){
        if($invoice_data[0]['ed'] == '0'){
          $ed = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $ed_totle_sum_val = $p_f+$sum;
          $ed_percentage = $invoice_data[0]['ed'];
          $ed_totle_sum = $ed_totle_sum_val;

          $ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
            
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">ED '.$invoice_data[0]['ed'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($ed_new_width,2).'/-</td>';
        $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>'; 
          
          $ed = $ed_new_width;
        }
      }

      
      
      if(!empty($invoice_data[0]['sales_tax'])){
                       if($invoice_data[0]['ales_tax'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'VAT '.$invoice_data[0]['sales_tax'].'%';
        $GstSales_tax_s = $invoice_data[0]['sales_tax'];
      }

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'CST '.$invoice_data[0]['cst'].'%';
        $GstSales_tax_s = $invoice_data[0]['cst'];
      }
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'GST '.$invoice_data[0]['gst'].'%';
        $GstSales_tax_s = $invoice_data[0]['gst'];
      }
}

      $all_get_vals = $p_f+$ed+$sum;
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
if($GstSales_tax!='')
{
  

            $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">'.$GstSales_tax.'</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
  
      $html .= '</tr>'; 
    }

      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">TOTAL</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($grand_total__,2).'/-</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
      
      $html .= '</tr>'; 

if($check_crate){
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">CGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_camount,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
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
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">SGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_samount,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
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
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">IGST Tax</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($total_iamount,2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          
        }

      $Freight = '';
      $Insurance = '';
      if(!empty($invoice_data[0]['freight'])){
        if($invoice_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['freight'],2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $Freight = $invoice_data[0]['freight'];
        }
      }

      if(!empty($invoice_data[0]['insurance'])){
        if($invoice_data[0]['insurance'] == '0'){
          $Insurance = '0';
        }else{
          $html .= '<tr>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Insurance</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.number_format($invoice_data[0]['insurance'],2).'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>';
          $Insurance = $invoice_data[0]['insurance'];
        }
      }
      $g_t = $all_get_vals+$new_width_+$Insurance+$Freight+$total_gstamount;
      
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
          $html .= '<td colspan="2" style="border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;text-align:right;">Round Off</td>';
          $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">Rs. '.$dis_roung_off.'/-</td>';
          $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
          //$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>';
          $border = '';
        }
      $grand_tol = $g_t;
      $html .= '<tr>';  
      $html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:2px;font-weight:bold;'.$border.'">'.number_format(round($grand_tol),2).'/-</td>';
      $html .= '<td colspan="6" style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
      //$html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
    
      $html .= '</tr>';

    $html .= '</table>';

  if(!$check_irate)
        {

    $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td rowspan="2" style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">HSN / SAC</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Taxable Value</td>';
         $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Central Tax</td>';
        $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">State Tax</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">Total</td>';
 $html .= '</tr>';


 $html .= '<tr>';
    
      
          $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
        
 $html .= '</tr>';


       
       $hsn_total_gross=$hsn_total_central=$hsn_total_state=$hsn_total_all=0;

       foreach ($add_items_manage as $key => $I_value) {
        if($I_value['irate']!='' && $I_value['irate']!='0')
        {
$state_tax_rate=$central_tax_rate=$I_value['irate']/2;
        }
        else
        {
          $central_tax_rate=$I_value['crate'];
          $state_tax_rate=$I_value['srate'];
        }
        $central_tax=($I_value['gross']*$central_tax_rate)/100;
        $state_tax=($I_value['gross']*$state_tax_rate)/100;
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['hsn'].'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['gross'].'</td>';
         $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$state_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$state_tax.'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">'.($central_tax+$state_tax).'</td>';
 $html .= '</tr>';
 $hsn_total_gross+=$I_value['gross'];
$hsn_total_central+=$central_tax;
$hsn_total_state+=$state_tax;
$hsn_total_all+=($central_tax+$state_tax);
}


 
        $html .= '<tr>';
       
 $html .= '</tr>';
          $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">Total</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_gross.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_central.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_state.'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_all.'</td>';
 $html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';

}
if($check_irate)
        {

        $html .= '<table style="width:100%;">';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td rowspan="2" style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">HSN / SAC</td>';
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Taxable Value</td>';
         $html .= '<td colspan="2" style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Central Tax</td>';
        
        $html .= '<td rowspan="2" style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">Total</td>';
 $html .= '</tr>';


 $html .= '<tr>';
    
      
          $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Rate</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">Amount</td>';
      
        
 $html .= '</tr>';
$hsn_total_gross=$hsn_total_central=$hsn_total_state=$hsn_total_all=0;

       foreach ($add_items_manage as $key => $I_value) {
        if($I_value['irate']!='' && $I_value['irate']!='0')
        {
$state_tax_rate=$central_tax_rate=$I_value['irate'];
        }
        else
        {
          $central_tax_rate=$I_value['crate'];
          $state_tax_rate=$I_value['srate'];
        }
        $central_tax=($I_value['gross']*$central_tax_rate)/100;
        $state_tax=($I_value['gross']*$state_tax_rate)/100;
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['hsn'].'</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$I_value['gross'].'</td>';
         $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax_rate.'%</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px;border-bottom:0px;text-align:center;">'.$central_tax.'</td>';
      
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:0px;text-align:center;">'.($central_tax).'</td>';
 $html .= '</tr>';
 $hsn_total_gross+=$I_value['gross'];
$hsn_total_central+=$central_tax;
$hsn_total_state+=$state_tax;
$hsn_total_all+=($central_tax);
}
        $html .= '<tr>';
       
 $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td style="width:25%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">Total</td>';
        $html .= '<td style="width:18.7%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_gross.'</td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
        $html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_central.'</td>';
        //$html .= '<td style="width:9.3%;padding:2px;border-right:0px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;"></td>';
       
        $html .= '<td style="width:18.7%;padding:2px;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;text-align:center;">'.$hsn_total_all.'</td>';
 $html .= '</tr>';
      
        $html .= '</tbody>';
        $html .= '</table>';
}

    $html .= '<br/>';

    if($invoice_data[0]['n_b']!='0')
    {
    $html .= '<div id="left_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;"> '.$invoice_data[0]['n_b'].'</div>';
    }
    $html .= '</div>';

    $html .= '<div id="right_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2px;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
    $html .= '</div>';

    $mpdf->WriteHTML($html);
    $this->add_user_activity('Invoice',' A Invoice with No '.$in.' Pdf is Viewed');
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
    
    $html = '<br/>';
    $html .= '<br/>';
    
    $html .= '<h1 style="text-align:center;">TAX INVOICE</h1>';
    

    $html .= '<div id="top_div" style="width:100%;">';
      $html .= '<div style="width:100%;border:1px solid #4B0082;">';
      $html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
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
    
    $html .= '<div style="width:100%;border:1px solid #4B0082;">';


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

    $html .= '<div id="right_div" style="width:100%;border:1px solid #4B0082;">';
    $html .= '<table>';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';
    if($invoice_data[0]['ond_or_new'] == 'New'){
      $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
    }else{
      $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
    }
    
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['date_dis'].'</td>';
      $html .= '</tr>';
      $html .= '<tr>';
      
      $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['order_no_date'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['l_r_no_date'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['despatch_to'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment_type'].'</td>';
    $html .= '</tr>';
    
    $payment_type = $invoice_data[0]['payment_type'];
    
        if($payment_type=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
    $html .= '</tr>';
    }
    elseif($payment_type=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['cheque_amount'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; 
    }
    elseif($payment_type=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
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
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>';
    }
    elseif($apt=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';
    $html .= '</tr>'; 
    
      $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';

    $html .= '</tr>'; 
    }
    elseif($apt=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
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
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$invoice_data[0]['price_type'].')</td>';
    $html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$invoice_data[0]['price_type'].')</td>';
    
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;padding:5px;border-right:1px solid #4B0082;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:0px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$invoice_data[0]['price_type'].')</td>';
    
    
    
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
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['rate'].'/-</td>';
      $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.$I_value['total'].'/-</td>';

      
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';
        if($I_value['with_dis'] == '0'){
          $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['total'].'/-</td>';
        }else{
          $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['with_dis'].'/-</td>';
        }
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.$I_value['dis_price'].'/-</td>';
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
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
    
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sum_.'/-</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$sum.'/-</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$dis_price.'/-</td>';
      $html .= '</tr>'; 


      $p_f = '';
      $ed = '';
      if(!empty($invoice_data[0]['p_f'])){
        if($invoice_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          

          $p_f_percentage = $invoice_data[0]['p_f'];
          $p_f_totle_sum = $sum;

          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">P&F '.$invoice_data[0]['p_f'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$p_f_new_width.'/-</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }

      if(!empty($invoice_data[0]['ed'])){
        if($invoice_data[0]['ed'] == '0'){
          $ed = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $ed_totle_sum_val = $p_f+$sum;
          $ed_percentage = $invoice_data[0]['ed'];
          $ed_totle_sum = $ed_totle_sum_val;

          $ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
            
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">ED '.$invoice_data[0]['ed'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$ed_new_width.'/-</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>'; 
          
          $ed = $ed_new_width;
        }
      }

      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      
      if(!empty($invoice_data[0]['Sales_tax'])){
                       if($invoice_data[0]['Sales_tax'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'VAT '.$invoice_data[0]['Sales_tax'].'%';
        $GstSales_tax_s = $invoice_data[0]['Sales_tax'];
      }

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'CST '.$invoice_data[0]['cst'].'%';
        $GstSales_tax_s = $invoice_data[0]['cst'];
      }
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'GST '.$invoice_data[0]['gst'].'%';
        $GstSales_tax_s = $invoice_data[0]['gst'];
      }
}

      $all_get_vals = $p_f+$ed+$sum;
      $percentage_ = $GstSales_tax_s;
      $totle_sum_ = $all_get_vals;

      $new_width_ = ($percentage_ / 100) * $totle_sum_;
      $grand_total_ = $all_get_vals+$new_width_;

      if(number_format($new_width_,2) == '0.00'){
$new_width_n = '';
}else{
$new_width_n = number_format($new_width_,2).'/-';
}
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">'.$GstSales_tax.'</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$new_width_n.'</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
  
      $html .= '</tr>'; 

      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
      $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">TOTAL</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$grand_total_.'/-</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
      
      $html .= '</tr>'; 



      $Freight = '';
      $Insurance = '';
      if(!empty($invoice_data[0]['freight'])){
        if($invoice_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';

          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$invoice_data[0]['freight'].'/-</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          
          $html .= '</tr>';
          $Freight = $invoice_data[0]['freight'];
        }
      }

      if(!empty($invoice_data[0]['insurance'])){
        if($invoice_data[0]['insurance'] == '0'){
          $Insurance = '0';
        }else{
          $html .= '<tr>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
          $html .= '<td colspan="2" style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;text-align:right;">Insurance</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.$invoice_data[0]['insurance'].'/-</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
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
          $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;"></td>';
          
          $html .= '</tr>';
          $border = '';
        }
      $grand_tol = $g_t;
      $html .= '<tr>';  
      $html .= '<td colspan="6" style="padding:10px;border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;text-transform: uppercase;font-weight:bold;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_tol)).'</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">&nbsp; GRAND TOTAL</td>';
      $html .= '<td style="text-align:right;border-bottom:1px solid #4B0082;padding:5px;font-weight:bold;'.$border.'">'.round($grand_tol).'/-</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:0px;border-right:1px solid #4B0082;text-align:right;font-weight:bold;'.$border.'"></td>';
    
      $html .= '</tr>';

    $html .= '</table>';

    $html .= '<br/>';

    
    $html .= '<div id="left_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">N.B. '.$invoice_data[0]['n_b'].'</div>';
    
    $html .= '</div>';

    $html .= '<div id="right_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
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
    
    $html = '<br/>';
    $html .= '<br/>';
    
    $html .= '<h1 style="text-align:center;">TAX INVOICE</h1>';
    

    $html .= '<div id="left_div" style="width:100%;">';
      $html .= '<div style="width:100%;border:1px solid #4B0082;">';
      $html .= '<table style="width:100%;border-spacing:0px;border:0px solid #4B0082;">';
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
      
    //  $html .= '<tr>';
      //$html .= '<td style="width:100%;" colspan="2">'.$company_details[0]['address2'].'</td>';
      //$html .= '</tr>';

    $html .= '</table>';
    
    $html .= '</div>';

    $html .= '<div id="left_div" style="width:100%;">';
    
    $html .= '<div style="width:100%;border:1px solid #4B0082;">';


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

    $html .= '<div id="right_div" style="width:100%;margin-left:0%;border:1px solid #4B0082;">';
    $html .= '<table>';
    $html .= '<tbody>';
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;">Invoice No.</td>';
    if($invoice_data[0]['ond_or_new'] == 'New'){
      $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
    }else{
      $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;">'.$invoice_data[0]['num_form'].'</td>';
    } 
  
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['date_dis'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Delivery Challan No. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['delivery_challan_no'].'</td>';
    
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['delivery_challan_no_date'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">Order No. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['order_no'].'</td>';
    
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['order_no_date'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-bottom:0px;border-top:0px;">L/R No. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-bottom:0px;border-top:0px;">'.$invoice_data[0]['lr_no'].'</td>';
    
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['l_r_no_date'].'</td>';
    $html .= '</tr>';

    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Despatch To. </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['despatch_to'].'</td>';
    
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Payment Type</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['payment'].'</td>';
    $html .= '</tr>';
    
    
$payment_type = $invoice_data[0]['payment_type'];
    
        if($payment_type=="credit")
    {
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_advance_amount'].'</td>';
    $html .= '</tr>';
    }
    elseif($payment_type=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['cheque_amount'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>'; //phani
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>'; //phani
    $html .= '</tr>'; 
    
      $html .= '<tr>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>'; //phani
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>'; //phani

    $html .= '</tr>'; 
    }
    elseif($payment_type=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($payment_type=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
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
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">Credit Date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_date'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">Credit Advance amount </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>';
    }
    elseif($apt=="cheque")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_number </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_number'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">cheque_amount</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['amount_advance'].'</td>';
    $html .= '</tr>'; 
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">cheque_date </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['cheque_date'].'</td>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">bank_name</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['bank_name'].'</td>';
    $html .= '</tr>'; 
    
    
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">branch </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['branch'].'</td>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">city</td>';//phani
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['city'].'</td>';//phani
    $html .= '</tr>'; 
    
      $html .= '<tr>';
    //$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">state </td>';//phani
    //$html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['state'].'</td>';//phani

    $html .= '</tr>'; 
    }
    elseif($apt=="creditcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">credit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['credit_card_name'].'</td>';
$html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;">credit_card_number</td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;">'.$invoice_data[0]['credit_card_number'].'</td>';
    $html .= '</tr>'; 
      
      
    }
    elseif($apt=="debitcard")
    {
      
    $html .= '<tr>';
    $html .= '<td style="width:50%;padding:5px;border-right:0px;border-top:0px;border-bottom:1px solid #4B0082;">debit_card_name </td>';
    $html .= '<td style="width:50%;padding:5px;border-left:0px;border-top:0px;border-bottom:1px solid #4B0082;">'.$invoice_data[0]['debit_card_name'].'</td>';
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
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
    $html .= '<td style="border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$invoice_data[0]['price_type'].')</td>';
    $html .= '<td style="border-right:1px solid #4B0082;border-top:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;padding:5px;background-color:#4B0082;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$invoice_data[0]['price_type'].')</td>';

    
    $html .= '</tr>';

    $count = 1;
    $sum = 0;
    $with_dis = 0;
    $dis_price = 0;
    foreach ($add_items_manage as $key => $I_value) {
      //$html .= $I_value['rad_code'].'<br/>';
      $html .= '<tr>';  
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10%;text-align:right;">'.round($I_value['rate'],2).'/-</td>';
      $html .= '<td style="border-right:1px solid #4B0082;border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;font-size:14px;width:10.7%;text-align:right;">'.round($I_value['total'],2).'/-</td>';

    


      $html .= '</tr>'; 
      $sum += $I_value['total'];      
    }
      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      if($add_items_manage[0]['dis'] == '0'){
        
        $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;"></td>';
        $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.round($sum,2).'/-</td>';
        
      }else{
        $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
        $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.round($sum,2).'/-</td>';
        $html .= '<td style="border-bottom:0px solid #4B0082;padding:5px;font-weight:bold;">'.round($dis_price,2).'</td>';
        $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;">'.round($with_dis,2).'/-</td>';
        $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:0px;text-align:right;font-weight:bold;"></td>';
        
      }

      $html .= '</tr>'; 
      
      $p_f = '';
      $ed = '';
      if(!empty($invoice_data[0]['p_f'])){
        if($invoice_data[0]['p_f'] == '0'){
          $p_f = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';


          $p_f_percentage = $invoice_data[0]['p_f'];
          $p_f_totle_sum = $sum;

          $p_f_new_width = ($p_f_percentage / 100) * $p_f_totle_sum;
            
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;">P&F '.$invoice_data[0]['p_f'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.round($p_f_new_width,2).'/-</td>';
          $html .= '</tr>'; 
          $p_f = $p_f_new_width;
        }
      }

      if(!empty($invoice_data[0]['ed'])){
        if($invoice_data[0]['ed'] == '0'){
          $ed = '0';
        }else{
          $html .= '<tr>';  
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';

          $ed_totle_sum_val = $p_f+$sum;
          $ed_percentage = $invoice_data[0]['ed'];
          $ed_totle_sum = $ed_totle_sum_val;

          $ed_new_width = ($ed_percentage / 100) * $ed_totle_sum;
            
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;">ED '.$invoice_data[0]['ed'].'%</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.round($ed_new_width,2).'/-</td>';
          $html .= '</tr>'; 
          $ed = $ed_new_width;
        }
      }


      $html .= '<tr>';  
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:0px;border-right:0px;"></td>';
      
if(!empty($invoice_data[0]['Sales_tax'])){
                       if($invoice_data[0]['Sales_tax'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'VAT '.$invoice_data[0]['Sales_tax'].'%';
        $GstSales_tax_s = $invoice_data[0]['Sales_tax'];
      }

}else if(!empty($invoice_data[0]['cst'])){
if($invoice_data[0]['cst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'CST '.$invoice_data[0]['cst'].'%';
        $GstSales_tax_s = $invoice_data[0]['cst'];
      }
}
else if(!empty($invoice_data[0]['gst'])){
if($invoice_data[0]['gst'] == '0'){
        $GstSales_tax = '';
        $GstSales_tax_s = '0';
      }else{
        $GstSales_tax = 'GST '.$invoice_data[0]['gst'].'%';
        $GstSales_tax_s = $invoice_data[0]['gst'];
      }
}
      


      $all_get_vals = $p_f+$ed+$sum;
      $percentage = $GstSales_tax_s;
      $totle_sum = $all_get_vals;

      $new_width = ($percentage / 100) * $totle_sum;
        if(number_format($new_width,2) == '0.00'){
$new_width_ = '';

}else{
$new_width_ = number_format($new_width,2).'/-';
}
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold;">'.$GstSales_tax.'</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.$new_width_.'</td>';
      $html .= '</tr>'; 

      $html .= '<tr>';
      $grand_total = $all_get_vals+$new_width;
      $html .= '<td colspan="4" style="border-bottom:0px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">TOTAL</td>';
      $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.number_format($grand_total,2).'/-</td>';
      $html .= '</tr>';
      
      $Freight = '';
      $Insurance = '';
      if(!empty($invoice_data[0]['freight'])){
        if($invoice_data[0]['freight'] == '0'){
          $Freight = '0';
        }else{
          $html .= '<tr>';
          $grand_total = $all_get_vals+$new_width;
          $html .= '<td colspan="4" style="border-bottom:0px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Freight</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.number_format($invoice_data[0]['freight'],2).'/-</td>';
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
          $html .= '<td colspan="4" style="border-bottom:0px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Insurance</td>';
          $html .= '<td style="border-bottom:0px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.number_format($invoice_data[0]['insurance'],2).'/-</td>';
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
        $border = 'border-top:1px solid #4B0082;';
      }else{

        $html .= '<tr>';
        $html .= '<td colspan="4" style="border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;"></td>';
        $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;">Round Off </td>';
        $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;">'.$dis_roung_off.'/-</td>';
        $html .= '</tr>';
        $border = '';
      }
      
      $html .= '<tr>';
      
      $grand_total = $g_t;
      $html .= '<td colspan="4" style="border-bottom:1px solid #4B0082;font-size:10px;border-left:1px solid #4B0082;border-right:0px;font-weight:bold; text-transform: uppercase;'.$border.'">RUPPES : '.$this->convert_number_to_words(round($grand_total)).'</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-left:1px solid #4B0082;border-left:0px;padding:5px;text-align:center;font-weight:bold; text-transform: uppercase;'.$border.'">GRAND TOTAL</td>';
      $html .= '<td style="border-bottom:1px solid #4B0082;border-right:1px solid #4B0082;border-left:1px solid #4B0082;text-align:right;padding:5px;font-weight:bold;'.$border.'">'.number_format(round($grand_total),2).'/-</td>';
      $html .= '</tr>';

    $html .= '</table>';
    $html .= '<br/>';

    
    $html .= '<div id="left_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">N.B. '.$invoice_data[0]['n_b'].'</div>';
    
    $html .= '</div>';

    $html .= '<div id="right_div">';
    $html .= '<div  class="ri" style="border:1px solid #4B0082;text-align:center;padding:2%;height:30px;">FOR '.$company_details[0]['company_name'].'</div>';
    $html .= '</div>';

    return number_format(round($grand_total),2);
  }

/*-----------------------end return -------------------------------------------------*/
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
  public function company_name_get($id){
    $value = array();
    $qt_data = $this->db->select('SELECT city,company_name,tin_number,address,gst_number FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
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
    if(!empty($qt_data[0]['address'])){
      $value['address'] = $qt_data[0]['address'];
    }else{
      $value['address'] = 'N/A';
    }

    if(!empty($qt_data[0]['gst_number'])){
      $value['gst_number'] = $qt_data[0]['gst_number'];
    }else{
      $value['gst_number'] = 'N/A';
    }

    
    //print_r($value);exit;
    return $value;
  }

  public function _for_get($id){
    $data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
    return $data[0]['company_name']; 
  }

  public function company_details(){
    return $this->db->select('SELECT c_d_id,company_name FROM company_details');
  }

  public function company_details_(){
    return $this->db->select('SELECT c_d_id,company_name FROM company_details where c_d_id!="3"');
  }
public function Invoice_Save_old($data){
    $o_t_d = date("Y-m-d_g:i:s A");
    $date_ = date("Y-m-d");
    if(Session::get('Email') == 'admin@bheru.in'){
      $Email = 'enquiry@deltongroup.in';
      $Em_Login = 'enquiry@deltongroup.in';
      $Em_Pass = 'Champa1hydraulics';
    }else{
      $Email = Session::get('Email');
      $Em_Login = Session::get('Em_Login');
      $Em_Pass = Session::get('Em_Pass');
    }
    if($_POST['payment'] == 'credit'){
      $payment = $_POST['payment']; 
      $date_credit = $_POST['date_credit']; 
      $cheque_info_credit ='';
      $cheque_amount = '';
      $credit_advance_amount = $_POST['Credit_Advance_Amount'];
    }else if($_POST['payment'] == 'cash'){
      $payment = $data['payment'];
      $date_credit = $date_;
      $cheque_info_credit ='';
      $cheque_amount = '';
      $credit_advance_amount = '';
    }else{
      $payment = $data['payment'];  
      $cheque_amount = $data['cheque_amount'];  
      $date_credit = $date_;
      //$cheque_info_credit = $data['cheque_info_credit'];  
      $credit_advance_amount = '';
    }

    
        $arr = array(
      'num_form'          =>  $data['Bill_Number'],
      'date_'           =>  $date_,
      'date_and_time'       =>  $o_t_d,
      'date_dis'          =>  $data['Bill_Date'],
      'c_d_id'          =>  $data['c_d_id'],
      'rand_code'         =>  $data['rad_code'],
      'Sales_tax'         =>  $data['Sales_Tax'],
      'order_no'          =>  $data['Order_No'],
      'delivery_challan_no'   =>  $data['Delivery_Challan_No'],
      'lr_no'           =>  $data['L_R_No'],
      'for'           =>  $data['For'],
      'despatch_to'       =>  $data['despatch_to'],
      'n_b'           =>  $data['N_B'],
      'made_it'         =>  $Email,
      'made_it_user'        =>  $Em_Login,
      'made_it_pass'        =>  $Em_Pass,
      'payment'         =>  $data['payment'],
      'cst'           =>  $data['CST'],
      'on_or_off'         =>  $data['on_or_off'],
      'on_off_code'       =>  $data['on_off_code'],
      'p_f'           =>  $data['P_and_F'],
      'ed'            =>  $data['ED'],
      'freight'         =>  $data['Freight'],
      'insurance'         =>  $data['Insurance'],
      'order_no_date'       =>  $data['Order_No_Date'],
      'l_r_no_date'       =>  $data['L_R_No_Date'],
      'delivery_challan_no_date'  =>  $data['Delivery_Challan_No_Date'],
      'payment_type'        =>  $payment,
      'credit_date'         =>  $date_credit,
      'credit_advance_amount'   =>  $credit_advance_amount,
      'ond_or_new'        =>  'New',
      'cheque_amount'       => $cheque_amount,
      'bank_name'                 => $data['bank_name'],
      'branch'                 => $data['branch'],
      'city'                      => $data['city'],
      'state'                     => $data['State'] ,
      'cheque_number'             => $data['cheque_number'] ,
      'cheque_date'               => $data['cheque_date'],
            'amount_advance'            => $data['amount_advance'],
            'credit_card_number' => $data['credit_card_number'],
            'credit_card_name' => $data['credit_card_name'],
            'debit_card_name' => $data['debit_card_name'],
            'debit_card_number' => $data['debit_card_number'],     
            'payment_status'=>$data['payment_status'],
            'price_type'=>$data['price_type'],
            'gst'=>$data['gst']   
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
    
    
    $sql = "insert into `save_invoice_bill_business_terms`(".$val1.")VALUES(".$val2.") ";
    
    
    $this->db->query($sql);
    $tin_number=$data['tin_number'];
    $c_d_id=$data['c_d_id'];
    $this->db->query("update customer_details set tin_number='$tin_number' where c_d_id='$c_d_id'");
    

      Session::set('Success','Invoice Successfully Saved..');
      header('Location:'.URL.'GstSales');
      exit();



      Session::set('Success','Invoice Successfully Saved..');
      header('Location:'.URL.'GstSales');
      exit();
      
  }
  public function Invoice_Save($data){
    //$o_t_d = date("Y-m-d_g:i:s A");
    //$date_ = date("Y-m-d");


    $Bill_Date = explode('-', $_POST['Bill_Date']);
    $date_ = $Bill_Date[2].'-'.$Bill_Date[1].'-'.$Bill_Date[0];
     $o_t_d = $date_.'_'.date("g:i:s A");

    $next=explode("-",$_POST['next_invoice_date']);
    //echo $_POST['next_quotation_date'];exit;
  $next_invoice_date=$next[2].'-'.$next[1].'-'.$next[0];
    $credit_card_number=$debit_card_name=$debit_card_number=$credit_card_name=$advance_payment_type=$date_credit=$adv_date=$amount_advance='';
    if(isset($_POST['amount_advance']))
    {
$amount_advance=$_POST['amount_advance'];
    }
    if(isset($_POST['advance_payment_type']))
    {
$advance_payment_type=$_POST['advance_payment_type'];

    }
    if(isset($_POST['date_credit']))
    {
$date_credit=$_POST['date_credit'];
    }
    if(isset($_POST['adv_date']))
    {
$adv_date=$_POST['adv_date'];
    }
    if(Session::get('Email') == 'admin@bheru.in'){
      $Email = 'enquiry@deltongroup.in';
      $Em_Login = 'enquiry@deltongroup.in';
      $Em_Pass = 'Champa1hydraulics';
    }else{
      $Email = Session::get('Email');
      $Em_Login = Session::get('Em_Login');
      $Em_Pass = Session::get('Em_Pass');
    }
    if($_POST['payment'] == 'credit'){
      $payment = $_POST['payment']; 
      $date_credit = $_POST['date_credit']; 
      $cheque_info_credit ='';
      $cheque_amount = '';
      $credit_advance_amount = $_POST['Credit_Advance_Amount'];
    }else if($_POST['payment'] == 'cash'){
      $payment = $data['payment'];
      $date_credit = $date_;
      $cheque_info_credit ='';
      $cheque_amount = '';
      $credit_advance_amount = '';
    }
       else if($_POST['payment'] =='debitcard')
        {
$payment = $_POST['payment']; 
$debit_card_name=$_POST['debit_card_name'];
$debit_card_number=$_POST['debit_card_number'];
$debit_card_date=$_POST['debitcard_date'];
$debit_card_amount=$_POST['debitcard_amount'];
        }
         else if($_POST['payment'] =='imps')
        {
$payment = $_POST['payment']; 
$imps_no=$_POST['imps_no'];
$imps_amount=$_POST['imps_amount'];
$imps_date=$_POST['imps_date'];
$imps_bank=$_POST['imps_bank'];
        }
         else if($_POST['payment'] =='creditcard')
        {
$payment = $_POST['payment']; 
$credit_card_name=$_POST['credit_card_name'];
$credit_card_number=$_POST['credit_card_number'];
        }
    else{
      $payment = $data['payment'];  
      $cheque_amount = $data['cheque_amount'];  
      $date_credit = $date_;
      //$cheque_info_credit = $data['cheque_info_credit'];  
      $credit_advance_amount = '';
    }
if(isset($_POST['d_bank_name']))
{
$deposited_bank=$_POST['d_bank_name'];
}
else
{
$deposited_bank=''; 
}
    
        $arr = array(
      'num_form'          =>  $data['Bill_Number'],
      'manually_invoice_number'=>$_POST['manually_invoice_number'],
      'date_'           =>  $date_,
      'date_and_time'       =>  $o_t_d,
      'date_dis'          =>  $data['Bill_Date'],
      'c_d_id'          =>  $data['c_d_id'],
      'rand_code'         =>  $data['rad_code'],
      'Sales_tax'         =>  $data['Sales_Tax'],
      'order_no'          =>  $data['Order_No'],
      'delivery_challan_no'   =>  $data['Delivery_Challan_No'],
      'lr_no'           =>  $data['L_R_No'],
      'for'           =>  $data['For'],
      'despatch_to'       =>  $data['despatch_to'],
      'n_b'           =>  $data['N_B'],
      'made_it'         =>  $Email,
      'made_it_user'        =>  $Em_Login,
      'made_it_pass'        =>  $Em_Pass,
      'payment'         =>  $data['payment'],
      'cst'           =>  $data['CST'],
      'on_or_off'         =>  $data['on_or_off'],
      'on_off_code'       =>  $data['on_off_code'],
      'p_f'           =>  $data['P_and_F'],
      'ed'            =>  $data['ED'],
      'freight'         =>  $data['Freight'],
      'insurance'         =>  $data['Insurance'],
      'order_no_date'       =>  $data['Order_No_Date'],
      'l_r_no_date'       =>  $data['L_R_No_Date'],
      'delivery_challan_no_date'  =>  $data['Delivery_Challan_No_Date'],
      'payment_type'        =>  $payment,
      'credit_date'         =>  $date_credit,
      'credit_advance_amount'   =>  $credit_advance_amount,
      'ond_or_new'        =>  'New',
      'cheque_amount'       => $cheque_amount,
      'bank_name'                 => $data['bank_name'],
      'branch'                 => (isset($_POST['branch'])?$_POST['branch']:''),
      'city'                      => $data['city'],
      'state'                     => $data['State'] ,
      'cheque_number'             => $data['cheque_number'] ,
      'cheque_date'               => $data['cheque_date'],
            'amount_advance'            => $amount_advance,
            'credit_card_number' => $credit_card_number,
            'credit_card_name' => $credit_card_name,
            'debit_card_name' => $debit_card_name,
            'debit_card_number' => $debit_card_number,     
            'payment_status'=>$data['payment_status'],
            'price_type'=>$data['price_type'],
            'gst'=>$data['gst'] ,
            'advance_payment_type'=>$advance_payment_type,
            'adv_date'=>$adv_date,
            'deposited_bank'=>$deposited_bank,
            'tax_type'=>'1',
            'place_of_supply'=>$_POST['place_of_supply'],
            'next_invoice_date'=>$next_invoice_date,
            'bank'=>$_POST['Select_Bank'],
            'imps_no'=>(isset($_POST['imps_no'])?$_POST['imps_no']:''),
            'imps_amount'=>(isset($_POST['imps_amount'])?$_POST['imps_amount']:''),
            'imps_date'=>(isset($_POST['imps_date'])?$_POST['imps_date']:''),
            'imps_bank'=>(isset($_POST['imps_bank'])?$_POST['imps_bank']:''),
            'debitcard_amount'=>(isset($_POST['debitcard_amount'])?$_POST['debitcard_amount']:''),
            'debitcard_date'=>(isset($_POST['debitcard_date'])?$_POST['debitcard_date']:''),
            'utr_no'=>(isset($_POST['utr_no'])?$_POST['utr_no']:''),
            'utr_date'=>(isset($_POST['utr_date'])?$_POST['utr_date']:'')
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
    
    
    $sql = "insert into `save_invoice_bill_business_terms`(".$val1.")VALUES(".$val2.") ";
    
    //echo $sql;exit;
    $this->db->query($sql);
if(trim($_POST['manually_invoice_number'])=='')
          {
            $in=$_POST['Bill_Number'];
          }
          else
          {
             $in=$_POST['manually_invoice_number'];
          }
    $this->add_user_activity('Invoice','A new Invoice is Created with No '.$in.' ');
    $gst_number=$data['gst_number'];
    $c_d_id=$data['c_d_id'];
    $this->db->query("update customer_details set gst_number='$gst_number' where c_d_id='$c_d_id'");
    $c_d_id=$data['c_d_id'];
          
          $for=$_POST['For'];
          $this->db->query("delete from invoice_remainder where c_d_id='$c_d_id'");

      if($_POST['next_invoice_date']!='')
    {
          
          $remainder=array("c_d_id"=>$c_d_id,"for_"=>$for,"next_date"=>$next_invoice_date);
          $this->db->insert('invoice_remainder',$remainder);
    }

$rad_code=$data['rad_code'];

     $res=$this->db->SELECT("select rad_code,sum(total) as total,sum(camount) as camount,sum(samount) as samount,sum(iamount) as iamount,sum(gross) as gross,sum(total_amount) as total_amount from add_items_manage where rad_code='$rad_code' group by(rad_code) ");
  foreach($res as $rs)
  {
$this->db->insert("total",$rs);
  }

      Session::set('Success','Invoice Successfully Saved..');
      header('Location:'.URL.'GstSales');
      exit();
      
  }

  public function Invoice_Max_Valus($For){
    
    if($For == ''){
      $count_sql="SELECT * FROM `save_invoice_bill_business_terms` where s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
      
      $sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `save_invoice_bill_business_terms` where s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
      
    }else{
      
      $count_sql="SELECT * FROM `save_invoice_bill_business_terms` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
      $sql = "SELECT MAX(`num_form`) AS MAX_VALUE FROM `save_invoice_bill_business_terms` WHERE `for` = '".$For."' AND `ond_or_new` = 'New' AND  s_i_b_b_t_id>5117 AND s_i_b_b_t_id!=5125 AND s_i_b_b_t_id!=5126";
    
      
    }
    //echo $sql;die();
    $count=$this->db->select($count_sql);
             $dat = $this->db->select($sql);

if(count($count)==0)
{
return 0;
}
else
{
      return $dat[0]['MAX_VALUE'];
    }

  }

  public function daa_or_dp($for)
  {
    $company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$for.' ');
    $va = 'BHERU';
    if($company_details[0]['company_name'] == 'DELTON PNEUMATICS'){
      $va = 'DP';
      return $va;
    }else if($company_details[0]['company_name'] == 'Delton Air Control'){
      $va = 'DAC';
      return $va;
    }
    else if($company_details[0]['company_name'] == 'Delton Automation System'){
      $va = 'DAS';
      return $va;
    }

  }

  function convert_number($number) 
  { 
      if (($number < 0) || ($number > 999999999)) 
      { 
      throw new Exception("Number is out of range");
      } 

      $Gn = floor($number / 1000000);  /* Millions (giga) */ 
      $number -= $Gn * 1000000; 
      $kn = floor($number / 1000);     /* Thousands (kilo) */ 
      $number -= $kn * 1000; 
      $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
      $number -= $Hn * 100; 
      $Dn = floor($number / 10);       /* Tens (deca) */ 
      $n = $number % 10;               /* Ones */ 

      $res = ""; 

      if ($Gn) 
      { 
          $res .=  $this->convert_number($Gn) . " Million"; 
      } 

      if ($kn) 
      { 
          $res .= (empty($res) ? "" : " ") . 
               $this->convert_number($kn) . " Thousand"; 
      } 

      if ($Hn) 
      { 
          $res .= (empty($res) ? "" : " ") . 
              $this->convert_number($Hn) . " Hundred"; 
      } 

      $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
          "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
          "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
          "Nineteen"); 
      $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
          "Seventy", "Eigthy", "Ninety"); 

      if ($Dn || $n) 
      { 
          if (!empty($res)) 
          { 
              $res .= " "; 
          } 

          if ($Dn < 2) 
          { 
              $res .= $ones[$Dn * 10 + $n]; 
          } 
          else 
          { 
              $res .= $tens[$Dn]; 

              if ($n) 
              { 
                  $res .= "-" . $ones[$n]; 
              } 
          } 
      } 

      if (empty($res)) 
      { 
          $res = "zero"; 
      } 

      return $res; 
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

  function Download_Excel_Customer_Wise_Report($data){

    include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'serial_no');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Comapny Name');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'GstIn');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Address');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Invoice_No');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Invoice_Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'igst');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'cgst');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'sgst');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Received Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Balance Amount');

    
    $date_one = explode('-', $data['from']);
    $date_two = explode('-', $data['to']);
    $c_d_id=$data['c_d_id'];
    $for=$data['for_'];
    if($data['from']!='' && $data['to']!='')
    {
      $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    }
    

      if($data['from']=='' && $data['to']=='')
{
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}

//echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
        $count=1;
        $total_grand_amount=$total_grand_received_amount=$total_grand_balance_amount=0;
        //exit;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              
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
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              

$amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($invoice_data_get_['grand_total']),2)-round($amount_given,2));
              //$balance_amount=$invoice_data_get_['grand_total']-$amount_given;
              $total_grand_amount=$total_grand_amount+$invoice_data_get_['grand_total'];

              $total_grand_received_amount=$total_grand_received_amount+$amount_given;
              $total_grand_balance_amount=$total_grand_balance_amount+$balance_amount;


              $cm = $count++;
          $ccm = $cm+1;
if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
          $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $cm);
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['company_name']);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name['gst_number']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $company_name['address']);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $in);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $date_time_[0]);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $invoice_data_get_['sum_iamount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $invoice_data_get_['sum_camount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, $invoice_data_get_['sum_samount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, round($invoice_data_get_['grand_total'],2));
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.$ccm, $amount_given);
      $objPHPExcel->getActiveSheet()->SetCellValue('L'.$ccm, $balance_amount);

          }

/*$objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm+1, '');
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm+1, '');*/
      if($total_grand_amount>0)
      {
        $objPHPExcel->getActiveSheet()->SetCellValue('I'.($ccm+1),"TOTAL");
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.($ccm+1), $total_grand_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('K'.($ccm+1), $total_grand_received_amount);
      $objPHPExcel->getActiveSheet()->SetCellValue('L'.($ccm+1), $total_grand_balance_amount);

      }

             
//exit;
      
  
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/GstSalesTax_".date("d-m-Y").".xlsx");
    return "files/GstSalesTax/GstSalesTax_".date("d-m-Y").".xlsx";
    /*$json .= ']';
    echo $json;*/

  }

  public function download_excel_hsn_wise_report($data)
{

  include 'Classes/PHPExcel.php';
    include 'Classes/PHPExcel/Writer/Excel2007.php';
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
    $count = 1;
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'HSN');
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Description');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'UQC');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Total Quantity');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Total Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Taxable Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Integrated Tax Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Central Tax Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'State/UT Tax Amount');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Cess Amount');
      
  ini_set('max_execution_time','2000M');
//$xlsxUrl=$this->Download_Excel_Hsn_Wise_Report($data);
    $xlsxUrl='';
          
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
$sql = "SELECT rand_code FROM `save_invoice_bill_business_terms` WHERE   tax_type='1' AND   `for` = '".$data['for_']."'";
}
else
{
  $sql = "SELECT rand_code FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."'";
}
$select_rade='';
 $invoices=$this->db->select($sql);
        $count=0;
        foreach($invoices as $key=>$value)
        {
          if($count<=0)
          {
$select_rade=" (rad_code='".$value['rand_code']."'";
          }
          else
          {
        $select_rade=$select_rade." Or rad_code='".$value['rand_code']."'";
          }
          $count++;

        }
        $select_rade.=")";
 $item_array=array();
    if($count>0)
    {
      $items=$this->db->select("select item_name,description,hsn,unit,sum(qty) as qty,sum(gross) as gross,sum(iamount) as iamount,sum(camount) as camount,sum(samount) as samount from add_items_manage where ".$select_rade." group by description");
     
      foreach($items as $key=>$value)
      {
        $item_array[$key]['description']=$value['description'];
        if($value['hsn']=='')
        {
            $item_array[$key]['hsn']=$value['item_name'];
        }
        else
        {
          $item_array[$key]['hsn']=$value['hsn'];
        }
        $item_array[$key]['qty']=$value['qty'];
        $item_array[$key]['total_value']=$value['gross']+$value['iamount']+$value['camount']+$value['samount'];
        $item_array[$key]['taxable_value']=$value['gross'];
        $item_array[$key]['uqc']=$value['unit'];
        $item_array[$key]['cess_amount']='';
        $item_array[$key]['iamount']=$value['iamount'];
        $item_array[$key]['camount']=$value['camount'];
        $item_array[$key]['samount']=$value['samount'];

      }

    }
    $count=1;
    foreach($item_array as $ia)
    {

      $cm = $count++;
          $ccm = $cm+1;

          
    $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $ia['hsn']);     
      $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $ia['description']);
      $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $ia['uqc']);
      $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $ia['qty']);
      $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $ia['total_value']);
      $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, $ia['taxable_value']);
      $objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, $ia['iamount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('H'.$ccm, $ia['camount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('I'.$ccm, $ia['samount']);
      $objPHPExcel->getActiveSheet()->SetCellValue('J'.$ccm, $ia['cess_amount']);
         
    }

    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $objWriter->save("files/GstSalesTax/GstSalesTaxHSN_".date("d-m-Y").".xlsx");
    return "files/GstSalesTax/GstSalesTaxHSN_".date("d-m-Y").".xlsx";
}

public function data_display_hsn_wise_repo($data)
{
  ini_set('max_execution_time','2000M');
$xlsxUrl=$this->download_excel_hsn_wise_report($data);
    //$xlsxUrl='';
          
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
$sql = "SELECT rand_code FROM `save_invoice_bill_business_terms` WHERE   tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
else
{
  $sql = "SELECT rand_code FROM `save_invoice_bill_business_terms` WHERE  `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
$select_rade='';
 $invoices=$this->db->select($sql);
        $count=0;
        foreach($invoices as $key=>$value)
        {
          if($count<=0)
          {
$select_rade=" (rad_code='".$value['rand_code']."'";
          }
          else
          {
        $select_rade=$select_rade." Or rad_code='".$value['rand_code']."'";
          }
          $count++;

        }
        $select_rade.=")";
 $item_array=array();
    if($count>0)
    {
      $items=$this->db->select("select item_name,description,hsn,unit,sum(qty) as qty,sum(gross) as gross,sum(iamount) as iamount,sum(camount) as camount,sum(samount) as samount from add_items_manage where ".$select_rade." group by description");
     
      foreach($items as $key=>$value)
      {
        $item_array[$key]['description']=$value['description'];
        if($value['hsn']=='')
        {
            $item_array[$key]['hsn']=$value['item_name'];
        }
        else
        {
          $item_array[$key]['hsn']=$value['hsn'];
        }
        
        $item_array[$key]['qty']=$value['qty'];
        $item_array[$key]['total_value']=$value['gross']+$value['iamount']+$value['camount']+$value['samount'];
        $item_array[$key]['taxable_value']=$value['gross'];
        $item_array[$key]['uqc']=$value['unit'];
        $item_array[$key]['cess_amount']='';
        $item_array[$key]['xlsxUrl']=$xlsxUrl;
        $item_array[$key]['iamount']=$value['iamount'];
        $item_array[$key]['camount']=$value['camount'];
        $item_array[$key]['samount']=$value['samount'];

      }

    }
    echo json_encode($item_array);    
}
  public function data_display_customer_wise_repo($data)
  {
ini_set('max_execution_time','2000M');
$xlsxUrl=$this->Download_Excel_Customer_Wise_Report($data);
    //$xlsxUrl='';
          $c_d_id=$data['c_d_id'];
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
$sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE  c_d_id='".$c_d_id."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
else
{
  $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE c_d_id='".$c_d_id."' AND `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND tax_type='1' AND   `for` = '".$data['for_']."' AND dalate_!='1'";
}
      
      //echo $sql;exit;
        $invoices=$this->db->select($sql);
        $json='[';
        $first=true;
       // print_r($invoices);exit;
        foreach($invoices as $key=>$value)
        {
          $invoice_data_get_ = $this->invoice_data_get_gst($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
   $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
              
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
              else
              {
                $amount_given=$invoice_data_get_['grand_total'];
              }
              
              $amount_given=round(floatval(str_replace(',', '', $amount_given)),2);
             
              $balance_amount=(round(floatval($invoice_data_get_['grand_total']),2)-round($amount_given,2));
if(trim($value['manually_invoice_number'])=='')
{
$in=$value['num_form'];
}
else
{
  $in=$value['manually_invoice_number'];
}
              
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"gst_number":"'.$company_name['gst_number'].'", ';
      $json .= '"date_":"'.$date_time_[0].'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"invoice_no":"'.$in.'", ';
    
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
      }
      $json.='"amount":"'.round($invoice_data_get_['grand_total'],2).'",';
      $json.='"igst":"'.round($invoice_data_get_['sum_iamount'],2).'",';
      $json.='"cgst":"'.round($invoice_data_get_['sum_camount'],2).'",';
      $json.='"sgst":"'.round($invoice_data_get_['sum_samount'],2).'",';
      $json.='"received_amount":"'.$amount_given.'",';
      $json.='"balance_amount":"'.$balance_amount.'",';
      $json.='"xlsxUrl":"'.$xlsxUrl.'"';
      $json.='}';

        }
        $json.=']';
        echo $json;
  }

public function data_display_total_days_repo($data){
    $Tax_Type = $data['Tax_Type'];
    $Tax=$data['Tax'];
    $For_ = $data['For_'];
    $date_one = explode('-', $data['From']);
    $date_two = explode('-', $data['To']);
    $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    //echo $date_one_;
    //echo $date_two_;exit;
    $json = '[';
    $first = true;
    $tax_query='';

     if($Tax=='all')
  {
    $tax_query='';
  }
  else if($Tax=='5')
    {
      if($data['Tax_Type'] == 'Total_Amount'){
$tax_query="and (`Sales_tax`='5' or `cst`='5' or `Sales_tax`='VAT 5% Extra')";
}
elseif($data['Tax_Type'] == 'CST'){
$tax_query="and `cst`='5'";
  }
  elseif($data['Tax_Type'] == 'VAT'){
$tax_query="and (`Sales_tax`='5' or `Sales_tax`='VAT 5% Extra')";
  }
}
else if($Tax=='14.5')
    {
      if($data['Tax_Type'] == 'Total_Amount'){
$tax_query="and (`Sales_tax`='14.5' or `cst`='14.5' or `Sales_tax`='VAT 14.5% Extra')";
}
elseif($data['Tax_Type'] == 'CST'){
$tax_query="and `cst`='14.5'";
  }
  elseif($data['Tax_Type'] == 'VAT'){
$tax_query="and (`Sales_tax`='14.5' or `Sales_tax`='VAT 14.5% Extra')";
  }
}

if($Tax=='0')
    {

    $sql = "SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`Sales_tax`,`num_form` FROM `save_invoice_bill_business_terms` WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND Sales_tax = '0' AND  cst='0' AND  `for` = '".$data['For_']."'";
      //echo $sql;die();
      $quotation_save = $this->db->select($sql.' '.$tax_query);
      //echo $sql.' '.$tax_query;exit;  
       }

    
    else if($data['Tax_Type'] == 'Total_Amount'){
      
      $sql = "SELECT * FROM `save_invoice_bill_business_terms` WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND `for` = '".$data['For_']."'";
      //echo $sql;die();
      $quotation_save = $this->db->select($sql.' '.$tax_query);
    }elseif($data['Tax_Type'] == 'CST'){
      
      $sql = "SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form` FROM save_invoice_bill_business_terms WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND cst != 0 AND `for` = '".$data['For_']."'";
      //echo $sql;die();
      $quotation_save = $this->db->select($sql.' '.$tax_query);
    }elseif($data['Tax_Type'] == 'VAT'){
      $sql = "SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`Sales_tax`,`num_form` FROM `save_invoice_bill_business_terms` WHERE `date_` BETWEEN '".$date_one_."' AND '".$date_two_."' AND Sales_tax != 0 AND `for` = '".$data['For_']."'";
      //echo $sql;die();
      $quotation_save = $this->db->select($sql.' '.$tax_query);
    }

  
    //echo $sql.' '.$tax_query;exit;

    $cst_count_ = 0;
    $vat_count_ = 0;
    $total_amount_ = 0;
    $vat_count_all = 0;
    foreach ($quotation_save as $key => $value) {

      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"tin_number":"'.$company_name['tin_number'].'", ';
      $json .= '"date_":"'.$date_time_[0].'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
      
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
      }

      $json .= '"Code":"'.$value['rand_code'].'", ';
      $json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

      if($data['Tax_Type'] == 'Total_Amount'){
        
        if($value['cst'] == '0'){
          $json .= '"cst_tax":"0", ';
        }else{
          $tax_val = $value['cst'];       
          $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
          $cst_count_ += number_format($invoice_data_get_c,2);
          $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
        }

        if($value['Sales_tax'] == '0'){
          $json .= '"vat_tax":"0", ';
        }else{
          $tax_val = $value['Sales_tax'];       
          $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_;
          $vat_count_ += round($invoice_data_get_v, 2);
          $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
        } 
        
        $json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
        $json .= '"cst_":"'.$value['cst'].' %", ';
        $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
        
        
        $total_amount_ += $invoice_data_get_;

        $vat_count_all += $invoice_data_get_;

      }elseif($data['Tax_Type'] == 'CST'){
        $tax_val = $value['cst'];       
        $invoice_data_get_m = ($value['cst'] / 100) * $invoice_data_get_;
        $cst_count_ += number_format($invoice_data_get_m,2);

        $json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
        $json .= '"cst_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
        $json .= '"cst_":"'.$value['cst'].' %", ';

        $json .= '"vat_tax":"No Info", ';
        $json .= '"vat_":"No Info", ';
        
        $total_amount_ += $invoice_data_get_;

        $vat_count_all += $invoice_data_get_m;  

      }elseif($data['Tax_Type'] == 'VAT'){
        $tax_val = $value['Sales_tax'];       
        $invoice_data_get_m = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $vat_count_ += round($invoice_data_get_m, 2);

        $json .= '"cst_":"No Info", ';
        $json .= '"cst_tax":"No Info", ';

        $json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
        $json .= '"vat_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
        $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
        
        $total_amount_ += $invoice_data_get_;   
        
        $vat_count_all += $invoice_data_get_m;    
      
      }

      $json .= '"invoice_number":"'.$value['num_form'].'", ';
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

  function invoice_data_get($value)
  {
    $add_items_manage = $this->db->select('SELECT total,dis,with_dis,rad_code FROM add_items_manage WHERE rad_code = "'.$value.'" ');
    $total    = 0;
    $with_dis   = 0;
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
        //$with_dis += $add_items_manage_value['with_dis'];
      }

      $sum = $total+$with_dis;
    }
    return $sum;
  }
function I_D_GET()
  {
    $val_ = $this->db->select('SELECT `s_i_b_b_t_id`,`for`,`invoice_number` FROM save_invoice_bill_business_terms WHERE `for` = "3" ORDER BY s_i_b_b_t_id ASC');
    foreach ($val_ as $key => $value) {
      $val_count = 1000+$key;
      $postData = array('num_form'=>$val_count,'ond_or_new'=>'Old No :- '.$value['invoice_number']);
      $this->db->update('save_invoice_bill_business_terms', $postData, "`s_i_b_b_t_id` = '{$value['s_i_b_b_t_id']}' ");
    }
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
    

    if($data['Tax_Type'] == 'Total_Amount'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'NilTax'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `Sales_tax` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'CST'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'VAT'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`Sales_tax`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Sales_tax = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
    }

    if($data['Tax_Type'] == 'Total_Amount'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'CST'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'VAT'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`Sales_tax`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Sales_tax != 0 AND Sales_tax= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
    }
    
    $cst_count_ = 0;
    $vat_count_ = 0;
    $total_amount_ = 0;
    $vat_count_all = 0;
    foreach ($quotation_save as $key => $value) {

      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);
      if (!$first) { $json .=  ','; } else { $first = false; }
      $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
      $json .= '"company_name":"'.$company_name['company_name'].'", ';
      $json .= '"tin_number":"'.$company_name['tin_number'].'", ';
      $json .= '"date_":"'.$date_time_[0].'", ';
      $json .= '"time_":"'.$date_time_[1].'", ';
      $json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
      $json .= '"xlsxUrl":"'.$xlsxUrl.'",';
      if($_for_get == 'DELTON PNEUMATICS'){
        $json .= '"for_":"DP", ';
      }else if($_for_get == 'Delton Air Control'){
        $json .= '"for_":"DAC", ';
      }
      else if($_for_get == 'Delton Automation System'){
        $json .= '"for_":"DAS", ';
      }
       

      $json .= '"Code":"'.$value['rand_code'].'", ';
      $json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

      if($data['Tax_Type'] == 'Total_Amount'){
        
        if($value['cst'] == 0){
          $json .= '"cst_tax":"0", ';
        }else{
          $tax_val = $value['cst'];       
          $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
          $cst_count_ += round($invoice_data_get_c,2);
          $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
        }

        if($value['Sales_tax'] == 0){
          $json .= '"vat_tax":"0", ';
        }else{
          $tax_val = $value['Sales_tax'];       
          $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_;
          $vat_count_ += round($invoice_data_get_v, 2);
          $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
        } 
        
        $json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
        $json .= '"cst_":"'.$value['cst'].' %", ';
        $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
        
        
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
        $tax_val = $value['Sales_tax'];       
        $invoice_data_get_m = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $vat_count_ += round($invoice_data_get_m, 2);

        $json .= '"cst_":"No Info", ';
        $json .= '"cst_tax":"No Info", ';

        $json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
        $json .= '"vat_tax":"Rs. '.round($invoice_data_get_m,2).' /-", ';
        $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
        
        $total_amount_ += $invoice_data_get_;   
        
        $vat_count_all += $invoice_data_get_m;    
      
      }elseif($data['Tax_Type'] == 'NilTax'){
        
        if($value['cst'] == 0){
          $json .= '"cst_tax":"0", ';
        }else{
          $tax_val = $value['cst'];       
          $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
          $cst_count_ += round($invoice_data_get_c,2);
          $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
        }

        if($value['Sales_tax'] == 0){
          $json .= '"vat_tax":"0", ';
        }else{
          $tax_val = $value['Sales_tax'];       
          $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_;
          $vat_count_ += round($invoice_data_get_v, 2);
          $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
        } 
        
        $json .= '"amount_":"Rs. '.round($invoice_data_get_,2).' /-", ';
        $json .= '"cst_":"'.$value['cst'].' %", ';
        $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
        
        
        $total_amount_ += $invoice_data_get_;

        $vat_count_all += $invoice_data_get_;

      }

      $json .= '"invoice_number":"'.$value['num_form'].'", ';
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
  function payment_pending_data_display_total_days_repo($data)
  {

    $Tax_Type = $data['Tax_Type'];
    $For_ = $data['For_'];

    
    $date_one = explode('-', $data['from']);
    $date_two = explode('-', $data['to']);
    $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    
    $json = '[';
    $first = true;
    
    if($data['Tax_Type'] == 'Total_Amount'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'Customer'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }

    $cst_count_ = 0;
    $vat_count_ = 0;
    $total_amount_ = 0;
    $vat_count_all = 0;
    $p_amt = 0;
    $t_adv_amt = 0;
    $t_chk_amt = 0;
    foreach ($quotation_save as $key => $value) {

      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
       $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
        $tpcv = round($cst_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      }

      if($value['Sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $tpcv = round($vat_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      } 
      $cheque_amount_main = round($value['cheque_amount']);
      $credit_advance_amount_ = round($value['credit_advance_amount']);
      if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

          if (!$first) { $json .=  ','; } else { $first = false; }

          if($value['payment_type'] == 'credit'){
            if($value['credit_advance_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
              
              $p_amt += $p_amt_ind;
              $t_adv_amt += $value['credit_advance_amount'];
            }
          }elseif($value['payment_type'] == 'cheque'){
            if($value['cheque_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
              
              $p_amt += $p_amt_ind;
              $t_chk_amt += $value['cheque_amount'];
            }
          }else{
            $p_amt_ind = 0;
            
            $p_amt += $invoice_data_get_chack_;
          }
          $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
          $json .= '"company_name":"'.$company_name['company_name'].'", ';
          $json .= '"tin_number":"'.$company_name['tin_number'].'", ';
          $json .= '"date_":"'.$date_time_[0].'", ';
          $json .= '"time_":"'.$date_time_[1].'", ';
          $json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
          $json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

          $json .= '"payment_type":"'.$value['payment_type'].'", ';
          $json .= '"credit_date":"'.$value['credit_date'].'", ';
          $json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
          $json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
          $json .= '"cheque_info":"'.$value['cheque_info'].'", ';
          
          if($_for_get == 'DELTON PNEUMATICS'){
            $json .= '"for_":"DP", ';
          }else if($_for_get == 'Delton Air Control'){
            $json .= '"for_":"DAC", ';
          }
          else if($_for_get == 'Delton Automation System'){
            $json .= '"for_":"DAS", ';
          }
          

          $json .= '"Code":"'.$value['rand_code'].'", ';
          $json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

          
            
          if($value['cst'] == 0){
            $json .= '"cst_tax":"0", ';
          }else{
            $tax_val = $value['cst'];       
            $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
            $cst_count_ += round($invoice_data_get_c,2);
            $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
          }

          if($value['Sales_tax'] == 0){
            $json .= '"vat_tax":"0", ';
          }else{
            $tax_val = $value['Sales_tax'];       
            $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_;
            $vat_count_ += round($invoice_data_get_v, 2);
            $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
          }
          
          $json .= '"amount_":"Rs. '.round($invoice_data_get_chack,2).' /-", ';
          $json .= '"cst_":"'.$value['cst'].' %", ';
          $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
          
          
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


  function payment_collection_data_display_total_days_repo($data)
  {

    $Tax_Type = $data['Tax_Type'];
    $For_ = $data['For_'];

    
    $date_one = explode('-', $data['from']);
    $date_two = explode('-', $data['to']);
    $date_one_ = $date_one[2].'-'.$date_one[1].'-'.$date_one[0];
    $date_two_ = $date_two[2].'-'.$date_two[1].'-'.$date_two[0];
    
    $json = '[';
    $first = true;
    
    if($data['Tax_Type'] == 'Total_Amount'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "credit" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'Customer'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "credit" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }

    $cst_count_ = 0;
    $vat_count_ = 0;
    $total_amount_ = 0;
    $vat_count_all = 0;
    $p_amt = 0;
    $t_adv_amt = 0;
    $t_chk_amt = 0;
    foreach ($quotation_save as $key => $value) {

      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
        $tpcv = round($cst_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      }

      if($value['Sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $tpcv = round($vat_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      } 
      $cheque_amount_main = round($value['cheque_amount']);
      $credit_advance_amount_ = round($value['credit_advance_amount']);
      if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

          if (!$first) { $json .=  ','; } else { $first = false; }

          if($value['payment_type'] == 'credit'){
            if($value['credit_advance_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
              
              $p_amt += $p_amt_ind;
              $t_adv_amt += $value['credit_advance_amount'];
            }
          }elseif($value['payment_type'] == 'cheque'){
            if($value['cheque_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
              
              $p_amt += $p_amt_ind;
              $t_chk_amt += $value['cheque_amount'];
            }
          }else{
            $p_amt_ind = 0;
            
            $p_amt += $invoice_data_get_chack_;
          }
          $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
          $json .= '"company_name":"'.$company_name['company_name'].'", ';
          $json .= '"tin_number":"'.$company_name['tin_number'].'", ';
          $json .= '"date_":"'.$date_time_[0].'", ';
          $json .= '"time_":"'.$date_time_[1].'", ';
          $json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
          $json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

          $json .= '"payment_type":"'.$value['payment_type'].'", ';
          $json .= '"credit_date":"'.$value['credit_date'].'", ';
          $json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
          $json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
          $json .= '"cheque_info":"'.$value['cheque_info'].'", ';
          
          if($_for_get == 'DELTON PNEUMATICS'){
            $json .= '"for_":"DP", ';
          }else if($_for_get == 'Delton Air Control'){
            $json .= '"for_":"DAC", ';
          }
          else if($_for_get == 'Delton Automation System'){
            $json .= '"for_":"DAS", ';
          }

          $json .= '"Code":"'.$value['rand_code'].'", ';
          $json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

          
            
          if($value['cst'] == 0){
            $json .= '"cst_tax":"0", ';
          }else{
            $tax_val = $value['cst'];       
            $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
            $cst_count_ += round($invoice_data_get_c,2);
            $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
          }

          if($value['Sales_tax'] == 0){
            $json .= '"vat_tax":"0", ';
          }else{
            $tax_val = $value['Sales_tax'];       
            $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_;
            $vat_count_ += round($invoice_data_get_v, 2);
            $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
          }
          
          $json .= '"amount_":"Rs. '.round($invoice_data_get_chack,2).' /-", ';
          $json .= '"cst_":"'.$value['cst'].' %", ';
          $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
          
          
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

    function payment_pending_data_display_total_month_repo($data){

    $Tax_Type = $data['Tax_Type'];
    $For_ = $data['For_'];
    
    $y = date('Y'); 
    $m = date($data['Select_Month']);
    $d = date('01'); 
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y); // 31
    $date_one_ = $y.'-'.$m.'-'.$d;
    $date_two_ = $y.'-'.$m.'-'.$daysInMonth;

    
    $json = '[';
    $first = true;
    
    if($data['Tax_Type'] == 'Total_Amount'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'Customer'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `payment_type` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }

    $cst_count_ = 0;
    $vat_count_ = 0;
    $total_amount_ = 0;
    $vat_count_all = 0;
    $p_amt = 0;
    $t_adv_amt = 0;
    $t_chk_amt = 0;
    foreach ($quotation_save as $key => $value) {

      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
   $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
        $tpcv = round($cst_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      }

      if($value['Sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $tpcv = round($vat_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      } 
      $cheque_amount_main = round($value['cheque_amount']);
      $credit_advance_amount_ = round($value['credit_advance_amount']);
      if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

          if (!$first) { $json .=  ','; } else { $first = false; }

          if($value['payment_type'] == 'credit'){
            if($value['credit_advance_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
              $p_amt += $p_amt_ind;
              $t_adv_amt += $value['credit_advance_amount'];
            }
          }elseif($value['payment_type'] == 'cheque'){
            if($value['cheque_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
              $p_amt += $p_amt_ind;
              $t_chk_amt += $value['cheque_amount'];
            }
          }else{
            $p_amt_ind = 0;
            $p_amt += $invoice_data_get_chack_;
          }

          $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
          $json .= '"company_name":"'.$company_name['company_name'].'", ';
          $json .= '"tin_number":"'.$company_name['tin_number'].'", ';
          $json .= '"date_":"'.$date_time_[0].'", ';
          $json .= '"time_":"'.$date_time_[1].'", ';
          $json .= '"tax_type_":"'.$data['Tax_Type'].'", ';
          $json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

          $json .= '"payment_type":"'.$value['payment_type'].'", ';
          $json .= '"credit_date":"'.$value['credit_date'].'", ';
          $json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
          $json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
          $json .= '"cheque_info":"'.$value['cheque_info'].'", ';
          
          if($_for_get == 'DELTON PNEUMATICS'){
            $json .= '"for_":"DP", ';
          }else if($_for_get == 'Delton Air Control'){
            $json .= '"for_":"DAC", ';
          }
          else if($_for_get == 'Delton Automation System'){
            $json .= '"for_":"DAS", ';
          }

          $json .= '"Code":"'.$value['rand_code'].'", ';
          $json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

                      
          if($value['cst'] == 0){
            $json .= '"cst_tax":"0", ';
          }else{
            $tax_val = $value['cst'];       
            $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
            $cst_count_ += round($invoice_data_get_c,2);
            $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
          }

          if($value['Sales_tax'] == 0){
            $json .= '"vat_tax":"0", ';
          }else{
            $tax_val = $value['Sales_tax'];       
            $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_chack_;
            $vat_count_ += round($invoice_data_get_v, 2);
            $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
          } 
          
          $json .= '"amount_":"Rs. '.round($invoice_data_get_chack_,2).' /-", ';
          $json .= '"cst_":"'.$value['cst'].' %", ';
          $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
          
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


   function payment_pending_data_display_total_customer_repo($data){

    $json = '[';
    $first = true;
  
    $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE `payment_type` != "cash" AND `payment` != "cash" AND `c_d_id` = "'.$data['C_ID'].'" AND `dalate_` = 0 ');
    
    $cst_count_ = 0;
    $vat_count_ = 0;
    $total_amount_ = 0;
    $vat_count_all = 0;
    $p_amt = 0;
    $t_adv_amt = 0;
    $t_chk_amt = 0;

    foreach ($quotation_save as $key => $value) {
      
      
      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);

      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
   $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
        $tpcv = round($cst_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      }

      if($value['Sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $tpcv = round($vat_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      }

      $cheque_amount_main = round($value['cheque_amount']);
      $credit_advance_amount_ = round($value['credit_advance_amount']);
      
      //echo $invoice_data_get_chack_;

      if($cheque_amount_main != $invoice_data_get_chack_ && $cheque_amount_main < $invoice_data_get_chack_ && $credit_advance_amount_ < $invoice_data_get_chack_){

          if (!$first) { $json .=  ','; } else { $first = false; }

          if($value['payment_type'] == 'credit'){
            if($value['credit_advance_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['credit_advance_amount'];
              $p_amt += $p_amt_ind;
              $t_adv_amt += $value['credit_advance_amount'];
            }
          }elseif($value['payment_type'] == 'cheque'){
            if($value['cheque_amount'] == ''){
              $p_amt_ind = $invoice_data_get_chack_-'0';
            }else{
              $p_amt_ind = $invoice_data_get_chack_-$value['cheque_amount'];
              $p_amt += $p_amt_ind;
              $t_chk_amt += $value['cheque_amount'];
            }
          }else{
            $p_amt_ind = 0;
            $p_amt += $invoice_data_get_chack_;
          }

          $json .= '{"s_i_b_b_t_id":"'.$value['s_i_b_b_t_id'].'",';
          $json .= '"company_name":"'.$company_name['company_name'].'", ';
          $json .= '"tin_number":"'.$company_name['tin_number'].'", ';
          $json .= '"date_":"'.$date_time_[0].'", ';
          $json .= '"time_":"'.$date_time_[1].'", ';
          $json .= '"p_amt_ind":"Rs. '.round($p_amt_ind,2).'/-", ';

          $json .= '"payment_type":"'.$value['payment_type'].'", ';
          $json .= '"credit_date":"'.$value['credit_date'].'", ';
          $json .= '"cheque_amount":"'.$value['cheque_amount'].'", ';
          $json .= '"cr_adv_amt":"'.$value['credit_advance_amount'].'", ';
          $json .= '"cheque_info":"'.$value['cheque_info'].'", ';
          
          if($_for_get == 'DELTON PNEUMATICS'){
            $json .= '"for_":"DP", ';
          }else if($_for_get == 'Delton Air Control'){
            $json .= '"for_":"DAC", ';
          }
          else if($_for_get == 'Delton Automation System'){
            $json .= '"for_":"DAS", ';
          }

          $json .= '"Code":"'.$value['rand_code'].'", ';
          $json .= '"made_it":"'.str_replace('@deltongroup.in', '', $value['made_it']).'", ';

                      
          if($value['cst'] == 0){
            $json .= '"cst_tax":"0", ';
          }else{
            $tax_val = $value['cst'];       
            $invoice_data_get_c = ($value['cst'] / 100) * $invoice_data_get_;
            $cst_count_ += round($invoice_data_get_c,2);
            $json .= '"cst_tax":"Rs. '.round($invoice_data_get_c,2).' /-", ';
          }

          if($value['Sales_tax'] == 0){
            $json .= '"vat_tax":"0", ';
          }else{
            $tax_val = $value['Sales_tax'];       
            $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_chack_;
            $vat_count_ += round($invoice_data_get_v, 2);
            $json .= '"vat_tax":"Rs. '.round($invoice_data_get_v,2).' /-", ';
          } 
          
          $json .= '"amount_":"Rs. '.round($invoice_data_get_chack_,2).' /-", ';
          $json .= '"cst_":"'.$value['cst'].' %", ';
          $json .= '"vat_":"'.$value['Sales_tax'].' %", ';
          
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
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'NilTax'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `cst` = 0 AND `Sales_tax` = 0 AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'CST'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'VAT'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`Sales_tax`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Sales_tax = "'.$data['SubVal'].'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
    }

    if($data['Tax_Type'] == 'Total_Amount'){
      $quotation_save = $this->db->select('SELECT * FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'CST'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`cst`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND cst != 0 AND cst= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0 ');
    }elseif($data['Tax_Type'] == 'VAT'){
      $quotation_save = $this->db->select('SELECT `s_i_b_b_t_id`,`c_d_id`,`date_and_time`,`for`,`rand_code`,`made_it`,`invoice_number`,`date_`,`Sales_tax`,`num_form`,`dalate_` FROM save_invoice_bill_business_terms WHERE date_ BETWEEN "'.$date_one_.'" AND "'.$date_two_.'" AND Sales_tax != 0 AND Sales_tax= "'.$subval.'" AND `for` = "'.$data['For_'].'" AND `dalate_` = 0');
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
      $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name_of_buyer');
      $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Buyer_TIN');
      $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'commodity_code');
      $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Invoice_No');
      $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Invoice_Date');
      $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'GstSales_Value');
      $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tax_rate');
      $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'VAT_CST_paid');
      $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Category');
      
    foreach ($quotation_save as $key => $value) {

      $invoice_data_get_ = $this->invoice_data_get($value['rand_code']);
      
      $company_name = $this->company_name_get($value['c_d_id']);
      $_for_get = $this->_for_get($value['for']);
      $date_time_ = str_replace('_',' ',$value['date_and_time']);
      ///echo $date_time_;exit;
      $date_time_=date('d-M-Y H:i:s ',strtotime('-138 minutes',  strtotime($date_time_)) );

      $date_time_ = explode(' ', $date_time_);

      if($value['cst'] == 0){
        $cst_ehack_ma = '0';
      }else{
        $cst_ehack_ma = ($value['cst'] / 100) * $invoice_data_get_;
        $tpcv = round($cst_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($cst_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      }

      if($value['Sales_tax'] == 0){
        $vat_ehack_ma = '0';
      }else{
        $vat_ehack_ma = ($value['Sales_tax'] / 100) * $invoice_data_get_;
        $tpcv = round($vat_ehack_ma,2);
        $invoice_data_get_chack = $invoice_data_get_+round($vat_ehack_ma,2);
        $invoice_data_get_chack_ = round($invoice_data_get_chack);
      } 
    /*  $cheque_amount_main = round($value['cheque_amount']);
      $credit_advance_amount_ = round($value['credit_advance_amount']);
    */
          $cm = $count++;
          $ccm = $cm+1;

          $objPHPExcel->getActiveSheet()->SetCellValue('A'.$ccm, $cm);
            $objPHPExcel->getActiveSheet()->SetCellValue('B'.$ccm, $company_name['company_name'].'                  '.$company_name['city']);
            $objPHPExcel->getActiveSheet()->SetCellValue('C'.$ccm, $company_name['tin_number']);
            $objPHPExcel->getActiveSheet()->SetCellValue('D'.$ccm, $data['For_']);
            $objPHPExcel->getActiveSheet()->SetCellValue('E'.$ccm, $value['num_form']);
            $objPHPExcel->getActiveSheet()->SetCellValue('F'.$ccm, date("d/m/Y", strtotime($date_time_[0])));
            //$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, number_format($invoice_data_get_chack_,2));
            

      
$objPHPExcel->getActiveSheet()->SetCellValue('G'.$ccm, number_format($invoice_data_get_,2));
    /*$json .= '{"Name_of_buyer":"'.$company_name['company_name'].' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$company_name['city'].'",';
          $json .= '"Buyer_TIN":"'.$company_name['tin_number'].'", ';
          $json .= '"commodity_code":"'.$data['For_'].'", ';
          $json .= '"Invoice_No":"'.$value['num_form'].'", ';
          $json .= '"Invoice_Date":"'.date("d/m/Y", strtotime($date_time_[0])).'", ';

          $json .= '"GstSales_Value":"'.number_format($invoice_data_get_chack_,2).'", ';
          */

          if($value['cst'] == 0 && $value['Sales_tax'] == 0){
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
          }else if($value['Sales_tax'] != 0){
            //$json .= '"vat_tax":"0", ';
 
            $tax_val = $value['Sales_tax'];   
                
            //$invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_chack_;
            $invoice_data_get_v = ($value['Sales_tax'] / 100) * $invoice_data_get_;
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
    $objWriter->save("files/GstSalesTax/GstSalesTax_".date("d-m-Y").".xlsx");
    return "files/GstSalesTax/GstSalesTax_".date("d-m-Y").".xlsx";
    /*$json .= ']';
    echo $json;*/

  }
}