<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css">
<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php   echo URL;?>views/PO/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  PO Bill </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>PO"><i class="fa fa-align-justify"></i>Purcahse Order Details</a>
		<a href="<?php   echo URL;?>PO/Sale_Bill" class="prese"><i class="fa fa-plus"></i>Purcahse Order Add</a>
		<a><i class="fa fa-wrench"></i>Purcahse Order Edit</a>
	</div>
	<div id="data_div">

	<div id="data_border" style="width:100%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
		<br/>
			<label for="Name_Mobile">Supplier Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" placeholder="Supplier.." name="Name_Mobile">
		<div class="ui-widget" id="data_display">
		</div>
		<br/><br/>
	</div>
	
	
	<br/>
	<form action="<?php   echo URL;?>PO/Invoice_Save" method="POST" enctype="multipart/form-data">
		
		<h3>Supplier Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>Company Name <font color="red">*</font> </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name"><br/>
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
					<label class="Supplier_Name">Contact Person <font color="red">*</font> </label><input type="text" name="Supplier_Name" id="Supplier_Name" placeholder="Contact Person"><br/>
					<label class="Supplier_Email">Supplier Email <font color="red">*</font> </label><input type="text" name="Supplier_Email" id="Supplier_Email" placeholder="Supplier Email" required><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="s_d_id" id="s_d_id"/>
					<label class="Supplier_Mobile">Supplier Mobile <font color="red">*</font> </label><input type="text" name="Supplier_Mobile" id="Supplier_Mobile" placeholder="Supplier Mobile.."><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number"><br/>
					<label>Ref No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref No"><br/>
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name.."><br/>
					<label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number"><br/>
					<label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number"><br/>
					<label>Address <font color="red">* (don't put country,state,city,pincode)</font> </label><textarea name="Address" id="Address" placeholder="Address"></textarea><br/>
					<label>Area / Location </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location"><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Supplier Code <font color="red">*</font> </label><input type="text" name="Supplier_Code" placeholder="Supplier Code" id="Supplier_Code" readonly><br/>
					<input type="hidden" name="Brands" id="Brands">
					<label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span><br/>
					<label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><option value="">State</option></select></span><br/>
					<label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><option value="">City</option></select></span><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax"><br/>
					<label>Pin Code <font color="red">*</font> </label><input type="number" name="Pin_Code" id="Pin_Code" placeholder="Pin Code"><br/>	
				</div>
				<div id="all_data"></div>
		</div>
		<br />
		<label>PO Date <font color="red">*</font> </label><input type="text" value="<?php echo date('d-m-Y');?>" name="PO_Date" id="PO_Date" placeholder="Date.."><br/><br/><br/>
	
				<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		

	
		<br style="clear: both;"/>
		<h3>Item Add</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			
			<div id="data_save_ajax" style="display:none;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   	<span class="main" style="width:40px;float:left;display:none;"><b>Dis%</b></span>

      	   	<span class="main" style="width:80px;float:left;display:none;"><b>Dis Price%</b></span>
      	   	
      	   	<span class="main" style="width:80px;float:left;display:none;"><b>With Dis%</b></span>
      	   	<span class="main" style="width:100px;float:left;display:none;"><b>Total Price</b></span>

      	   	<span class="main" style="width:55px;float:left;"><b>Delete</b></span>
			
			<div id="sub"></div>

			</div>
			<br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Unit</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Total Price</b><br/><input type="hidden" value="0" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
			<br style="clear: both;"/>
			<input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
			 
		</div>
	
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>VAT <font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" value="0" name="Sales_Tax" id="Sales_Tax" placeholder="VAT.." autocomplete="off" required><br/>
					<label>CST <font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" value="0" name="CST" id="CST" placeholder="CST.."><br/>				
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="0" placeholder="P&F.."><br/>
					<label>Transport <font color="red">*</font> </label><input type="text" name="Transport" value="0" id="Transport" value="0" placeholder="Transport.."><br/>
					
					<label>Unload </label><input type="text" name="Unload" id="Unload" value="0" placeholder="Unload.."><br/>
					<label>Req No <font color="red">*</font> </label><input type="text" name="Req_No" id="Req_No" placeholder="Req No.."><br/>
					
					<label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required></textarea><br/>
				
				</div>
				
				<div style="float:left;width:50%;">
					<label>ED <font color="red">*</font> </label><input type="text" name="ED" id="ED" value="0" placeholder="ED.."><br/>
					<label>Loding Charge </label><input type="text" name="Loding_Charge" value="0" id="Loding_Charge" placeholder="Loding Charge.."><br/>
					<label>Crec & Commiss </label><input type="text" name="Crec_Commiss" value="0" id="Crec_Commiss" placeholder="Crec & Commiss.."><br/>

					<label>Fax No </label><input type="text" name="Fax_No" id="Fax_No" value="0" placeholder="Fax No.."><br/>
					<label>OUR REF NO <font color="red">*</font> </label><input type="text" name="OUR_REF_NO" id="OUR_REF_NO" placeholder="OUR REF NO.."><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					
					<label>Payment <font color="red">*</font> </label>
					<select name="payment" id="Payment">
						<option value="" disabled selected>Select</option>
						<option value="credit">Credit</option>
						<option value="cash">Cash</option>
						<option value="cheque">Cheque</option>
					</select>
					<br/>
					<div id="Payment_Values"></div>				
				</div><br style="clear: both;"/>

				<label></label><input type="submit" value="Save Bill" style="width:15%;" id="Save_Sale_Bill" class="btn btn-blue btn-block">
		</div>
		</form>
	</div>
	
</div>

<SCRIPT language=Javascript>
       <!--
       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
       //-->
       $(function(){
       	$(document).on('change','#Payment',function(){
       		var Payment_Cat = $(this).val();
       		if(Payment_Cat == 'credit'){
       			$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd', minDate:new Date()}).datepicker("setDate", new Date());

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

