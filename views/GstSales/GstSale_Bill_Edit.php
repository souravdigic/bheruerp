<?php     


$is = $this->Invoice_Select;


$cd = $is['customer_details_data'];

$cityy = $cd[0]['city'];
$statey = $cd[0]['state'];
$countryy = $cd[0]['country'];
/*$cityx = $this->city;
$countryx = $this->country;
$statex = $this->state;*/


?>

 
<style type="text/css">
  br{
    clear: both;
  }
</style>
<link href="<?php      echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php      echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php      echo URL;?>public/js/jquery-ui.js"></script>

<div id="Dashbord_Msg">
  <?php     
    echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	$arr = $this->Invoice_Select;

  ?>
</div>
<?php      $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php      $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
  <div id="links_tabs">
    <a href="<?php      echo URL;?>GstSales"><i class="fa fa-align-justify"></i>Invoice Bill Details</a>
    <a href="<?php      echo URL;?>GstSales/GstSale_Bill"><i class="fa fa-plus"></i>Invoice Bill Add</a>
    <a class="prese"><i class="fa fa-wrench"></i>GstSales Bill Edit</a>
  </div>
  <?php     
    
    if(Session::get('Email') == 'admin@bheru.in'){
      ?>
        <div id="data_div">

  <div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
    <br/>
      <label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
    <div class="ui-widget" id="data_display">
    </div>
    <br/><br/>
  </div>
  
  <div id="data_border" style="margin-left:2%;width:40%;float:left;border-top: 1px solid #CDCDCD;padding:1.5%;border-bottom: 1px solid #CDCDCD;">
    <form action="#" method="POST">
      <label for="Qt_Number" style="width:100px;margin-right:2%;">Qt Number <font color="red">*</font> </label><input type="text" id="Qt_Number" name="Qt_Number" style="width:100px;margin-right:2%;"> <input type="submit" style="width:80px;color:#fff;" class="btn btn-blue btn-block">
    </form>
  </div>
  <br/>
  <?php      foreach ($this->Invoice_Select['customer_details_data'] as $customer_details_data_values) {?>
  <form action="<?php      echo URL;?>GstSales/Invoice_Update" method="POST" enctype="multipart/form-data">
    
    <h3>Customer Details</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">

      <div style="float:left;width:50%;">
          <label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" value="<?php      echo $customer_details_data_values['company_name'];?>" placeholder="Company Name"><br/>
          
          <label>GST Number </label><input type="text" name="GST_Number" value="<?php      echo $customer_details_data_values['gst_number'];?>" id="GST_Number" placeholder="GST Number" ><br/>
          <input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id"  value="<?php      echo $customer_details_data_values['c_d_id'];?>" id="c_d_id"/>


       <label>Bill Number <font color="red">*</font> </label>
          <?php      
$bldate = '';
foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $key => $save_invoice_bill_business_terms_value) {
$bldate = $save_invoice_bill_business_terms_value['date_dis'];
            echo '<input type="number" name="Bill_Number" value="'.$save_invoice_bill_business_terms_value['num_form'].'" id="Bill_Number" readonly>';
            echo '<input type="hidden" value="'.$save_invoice_bill_business_terms_value['rand_code'].'" id="rad_code" name="rad_code">';
          }?>
          <br/>

            <label>Manuall Bill Number <font color="red">*</font> </label>
          <?php      
//$bldate = '';
foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $key => $save_invoice_bill_business_terms_value) {
if($save_invoice_bill_business_terms_value['for']==3)
{
    echo '<input type="text" name="manually_invoice_number" value="'.$save_invoice_bill_business_terms_value['manually_invoice_number'].'" id="manually_invoice_number" required>';
}
else
{
      echo '<input type="text" name="manually_invoice_number" value="'.$save_invoice_bill_business_terms_value['manually_invoice_number'].'" id="manually_invoice_number">';
}
        
           
          }?>
          <br/>
        </div>
        <div style="float:left;width:50%;">
<label>Bill Date <font color="red">*</font> </label><input type="text" value="<?php      echo $bldate;?>" style="width:30%;" name="Bill_Date" id="Bill_Date" placeholder="Date.."><br/>

<script type="text/javascript">
          
            // $("#Bill_Date").datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
             $("#Bill_Date").datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate",$(this).val());
          </script>
<label style="display: none;">Select State Of Supply <font color="red">*</font> </label>
             <select name="state_of_supply" id="state_of_supply"  style="display: none;">
         
               <option value="">Pls Select State of Supply</option> 
             <?php     foreach($this->states as $key=>$val){?>
             <option value="<?php    echo $key;?>" <?php    if(strtoupper($save_invoice_bill_business_terms_value['place_of_supply'])==$key){echo 'selected';}?> ><?php    echo $key;?></option>
             <?php    }?>
             </select>
        <br/>

        <label style="display: none;">Place of Supply <font color="red">*</font> </label><input type="hidden" name="place_of_supply" id="place_of_supply"  placeholder="Place Of Supply" value="<?php      echo $save_invoice_bill_business_terms_value['place_of_supply'];?>"><br/>

<label>Price Type <font color="red">*</font> </label>
             <select name="price_type" id="price_type">
             <option value="INR" <?php      if($save_invoice_bill_business_terms_value['price_type']=='INR'){echo 'selected';}?> >INR</option>
             <option value="USD" <?php      if($save_invoice_bill_business_terms_value['price_type']=='USD'){echo 'selected';}?> >USD</option>
             </select>
        <br/>

        </div>
        
        <!--<div style="float:left;width:50%;">
          <label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" value="<?php      echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name" value="<?php      echo $customer_details_data_values['customer_name'];?>"><br/>
          

          <label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number" value="<?php      echo $customer_details_data_values['cst_number'];?>"><br/>

          <label>GST Number </label><input type="text" name="GST_Number" id="GST_Number" placeholder="GST Number" value="<?php      echo $customer_details_data_values['gst_number'];?>" pattern=".{15,15}" required title="Only 15 Character"><br/>
          <input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id" value="<?php      echo $customer_details_data_values['c_d_id'];?>"/>
        </div>
        
        <div style="float:left;width:50%;">
        
          <label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name" value="<?php      echo $customer_details_data_values['department_name'];?>"><br/>
          <label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No." value="<?php      echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"><?php      echo $customer_details_data_values['ref_no'];?></textarea><br/>
          
        </div>

        <div style="float:left;width:50%;">
          <label>Company Code <font color="red">*</font> </label>
          <input type="text" name="Company_Code" placeholder="Company Code" id="Company_Code" value="<?php      echo $customer_details_data_values['customer_code'];?>"><br/>
          <label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number" value="<?php      echo $customer_details_data_values['ecc_number'];?>"><br/>
          <label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" value="<?php      echo $customer_details_data_values['area_location'];?>"><br/>
          
          <label>Country <font color="red">*</font> </label>
		  <select id="Country" name="Country">
		  
		
		  
		  <?php     
		  
		  foreach($countryx as $key)
		  {
			 
			 
		if($key['id']==$countryy)
		{
		 echo '<option value="'.$key['id'].'" selected="selected">'.$key['name'].'</option>';		
		}
		else
		{
          echo '<option value="'.$key['id'].'">'.$key['name'].'</option>';			
        }
         		
		  }
		
		  
		  ?>
		  </select>
		 <br/>
          <label>State <font color="red">*</font> </label>
		  <select id="State" name="State">
		   <?php     
		  
		  foreach($statex as $key)
		  {
							 
		if($key['id']==$statey)
		{
		 echo '<option value="'.$key['id'].'" selected="selected">'.$key['name'].'</option>';		
		}
		else
		{
          echo '<option value="'.$key['id'].'">'.$key['name'].'</option>';			
        }
         		
		  }		
		  
		  
		  ?>
		  </select>
		 <br/>
          <label>City <font color="red">*</font> </label>
		  <select id="City" name="City">
		    <?php     
		  
		  foreach($cityx as $key)
		  {
					 
		if($key['id']==$cityy)
		{
		 echo '<option value="'.$key['id'].'" selected="selected">'.$key['name'].'</option>';		
		}
		else
		{
          echo '<option value="'.$key['id'].'">'.$key['name'].'</option>';			
        }		
		  
		  }
		  ?>
		  </select>
		 
		  <br/>
          
        </div>

        <div style="float:left;width:50%;">
          <label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" value="<?php      echo $customer_details_data_values['mobile_number'];?>"><br/>
          <label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" value="<?php      echo $customer_details_data_values['landline_number'];?>"><br/>
          <label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code" value="<?php      echo $customer_details_data_values['pin_code'];?>"><br/>
          <label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark" value="<?php      echo $customer_details_data_values['landmark'];?>"><br/>
          <label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax" value="<?php      echo $customer_details_data_values['fax'];?>"><br/>
          <label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php      echo $customer_details_data_values['email'];?>"><br/>
          <?php      }?>
          <label>Bill Number <font color="red">*</font> </label>
          <?php      
$bldate = '';
foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $key => $save_invoice_bill_business_terms_value) {
$bldate = $save_invoice_bill_business_terms_value['date_dis'];
            echo '<input type="number" name="Bill_Number" value="'.$save_invoice_bill_business_terms_value['invoice_number'].'" id="Bill_Number" readonly>';
            echo '<input type="hidden" value="'.$save_invoice_bill_business_terms_value['rand_code'].'" id="rad_code" name="rad_code">';
          }?>
          <br/>
<label>Bill Date <font color="red">*</font> </label><input type="text" value="<?php      echo $bldate;?>" style="width:30%;" name="Bill_Date" id="Bill_Date" placeholder="Date.."><br/>
<label>Select State Of Supply <font color="red">*</font> </label>
             <select name="state_of_supply" id="state_of_supply"  required>
         
               <option value="">Pls Select State of Supply</option> 
             <?php     foreach($this->states as $key=>$val){?>
             <option value="<?php    echo $key;?>" <?php    if(strtoupper($save_invoice_bill_business_terms_value['place_of_supply'])==$key){echo 'selected';}?> ><?php    echo $key;?></option>
             <?php    }?>
             </select>
        <br/>

        <label>Place of Supply <font color="red">*</font> </label><input type="text" name="place_of_supply" id="place_of_supply"  placeholder="Place Of Supply" value="<?php      echo $save_invoice_bill_business_terms_value['place_of_supply'];?>"><br/>

<label>Price Type <font color="red">*</font> </label>
             <select name="price_type" id="price_type">
             <option value="INR" <?php      if($save_invoice_bill_business_terms_value['price_type']=='INR'){echo 'selected';}?> >INR</option>
             <option value="USD" <?php      if($save_invoice_bill_business_terms_value['price_type']=='USD'){echo 'selected';}?> >USD</option>
             </select>
        <br/>
         
        </div>-->

    </div>
    <br />
  
    
     

  
    <br style="clear: both;"/>
    <h3>Item Add</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
      
      <div id="data_save_ajax" style="display:block;">
     <!-- <span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
            <span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
            <span class="main" style="width:200px;float:left;"><b>Description</b></span>
            <span class="main" style="width:45px;float:left;"><b>Qty</b></span>
            <span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
            <span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

            <span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
            
            <span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
            <span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

            <span class="main" style="width:55px;float:left;"><b>Delete</b></span>-->

            <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        
        <span style="float:left;margin-left:487px;"><b>IGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:70px;"><b>CGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:72px;"><b>SGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        

        
        <br>
                <span style="float:left;margin-left:35px;"><b>Item</b><br/><input type="hidden" id="HSN1" style="width:50px;"></span>
        <span style="float:left;margin-left:35px;"><b>HSN/SAC</b><br/><input type="hidden" id="HSN1" style="width:50px;"></span>
        <span style="float:left;margin-left:10px;"><b>Item Description</b><br/><textarea id="Description1" style="width:100px;display:none;"></textarea></span>
        <span style="float:left;margin-left:20px;"><b>Qty</b><br/><input type="hidden" id="Qty1" style="width:50px;"></span>
        <span style="float:left;margin-left:13px;"><b>Unit</b><br/><input type="hidden" id="Unit1" style="width:40px;"></span>
        <span style="float:left;margin-left:21px;"><b>Rate</b><br/><input type="hidden" id="Rate1" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:20px;"><b>Total</b><br/><input type="hidden" value="" id="Total1" readonly style="width:70px;"></span>
        <span style="float:left;margin-left:20px;"><b>Discount</b><br/><input type="hidden" value="" id="Discount1"  style="width:40px;"></span>
        <span style="float:left;margin-left:20px;"><b>Gross</b><br/><input type="hidden" value="" id="Gross1" readonly style="width:70px;"></span>

        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="hidden" id="iRate1" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:17px;"><b>Amount</b><br/><input type="hidden" id="iAmount1" value="" placeholder="%" style="width:60px;" readonly ></span>
        
        <span style="float:left;margin-left:20px;"><b>Rate</b><br/><input type="hidden" id="cRate1" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:17px;"><b>Amount</b><br/><input type="hidden" id="cAmount1" value="" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:20px;"><b>Rate</b><br/><input type="hidden" id="sRate1" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:20px;"><b>Amount</b><br/><input type="hidden" id="sAmount1" value="" placeholder="%" style="width:50px;" readonly ></span>
        <span style="float:left;margin-left:20px;"><b>Total</b><br/><input type="hidden" id="sAmount1" value="" placeholder="%" style="width:50px;" readonly ></span>
      <div id="sub_">
      <?php     
      $count = 1;$sum = 0;
      foreach ($this->Invoice_Select['add_items_manage_data'] as $key => $a_i_m_value) {
        $a_i_m_value['id']=$a_i_m_value['item_id'];

        echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['id'].'">';
        echo '<span style="float:left;display:block;width:20px;border-left:1px solid #eee;margin-left:2px;">'.$count++.'</span>';
        echo '<span style="float:left;display:block;width:60px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:200px;float:left;" value="'.$a_i_m_value['item_name'].'" id="item_name_'.$a_i_m_value['id'].'"></span>';
        //echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';

         echo '<span style="float:left;display:block;width:60px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:200px;float:left;" value="'.$a_i_m_value['hsn'].'" id="HSN_'.$a_i_m_value['id'].'"></span>';
        
    echo '<span style="float:left;display:block;width:130px;padding:0px;"><textarea style="margin-top:5px;margin-bottom:6px;padding:0px;width:130px;float:left;" id="description_'.$a_i_m_value['id'].'">'.$a_i_m_value['description'].'</textarea></span>';

        echo '<span id="qty_input" style="float:left;display:block;width:35px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['id'].'"></span>';
        echo '<span id="unit_input" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['unit'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="unit_'.$a_i_m_value['id'].'"></span>';
        echo '<span id="rate_input" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['id'].'"></span>';

        echo '<span id="total_input" style="float:left;display:block;width:60px;padding:0px;"><input type="text" style="width:60px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="total_'.$a_i_m_value['id'].'" readonly></span>';

        echo '<span class="dis_edit" id="discount_input"  style="float:left;display:block;width:55px;padding:0px;"><input type="text" style="width:55px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="discount_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
        echo '<span style="float:left;display:block;width:70px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['gross'].'" id="gross_'.$a_i_m_value['id'].'" readonly></span><span class="gross_span" style="display:none;">'.$a_i_m_value['gross'].'</span>';

       

        echo '<span id="irate_input"  style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['irate'].'" id="iRate_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';

        echo '<span style="float:left;display:block;width:70px;padding:0px;" class="total_"><input type="text" style="width:70px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['iamount'].'" id="iAmount_'.$a_i_m_value['id'].'" readonly></span><span class="iamount_span" style="display:none;">'.$a_i_m_value['iamount'].'</span>';

        echo '<span id="crate_input"  style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['crate'].'" id="cRate_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';

        echo '<span style="float:left;display:block;width:70px;padding:0px;" class="total_"><input type="text" style="width:70px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['camount'].'" id="cAmount_'.$a_i_m_value['id'].'" readonly></span><span class="camount_span" style="display:none;">'.$a_i_m_value['camount'].'</span>';

         echo '<span id="srate_input"  style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['srate'].'" id="sRate_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';

        echo '<span style="float:left;display:block;width:70px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['samount'].'" id="sAmount_'.$a_i_m_value['id'].'" readonly></span><span class="samount_span" style="display:none;">'.$a_i_m_value['samount'].'</span>';

        echo '<span style="float:left;display:block;width:70px;padding:0px;" class="total_"><input type="text" style="width:70px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total_amount'].'" id="Total_amount_'.$a_i_m_value['id'].'" readonly></span>';


        echo '<span style="float:left;display:block;width:75px;">';
        echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$a_i_m_value['a_i_m_id'].'---'.$a_i_m_value['id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red '.$a_i_m_value['id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-save"></i>';
        echo '</a>';
        echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$a_i_m_value['id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-trash-o delete"></i>';
        echo '</a>';
        echo '</span>';
        echo '<input type="hidden" value="'.$a_i_m_value['id'].'" id="add_item_id">';
        echo '<input type="hidden" value="'.$a_i_m_value['item_name'].'" id="hsn_v_'.$a_i_m_value['id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['description'].'" id="description_v_'.$a_i_m_value['id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['qty'].'" id="qty_v_'.$a_i_m_value['id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['rate'].'" id="rate_v_'.$a_i_m_value['id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['total'].'" id="total_v_'.$a_i_m_value['id'].'">';
        echo '</div><br/>';
$sum += $a_i_m_value['gross'];
      }?>
      </div>
      <div id="sub"></div>

      </div>
      <br style="clear: both;"/>

      <div class="q_yab">
        <input type="hidden"  id="ToTalQty" readonly>
			<input type="hidden"  id="I_ID" value="">
     
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        
        
<span style="float:left;margin-left:625px;"><b>IGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:75px;"><b>CGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        <span style="float:left;margin-left:63px;"><b>SGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        

        
        <br>
                <span style="float:left;margin-left:10px;"><b>Item</b><br/><input type="text" id="Item_name" style="width:60px;"></span>
        <span style="float:left;margin-left:10px;"><b>HSN/SAC</b><br/><input type="text" id="HSN" style="width:60px;"></span>
        <span style="float:left;margin-left:10px;"><b>Item Description</b><br/><textarea id="Description" style="width:110px;"></textarea></span>
        <span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
        <!--<span style="float:left;margin-left:10px;"><b>Unit</b><br/><input type="text" id="Unit" style="width:50px;" value="0"></span>-->
        <span style="float:left;margin-left:10px;width:40px;"><b>Unit</b><br/><select id="Unit"><option value="Nos">Nos</option><option value="Pcs">Pcs</option><option value="Mtr">Mtr</option></select></span>
        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="Rate" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Total</b><br/><input type="text" value="" id="Total" readonly style="width:70px;"></span>
        <span style="float:left;margin-left:10px;"><b>Discount</b><br/><input type="text" value="" id="Discount"  style="width:60px;"></span>
        <span style="float:left;margin-left:10px;"><b>Gross</b><br/><input type="text" value="" id="Gross" readonly style="width:70px;"></span>
        
        

        

        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="iRate" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="iAmount" value="" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="cRate" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="cAmount" value="" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="sRate" value="" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="sAmount" value="" placeholder="%" style="width:50px;" readonly ></span>
        <span style="float:left;margin-left:10px;"><b>Total</b><br/><input type="text" id="Total_amount" value="" placeholder="%" style="width:50px;" readonly ></span>


      


        <span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style"  onClick="add_click_append();">Add</a></span>
      </div>
      <div style="float:left;">
        <font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
      </div>
<?php      foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value2) {?>
<?php     
$GstSales_tax_s=0;
        if(!empty($save_invoice_bill_business_terms_value2['GstSales_tax'])){
              if($save_invoice_bill_business_terms_value2['GstSales_tax'] == '0'){
                $GstSales_tax = '';
                $GstSales_tax_s = '0';
              }else{
                $GstSales_tax = 'VAT '.$save_invoice_bill_business_terms_value2['GstSales_tax'].'%';
                $GstSales_tax_s = $save_invoice_bill_business_terms_value2['GstSales_tax'];
              }

        }else if(!empty($save_invoice_bill_business_terms_value2['cst'])){
        if($save_invoice_bill_business_terms_value2['cst'] == '0'){
                $GstSales_tax = '';
                $GstSales_tax_s = '0';
              }else{
                $GstSales_tax = 'CST '.$save_invoice_bill_business_terms_value2['cst'].'%';
                $GstSales_tax_s = $save_invoice_bill_business_terms_value2['cst'];
              }
        }

        $percentage = $GstSales_tax_s;
        $totle_sum = $sum;

        $new_width = ($percentage / 100) * $totle_sum;
        $grand_total = $sum+$new_width;
      ?>
      <br style="clear: both;"/>
     <!-- <input type="text" name="nett_amount" id="nett_amount" value="<?php      //echo number_format($grand_total,2);?>" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>-->
       
        <input type="text" name="nett_amount" id="nett_amount" value="" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>

    </div>

    <br style="clear: both;"/>
    <h3>Business Terms</h3>
    <?php     //print_r($save_invoice_bill_business_terms_value2);?>
    <input type="hidden" id="id_" name="id_" value="<?php      echo $save_invoice_bill_business_terms_value2['s_i_b_b_t_id'];?>">
     <div style="float:left;width:50%;">
      <?php   
      $next=explode("-",$save_invoice_bill_business_terms_value2['next_invoice_date']);
    //echo $_POST['next_quotation_date'];exit;
  $next_invoice_date=$next[2].'-'.$next[1].'-'.$next[0];
  //echo $next_invoice_date;
      ?>

      <label>Next Invoice Date <font color="red">*</font> </label><input type="text" style="width:90px;" value="<?php    echo $next_invoice_date; ?>" name="next_invoice_date" id="next_invoice_date">
        
      <br/>
          <script type="text/javascript">
            $("#next_invoice_date").datepicker({ dateFormat: 'dd-mm-yy', minDate:new Date()}).datepicker("setDate",$(this).val());
               
        
             //$("#Bill_Date").datepicker({ dateFormat: 'dd-mm-yy', minDate:new Date()}).datepicker("setDate",$(this).val());
          </script>

          <!--<label>VAT <font color="red">*</font> </label>--><input onkeypress="return isNumberKey(event)" type="hidden" name="Sales_Tax" id="Sales_Tax" value="<?php      echo $save_invoice_bill_business_terms_value2['sales_tax'];?>" autocomplete="off" onKeyup="calc_total_num();" readonly><br/>
          <!--<label>CST <font color="red">*</font> </label>--><input type="hidden" name="CST" onKeyup="calc_total_num();" id="CST" value="<?php      echo $save_invoice_bill_business_terms_value2['cst'];?>" readonly><br/>    

          <label>GST <font color="red">*</font> </label><input type="text" onKeyup="calc_total_num();" name="GST" id="GST" value="<?php      echo $save_invoice_bill_business_terms_value2['gst'];?>"><br/> 

          <label>P&F <font color="red">*</font> </label><input  onKeyup="calc_total_num()" type="text" name="P_and_F" id="P_and_F" value="<?php      echo $save_invoice_bill_business_terms_value2['p_f'];?>"><br/>
          <label>Insurance <font color="red">*</font> </label><input type="text" onKeyup="calc_total_num()" name="Insurance" id="Insurance" value="<?php      echo $save_invoice_bill_business_terms_value2['insurance'];?>"><br/>
          <?php     
            if(!empty($save_invoice_bill_business_terms_value2['l_r_no_date'])){
              $l_r_no_date = $save_invoice_bill_business_terms_value2['l_r_no_date'];
            }else{
              $l_r_no_date = date('d-m-Y');
            }
          ?>
          <label>L/R No <font color="red">*</font> </label><input type="text" name="L_R_No" id="L_R_No" value="<?php      echo $save_invoice_bill_business_terms_value2['lr_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php      echo $l_r_no_date;?>" name="L_R_No_Date"><br/>
          <label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required><?php      echo $save_invoice_bill_business_terms_value2['n_b'];?></textarea><br/>
         
        </div>
        
        <div style="float:left;width:50%;">
          <!--<label>ED <font color="red">*</font> </label>--><input type="hidden" name="ED" id="ED" value="<?php      echo $save_invoice_bill_business_terms_value2['ed'];?>"><br/>
          <label>Freight <font color="red">*</font> </label><input type="text" name="Freight"  onKeyup="calc_total_num()" value="<?php      echo $save_invoice_bill_business_terms_value2['freight'];?>" id="Freight" placeholder="Freight.."><br/>
          <?php     
          
            if(!empty($save_invoice_bill_business_terms_value2['order_no_date'])){
              $order_no_date = $save_invoice_bill_business_terms_value2['order_no_date'];
            }else{
              $order_no_date = date('d-m-Y');
            }
          ?>
          <label>Order No <font color="red">*</font> </label><input type="text" name="Order_No" id="Order_No" value="<?php      echo $save_invoice_bill_business_terms_value2['order_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php      echo $order_no_date;?>" name="Order_No_Date"><br/>
          
        <?php      }?>
          <label>For <font color="red">*</font> </label>
          <select name="For" required onchange="select_company(this.value);">
          
          <?php     
            foreach ($this->Invoice_Select['Company_Details_Data'] as $value_c_d) {
                foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value4) {
                  if($save_invoice_bill_business_terms_value4['for'] == $value_c_d['c_d_id']){
                    echo '<option value="'.$value_c_d['c_d_id'].'" selected>'.$value_c_d['company_name'].'</option>';
                  }else{
                    echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
                  }
                }
            }
          ?>
          </select><br/>
           <script>
            
            function select_company(id)
{
  //loader_image('start');
  if(id==3)
  {

$("#manually_invoice_number").prop("required",true);
  }
  else
  {
    $("#manually_invoice_number").prop("required",false);
  }
var bank_html='<input type="hidden" value="0" name="select_bank">';
  if(id==2)
  {
 bank_html='<label>Select bank <font color="red">*</font> </label><select name="Select_Bank" required><option value="">Please Select bank</option>';
bank_html+='<option value="1">Allahabad bank</option>';
bank_html+='<option value="2">Karur Vysya Bank</option>';
bank_html+='</select><br/>';
  }
  else if(id==4)
  {
 bank_html='<label>Select bank <font color="red">*</font> </label><select name="Select_Bank" required>';

bank_html+='<option value="3">Karur Vysya Bank</option>';
bank_html+='</select><br/>';
  }
//alert(bank_html);
$("#select_bank").html(bank_html);

/*$.ajax({
url:URL+'GstQuotation/get_max_Quotation_number_by_company/'+id,
type:'POST',
success:function(data){

  $("#Bill_Number").val(data);
  loader_image('end');
}


});*/

}
          </script>
          <div id="select_bank">
            <?php     if ($save_invoice_bill_business_terms_value4['for']==2){
              ?>
<select name="Select_Bank" style="display: none;"><option value="">Please Select bank</option>
<option value="1" <?php     if($save_invoice_bill_business_terms_value4['bank']=='1'){echo 'selected';}?> >Allahabad bank</option>
<option value="2" <?php     if($save_invoice_bill_business_terms_value4['bank']=='2'){echo 'selected';}?>>Karur Vysya Bank</option>
</select>
              <?php   


            }
                else if ($save_invoice_bill_business_terms_value4['for']==4){ ?>

<select name="Select_Bank" style="display: none;">

<option value="3" <?php     if($save_invoice_bill_business_terms_value4['bank']=='3'){echo 'selected';}?>>Karur Vysya Bank</option>
</select>

               <?php    }else{
                ?>
                <input type="hidden" name="Select_Bank" value="0">
                <?php   
               }

            ?>
          </div>
           <?php      foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value3) {?>
            <label>Despatch to <font color="red">*</font> </label><input type="text" name="despatch_to" id="despatch_to" value="<?php      echo $save_invoice_bill_business_terms_value2['despatch_to'];?>"><br/>

            <?php     
            if(!empty($save_invoice_bill_business_terms_value2['delivery_challan_no_date'])){
              $delivery_challan_no_date = $save_invoice_bill_business_terms_value2['delivery_challan_no_date'];
            }else{
              $delivery_challan_no_date = date('d-m-Y');
            }

            ?>
            <label>Delivery Challan No <font color="red">*</font> </label><input type="text" name="Delivery_Challan_No" id="Delivery_Challan_No" value="<?php      echo $save_invoice_bill_business_terms_value2['delivery_challan_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php      echo $delivery_challan_no_date;?>" name="Delivery_Challan_No_Date"><br/>
          <?php      }?>
<label>Total</label><input  readonly type="text" name="total_num" id="total_num" value=""><br/>
<label>Round Off</label><input readonly type="text" name="round_off" id="round_off" value=""><br/>
           <label>Payment <font color="red">*</font> </label>
           <?php     
           $int = '';
            if($save_invoice_bill_business_terms_value2['payment_type'] == ''){
              ?>
                <?php      $int = '<input type="text" value="'.$save_invoice_bill_business_terms_value2['payment'].'"> <b style="color:red;font-weight:bold;">Old Bill</b>';?> 
              <?php     
            }
              //echo $int;

              ?>
             <!-- <label></label>-->
          
            <?php     
                $arr = array('credit'=>'Credit','NEFT'=>'NEFT','Advance'=>'Advance','cash'=>'Cash','cheque'=>'Cheque','creditcard'=>'Creditcard','debitcard'=>'Debitcard','imps'=>'Imps');
             
              
            ?>
         
              <select name="payment" id="Payment">
            <option value="" disabled selected>Select</option>
            
            <?php     
            foreach($arr as $key => $val)
            {
            ?>
            <option value="<?php      echo $key;?>" <?php      if($key==$save_invoice_bill_business_terms_value2['payment_type']){echo 'selected'; }?> ><?php      echo $val;?></option>
            <?php     
            }
            ?>
          </select>
              <br/>
              <div id="Payment_Values">
                <?php     
                  if($save_invoice_bill_business_terms_value2['payment_type'] == 'credit'){
                    echo '<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" value="'.$save_invoice_bill_business_terms_value2['credit_date'].'" name="date_credit" id="date_credit" required>';
                   // echo '<br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="'.$save_invoice_bill_business_terms_value2['credit_advance_amount'].'" required>';
                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cash'){

                  }
                  else if($save_invoice_bill_business_terms_value2['payment_type'] == 'NEFT'){
  echo '<br/><label>Bank name <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['bank_name'].'" name="bank_name" id="bank_name" required>';
                    echo '<label>UTR Date <font color="red">*</font> </label><input type="text" name="utr_date" id="utr_date" value="'.$save_invoice_bill_business_terms_value2['utr_date'].'"  required>';

                     echo '<label>Deposited Bank <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['deposited_bank'].'" name="d_bank_name" id="d_bank_name"  required>';

                      echo '<br/><label>UTR NO <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['utr_no'].'" name="utr_no" id="utr_no"  required>';
                  }

                  else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cheque'){
                    echo '<label>Cheque Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" required>';
                    echo '<br/><label>Bank name <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['bank_name'].'" name="bank_name" id="bank_name" required>';
                    echo '<label>Branch <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['branch'].'" name="branch" id="branch" required>';
                    echo '<br/><label>cheque number <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_number'].'" name="cheque_number" id="cheque_number" onkeypress="return isNumberKey(event)" required>';                    
                    echo '<label>cheque date <font color="red">*</font> </label><input type="text"  value="'.$save_invoice_bill_business_terms_value2['cheque_date'].'" onkeyup="get_state();" name="cheque_date" id="cheque_date"  required>';
                   // echo '<br/><label>Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>';
                     echo '<label>Deposited Bank <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['deposited_bank'].'" name="d_bank_name" id="d_bank_name"  required>';
                  }
                  else if($save_invoice_bill_business_terms_value2['payment_type'] == 'creditcard'){
         echo '<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  value="'.$save_invoice_bill_business_terms_value2['credit_card_name'].'" required>';
         echo '<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   value="'.$save_invoice_bill_business_terms_value2['credit_card_number'].'" required>';
          }
      else if($save_invoice_bill_business_terms_value2['payment_type'] == 'debitcard'){
         echo '<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  value="'.$save_invoice_bill_business_terms_value2['debit_card_name'].'" required>';
          echo '<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  value="'.$save_invoice_bill_business_terms_value2['debit_card_number'].'" required>';
            echo '<label>Debit Card Amount  <font color="red">*</font> </label><input type="text" name="debitcard_amount" id="debitcard_amount"  value="'.$save_invoice_bill_business_terms_value2['debitcard_amount'].'" required>';
          echo '<label>Debit Card Date  <font color="red">*</font> </label><input type="text" name="debitcard_date"  id="debitcard_date"  value="'.$save_invoice_bill_business_terms_value2['debitcard_date'].'" required>';
          }
           else if($save_invoice_bill_business_terms_value2['payment_type'] == 'imps'){
         echo '<label>Imps No  <font color="red">*</font> </label><input type="text" name="imps_no" id="imps_no"  value="'.$save_invoice_bill_business_terms_value2['imps_no'].'" required>';
          echo '<label>Imps Amount  <font color="red">*</font> </label><input type="text" name="imps_amount" id="imps_amount"  value="'.$save_invoice_bill_business_terms_value2['imps_amount'].'" required>';

           echo '<label>Imps Date <font color="red">*</font> </label><input type="text" name="imps_date"  id="imps_date"  value="'.$save_invoice_bill_business_terms_value2['imps_date'].'" required>';
          echo '<label>Imps Bank  <font color="red">*</font> </label><input type="text" name="imps_bank" id="imps_bank"  value="'.$save_invoice_bill_business_terms_value2['imps_bank'].'" required>';

          }
          else if($save_invoice_bill_business_terms_value2['payment_type']=='Advance')
          {
            echo '<label>Advance Amount paid <font color="red">*</font> </label><input type="text" name="amount_advance" id="amount_advance" value="'.$save_invoice_bill_business_terms_value2['amount_advance'].'" required><br/>';
           echo '<label>Advanced Date  <font color="red">*</font> </label><input type="text" name="adv_date" id="adv_date"  value="'.$save_invoice_bill_business_terms_value2['adv_date'].'" required>'; 
             echo '<br><label>Advanced payment  <font color="red">*</font> </label><br><select name="advance_payment_type" id="advance_payment_type">';
           $val_array = array('credit','NEFT','cash','cheque','imps');
              foreach ($val_array as $val_array_value) {
                
                if($val_array_value == $save_invoice_bill_business_terms_value2['advance_payment_type']){
                  echo '<option selected value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }else{
                  echo '<option value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }
              }
           
          echo '</select><br>';

          }
                ?>
              </div> <br/>

              <div id="Payment_Values1">
                <?php     
                  if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'credit'){
                    echo '<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" value="'.$save_invoice_bill_business_terms_value2['credit_date'].'" name="date_credit" id="date_credit" required>';
                   // echo '<br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="'.$save_invoice_bill_business_terms_value2['credit_advance_amount'].'" required>';
                  }else if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'cash'){

                  }

else if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'NEFT'){
  echo '<br/><label>Bank name <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['bank_name'].'" name="bank_name" id="bank_name" required>';
                   

                   echo '<label>UTR Date <font color="red">*</font> </label><input type="text" name="utr_date" id="utr_date" value="'.$save_invoice_bill_business_terms_value2['utr_date'].'"  required>';

                   // echo '<label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" value="'.$save_invoice_bill_business_terms_value2['branch'].'"  required>';


                     echo '<label>Deposited Bank <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['deposited_bank'].'" name="d_bank_name" id="d_bank_name"  required>';

                      echo '<br/><label>UTR NO <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['utr_no'].'" name="utr_no" id="utr_no"  required>';
                  }
                  else if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'cheque'){
                    echo '<label>Cheque Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" required>';
                    echo '<br/><label>Bank name <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['bank_name'].'" name="bank_name" id="bank_name" required>';
                    echo '<label>Branch <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['branch'].'" name="branch" id="branch" required>';
                    echo '<br/><label>cheque number <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_number'].'" name="cheque_number" id="cheque_number" onkeypress="return isNumberKey(event)" required>';                    
                    echo '<label>cheque date <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_date'].'" onkeyup="get_state();" name="cheque_date" id="cheque_date"  required>';
                   // echo '<br/><label>Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>';
                     echo '<label>Deposited Bank <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['deposited_bank'].'" name="d_bank_name" id="d_bank_name"  required>';
                  }
                  else if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'creditcard'){
         echo '<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  value="'.$save_invoice_bill_business_terms_value2['credit_card_name'].'" required>';
         echo '<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   value="'.$save_invoice_bill_business_terms_value2['credit_card_number'].'" required>';
          }
      else if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'debitcard'){
         echo '<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  value="'.$save_invoice_bill_business_terms_value2['debit_card_name'].'" required>';
          echo '<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  value="'.$save_invoice_bill_business_terms_value2['debit_card_number'].'" required>';
         echo '<label>Debit Card Amount  <font color="red">*</font> </label><input type="text" name="debitcard_amount" id="debitcard_amount"  value="'.$save_invoice_bill_business_terms_value2['debitcard_amount'].'" required>';
          echo '<label>Debit Card Date  <font color="red">*</font> </label><input type="text" name="debitcard_date" id="debitcard_date"   value="'.$save_invoice_bill_business_terms_value2['debitcard_date'].'" required>';
          }
           else if($save_invoice_bill_business_terms_value2['advance_payment_type'] == 'imps'){
         echo '<label>Imps No  <font color="red">*</font> </label><input type="text" name="imps_no" id="imps_no"  value="'.$save_invoice_bill_business_terms_value2['imps_no'].'" required>';
          echo '<label>Imps Amount  <font color="red">*</font> </label><input type="text" name="imps_amount" id="imps_amount"  value="'.$save_invoice_bill_business_terms_value2['imps_amount'].'" required>';

           echo '<label>Imps Date <font color="red">*</font> </label><input type="text" name="imps_date"  id="imps_date"  value="'.$save_invoice_bill_business_terms_value2['imps_date'].'" required>';
          echo '<label>Imps Bank  <font color="red">*</font> </label><input type="text" name="imps_bank" id="imps_bank"  value="'.$save_invoice_bill_business_terms_value2['imps_bank'].'" required>';

          }
         
                ?>
              </div> <br/>

              <label>Payment Status</label>
          <select name="payment_status" id="payment_status">
            <option value="no" <?php      if($save_invoice_bill_business_terms_value2['payment_status']=='no'){echo "selected";}?> >No</option>
                    <option value="yes" <?php      if($save_invoice_bill_business_terms_value2['payment_status']=='yes'){echo "selected";}?> >Yes</option>
                    
          </select> <br/>
              <?php     
          
           ?>
        </div><br style="clear: both;"/>

        <label></label><input type="submit" value="Update Bill" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
    </div>
    </form>

  </div>
      <?php     
    }
    else{
      ?>


  <div id="data_div">

  <div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
    <br/>
      <label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
    <div class="ui-widget" id="data_display">
    </div>
    <br/><br/>
  </div>
  
  <div id="data_border" style="margin-left:2%;width:40%;float:left;border-top: 1px solid #CDCDCD;padding:1.5%;border-bottom: 1px solid #CDCDCD;">
    <form action="#" method="POST">
      <label for="Qt_Number" style="width:100px;margin-right:2%;">Qt Number <font color="red">*</font> </label><input type="text" id="Qt_Number" name="Qt_Number" style="width:100px;margin-right:2%;"> <input type="submit" style="width:80px;color:#fff;" class="btn btn-blue btn-block">
    </form>
  </div>
  <br/>
  <?php      foreach ($this->Invoice_Select['customer_details_data'] as $customer_details_data_values) {?>
  <form action="<?php      echo URL;?>GstSales/Invoice_Update" method="POST" enctype="multipart/form-data">
    
    <h3>Customer Details</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
        
        <div style="float:left;width:50%;">
          <label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" value="<?php      echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name" value="<?php      echo $customer_details_data_values['customer_name'];?>"><br/>
          <label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number" value="<?php      echo $customer_details_data_values['tin_number'];?>"><br/>
          <label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number" value="<?php      echo $customer_details_data_values['cst_number'];?>"><br/>
          <input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id" value="<?php      echo $customer_details_data_values['c_d_id'];?>"/>
        </div>
        
        <div style="float:left;width:50%;">
        
          <label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name" value="<?php      echo $customer_details_data_values['department_name'];?>"><br/>
          <label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No." value="<?php      echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"><?php      echo $customer_details_data_values['ref_no'];?></textarea><br/>
          
        </div>

        <div style="float:left;width:50%;">
          <label>Company Code <font color="red">*</font> </label>
          <input type="text" name="Company_Code" placeholder="Company Code" id="Company_Code" value="<?php      echo $customer_details_data_values['customer_code'];?>"><br/>
          <label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number" value="<?php      echo $customer_details_data_values['ecc_number'];?>"><br/>
          <label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" value="<?php      echo $customer_details_data_values['area_location'];?>"><br/>
          
          <label>Country <font color="red">*</font> </label><span id="Country_Span">
		  <select id="Country" name="Country">
		  <?php     
		  
		  foreach($countryx as $key)
		  {
					 
		if($key['id']==$countryy)
		{
		 echo '<option value="'.$key['id'].'" selected="selected">'.$key['name'].'</option>';		
		}
		else
		{
          echo '<option value="'.$key['id'].'">'.$key['name'].'</option>';			
        }		
		  
		  }
		  ?>
		  </select>
		  </span><br/>
          <label>State <font color="red">*</font> </label><span id="State_Span">
		  <select id="State" name="State">
		  
		  <?php     
		  
		  foreach($statex as $key)
		  {
					 
		if($key['id']==$statey)
		{
		 echo '<option value="'.$key['id'].'" selected="selected">'.$key['name'].'</option>';		
		}
		else
		{
          echo '<option value="'.$key['id'].'">'.$key['name'].'</option>';			
        }		
		  
		  }
		  ?>
		  </select>
		  </span><br/>
          <label>City <font color="red">*</font> </label><span id="City_Span">
		  <select id="City" name="City">
		  <?php     
		  
		  foreach($cityx as $key)
		  {
					 
		if($key['id']==$cityy)
		{
		 echo '<option value="'.$key['id'].'" selected="selected">'.$key['name'].'</option>';		
		}
		else
		{
          echo '<option value="'.$key['id'].'">'.$key['name'].'</option>';			
        }		
		  
		  }
		  ?>
		  </select>
		  </span><br/>
          
        </div>

        <div style="float:left;width:50%;">
          <label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" value="<?php      echo $customer_details_data_values['mobile_number'];?>"><br/>
          <label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" value="<?php      echo $customer_details_data_values['landline_number'];?>"><br/>
          <label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code" value="<?php      echo $customer_details_data_values['pin_code'];?>"><br/>
          <label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark" value="<?php      echo $customer_details_data_values['landmark'];?>"><br/>
          <label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax" value="<?php      echo $customer_details_data_values['fax'];?>"><br/>
          <label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php      echo $customer_details_data_values['email'];?>"><br/>
          <?php      }?>
          <label>Bill Number <font color="red">*</font> </label>
          <?php      
//$bldate = '';
foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $key => $save_invoice_bill_business_terms_value) {
$bldate = $save_invoice_bill_business_terms_value['date_dis'];            

echo '<input type="number" name="Bill_Number" value="'.$save_invoice_bill_business_terms_value['invoice_number'].'" id="Bill_Number" readonly>';
            echo '<input type="hidden" value="'.$save_invoice_bill_business_terms_value['rand_code'].'" id="rad_code" name="rad_code">';
          }?>
          <br/>
<label>Bill Date <font color="red">*</font> </label><input type="text" value="<?php      echo $bldate;?>" style="width:30%;" name="Bill_Date" id="Bill_Date" placeholder="Date.."><br/>
        </div>

    </div>
    <br />
  
    
     

  
    <br style="clear: both;"/>
    <h3>Item Add</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
      
      <div id="data_save_ajax" style="display:block;">
      <span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
            <span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
            <span class="main" style="width:200px;float:left;"><b>Description</b></span>
            <span class="main" style="width:45px;float:left;"><b>Qty</b></span>
            <span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
            <span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

            <span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
            
            <span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
            <span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

            <span class="main" style="width:55px;float:left;"><b>Delete</b></span>
      <div id="sub_">
      <?php     
      $count = 1;
      foreach ($this->Invoice_Select['add_items_manage_data'] as $key => $a_i_m_value) {
        
        echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['item_id'].'">';
        echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
        echo '<span style="float:left;display:block;width:240px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['item_name'].'" id="item_name_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span id="rate_input" style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span class="dis_edit" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="dis_edit" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis_price'].'" id="dis_price_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['with_dis'].'" id="with_dis_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
        echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" id="total_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span style="float:left;display:block;width:75px;">';
        echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$a_i_m_value['a_i_m_id'].'---'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red '.$a_i_m_value['item_id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-save"></i>';
        echo '</a>';
        echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-trash-o delete"></i>';
        echo '</a>';
        echo '</span>';
        echo '<input type="hidden" value="'.$a_i_m_value['item_id'].'" id="add_item_id">';
        echo '<input type="hidden" value="'.$a_i_m_value['item_name'].'" id="item_name_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['description'].'" id="description_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['qty'].'" id="qty_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['rate'].'" id="rate_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['total'].'" id="total_v_'.$a_i_m_value['item_id'].'">';
        echo '</div><br/>';
      }?>
      </div>
      <div id="sub"></div>

      </div>
      <br style="clear: both;"/>

      <div class="q_yab">
        <input type="hidden"  id="ToTalQty" readonly>
			<input type="hidden"  id="I_ID" value="">
       
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="item_name" style="width:120px;"></span>
        <span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
        <span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
        <span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
        <span style="float:left;margin-left:10px;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
        <span style="float:left;margin-left:10px;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
        <span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
        <span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" onClick="add_click_append();" id="add">Add</a></span>
      </div>
      <div style="float:left;">
        <font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
      </div>
      <br style="clear: both;"/>
      <input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
       
    </div>

    <br style="clear: both;"/>
    <h3>Business Terms </h3>
    <?php      foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value2) {?>
    <input type="hidden" id="id_" name="id_" value="<?php      echo $save_invoice_bill_business_terms_value2['s_i_b_b_t_id'];?>">
    <div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
      <br/>
        <div style="float:left;width:50%;">
          <label>Next Invoice Date2 <font color="red">*</font> </label><input type="text" style="width:90px;" value="<?php      echo $save_invoice_bill_business_terms_value2['next_invoice_date'];?>" name="next_invoice_date" id="next_invoice_date"><br/>
          <script type="text/javascript">
            $("#next_invoice_date").datepicker({ dateFormat: 'dd-mm-yy', minDate:new Date()});
             $("#Bill_Date").datepicker({ dateFormat: 'dd-mm-yy', minDate:new Date()}).datepicker("setDate",$(this).val());
          </script>
          <label>VAT T<font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" name="Sales_Tax" id="Sales_Tax" value="<?php      echo $save_invoice_bill_business_terms_value2['sales_tax'];?>" autocomplete="off" required><br/>
          <label>CST <font color="red">*</font> </label><input type="text" name="CST" id="CST" value="<?php      echo $save_invoice_bill_business_terms_value2['cst'];?>"><br/>        
          <label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="<?php      echo $save_invoice_bill_business_terms_value2['p_f'];?>"><br/>
          <label>Insurance <font color="red">*</font> </label><input type="text" name="Insurance" id="Insurance" value="0" value="<?php      echo $save_invoice_bill_business_terms_value2['insurance'];?>"><br/>
          <?php     
            if(!empty($save_invoice_bill_business_terms_value2['l_r_no_date'])){
              $l_r_no_date = $save_invoice_bill_business_terms_value2['l_r_no_date'];
            }else{
              $l_r_no_date = date('d-m-Y');
            }
          ?>
          <label>L/R No <font color="red">*</font> </label><input type="text" name="L_R_No" id="L_R_No" value="<?php      echo $save_invoice_bill_business_terms_value2['lr_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php      echo $l_r_no_date;?>" name="L_R_No_Date"><br/>
        
          <label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required><?php      echo $save_invoice_bill_business_terms_value2['n_b'];?></textarea><br/>

          <label>Place of Supply <font color="red">*</font> </label><input type="text" name="place_of_supply" id="place_of_supply"  placeholder="Place Of Supply" value="<?php      echo $save_invoice_bill_business_terms_value2['place_of_supply'];?>"><br/>
        </div>
        
        <div style="float:left;width:50%;">
          <label>ED <font color="red">*</font> </label><input type="text" name="ED" id="ED" value="<?php      echo $save_invoice_bill_business_terms_value2['ed'];?>"><br/>
          <label>Freight <font color="red">*</font> </label><input type="text" name="Freight" value="<?php      echo $save_invoice_bill_business_terms_value2['freight'];?>" id="Freight" placeholder="Freight.."><br/>
          <?php     
          
            if(!empty($save_invoice_bill_business_terms_value2['order_no_date'])){
              $order_no_date = $save_invoice_bill_business_terms_value2['order_no_date'];
            }else{
              $order_no_date = date('d-m-Y');
            }
          ?>
          <label>Order No <font color="red">*</font> </label><input type="text" name="Order_No" id="Order_No" value="<?php      echo $save_invoice_bill_business_terms_value2['order_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php      echo $order_no_date;?>" name="Order_No_Date"><br/>
          
        <?php      } ?>
          <label>For <font color="red">*</font> </label>
          <select name="For" required>
          
          <?php     
            foreach ($this->Invoice_Select['Company_Details_Data'] as $value_c_d) {
                foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value4) {
                  if($save_invoice_bill_business_terms_value4['for'] == $value_c_d['c_d_id']){
                    echo '<option value="'.$value_c_d['c_d_id'].'" selected>'.$value_c_d['company_name'].'</option>';
                  }else{
                    echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
                  }
                }
            }
          ?>
          </select><br/>
           <?php      foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value3) {?>
            <label>Despatch to <font color="red">*</font> </label><input type="text" name="despatch_to" id="despatch_to" value="<?php      echo $save_invoice_bill_business_terms_value2['despatch_to'];?>"><br/>

            <?php     
            if(!empty($save_invoice_bill_business_terms_value2['delivery_challan_no_date'])){
              $delivery_challan_no_date = $save_invoice_bill_business_terms_value2['delivery_challan_no_date'];
            }else{
              $delivery_challan_no_date = date('d-m-Y');
            }

            ?>
            <label>Delivery Challan No <font color="red">*</font> </label><input type="text" name="Delivery_Challan_No" id="Delivery_Challan_No" value="<?php      echo $save_invoice_bill_business_terms_value2['delivery_challan_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php      echo $delivery_challan_no_date;?>" name="Delivery_Challan_No_Date"><br/>
          <?php      }?>

           <label>Payment bbb<font color="red">*</font> </label>
            <?php     
           $int = '';
            if($save_invoice_bill_business_terms_value2['payment_type'] == ''){
              ?>
                <?php      $int = '<input type="text" value="'.$save_invoice_bill_business_terms_value2['payment'].'"> <b style="color:red;font-weight:bold;">Old Bill</b>';?> 
              <?php     
            }
              echo $int;
            ?>
              
              <?php     
					
					$arr = array('credit'=>'Credit','NEFT'=>'NEFT','Advance'=>'Advance','cash'=>'Cash','cheque'=>'Cheque','creditcard'=>'Creditcard','debitcard'=>'Debitcard','imps'=>'Imps');
					?>
					<select name="payment" id="Payment">
						<option value="" disabled selected>Select</option>
						
						<?php     
						foreach($arr as $key => $val)
						{
						?>
						<option value="<?php      echo $key;?>"><?php      echo $val;?></option>
						<?php     
						}
						?>
					</select>
              <br/>
              <div id="Payment_Values">
                <?php     
                  if($save_invoice_bill_business_terms_value2['payment_type'] == 'credit'){
                    echo '<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" value="'.$save_invoice_bill_business_terms_value2['credit_date'].'" name="date_credit" id="date_credit" required>';
                    //echo '<br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="'.$save_invoice_bill_business_terms_value2['credit_advance_amount'].'" required>';
                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cash'){

                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cheque'){
                    echo '<label>Cheque Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" required>';
                    echo '<br/><label>Bank name <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['bank_name'].'" name="bank_name" id="bank_name" required>';
                    echo '<label>Branch <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['branch'].'" name="branch" id="branch" required>';
                    echo '<br/><label>cheque number <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_number'].'" name="cheque_number" id="cheque_number" onkeypress="return isNumberKey(event)" required>';                    
                    echo '<label>cheque date1 <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_date'].'" onkeyup="get_state();" name="cheque_date" id="cheque_date"  required>';
                    //echo '<br/><label>Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>';

                       echo '<label>Deposited Bank <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['deposited_bank'].'" name="d_bank_name" id="d_bank_name" onkeypress="return isNumberKey(event)" required>';
                  }
				  else if($save_invoice_bill_business_terms_value2['payment_type'] == 'Advance')
				  {
					  
					 echo '<label>Advance Amount paid <font color="red">*</font> </label><input type="text" name="amount_advance" id="amount_advance" value="'.$save_invoice_bill_business_terms_value2['amount_advance'].'" required><br/>';
					 echo '<label>Advanced Date  <font color="red">*</font> </label><input type="text" name="adv_date" id="adv_date"  value="'.$save_invoice_bill_business_terms_value2['adv_date'].'" required>'; 
				     echo '<br><label>Advanced payment  <font color="red">*</font> </label><br><select name="advance_payment_type" id="advance_payment_type">';
					 $val_array = array('credit','NEFT','cash','cheque');
              foreach ($val_array as $val_array_value) {
                
                if($val_array_value == $save_invoice_bill_business_terms_value2['advance_payment_type']){
                  echo '<option selected value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }else{
                  echo '<option value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }
              }
					 
					echo '</select><br>'; 
					 
				echo '<label>Cheque Amount <font color="red">*</font> </label><input type="text" name="cheque_amount" id="cheque_amount" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'"  required><br/>
       		    
				<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" value="'.$save_invoice_bill_business_terms_value2['bank_name'].'" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" value="'.$save_invoice_bill_business_terms_value2['branch'].'"  required>
       		    <label>city <font color="red">*</font> </label><input type="text" name="city" id="city" onKeyup="get_city();" value="'.$save_invoice_bill_business_terms_value2['city'].'"  required>
			    <label>State <font color="red">*</font> </label><input type="text" name="State" id="State"  onKeyup="get_state();" value="'.$save_invoice_bill_business_terms_value2['State'].'"  required>
			    <label>cheque number <font color="red">*</font> </label><input type="text" name="cheque_number" id="cheque_number" value="'.$save_invoice_bill_business_terms_value2['cheque_number'].'"  onKeyup="get_city();" required>
			    <label>cheque date <font color="red">*</font> </label><input type="text" name="cheque_date" id="cheque_date" value="'.$save_invoice_bill_business_terms_value2['cheque_date'].'"   onKeyup="get_state();" required>
	';	 
				  }
          else if($save_invoice_bill_business_terms_value2['payment_type'] == 'creditcard'){
         echo '<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  value="'.$save_invoice_bill_business_terms_value2['credit_card_name'].'" required>';
         echo '<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   value="'.$save_invoice_bill_business_terms_value2['credit_card_number'].'" required>';
          }
      else if($save_invoice_bill_business_terms_value2['payment_type'] == 'debitcard'){
         echo '<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  value="'.$save_invoice_bill_business_terms_value2['debit_card_name'].'" required>';
          echo '<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  value="'.$save_invoice_bill_business_terms_value2['debit_card_number'].'" required>';

           echo '<label>Debit Card Amount  <font color="red">*</font> </label><input type="text" name="debitcard_amount" id="debitcard_amount"  value="'.$save_invoice_bill_business_terms_value2['debitcard_amount'].'" required>';
          echo '<label>Debit Card Date  <font color="red">*</font> </label><input type="text" name="debitcard_date" id="debitcard_date"  value="'.$save_invoice_bill_business_terms_value2['debitcard_date'].'" required>';

          }
          else if($save_invoice_bill_business_terms_value2['payment_type'] == 'imps'){
         echo '<label>Imps No  <font color="red">*</font> </label><input type="text" name="imps_no" id="imps_no"  value="'.$save_invoice_bill_business_terms_value2['imps_no'].'" required>';
          echo '<label>Imps Amount  <font color="red">*</font> </label><input type="text" name="imps_amount" id="imps_amount"  value="'.$save_invoice_bill_business_terms_value2['imps_amount'].'" required>';

           echo '<label>Imps Date <font color="red">*</font> </label><input type="text" name="imps_date" id="imps_date"  value="'.$save_invoice_bill_business_terms_value2['imps_date'].'" required>';
          echo '<label>Imps Bank  <font color="red">*</font> </label><input type="text" name="imps_bank" id="imps_bank"  value="'.$save_invoice_bill_business_terms_value2['imps_bank'].'" required>';

          }
				 
                ?>
              </div> 
              <label>Payment Status</label>
              <select name="payment_status" id="payment_status">
                 <option value="no" <?php      if($save_invoice_bill_business_terms_value2['payment_status']=='no'){echo "selected";} ?> >No</option>
                    <option value="yes" <?php      if($save_invoice_bill_business_terms_value2['payment_status']=='yes'){echo "selected";} ?> >Yes</option>
                   <option value="some" <?php      if($save_invoice_bill_business_terms_value2['payment_status']=='some'){echo "selected";} ?> >Some</option>
          </select> <br/>
              <?php     
            
           ?>
        </div><br style="clear: both;"/>
<input type="hidden" name="total_num" id="total_num" value="<?php      echo number_format($grand_total,2);?>">
        <label></label><input type="submit" value="Update Bill" style="width:15%;" id="Save_GstSale_Bill" class="btn btn-blue btn-block">
    </div>
    </form>

  </div>
  <?php     
    }

    
  ?>
</div>

<script type="text/javascript">
 
function add_click_append()
    {
           
      count = 1;
         
      var HSN=$('#HSN').val();
      var Item_name=$("#Item_name").val();
      var Total_amount=$("#Total_amount").val();
      var Description=$('#Description').val();
      var Qty=$('#Qty').val();
      var Unit=$('#Unit').val();
      var Rate=$('#Rate').val();
      var Total=$('#Total').val();
      var Discount=$('#Discount').val();
      var Gross=$('#Gross').val();

      var cRate=$('#cRate').val();
      var cAmount=$('#cAmount').val();
      var sRate=$('#sRate').val();
      var sAmount=$('#sAmount').val();
      var iRate=$('#iRate').val();
      var iAmount=$('#iAmount').val();
          var rad_code=$('#rad_code').val();
            var number = 1 + Math.floor(Math.random() * 999999);
      
    if(Rate=='')
                {
              alert('Pls give rate for this Item');
              return false;
                }
                  if(Gross=='')
                {
             alert('Gross amount can not be blank');
              return false;
                }
       
       
                
            
       
          $('#data_save_ajax').css('display','block');
          $('.q_yab').css('margin-top','20px');
        


          c_v =  $("div.data_align_span").length+1;
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+Item_name+'</span><span style="float:left;display:block;width:35px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+HSN+'</span><span style="float:left;display:block;width:120px;">'+Description.substr(0, 34)+'</span><span style="float:left;display:block;width:30px;">'+Qty+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+Unit+'</span><span id="rate_" style="float:left;display:block;width:40px;">'+Rate+'</span><span style="float:left;display:block;width:50px;">'+Total+'</span><span style="float:left;display:block;width:40px;">'+Discount+'</span><span style="float:left;display:block;width:70px;" class="gross_span">'+Gross+'</span><span style="float:left;display:block;width:40px;" class="total_" id="total_">'+iRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:50px;" class="iamount_span">'+iAmount+'</span><span style="float:left;display:block;width:40px;" class="total_" id="total_">'+cRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:90px;width:50px;" class="camount_span">'+cAmount+'</span><span style="float:left;display:block;width:40px;" class="total_" id="total_">'+sRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:50px;" class="samount_span">'+sAmount+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;" class="total_amount_span">'+Total_amount+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#sub').append(data_align_span);
                $('#nett_amount').val(total);
                //var values = 'item_id='+number+'&part_number='+item_name+'&item_name='+item_name1+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period=0&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price+'&I_ID='+I_ID;
                var values = 'Item_name='+encodeURIComponent(Item_name)+'&Total_amount='+Total_amount+'&item_id='+number+'&HSN='+encodeURIComponent(HSN)+'&Description='+encodeURIComponent(Description)+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit+'&edit=yes';
                //alert(values);

                items_data_send_to_db(values);
                $('#Discount').val('0');
        $('#Total').val('0');
                $('#Gross').val('0');
                $('#Qty').val('');
                $('#Rate').val('0');
                $('#iRate').val(iRate);
                $('#iAmount').val('0');
                $('#sRate').val(sRate);
                $('#sAmount').val('0');
                $('#cRate').val(cRate);
                $('#cAmount').val('0');

                $('#HSN').val('');
                $('#Item_name').val('');
                $('#Total_amount').val('');
                $('#Description').val('');
                $('#Unit').val('0');
                calc_total_num();
      }
 
function add_click_append_old()
    {
           
      count = 1;
         
      var HSN=$('#HSN').val();
      var Description=$('#Description').val();
      var Qty=$('#Qty').val();
      var Unit=$('#Unit').val();
      var Rate=$('#Rate').val();
      var Total=$('#Total').val();
      var Discount=$('#Discount').val();
      var Gross=$('#Gross').val();

      var cRate=$('#cRate').val();
      var cAmount=$('#cAmount').val();
      var sRate=$('#sRate').val();
      var sAmount=$('#sAmount').val();
      var iRate=$('#iRate').val();
      var iAmount=$('#iAmount').val();
          var rad_code=$('#rad_code').val();
            var number = 1 + Math.floor(Math.random() * 999999);
      
 
       
       
                
            
       
          $('#data_save_ajax').css('display','block');
          $('.q_yab').css('margin-top','20px');
        


          c_v =  $("div.data_align_span").length+1;
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+HSN+'</span><span style="float:left;display:block;width:140px;">'+Description.substr(0, 34)+'</span><span style="float:left;display:block;width:30px;">'+Qty+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+Unit+'</span><span id="rate_" style="float:left;display:block;width:40px;">'+Rate+'</span><span style="float:left;display:block;width:50px;">'+Total+'</span><span style="float:left;display:block;width:70px;">'+Discount+'</span><span style="float:left;display:block;width:70px;">'+Gross+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+iRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;">'+iAmount+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+cRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:90px;width:70px;">'+cAmount+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+sRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;">'+sAmount+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#sub').append(data_align_span);
                $('#nett_amount').val(total);
                //var values = 'item_id='+number+'&part_number='+item_name+'&item_name='+item_name1+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period=0&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price+'&I_ID='+I_ID;
                var values = 'item_id='+number+'&HSN='+HSN+'&Description='+Description+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit
               // document.body.innerHTML=values;
                items_data_send_to_db(values);
                $('#Discount').val('0');
        $('#Total').val('0');
                $('#Gross').val('0');
                $('#Qty').val('');
                $('#Rate').val('0');
                $('#iRate').val(iRate);
                $('#iAmount').val('0');
                $('#sRate').val(sRate);
                $('#sAmount').val('0');
                $('#cRate').val(cRate);
                $('#cAmount').val('0');

                $('#HSN').val('');
                $('#Description').val('');
                $('#Unit').val('0');
      }
  function setval_(item_id)
  {
    var Rate=$("#rate_"+item_id).val();
       var Qty=$("#qty_"+item_id).val();
       var Discount=$("#discount_"+item_id).val();
       var cRate=$("#cRate_"+item_id).val();
       var sRate=$("#sRate_"+item_id).val();
       var iRate=$("#iRate_"+item_id).val();
       if(Rate=='')
       {
        Rate=0;
       }
        if(Qty=='')
       {
        Qty=0;
       }
        if(Discount=='')
       {
        Discount=0;
       }
           
             if(cRate=='')
       {
        cRate=0;
       }
        if(sRate=='')
       {
        sRate=0;
       }
        if(iRate=='')
       {
        iRate=0;
       }
          var total=parseFloat(Qty)*parseFloat(Rate);
           var dis=(parseFloat(total)*parseFloat(Discount))/100;
          var gross=parseFloat(total)-parseFloat(dis);

          var cAmount,sAmount,iAmount;
          cAmount=(cRate*gross)/100;
          sAmount=(sRate*gross)/100;
          iAmount=(iRate*gross)/100;
          $("#total_"+item_id).val(total);
          $("#gross_"+item_id).val(gross);

$("#cAmount_"+item_id).val(cAmount);
$("#sAmount_"+item_id).val(sAmount);
$("#iAmount_"+item_id).val(iAmount);


var cRate=$("#cRate_"+item_id).val();
       var sRate=$("#sRate_"+item_id).val();
       var iRate=$("#iRate_"+item_id).val();
       var grand_total=parseFloat(cAmount)+parseFloat(sAmount)+parseFloat(iAmount)+parseFloat(gross);
       $("#Total_amount_"+item_id).val(grand_total);
      /* if(sRate>0)
       {
        sAmount=(sRate*gross)/100;
        $("#cAmount_"+item_id).val(sAmount);
        $("#cRate_"+item_id).val(sRate);
       }
       if(iRate>0)
       {
        iAmount=(iRate*gross)/100;
          $("#cAmount_"+item_id).val(iAmount);
        $("#cRate_"+item_id).val(iRate);
       }*/
  }

function setval()
  {
    var Rate=$("#Rate").val();
       var Qty=$("#Qty").val();
       var Discount=$("#Discount").val();
       var cRate=$("#cRate").val();
       var sRate=$("#sRate").val();
       var iRate=$("#iRate").val();
       if(Rate=='')
       {
        Rate=0;
       }
        if(Qty=='')
       {
        Qty=0;
       }
        if(Discount=='')
       {
        Discount=0;
       }
           
             if(cRate=='')
       {
        cRate=0;
       }
        if(sRate=='')
       {
        sRate=0;
       }
        if(iRate=='')
       {
        iRate=0;
       }
          var total=parseFloat(Qty)*parseFloat(Rate);
           var dis=(parseFloat(total)*parseFloat(Discount))/100;
          var gross=parseFloat(total)-parseFloat(dis);

          var cAmount,sAmount,iAmount;
          cAmount=(cRate*gross)/100;
          sAmount=(sRate*gross)/100;
          iAmount=(iRate*gross)/100;
          $("#Total").val(total);
          $("#Gross").val(gross);

$("#cAmount").val(cAmount);
$("#sAmount").val(sAmount);
$("#iAmount").val(iAmount);

var cRate=$("#cRate").val();
       var sRate=$("#sRate").val();
       var iRate=$("#iRate").val();
        var grand_total=parseFloat(cAmount)+parseFloat(sAmount)+parseFloat(iAmount)+parseFloat(gross);
       $("#Total_amount").val(grand_total);
       /*if(sRate>0)
       {
        sAmount=(sRate*gross)/100;
        $("#cAmount").val(sAmount);
        $("#cRate").val(sRate);
       }
       if(iRate>0)
       {
        iAmount=(iRate*gross)/100;
          $("#cAmount").val(iAmount);
        $("#cRate").val(iRate);
       }*/
  }
  function set_tax_val()
  {
    var place_of_supply=$("#place_of_supply").val();
    if(place_of_supply.trim().replace(' ','').toUpperCase()=='TAMILNADU')
    {
    $("#iRate").val(0);
    $("#cRate").val(9);
    $("#sRate").val(9);
    }
    else
    {
       $("#iRate").val(18);
    $("#cRate").val(0);
    $("#sRate").val(0);
    }
  }
$(function() {

set_tax_val();
    $("#state_of_supply").change(function(){
  var val=$("#state_of_supply").val();
  if(val=='Others')
            {
                            val='';
            }
                     $("#place_of_supply").val(val);
                     if(val=='TAMILNADU')
                     {
                      $("#cRate").val(9);
                      $("#sRate").val(9);
                      $("#iRate").val(0);
                     }
                     else
                     {
                      $("#cRate").val(0);
                      $("#sRate").val(0);
                      $("#iRate").val(18);

                     }
                     setval();

});

  $('#HSN').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info_hsn/",
        minLength: 1,
        focus: function(event, ui) {
          if(ui.item.qty != 0){
            $('#addSpn').slideDown();
          }else{
             $('#addSpn').slideUp();
          }
		 // $('#part_number').val(ui.item.PartNo);
    // alert(ui.item.item_name);
		  $('#Item_name').val(ui.item.item_name);
      $('#HSN').val(ui.item.hsn);
          
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('');
          $('#ToTalQty').val(ui.item.qty);
          $('#Total_Price').val(ui.item.price_);

          $('#I_ID').val(ui.item.i_id);
        }

      });

    $('#Item_name').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          if(ui.item.qty != 0){
            $('#addSpn').slideDown();
          }else{
             $('#addSpn').slideUp();
          }
      $('#Item_name').val(ui.item.item_name);

     $('#HSN').val(ui.item.hsn);
          
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('');
          $('#ToTalQty').val(ui.item.qty);
          $('#Total_Price').val(ui.item.price_);

          $('#I_ID').val(ui.item.i_id);
        }

      });

  $("#Name_Mobile").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#Customer_Name').val(ui.item.customer_name);
          $('#Person_Name').val(ui.item.customer_name);
          $('#Company_Name').val(ui.item.company_name);
          $('#Department_Name').val(ui.item.department_name);
          $('#c_d_id').val(ui.item.c_d_id);
          $('#TIN_Number').val(ui.item.tin_number);
          $('#CST_Number').val(ui.item.cst_number);
          $('#Pin_Code').val(ui.item.pin_code);
          $('#Ref_No').val(ui.item.ref_no);
          $('#Address').val(ui.item.address);
          $('#Company_Code').val(ui.item.customer_code);
          $('#ECC_Number').val(ui.item.ecc_number);
          $('#Area_Location').val(ui.item.area_location);
          $('#Fax').val(ui.item.fax);
          $('#Email').val(ui.item.email);
          $('#Mobile_Number').val(ui.item.mobile_number);
          $('#Landline_Number').val(ui.item.landline_number);
          var country = ui.item.country;
          var state = ui.item.state;
          var city = ui.item.city;
		 
		  
		   $("#Country").val(country);  
		  get_state(country,state);
		  get_city(state,city);
          
          if(ui.item.state == 'TamilNadu'){
            $('#GstSales_Tax').val('14.5');
            $('#CST').val('0');
          }else if(ui.item.state == 'Tamil Nadu'){
            $('#GstSales_Tax').val('14.5');
            $('#CST').val('0');
          }else{
            $('#GstSales_Tax').val('0');
            $('#CST').val('2');
            
          }
        }

      });


  $("#Item_Search").autocomplete({
        source: URL+"Quotation_Entry/Get_Items/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#part_number').val(ui.item.item_name);
          $('#Description').val(ui.item.item_description);
          $('#Unit_Price').val(ui.item.item_price);
          $('#item_id').val(ui.item.i_id);
          $('#Qty').val('');
          $('#Total_Price').val('');
        }

      });
  
   $('#Qty').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
       setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#Rate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
       setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#Discount').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
       setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#cRate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
       setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#sRate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
           if(str>0)
       {
        //$("#iRate").val('0');
        //$("#iAmount").val('0');

       }
       setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#iRate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          if(str>0)
       {
        //$("#sRate").val('0');
        //$("#sAmount").val('0');
       }
       setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
  $('#Qty').bind('paste', function (e) {
       e.preventDefault();
    });

  $('#Unit_Price').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        if(numberRegex.test(str)) {
            var qty_val = $('#Qty').val();
            var rate_val = $(this).val();
            var all = qty_val*rate_val;
            $('#Total_Price').val(all+'.00');
        }else{
            
            return false;
        }
       
  });
  $('#dis').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
          if(str == '' || str == null){
              $('#With_Price').val('0');
              $('#Dis_Price').val('0');
           }else if(numberRegex.test(str)) {
           var Qty = $('#Qty').val();
           var Unit_Price = $('#Unit_Price').val();
           if(Unit_Price == '' || Unit_Price == null){
              alert('Unit Price Can Not Be Empty..?')
              return false;
           }else if(Qty == '' || Qty == null){
              alert('Qty Can Not Be Empty..?');
              return false;
           }else if(str == '0'){
             $('#With_Price').val('0');
             $('#Dis_Price').val('0');
           }else{
              var Total_Price = $('#Total_Price').val();
             
              var Total_Price = $("#Total_Price").val();
              var Dis_Price = (str / 100) * Total_Price;
              var With_Price = Total_Price-Dis_Price;
            /* 
             $('#Total_Price').val(all_unit_amount+all_with_dis);*/
             $('#Dis_Price').val(Dis_Price.toFixed(2));
             $('#With_Price').val(With_Price);
             //$('#With_Dis').val(all_unit_amount);
           }
        }else{
            //$('#Total_Price').val('');
            
            return false;
        }
  });
  $('input#dis_edit').keyup(function(){
    
  });


  $('span#qty_input input').keyup(function(){
   
    
var emp=$(this).attr('class').split('---');
setval_(emp[0]);
  });

  $('span#rate_input input').keyup(function(){
     
var emp=$(this).attr('class').split('---');
setval_(emp[0]);
  });

$('span#discount_input input').keyup(function(){
     

var emp=$(this).attr('class').split('---');
setval_(emp[0]);
  });
    
      $('span#crate_input input').keyup(function(){
     
var emp=$(this).attr('class').split('---');
setval_(emp[0]);
   
  });
  $('span#srate_input input').keyup(function(){
     
var emp=$(this).attr('class').split('---');
 var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
 var str = $(this).val();
       
        if(numberRegex.test(str)) {
           if(str>0)
       {
        /*$("#iRate_"+emp[0]).val('0');
        $("#iAmount_"+emp[0]).val('0');*/
       }
     }

setval_(emp[0]);
  });
  $('span#irate_input input').keyup(function(){

 var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
     
var emp=$(this).attr('class').split('---');

 var str = $(this).val();
       
        if(numberRegex.test(str)) {
           if(str>0)
       {
        /*$("#sRate_"+emp[0]).val('0');
        $("#sAmount_"+emp[0]).val('0');*/
       }
     }


setval_(emp[0]);
   
  });
    $(document).on('click','#Save_Items',function(){
      if(!confirm('Are You Sure To Update This Row?'))
      {
        //alert();
return false;
      }
      var item_code = $(this).attr('rel').split('---');
     /* var Qty = $('#qty_'+item_code[1]).val()
      var ToTalQty = $('#tqty_v_'+item_code[1]).val()

     
         
                var Item_Main_Id = item_code[0];
                var Item_Id = item_code[1];
                var Item_Name = $('#item_name_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
                
                var Rate = $('#rate_'+item_code[1]).val();
                var Description = $('#description_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
                var Total = $('#total_'+item_code[1]).val();
                var Rad_Code = item_code[2];
                var Dis = $('.dis_edit .'+item_code[1]+'---'+item_code[0]).val();
                var Dis_price = $('#dis_price_edit_'+item_code[0]).val();
                var With_Price = $('#with_dis_edit_'+item_code[0]).val();
                
                var values = 'item_id='+Item_Id+'&item_name='+Item_Name+'&qty='+Qty+'&rate='+Rate+'&description='+Description+'&del_period=0&total='+Total+'&rad_code='+Rad_Code+'&dis='+Dis+'&dis_price='+Dis_price+'&with_dis='+With_Price+'&Item_Main_Id='+Item_Main_Id+'&TqtyValues='+ToTalQty;*/
                var Item_Name=$('#item_name_'+item_code[1]).val();
                var HSN=$('#HSN_'+item_code[1]).val();
      var Description=$('#description_'+item_code[1]).val();
      var Qty=$('#qty_'+item_code[1]).val();
      var Unit=$('#unit_'+item_code[1]).val();
      var Rate=$('#rate_'+item_code[1]).val();
      var Total=$('#total_'+item_code[1]).val();
      var Discount=$('#discount_'+item_code[1]).val();
      var Gross=$('#gross_'+item_code[1]).val();

      var cRate=$('#cRate_'+item_code[1]).val();
      var cAmount=$('#cAmount_'+item_code[1]).val();
      var sRate=$('#sRate_'+item_code[1]).val();
      var sAmount=$('#sAmount_'+item_code[1]).val();
      var iRate=$('#iRate_'+item_code[1]).val();
      var iAmount=$('#iAmount_'+item_code[1]).val();
      var total_amount=$("#Total_amount_"+item_code[1]).val();
      var HSN=$("#HSN_"+item_code[1]).val();
      var rad_code = item_code[2];

      if(Rate=='')
                {
              alert('Pls give rate for this Item');
              return false;
                }
                  if(Gross=='')
                {
             alert('Gross amount can not be blank');
              return false;
                }

 var values = 'Total_amount='+total_amount+'&HSN='+encodeURIComponent(HSN)+'&Item_Main_Id='+item_code[0]+'&HSN='+encodeURIComponent(HSN)+'&Description='+encodeURIComponent(Description)+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit+'&item_name='+encodeURIComponent(Item_Name);
//alert(values);
                items_data_update_to_db(values);
          calc_total_num();

       
    });

    $(document).on('click','div.data_align_span a#Delete_Item',function(){
      var id = $(this).attr('rel');
      var r = confirm("Are you sure you want to delete!");
      if (r == true) {
        c_v =  $("input#add_item_id").length;
        var id_val = id.split('---');
        $('#data_align_span_'+id_val[0]).remove();
        //s_n
        count_sn = 1;
        $("span#s_n").each(function(){
          var c_val = count_sn++;
          $(this).text(c_val);
        });
        var sum = 0;
        $("span.total_").each(function(){
            value = $(this).text();
            value = parseFloat(value) || 0;
            sum += value;
        });
       $('#nett_amount').val(sum+'.00');
        if(c_v == 1){
          location.reload();
        }
        item_delete_(id);
      } else {
          return false;
      }
calc_total_num();
    });

  $('#Add_Fildes').click(function(){
    $('#text_boxs_appends_div').html('');
    var How_Many_Members = $('#How_Many_Members').val();
    var all = +How_Many_Members+ +1;
    for (var i = 1; i < all; i++) {
      $('#text_boxs_appends_div').append('<div style="width:500px;float:left;" class="emai_'+i+'"><label>Email '+i+'</label><input type="text" id="append_emails_" class="'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div>');
    }
  });
  
  $(document).on('click','a.can_sty',function(){
   var ids = $(this).attr('rel');
    $('div.emai_'+ids).remove();
  });
  $(document).on('click','#Cancel_email_form',function(){
       $('#lb-back').fadeOut();
       $('.s-t-t').fadeOut();
  });
  
  $(document).on('click','a#Add_Emails',function(){
       $('#lb-back').fadeIn();
       $('.s-t-t').fadeIn();
  });

  $(document).on('click','a#save_email_data_',function(){
     var rand_code = $('#rad_code').val();
     var r = confirm("Are you sure you want to save!");
     if (r == true) {
        var count = 0;
        var all_email_data_ = '';
        $('#Add_Emails_Display_Div').html('');
        $("input#append_emails_").each(function(){
          $('#Add_Emails_Display_Div').append('<div><a id="file_name_" style="width:300px;">'+$(this).val()+'</a></div>');
            var value = $(this).val()+'____';
            all_email_data_ += value;
            count++;
        });
        all_data_val = 'values='+all_email_data_+'&rand_code='+rand_code+'&count_='+count;
        send_data_to_db(all_data_val);
        $('#How_Many_Members_Div').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
        
        setTimeout(function(){
          $('#lb-back').fadeOut();
          $('.s-t-t').fadeOut();
          $('#Add_Emails').text('Added');
        }, 2000);
     }else{
      return false;
     }

  });
  
  $(document).on('click','#Delete_Emails',function(){
    var Delete_Emails = $(this).attr('rel');
    var r = confirm("Are you sure you want to Delete!");
    if (r == true) {
       delete_emails_db_(Delete_Emails);
       $('div.'+Delete_Emails).remove();
    }else{
       return false;
    }
  });
  $(document).on('click','#Delete_Catalog_File',function(){
    var Delete_Catalog_File = $(this).attr('rel');
    var title = $(this).attr('title');
    var values = 'id='+Delete_Catalog_File+'&title='+title
    var r = confirm("Are you sure you want to Delete!");
    if (r == true) {
        delete_catalog_file_db_(values);
        $('div.'+Delete_Catalog_File).remove();
    }else{
       return false;
    }
  });

  
});

function getData(url) {
    var data;
    $.ajax({
        async: false, //thats the trick
         url: URL+"json/email_coki_data.json",
        dataType: 'json',
        success: function(response){
           data = response;
        }
    });
    return data;
}

function send_data_to_db(values){
  $.ajax({
          url: URL+"Quotation_Entry/add_emails_/?"+values,
          type: 'POST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}

function items_data_send_to_db(values){

  $.ajax({
          url: URL+"GstSales/add_items_data_save_gst/?"+values,
          type: 'POST',
          dataType: 'json',
          data: "projects=true",
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}
function items_data_update_to_db(values){

  $.ajax({
          url: URL+"GstSales/add_items_data_update_gst/?"+values,
          type: 'POST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}
function item_delete_(id){
  $.ajax({
          url: URL+"Quotation_Entry/item_delete_/?id="+id,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function delete_catalog_file_db_(values){
  $.ajax({
          url: URL+"Quotation_Entry/delete_catalog_file_/?"+values,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function delete_emails_db_(id){
  $.ajax({
          url: URL+"Quotation_Entry/delete_emails_/?id="+id,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function slide_down (id,type) {
    $(id).slideDown();
    $(type).css('border','1px solid red');
}
function slide_up (id,type) {
  $(id).slideUp();
  $(type).css('border','1px solid green');
}




function get_city()
{
	
	
	  $("#city").autocomplete({
        source: URL+"Quotation_Entry/Get_city/",
        minLength: 1,
       
        focus: function(event, ui) {
         
            
         
        }

      });
}


function get_state()
{
	
	
	
	  $("#State").autocomplete({
        source: URL+"Quotation_Entry/Get_state/",
        minLength: 1,
       
        focus: function(event, ui) {
         
            
         
        }

      });
}

function calc_total_num()
{

    var total_gross=0;
	var total_iamount=0;
	var total_samount=0;
	var total_camount=0;
   var elements = document.getElementsByClassName( 'gross_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
    	
       total_gross+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'iamount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_iamount+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'camount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_camount+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'samount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_samount+=parseFloat(elements[i].innerHTML);
    }
  var total_amt=parseFloat(total_gross);
//alert(total_amt);
  var total_tax=parseFloat(total_iamount)+parseFloat(total_samount)+parseFloat(total_camount);
  //alert(total_iamount);
  //alert(total_samount);
  //alert(total_camount);
  //alert(total_tax);

  var P_and_F = $('#P_and_F').val();
  
  var ptype = $('#ptype').val();
  
  
  if(ptype=="per")
  {
  var P_and_F_tax = parseFloat(P_and_F/100)*parseFloat(total_amt);
  }
  else
  {
	var P_and_F_tax = parseFloat(P_and_F); 
  }
  //alert(P_and_F_tax);
  total_amt=total_amt+parseFloat(P_and_F_tax);
   var ED = $('#ED').val();
  var etype = $('#etype').val();
  
  if(etype=="per")
  {
  var ED_tax = parseFloat(ED/100)* parseFloat(total_amt);
  }
  else
  {
	var ED_tax = parseFloat(ED); 
  }
  total_amt=total_amt+parseFloat(ED_tax);
  var Insurance = $('#Insurance').val();
  
  var itype = $('#itype').val();
  
  if(itype=="per")
  {
  var Insurance_tax = parseFloat(Insurance/100)*parseFloat(total_amt);
  }
  else
  {
	var Insurance_tax = parseFloat(Insurance); 
  }
  
 
  
  var Freight = $('#Freight').val();
  var ftype = $('#ftype').val();
  
  if(ftype=="per")
  {
  var Freight_tax = parseFloat(Freight/100)* parseFloat(total_amt);
  }
  else
  {
	var Freight_tax = parseFloat(Freight); 
  }
  
  
 
  
  
  
  var total_tax_ =  parseFloat(Insurance_tax)  + parseFloat(Freight_tax);
  //alert(total_tax_);
   //alert(total_tax);
  var total_amount = parseFloat(total_gross) + parseFloat(total_tax_)+parseFloat(total_tax);
  
  var decimal = total_amount - Math.floor(total_amount);
if(parseFloat(decimal)>=.5)
{
var round_off=Math.ceil(total_amount);
}
else
{
	var round_off=Math.floor(total_amount);
}

//alert(total_amount);
  $('#total_num').val(total_amount.toFixed(2));
  $('#round_off').val(round_off);
  $('#nett_amount').val(round_off);
  	
}

function calc_total_num_set()
{

    var total_gross=0;
	var total_iamount=0;
	var total_samount=0;
	var total_camount=0;
   var elements = document.getElementsByClassName( 'gross_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
    	
       total_gross+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'iamount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_iamount+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'camount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_camount+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'samount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_samount+=parseFloat(elements[i].innerHTML);
    }
  var total_amt=parseFloat(total_gross);
//alert(total_amt);
  var total_tax=parseFloat(total_iamount)+parseFloat(total_samount)+parseFloat(total_camount);
  //alert(total_iamount);
  //alert(total_samount);
  //alert(total_camount);
  //alert(total_tax);

  var P_and_F = $('#P_and_F').val();
  
  var ptype = $('#ptype').val();
  
  
  if(ptype=="per")
  {
  var P_and_F_tax = parseFloat(P_and_F/100)*parseFloat(total_amt);
  }
  else
  {
	var P_and_F_tax = parseFloat(P_and_F); 
  }
  //alert(P_and_F_tax);
  total_amt=total_amt+parseFloat(P_and_F_tax);
   var ED = $('#ED').val();
  var etype = $('#etype').val();
  
  if(etype=="per")
  {
  var ED_tax = parseFloat(ED/100)* parseFloat(total_amt);
  }
  else
  {
	var ED_tax = parseFloat(ED); 
  }
  total_amt=total_amt+parseFloat(ED_tax);
  var Insurance = $('#Insurance').val();
  
  var itype = $('#itype').val();
  
  if(itype=="per")
  {
  var Insurance_tax = parseFloat(Insurance/100)*parseFloat(total_amt);
  }
  else
  {
	var Insurance_tax = parseFloat(Insurance); 
  }
  
 
  
  var Freight = $('#Freight').val();
  var ftype = $('#ftype').val();
  
  if(ftype=="per")
  {
  var Freight_tax = parseFloat(Freight/100)* parseFloat(total_amt);
  }
  else
  {
	var Freight_tax = parseFloat(Freight); 
  }
  
  
 
  
  
  
  var total_tax_ =  parseFloat(Insurance_tax)  + parseFloat(Freight_tax);
  //alert(total_tax_);
   //alert(total_tax);
  var total_amount = parseFloat(total_gross) + parseFloat(total_tax_)+parseFloat(total_tax);
  
  var decimal = total_amount - Math.floor(total_amount);
if(parseFloat(decimal)>=.5)
{
var round_off=Math.ceil(total_amount);
}
else
{
	var round_off=Math.floor(total_amount);
}

//alert(total_amount);
 // $('#total_num').val(total_amount.toFixed(2));
  //$('#round_off').val(round_off);
  $('#nett_amount').val(round_off);
  	
}

calc_total_num_set();
</script>

<SCRIPT language=Javascript>


        $(document).ready(function(){

        	calc_total_num();


           $("#utr_date").datepicker({ dateFormat: 'dd-mm-yy'});
       $("#cheque_date").datepicker({ dateFormat: 'dd-mm-yy'});
       $("#debitcard_date").datepicker({ dateFormat: 'dd-mm-yy'});
       $("#imps_date").datepicker({ dateFormat: 'dd-mm-yy'});
         $("#date_credit").datepicker({ dateFormat: 'yy-mm-dd'});
          $("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });

          $("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });

        });
                

       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }

       $(function(){
    

       	$(document).on('change','#Payment',function(){
       		var Payment_Cat = $(this).val();
          $('#Payment_Values1').html('');
       		if(Payment_Cat == 'credit'){
       			//$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
            $('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values').html('');
       		}else if(Payment_Cat == 'cheque'){
            var nett_amount=$("#nett_amount").val();
            //var nett_amount=$("#total_num").val();
			 	$('#Payment_Values').html('<label>Cheque Amount <font color="red">*</font> </label><input type="text" name="cheque_amount" id="cheque_amount" value="'+nett_amount+'" required><br/>');
       		    
				$('#Payment_Values').append('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" required><br/>');
       		       $("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
                 $("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
			    $('#Payment_Values').append('<label>cheque number <font color="red">*</font> </label><input type="text" name="cheque_number" id="cheque_number" onKeyup="get_city();" required><br/>');
			    $('#Payment_Values').append('<label>cheque date <font color="red">*</font> </label><input type="text" name="cheque_date" id="cheque_date"  onKeyup="get_state();" required><br/>');
			 $( "#cheque_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());

			}
			else if(Payment_Cat == 'NEFT'){
				$('#Payment_Values').html('');
       $('#Payment_Values').append('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>UTR Date <font color="red">*</font> </label><input type="text" name="utr_date" id="utr_date"  required><br/><label>UTR NO <font color="red">*</font> </label><input type="text" name="utr_no" id="utr_no" required><br/>');
        $("#utr_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
                 $("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
                 $("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		}
			else if(Payment_Cat == 'Advance'){
				$('#Payment_Values').html('<label>Advance Amount paid <font color="red">*</font> </label><input type="text" name="amount_advance" id="amount_advance" required><br/><label>Advanced Date  <font color="red">*</font> </label><input type="text" name="adv_date" id="adv_date"  required><br/>');
       		    
       		    $( "#adv_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());

				$('#Payment_Values').append('<label>Payment <font color="red">*</font> </label><select name="advance_payment_type" id="advance_payment_type"><option value="" disabled selected>Select</option><option value="credit">Credit</option><option value="NEFT">NEFT</option><option value="cash">Cash</option><option value="cheque">Cheque</option></select><br/>');
			//$('#Payment_Values').append('<span id="Payment_Values1"></span>');
			}
			else if(Payment_Cat == 'Advance'){
				$('#Payment_Values').html('<label>Advance Amount paid <font color="red">*</font> </label><input type="text" name="amount_advance" id="amount_advance" required><br/><label>Advanced Date  <font color="red">*</font> </label><input type="text" name="adv_date" id="adv_date"  required><br/>');
       		    
       		    $( "#adv_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());

				$('#Payment_Values').append('<label>Payment <font color="red">*</font> </label><select name="advance_payment_type" id="advance_payment_type"><option value="" disabled selected>Select</option><option value="credit">Credit</option><option value="NEFT">NEFT</option><option value="cash">Cash</option><option value="cheque">Cheque</option></select>');
			//$('#Payment_Values').append('<span id="Payment_Values1"></span>');
			}
			else if(Payment_Cat == 'creditcard'){
				 $('#Payment_Values').html('<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  required><br/>');
			    $('#Payment_Values').append('<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   required><br/>');
       		}
			else if(Payment_Cat == 'debitcard'){
				 $('#Payment_Values').html('<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  required><br/>');
			    $('#Payment_Values').append('<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  onKeyup="get_state();" required><br/>');
          $('#Payment_Values').append('<label>Debit Card Amount  <font color="red">*</font> </label><input type="text" name="debitcard_amount" id="debitcard_amount"   required><br/>');

           $('#Payment_Values').append('<label>Debit Card Date  <font color="red">*</font> </label><input type="text" name="debitcard_date" id="debitcard_date"   required>');
           $( "#debitcard_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
       		}
          else if(Payment_Cat == 'imps'){
         $('#Payment_Values').html('<label>Imps No  <font color="red">*</font> </label><input type="text" name="imps_no" id="imps_no"  required><br/>');
          $('#Payment_Values').append('<label>Imps Amount  <font color="red">*</font> </label><input type="text" name="imps_amount" id="imps_amountr"  onKeyup="get_state();" required><br/>');

           $('#Payment_Values').append('<label>Imps Date<font color="red">*</font> </label><input type="text" name="imps_date" id="imps_date"   required><br/>');

           $('#Payment_Values').append('<label>Imps Bank  <font color="red">*</font> </label><input type="text" name="imps_bank" id="imps_bank"   required>');
           $( "#imps_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
          }
          
			
       	});
		
		
		$(function(){
       	$(document).on('change','#advance_payment_type',function(){
       		var Payment_Cat = $(this).val();
       		if(Payment_Cat == 'credit'){
       			//$('#Payment_Values1').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
            $('#Payment_Values1').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values1').html('');
       		}else if(Payment_Cat == 'cheque'){
			 	$('#Payment_Values1').html('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" required><br/>');
       		   
                 $("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
                 $("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
			    $('#Payment_Values1').append('<label>cheque number <font color="red">*</font> </label><input type="text" name="cheque_number" id="cheque_number" onKeyup="get_city();" required><br/>');
			    $('#Payment_Values1').append('<label>cheque date <font color="red">*</font> </label><input type="text" name="cheque_date" id="cheque_date"  onKeyup="get_state();" required>');
			 $( "#cheque_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
			}
			else if(Payment_Cat == 'NEFT'){
				$('#Payment_Values1').html('');
        $('#Payment_Values1').append('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>UTR Date <font color="red">*</font> </label><input type="text" name="utr_date" id="utr_date"  required><br/><label>UTR NO <font color="red">*</font> </label><input type="text" name="utr_no" id="utr_no" required><br/>');
        $("#utr_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
                 $("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
                  $("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		}
			else if(Payment_Cat == 'creditcard'){
				 $('#Payment_Values1').html('<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  required><br/>');
			    $('#Payment_Values1').append('<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   required><br/>');
       		}
			else if(Payment_Cat == 'debitcard'){
				 $('#Payment_Values1').html('<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  required><br/>');
			    $('#Payment_Values1').append('<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  onKeyup="get_state();" required><br/>');
       		 $('#Payment_Values1').append('<label>Debit Card Amount  <font color="red">*</font> </label><input type="text" name="debitcard_amount" id="debitcard_amount"   required><br/>');

           $('#Payment_Values1').append('<label>Debit Card Date  <font color="red">*</font> </label><input type="text" name="debitcard_date" id="debitcard_date"   required>');
            $( "#debitcard_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
          }
          else if(Payment_Cat == 'imps'){
         $('#Payment_Values1').html('<label>Imps No  <font color="red">*</font> </label><input type="text" name="imps_no" id="imps_no"  required><br/>');
          $('#Payment_Values1').append('<label>Imps Amount  <font color="red">*</font> </label><input type="text" name="imps_amount" id="imps_amountr"  onKeyup="get_state();" required><br/>');

           $('#Payment_Values1').append('<label>Imps Date<font color="red">*</font> </label><input type="text" name="imps_date" id="imps_date"   required><br/>');

           $('#Payment_Values1').append('<label>Imps Bank  <font color="red">*</font> </label><input type="text" name="imps_bank" id="imps_bank"   required><br/>');
            
  $( "#imps_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
            $("#imps_bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
          }
       	});
		});
       	$(document).on('click','#Save_GstSale_Bill',function(){
       		//alert();
       		var Payment_Cat = $('#Payment').val();
       		
       		if(Payment_Cat == '' || Payment_Cat == null){
       			alert('Should Select Payment...');
       			return false;
       		}
       	});
       });
    </SCRIPT>
	
	<script>
		
		function get_state(val,state)
		{
			
			
			$.ajax({
				url: URL+"Company/get_states",
                type: "POST",
				dataType: 'json',
                data:{
					id:val
				},				
				success: function(data){
				
				var opt = '<option value="">Please Select state</option>';	
				$('#State').html(opt);
      $.each(data,function(index, value){
		 if(value.id==state)
		 {
			 $('#State').append('<option value="'+value.id+'" selected="selected">'+value.name+'</option>'); 
		 }
		 else
		 {
		    $('#State').append('<option value="'+value.id+'">'+value.name+'</option>');
         } 
});
       

         }
	});
			
			
		}
		
		
		function get_city(val,city)
		{
			
				$.ajax({
				url: URL+"Company/get_cities",
                type: "POST",
                data:{
					id:val
				},	
                dataType: 'json',				
				success: function(data){
        var opt = '<option value="">Please Select City</option>';	
      $.each(data,function(index, value){
		  
if(value.id==city)
		 {
			 $('#City').append('<option value="'+value.id+'" selected="selected">'+value.name+'</option>'); 
		 }
		 else
		 {
		    $('#City').append('<option value="'+value.id+'">'+value.name+'</option>');
         } 		   

	
    
});
     
         }
	});
			
		}
		
		</script>