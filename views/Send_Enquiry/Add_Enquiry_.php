<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/Send_Enquiry/js/default.js"></script>


<script type="text/javascript" src="<?php   echo URL;?>views/Send_Enquiry/js/jquery.fileuploadmulti.min_.js"></script>

<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>views/Send_Enquiry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Enquiry </h3>';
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
		<a href="<?php   echo URL;?>Send_Enquiry"><i class="fa fa-align-justify"></i>Enquiry Details</a>
		<a href="<?php   echo URL;?>Send_Enquiry/Add_Enquiry_" class="prese"><i class="fa fa-plus"></i>Enquiry Entry</a>
		<a><i class="fa fa-wrench"></i>Enquiry Edit</a>
		<?php  
			if($Email == 'admin@bheru.in'){
				//echo '<a href="'.URL.'Send_Enquiry/Attach_Quotation_To_Customer" ><i class="fa fa-link"></i>Attach Enquiry To Customer Supplier</a>';
			}else{
				
			}
		?>
	</div>
	<div id="data_div">
	<form action="<?php   echo URL;?>Send_Enquiry/Enquiry_Save" method="POST" enctype="multipart/form-data">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Supplier Or Brands <font color="red">*</font> </label><input type="text" id="Name_Mobile" placeholder="Supplier Or Brands.." name="Name_Mobile">
			<div class="ui-widget" id="data_display">
			</div>
			<br/><br/>
		</div>
		<br/>
		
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
		<br style="clear: both;"/>
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label class="Mr_Ms">Mr. / Ms <font color="red">*</font> </label>
					<input type="text" id="Mr_Ms" name="Mr_Ms" placeholder="Mr. / Ms">
					<br/>
					<label>Enquiry Date <font color="red">*</font> </label><input type="text" value="<?php echo date('d-m-Y');?>" style="width:30%;" name="Enquiry_Date" id="Enquiry_Date" placeholder="TIN Number"><br/><br/><br/>
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required></textarea><br/>
					<label>Enquiry Start Text <font color="red">*</font> </label><textarea name="Enquiry_Start_Text" id="Enquiry_Start_Text" placeholder="We are pleased to give our best rates"></textarea><br/>
					<!-- <label>Certificates Belongs To The Offered </label><input type="text" name="Certificates_Belongs_To_Offered" id="Certificates_Belongs_To_Offered" value="0" required><br/>
					<label>Data Sheet & Catalog (Drawing)</label><input type="text" name="Data_Sheet_Catalog_Drawing" id="Data_Sheet_Catalog_Drawing" value="0" required><br/>
					<label>Technical Specifications</label><input type="text" name="Technical_Specifications" id="Technical_Specifications" value="0" required><br/>
					 -->
				</div>
				
				<div style="float:left;width:50%;">
					<label class="Person_Name">Person Name <font color="red">*</font> </label><input type="text" name="Person_Name" id="Person_Name" placeholder="Person Name"><br/>
					<label>Enquiry Number <font color="red">*</font> </label>
					<?php  
						
							if(!empty($this->Enquiry_Max_Valus)){
								$MAX_VALUE = $this->Enquiry_Max_Valus+1;
								echo '<input type="number" name="Enquiry_Number" value="'.$MAX_VALUE.'" id="Enquiry_Number" readonly>';		
							}else{
								echo '<input type="number" name="Enquiry_Number" value="1000" id="Enquiry_Number" readonly>';		
							}
						
					?>
					<br/><br/><br/>
					<label>SMS Text <font color="red">*</font> </label><textarea name="SMS_Text" id="SMS_Text" placeholder="Min 160.." required></textarea><br/>
				<!-- 	<label>Delivery Point </label><input type="text" name="Delivery_Point" id="Delivery_Point" value="0" required><br/>
					<label>Validity Offer </label><input type="text" name="Validity_Offer" id="Validity_Offer" value="0" required><br/>
					<label>Estimate Weight </label><input type="text" name="Estimate_Weight" id="Estimate_Weight" value="0" required><br/>
					<label>Official Quotations</label><input type="text" name="Official_Quotations" id="Official_Quotations" value="0" required><br/>
					<label>Warranty Period</label><input type="text" name="Warranty_Period" id="Warranty_Period" value="0" required><br/>
 -->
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

		<br style="clear: both;"/>
		<h3>Item Add</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			
			<div id="data_save_ajax" style="display:none;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
      	   		<!-- <span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   <span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

      	   	<span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
      	   	
      	   	<span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
      	   	<span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

      	   	<span class="main" style="width:80px;float:left;"><b>Del.Period</b></span>
      	   	 -->
      	   	<span class="main" style="width:55px;float:left;"><b>Delete</b></span>
			
			<div id="sub"></div>

			</div>
			<br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:250px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:330px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
			<br style="clear: both;"/>
			<input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
			 
		</div>

		<br style="clear: both;"/>
		<h3>Note</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
				<!-- 	<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="Extra At Actuals" required><br/>
					<label>Sales Tax <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="VAT 14.5% Extra" required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="Extra At Actuals" required><br/>
					<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="30 Days" required><br/>
 -->
					
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required></textarea><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<!-- <label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="2%" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="Extra At Actuals" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="100% Against Delivery" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="Mentioned Against Each Item" required><br/>
					 --><label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					<!-- <label>CST </label><input type="text" name="cst" id="Validity" value="0" required><br/> -->
					
				</div><br style="clear: both;"/>
				<label></label><input type="submit" value="Save Enquiry" style="width:15%;" id="Save_Enquiry" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>
	
</div>


