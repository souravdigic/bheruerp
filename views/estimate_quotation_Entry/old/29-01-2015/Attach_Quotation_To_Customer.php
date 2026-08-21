<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/default.js"></script>


<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>

<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php    echo URL;?>views/Quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php   
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Quotation </h3>';
	?>
</div>

<style type="text/css">
	br{
		clear: both;
	}
</style>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Quotation_Entry"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php    echo URL;?>Quotation_Entry/Add_Quotation_"><i class="fa fa-plus"></i>Quotation Entry</a>
		<a><i class="fa fa-wrench"></i>Quotation Edit</a>
		<?php   
			if($Email == 'admin@bheru.in'){
				echo '<a class="prese" href="'.URL.'Quotation_Entry/Attach_Quotation_To_Customer" ><i class="fa fa-link"></i>Attach Quotation To Customer</a>';
			}else{
				
			}
		?>
	</div>
	<div id="data_div">
	<form action="<?php    echo URL;?>Quotation_Entry/Add_Quotation_To_Customer_" method="POST" enctype="multipart/form-data">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
			<div class="ui-widget" id="data_display">
			</div>
			<br/><br/>
		</div>
		<br/>
		<h3>Customer Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" required><br/>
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
		
				</div>

				<div style="float:left;width:50%;">
					<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number"><br/>
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax"><br/>
					<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email"><br/>
				</div>

		</div>
		<br style="clear: both;"/>
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>Mr. / Ms <font color="red">*</font> </label>
					<select id="Mr_Ms" name="Mr_Ms">
						<option value="Mr.">Mr.</option><option value="Ms.">Ms.</option>
					</select><br/>
					<label>Quotation Date <font color="red">*</font> </label><input type="text" value="<?php   echo date('d-m-Y');?>" style="width:30%;" name="Quotation_Date" id="Quotation_Date" placeholder="TIN Number"><br/>
					<label>Quotation Number <font color="red">*</font> </label><input type="text" name="QT_No" id="QT_No" placeholder="QT No." style="border:1px solid red;" required><br/>
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required></textarea><br/>
					
				</div>
				
				<div style="float:left;width:50%;">
					<label>Person Name <font color="red">*</font> </label><input type="text" name="Person_Name" id="Person_Name" placeholder="Person Name"><br/>
					
					<label>Quotation Start Text <font color="red">*</font> </label><textarea name="Quotation_Start_Text" id="Quotation_Start_Text" placeholder="We are pleased to give our best rates"></textarea><br/>
					<label>SMS Text <font color="red">*</font> </label><textarea name="SMS_Text" id="SMS_Text" placeholder="Min 160.." required></textarea><br/>
					
				</div>
				<input type="hidden" value="<?php    echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div><br style="clear: both;"/>
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>Discount <font color="red">*</font> </label><input type="text" name="Discount" id="Discount" value="6%" required><br/>
					<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="Extra At Actuals" required><br/>
					<label>Sales Tax <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="VAT 14.5% Extra" required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="Extra At Actuals" required><br/>
					<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="30 Days" required><br/>
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required></textarea><br/>
					<label>SEZ ZONE </label><input type="text" name="Sez_Zone" id="Validity" value="0" required><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="2%" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="Extra At Actuals" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="100% Against Delivery" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="Mentioned Against Each Item" required><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php   
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					<label>CST </label><input type="text" name="cst" id="Validity" value="0" required><br/>
					<label>MEPZ ZONE </label><input type="text" name="Mepz_Zone" id="Validity" value="0" required><br/>
					<label>GREEN CARD </label><input type="text" name="Green_Card" id="Validity" value="0" required><br/>
					
				</div><br style="clear: both;"/>
				
				<label></label><input type="submit" value="Attach Quotation" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>
	
</div>