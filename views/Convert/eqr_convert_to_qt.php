<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Entry/js/default.js"></script>


<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>

<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>views/Quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Enquiry Convert To Quotation </h3>';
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
<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
	<div class="s-t-t-hold">
	<br/>
	<div id="How_Many_Members_Div">
	<form>
		<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" class="Save">Save</a>
	</form>
	</div>
	<br/>
	</div>
</div>

<div id="data_Insert">
	<div id="links_tabs">

		<a href="<?php   echo URL;?>Convert/eqr_convert_to_qt" class="prese"><i class="fa fa-plus"></i>Entry No Details</a>
	</div>
	<div id="data_div">
	<form action="<?php   echo URL;?>Convert/enq_no_sent" method="POST" enctype="multipart/form-data">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile"><a class="btn btn-blue" id="get_data" style="margin-left:5px;color:#fff;">GO</a>
			<div class="ui-widget" id="data_display">
			</div>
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
					<label>Quotation Date <font color="red">*</font> </label><input type="text" value="<?php echo date('d-m-Y');?>" style="width:30%;" name="Quotation_Date" id="Quotation_Date" placeholder="TIN Number"><br/>
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required></textarea>
				</div>
				
				<div style="float:left;width:50%;">
					<label>Quotation Number <font color="red">*</font> </label>
					<?php  
						
							if(!empty($this->Quotation_Max_Valus)){
								$MAX_VALUE = $this->Quotation_Max_Valus+1;
								echo '<input type="number" name="Quotation_Number" value="'.$MAX_VALUE.'" id="Quotation_Number" readonly>';		
							}else{
								echo '<input type="number" name="Quotation_Number" value="1000" id="Quotation_Number" readonly>';		
							}
						
					?>
					<br/>
					<label>Quotation Start Text <font color="red">*</font> </label><textarea name="Quotation_Start_Text" id="Quotation_Start_Text" placeholder="We are pleased to give our best rates"></textarea>
					
				</div>
				<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div><br style="clear: both;"/>

		<h3>Attachments : </h3>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<div style="float:left;width:50%;">
				<div id="mulitplefileuploader">Upload</div>
	 
				<div id="status"></div>	
				<script>
 
					$(document).ready(function()
					{
					 
					var settings = {
					    url: "Upload_Xls?rad_code="+$('#rad_code').val(),
					    method: "POST",
					    allowedTypes:"jpg,png,gif,doc,docx,pdf,zip",
					    fileName: "myfile",
					    multiple: true,
					    onSuccess:function(files,data,xhr)
					    {
					        $("#status").html("<font color='green'>Upload is success</font>");
					        },
					        afterUploadAll:function()
					        {
					                alert("File uploaded!!");
					        },
					    onError: function(files,status,errMsg)
					    {        
					        $("#status").html("<font color='red'>Upload is Failed</font>");
					    }
					}
					$("#mulitplefileuploader").uploadFile(settings);
					 
					});
					</script>
			</div>
				<div style="float:left;width:50%;">
					<label>Add Emails <font color="red">*</font> </label><a id="Add_Emails">Add</a><br/>
					<div id="Add_Emails_Display_Div"></div>
					<label>Add Sms <font color="red">*</font> </label><a id="Add_Sms">Add</a>
					
				</div>


		</div>

		<br style="clear: both;"/><br style="clear: both;"/>
		
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			
			<label>Enquiry No.</label><input type="text" name="Enquiry_No" required style="border:1px solid red;" placeholder="Enquiry No..">
			
			<label style="width:100px;">Price Type :</label>
			<select name="Price_Type" style="width:100px;">
			<option value="INR">INR</option>
			<option value="USD">USD</option>
			</select>
			
		</div>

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
				<label></label><input type="submit" value="Save Quotation" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>
	
</div>


