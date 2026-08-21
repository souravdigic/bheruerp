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
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Company"><i class="fa fa-align-justify"></i>Company Details</a>
		<a href="<?php   echo URL;?>Company/Add_Company"><i class="fa fa-plus"></i>Add Company</a>
		<a href="<?php   echo URL;?>Company/Company_Edit" class="prese"><i class="fa fa-wrench"></i>Company Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border: 0px;padding:0.1%;">
			<br/>
			<form action="<?php   echo URL;?>Company/Update_Company" method="POST" enctype="multipart/form-data">
				<?php  
					foreach ($this->Company_Details as $key => $value) {
						?>
							<div style="float:left;width:50%;">
								<input type="hidden" name="id" id="id" value="<?php   echo $value['c_d_id'];?>" required>
								<label>Company Name <font color="red">*</font> </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" value="<?php   echo $value['company_name'];?>" required><br/>
								<label>TIN Number <font color="red">*</font> </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number" value="<?php   echo $value['tin_number'];?>" required><br/>
								<label>CST Number <font color="red">*</font> </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number" value="<?php   echo $value['cst_number'];?>" required><br/>
								<label>Web Site <font color="red">*</font> </label><input type="text" name="Web_Site" id="Web_Site" placeholder="Web Site" value="<?php   echo $value['web_site'];?>" required><br/>
								
								</div>
								<div style="float:left;width:50%;">
								<label>Address 1 <font color="red">*</font> </label><textarea name="Address1" id="Address1" placeholder="Address1" required><?php   echo $value['address'];?></textarea><br/>
								<label>Address 2 <font color="red">*</font> </label><textarea name="Address2" id="Address2" placeholder="Address2" required><?php   echo $value['address2'];?></textarea>
								</div>
								<div style="float:left;width:50%;">
								<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php   echo $value['email'];?>" required><br/>
									<label>Country <font color="red">*</font> </label><select id="Country" name="Country"><option value="India">India</option></select><br/>
									<label>State <font color="red">*</font> </label><select id="State" name="State"><option value="Tamil Nadu">Tamil Nadu</option></select><br/>
									<label>City <font color="red">*</font> </label><select id="City" name="City"><option value="Chennai">Chennai</option></select>
								</div>
								<div style="float:left;width:50%;">
								<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" value="<?php   echo $value['mobile_number'];?>" placeholder="Mobile Number" required><br/>
								<label>Landline Number <font color="red">*</font> </label><input type="text" name="Landline_Number" id="Landline_Number" value="<?php   echo $value['landline_number'];?>" placeholder="Landline Number" required><br/>
								<label>Logo <font color="red">*</font></label><input type="file" name="Logo"><br/>

								<label>GST Number <font color="red">*</font> </label><input type="text" name="gst_number" id="gst_number" placeholder="GST Number" value="<?php   echo $value['gst_number'];?>"><br/>
				<label>PAN Number <font color="red">*</font> </label><input type="text" name="pan_number" id="pan_number" placeholder="PAN Number" value="<?php   echo $value['pan_number'];?>"><br/>


								<label></label><input type="submit" id="save_company" value="Save Company" name="save_data" class="btn btn-blue btn-block">
							</div>
								
						<?php 	
					}
				?>
			</form>			
			
		</div>
	</div>
	
</div>
