<style type="text/css">
	br{
		clear: both;
	}
</style>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Company"><i class="fa fa-align-justify"></i>Company Details</a>
		<a href="<?php   echo URL;?>Company/Add_Company" class="prese"><i class="fa fa-plus"></i>Add Company</a>
		<a><i class="fa fa-wrench"></i>Company Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="padding:0.1%;border: 0px;">
			
			<form action="<?php   echo URL;?>Company/Insert_Company" method="POST" enctype="multipart/form-data">
				<div style="float:left;width:50%;">
				<label>Company Name <font color="red">*</font> </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name"  required><br/>
				<label>TIN Number <font color="red">*</font> </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number"  required><br/>
				<label>CST Number <font color="red">*</font> </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number"  required><br/>
				<label>Web Site <font color="red">*</font> </label><input type="text" name="Web_Site" id="Web_Site" placeholder="Email" required><br/>
				
				</div>
				<div style="float:left;width:50%;">
				<label>Address 1 <font color="red">*</font> </label><textarea name="Address1" id="Address1" placeholder="Address1" required></textarea><br/>
				<label>Address 2 <font color="red">*</font> </label><textarea name="Address2" id="Address2" placeholder="Address2" required></textarea>
				</div>
				<div style="float:left;width:50%;">
				<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" required><br/>
					<label>Country <font color="red">*</font> </label><select id="Country" name="Country"><option value="India">India</option></select><br/>
					<label>State <font color="red">*</font> </label><select id="State" name="State"><option value="Tamil Nadu">Tamil Nadu</option></select><br/>
					<label>City <font color="red">*</font> </label><select id="City" name="City"><option value="Chennai">Chennai</option></select>
				</div>
				<div style="float:left;width:50%;">
				<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" required><br/>
				<label>Landline Number <font color="red">*</font> </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" required><br/>
				<label>Logo <font color="red">*</font></label><input type="file" name="Logo" required><br/>

				<label>GST Number <font color="red">*</font> </label><input type="text" name="gst_number" id="gst_number" placeholder="GST Number"><br/>
				<label>PAN Number <font color="red">*</font> </label><input type="text" name="pan_number" id="pan_number" placeholder="PAN Number"><br/>

				<label></label><input type="submit" id="save_company" value="Save Company" name="save_data" class="btn btn-blue btn-block">
				</div>

			</form>			
			
		</div>

	</div>
	
</div>
