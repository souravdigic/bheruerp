<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php   echo URL;?>views/Sales/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Quotation '.one.' To Tax Invoice </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Convert/qt_convert_to_ti" class="prese"><i class="fa fa-align-justify"></i>Quotation No Details</a>
	</div>
	
	<div id="data_div">

	<div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
		<br/>
			<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
		<div class="ui-widget" id="data_display">
		</div>
		<br/><br/>
	</div>
	
	<br/>
	<form action="<?php   echo URL;?>Convert/qt_no_sent" method="POST" enctype="multipart/form-data">
		
		<h3>Customer Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name"><br/>
					<label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name"><br/>
					<label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number"><br/>
					<label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number"><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id"/>
				</div>
				
				<div style="float:left;width:50%;">
				
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name"><br/>
					<label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No."><br/>
					<label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"></textarea><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Company Code <font color="red">*</font> </label>
					<input type="text" name="Company_Code" placeholder="Company Code" id="Company_Code"><br/>
					<label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number"><br/>
					<label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location"><br/>
					
					<label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span><br/>
					<label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><option value="">State</option></select></span><br/>
					<label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><option value="">City</option></select></span><br/>
					<label>Bill Date <font color="red">*</font> </label><input type="text" value="<?php echo date('d-m-Y');?>" style="width:30%;" name="Bill_Date" id="Bill_Date" placeholder="Date.."><br/>
				</div>

				<div style="float:left;width:50%;">
					<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number"><br/>
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax"><br/>
					<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email"><br/>
					<label>Bill Number <font color="red">*</font> </label>
					<?php  
						
							if(!empty($this->Invoice_Max_Valus)){
								$MAX_VALUE = $this->Invoice_Max_Valus+1;
								echo '<input type="number" name="Bill_Number" value="'.$MAX_VALUE.'" id="Bill_Number" readonly>';		
							}else{
								echo '<input type="number" name="Bill_Number" value="1000" id="Bill_Number" readonly>';		
							}
						
					?>
					<br/>
				</div>

		</div>
		<br />
	
		<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		

	
		<br style="clear: both;"/>
		
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			<label>QT No.</label><input type="text" name="Quotation_No" required style="border:1px solid red;" placeholder="Qt No..">
		</div>
		
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>VAT <font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" name="Sales_Tax" id="Sales_Tax" placeholder="VAT.." autocomplete="off" required><br/>
					<label>CST <font color="red">*</font> </label><input type="text" name="CST" id="CST" placeholder="CST.."><br/>				
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="0" placeholder="P&F.."><br/>
					<label>Insurance <font color="red">*</font> </label><input type="text" name="Insurance" value="0" id="Insurance" value="0" placeholder="Insurance.."><br/>
					
					<label>L/R No <font color="red">*</font> </label><input type="text" name="L_R_No" id="L_R_No" placeholder="L/R No.." style="width:150px;"><input type="text" style="width:90px;" value="<?php echo date('d-m-Y');?>" name="L_R_No_Date"><br/>

					<label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required></textarea><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>ED <font color="red">*</font> </label><input type="text" name="ED" id="ED" value="0" placeholder="ED.."><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" value="0" id="Freight" placeholder="Freight.."><br/>
					<label>Order No <font color="red">*</font> </label><input type="text" name="Order_No" id="Order_No" placeholder="Order No.." style="width:150px;"><input type="text" style="width:90px;" value="<?php echo date('d-m-Y');?>" name="Order_No_Date"><br/>
					
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					<label>Despatch Through <font color="red">*</font> </label><input type="text" name="despatch_to" id="despatch_to" placeholder="Despatch To.."><br/>
					<label>Delivery Challan No <font color="red">*</font> </label><input type="text" name="Delivery_Challan_No" id="Delivery_Challan_No" placeholder="Delivery Challan No.." style="width:150px;"><input type="text" style="width:90px;" value="<?php echo date('d-m-Y');?>" name="Delivery_Challan_No_Date"><br/>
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
       			$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values').html('');
       		}else if(Payment_Cat == 'cheque'){
				$('#Payment_Values').html('<label>Cheque Info <font color="red">*</font> </label><input type="text" name="cheque_info_credit" id="cheque_info_credit" required>');
       		}
       	});
       	$(document).on('click','#Save_Sale_Bill',function(){
       		//alert();
       		var Payment_Cat = $('#Payment').val();
       		
       		if(Payment_Cat == '' || Payment_Cat == null){
       			alert('Should Select Payment...');
       			return false;
       		}
       	});
       });
    </SCRIPT>

	
</div>

