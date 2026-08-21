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
<script type="text/javascript" src="<?php   echo URL;?>views/Leads/js/def.js"></script>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Leads"><i class="fa fa-align-justify"></i>Leads Details</a>
		<a href="<?php   echo URL;?>Leads/Add_Leads"><i class="fa fa-plus"></i>Add Leads</a>
		<a class="prese"><i class="fa fa-wrench"></i>Leads Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="padding:0.1%;border: 0px;">
			<?php   foreach ($this->LeadsDetails as $value) {
			?>
			<form action="<?php   echo URL;?>Leads/UpdateLeads/value="<?php echo $value['l_id'];?>"" method="POST" enctype="multipart/form-data">
				<h1 style="background:#eaeaea; width=100%;">Lead - Customer details</h1>
				<div style="float:left;width:50%;">
					<label>Company Name<font color="red">*</font> </label><input type="text" name="Company_Name" id="Company_Name" value="<?php echo $value['CompanyName'];?>" placeholder="Company Name"  required="true"/><br/>
					<label>Contact Person <font color="red">*</font> </label><input type="text" name="Contact_person" id="Contact_person" value="<?php echo $value['ContactPerson'];?>" placeholder="Contact person" required="true"/><br/>
					<label>City <font color="red">*</font> </label><input type="text" name="City" id="City" placeholder="City" value="<?php echo $value['City'];?>" required="true"/><br/>
					<label>State <font color="red">*</font> </label><input type="text" name="State" id="State" placeholder="State" value="<?php echo $value['State'];?>" required="true"/><br/>
				</div>

				<div style="float:left;width:50%;">
					<label>Lead Source <font color="red">*</font> </label><input type="text" name="Lead_source" id="Lead_source" placeholder="Lead Source" value="<?php echo $value['LeadSoruce'];?>" required="true"/><br/>
					<label>Email <font color="red">*</font> </label><input type="text" name="Email" id="Email" placeholder="Email" value="<?php echo $value['Email'];?>" required="true"/><br/>
					<label>Phone Number <font color="red">*</font> </label><input type="number" name="Phone_Number" id="Phone_Number" value="<?php echo $value['PhoneNumber'];?>" placeholder="Phone Number" required="true"/><br/>

					<?php  
						if($value['qtSetOrNot'] == 1){
							echo '<label>Qt Set Or Not <font color="red">*</font> </label><select name="QtSentOrNot"><option value="1" selected>Sent</option><option value="0">Not Sent</option></select>';
						}else{
							echo '<label>Qt Set Or Not <font color="red">*</font> </label><select name="QtSentOrNot"><option value="1">Sent</option><option value="0" selected>Not Sent</option></select>';
						}

					?>
					
				</div>
				<br/>
				<h1 style="background:#eaeaea">Lead - Entry details</h1>
				<div style="float:left;width:50%;">

				<label>Lead Date <font color="red">*</font> </label><input type="text" name="Date" id="Date" placeholder="Date" value="<?php   echo date('Y-m-d');?>" required="true"/><br/>
				<label>Lead Category <font color="red">*</font> </label><input type="text" name="Lead_category" id="Lead_category" placeholder="Lead Category"  value="<?php echo $value['LeadCategory'];?>" required="true"/><br/>
				<label>Lead Assigned To <font color="red">*</font> </label><input type="text" name="Lead_assigned" id="Lead_assigned" placeholder="Lead Assigned To"  value="<?php echo $value['LeadAssignedTo'];?>" required="true"/><br/>
					
				</div>
				<div style="float:right;width:50%;">
				<label>Lead Stage <font color="red">*</font> </label><input type="text" name="Lead_stage" id="Lead_stage" placeholder="Lead Stage" value="<?php echo $value['LeadStage'];?>" required="true"/><br/>					
				<label>Customer Budget <font color="red">*</font> </label><input type="text" name="Customer_budget" id="Customer_budget" placeholder="Customer Budget"  value="<?php echo $value['CustomerBudget'];?>" required="true"/><br/>
				<label>Next Action To Be Taken <font color="red">*</font> </label><input type="text" name="Action" id="Action" placeholder="Next Action To Be Taken" value="<?php echo $value['NextActionToBeTaken'];?>" required="true"/><br/>
				<label>Prioriry Of Action <font color="red">*</font> </label><input type="text" name="Prioriry_action" id="Prioriry_action" placeholder="Prioriry Of Action" value="<?php echo $value['PriorityOfAction'];?>" required="true"/><br/>
				<label>Lead Subject <font color="red">*</font> </label><input type="text" name="Lead_subject" id="Lead_subject" placeholder="Lead Subject" value="<?php echo $value['LeadSubject'];?>" required="true"/><br/>
				<label>Lead Details <font color="red">*</font> </label><textarea name="Lead_details" id="Lead_details" placeholder="Lead Details" value="<?php echo $value['LeadDetails'];?>" />0</textarea><br/>

				</div>
				<div style="float:left;width:50%;">
				
				<label>Approval Status <font color="red">*</font> </label><input type="text" name="Approval_status" id="Approval_status" placeholder="Approval Status" value="<?php echo $value['ApprovalStatus'];?>" required="true"/><br/>
				<label>Lead Status <font color="red">*</font> </label><input type="text" name="Lead_status" id="Lead_status" placeholder="Lead Status" value="<?php echo $value['LeadStatus'];?>" required="true"/><br/>
				<label>Remarks <font color="red">*</font> </label><textarea name="Remarks" id="Remarks" placeholder="Remarks" value="<?php echo $value['Remarks'];?>" />0</textarea><br/>

				<label></label><input style="width:20%;color:#fff;" type="submit" id="save_lead" value="Save Lead" name="save_data" class="btn btn-blue btn-block">
				
				</div>

			</form>			
			<?php }?>
		</div>

	</div>
	
</div>


<script>
	$(function () {
		//Company_Name
		$("#Company_Name").autocomplete({
	        source: URL+"Customer_Feedback/Get_Customer_Data/",
	        minLength: 1,
	        focus: function(event, ui) {
	        	//$('#Customer_Id').val(ui.item.c_d_id);
	        	$(this).val(ui.item.value);
	        	$('#City').val(ui.item.city);
	        	$('#State').val(ui.item.state);
	        	//$('#Country').val(ui.item.country);
	        	//$('#Zipcode').val(ui.item.pin_code);
	        	$('#Email').val(ui.item.email);
	        	$('#Phone_Number').val(ui.item.mobile_number);
	        	//$('#Mobile_Number').val(ui.item.mobile_number);
	        }

	      });
	});
</script>