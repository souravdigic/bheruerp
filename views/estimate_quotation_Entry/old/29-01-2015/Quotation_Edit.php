<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/default.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>
<link href="<?php    echo URL;?>views/Quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />
<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  Quotation Edit </h3>';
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
  top: 80%;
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
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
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
		<a href="<?php    echo URL;?>Quotation_Entry"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php    echo URL;?>Quotation_Entry/Add_Quotation_"><i class="fa fa-plus"></i>Quotation Entry</a>
		<a href="#" class="prese"><i class="fa fa-wrench"></i>Quotation Edit</a>
		<?php   
			if($Email == 'admin@bheru.in'){
				echo '<a href="'.URL.'Quotation_Entry/Attach_Quotation_To_Customer" ><i class="fa fa-link"></i>Attach Quotation To Customer</a>';
			}else{
				
			}
		?>
	</div>
	<div id="data_div">
				<?php   
					foreach ($this->Quotation_Data_Display['qt_data'] as $key => $value) {
						//echo $value['mr_ms'];
						?>
	<form action="<?php    echo URL;?>Quotation_Entry/Quotation_Update/<?php   echo $value['q_s_id'];?>" method="POST">
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0%;">
				
				<div style="float:left;width:50%;">
				<label>Mr. / Ms <font color="red">*</font> </label>
					<select id="Mr_Ms" name="Mr_Ms">
						<?php   
						if($value['mr_ms'] == 'Mr.'){
							echo '<option value="'.$value['mr_ms'].'" selected>'.$value['mr_ms'].'</option>';					
						}
						if($value['mr_ms'] != 'Ms.'){
							echo '<option value="Ms.">Ms.</option>';
						}
						if($value['mr_ms'] == 'Ms.'){
							echo '<option value="'.$value['mr_ms'].'" selected>'.$value['mr_ms'].'</option>';					
						}
						if($value['mr_ms'] != 'Mr.'){
							echo '<option value="Mr.">Mr.</option>';
						}

						?>
					</select><br/><br/>
					<?php   
						if($Email == 'admin@bheru.in'){
							echo '<label>Quotation Date <font color="red">*</font> </label><input type="text" value="'.$value['quotation_date'].'" style="width:30%;" name="Quotation_Date" id="Quotation_Date" placeholder="Qt Date" required><br/><br/><br/>';
						}else{
							echo '<label>Quotation Date <font color="red">*</font> </label><input type="text" value="'.$value['quotation_date'].'" style="width:30%;" name="Quotation_Date" id="Quotation_Date" placeholder="Qt Date" readonly="true" required><br/><br/><br/>';
						}
					?>
						<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required><?php   echo $value['email_subject_text'];?></textarea><br/>
					<label>Quotation Start Text <font color="red">*</font> </label><textarea name="Quotation_Start_Text" id="Quotation_Start_Text" required><?php   echo $value['quotation_start_text'];?></textarea><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>Person Name <font color="red">*</font> </label><input type="text" name="Person_Name" id="Person_Name" value="<?php   echo $value['person_name'];?>" readonly required><br/>
					<label>Quotation Number <font color="red">*</font> </label><input type="text" style="width:15%;" value="<?php   echo $value['quotation_number'];?>" name="Quotation_Number" id="Quotation_Number" readonly required><br/><br/><br/><br/>
					<label>SMS Text <font color="red">*</font> </label><textarea name="SMS_Text" id="SMS_Text" required><?php   echo $value['sms_text'];?></textarea><br/>
				</div>
				<input type="hidden" value="<?php   echo $value['rad_code'];?>" id="rad_code" name="rad_code"> 
		</div>
		<?php   
			}
		?>
		
		<br style="clear: both;"/>
		<h3>Attachments : </h3>
					<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
						<div style="float:left;width:50%;">
							<div id="mulitplefileuploader">Upload</div>
				 
							<div id="status"></div>


							<script>
			 
								$(document).ready(function()
								{
								 
								var setting = {
								    url: URL+"Quotation_Entry/Upload_Xls?rad_code="+$('#rad_code').val(),
								    method: "POST",
								    allowedTypes: "jpg,png,gif,doc,docx,pdf,zip",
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
								$("#mulitplefileuploader").uploadFile(setting);
								 
								});
								</script>
								
						
		<?php   
			
			
			if($this->Quotation_Data_Display['catalog_files'] == '0'){
			
			}else{
				?>
				<?php   
					foreach ($this->Quotation_Data_Display['catalog_files'] as $value) {
						echo '<div class="'.$value['c_f_id'].'"><a id="file_name_">'.$value['files_name'].'</a> <a class="can_sty" id="Delete_Catalog_File" rel="'.$value['c_f_id'].'" title="'.$value['files_name'].'">X</a></div>';
						}
				?>
							
				<?php   
			}
			?>
				</div>
			<?php   
			if($this->Quotation_Data_Display['add_email'] == '0'){
				?>
				<div style="float:left;width:50%;">
						<label>Add Emails <font color="red">*</font> </label><a id="Add_Emails">Add</a><br/>
						<label>Add Sms <font color="red">*</font> </label><a id="Add_Sms">Add</a>
					</div>
				</div>
				<?php   
			}else{
				?>
					<div style="float:left;width:50%;">
						<label>Add Emails <font color="red">*</font> </label><a id="Add_Emails">Add</a><br/>
						<?php   
							foreach ($this->Quotation_Data_Display['add_email'] as $value) {
								echo '<div class="'.$value['a_e_id'].'"><a id="file_name_">'.$value['emails'].'</a> <a class="can_sty" id="Delete_Emails" rel="'.$value['a_e_id'].'">X</a></div>';
							}
						?>
						<label>Add Sms <font color="red">*</font> </label><a id="Add_Sms">Add</a>
					</div>
				</div>
				<?php   
			}
		?>

		<br style="clear: both;"/>

		<h3>Item Add & Edit</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0%;">
			
			<div id="data_save_ajax" style="display:block;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   	<span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

      	   	<span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
      	   	
      	   	<span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
      	   	<span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

      	   	<span class="main" style="width:50px;float:left;"><b>Days</b></span>
      	   	<span class="main" style="width:85px;float:left;"><b>Actions</b></span>
			
			<div id="sub_">
			<?php   
			$count = 1;
			foreach ($this->Quotation_Data_Display['add_items_manage'] as $key => $a_i_m_value) {
				//echo $value['mr_ms'];
				
				echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['item_id'].'">';
				echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
				echo '<span style="float:left;display:block;width:240px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['item_name'].'" id="item_name_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span id="rate_input" style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span class="dis_edit" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="dis_edit" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
				echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis_price'].'" id="dis_price_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
				echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['with_dis'].'" id="with_dis_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
				echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" id="total_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span style="float:left;display:block;width:50px;padding:0px;"><input type="text" value="'.$a_i_m_value['del_period'].'" style="width:50px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" id="Del_Period_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span style="float:left;display:block;width:75px;">';
				echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$a_i_m_value['a_i_m_id'].'---'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red '.$a_i_m_value['item_id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
				echo '<i class="fa fa-save"></i>';
				echo '</a>';
				echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
				echo '<i class="fa fa-trash-o delete"></i>';
				echo '</a>';
				echo '</span>';
				echo '<input type="hidden" value="'.$a_i_m_value['item_id'].'" id="add_item_id">';
				echo '<input type="hidden" value="'.$a_i_m_value['item_name'].'" id="item_name_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['description'].'" id="description_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['qty'].'" id="qty_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['rate'].'" id="rate_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['total'].'" id="total_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['del_period'].'" id="Del_Period_v_'.$a_i_m_value['item_id'].'">';
				echo '</div><br/>';
			}?>
			</div>
			<div id="sub"></div>
			</div><br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
				
				
			</div>
<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div><br style="clear: both;"/>
<select name="Price_Type" style="width:100px;float:right;">
			<option value="INR">INR</option>
			<option value="USD">USD</option>
			</select>
			<label style="width:100px;float:right;">Price Type :</label>
			<label>Nett Amount <font color="red">*</font> </label><input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;">
			 
		</div>

		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<?php   
			foreach ($this->Quotation_Data_Display['qt_data'] as $key => $value) {
				//echo $value['mr_ms'];
		?>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>Discount <font color="red">*</font> </label><input type="text" name="Discount" id="Discount" value="<?php   echo $value['discount'];?>" required><br/>
					<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="<?php   echo $value['excise_duty'];?>" required><br/>
					<label>Sales Tax <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="<?php   echo $value['sales_tax'];?>" required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="<?php   echo $value['freight'];?>" required><br/>
					<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="<?php   echo $value['validity'];?>" required><br/><br/><br/>
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required><?php   echo $value['note_1'];?></textarea><br/>
					<label>SEZ ZONE </label><input type="text" name="Sez_Zone" id="Validity" value="<?php   echo $value['sez_zone'];?>" required>
				</div>
				
				<div style="float:left;width:50%;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="<?php   echo $value['p_f'];?>" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="<?php   echo $value['cess'];?>" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="<?php   echo $value['payment'];?>" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="<?php   echo $value['dely_period'];?>" required><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For">
					<?php   
						foreach ($this->Quotation_Data_Display['company_details'] as $value_c_d) {
							if($value['for'] == $value_c_d['c_d_id']){
								echo '<option value="'.$value_c_d['c_d_id'].'" selected>'.$value_c_d['company_name'].'</option>';
							}else{
								echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
							}
						}
					?>
					</select><br/>
					<label>CST </label><input type="text" name="cst" id="Validity" value="<?php   echo $value['cst'];?>" required><br/>
					<label>MEPZ ZONE </label><input type="text" name="Mepz_Zone" id="Validity" value="<?php   echo $value['mepz_zone'];?>" required><br/>
					<label>GREEN CARD </label><input type="text" name="Green_Card" id="Validity" value="<?php   echo $value['green_card'];?>" required><br/>
					
				</div>
				<br style="clear: both;"/>
				<label></label><input type="submit" value="Save Quotation" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
		</div>
		<?php   }?>
		</form>
		</div>
	</div>
	
</div>