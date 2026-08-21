<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/default.js"></script>
<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Quotation_Entry"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php    echo URL;?>Quotation_Entry/Add_Quotation_" class="prese"><i class="fa fa-plus"></i>Quotation Entry</a>
		<a><i class="fa fa-wrench"></i>Quotation Edit</a>
	</div>
	<div id="data_div">
	<form action="<?php    echo URL;?>Quotation_Entry/Quotation_Save" method="POST">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Customer Or Mobile <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
			<div class="ui-widget" id="data_display">
			</div>
			<br/>
		</div>
		<br/>
		<h3>Customer Details</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				<br/>
				<div style="float:left;width:50%;">
					<label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name"><br/>
					<label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name" required><br/>
					<label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number"><br/>
					<label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number"><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id"/>
				</div>
				
				<div style="float:left;width:50%;">
				
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name"><br/>
					<label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No."><br/>
					<label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address" required></textarea><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Customer Code <font color="red">*</font> </label><input type="text" name="Company_Code" value="<?php    echo 'CS'.rand(0,9999);?>" id="Company_Code" required><br/>
					<label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number"><br/>
					<label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" required><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax"><br/>
					<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" required><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" required><br/>
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span><br/><br/>
					<label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><option value="">State</option></select></span><br/><br/>
					<label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><option value="">City</option></select></span><br/><br/>
				</div>

		</div>
		<br/>
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				<br/>
				<div style="float:left;width:50%;">
					<label>Mr. / Ms <font color="red">*</font> </label>
					<select id="Mr_Ms" name="Mr_Ms">
						<option value="Mr.">Mr.</option><option value="Ms.">Ms.</option>
					</select><br/><br/>
					<label>Quotation Date <font color="red">*</font> </label><input type="text" value="<?php   echo date('d-m-Y');?>" style="width:30%;" name="Quotation_Date" id="Quotation_Date" placeholder="TIN Number" required><br/><br/><br/>
					<label>Quotation Start Text <font color="red">*</font> </label><textarea name="Quotation_Start_Text" id="Quotation_Start_Text" placeholder="We are pleased to give our best rates" required></textarea><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>Person Name <font color="red">*</font> </label><input type="text" name="Person_Name" id="Person_Name" placeholder="Person Name" required><br/>
					<label>Quotation Number <font color="red">*</font> </label><input type="number" style="width:15%;" value="<?php    echo rand(0,9999);?>" name="Quotation_Number" id="Quotation_Number" required><br/><br/><br/><br/>
					<label>SMS Text <font color="red">*</font> </label><textarea name="SMS_Text" id="SMS_Text" placeholder="Min 160.." required></textarea><br/>
				</div>
				<input type="hidden" value="<?php    echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div>
		<br/>
		<h3>Item Search</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label>Item Search <font color="red">*</font> </label><input type="text" id="Item_Search" name="Item_Search">
			<br/><br/><br/>
			<div id="data_save_ajax" style="display:none;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:360px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:55px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   	<span class="main" style="width:120px;float:left;"><b>Total Price</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Del.Period</b></span>
      	   	<span class="main" style="width:55px;float:left;"><b>Delete</b></span>
			
			<div id="sub"></div>

			</div><br style="clear: both;"/>

			<div class="q_yab">
				<span style="float:left;margin-left:10px;"><b>S.No.</b><br/><input type="text" id="s_no" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" readonly style="width:220px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:350px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
				<input type="hidden" style="margin-left:-3px;width:97px;" name="item_id" id="item_id"/>
			</div>
			<label>Nett Amount <font color="red">*</font> </label><input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;">
			 
		</div>

		<br/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>Discount <font color="red">*</font> </label><input type="text" name="Discount" id="Discount" value="6%" required><br/>
					<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="Extra At Actuals" required><br/>
					<label>Sales Tax <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="VAT 14.5% Extra" readonly required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="Extra At Actuals" required><br/>
					<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="30 Days" required><br/><br/><br/>
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required></textarea><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="2%" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="Extra At Actuals" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="100% Against Delivery" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="Mentioned Against Each Item" required><br/>
					<label>For <font color="red">*</font> </label><input type="text" name="For" id="For" value="for Machinetron Automation Pvt. Ltd" required><br/><br/><br/>
					<label>Note 2: </label><textarea name="Note_2" id="Note_2" placeholder="Enter some text here"></textarea><br/>
				</div>
				<label></label><input type="submit" value="Save Quotation" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>
	
</div>
