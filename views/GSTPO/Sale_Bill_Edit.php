<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css">
<style type="text/css">
	br{
		clear: both;
	}
</style>

<?php   $s_state=$this->Invoice_Select['customer_details_data'][0]['state'];

  $s_state=strtoupper(str_replace(' ', '', trim($s_state)));
  //echo $s_state;exit;
  if($s_state=='TAMILNADU')
  {
$default_igst=0;
$default_cgst=9;
$default_sgst=9;
  }
  else
  {
    $default_igst=18;
$default_cgst=0;
$default_sgst=0;
  }
  ?>
<script type="text/javascript" src="<?php   echo URL;?>views/GSTPO/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  GSTPO Bill </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>GSTPO"><i class="fa fa-align-justify"></i>Purcahse Order Details</a>
		<a href="<?php   echo URL;?>GSTPO/Sale_Bill"><i class="fa fa-plus"></i>Purcahse OrderAdd</a>
		<a class="prese"><i class="fa fa-wrench"></i>Purcahse Order Edit</a>
	</div>
	<div id="data_div">
		
	<br/>
	<form action="<?php   echo URL;?>GSTPO/Invoice_Update" method="POST" enctype="multipart/form-data">
		<?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $GSTPOvalue) {?>
		<h3>Supplier Details</h3>

		<?php   
echo $this->Invoice_Select['sup_emails_'];

		?>
		<br/><br/>
		<input type="hidden" name="id_" value="<?php   echo $GSTPOvalue['gstpo_id'];?>">
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>Company Name <font color="red">*</font> </label><input type="text" name="Company_Name" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['company_name'];?>" id="Company_Name" placeholder="Company Name"><br/>
					<div id="sup_data_display" style="display:none;">
						<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;">
							<thead>
								<tr>
									<td class="main_span" style="width:10%;">Actions</td><td class="main_span" style="width:7.5%;">Mr Or Ms</td><td class="main_span" style="width:27.5%;">Supplier Name</td><td class="main_span" style="width:19.72%;">Mobile</td><td class="main_span" style="width:7.5%;">Email</td>
								</tr>
							</thead>
							<tbody id="Customer_Details_Data_Div_">

							</tbody>
						</table>
					<br/></div>
					<label class="Supplier_Name">Contact Person <font color="red">*</font> </label><input type="text" name="Supplier_Name" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['supplier_name'];?>" id="Supplier_Name" placeholder="Contact Person"><br/>
					<label class="Supplier_Email">Supplier Email <font color="red">*</font> </label><input type="text" name="Supplier_Email" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['supplier_email'];?>" id="Supplier_Email" placeholder="Supplier Email" required><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="s_d_id" id="s_d_id"/>
					<label class="Supplier_Mobile">Supplier Mobile <font color="red">*</font> </label><input type="text" name="Supplier_Mobile" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['supplier_mobile'];?>" id="Supplier_Mobile" placeholder="Supplier Mobile.."><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>TIN Number </label><input type="text" name="TIN_Number" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['tin_number'];?>" id="TIN_Number" placeholder="TIN Number"><br/>
					<label>Ref No. </label><input type="text" name="Ref_No" id="Ref_No" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['ref_no'];?>" placeholder="Ref No"><br/>
					<label>Department Name </label><input type="text" name="Department_Name" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['department_name'];?>" id="Department_Name" placeholder="Department Name.."><br/>
					<label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['ecc_number'];?>" placeholder="ECC Number"><br/>
					<label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['cst_number'];?>" placeholder="CST Number"><br/>
					<label>Address <font color="red">* (don't put country,state,city,pincode)</font> </label><textarea name="Address" id="Address" placeholder="Address">
						<?php   echo $this->Invoice_Select['customer_details_data'][0]['address'];?>
					</textarea><br/>
					<label>Area / Location </label><input type="text" name="Area_Location" id="Area_Location" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['area'];?>" placeholder="Area / Location"><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Supplier Code <font color="red">*</font> </label><input type="text" name="Supplier_Code" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['code_'];?>" placeholder="Supplier Code" id="Supplier_Code" readonly><br/>
					<input type="hidden" name="Brands" id="Brands">
					<label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><option value="<?php   echo $this->Invoice_Select['Cuntry_Data'];?>"><?php   echo $this->Invoice_Select['Cuntry_Data'];?></option></select></span><br/>
					<label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><option value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['state'];?>"><?php   echo $this->Invoice_Select['customer_details_data'][0]['state'];?></option></select></span><br/>
					<label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><option value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['city'];?>"><?php   echo $this->Invoice_Select['customer_details_data'][0]['city'];?></option></select></span><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Landline Number </label><input type="text" name="Landline_Number" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['landline_number'];?>" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark"value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['landmark'];?>"  placeholder="Landmark"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['fax'];?>" placeholder="Fax"><br/>
					<label>Pin Code <font color="red">*</font> </label><input type="number" value="<?php   echo $this->Invoice_Select['customer_details_data'][0]['pin_code'];?>" name="Pin_Code" id="Pin_Code" placeholder="Pin Code"><br/>	
				</div>
				<div id="all_data"></div>
		</div>
		<br />
		<label>GSTPO Date <font color="red">*</font> </label><input type="text" value="<?php   echo $this->Invoice_Select['save_invoice_bill_business_terms_data'][0]['date_'];?>" name="gstpo_date" id="gstpo_date" placeholder="Date.."><br/><br/><br/>
	
		<input type="hidden" value="<?php   echo $this->Invoice_Select['save_invoice_bill_business_terms_data'][0]['rand_code'];?>" id="rad_code" name="rad_code"> 
		

	
		<br style="clear: both;"/>
		<h3>Item Add</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
		
			 <div id="data_save_ajax" style="display:block;">
     

            <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
          <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:565px;"><b>CGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        <span style="float:left;margin-left:100px;"><b>SGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        <span style="float:left;margin-left:105px;"><b>IGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <br>
        <span style="float:left;margin-left:10px;"><b>Sl No</b><br/></span>
        <span style="float:left;margin-left:10px;"><b>HSN</b><br/><input type="hidden" id="HSN1" style="width:60px;"></span>
        <span style="float:left;margin-left:10px;"><b>Part No</b><br/><input type="hidden" id="part_no1" style="width:60px;"></span>
        <span style="float:left;margin-left:30px;"><b>Item Description</b><br/><textarea id="Description1" style="width:130px;display:none;"></textarea></span>
        <span style="float:left;margin-left:22px;"><b>Qty</b><br/><input type="hidden" id="Qty1" style="width:50px;"></span>
        <span style="float:left;margin-left:17px;"><b>Unit</b><br/><input type="hidden" id="Unit1" style="width:50px;"></span>
        <span style="float:left;margin-left:17px;"><b>Rate</b><br/><input type="hidden" id="Rate1" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:20px;"><b>Total</b><br/><input type="hidden" value="0" id="Total1" readonly style="width:70px;"></span>
        <span style="float:left;margin-left:17px;"><b>Discount</b><br/><input type="hidden" value="0" id="Discount1"  style="width:60px;"></span>
        <span style="float:left;margin-left:23px;"><b>Gross</b><br/><input type="hidden" value="0" id="Gross1" readonly style="width:70px;"></span>
        
        <span style="float:left;margin-left:31px;"><b>Rate</b><br/><input type="hidden" id="sRate1" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:30px;"><b>Amount</b><br/><input type="hidden" id="sAmount1" value="0" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:27px;"><b>Rate</b><br/><input type="hidden" id="iRate1" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:40px;"><b>Amount</b><br/><input type="hidden" id="iAmount1" value="0" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:32px;"><b>Rate</b><br/><input type="hidden" id="cRate1" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:40px;"><b>Amount</b><br/><input type="hidden" id="cAmount1" value="0" placeholder="%" style="width:60px;" readonly ></span>
      <div id="sub_">
      <?php     
      $count = 1;$sum = 0;
      foreach ($this->Invoice_Select['add_items_manage_data'] as $key => $a_i_m_value) {
        $a_i_m_value['id']=$a_i_m_value['item_id'];

        echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['id'].'">';
        echo '<span style="float:left;display:block;width:20px;border-left:1px solid #eee;margin-left:2px;">'.$count++.'</span>';
        echo '<span style="float:left;display:block;width:60px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:200px;float:left;" value="'.$a_i_m_value['hsn'].'" id="item_name_'.$a_i_m_value['id'].'"></span>';
         echo '<span style="float:left;display:block;width:60px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:200px;float:left;" value="'.$a_i_m_value['part_no'].'" id="part_no_'.$a_i_m_value['id'].'"></span>';
        //echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';
        
    echo '<span style="float:left;display:block;width:130px;padding:0px;"><textarea style="margin-top:5px;margin-bottom:6px;padding:0px;width:130px;float:left;" id="description_'.$a_i_m_value['id'].'">'.$a_i_m_value['description'].'</textarea></span>';

        echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['id'].'"></span>';
        echo '<span id="unit_input" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['unit'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="unit_'.$a_i_m_value['id'].'"></span>';
        echo '<span id="rate_input" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['id'].'"></span>';

        echo '<span id="total_input" style="float:left;display:block;width:60px;padding:0px;"><input type="text" style="width:60px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'" id="total_'.$a_i_m_value['id'].'" readonly></span>';

        echo '<span class="dis_edit" id="discount_input"  style="float:left;display:block;width:55px;padding:0px;"><input type="text" style="width:55px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="discount_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['gross'].'" id="gross_'.$a_i_m_value['id'].'" readonly></span>';

           echo '<span id="crate_input"  style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['crate'].'" id="cRate_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';

        echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['camount'].'" id="cAmount_'.$a_i_m_value['id'].'" readonly></span>';

        echo '<span id="srate_input"  style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['srate'].'" id="sRate_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';

        echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['samount'].'" id="sAmount_'.$a_i_m_value['id'].'" readonly></span>';

        echo '<span id="irate_input"  style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['irate'].'" id="iRate_'.$a_i_m_value['id'].'" class="'.$a_i_m_value['id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';

        echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['iamount'].'" id="iAmount_'.$a_i_m_value['id'].'" readonly></span>';

     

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
         <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <span style="float:left;margin-left:645px;"><b>CGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        <span style="float:left;margin-left:75px;"><b>SGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>

        <span style="float:left;margin-left:80px;"><b>IGST</b><br/></span>
        <span style="float:left;margin-left:10px;"><b></b><br/></span>
        <br>

        <span style="float:left;margin-left:10px;"><b>HSN/SAC</b><br/><input type="text" id="HSN" style="width:60px;"></span>
        <span style="float:left;margin-left:10px;"><b>Part No</b><br/><input type="text" id="part_no" style="width:60px;"></span>

        <span style="float:left;margin-left:10px;"><b>Item Description</b><br/><textarea id="Description" style="width:130px;"></textarea></span>
        <span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
        <span style="float:left;margin-left:10px;"><b>Unit</b><br/><select id="Unit" style="width:50px;"><option value="Nos">Nos</option><option value="Pcs">Pcs</option><option value="Mtr">Mtr</option></select></span>
        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="Rate" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Total</b><br/><input type="text" value="0" id="Total" readonly style="width:70px;"></span>
        <span style="float:left;margin-left:10px;"><b>Discount</b><br/><input type="text" value="0" id="Discount"  style="width:60px;"></span>
        <span style="float:left;margin-left:10px;"><b>Gross</b><br/><input type="text" value="0" id="Gross" readonly style="width:70px;"></span>
        
          <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="cRate" value="<?php   echo $default_cgst; ?>" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="cAmount" value="0" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="sRate" value="<?php   echo $default_sgst; ?>" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="sAmount" value="0" placeholder="%" style="width:60px;" readonly ></span>

        <span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="iRate" value="<?php   echo $default_igst; ?>" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="iAmount" value="0" placeholder="%" style="width:60px;" readonly ></span>

      

      


        <span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style"  onClick="add_click_append();">Add</a></span>
     
       
    </div>
			 
		</div>
	
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>TOTAL<font color="red">*</font> </label><input type="text"  id="Total_Amount" value="" readonly=""><br/>
					<!--<label>VAT <font color="red">*</font> </label>--><input onkeypress="return isNumberKey(event)" type="hidden" value="<?php   echo $GSTPOvalue['vat'];?>" name="Sales_Tax" id="Sales_Tax" placeholder="VAT.." autocomplete="off" required><br/>
					<!--<label>CST <font color="red">*</font> </label>--><input onkeypress="return isNumberKey(event)" type="hidden" value="<?php   echo $GSTPOvalue['cst'];?>" name="CST" id="CST" placeholder="CST.."><br/>				
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="<?php   echo $GSTPOvalue['p_and_f'];?>" placeholder="P&F.." onkeyup="get_total()"><br/>
					<label>transport <font color="red">*</font> </label><input type="text" name="transport" value="<?php   echo $GSTPOvalue['transport'];?>" id="Transport" value="0" placeholder="transport.." onkeyup="get_total()"><br/>
					
					<label>Unload </label><input type="text" name="Unload" id="Unload" value="<?php   echo $GSTPOvalue['unload'];?>" placeholder="Unload.." onkeyup="get_total()"><br/>
					<label>Req No <font color="red">*</font> </label><input type="text" name="Req_No" value="<?php   echo $GSTPOvalue['req_no'];?>" id="Req_No" placeholder="Req No.."><br/>
					
					<label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required><?php   echo $GSTPOvalue['nb'];?></textarea><br/>
				<textarea style="display:none;" id="payment_json"><?php   echo $GSTPOvalue['payment_json'];?></textarea>
				</div>
				
				<div style="float:left;width:50%;">
					<!--<label>ED <font color="red">*</font> </label>--><input type="hidden" name="ED" id="ED" value="<?php   echo $GSTPOvalue['ed'];?>" placeholder="ED.."><br/>
					<label>Loding Charge </label><input type="text" name="Loding_Charge" value="<?php   echo $GSTPOvalue['lodingcharge'];?>" id="Loding_Charge" placeholder="Loding Charge.." onkeyup="get_total()"><br/>
					<label>Crec & Commiss </label><input type="text" name="Crec_Commiss" value="<?php   echo $GSTPOvalue['creccommiss'];?>" id="Crec_Commiss" placeholder="Crec & Commiss.." onkeyup="get_total()"><br/>

					<!--<label>Fax No </label>--><input type="hidden" name="Fax_No" id="Fax_No" value="<?php   echo $GSTPOvalue['faxno'];?>" placeholder="Fax No.."><br/>
					<label>OUR REF NO <font color="red">*</font> </label><input type="text" name="OUR_REF_NO" id="OUR_REF_NO" value="<?php   echo $GSTPOvalue['ourrefno'];?>" placeholder="OUR REF NO.."><br/>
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

					<label>Payment Type <font color="red">*</font> </label>
					<select name="payment_type" required onchange="get_payment_type(this.value)">
						<option value="" selected disabled>Select Payment Type</option>
					<?php  
					$payment_types=array("Credit","Advance","FullPayment");
						foreach ($payment_types as $payment_type) {
							if($payment_type==$GSTPOvalue['payment_type'])
							{
                            echo '<option value="'.$payment_type.'" selected>'.$payment_type.'</option>';
							}
							else
							{
								echo '<option value="'.$payment_type.'">'.$payment_type.'</option>';
							}
							
						}
					?>
					</select><br/>
					<div id="payment_type_html">
						
                       <?php if($GSTPOvalue['payment_type']=='Credit'){
                       	?>
                       	<label>Credit Amount</label><input type="text" id="credit_amount" readonly>
                       	<?php
                       } else if($GSTPOvalue['payment_type']=='Advance'){?>
                       	<label>Advance Amount</label><input type="text" id="advance_amount" name="advance_amount" value="<?php echo $GSTPOvalue['advance_amount']; ?>">
                       <?php }?>
					</div><br/>


					<script type="text/javascript">
						function get_payment_type(val)
						{
							//alert();
							$("#payment_type_html").html('');
                                 if(val=='Credit')
                                 {
                                  $("#payment_type_html").html('<label>Credit Amount</label><input type="text" id="credit_amount" readonly>');
                                  $("#payment,#payment_html,#payment_html1").css("display","none");
                                 	$("#payment_label").css("display","none");

                                 	 $("#payment1_html").html('');
                                    $("#payment_html").html('');
                                    $("#payment_actual_id").val('');
                                  	var rad_code=$("#rad_code").val();
	//alert(rad_code);
	$.ajax({
       url:URL+'/GSTPO/get_item_total/'+rad_code,
       type:"POST",
       dataType:"json",
       success:function(res)
       {
       	var item_total=res.total;
       	//alert(item_total);
       	var Loding_Charge=clean($("#Loding_Charge").val());
       	 	var Crec_Commiss=clean($("#Crec_Commiss").val());
       	  	var Transport=clean($("#Transport").val());
       	   	var Unload=clean($("#Unload").val());
       	  var P_and_F=clean($("#P_and_F").val());

       	  var pf_amount=(parseFloat(item_total)*parseFloat(P_and_F))/100;
//alert(pf_amount);
       	  var total=parseFloat(item_total)+parseFloat(pf_amount)+parseFloat(Loding_Charge)+parseFloat(Crec_Commiss)+parseFloat(Transport)+parseFloat(Unload);
       	  //alert(total);
       	  $("#credit_amount").val(total);
       }
	});   
                                 }
                                 else if(val=='Advance')
                                 {
                                 	$("#payment,#payment_html,#payment_html1").css("display","inline");
                                 		$("#payment_label").css("display","inline");

                                  $("#payment_type_html").html('<label>Advance Amount</label><input type="text" id="advance_amount" name="advance_amount">');   
                                 }
                                 else
                                 {
                                  $("#payment,#payment_html,#payment_html1").css("display","inline");
                                  $("#payment_label").css("display","inline");
                                 }
						}
					</script>
					
					<label id="payment_label">Payment Method<font color="red">*</font> </label>
				<div id="payment"></div>
<div id="payment_html"></div>
<div id="payment1_html"></div>

					<br/>
			        </div>
				</div><br style="clear: both;"/>
                  
				<label></label><input type="submit" value="Update Bill" style="width:15%;" id="Save_Sale_Bill" class="btn btn-blue btn-block">
		</div>
		</form>
		<?php   }?>
	</div>
	
</div>

<SCRIPT language=Javascript>

	//var obj='[{"value":"CASH","item":[{"value":"ChashAmount","item":"0","type":"text"},{"value":"CashGivenBySupplier","item":"0","type":"text"},{"value":"CashToBeReturnedToSupplier","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}, {"value":"CREDIT","item":[{"value":"CreditAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"CHEQUE","item":[{"value":"Chq_Date","item":"0","type":"date"},{"value":"ChequeNo","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"ChequeAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"NEFT","item":[{"value":"NeftPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"UTINo","item":"0","type":"text"}]},{"value":"RTGS","item":[{"value":"RTGSPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}]';

	var obj='[{"value":"CASH","item":"0"},{"value":"CREDITCARD","item":[{"value":"Creditcardno","item":"0","type":"text"}]},{"value":"DEBITCARD","item":[{"value":"Debitcardno","item":"0","type":"text"}]},{"value":"IMPS","item":[{"value":"Imps_no","item":"0","type":"text"}]},{"value":"PAYTM","item":[{"value":"Paytmno","item":"0","type":"text"}]},{"value":"CHEQUE","item":[{"value":"Chq_Date","item":"0","type":"date"},{"value":"ChequeNo","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"ChequeAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"NEFT","item":[{"value":"NeftPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"UTINo","item":"0","type":"text"}]},{"value":"RTGS","item":[{"value":"RTGSPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}]';
	var payment_values_get=$("#payment_json").val();
	//alert(payment_values_get);
if(payment_values_get=='' || payment_values_get=='[]' || payment_values_get=='{}')
{
var obj=JSON.parse(obj);
set_payment(obj);

}
else
{
	var payment_values_get=JSON.parse(payment_values_get);
var obj=JSON.parse(obj);
set_payment_edit();
	
}

function clean(val)
{
if(val.trim()=='')
{
val=0;
}
return val;
}

function get_total()
{
	var rad_code=$("#rad_code").val();
	//alert(rad_code);
	$.ajax({
       url:URL+'/GSTPO/get_item_total/'+rad_code,
       type:"POST",
       dataType:"json",
       success:function(res)
       {
       	var item_total=res.total;
       	//alert(item_total);
       	var Loding_Charge=clean($("#Loding_Charge").val());
       	 	var Crec_Commiss=clean($("#Crec_Commiss").val());
       	  	var Transport=clean($("#Transport").val());
       	   	var Unload=clean($("#Unload").val());
       	  var P_and_F=clean($("#P_and_F").val());

       	  var pf_amount=(parseFloat(item_total)*parseFloat(P_and_F))/100;
//alert(pf_amount);
       	  var total=parseFloat(item_total)+parseFloat(pf_amount)+parseFloat(Loding_Charge)+parseFloat(Crec_Commiss)+parseFloat(Transport)+parseFloat(Unload);
       	  //alert(total);
       	  $("#Total_Amount").val(total);
       	  $("#credit_amount").val(total);
       	   $("[name='ChashAmount']").val(total);
         $("[name='ChequeAmount']").val(total);
       }
	});
}
	get_total();
      function add_click_append()
    {
           
      count = 1;
         
      var HSN=$('#HSN').val();
      var part_no=$('#part_no').val();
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
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+HSN+'</span><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+part_no+'</span><span style="float:left;display:block;width:140px;">'+Description.substr(0, 34)+'</span><span style="float:left;display:block;width:30px;">'+Qty+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+Unit+'</span><span id="rate_" style="float:left;display:block;width:40px;">'+Rate+'</span><span style="float:left;display:block;width:50px;">'+Total+'</span><span style="float:left;display:block;width:70px;">'+Discount+'</span><span style="float:left;display:block;width:70px;">'+Gross+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+cRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;">'+cAmount+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+sRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;">'+sAmount+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+iRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:90px;width:70px;">'+iAmount+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#sub').append(data_align_span);
                $('#nett_amount').val(total);
                //var values = 'item_id='+number+'&part_number='+item_name+'&item_name='+item_name1+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period=0&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price+'&I_ID='+I_ID;
                var values = 'item_id='+number+'&HSN='+encodeURIComponent(HSN)+'&Description='+encodeURIComponent(Description)+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit+'&part_no='+encodeURIComponent(part_no);
               // document.body.innerHTML=values;
                items_data_send_to_db(values);
                $('#Discount').val('0');
                $('#part_no').val('');
        $('#Total').val('0');
                $('#Gross').val('0');
                $('#Qty').val('');
                $('#Rate').val('0');
               // $('#iRate').val('0');
                $('#iAmount').val('0');
               // $('#sRate').val('0');
                $('#sAmount').val('0');
               // $('#cRate').val('0');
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
       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
       function items_data_send_to_db(values){
//alert(URL+"GstSales/add_items_data_save_gst/?"+values);
  $.ajax({
          url: URL+"GstSales/add_items_data_save_gst/?"+values,
          type: 'GSTPOST',
          dataType: 'json',
          data: "projects=true",
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
            get_total();
          }
  });
}
function items_data_update_to_db(values){

  $.ajax({
          url: URL+"GstSales/add_items_data_update_gst/?"+values,
          type: 'GSTPOST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
            get_total();
          }
  });
}
function item_delete_(id){
  $.ajax({
          url: URL+"Quotation_Entry/item_delete_/?id="+id,
          type: 'GSTPOST',
          success: function (datas) {
          	get_total();
          }
  }); 
}
       //-->

       $(function(){
       	$('#HSN').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          if(ui.item.qty != 0){
            $('#addSpn').slideDown();
          }else{
             $('#addSpn').slideUp();
          }
      $('#part_no').val(ui.item.PartNo);
      $('#item_name').val(ui.item.item_name);
          
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('1');
          $('#ToTalQty').val(ui.item.qty);
          $('#Total_Price').val(ui.item.price_);

          $('#I_ID').val(ui.item.i_id);
        }

      });

       	$('span#qty_input input').keyup(function(){
   
    
var emp=$(this).attr('class').split('---');
setval_(emp[0]);
  });

  $('span#rate_input input').keyup(function(){
     //alert('jjj');
var emp=$(this).attr('class').split('---');
setval_(emp[0]);
  });

$('span#discount_input input').keyup(function(){
    // alert('kkk');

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
      if(!confirm("Are You Sure You Want To Update This Row Now??"))
      {
      return;
      }
      var item_code = $(this).attr('rel').split('---');
     
                var HSN=$('#item_name_'+item_code[1]).val();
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
      var rad_code = item_code[2];
      var part_no=$('#part_no_'+item_code[1]).val();
 var values = 'Item_Main_Id='+item_code[0]+'&HSN='+encodeURIComponent(HSN)+'&Description='+encodeURIComponent(Description)+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit+'&part_no='+encodeURIComponent(part_no);

                items_data_update_to_db(values);
          

       
    });
       	$(document).on('change','#Payment',function(){
       		var Payment_Cat = $(this).val();
       		if(Payment_Cat == 'credit'){
       			$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values').html('');
       		}else if(Payment_Cat == 'cheque'){
				$('#Payment_Values').html('<label>Cheque Info <font color="red">*</font> </label><input type="text" name="cheque_info_credit" id="cheque_info_credit" required><br/><label>Amount <font color="red">*</font> </label><input type="text" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>');
       		}
       	});
       	/*$(document).on('click','#Save_Sale_Bill',function(){
       		//alert();
       		var Payment_Cat = $('#Payment').val();
       		
       		if(Payment_Cat == '' || Payment_Cat == null){
       			alert('Should Select Payment...');
       			return false;
       		}
       	});*/
       });
    </SCRIPT>

