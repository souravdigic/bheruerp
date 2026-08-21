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
		<a href="<?php   echo URL;?>Customer_Feedback"><i class="fa fa-align-justify"></i>Feedback Details</a>
		<a href="<?php   echo URL;?>Customer_Feedback/Add_Feedback_" class="prese"><i class="fa fa-plus"></i>Feedbacks Entry </a>
		<a><i class="fa fa-file-text-o"></i>Feedback View</a>
		<a><i class="fa fa-wrench"></i>Feedbacks Edit</a>
	</div>
	<div id="data_div">
	
		<form action="<?php   echo URL;?>Customer_Feedback/Feedbacks_Entry" method="POST">
			
			<label>Search Type <font color="red">*</font></label><select name="Customer_Or_Supplier" id="Customer_Or_Supplier">
				<option value="" disabled selected>Select</option>
				<option value="Customer">Customer</option>
				<option value="Supplier">Supplier</option>
				
			</select>
			<br/>
			<span id="Customer_Span" style="display:none;">
			<label>Customer Search <font color="red">*</font></label><input type="text" id="Customer_Search"> 
			</span>
			<span id="Sup_Span" style="display:none;">
			<label>Supplier Search <font color="red">*</font></label><input type="text" id="Supplier_Search"> 
			</span><br/>

			<label>Select Type <font color="red">*</font></label>
			<select name="Select_Type" id="Select_Type" style="width:100px;">
				<option value="" disabled selected>Select</option>
				<option value="Quotation">Quotation</option>
				<option value="Tax_Invoice">Tax Invoice</option>
				<!-- <option value="PO">PO</option> -->
			</select> For 
				<select id="selCompany" name="selCompany" style="width:75px;">
				<?php  

					foreach ($this->ComDeatils as $ComsValue) {
						if($ComsValue['CompanyName'] == 'DELTON PNEUMATICS'){
							echo '<option value="'.$ComsValue['CompanyName'].'">DP</option>';
						}elseif($ComsValue['CompanyName'] == 'Delton Air Control'){
							echo '<option value="'.$ComsValue['CompanyName'].'">DAC</option>';
						}
						
					}
				?>
				</select><br/>
			<label>Number : </label><input type="number" style="width:115px;" name="qt_numbet" id="qt_numbet" readonly required> <a id="show_button" style="margin-left:1%;width:7%;color:#ffffff;display:inline-block;" class="btn btn-blue btn-block">Show</a><br/>
			<div id="inputs_div" style="width:49%;float:left;">
				<input type="hidden" name="C_D_ID" id="c_d_id">
				<label>Feedback : </label><textarea id="Feedback" name="Feedback" style="height:250px;" required></textarea>
				<label>Contact Person : </label><input type="text" name="contact_person" id="contact_person" required><br/>
				<label>Date : </label><input type="text" id="date_" name="date_" style="width:17%;" readonly><br/>
				<label>Fresh Or Follow Up : </label><label style="width:10%;">Fresh<input type="radio" name="Fresh_Follow_Up" id="remarks_" value="Fresh"></label>
				<label style="width:20%;">Follow Up<input type="radio" name="Fresh_Follow_Up" id="remarks_" value="Follow Up"></label><br/>
				<label>Select : </label>
				<select id="Remarks" name="Remarks">
					<option value="" disabled selected>Remarks</option>
					<option value="Remainder">Remainder</option>
					<option value="Close">Close</option>
				</select><br/>
				<div id="Remainder_div" style="display:none;">
					<label>Date :</label><input type="text" name="date_re" id="date_re" style="width:20%;"><br/>
				</div>
				<label>Send Email : </label><input type="text" value="0" id="email_send_others" name="email_send_others"> <font style="color:red;font-weight:bold;">(EX : mail1,mail2)</font><br/>

				<label></label><input type="submit" id="fllow_button" value="Save Data" name="fllow_button"><br/>
			</div>

			<div id="CT_data_div" style="width:50%;float:left;">
				
			</div>
			<br/><br/><br/><br/><br/>
		</form>
	</div>
	
</div>


<script type="text/javascript">
	
	$(function() {
		$("#date_").datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());
		$('#time_re').clockface({ format: 'HH:mm'});
		$('#date_re').datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());
		
		//Remainder_div
		
		$(document).on('change','#Select_Type',function(){
			
			if($(this).val() == ''){
				$('#qt_numbet').attr('readonly',true);
			}else{
				$('#qt_numbet').attr('readonly',false);
			}
		});

		$(document).on('change','#Customer_Or_Supplier',function(){
			if($(this).val() == 'Customer'){
				$('#Customer_Span').slideDown();
				$('#Sup_Span').slideUp();
			}else if($(this).val() == 'Supplier'){
				$('#Customer_Span').slideUp();
				$('#Sup_Span').slideDown();
			}
		});

		$(document).on('change','#Remarks',function(){
			if($(this).val() == 'Remainder'){
				$('#Remainder_div').slideDown();
			}else{
				$('#email_send_others').val('0');
				$('#Remainder_div').slideUp();
			}
		});

	});
	
</script>