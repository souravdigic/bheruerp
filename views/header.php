<!DOCTYPE html>
<html>
<head>


<noscript>
	<style> .nos {text-align: center;background-color: #900000;font-size: 18px;color: yellow;height: 100px;line-height: 100px;} </style> 
	<div class="nos">Please enable JavaScript in your browser for better use of the website..</div>
</noscript>


<title>Bheru Industrial Supplirs</title>

<?php    header('Content-type: text/html; charset=UTF-8'); ?>

<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

 <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
  <script src="http://code.jquery.com/ui/1.10.2/jquery-ui.js"></script>

<!-- Main stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php    echo URL;?>public/css/styles.css" media="screen" />
<link rel="stylesheet" type="text/css" href="<?php    echo URL;?>public/css/jquery-ui-1.9.2.custom.min.css" media="screen" />
<link rel="stylesheet" type="text/css" href="<?php    echo URL;?>public/css/fullcalendar.css" media="screen" />
<link type="text/css" rel="stylesheet" href="<?php    echo URL;?>public/css/bootstrap.css" />
<link type="text/css" rel="stylesheet" href="<?php    echo URL;?>public/css/jquery.selectBoxIt.css" />
<link type="text/css" rel="stylesheet" href="<?php    echo URL;?>public/css/font-awesome.min.css" />
<link type="text/css" rel="stylesheet" href="<?php    echo URL;?>public/css/font-awesome.css" />
<link type="text/css" rel="stylesheet" href="<?php    echo URL;?>public/css/simple-line-icons.css" />
<link type="text/css" rel="stylesheet" href="<?php    echo URL;?>public/css/modern.min.css" />






<link rel="stylesheet" type="text/css" href="<?php    echo URL;?>public/css/elastislide.css" />

<script>
   //var URL = window.location.origin+'/Admin/';
    //var URL='http://www.pragnyacloplus.com/bheruerp/';
     var URL='http://localhost/bheruerp/';
    <?php   
      if(one == 'Quotation_Entry'){
        
      }else{
        ?>
       
        <?php   
      }
    ?>
  
</script>

<style>
.selectboxit-container .selectboxit-options {width: 210px;max-height: 240px;}
  #feedback {  }
  .selectable .ui-selecting { background: #FECA40; }
  .selectable .ui-selected { background: green; color: white; }
  .selectable { list-style-type: none; margin: 0px auto; padding: 0; width: 50%;}
  .selectable li { margin: 3px;   }
  </style>

<style type="text/css">
h1
{
font-size: 16px;
font-weight: bold;
}

</style>


</head>

<body>



<div id="wrap">
<!-- WRAP START -->

<?php   

Session::init();

$CustomerName = Session::get('CustomerName');

$AgentId = Session::get('AgentId');
$Em_Name = Session::get('Em_Name');
$Email = Session::get('Email');

$Agent_account_type = Session::get('Agent_account_type');
$ac_type = Session::get('ac_type');
?>
<?php   

if($ac_type != "Others"){


?>
  <script type="text/javascript">
       $(function(){
      setInterval(function(){
        $('#total').load(URL+'Customer_Feedback/values_get');
      },12000000);

      setInterval(function(){
        $(window).load(URL+'Customer_Feedback/mailes_send');
      },13000000);
setInterval(function(){
        $(window).load(URL+'Customer_Feedback/alerts_send');
      },14000000);
setInterval(function(){
        $(window).load(URL+'Customer_Feedback/tax_alerts_send');
      },15000000);

    });
    </script>
<?php   
}
?>

<div id="header">
	


	<div id="tital_">
		<span><a href="<?php    echo URL;?>" style="color:#fff;text-decoration:none;">Bheru Industrial Suppliers</a></span>
		<span class="a_l" style="float:right;"><a href="<?php    echo URL;?>Login/logout"><i class="fa fa-power-off"></i>Logout </a></span><span style="float:right;" class="a_l"><a href="#"><?php   if($ac_type == 'Admin'){echo '<i class="fa fa-user"></i>'.$Em_Name;}else{echo '<i class="fa fa-users"></i>'.$Em_Name;}?> Panel </a></span>
<span id="total">
    <?php   
            
        
  ?>
    </span>
  </div>


</div>


<style>
.dropbtn {
    background-color: #f7f7f7;
    color: #585858;
    padding: 8px;
    font-size: 14px;
    font-weight: 600;
    border: none;
    margin-left: 18px;
    cursor: pointer;
}

.dropbtn:hover {
  color: #22baa0;
  }

.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 200px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 999999;
    margin-left: 198px;
    top: -10px;
}

.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}

.dropdown-content a:hover {background-color: #f1f1f1}

.dropdown:hover .dropdown-content {
    display: block;
}

</style>

<!-- header menu  -->

 <div class="compact-menu page-horizontal-bar">
       
       <div class="page-sidebar sidebar horizontal-bar">
         <div class="page-sidebar-inner">
           <ul class="menu accordion-menu">
             <li class="nav-heading"><span>Navigation</span></li>
             <li class="active"><a href="<?php    echo URL;?>Index"><span class="menu-icon icon-speedometer"></span><p>Dashboard</p></a></li>

             <li class="droplink"><a href="#"><span class="menu-icon icon-user"></span><p>Inventory</p><span class="arrow"></span></a>
              <ul class="sub-menu">
                 <li><a href="<?php    echo URL;?>Company">Company</a></li>
                 <li><a href="<?php    echo URL;?>Employee_Add">Employee Add</a></li>
                 <li><a href="<?php    echo URL;?>account_setting">Account Setting</a></li>
                 <li><a href="<?php    echo URL;?>User_rights">User Rights</a></li>
                <li><a href="<?php   echo URL;?>User_activity">User Activities</a></li>
                 <li><a href="<?php    echo URL;?>Items">Items</a></li>
                 <li><a href="<?php    echo URL;?>Item_Price">Item Price</a></li>
                 <li><a href="<?php    echo URL;?>bank">Bank</a></li>
                
                <li class="dropdown">
                  <div class="dropbtn">Files</div>
                  <div class="dropdown-content">
                   <a href="<?php    echo URL;?>Catlogs">Catlogs</a>
                    
                  </div>
                </li>
                 

               </ul>
             </li>

             
            
             <li class="droplink"><a href="#"><span class="menu-icon icon-briefcase"></span><p>Sales</p><span class="arrow"></span></a>
               <ul class="sub-menu">
                 <li><a href="<?php    echo URL;?>Customer_Add">Customer Add</a></li>
                 <!--<li><a href="<?php    //echo URL;?>estimate_quotation_Entry">Estimate Quotation</a></li>-->
                
                 <li><a href="<?php    echo URL;?>GstQuotation">Gst Quotation</a></li>
                 <li><a href="<?php    echo URL;?>GstProforma">GST Proforma Invoice</a></li>
                 <li><a href="<?php    echo URL;?>GstSales">GST Tax Invoice</a></li>
                 <li><a href="<?php    echo URL;?>Dc">DC</a></li>             
            
                 
               </ul>
             </li>
             

             <li class="droplink"><a href="#"><span class="menu-icon icon-bar-chart"></span><p>Purchase</p><span class="arrow"></span></a>
               <ul class="sub-menu">
                 
                 <li><a href="<?php    echo URL;?>Supplier_Add">Suppliers Add</a></li>
                 <li><a href="<?php    echo URL;?>Send_Enquiry">Enquiry</a></li>
                
                 <li><a href="<?php    echo URL;?>GSTPO">GST Purchase Order</a></li>
             
                 <li><a href="<?php    echo URL;?>GstPurchase">Gst Purchase Bill</a></li>
           
               </ul>
             </li>

             <li class="droplink"><a href="#"><span class="menu-icon icon-bar-chart"></span><p>Reports</p><span class="arrow"></span></a>
               <ul class="sub-menu">
                 
                 <li><a href="<?php    echo URL;?>GstSales/Sales_and_Purchase_Reports">GST Sales and Purchase Report</a></li>

                   <!--<li><a href="<?php    echo URL;?>GstSales/Vat_Sales_and_Purchase_Reports">Vat Sales and Purchase Report</a></li>-->
                   
                 <li><a href="<?php    echo URL;?>GstSales/Sales_Reports">GST Daily Sales Report</a></li>

                   <li><a href="<?php    echo URL;?>GstPurchase/Sales_Reports">GST Daily Purchase Report</a></li>

                 <li><a href="<?php    echo URL;?>GstSales/Customer_Wise_Payment_Pending_Reports">GST Customer Wise Invoice Payment Pending Reports</a></li>
                 <li><a href="<?php    echo URL;?>GstSales/Customer_Wise_All_Reports">GST Customer Wise All Invoice Reports</a></li>
                 <li><a href="<?php    echo URL;?>GstSales/Customer_Wise_Reports">GST Customer Wise Invoice Reports</a></li>
                 <li><a href="<?php    echo URL;?>GstSales/B2B_Reports">GST B2B Invoice Reports</a></li>
                 <li><a href="<?php    echo URL;?>GstPurchase/B2B_Reports">GST B2B Purchase Reports</a></li>
                <li><a href="<?php    echo URL;?>GstSales/Hsn_Wise_Reports">GST HSN Wise Invoice Reports</a></li>
                <!--<li><a href="<?php    echo URL;?>Sales/Total_Consolited_Reports">Total Consolidated Reports</a></li>-->
                 <!--<li><a href="<?php    echo URL;?>Sales/Total_Day_Wise_Reports">Total Day Wise Reports</a></li>
                 <li><a href="<?php    echo URL;?>Sales/Total_Month_Wise_Reports">Total Month Wise Reports</a></li>
                 <li><a href="<?php    echo URL;?>Sales/Payment_Pending_Day_Wise_Reports">Payment Pending</a></li>
                 <li><a href="<?php    echo URL;?>Sales/Payment_Collection">Payment Collection</a></li>
                 <li><a href="<?php    echo URL;?>Pending_payment/Payment_Pending_Month_Wise_Reports">Customer wise VAT Invoice Reports</a></li>
                 <li><a href="<?php    echo URL;?>bank/ledger_report">Bank Ledger Reports</a></li>

                 <li><a href="<?php    echo URL;?>Purchase/Total_Consolidated_Reports">Consolidated Purchase Bill Reports (VAT)</a></li>
                 <li><a href="<?php    echo URL;?>Purchase/Total_Month_Wise_Reports">Purchase Bill Month Wise Reports (VAT)</a></li>-->
               </ul>
             </li>

              <li class="droplink"><a href="#"><span class="menu-icon icon-bar-chart"></span><p>New Reports</p><span class="arrow"></span></a>
               <ul class="sub-menu">
                 
                
                   
                 <li><a href="<?php     echo URL;?>GstSales/New_Sales_Reports">GST Daily Sales Report</a></li>
                  <li><a href="<?php     echo URL;?>GstSales/New_B2B_Reports">GST B2B Invoice Reports</a></li>
         <li><a href="<?php     echo URL;?>GstSales/Combined_Reports">Combined Sales Reports</a></li>
           <li><a href="<?php     echo URL;?>GstPurchase/Combined_Reports">Combined Purchase Reports</a></li>
             
               </ul>
             </li>

          

             <li class="droplink"><a href="#"><span class="menu-icon icon-present"></span><p>Expences</p><span class="arrow"></span></a>
               <ul class="sub-menu">
                 <li><a href="<?php    echo URL;?>daily_expences">Daily Expences</a></li>
                 <li><a href="<?php    echo URL;?>mis_expences">Miscellenious Expences</a></li>
                 <li><a href="<?php    echo URL;?>permanent_expences">Permanent Expences</a></li>
                 <li><a href="<?php    echo URL;?>salary_expences">Salary Expences</a></li>
                
               </ul>
             </li>

           
         
           </ul>
         </div><!-- Page Sidebar Inner -->
       </div><!-- Page Sidebar -->
      
     </div>
  
  
  <!-- header menu end -->


<style>
.alink{
  text-decoration: none;color: #fff;margin-right: 1.5em;
}
.label-warning {
background-color: #B60000;
}
.label {
-webkit-border-radius: 100%;
-moz-border-radius: 100%;
border-radius: 100%;
position: absolute;
top: 2px;
right: 205px;
font-size: 10px;
font-weight: normal;
width: 15px;
height: 15px;
line-height: 1.0em;
text-align: center;
padding: 2px;
display: inline;
font-size: 75%;
font-weight: bold;
line-height: 1;
color: #fff;
text-align: center;
white-space: nowrap;
vertical-align: baseline;
}

.label_a {
-webkit-border-radius: 100%;
-moz-border-radius: 100%;
border-radius: 100%;
position: absolute;
top: 2px;
right: 256px;

font-size: 10px;
font-weight: normal;
width: 15px;
height: 15px;
line-height: 1.0em;
text-align: center;
padding: 2px;
display: inline;
font-size: 75%;
font-weight: bold;
line-height: 1;
color: #fff;
text-align: center;
white-space: nowrap;
vertical-align: baseline;
}
.label_r{
  -webkit-border-radius: 100%;
-moz-border-radius: 100%;
border-radius: 100%;
position: absolute;
top: 2px;
right: 305px;

font-size: 10px;
font-weight: normal;
width: 15px;
height: 15px;
line-height: 1.0em;
text-align: center;
padding: 2px;
display: inline;
font-size: 75%;
font-weight: bold;
line-height: 1;
color: #fff;
text-align: center;
white-space: nowrap;
vertical-align: baseline;
}
.label-danger{
  background-color: #F70000;
}
.label-success {
  background-color: #5cb85c;
}


</style>
<script type="text/javascript" src="<?php    echo URL;?>public/js/common.js"></script>
<script src="<?php    echo URL;?>public/js/modernizr.custom.17475.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquerypp.custom.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery.elastislide.js"></script>

  
<script type="text/javascript" src="<?php    echo URL;?>public/js/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui-timepicker-addon.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/payment.js"></script>