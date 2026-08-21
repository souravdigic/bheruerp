<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<?php  
	$msg= Session::get('password_change');
if(isset($msg) && $msg!='')
{
	$msg= Session::get('password_change');
echo "<font color='blue'>".$msg."</font>";
}

	?>
	
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
			
						<form action="<?php   echo URL;?>account_setting/change_password" method="POST" onSubmit="return check_pass()">
							<div style="float:left;width:50%;">
										
										<div style="float:left;width:100%;">
										<h3>Set Password</h3>
										
											<label>Password <font color="red">*</font> </label><input type="password" name="L_Password" id="L_Password" value="" placeholder="Password" required><a href="#" style="float:left;" id="L_Password_Val"><img src="<?php   echo URL;?>public/images/down_arrow.png" style="width:25px;margin-left:10px;margin-top:8px;"></a><br/>

										<label>Re-type Password<font color="red">*</font> </label><input type="password" name="R_Password" id="R_Password" value="" placeholder="Password" required><a href="#" style="float:left;" id="R_Password_Val"><img src="<?php   echo URL;?>public/images/down_arrow.png" style="width:25px;margin-left:10px;margin-top:8px;"></a><br/>
											
										</div>
									<div style="float:left;width:25%;">
									<input type="submit" id="change_password" value="Update" name="change_password" class="btn btn-blue btn-block">
								</div>
							</div>
						</form>
					
		</div>
	</div>
	
</div>
<script>

function check_pass()
{
	if($('#L_Password').val()==$('#R_Password').val())
	{
		return true;
	}
	else
	{
		alert('Password does not match...');
		return false;
	}
}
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


		

		$('#R_Password_Val').click(function(){
			$('#R_Password').attr('type','text');
			$('#R_Password_Val').html('<img id="eye_img_R" style="width:25px;margin-left:10px;margin-top:8px;" src="'+URL+'public/images/eye_close.jpg">');
		});
		$(document).on('click','#eye_img_R', function(){
			$('#R_Password').attr('type','password');
			$('#R_Password_Val').html('<img style="width:25px;margin-left:10px;margin-top:8px;" src="'+URL+'public/images/down_arrow.png">');
			
		});
	});
</script>