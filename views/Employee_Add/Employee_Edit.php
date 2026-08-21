<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Employee_Add"><i class="fa fa-align-justify"></i>Employee Details</a>
		<a href="<?php   echo URL;?>Employee_Add/Add_Employee_" ><i class="fa fa-plus"></i>Employee Add</a>
		<a class="prese"><i class="fa fa-wrench"></i>Employee Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
			<?php  
				foreach ($this->Employee_Select as $key => $value) {
					?>
						<form action="<?php   echo URL;?>Employee_Add/Update_Employee/<?php   echo $value['e_a_id'];?>" method="POST">
							<div style="float:left;width:50%;">
										<label>First Name <font color="red">*</font> </label><input type="text" name="First_Name" id="First_Name"  value="<?php   echo $value['first_name']?>" placeholder="First Name" required><br/><br/><br/>
										<label>Last Name <font color="red">*</font> </label><input type="text" name="Last_Number" id="Last_Number" value="<?php   echo $value['last_name']?>" placeholder="Last Name"><br/><br/><br/>
										<label>Email <font color="red">*</font> </label><input type="text" name="Email" id="Email" value="<?php   echo $value['email']?>" placeholder="Email"><br/><br/><br/>
										<label>Land Line <font color="red">*</font> </label><input type="text" name="Land_Line" value="<?php   echo $value['land_line']?>" id="Land_Line" placeholder="Land Line" ><br/><br/><br/>
										</div>
										<div style="float:left;width:50%;">
										<label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address" ><?php   echo $value['address']?></textarea><br/><br/><br/>
										<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" value="<?php   echo $value['mobile_number']?>" placeholder="Mobile Number"><br/><br/><br/>
										<label>Signature </label><font color="red">*</font> </label><input type="text" name="Signature" id="Signature" value="<?php   echo $value['signature']?>" placeholder="Signature"><br/><br/><br/>
										</div>
										<div style="float:left;width:50%;">
										<h3>Login Details</h3>
										<label>Email <font color="red">*</font> </label><input type="email" name="L_Email" id="L_Email" value="<?php   echo $value['send_email_']?>" placeholder="Email" required><br/><br/><br/>
											<label>Password <font color="red">*</font> </label><input type="password" name="L_Password" id="L_Password" value="<?php   echo $value['send_password_']?>" placeholder="Password" required><a href="#" style="float:left;" id="L_Password_Val"><img src="<?php   echo URL;?>public/images/down_arrow.png" style="width:25px;margin-left:10px;margin-top:8px;"></a><br/><br/><br/>

										
											<label></label><input type="submit" id="save_company" value="Update Employee" name="save_data" class="btn btn-blue btn-block">
										</div>
										<div style="float:left;width:50%;">
											<h3>Send Email Details</h3>
											<label>Email <font color="red">*</font> </label><input type="email" name="S_Email" id="S_Email" value="<?php   echo $value['login_email']?>" placeholder="Email" ><br/><br/><br/>
										<label>Password <font color="red">*</font> </label><input type="password" name="S_Password" id="S_Password" value="<?php   echo $value['login_pass']?>" placeholder="Password"><a href="#" style="float:left;" id="view_pass"><img src="<?php   echo URL;?>public/images/down_arrow.png" style="width:25px;margin-left:10px;margin-top:8px;"></a><br/>
										</div>
							
						</form>
					<?php 
				}
			?>
		</div>
	</div>
	
</div>
<script>
	$(function() {
		$('#view_pass').click(function(){
			$('#S_Password').attr('type','text');
			$('#view_pass').html('<img id="eye_img" style="width:25px;margin-left:10px;margin-top:8px;" src="'+URL+'public/images/eye_close.jpg">');
		});
		$(document).on('click','#eye_img', function(){
			$('#S_Password').attr('type','password');
			$('#view_pass').html('<img style="width:25px;margin-left:10px;margin-top:8px;" src="'+URL+'public/images/down_arrow.png">');
			
		});

		$('#L_Password_Val').click(function(){
			$('#L_Password').attr('type','text');
			$('#L_Password_Val').html('<img id="eye_img" style="width:25px;margin-left:10px;margin-top:8px;" src="'+URL+'public/images/eye_close.jpg">');
		});
		$(document).on('click','#eye_img', function(){
			$('#L_Password').attr('type','password');
			$('#L_Password_Val').html('<img style="width:25px;margin-left:10px;margin-top:8px;" src="'+URL+'public/images/down_arrow.png">');
			
		});
	});
</script>