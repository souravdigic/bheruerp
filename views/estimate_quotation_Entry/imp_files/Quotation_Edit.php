<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/entry_edit.js"></script>
<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Quotation_Entry"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php    echo URL;?>Quotation_Entry/Add_Quotation_"><i class="fa fa-plus"></i>Quotation Entry</a>
		<a href="#" class="prese"><i class="fa fa-wrench"></i>Quotation Edit</a>
	</div>
	<div id="data_div">
	<form action="<?php    echo URL;?>Quotation_Entry/Quotation_Update" method="POST">
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				<br/>
				<?php   
					foreach ($this->Quotation_Data_Display['qt_data'] as $key => $value) {
						//echo $value['mr_ms'];
						?>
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
					<label>Quotation Date <font color="red">*</font> </label><input type="text" value="<?php   echo $value['quotation_date'];?>" style="width:30%;" name="Quotation_Date" id="Quotation_Date" placeholder="TIN Number" required><br/><br/><br/>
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
		
		<br/>
		<h3>Item Search</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label>Item Search <font color="red">*</font> </label><input type="text" id="Item_Search" name="Item_Search">
			<br/><br/><br/>
			<div id="data_save_ajax" style="display:block;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:360px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:55px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   	<span class="main" style="width:120px;float:left;"><b>Total Price</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Del.Period</b></span>
      	   	<span class="main" style="width:55px;float:left;"><b>Delete</b></span>
			
			<div id="sub_">
			<?php   
			$count = 1;
			foreach ($this->Quotation_Data_Display['add_items_manage'] as $key => $a_i_m_value) {
				//echo $value['mr_ms'];
				
				echo '<div class="data_align_span" id="data_align_span_'.$a_i_m_value['item_id'].'">';
				echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
				echo '<span style="float:left;display:block;width:230px;">'.substr($a_i_m_value['item_name'], 0,34).'</span>';
				echo '<span style="float:left;display:block;width:350px;">'.substr($a_i_m_value['description'], 0,34).'</span>';
				echo '<span id="qty_'.$a_i_m_value['item_id'].'" style="float:left;display:block;width:45px;">'.$a_i_m_value['qty'].'</span>';
				echo '<span id="rate_'.$a_i_m_value['item_id'].'" style="float:left;display:block;width:70px;">'.$a_i_m_value['rate'].'</span>';
				echo '<span style="float:left;display:block;width:110px;" class="total_" id="total_'.$a_i_m_value['item_id'].'">'.$a_i_m_value['total'].'</span>';
				echo '<span style="float:left;display:block;width:70px;" id="Del_Period_'.$a_i_m_value['item_id'].'">'.$a_i_m_value['del_period'].'</span>';
				echo '<span style="float:left;display:block;width:45px;">';
				echo '<a id="Delete_Item" rel="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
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
				echo '</div>';
			}?>
			</div>
			<div id="sub"></div>
			</div><br style="clear: both;"/>

			<div class="q_yab">
				<span style="float:left;margin-left:10px;"><b>S.No.</b><br/><input type="text" id="s_no" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" readonly style="width:220px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:350px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
				<input type="hidden" style="margin-left:-3px;width:97px;" name="item_id" id="item_id"/>
			</div>
			<label>Nett Amount <font color="red">*</font> </label><input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;">
			 
		</div>

		<br/>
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
					<label>Sales Tax <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="<?php   echo $value['sales_tax'];?>" readonly required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="<?php   echo $value['freight'];?>" required><br/>
					<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="<?php   echo $value['validity'];?>" required><br/><br/><br/>
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required><?php   echo $value['note_1'];?></textarea><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="<?php   echo $value['p_f'];?>" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="<?php   echo $value['cess'];?>" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="<?php   echo $value['payment'];?>" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="<?php   echo $value['dely_period'];?>" required><br/>
					<label>For <font color="red">*</font> </label><input type="text" name="For" id="For" value="<?php   echo $value['for'];?>" required><br/><br/><br/>
					<label>Note 2: </label><textarea name="Note_2" id="Note_2" placeholder="Enter some text here"><?php   echo $value['note_2'];?></textarea><br/>
				</div>
				<label></label><input type="submit" value="Save Quotation" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
		</div>
		<?php   }?>
		</form>
		</div>
	</div>
	
</div>