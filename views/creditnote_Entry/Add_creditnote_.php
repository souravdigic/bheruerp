<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/creditnote_Entry/js/default.js"></script>


<script type="text/javascript" src="<?php   echo URL;?>views/creditnote_Entry/js/jquery.fileuploadmulti.min_.js"></script>

<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>views/creditnote_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add creditnote </h3>';
	?>
</div>

<style type="text/css">
	br{
		clear: both;
	}
	
	#lb-back {
		display: inline-block;
		background-color: #ccc;
		position: fixed;
		top: 0%;
		left: 0%;
		width: 100%;
		height: 100%;
		z-index: 999;
		-moz-opacity: 0.5;
		opacity: .50;
		filter: alpha(opacity=50);
	}
	.s-t-t {
		display: inline-block;
		width: 900px;
	 	margin: 0px auto;
		border: 0px solid #000;
		background-color: #ccc;
		overflow: hidden;
	}

.s-t-t-hold {
  background-color: #fff;
 /* width: 500px;
  height: 300px;*/
  position: absolute;
  top: 180%;
  left: 30%;
  margin: 0px auto;
  width: 500px;
  
  padding: 0px;
  border: 10px solid #555555;
  background-color: white;
  z-index:1002;
  overflow: auto;
  -webkit-box-shadow: 0px 0px 10px #444;
     -moz-box-shadow: 0px 0px 10px #444;
          box-shadow: 0px 0px 10px #444;
}
</style>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>


<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>creditnote_Entry"><i class="fa fa-align-justify"></i>creditnote Details</a>
		<a href="<?php   echo URL;?>creditnote_Entry/Add_creditnote_" class="prese"><i class="fa fa-plus"></i>creditnote Entry</a>
		<a><i class="fa fa-wrench"></i>creditnote Edit</a>
		<?php  
			if($Email == 'admin@bheru.in'){
				echo '<a href="'.URL.'creditnote_Entry/Attach_creditnote_To_Customer" ><i class="fa fa-link"></i>Attach creditnote To Customer</a>';
			}else{
				
			}
		?>
	</div>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
		<form name="upload_via_excel" id="upload_via_excel" enctype="multipart/form-data" method="POST" action="<?php   echo URL;?>creditnote_Entry/get_data_from_excel">
        <h1 style="font-size:24px;">Upload Items via Excel Sheet</h1>
        
		<input type="file" name="item_add_from_excel" id="item_add_from_excel" style="width:80px;" class="btn btn-blue btn-block">
		<input type="submit" name="up_ex" id="up_ex" class="btn btn-blue btn-block" style="width:80px;" value="Upload">
		</form>
		<br>
		</div>
	

	<div id="data_div">
	<form action="<?php   echo URL;?>creditnote_Entry/creditnote_Save" method="POST" enctype="multipart/form-data">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile"><a class="btn btn-blue" id="get_data" style="margin-left:5px;color:#fff;">GO</a>
			<div class="ui-widget" id="data_display">
			</div>

			<input type="hidden" value="" id="c_type" name="c_type" >
			<br/>
		</div>
		
		<h3>Customer Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				<div style="float:left;width:50%;" id="_data_customer_dis">
					
				</div>

				<div style="float:left;width:50%;">
				<div id="tb_data"></div>
					<input type="hidden" name="Company_Name" id="Company_Name" placeholder="Company Name">
					<input type="hidden" name="Customer_Name" id="Customer_Name" placeholder="Customer Name">
					<input type="hidden" name="TIN_Number" id="TIN_Number" placeholder="TIN Number">
					<input type="hidden" name="CST_Number" id="CST_Number" placeholder="CST Number">
					<input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id"/>
					<input type="hidden" name="Department_Name" id="Department_Name" placeholder="Department Name">
					<input type="hidden" name="Ref_No" id="Ref_No" placeholder="Ref. No.">
					<textarea name="Address" style="display:none;" id="Address" placeholder="Address"></textarea>
					
					<input type="hidden" name="Company_Code" placeholder="Company Code" id="Company_Code">
					<input type="hidden" name="ECC_Number" id="ECC_Number" placeholder="ECC Number">
					<input type="hidden" name="Area_Location" id="Area_Location" placeholder="Area / Location">
					
					<span style="display:none;" id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span>
					<span style="display:none;" id="State_Span"><select id="State" name="State"><option value="">State</option></select></span>
					<span style="display:none;" id="City_Span"><select id="City" name="City"><option value="">City</option></select></span>
					<input type="hidden" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number">
					<input type="hidden" name="Landline_Number" id="Landline_Number" placeholder="Landline Number">
					<input type="hidden" name="Pin_Code" id="Pin_Code" placeholder="Pin Code">
					<input type="hidden" name="Landmark" id="Landmark" placeholder="Landmark">
					<input type="hidden" name="Fax" id="Fax" placeholder="Fax">
					<input type="hidden" name="Email" id="Email" placeholder="Email">
				</div>

		</div>
		
		<br style="clear: both;"/>
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>creditnote Date <font color="red">*</font> </label><input type="text" value="<?php echo date('d-m-Y');?>" style="width:30%;" name="creditnote_Date" id="creditnote_Date" placeholder="TIN Number"><br/>
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required></textarea>
					<label>Purchase Bill No <font color="red">*</font>  </label><input type="text" value="" name="purchase_bill_no"><br/>
<label>Purchase Bill Date <font color="red">*</font>  </label><input type="date" value="" name="purchase_bill_date"><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>creditnote Number <font color="red">*</font> </label>
					<?php  
						
							if(!empty($this->creditnote_Max_Valus)){
								$MAX_VALUE = $this->creditnote_Max_Valus+1;
								echo '<input type="number" name="creditnote_Number" value="'.$MAX_VALUE.'" id="creditnote_Number" readonly>';		
							}else{
								echo '<input type="number" name="creditnote_Number" value="1000" id="creditnote_Number" readonly>';		
							}
						
					?>
					<br/>
					<label>creditnote Start Text <font color="red">*</font> </label><textarea name="creditnote_Start_Text" id="creditnote_Start_Text" placeholder="We are pleased to give our best rates"></textarea><br/>
	<label>Delivered Through<font color="red">*</font> </label><textarea name="delivered_through"></textarea><br/>
<label>Delivered To<font color="red">*</font> </label><textarea name="delivered"></textarea><br/>




				
				</div>
				<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div><br style="clear: both;"/>

		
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
      	   	<span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

      	   	<span class="main" style="width:80px;float:left;"><b>Del.Period</b></span>
      	   	<span class="main" style="width:55px;float:left;display:none;"><b>Delete</b></span>
			
			<div id="sub"></div>

			</div>
			<br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
			<br style="clear: both;"/>
			<select name="Price_Type" style="width:100px;float:right;">
			<option value="INR">INR</option>
			<option value="USD">USD</option>
			</select>
			<label style="width:100px;float:right;">Price Type :</label>
			<input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
			 
		</div>

		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>Discount <font color="red">*</font> </label><input type="text" name="Discount" id="Discount" value="0" required><br/>
					<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="0" required><br/>
					<label>CST </label><input type="text" name="cst" id="Validity" value="0" required><br/>
					<label>Sales Tax(Vat) <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="0" required><br/>

						<label>GST <font color="red">*</font> </label><input type="text" name="gst" id="gst" value="0" required><br/>

					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="0" required><br/>
					<!--<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="30 Days" required><br/>-->
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required></textarea><br/>
					<!--<label>SEZ ZONE </label><input type="text" name="Sez_Zone" id="Validity" value="0" required><br/>-->
				</div>
				
				<div style="float:left;width:50%;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="0" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="0" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="0" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="0" required><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					<!--<label>CST </label><input type="text" name="cst" id="Validity" value="0" required><br/>-->
					<!--<label>MEPZ ZONE </label><input type="text" name="Mepz_Zone" id="Validity" value="0" required><br/>
					<label>GREEN CARD </label><input type="text" name="Green_Card" id="Validity" value="0" required><br/>-->
					
				</div><br style="clear: both;"/>
				<label></label><input type="submit" value="Save creditnote" style="width:15%;" id="Save_creditnote" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>
	
</div>


