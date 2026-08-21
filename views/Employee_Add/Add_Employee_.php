<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Employee_Add"><i class="fa fa-align-justify"></i>Employee Details</a>
		<a href="<?php   echo URL;?>Employee_Add/Add_Employee_" class="prese"><i class="fa fa-plus"></i>Employee Add</a>
		<a><i class="fa fa-wrench"></i>Employee Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
			<form action="<?php   echo URL;?>Employee_Add/Insert_Employee" method="POST">
				<div style="float:left;width:50%;">
							<label>First Name <font color="red">*</font> </label><input type="text" name="First_Name" id="First_Name" placeholder="First Name" required><br/><br/><br/>
							<label>Last Name <font color="red">*</font> </label><input type="text" name="Last_Number" id="Last_Number" placeholder="Last Name"><br/><br/>
							<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email"><br/><br/><br/>
							<label>Land Line <font color="red">*</font> </label><input type="text" name="Land_Line" id="Land_Line" placeholder="Land Line" ><br/><br/><br/>
							<label>Permissions </label>
					<select name="Permissions" id="Permissions">
						<option value="All">All</option>
						<!--<option value="Others">Others</option>-->
					</select><br/><br/><br/>
							</div>
							<div style="float:left;width:50%;">
							<label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"></textarea><br/><br/><br/>
							<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number"><br/><br/><br/>
							<label>Signature</label> <font color="red">*</font> </label><input type="text" name="Signature" id="Signature" placeholder="Signature">

							
							</div>
							<br/><br/><br/>
							<div style="float:left;width:50%;">
							<h3>Login Details</h3>
							<label>Email <font color="red">*</font> </label><input type="email" name="L_Email" id="Email" placeholder="ERP Login Email" required><br/><br/><br/>
							<label>Password <font color="red">*</font> </label><input type="password" name="L_Password" id="L_Password" placeholder="ERP Login Password" required><br/><br/><br/>
								<label></label><input type="submit" id="save_company" value="Save Employee" name="save_data" class="btn btn-blue btn-block">
							</div>
							<br/><br/><br/>
							<div style="float:left;width:50%;">
							<h3>Send Email Details</h3>
							<label>Email <font color="red">*</font> </label><input type="email" name="S_Email" id="S_Email" placeholder="Yahoo Email" ><br/><br/><br/>
							<label>Password <font color="red">*</font> </label><input type="password" name="S_Password" id="S_Password" placeholder="Yahoo Password">
							</div>
				
			</form>
		</div>
	</div>
	
</div>
<script>
	$(function(){
		$(document).on('change','#Permissions',function(){
			if($(this).val() == 'Others'){
				$('.em').hide();
				var PermissionsChecks = $('#PermissionsChecks').show();
			}else{
				$('.em').show();
				var PermissionsChecks = $('#PermissionsChecks').hide();
			}
		});
		
		$(document).on('click','#save_company',function(){
			if($('#Permissions').val() == 'Others'){
				if($('input[type="checkbox"]:checked').length == 0){
					alert('You Must Permissions Check..');
					return false;
				}
			}
		});
	});
</script>
