<script type="text/javascript" src="<?php   echo URL;?>views/Customer_Feedback/js/default.js"></script>

<script type="text/javascript" src="<?php   echo URL;?>views/Customer_Feedback/js/clockface.js"></script>
<link rel="stylesheet" type="text/css" href="<?php   echo URL;?>views/Customer_Feedback/css/clockface.css">
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ', one).' </h3>';
	?>
</div>
<style type="text/css">
	br{
		clear: both;
	}
	#CT_data_div{
		border:1px solid #ddd;
	}
	#CT_data_div span{
		
		display: inline-block;
		line-height: 25px;
		text-indent: 5px;
		border-right: 0px solid #ddd;
		border-bottom: 0px solid #ddd;
	}
	#fllow_button{
		background: #41B7D8;
		border: 1px solid #008CB3;
		padding: 7px 10px 7px 10px;
		cursor: pointer;
		color: #fbfbfb;
	}
	#fllow_button:hover{
		background: #008CB3;
		border: 1px solid #41B7D8;
		padding: 7px 10px 7px 10px;
		cursor: pointer;
		color: #fbfbfb;
	}
</style>

<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
	
		<a href="<?php   echo URL;?>Customer_Feedback" ><i class="fa fa-align-justify"></i>Feedback Details</a>
		<a href="<?php   echo URL;?>Customer_Feedback/Add_Feedback_"><i class="fa fa-plus"></i>Feedbacks Entry </a>
		<a><i class="fa fa-file-text-o"></i>Feedback View</a>
		<a class="prese"><i class="fa fa-wrench"></i>Feedbacks Edit</a>
	</div>
	<div id="data_div">
	<?php   
		foreach ($this->Customer_Feedback_View['feedbacks_data'] as $c_value) {?>
	
		<form action="<?php   echo URL;?>Customer_Feedback/Customer_Feedback_Update/<?php echo $c_value['f_b_id'];?>" method="POST">
			<label>Select Type <font color="red">*</font>
			</label><select name="Customer_Or_Supplier" id="Customer_Or_Supplier">
				<?php  
					if($c_value['category'] == 'Quotation'){
						?>
							<option selected value="Quotation">Quotation</option>
						<?php 
					}else if($c_value['category'] == 'Tax_Invoice'){
						?>
							<option selected value="Tax_Invoice">Tax Invoice</option>
						<?php 
					}
				?>
			</select>
			<br/>
			<span id="Customer_Span" style="display:none;">
			<!--<label>Customer Search <font color="red">*</font></label><input type="text" id="Customer_Search"> -->
			</span>
			
			<label>QT Number : </label><input type="number" style="width:115px;" name="qt_numbet" id="qt_numbet" value="<?php echo $c_value['qt_number'];?>" required> <a id="show_button" style="margin-left:1%;width:7%;color:#ffffff;display:inline-block;" class="btn btn-blue btn-block">Show</a><br/>
			<div id="inputs_div" style="width:49%;float:left;">
				<input type="hidden" value="<?php echo $c_value['c_d_id'];?>" name="C_D_ID" id="c_d_id">
				
				<label>Contact Person : </label><input type="text" name="contact_person" id="contact_person" value="<?php echo $c_value['contact_person'];?>" required><br/>
				<label>Date : </label><input type="text" id="date_" name="date_" value="<?php echo $c_value['main_date'];?>" style="width:17%;" readonly><br/>

				<?php  
					if($c_value['fresh_and_follow_up'] == 'Fresh'){
						?>
						<label>Fresh Or Follow Up : </label><label style="width:10%;">Fresh<input type="radio" name="Fresh_Follow_Up" id="remarks_" value="Fresh"></label>
						<label style="width:20%;">Follow Up<input type="radio" name="Fresh_Follow_Up" id="remarks_" checked value="Follow Up"></label><br/>
						<?php 
					}else{
						?>
						<label>Fresh Or Follow Up : </label><label style="width:10%;">Fresh<input type="radio" checked name="Fresh_Follow_Up"  id="remarks_" value="Fresh"></label>
						<label style="width:20%;">Follow Up<input type="radio" name="Fresh_Follow_Up" id="remarks_" value="Follow Up"></label><br/>
						<?php 
					}
				?>
				<label>Select : </label>
				<select id="Remarks" name="Remarks">
					<option value="" disabled selected>Remarks</option>
					<option value="Remainder">Remainder</option>
					<option value="Close">Close</option>
				</select><br/>
				<div id="Feedback_Span" style="display:none;">
				<label>Feedback : </label><textarea  id="Feedback" name="Feedback" style="float:left;height:250px;" required></textarea><br/>
				</div>
				<div id="Remainder_div" style="display:none;">
					<label>Date :</label><input type="text" name="date_re" id="date_re" style="width:20%;"><br/>
				</div><br/>
				<label>Send Email : </label><input type="text" value="<?php echo $c_value['email_send_others'];?>" id="email_send_others" name="email_send_others"> <font style="color:red;font-weight:bold;">(EX : mail1,mail2)</font><br/>
				
				<label></label><input type="submit" id="fllow_button" value="Save Data" name="fllow_button"><br/>
			</div>
			<div id="CT_data_div" style="width:50%;float:left;">
				<span style="width:30%;">Company Name</span><span id="Company_Name" style="width:69.5%;display:inline-block;"><?php echo $this->Customer_Feedback_View['cs_data']['company_name'];?></span><br/>
				<span style="width:30%;">Customer Name</span><span id="Customer_Name" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Area Location</span><span id="Area_Location" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Email</span><span id="Email" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">State</span><span id="State" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Address</span><span id="Address" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Mobile Number</span><span id="Mobile_Number" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Landline Number</span><span id="Landline_Number" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Country</span><span id="Country" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">City</span><span id="City" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Pin Code</span><span id="Pin_Code" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
				<span style="width:30%;">Landmark</span><span id="Landmark" style="width:69.5%;display:inline-block;">&nbsp;</span><br/>
			</div>
			<br/><br/><br/><br/><br/>
		</form>
		<?php }?>
	</div>
	
</div>


<script type="text/javascript">
	
	$(function() {
		$("#date_").datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());
		$('#time_re').clockface({ format: 'HH:mm'});
		$('#date_re').datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());
		
		//Remainder_div
		
		$(document).on('change','#Customer_Or_Supplier',function(){
			
			if($(this).val() == ''){
				$('#qt_numbet').attr('readonly',true);
			}else{
				$('#qt_numbet').attr('readonly',false);
			}
		});

		$(document).on('change','#Remarks',function(){
			$('#Feedback_Span').slideDown();
			if($(this).val() == 'Remainder'){
				$('#Remainder_div').slideDown();
			}else{
				$('#email_send_others').val('0');
				$('#Remainder_div').slideUp();
			}
		});

	});
	
</script>
